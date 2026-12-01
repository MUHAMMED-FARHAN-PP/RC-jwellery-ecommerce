<?php

namespace Tests\Feature;

use App\Models\JewelleryCategory;
use App\Models\JewelleryItem;
use App\Models\MetalRate;
use App\Models\Setting;
use App\Models\User;
use App\Services\BullionRateService;
use App\Services\JewelleryPriceCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class BullionRateSyncTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\JewelleryStoreSeeder::class);
    }

    public function test_bullion_service_syncs_rates_with_hidden_store_charges(): void
    {
        Setting::set('bullion_store_charge_24k', '120.00');

        $result = BullionRateService::syncAndApplyRates();

        $this->assertTrue($result['success']);

        $rate24k = MetalRate::where('metal', 'gold')->where('purity', '24K')->first();
        $this->assertNotNull($rate24k);
        $this->assertGreaterThan(0, (float) $rate24k->live_bullion_base_rate);
        $this->assertEquals(120.00, (float) $rate24k->store_charge_value);
        // Effective final rate = live_bullion_base_rate + 120.00
        $expectedFinal = round($rate24k->live_bullion_base_rate + 120.00, 2);
        $this->assertEquals($expectedFinal, (float) $rate24k->rate_per_gram);
    }

    public function test_artisan_command_syncs_kerala_bullion_rates(): void
    {
        $exitCode = Artisan::call('bullion:sync-rates');
        $this->assertEquals(0, $exitCode);

        $rate24k = MetalRate::where('metal', 'gold')->where('purity', '24K')->first();
        $this->assertNotNull($rate24k->last_synced_at);
        $this->assertGreaterThan(0, $rate24k->rate_per_gram);

        // Check Kerala Pavan rate calculation
        $rate22k = MetalRate::getRate('gold', '22K');
        $pavanRate = MetalRate::getKeralaPavanRate22k();
        $this->assertEquals(round($rate22k * 8, 2), $pavanRate);
    }

    public function test_customer_pages_never_mention_hidden_store_charges(): void
    {
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertDontSee('store_charge');
        $homeResponse->assertDontSee('Store Charge');
        $homeResponse->assertDontSee('Store markup');
        $homeResponse->assertDontSee('added charges');

        $calcResponse = $this->get(route('jewellery.calculator'));
        $calcResponse->assertStatus(200);
        $calcResponse->assertDontSee('Store Charge');
        $calcResponse->assertDontSee('store charge');

        $cashResponse = $this->get(route('jewellery.cash_cutting.index'));
        $cashResponse->assertStatus(200);
        $cashResponse->assertDontSee('Store Charge');

        $oldGoldResponse = $this->get(route('jewellery.old_gold.index'));
        $oldGoldResponse->assertStatus(200);
        $oldGoldResponse->assertDontSee('Store Charge');
    }

    public function test_admin_can_view_bullion_breakdown_and_update_store_charges(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.metal-rates.index'));
        $response->assertStatus(200);
        $response->assertSee('Kerala Bullion Market Feed');
        $response->assertSee('Store Charge');
        $response->assertSee('Customer Rate:');

        // Update store charges
        $postResponse = $this->actingAs($admin)->post(route('admin.metal-rates.store_charges'), [
            'bullion_store_charge_24k' => '150.00',
            'bullion_store_charge_22k' => '120.00',
            'bullion_store_charge_18k' => '90.00',
            'bullion_store_charge_silver' => '3.00',
            'cash_cutting_discount_per_gram' => '45.00',
            'old_gold_scrap_margin' => '110.00',
        ]);

        $postResponse->assertRedirect(route('admin.metal-rates.index'));

        $this->assertEquals('150.00', Setting::get('bullion_store_charge_24k'));
        $this->assertEquals('120.00', Setting::get('bullion_store_charge_22k'));
        $this->assertEquals('90.00', Setting::get('bullion_store_charge_18k'));
    }

    /**
     * Test that 24K Cash Cutting removes instant discount mentions and supports Cash Adding.
     */
    public function test_cash_cutting_removes_instant_discount_and_supports_cash_adding(): void
    {
        // 1. Verify view does not contain "Instant Cash Discount" or "discount"
        $cashView = $this->get(route('jewellery.cash_cutting.index'));
        $cashView->assertStatus(200);
        $cashView->assertDontSee('Instant Cash Discount');
        $cashView->assertDontSee('discount per gram');
        $cashView->assertDontSee('Save ₹');

        // 2. Verify Cash-to-Grams converter service
        $cashCutRate = MetalRate::getCashCuttingRate24k();
        $cashAmount = 100000;
        $conversion = JewelleryPriceCalculator::calculateGramsFromCash($cashAmount, $cashCutRate);

        $expectedGrams = round($cashAmount / $cashCutRate, 3);
        $this->assertEquals($expectedGrams, $conversion['grams_allocated']);
        $this->assertEquals(round($expectedGrams / 8, 2), $conversion['pavan_equivalent']);

        // 3. Customer books by entering Cash Amount (e.g. ₹2,00,000)
        $bookingResponse = $this->post(route('jewellery.cash_cutting.book'), [
            'customer_name' => 'Kavitha Nambiar',
            'customer_mobile' => '9447012345',
            'customer_pan' => 'BNPNB1234K',
            'address' => 'Marine Drive, Kochi, Kerala',
            'cash_amount' => 200000,
            'payment_method' => 'upi',
            'upi_transaction_id' => 'UTR20000012345',
            'upi_id' => 'kavitha@okicici',
            'delivery_preference' => 'store_pickup',
        ]);

        $bookingResponse->assertRedirect();

        $expectedWeight = round(200000 / $cashCutRate, 3);
        $this->assertDatabaseHas('cash_cutting_bookings', [
            'customer_name' => 'Kavitha Nambiar',
            'customer_pan' => 'BNPNB1234K',
            'gold_weight_grams' => $expectedWeight,
            'net_payable_amount' => 200000,
        ]);

        $booking = \App\Models\CashCuttingBooking::where('customer_pan', 'BNPNB1234K')->first();
        $this->assertNotNull($booking);

        // 4. Verify Voucher doesn't mention discount
        $voucherView = $this->get(route('jewellery.cash_cutting.voucher', $booking->booking_number));
        $voucherView->assertStatus(200);
        $voucherView->assertDontSee('Cash Cutting Discount Summary');
        $voucherView->assertDontSee('Wholesale Discount');
        $voucherView->assertSee('Kavitha Nambiar');
        $voucherView->assertSee(number_format($expectedWeight, 3));
    }

    /**
     * Test switching between Manual Gold Rate Changing and Bullion Automation modes.
     */
    public function test_admin_can_switch_rate_modes_between_manual_and_automation(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        // 1. Switch to Manual Mode
        $switchManual = $this->actingAs($admin)->post(route('admin.metal-rates.switch_mode'), [
            'gold_rate_mode' => 'manual',
        ]);
        $switchManual->assertRedirect(route('admin.metal-rates.index'));
        $this->assertEquals('manual', Setting::get('gold_rate_mode'));

        // 2. View page shows Manual mode active
        $page = $this->actingAs($admin)->get(route('admin.metal-rates.index'));
        $page->assertSee('Active: Manual Gold Rate Changing');

        // 3. Update rates manually
        $rate22k = MetalRate::where('metal', 'gold')->where('purity', '22K')->first();
        $rate24k = MetalRate::where('metal', 'gold')->where('purity', '24K')->first();

        $manualUpdate = $this->actingAs($admin)->post(route('admin.metal-rates.update'), [
            'rates' => [
                ['id' => $rate22k->id, 'rate_per_gram' => 11600.00],
                ['id' => $rate24k->id, 'rate_per_gram' => 12650.00],
            ],
            'cash_cutting_rate_24k' => 12600.00,
            'old_gold_buying_rate_24k' => 12500.00,
            'notes' => 'Diwali festival premium adjustment',
        ]);
        $manualUpdate->assertRedirect(route('admin.metal-rates.index'));

        $this->assertEquals(11600.00, MetalRate::getRate('gold', '22K'));
        $this->assertEquals(12650.00, MetalRate::getRate('gold', '24K'));
        $this->assertEquals(12600.00, MetalRate::getCashCuttingRate24k());
        $this->assertEquals(12500.00, MetalRate::getOldGoldBuyingRate24k());
        $this->assertEquals('manual', Setting::get('gold_rate_mode'));

        // 4. Switch back to Bullion Automation Mode
        $switchAuto = $this->actingAs($admin)->post(route('admin.metal-rates.switch_mode'), [
            'gold_rate_mode' => 'automation',
        ]);
        $switchAuto->assertRedirect(route('admin.metal-rates.index'));
        $this->assertEquals('automation', Setting::get('gold_rate_mode'));
    }

    /**
     * Test that Manual Mode protects rates from automated background sync unless forced.
     */
    public function test_manual_mode_prevents_background_sync_overwrite_unless_forced(): void
    {
        Setting::set('gold_rate_mode', 'manual');

        $rate22k = MetalRate::where('metal', 'gold')->where('purity', '22K')->first();
        $rate22k->update(['rate_per_gram' => 11999.00]);
        MetalRate::clearRateCache('gold', '22K');

        $this->assertEquals(11999.00, MetalRate::getRate('gold', '22K'));

        // Background scheduled run should skip overwrite
        $exitCode = Artisan::call('bullion:sync-rates');
        $this->assertEquals(0, $exitCode);

        // Rate remains untouched
        $this->assertEquals(11999.00, MetalRate::getRate('gold', '22K'));

        // Force run with --force will overwrite
        $forceExit = Artisan::call('bullion:sync-rates', ['--force' => true]);
        $this->assertEquals(0, $forceExit);
        $this->assertNotEquals(11999.00, MetalRate::getRate('gold', '22K'));
    }

    /**
     * Test Kerala Gold Rate JSON API parser with standard ponn.in schema.
     */
    public function test_kerala_gold_rate_json_api_parser_handles_standard_schema(): void
    {
        $mockJson = [
            'schema_version' => 1,
            'currency' => 'INR',
            'region' => 'Kerala',
            'timezone' => 'Asia/Kolkata',
            'rate_date' => '2026-11-25',
            'rates' => [
                'k22' => [
                    'per_gram' => 11420,
                    'per_pavan' => 91360,
                ],
                'k24' => [
                    'per_gram' => 12458,
                    'per_pavan' => 99664,
                ],
                'k18' => [
                    'per_gram' => 9344,
                    'per_pavan' => 74752,
                ],
                'silver' => [
                    'per_gram' => 105,
                ],
            ],
        ];

        $parsed = BullionRateService::parseKeralaGoldJson($mockJson, 'https://ponn.in/kerala_gold_rate_today.json');

        $this->assertNotNull($parsed);
        $this->assertEquals(12458.00, $parsed['gold_24k_base']);
        $this->assertEquals(11420.00, $parsed['gold_22k_base']);
        $this->assertEquals(9344.00, $parsed['gold_18k_base']);
        $this->assertEquals(105.00, $parsed['silver_base']);
        $this->assertStringContainsString('ponn.in Kerala Gold Rate API', $parsed['source']);
    }

    /**
     * Test public Kerala Gold Rate JSON API endpoints return standard open JSON.
     */
    public function test_public_kerala_gold_rate_json_api_endpoints(): void
    {
        // 1. Test /api/kerala-gold-rate/today.json
        $response = $this->get('/api/kerala-gold-rate/today.json');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/json');
        $response->assertHeader('Access-Control-Allow-Origin', '*');

        $data = $response->json();
        $this->assertEquals('INR', $data['currency']);
        $this->assertEquals('Kerala', $data['region']);
        $this->assertEquals(8, $data['grams_per_pavan']);
        $this->assertArrayHasKey('rates', $data);
        $this->assertArrayHasKey('k22', $data['rates']);
        $this->assertArrayHasKey('k24', $data['rates']);
        $this->assertArrayHasKey('k18', $data['rates']);
        $this->assertArrayHasKey('silver_999', $data['rates']);

        $this->assertEquals(11420.00, $data['rates']['k22']['per_gram']);
        $this->assertEquals(91360.00, $data['rates']['k22']['per_pavan']);
        $this->assertEquals(12458.00, $data['rates']['k24']['per_gram']);

        // 2. Test root alias /kerala_gold_rate_today.json
        $rootResponse = $this->get('/kerala_gold_rate_today.json');
        $rootResponse->assertStatus(200);
        $rootResponse->assertJsonPath('region', 'Kerala');
    }

    /**
     * Test admin can update Kerala Gold Rate JSON API settings.
     */
    public function test_admin_can_update_kerala_gold_json_api_settings(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $postResponse = $this->actingAs($admin)->post(route('admin.metal-rates.store_charges'), [
            'bullion_store_charge_24k' => '50.00',
            'bullion_store_charge_22k' => '40.00',
            'bullion_store_charge_18k' => '30.00',
            'bullion_store_charge_silver' => '2.00',
            'cash_cutting_discount_per_gram' => '40.00',
            'old_gold_scrap_margin' => '100.00',
            'bullion_api_provider' => 'kerala_gold_json',
            'kerala_gold_api_url' => 'https://ponn.in/kerala_gold_rate_today.json',
        ]);

        $postResponse->assertRedirect(route('admin.metal-rates.index'));

        $this->assertEquals('kerala_gold_json', Setting::get('bullion_api_provider'));
        $this->assertEquals('https://ponn.in/kerala_gold_rate_today.json', Setting::get('kerala_gold_api_url'));
    }
}
