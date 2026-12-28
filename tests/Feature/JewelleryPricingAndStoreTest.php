<?php

namespace Tests\Feature;

use App\Models\JewelleryCategory;
use App\Models\JewelleryItem;
use App\Models\MetalRate;
use App\Models\User;
use App\Services\JewelleryPriceCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JewelleryPricingAndStoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed the jewellery database
        $this->seed(\Database\Seeders\JewelleryStoreSeeder::class);
    }

    /**
     * Test dynamic price calculation with percentage making charge on Touch 95 category.
     */
    public function test_dynamic_price_calculation_with_percentage_making_charge(): void
    {
        // 22K rate is 11420.00
        $rate22k = MetalRate::getRate('gold', '22K');
        $this->assertEquals(11420.00, $rate22k);

        $touch95 = JewelleryCategory::where('touch_value', 95.00)->first();
        $this->assertNotNull($touch95);
        $this->assertEquals('percentage', $touch95->making_charge_type);
        $this->assertEquals(10.00, (float) $touch95->making_charge_value);

        // Custom item: 10 grams of 22K gold, zero stones, category making charge 10%
        $item = new JewelleryItem([
            'jewellery_category_id' => $touch95->id,
            'name' => 'Test 22K Gold Ring (Touch 95)',
            'sku' => 'TEST-T95-10G',
            'metal_type' => 'gold',
            'purity' => '22K',
            'gross_weight' => 10.000,
            'stone_weight' => 0.000,
            'net_gold_weight' => 10.000,
            'making_charge_type' => null, // inherits 10%
            'making_charge_value' => null,
            'stone_price' => 0.00,
        ]);
        $item->setRelation('category', $touch95);

        $breakdown = JewelleryPriceCalculator::calculateItemPrice($item);

        // Gold value: 10g * (12458 * 0.95 = 11835.10) = 118,351.00
        $this->assertEquals(118351.00, $breakdown['gold_amount']);

        // Making charge: 10% of 118,351 = 11,835.10
        $this->assertEquals(11835.10, $breakdown['making_charge_amount']);

        // Subtotal: 118,351 + 11,835.10 = 130,186.10
        $this->assertEquals(130186.10, $breakdown['subtotal']);

        // GST: 3% of 130,186.10 = 3,905.58
        $this->assertEquals(3905.58, $breakdown['tax_amount']);

        // Grand Total: round(130,186.10 + 3,905.58) = 134,092
        $this->assertEquals(134092.00, $breakdown['final_price']);
    }

    /**
     * Test dynamic price calculation with per-gram making charge (Touch 100 Bullion).
     */
    public function test_dynamic_price_calculation_with_per_gram_making_charge(): void
    {
        // 24K rate is 12458.00
        $rate24k = MetalRate::getRate('gold', '24K');
        $this->assertEquals(12458.00, $rate24k);

        $touch100 = JewelleryCategory::where('touch_value', 100.00)->first();
        $this->assertNotNull($touch100);
        $this->assertEquals('per_gram', $touch100->making_charge_type);
        $this->assertEquals(150.00, (float) $touch100->making_charge_value);

        // 5 gram 24K bullion coin
        $coin = new JewelleryItem([
            'jewellery_category_id' => $touch100->id,
            'name' => '5g 24K Gold Coin (Touch 100)',
            'sku' => 'TEST-T100-5G',
            'metal_type' => 'gold',
            'purity' => '24K',
            'gross_weight' => 5.000,
            'stone_weight' => 0.000,
            'net_gold_weight' => 5.000,
            'making_charge_type' => null, // inherits per_gram 150
            'making_charge_value' => null,
            'stone_price' => 0.00,
        ]);
        $coin->setRelation('category', $touch100);

        $breakdown = JewelleryPriceCalculator::calculateItemPrice($coin);

        // Gold value: 5g * 12458 = 62,290.00
        $this->assertEquals(62290.00, $breakdown['gold_amount']);

        // Making charge: 5g * 150 = 750.00
        $this->assertEquals(750.00, $breakdown['making_charge_amount']);

        // Subtotal: 62,290 + 750 = 63,040.00
        $this->assertEquals(63040.00, $breakdown['subtotal']);

        // GST: 3% of 63,040 = 1,891.20
        $this->assertEquals(1891.20, $breakdown['tax_amount']);

        // Grand Total: round(63,040 + 1,891.20) = 64,931
        $this->assertEquals(64931.00, $breakdown['final_price']);
    }

    /**
     * Test that updating the gram rate from the Admin section immediately changes all product prices.
     */
    public function test_updating_gram_rate_immediately_changes_product_prices(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $item = JewelleryItem::first();
        $this->assertNotNull($item);
        $initialPrice = $item->calculated_price;

        // Admin updates 24K rate from 12556 to 13500 (which powers Touch calculations and bullion)
        $metalRate24k = MetalRate::where('metal', 'gold')->where('purity', '24K')->first();
        $this->assertNotNull($metalRate24k);

        $response = $this->actingAs($admin)->post(route('admin.metal-rates.update'), [
            'rates' => [
                [
                    'id' => $metalRate24k->id,
                    'rate_per_gram' => 13500.00,
                ],
            ],
            'notes' => 'Diwali rate hike test',
        ]);

        $response->assertRedirect(route('admin.metal-rates.index'));

        // Refresh and verify new rate
        $newRate = MetalRate::getRate('gold', '24K');
        $this->assertEquals(13500.00, $newRate);

        // Verify product price immediately recalculated higher
        $updatedPrice = $item->fresh()->calculated_price;
        $this->assertGreaterThan($initialPrice, $updatedPrice);
    }

    /**
     * Test customer storefront routes are accessible.
     */
    public function test_storefront_pages_are_accessible(): void
    {
        // 1. Root & Home
        $this->get('/')->assertStatus(200)->assertSee('RC JEWELLERY');
        $response = $this->get(route('jewellery.home'));
        $response->assertStatus(200);
        $response->assertSee('RC JEWELLERY');
        $response->assertDontSee('KERALA BULLION LIVE');
        $response->assertSee('22K Gold');

        // 2. Shop (Displays Item Categories, NOT Touch Categories to users)
        $shop = $this->get(route('jewellery.products.index'));
        $shop->assertStatus(200);
        $shop->assertSee('Finger Rings');
        $shop->assertSee('Gold Chains');
        $shop->assertDontSee('Touch 95 (Standard BIS 916 Jewellery)');

        // 3. Calculator page
        $calc = $this->get(route('jewellery.calculator'));
        $calc->assertStatus(200);
        $calc->assertSee('Live Gold Price & Making Charge Calculator');

        // 4. Product detail page
        $item = JewelleryItem::first();
        $show = $this->get(route('jewellery.products.show', $item->slug));
        $show->assertStatus(200);
        $show->assertSee($item->name);
        $show->assertSee('Price Breakdown');

        /* PAUSED: Investment Scheme page (commented out for future use)
        $scheme = $this->get(route('jewellery.scheme.index'));
        $scheme->assertStatus(200);
        $scheme->assertSee('RC Swarna Nidhi Savings Scheme');
        */

        // 6. 24K Cash Cutting page
        $cashCut = $this->get(route('jewellery.cash_cutting.index'));
        $cashCut->assertStatus(200);
        $cashCut->assertSee('24K Gold Cash Cutting Scheme');

        // 7. Old Gold page
        $oldGold = $this->get(route('jewellery.old_gold.index'));
        $oldGold->assertStatus(200);
        $oldGold->assertSee('Old Gold Rate Calculator');
    }

    /**
     * Test AJAX live calculator API endpoint.
     */
    public function test_ajax_price_calculator_endpoint(): void
    {
        $cat = JewelleryCategory::where('touch_value', 95.00)->first();
        $this->assertNotNull($cat);

        $response = $this->postJson(route('jewellery.calculator.ajax'), [
            'weight' => 12.5,
            'purity' => '22K',
            'category_id' => $cat->id,
            'stone_price' => 2000,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => [
                'purity' => '22K',
                'net_weight' => 12.5,
                'rate_per_gram' => 11835.10,
                'category_name' => $cat->name,
            ],
        ]);
    }

    /**
     * Test adding to cart and placing jewellery order.
     */
    public function test_customer_can_add_to_cart_and_place_order(): void
    {
        $item = JewelleryItem::first();

        // 1. Add to cart
        $cartAdd = $this->post(route('jewellery.cart.add'), [
            'jewellery_item_id' => $item->id,
            'quantity' => 1,
        ]);
        $cartAdd->assertRedirect();
        $this->assertEquals(1, count(session('jewellery_cart')));

        // 2. View cart
        $cartView = $this->get(route('jewellery.cart'));
        $cartView->assertStatus(200);
        $cartView->assertSee($item->name);

        // 3. Checkout
        $checkoutView = $this->get(route('jewellery.checkout'));
        $checkoutView->assertStatus(200);

        // 4. Place order
        $placeOrder = $this->post(route('jewellery.order.place'), [
            'customer_name' => 'Aarav Patel',
            'customer_email' => 'aarav@example.com',
            'customer_phone' => '+91 99887 76655',
            'shipping_address' => 'Flat 101, Jewel Heights, MG Road',
            'city' => 'Ahmedabad',
            'state' => 'Gujarat',
            'pincode' => '380001',
            'payment_method' => 'cod',
            'notes' => 'Please call before delivery',
        ]);

        $placeOrder->assertRedirect();
        $this->assertDatabaseHas('jewellery_orders', [
            'customer_name' => 'Aarav Patel',
            'customer_phone' => '+91 99887 76655',
        ]);
    }

    /**
     * Test Touch-based categories (Touch 92, 93, 94, 95 -- 105) and making charges.
     */
    public function test_touch_categories_and_touch_based_pricing(): void
    {
        // 1. Verify Touch 92 through Touch 105 exist
        $touch92 = JewelleryCategory::where('touch_value', 92.00)->first();
        $this->assertNotNull($touch92);
        $this->assertEquals('Touch 92', $touch92->touch_label);
        $this->assertEquals(8.00, (float) $touch92->making_charge_value);

        $touch95 = JewelleryCategory::where('touch_value', 95.00)->first();
        $this->assertNotNull($touch95);
        $this->assertEquals('Touch 95', $touch95->touch_label);
        $this->assertEquals(10.00, (float) $touch95->making_charge_value);

        $touch100 = JewelleryCategory::where('touch_value', 100.00)->first();
        $this->assertNotNull($touch100);
        $this->assertEquals('Touch 100', $touch100->touch_label);

        $touch105 = JewelleryCategory::where('touch_value', 105.00)->first();
        $this->assertNotNull($touch105);
        $this->assertEquals('Touch 105', $touch105->touch_label);
        $this->assertEquals(16.00, (float) $touch105->making_charge_value);

        // 2. Test Touch-based Item pricing
        $rate24k = MetalRate::getRate('gold', '24K'); // 12556.00
        $weight = 10.00;

        // Pricing with Touch 92 (Fine factor 0.92)
        $calc92 = JewelleryPriceCalculator::calculatePriceByTouch(
            $weight,
            92.00,
            $rate24k,
            'percentage',
            10.00
        );

        // Gold value: 10 * 12458 * (92/100) = 114,613.60
        $this->assertEquals(114613.60, $calc92['gold_amount']);
        // Making charge: 10% of 114,613.60 = 11,461.36
        $this->assertEquals(11461.36, $calc92['making_charge_amount']);
        // Subtotal: 114,613.60 + 11,461.36 = 126,074.96
        $this->assertEquals(126074.96, $calc92['subtotal']);
        // GST 3%: 3,782.25 -> Grand total: 129,857.00
        $this->assertEquals(129857.00, $calc92['final_price']);
    }

    /*
    PAUSED: Gold Investment Scheme feature is currently commented out for future reactivation.
    Uncomment this test when re-enabling investment scheme routes.
    public function test_investment_scheme_enrollment_with_aadhaar_nominee_and_bank_details(): void
    {
        $scheme = \App\Models\InvestmentScheme::first();
        $this->assertNotNull($scheme);

        $enrollData = [
            'investment_scheme_id' => $scheme->id,
            'monthly_amount' => 5000,
            // Customer Details
            'customer_name' => 'Meera Subramanian',
            'mobile_number' => '9845012345',
            'email' => 'meera@example.com',
            'aadhaar_number' => '4567-8901-2345',
            'pan_number' => 'ABCDE1234F',
            'address' => '42 Green Glen Layout, Bellandur',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'pincode' => '560103',
            // Nominee Details
            'nominee_name' => 'Ramesh Subramanian',
            'nominee_relationship' => 'Spouse',
            'nominee_mobile' => '9845099999',
            'nominee_id_card' => 'Aadhaar Card',
            'nominee_id_number' => '9876-5432-1098',
            // Bank Account Details
            'bank_account_holder_name' => 'Meera Subramanian',
            'bank_name' => 'State Bank of India',
            'bank_account_number' => '123456789012',
            'bank_ifsc_code' => 'SBIN0001234',
            'bank_branch' => 'Bellandur Branch',
            // First payment
            'first_payment_method' => 'upi',
            'first_payment_reference' => 'UPI-TXN-987654',
        ];

        // 1. Submit Enrolment
        $response = $this->post(route('jewellery.scheme.enroll'), $enrollData);

        // Assert customer account was created in pending_verification status
        $this->assertDatabaseHas('customer_investment_accounts', [
            'customer_name' => 'Meera Subramanian',
            'mobile_number' => '9845012345',
            'aadhaar_number' => '4567-8901-2345',
            'nominee_name' => 'Ramesh Subramanian',
            'nominee_relationship' => 'Spouse',
            'nominee_id_number' => '9876-5432-1098',
            'bank_name' => 'State Bank of India',
            'bank_account_number' => '123456789012',
            'bank_ifsc_code' => 'SBIN0001234',
            'monthly_amount' => 5000,
            'paid_installments_count' => 0,
            'total_amount_deposited' => 0.00,
            'status' => 'pending_verification',
            'verification_status' => 'pending',
        ]);

        $account = \App\Models\CustomerInvestmentAccount::where('mobile_number', '9845012345')->latest('id')->first();
        $this->assertNotNull($account);
        $this->assertTrue($account->isPendingVerification());

        // Verify initial installment is in pending_verification status
        $this->assertDatabaseHas('investment_scheme_installments', [
            'customer_investment_account_id' => $account->id,
            'installment_number' => 1,
            'amount' => 5000,
            'payment_method' => 'upi',
            'status' => 'pending_verification',
        ]);

        // Assert redirect to digital passbook
        $response->assertRedirect(route('jewellery.scheme.passbook', $account->account_number));

        // 2. GET digital passbook and verify pending verification notice & user details
        $passbook = $this->get(route('jewellery.scheme.passbook', $account->account_number));
        $passbook->assertStatus(200);
        $passbook->assertSee('Meera Subramanian');
        $passbook->assertSee('Ramesh Subramanian');
        $passbook->assertSee('State Bank of India');
        $passbook->assertSee('Enrolment Deposit Pending Admin Verification');
        $passbook->assertSee('Update Statement');

        // 3. Passbook Isolation: Another logged-in customer must NOT be allowed to view Meera's passbook
        $otherCustomer = User::where('email', 'customer@rcjewellery.com')->first();
        $this->assertNotNull($otherCustomer);
        $isolationCheck = $this->actingAs($otherCustomer)->get(route('jewellery.scheme.passbook', $account->account_number));
        $isolationCheck->assertRedirect();
        $isolationCheck->assertSessionHas('error');

        // 4. Admin Verification Flow
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        // Admin views the scheme profile and sees the verification alert
        $adminView = $this->actingAs($admin)->get(route('admin.schemes.show', $account->id));
        $adminView->assertStatus(200);
        $adminView->assertSee('Action Required: Verify Enrolment Investment Amount');
        $adminView->assertSee('Verify Amount & Activate Passbook', false);

        // Admin verifies & approves the enrolment investment amount
        $verifyResponse = $this->actingAs($admin)->post(route('admin.schemes.verify_enrollment', $account->id), [
            'verified_amount' => 5000,
            'first_payment_reference' => 'UPI-TXN-987654',
            'admin_notes' => 'Verified via UPI merchant dashboard',
        ]);
        $verifyResponse->assertRedirect();
        $verifyResponse->assertSessionHas('success');

        // Assert account is now activated and verified with gold credited
        $account->refresh();
        $this->assertEquals('active', $account->status);
        $this->assertEquals('verified', $account->verification_status);
        $this->assertEquals(1, $account->paid_installments_count);
        $this->assertEquals(5000.00, (float) $account->total_amount_deposited);
        $this->assertGreaterThan(0, (float) $account->total_gold_grams_accumulated);
        $this->assertEquals($admin->id, $account->verified_by);

        // Assert 1st installment is now paid
        $inst1 = $account->installments()->where('installment_number', 1)->first();
        $this->assertEquals('paid', $inst1->status);
        $this->assertGreaterThan(0, (float) $inst1->grams_credited);

        // 5. Test Passbook Lookup by mobile number
        $lookup = $this->post(route('jewellery.scheme.find_passbook'), [
            'identifier' => '9845012345',
        ]);
        $lookup->assertRedirect(route('jewellery.scheme.passbook', $account->account_number));
    }
    */

    /**
     * Test 24K Cash Cutting scheme spot bhav calculation, buying and selling with P&L,
     * authenticated 1-click booking without asking customer details, and customer history isolation.
     */
    public function test_cash_cutting_scheme_for_24k_calculation_and_booking(): void
    {
        $boardRate24k = MetalRate::getRate('gold', '24K');
        $cashCutRate24k = MetalRate::getCashCuttingRate24k();
        $sellRate24k = MetalRate::getCashCuttingSellRate24k();

        $this->assertEquals(12500.00, $cashCutRate24k);

        // 1. Verify calculation service & bar presets
        $weight = 50.00; // 50g bar
        $calc = JewelleryPriceCalculator::calculateCashCutting24k($weight, $boardRate24k, $cashCutRate24k);

        $this->assertEquals($weight * $cashCutRate24k, $calc['net_payable_cash_amount']);
        $this->assertEquals(625000.00, $calc['net_payable_cash_amount']); // 50g @ 12500 = 625,000

        // 2. Verify Selling with Profit & Loss Calculation
        $sellCalc = JewelleryPriceCalculator::calculateCashCuttingSell24k(50.00, 11800.00, $sellRate24k);
        $this->assertEquals(590000.00, $sellCalc['total_cost']); // 50 * 11800
        $this->assertEquals(50 * $sellRate24k, $sellCalc['total_payout']);
        $this->assertEquals($sellCalc['total_payout'] - 590000.00, $sellCalc['profit_loss_amount']);
        $this->assertTrue($sellCalc['is_profit']);

        // 3. Customer books 24K cash cutting BUY order as guest (UPI-only settlement with UTR verification)
        $nonUpiReject = $this->post(route('jewellery.cash_cutting.book'), [
            'trade_type' => 'buy',
            'customer_name' => 'Rajesh Sharma',
            'customer_mobile' => '9820011223',
            'customer_pan' => 'AAAPR1234C',
            'address' => 'Zaveri Bazaar, Mumbai',
            'gold_weight_grams' => 50,
            'payment_method' => 'cash',
            'delivery_preference' => 'store_pickup',
        ]);
        $nonUpiReject->assertSessionHasErrors('payment_method');

        $bookingData = [
            'trade_type' => 'buy',
            'customer_name' => 'Rajesh Sharma',
            'customer_mobile' => '9820011223',
            'customer_pan' => 'AAAPR1234C',
            'address' => 'Zaveri Bazaar, Mumbai',
            'gold_weight_grams' => 50,
            'payment_method' => 'upi',
            'upi_transaction_id' => 'UTR98765432101',
            'upi_id' => 'rajesh@okicici',
            'delivery_preference' => 'store_pickup',
            'notes' => 'Collect 5x 10g minted coins',
        ];

        $response = $this->post(route('jewellery.cash_cutting.book'), $bookingData);

        // Assert booking in DB (held in pending_verification until Admin verifies UPI)
        $this->assertDatabaseHas('cash_cutting_bookings', [
            'customer_name' => 'Rajesh Sharma',
            'customer_pan' => 'AAAPR1234C',
            'gold_weight_grams' => 50,
            'trade_type' => 'buy',
            'payment_method' => 'upi',
            'booking_status' => 'pending_verification',
        ]);

        $booking = \App\Models\CashCuttingBooking::where('customer_pan', 'AAAPR1234C')->latest('id')->first();
        $this->assertNotNull($booking);

        $response->assertRedirect(route('jewellery.cash_cutting.voucher', $booking->booking_number));

        // GET printable voucher
        $voucher = $this->get(route('jewellery.cash_cutting.voucher', $booking->booking_number));
        $voucher->assertStatus(200);
        $voucher->assertSee('Rajesh Sharma');
        $voucher->assertSee('AAAPR1234C');

        // 4. Authenticated Customer 1-Click Booking (Does NOT ask customer details every time)
        $customer = User::where('email', 'customer@rcjewellery.com')->first();
        $this->assertNotNull($customer);

        // Authenticated customer books SELLING order via verified UPI payout
        $authSellData = [
            'trade_type' => 'sell',
            'gold_weight_grams' => 10,
            'cost_price_per_gram' => 12000,
            'payment_method' => 'upi',
            'upi_id' => 'priya@okhdfcbank',
            'delivery_preference' => 'store_pickup',
        ];

        $authResponse = $this->actingAs($customer)->post(route('jewellery.cash_cutting.book'), $authSellData);
        $authResponse->assertRedirect();

        // Verify booking auto-populated from customer auth account
        $this->assertDatabaseHas('cash_cutting_bookings', [
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'trade_type' => 'sell',
            'gold_weight_grams' => 10,
        ]);

        $customerBooking = \App\Models\CashCuttingBooking::where('user_id', $customer->id)->latest('id')->first();
        $this->assertNotNull($customerBooking);
        $this->assertGreaterThan(0, $customerBooking->profit_loss_amount);

        // 5. Auth Customer History check: Customer can only see their own history on cash cutting portal
        $portalView = $this->actingAs($customer)->get(route('jewellery.cash_cutting.index'));
        $portalView->assertStatus(200);
        $portalView->assertSee('My 24K Bullion Trade History');
        $portalView->assertSee($customerBooking->booking_number);
        // Rajesh Sharma's booking was done as a guest, so customer should not see Rajesh Sharma's details
        $portalView->assertDontSee('Rajesh Sharma');
    }

    /**
     * Test Old Gold calculation and evaluation request submission.
     */
    public function test_old_gold_rate_calculation_and_exchange_request(): void
    {
        // 1. Service calculation: 15g gross, 1g stone deduction, Touch 91.6 (22K), 1% melting loss
        $calc = JewelleryPriceCalculator::calculateOldGold(15.0, 1.0, 91.6, 1.0);

        // Net melting weight = 15 - 1 = 14g
        $this->assertEquals(14.0, $calc['net_melting_weight']);

        // Pure gold before loss = 14 * 0.916 = 12.824g
        // Fine gold after 1% loss = 12.824 * 0.99 = 12.69576g -> round to 3 decimals: 12.696g
        $this->assertEquals(12.696, $calc['fine_gold_weight']);
        $this->assertGreaterThan(0, $calc['exchange_value']);
        $this->assertGreaterThan(0, $calc['cash_payout_value']);

        // 2. Submit customer request
        $response = $this->post(route('jewellery.old_gold.submit'), [
            'customer_name' => 'Lakshmi Narayanan',
            'customer_mobile' => '9444011223',
            'item_description' => '2 Old Traditional Bangles',
            'gross_weight' => 24.5,
            'stone_wax_deduction' => 0.5,
            'touch_purity' => 91.6,
            'exchange_type' => 'exchange_jewellery',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('old_gold_evaluations', [
            'customer_name' => 'Lakshmi Narayanan',
            'customer_mobile' => '9444011223',
            'gross_weight' => 24.5,
            'stone_wax_deduction' => 0.5,
            'touch_purity' => 91.6,
            'exchange_type' => 'exchange_jewellery',
        ]);
    }

    /**
     * Test Admin management of Schemes, Cash Cutting bhav, and Old Gold rate.
     */
    public function test_admin_can_manage_schemes_cash_cutting_and_old_gold(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        // 1. Admin updates 24K Cash Cutting rate
        $cashCutUpdate = $this->actingAs($admin)->post(route('admin.cash_cutting.rate'), [
            'cash_cutting_rate' => 12500,
        ]);
        $cashCutUpdate->assertRedirect();
        $this->assertEquals(12500.00, MetalRate::getCashCuttingRate24k());

        // 2. Admin updates Old Gold Buying rate
        $oldGoldUpdate = $this->actingAs($admin)->post(route('admin.old_gold.rate'), [
            'old_gold_buying_rate' => 12400,
        ]);
        $oldGoldUpdate->assertRedirect();
        $this->assertEquals(12400.00, MetalRate::getOldGoldBuyingRate24k());

        /* PAUSED: Investment Scheme admin record payment (commented out for future use)
        // 3. Admin records an installment for customer investment account
        $account = \App\Models\CustomerInvestmentAccount::first();
        $this->assertNotNull($account);
        $initialGrams = $account->total_gold_grams_accumulated;

        $recordPay = $this->actingAs($admin)->post(route('admin.schemes.record_payment', $account->id), [
            'amount' => 5000,
            'payment_method' => 'bank_transfer',
            'payment_reference' => 'ADMIN-REC-001',
            'payment_date' => now()->toDateString(),
            'notes' => 'Counter collection by staff',
        ]);
        $recordPay->assertRedirect();

        $account->refresh();
        $this->assertGreaterThan($initialGrams, $account->total_gold_grams_accumulated);
        $this->assertDatabaseHas('investment_scheme_installments', [
            'customer_investment_account_id' => $account->id,
            'payment_reference' => 'ADMIN-REC-001',
        ]);
        */
    }

    /**
     * Test manual login flow, trade history, and user data isolation.
     */
    public function test_demo_user_one_click_login_and_data_access(): void
    {
        // 1. Visit Login Page and verify demo/admin 1-click shortcut buttons are removed
        $loginPage = $this->get(route('login'));
        $loginPage->assertStatus(200);
        $loginPage->assertDontSee('1-Click Instant Login');
        $loginPage->assertDontSee('Admin Desk');
        $loginPage->assertDontSee('demo@rcjewellery.com');

        // 2. Perform manual login with demo@rcjewellery.com / password
        $response = $this->post(route('login'), [
            'email' => 'demo@rcjewellery.com',
            'password' => 'password',
        ]);
        $response->assertRedirect(route('jewellery.home'));
        $this->assertAuthenticated();

        $authUser = auth()->user();
        $this->assertNotNull($authUser);
        $this->assertEquals('demo@rcjewellery.com', $authUser->email);
        $this->assertEquals('customer', $authUser->role);

        // 3. User accesses 24K Cash Cutting portal with their own trade history & live P&L
        $cashCuttingPage = $this->actingAs($authUser)->get(route('jewellery.cash_cutting.index'));
        $cashCuttingPage->assertStatus(200);
        $cashCuttingPage->assertSee('My 24K Bullion Trade History');
        $cashCuttingPage->assertSee('CC-DEMO-2026-001');
        $cashCuttingPage->assertSee('Demo User');

        /* PAUSED: Investment Scheme customer passbook (commented out for future use)
        // 4. Demo User accesses Investment Scheme portal with their isolated passbook
        $schemePage = $this->actingAs($authUser)->get(route('jewellery.scheme.index'));
        $schemePage->assertStatus(200);
        $schemePage->assertSee('RCIS-2026-DEMO01');
        $schemePage->assertSee('Demo User');
        */

        // 5. Logout and test manual login for admin
        $this->post(route('logout'));
        $this->assertGuest();

        $adminLogin = $this->post(route('login'), [
            'email' => 'admin@rcjewellery.com',
            'password' => 'password',
        ]);
        $adminLogin->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->assertEquals('admin@rcjewellery.com', auth()->user()->email);
    }

    /**
     * Test that user storefront pages only show item categories (Rings, Chains, etc.)
     * and do NOT show touch-based categories, while admin categories page shows touch base categories.
     */
    public function test_category_base_users_shows_only_item_by_category_and_admin_page_shows_touch_base_categories(): void
    {
        // 1. Customer User storefront homepage check
        $home = $this->get(route('jewellery.home'));
        $home->assertStatus(200);
        // Customer sees Item Categories
        $home->assertSee('Finger Rings');
        $home->assertSee('Gold Chains');
        $home->assertSee('Bangles & Kadas');
        $home->assertSee('Necklaces & Haarams');
        $home->assertSee('24K Pure Bullion & Coins');
        // Customer does NOT see Touch base categories in category list
        $home->assertDontSee('Touch 92 (Light Chains & Plain Rings)');
        $home->assertDontSee('Touch 95 (Standard BIS 916 Jewellery)');
        $home->assertDontSee('Touch 105 (Heavy Bridal Masterpieces)');
        $home->assertDontSee('Touch Categories Dropdown');

        // 2. Customer User catalog shop check
        $shop = $this->get(route('jewellery.products.index'));
        $shop->assertStatus(200);
        $shop->assertSee('Finger Rings');
        $shop->assertSee('Gold Chains');
        $shop->assertDontSee('Touch 92 (Light Chains & Plain Rings)');
        $shop->assertDontSee('Touch 95 (Standard BIS 916 Jewellery)');

        // 3. Filter by item category 'rings'
        $ringShop = $this->get(route('jewellery.products.index', ['category' => 'rings']));
        $ringShop->assertStatus(200);
        $ringShop->assertSee('Finger Rings');
        $ringShop->assertSee('Aura Royal Solitaire 22K Gold Ring');
        // Should not see chain item in rings category
        $ringShop->assertDontSee('Solid Rope Daily Gold Chain');

        // 4. Admin Category Management check
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $adminCategories = $this->actingAs($admin)->get(route('admin.categories.index'));
        $adminCategories->assertStatus(200);
        // Admin page explicitly shows Touch Base categories
        $adminCategories->assertSee('Touch Base Categories');
        $adminCategories->assertSee('Touch 92');
        $adminCategories->assertSee('Touch 95');
        $adminCategories->assertSee('Touch 100');
        $adminCategories->assertSee('Touch 105');
        $adminCategories->assertSee('Admin Benchmarks');

        // 5. Verify the added customer item categories
        $itemCategoriesCount = JewelleryCategory::itemCategories()->count();
        $this->assertGreaterThanOrEqual(15, $itemCategoriesCount);
        $this->assertDatabaseHas('jewellery_categories', ['slug' => 'bracelets', 'category_type' => 'item']);
        $this->assertDatabaseHas('jewellery_categories', ['slug' => 'nose-pins', 'category_type' => 'item']);
        $this->assertDatabaseHas('jewellery_categories', ['slug' => 'anklets', 'category_type' => 'item']);
        $this->assertDatabaseHas('jewellery_categories', ['slug' => 'bridal-sets', 'category_type' => 'item']);
        $this->assertDatabaseHas('jewellery_categories', ['slug' => 'temple-jewellery', 'category_type' => 'item']);

        // 6. Admin can add a new category via admin route
        $createCatResponse = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Diamond Solitaire Pendants',
            'slug' => 'diamond-solitaire-pendants',
            'category_type' => 'item',
            'making_charge_type' => 'percentage',
            'making_charge_value' => 12.50,
            'description' => 'Certified brilliant diamond solitaires in platinum and yellow gold.',
            'is_active' => '1',
        ]);
        $createCatResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('jewellery_categories', [
            'slug' => 'diamond-solitaire-pendants',
            'category_type' => 'item',
            'is_touch_base' => false,
        ]);
    }

    /**
     * Test that all 15 storefront item categories have rich seeded items and are browsable.
     */
    public function test_all_item_categories_have_seeded_items_and_are_browsable(): void
    {
        $itemCategories = JewelleryCategory::itemCategories()->get();
        $this->assertGreaterThanOrEqual(15, $itemCategories->count());

        $expectedCategories = [
            'chains', 'rings', 'bangles', 'necklaces', 'earrings',
            'pendants', 'coins', 'mangalsutras', 'bracelets', 'nose-pins',
            'anklets', 'bridal-sets', 'temple-jewellery', 'kids-jewellery', 'silver-articles',
        ];

        foreach ($expectedCategories as $slug) {
            $cat = $itemCategories->firstWhere('slug', $slug);
            $this->assertNotNull($cat, "Category {$slug} should exist.");
            $itemCount = $cat->activeItems()->count();
            $this->assertGreaterThanOrEqual(5, $itemCount, "Category {$cat->name} should have at least 5 seeded items, found {$itemCount}.");

            // Verify browsing the category on the shop page
            $shopRes = $this->get(route('jewellery.products.index', ['category' => $slug]));
            $shopRes->assertStatus(200);
            $shopRes->assertSee($cat->name);

            // Verify clean direct category route /category/{slug}
            $catShowRes = $this->get(route('jewellery.category.show', $slug));
            $catShowRes->assertStatus(200);
            $catShowRes->assertSee($cat->name);

            // Verify price calculation works for all items in this category
            foreach ($cat->activeItems as $item) {
                $calc = JewelleryPriceCalculator::calculateItemPrice($item);
                $this->assertGreaterThan(0, $calc['final_price'], "Item {$item->name} ({$item->sku}) must have a positive final price.");
                $this->assertNotNull($calc['rate_per_gram'], "Item {$item->sku} must have a rate per gram.");
            }
        }

        // Verify total seeded items count across the catalog
        $totalItems = JewelleryItem::count();
        $this->assertGreaterThanOrEqual(80, $totalItems, "Store should have at least 80 total seeded items.");

        // Verify silver item pricing is accurate and uses silver rate benchmark
        $silverCoin = JewelleryItem::where('sku', 'RC-SLV-COIN-20G')->first();
        $this->assertNotNull($silverCoin);
        $this->assertEquals('silver', $silverCoin->metal_type);
        $calcSilver = JewelleryPriceCalculator::calculateItemPrice($silverCoin);
        // 20g * ~104.90/g = ~2,098 raw + 500 making + GST 3% = ~2,676
        $this->assertLessThan(10000, $calcSilver['final_price'], "20g silver coin should be realistically priced in thousands, not gold millions.");

        // Verify homepage Category-Based Items showcase section
        $homeRes = $this->get(route('jewellery.home'));
        $homeRes->assertStatus(200);
        $homeRes->assertSee('Category-Based Jewellery Designs');

        // Verify Admin Categories view has 1-click Add Item link for categories
        $admin = User::where('role', 'admin')->first();
        $adminCatRes = $this->actingAs($admin)->get(route('admin.categories.index'));
        $adminCatRes->assertStatus(200);
        $adminCatRes->assertSee('Add Item');

        $firstItemCat = JewelleryCategory::itemCategories()->first();
        $adminCreateItemRes = $this->actingAs($admin)->get(route('admin.products.create', ['category_id' => $firstItemCat->id]));
        $adminCreateItemRes->assertStatus(200);
        $adminCreateItemRes->assertSee($firstItemCat->name);
    }

    /**
     * Test simplified item creation with touch category dropdown and automatic defaults.
     */
    public function test_simplified_item_creation_with_touch_category_dropdown(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        // 1. GET create page and assert Touch Category dropdown exists with touch choices
        $createPage = $this->actingAs($admin)->get(route('admin.products.create'));
        $createPage->assertStatus(200);
        $createPage->assertSee('Touch Category Benchmark');
        $createPage->assertSee('touch_category_id', false);
        $createPage->assertSee('Touch 95');
        $createPage->assertSee('Touch 92');
        $createPage->assertSee('Touch 100');
        $createPage->assertSee('Touch 105');
        $createPage->assertSee('Gross Weight (Grams)');
        $createPage->assertSee('8g (1 Pavan)');

        // 2. Select Necklaces & Touch 95 (Standard BIS 916)
        $necklaceCat = JewelleryCategory::where('slug', 'necklaces')->first();
        $this->assertNotNull($necklaceCat);

        $touch95 = JewelleryCategory::where('slug', 'touch-95')->first();
        $this->assertNotNull($touch95);

        // 3. Post creation with minimal essentials: name, category, touch category, weight
        JewelleryItem::where('name', 'Imperial Kerala Kasu Mala 22K')->delete();

        $postData = [
            'name' => 'Imperial Kerala Kasu Mala 22K',
            'jewellery_category_id' => $necklaceCat->id,
            'touch_category_id' => $touch95->id,
            'gross_weight' => 16.000, // 2 pavan
            'making_mode' => 'inherit', // inherit from Touch 95 standard
        ];

        $response = $this->actingAs($admin)->post(route('admin.products.store'), $postData);
        $response->assertRedirect(route('admin.products.index'));
        $response->assertSessionHas('success');

        // 4. Assert item created with auto-filled defaults and touch benchmark values
        $newItem = JewelleryItem::where('name', 'Imperial Kerala Kasu Mala 22K')->first();
        $this->assertNotNull($newItem);
        $this->assertEquals($necklaceCat->id, $newItem->jewellery_category_id);
        $this->assertEquals($touch95->id, $newItem->touch_category_id);
        $this->assertEquals(95.00, (float) $newItem->touch_value);
        $this->assertEquals(16.000, (float) $newItem->gross_weight);
        $this->assertEquals(16.000, (float) $newItem->net_gold_weight);
        $this->assertEquals('22K', $newItem->purity);
        $this->assertEquals('gold', $newItem->metal_type);
        $this->assertEquals(5, $newItem->stock_quantity);
        $this->assertStringStartsWith('RC-', $newItem->sku);
        $this->assertTrue($newItem->hallmark_certified);
        $this->assertTrue($newItem->is_available);

        // Making charge inherited from Touch 95 (10%)
        $this->assertEquals('percentage', $newItem->making_charge_type);
        $this->assertEquals(10.00, (float) $newItem->making_charge_value);

        // Verify transparent price calculation
        $breakdown = $newItem->price_breakdown;
        $this->assertGreaterThan(0, $breakdown['final_price']);
        $this->assertEquals('Touch 95', $breakdown['touch_label']);

        // 5. Verify Touch Category filter in admin inventory
        $filterRes = $this->actingAs($admin)->get(route('admin.products.index', ['touch_category_id' => $touch95->id]));
        $filterRes->assertStatus(200);
        $filterRes->assertSee('Imperial Kerala Kasu Mala 22K');
        $filterRes->assertSee('Touch 95');

        // 6. Verify Customer Storefront displays the item under Necklaces, but DOES NOT display touch codes
        auth()->logout();
        $shopRes = $this->get(route('jewellery.products.index', ['category' => 'necklaces']));
        $shopRes->assertStatus(200);
        $shopRes->assertSee('Imperial Kerala Kasu Mala 22K');
        $shopRes->assertDontSee('touch_category_id');

        // 7. Verify Edit Page displays the Touch Category dropdown with Touch 95 pre-selected
        $editPage = $this->actingAs($admin)->get(route('admin.products.edit', $newItem->id));
        $editPage->assertStatus(200);
        $editPage->assertSee('Touch Category Benchmark');
        $editPage->assertSee('value="' . $touch95->id . '"', false);
    }

    /**
     * Test category creation with benchmark weight and touch scale scroll bar.
     */
    public function test_category_creation_with_weight_and_touch_scale_scrollbar(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        // 1. GET category create page and assert weight specifications and touch scroll bar are present
        $createPage = $this->actingAs($admin)->get(route('admin.categories.create'));
        $createPage->assertStatus(200);
        $createPage->assertSee('Category Weight Specifications (Grams)');
        $createPage->assertSee('name="benchmark_weight"', false);
        $createPage->assertSee('name="min_weight"', false);
        $createPage->assertSee('name="max_weight"', false);
        $createPage->assertSee('Touch Scale Scroll Bar');
        $createPage->assertSee('type="range"', false);
        $createPage->assertSee('Touch 92');
        $createPage->assertSee('Touch 95');
        $createPage->assertSee('Touch 99');
        $createPage->assertSee('Touch 101');
        $createPage->assertSee('Touch 104');
        $createPage->assertSee('Touch 105');

        // Verify clicking a Touch Base button (?touch=102) pre-selects Touch 102
        $touch102Page = $this->actingAs($admin)->get(route('admin.categories.create', ['touch' => 102]));
        $touch102Page->assertStatus(200);
        $touch102Page->assertSee('Touch 102');

        // Verify categories index displays Touch Base Quick Selector (92 — 105)
        $catIndex = $this->actingAs($admin)->get(route('admin.categories.index'));
        $catIndex->assertStatus(200);
        $catIndex->assertSee('Touch Base Quick Selector (92 — 105)');

        // Cleanup before creation
        JewelleryCategory::where('slug', 'hasli-chokers')->delete();

        // 2. Submit category creation with weight and touch scale value
        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Royal Rajputana Hasli Chokers',
            'slug' => 'hasli-chokers',
            'category_type' => 'item',
            'making_charge_type' => 'percentage',
            'making_charge_value' => 14.50,
            'benchmark_weight' => 32.000, // 4 Pavan benchmark
            'min_weight' => 16.000,
            'max_weight' => 80.000,
            'touch_value' => 96.00,
            'touch_label' => 'Touch 96',
            'description' => 'Heavy solid cast torque choker necklaces inspired by Rajput royalty.',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');

        // 3. Verify category in database with weight and touch value
        $category = JewelleryCategory::where('slug', 'hasli-chokers')->first();
        $this->assertNotNull($category);
        $this->assertEquals(32.000, (float) $category->benchmark_weight);
        $this->assertEquals(16.000, (float) $category->min_weight);
        $this->assertEquals(80.000, (float) $category->max_weight);
        $this->assertEquals(96.00, (float) $category->touch_value);
        $this->assertEquals('Touch 96', $category->touch_label);

        // 4. Verify category index displays the benchmark weight
        $indexPage = $this->actingAs($admin)->get(route('admin.categories.index'));
        $indexPage->assertStatus(200);
        $indexPage->assertSee('32.000g');
        $indexPage->assertSee('Benchmark Weight');

        // 5. Verify edit category page shows weight and allows updating
        $editPage = $this->actingAs($admin)->get(route('admin.categories.edit', $category->id));
        $editPage->assertStatus(200);
        $editPage->assertSee('Category Weight Specifications (Grams)');
        $editPage->assertSee('Touch Scale Scroll Bar');

        // Update category weight to 40.000g
        $updateResponse = $this->actingAs($admin)->put(route('admin.categories.update', $category->id), [
            'name' => 'Royal Rajputana Hasli Chokers (Updated)',
            'slug' => 'hasli-chokers',
            'category_type' => 'item',
            'making_charge_type' => 'percentage',
            'making_charge_value' => 15.00,
            'benchmark_weight' => 40.000, // Updated to 5 Pavan
            'min_weight' => 20.000,
            'max_weight' => 90.000,
            'touch_value' => 97.00,
            'touch_label' => 'Touch 97',
            'is_active' => '1',
        ]);
        $updateResponse->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $this->assertEquals(40.000, (float) $category->benchmark_weight);
        $this->assertEquals(97.00, (float) $category->touch_value);
    }

    /**
     * Test customer sign up page, validation, account creation, and auto-login.
     */
    public function test_customer_can_sign_up_and_authenticate(): void
    {
        $registerPage = $this->get(route('register'));
        $registerPage->assertStatus(200);
        $registerPage->assertSee('Create Customer Account');
        $registerPage->assertSee('RC JEWELLERY');

        $response = $this->post(route('register'), [
            'name' => 'Ananya Nair',
            'email' => 'Ananya.Nair@Example.com',
            'phone' => '+91 98470 11223',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('jewellery.home'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'name' => 'Ananya Nair',
            'email' => 'ananya.nair@example.com',
            'phone' => '+91 98470 11223',
            'role' => 'customer',
            'verification_status' => 'approved',
            'is_active' => 1,
        ]);

        // Log out and log back in with the newly created user's credentials
        $this->post(route('logout'));
        $this->assertGuest();

        $badLogin = $this->from(route('login'))->post(route('login'), [
            'email' => 'ananya.nair@example.com',
            'password' => 'wrongpass',
        ]);
        $badLogin->assertRedirect(route('login'));
        $badLogin->assertSessionHasErrors('email');
        $this->assertGuest();

        $goodLogin = $this->post(route('login'), [
            'email' => 'ananya.nair@example.com',
            'password' => 'secret123',
        ]);
        $goodLogin->assertRedirect(route('jewellery.home'));
        $this->assertAuthenticated();
        $this->assertEquals('ananya.nair@example.com', auth()->user()->email);
    }

    /**
     * Test 24K Cash Cutting real UPI payment flow, admin bank account & QR settings, and admin verification gate.
     */
    public function test_cash_cutting_upi_transaction_required_before_purchase(): void
    {
        $admin = User::where('role', 'admin')->first();
        $customer = User::where('email', 'customer@rcjewellery.com')->first();
        $this->assertNotNull($admin);
        $this->assertNotNull($customer);

        // 1. Admin configures Cash-Receiving Bank Account & UPI ID
        $bankRes = $this->actingAs($admin)->post(route('admin.cash_cutting.bank_settings'), [
            'account_holder' => 'RC Jewellery Bullion Vault',
            'bank_name' => 'Federal Bank',
            'account_number' => '11223344556677',
            'ifsc_code' => 'FDRL0001234',
            'upi_id' => 'rcbullion@federal',
        ]);
        $bankRes->assertRedirect();

        // Customer Cash Cutting page shows the admin's bank account & UPI ID
        $portal = $this->actingAs($customer)->get(route('jewellery.cash_cutting.index'));
        $portal->assertStatus(200);
        $portal->assertSee('rcbullion@federal');
        $portal->assertSee('Federal Bank');
        $portal->assertSee('11223344556677');

        // 2. Attempt UPI purchase WITHOUT a valid UTR -> must fail
        $missingUtrResponse = $this->actingAs($customer)->post(route('jewellery.cash_cutting.book'), [
            'trade_type' => 'buy',
            'cash_amount' => 125000,
            'payment_method' => 'upi',
            'upi_transaction_id' => '',
            'delivery_preference' => 'store_pickup',
        ]);
        $missingUtrResponse->assertRedirect();
        $missingUtrResponse->assertSessionHasErrors('upi_transaction_id');

        // 3. Customer submits real 12-digit UTR -> held in pending_verification (NOT paid/purchased yet)
        $utr = '432198765432';
        $submitUpiResponse = $this->actingAs($customer)->post(route('jewellery.cash_cutting.book'), [
            'trade_type' => 'buy',
            'cash_amount' => 125000,
            'payment_method' => 'upi',
            'upi_transaction_id' => $utr,
            'upi_id' => 'priya@okicici',
            'delivery_preference' => 'store_pickup',
        ]);

        $booking = \App\Models\CashCuttingBooking::where('upi_transaction_id', $utr)->first();
        $this->assertNotNull($booking);
        $this->assertEquals('pending_verification', $booking->payment_status);
        $this->assertEquals('pending_verification', $booking->booking_status);
        $this->assertEquals(0.00, (float) $booking->advance_paid);
        $this->assertEquals(125000.00, (float) $booking->balance_due);
        $submitUpiResponse->assertRedirect(route('jewellery.cash_cutting.voucher', $booking->booking_number));

        $pendingVoucher = $this->actingAs($customer)->get(route('jewellery.cash_cutting.voucher', $booking->booking_number));
        $pendingVoucher->assertStatus(200);
        $pendingVoucher->assertSee('Pending UPI Verification');
        $pendingVoucher->assertSee($utr);

        // 4. Reusing the same UTR on another order must be rejected
        $duplicateUtr = $this->actingAs($customer)->post(route('jewellery.cash_cutting.book'), [
            'trade_type' => 'buy',
            'cash_amount' => 125000,
            'payment_method' => 'upi',
            'upi_transaction_id' => $utr,
            'delivery_preference' => 'store_pickup',
        ]);
        $duplicateUtr->assertSessionHasErrors('upi_transaction_id');

        // 5. Admin verifies payment in bank account -> order becomes PAID & CONFIRMED
        $verifyRes = $this->actingAs($admin)->post(route('admin.cash_cutting.verify_upi', $booking->id));
        $verifyRes->assertRedirect();

        $booking->refresh();
        $this->assertEquals('paid', $booking->payment_status);
        $this->assertEquals('confirmed', $booking->booking_status);
        $this->assertEquals(125000.00, (float) $booking->advance_paid);
        $this->assertEquals(0.00, (float) $booking->balance_due);
        $this->assertEquals($admin->id, $booking->verified_by);

        $paidVoucher = $this->actingAs($customer)->get(route('jewellery.cash_cutting.voucher', $booking->booking_number));
        $paidVoucher->assertStatus(200);
        $paidVoucher->assertSee('PAID &amp; VERIFIED', false);
    }

    /**
     * Test WhatsApp notification links for orders, old gold, cash cutting, and admin QR dispatch.
     */
    public function test_whatsapp_notifications_for_orders_old_gold_cash_cutting_and_admin_qr(): void
    {
        $admin = User::where('role', 'admin')->first();
        $customer = User::where('email', 'customer@rcjewellery.com')->first();
        $this->assertNotNull($admin);
        $this->assertNotNull($customer);

        // 1. Product Order -> Confirmation shows Admin WhatsApp link
        $item = JewelleryItem::first();
        $this->actingAs($customer)->post(route('jewellery.cart.add'), [
            'jewellery_item_id' => $item->id,
            'quantity' => 1,
        ]);
        $orderRes = $this->actingAs($customer)->post(route('jewellery.order.place'), [
            'customer_name' => 'Priya Sharma',
            'customer_email' => 'customer@rcjewellery.com',
            'customer_phone' => '9811122334',
            'shipping_address' => '12 MG Road',
            'city' => 'Kochi',
            'state' => 'Kerala',
            'pincode' => '682001',
            'payment_method' => 'upi',
        ]);
        $order = \App\Models\JewelleryOrder::latest('id')->first();
        $orderRes->assertRedirect(route('jewellery.order.confirmation', $order->order_number));
        $orderRes->assertSessionHas('auto_admin_whatsapp_url');

        $confirmPage = $this->actingAs($customer)->get(route('jewellery.order.confirmation', $order->order_number));
        $confirmPage->assertStatus(200);
        $confirmPage->assertSee('Send Details to Admin WhatsApp');
        $confirmPage->assertSee('https://wa.me/919876543210', false);

        // Verify item image URL is included in the Admin WhatsApp share message
        $orderWaUrl = \App\Services\WhatsAppNotificationService::adminOrderAlertUrl($order);
        $this->assertStringContainsString(rawurlencode($item->image_url), $orderWaUrl);

        // 2. Old Gold Selling -> Flashes auto_admin_whatsapp_url for Admin
        $oldGoldRes = $this->post(route('jewellery.old_gold.submit'), [
            'customer_name' => 'Kavya Menon',
            'customer_mobile' => '9444011223',
            'item_description' => 'Old Gold Chain',
            'gross_weight' => 16.0,
            'stone_wax_deduction' => 0.0,
            'touch_purity' => 91.6,
            'exchange_type' => 'cash_payout',
        ]);
        $oldGoldRes->assertSessionHas('old_gold_whatsapp_url');
        $oldGoldRes->assertSessionHas('auto_admin_whatsapp_url');

        // 3. Cash Cutting -> Flashes auto_admin_whatsapp_url & Voucher shows Admin WhatsApp link
        $ccRes = $this->actingAs($customer)->post(route('jewellery.cash_cutting.book'), [
            'trade_type' => 'buy',
            'cash_amount' => 125000,
            'payment_method' => 'upi',
            'upi_transaction_id' => 'UTR12345678909',
            'upi_id' => 'customer@okicici',
            'delivery_preference' => 'store_pickup',
        ]);
        $ccRes->assertSessionHas('auto_admin_whatsapp_url');
        $ccBooking = \App\Models\CashCuttingBooking::latest('id')->first();
        $ccVoucher = $this->actingAs($customer)->get(route('jewellery.cash_cutting.voucher', $ccBooking->booking_number));
        $ccVoucher->assertStatus(200);
        $ccVoucher->assertSee('Send Details to Admin WhatsApp');

        // 4. Admin Pages -> Show item images, search by Order ID, manual Confirm Paid, and WhatsApp (no QR / instant UPI)
        $adminOrders = $this->actingAs($admin)->get(route('admin.orders.index', ['search' => $order->order_number]));
        $adminOrders->assertStatus(200);
        $adminOrders->assertSee('Search Order');
        $adminOrders->assertSee($order->order_number);
        $adminOrders->assertSee($item->image_url);
        $adminOrders->assertSee('Verify Payment');
        $adminOrders->assertSee('WhatsApp');
        $adminOrders->assertDontSee('Send QR');
        $adminOrders->assertSee('https://wa.me/919811122334', false);

        $adminOrderShow = $this->actingAs($admin)->get(route('admin.orders.show', $order->id));
        $adminOrderShow->assertStatus(200);
        $adminOrderShow->assertSee($item->image_url);
        $adminOrderShow->assertSee('Verify Payment');
        $adminOrderShow->assertDontSee('Payment Scanner (QR)');

        // Admin manually verifies payment
        $confirmPayRes = $this->actingAs($admin)->post(route('admin.orders.confirm_payment', $order->id));
        $confirmPayRes->assertRedirect();
        $order->refresh();
        $this->assertEquals('verified', $order->payment_status);
        $this->assertEquals('confirmed', $order->order_status);

        // Verify WhatsApp URL to customer includes item image URL and does NOT include QR or upi://pay
        $customerWaUrl = \App\Services\WhatsAppNotificationService::customerPaymentQrUrl(
            $order->customer_phone,
            $order->customer_name,
            $order->order_number,
            (float) $order->grand_total,
            'Jewellery Order',
            $order
        );
        $this->assertStringContainsString(rawurlencode($item->image_url), $customerWaUrl);
        $this->assertStringNotContainsString(rawurlencode('upi://pay'), $customerWaUrl);

        $adminCashCut = $this->actingAs($admin)->get(route('admin.cash_cutting.index'));
        $adminCashCut->assertStatus(200);
        $adminCashCut->assertSee('WhatsApp');
        $adminCashCut->assertDontSee('Send QR');

        $adminOldGold = $this->actingAs($admin)->get(route('admin.old_gold.index'));
        $adminOldGold->assertStatus(200);
        $adminOldGold->assertSee('WhatsApp');
        $adminOldGold->assertSee('https://wa.me/919444011223', false);
    }

    /**
     * Test customer and admin editable profiles and password updates.
     */
    public function test_customer_and_admin_can_edit_profile_and_password(): void
    {
        $customer = User::where('email', 'customer@rcjewellery.com')->first();
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($customer);
        $this->assertNotNull($admin);

        // 1. Customer views and updates their profile
        $custProfile = $this->actingAs($customer)->get(route('profile.edit'));
        $custProfile->assertStatus(200);
        $custProfile->assertSee('Personal, KYC &amp; Delivery Details', false);

        $custUpdate = $this->actingAs($customer)->put(route('profile.update'), [
            'name' => 'Priya Nair',
            'email' => 'customer@rcjewellery.com',
            'phone' => '+91 98111 99999',
            'pan_number' => 'abcde1234f',
            'address' => '45 Marine Drive',
            'city' => 'Kochi',
            'state' => 'Kerala',
            'pincode' => '682031',
        ]);
        $custUpdate->assertRedirect();

        $customer->refresh();
        $this->assertEquals('Priya Nair', $customer->name);
        $this->assertEquals('ABCDE1234F', $customer->pan_number);
        $this->assertEquals('Kochi', $customer->city);

        // Customer updates password
        $custPass = $this->actingAs($customer)->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ]);
        $custPass->assertRedirect();
        $customer->refresh();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpass123', $customer->password));

        // 2. Admin views and updates their profile
        $adminProfile = $this->actingAs($admin)->get(route('admin.profile.edit'));
        $adminProfile->assertStatus(200);
        $adminProfile->assertSee('Edit Administrator Details');

        $adminUpdate = $this->actingAs($admin)->put(route('admin.profile.update'), [
            'name' => 'RC Chief Admin',
            'email' => 'admin@rcjewellery.com',
            'phone' => '+91 98765 11111',
            'bio' => 'Managing Bullion & Gold Operations',
        ]);
        $adminUpdate->assertRedirect();

        $admin->refresh();
        $this->assertEquals('RC Chief Admin', $admin->name);
        $this->assertEquals('Managing Bullion & Gold Operations', $admin->bio);

        // Admin updates password
        $adminPass = $this->actingAs($admin)->put(route('admin.profile.password'), [
            'current_password' => 'password',
            'password' => 'adminpass123',
            'password_confirmation' => 'adminpass123',
        ]);
        $adminPass->assertRedirect();
        $admin->refresh();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('adminpass123', $admin->password));
    }

    /**
     * Test separate Making Charge (MC) setup for each Touch Base (92 to 105).
     */
    public function test_admin_can_update_making_charges_for_each_touch_separately(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $catIndex = $this->actingAs($admin)->get(route('admin.categories.index'));
        $catIndex->assertStatus(200);
        $catIndex->assertSee('Touch MC Setup (92–105)');
        $catIndex->assertSee('Separate Making Charge (MC) Setup per Touch');
        $catIndex->assertSee('Categories in Touch 95');
        $catIndex->assertSee('Touch 95 Categorized Items');

        $response = $this->actingAs($admin)->post(route('admin.categories.touch_mc'), [
            'touches' => [
                92 => [
                    'making_charge_type' => 'percentage',
                    'making_charge_value' => 7.50,
                    'min_making_charge' => 500,
                ],
                95 => [
                    'making_charge_type' => 'percentage',
                    'making_charge_value' => 11.25,
                    'min_making_charge' => null,
                ],
                100 => [
                    'making_charge_type' => 'per_gram',
                    'making_charge_value' => 220.00,
                    'min_making_charge' => null,
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.categories.index'));

        $t92 = JewelleryCategory::touchCategories()->where('touch_value', 92)->first();
        $t95 = JewelleryCategory::touchCategories()->where('touch_value', 95)->first();
        $t100 = JewelleryCategory::touchCategories()->where('touch_value', 100)->first();

        $this->assertEquals('percentage', $t92->making_charge_type);
        $this->assertEquals(7.50, (float) $t92->making_charge_value);
        $this->assertEquals(500.00, (float) $t92->min_making_charge);

        $this->assertEquals('percentage', $t95->making_charge_type);
        $this->assertEquals(11.25, (float) $t95->making_charge_value);

        $this->assertEquals('per_gram', $t100->making_charge_type);
        $this->assertEquals(220.00, (float) $t100->making_charge_value);
    }

    /**
     * Test that checkout saves entered address as user's default and shows Edit button on next checkout.
     */
    public function test_checkout_saves_user_default_address_and_shows_edit_button(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $customer->update([
            'address' => null,
            'city' => null,
            'state' => null,
            'pincode' => null,
        ]);

        $item = JewelleryItem::firstOrFail();

        // 1. Add item to cart and place order
        $this->actingAs($customer)->post(route('jewellery.cart.add'), [
            'jewellery_item_id' => $item->id,
            'quantity' => 1,
        ]);

        $orderRes = $this->actingAs($customer)->post(route('jewellery.order.place'), [
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => '+91 98765 44332',
            'shipping_address' => '42 MG Road, Ravipuram',
            'city' => 'Kochi',
            'state' => 'Kerala',
            'pincode' => '682016',
            'payment_method' => 'cod',
        ]);
        $orderRes->assertRedirect();

        // 2. Verify user's default address was saved
        $customer->refresh();
        $this->assertEquals('42 MG Road, Ravipuram', $customer->address);
        $this->assertEquals('Kochi', $customer->city);
        $this->assertEquals('Kerala', $customer->state);
        $this->assertEquals('682016', $customer->pincode);
        $this->assertEquals('+91 98765 44332', $customer->phone);

        // 3. Visit checkout again -> shows Default Address and Edit Address button
        $this->actingAs($customer)->post(route('jewellery.cart.add'), [
            'jewellery_item_id' => $item->id,
            'quantity' => 1,
        ]);

        $checkoutPage = $this->actingAs($customer)->get(route('jewellery.checkout'));
        $checkoutPage->assertStatus(200);
        $checkoutPage->assertSee('Default Address');
        $checkoutPage->assertSee('Edit Address');
        $checkoutPage->assertSee('42 MG Road, Ravipuram');
    }

    /**
     * Test admin can set customer digital gold sell rate on 24K Cash Cutting page.
     */
    public function test_admin_can_update_customer_digital_gold_sell_rate_in_cash_cutting(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $adminPage = $this->actingAs($admin)->get(route('admin.cash_cutting.index'));
        $adminPage->assertStatus(200);
        $adminPage->assertSee('Customer Digital Gold Sell Rate');

        $updateRes = $this->actingAs($admin)->post(route('admin.cash_cutting.rate'), [
            'cash_cutting_rate' => 12600,
            'cash_cutting_sell_rate' => 12520,
        ]);
        $updateRes->assertRedirect();

        $this->assertEquals(12600.00, MetalRate::getCashCuttingRate24k());
        $this->assertEquals(12520.00, MetalRate::getCashCuttingSellRate24k());
    }

    /**
     * Test 24K Cash Cutting supports Credit Card Make Payment with verification.
     */
    public function test_cash_cutting_supports_credit_card_make_payment_and_verification(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        // Missing card details should fail validation
        $badCard = $this->actingAs($customer)->post(route('jewellery.cash_cutting.book'), [
            'trade_type' => 'buy',
            'cash_amount' => 125000,
            'payment_method' => 'credit_card',
            'card_holder' => '',
            'card_last4' => '12',
            'delivery_preference' => 'store_pickup',
        ]);
        $badCard->assertSessionHasErrors('card_last4');

        // Valid Credit Card Make Payment -> held in pending_verification until Admin verifies
        $goodCard = $this->actingAs($customer)->post(route('jewellery.cash_cutting.book'), [
            'trade_type' => 'buy',
            'cash_amount' => 125000,
            'payment_method' => 'credit_card',
            'card_holder' => 'Priya Sharma',
            'card_last4' => '4242',
            'card_reference' => 'AUTH998877',
            'delivery_preference' => 'store_pickup',
        ]);
        $goodCard->assertRedirect();

        $booking = \App\Models\CashCuttingBooking::where('upi_transaction_id', 'AUTH998877')->first();
        $this->assertNotNull($booking);
        $this->assertEquals('credit_card', $booking->payment_method);
        $this->assertEquals('pending_verification', $booking->payment_status);

        // Admin verifies Credit Card payment
        $this->actingAs($admin)->post(route('admin.cash_cutting.verify_upi', $booking->id))->assertRedirect();
        $booking->refresh();
        $this->assertEquals('paid', $booking->payment_status);
        $this->assertEquals('confirmed', $booking->booking_status);
    }

    /**
     * Test landing page shows 24K/22K/18K/Silver rates, 5 touch presets, and checkout supports Exchange Old Gold.
     */
    public function test_landing_rates_and_checkout_old_gold_exchange(): void
    {
        $home = $this->get(route('jewellery.home'));
        $home->assertStatus(200);
        $home->assertSee('24K Gold');
        $home->assertSee('22K Gold');
        $home->assertSee('18K Gold');
        $home->assertSee('Silver');
        $home->assertSee('999');
        $home->assertSee('995');
        $home->assertSee('916');

        $customer = User::where('role', 'customer')->firstOrFail();
        $item = JewelleryItem::firstOrFail();
        $itemPrice = (float) $item->calculated_price;

        $this->actingAs($customer)->post(route('jewellery.cart.add'), [
            'jewellery_item_id' => $item->id,
            'quantity' => 1,
        ]);

        $checkout = $this->actingAs($customer)->get(route('jewellery.checkout'));
        $checkout->assertStatus(200);
        $checkout->assertSee('Exchange Old Gold');

        $orderRes = $this->actingAs($customer)->post(route('jewellery.order.place'), [
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => '+91 98765 44332',
            'shipping_address' => '42 MG Road, Ravipuram',
            'city' => 'Kochi',
            'state' => 'Kerala',
            'pincode' => '682016',
            'payment_method' => 'cod',
            'exchange_old_gold' => '1',
            'exchange_touch_purity' => '91.6',
            'exchange_gold_weight' => '2.0',
            'exchange_deduction_weight' => '0',
        ]);
        $orderRes->assertRedirect();

        $order = \App\Models\JewelleryOrder::latest('id')->firstOrFail();
        $this->assertLessThan($itemPrice, (float) $order->grand_total);
        $this->assertStringContainsString('Old Gold Exchange', (string) $order->notes);

        $this->assertDatabaseHas('old_gold_evaluations', [
            'customer_mobile' => '+91 98765 44332',
            'exchange_type' => 'exchange_jewellery',
            'gross_weight' => 2.0,
        ]);
    }

    /**
     * Test admin can configure both Old Gold Buying & Selling rates on Old Gold & Metal Rates pages.
     */
    public function test_admin_can_update_old_gold_buying_and_selling_rates(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $oldGoldPage = $this->actingAs($admin)->get(route('admin.old_gold.index'));
        $oldGoldPage->assertStatus(200);
        $oldGoldPage->assertSee('Old Gold Selling Rate');

        $this->actingAs($admin)->post(route('admin.old_gold.rate'), [
            'old_gold_buying_rate' => 12350,
            'old_gold_selling_rate' => 12490,
        ])->assertRedirect();

        $this->assertEquals(12350.00, MetalRate::getOldGoldBuyingRate24k());
        $this->assertEquals(12490.00, MetalRate::getOldGoldSellingRate24k());

        $metalRatesPage = $this->actingAs($admin)->get(route('admin.metal-rates.index'));
        $metalRatesPage->assertStatus(200);
        $metalRatesPage->assertSee('Old Gold Selling Rate');
    }
}
