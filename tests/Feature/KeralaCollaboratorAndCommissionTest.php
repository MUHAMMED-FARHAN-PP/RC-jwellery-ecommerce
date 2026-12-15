<?php

namespace Tests\Feature;

use App\Models\Collaborator;
use App\Models\CollaboratorCommission;
use App\Models\JewelleryCategory;
use App\Models\JewelleryItem;
use App\Models\KeralaArea;
use App\Models\MetalRate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeralaCollaboratorAndCommissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\JewelleryStoreSeeder::class);
    }

    public function test_all_140_kerala_places_across_14_districts_are_seeded_and_only_one_collaborator_per_place_is_allowed(): void
    {
        KeralaArea::ensureSeeded();
        $this->assertEquals(140, KeralaArea::count());
        $this->assertEquals(14, KeralaArea::distinct('district')->count('district'));

        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $aluva = KeralaArea::where('name', 'Aluva')->firstOrFail();

        $res1 = $this->actingAs($admin)->post(route('admin.collaborators.store'), [
            'name' => 'Aluva Partner',
            'email' => 'aluva@rcjewellery.com',
            'password' => 'secret123',
            'area_id' => $aluva->id,
            'shop_name' => 'Aluva Gold Palace',
            'phone' => '9876543210',
            'latitude' => 10.105000,
            'longitude' => 76.358000,
            'service_radius_km' => 15,
            'commission_percent' => 2.5,
        ]);

        $res1->assertRedirect(route('admin.collaborators.index'));
        $this->assertDatabaseHas('collaborators', [
            'area_id' => $aluva->id,
            'shop_name' => 'Aluva Gold Palace',
            'latitude' => 10.105000,
            'longitude' => 76.358000,
        ]);

        // Second collaborator in the exact same area must be rejected
        $res2 = $this->actingAs($admin)->post(route('admin.collaborators.store'), [
            'name' => 'Aluva Duplicate',
            'email' => 'aluva2@rcjewellery.com',
            'password' => 'secret123',
            'area_id' => $aluva->id,
            'shop_name' => 'Duplicate Shop',
            'phone' => '9876500000',
            'service_radius_km' => 15,
            'commission_percent' => 2.0,
        ]);

        $res2->assertSessionHasErrors('area_id');
        $this->assertEquals(1, Collaborator::where('area_id', $aluva->id)->count());
    }

    public function test_collaborator_can_add_touch_base_product_with_price_locked_to_super_admin_and_cannot_edit_touch_categories(): void
    {
        KeralaArea::ensureSeeded();
        $area = KeralaArea::where('name', 'Kottayam')->firstOrFail();
        $collabUser = User::factory()->create(['role' => 'collaborator', 'is_active' => true]);
        $collab = Collaborator::create([
            'user_id' => $collabUser->id,
            'area_id' => $area->id,
            'shop_name' => 'Kottayam Royal Jewels',
            'phone' => '9847001122',
            'latitude' => $area->latitude,
            'longitude' => $area->longitude,
            'service_radius_km' => 20,
            'commission_percent' => 3.0,
            'is_active' => true,
        ]);

        $itemCat = JewelleryCategory::itemCategories()->firstOrFail();
        $touchCat = JewelleryCategory::touchCategories()->firstOrFail();

        // Collaborator tries to override making_charge_value to 99%, server locks to Super Admin touch category
        $storeRes = $this->actingAs($collabUser)->post(route('admin.products.store'), [
            'jewellery_category_id' => $itemCat->id,
            'touch_category_id' => $touchCat->id,
            'name' => 'Collab Touch Necklace',
            'metal_type' => 'gold',
            'purity' => '22K',
            'gross_weight' => 10.0,
            'stone_weight' => 0.0,
            'making_charge_type' => 'percentage',
            'making_charge_value' => 99.0,
            'gender' => 'women',
            'stock_quantity' => 3,
        ]);

        $storeRes->assertRedirect(route('admin.products.index'));

        $created = JewelleryItem::where('name', 'Collab Touch Necklace')->firstOrFail();
        $this->assertEquals($collab->id, $created->collaborator_id);
        $this->assertEquals($touchCat->id, $created->touch_category_id);
        $this->assertEquals((float) $touchCat->making_charge_value, (float) $created->making_charge_value);

        // Collaborator is blocked from Super Admin-only Touch Categories & Commission pages
        $this->actingAs($collabUser)->get(route('admin.categories.index'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($collabUser)->get(route('admin.commissions.index'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_nearest_radius_shop_finder_and_super_admin_commission_page(): void
    {
        KeralaArea::ensureSeeded();
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $ernakulam = KeralaArea::where('name', 'Aluva')->firstOrFail();
        $kannur = KeralaArea::where('name', 'Kannur')->first();
        if (!$kannur) {
            $kannur = KeralaArea::where('name', 'Thalassery')->firstOrFail();
        }

        $u1 = User::factory()->create(['role' => 'collaborator', 'is_active' => true]);
        $c1 = Collaborator::create([
            'user_id' => $u1->id,
            'area_id' => $ernakulam->id,
            'shop_name' => 'Aluva Partner Jewellers',
            'phone' => '9895001122',
            'latitude' => $ernakulam->latitude,
            'longitude' => $ernakulam->longitude,
            'service_radius_km' => 15,
            'commission_percent' => 2.5,
            'is_active' => true,
        ]);

        $u2 = User::factory()->create(['role' => 'collaborator', 'is_active' => true]);
        $c2 = Collaborator::create([
            'user_id' => $u2->id,
            'area_id' => $kannur->id,
            'shop_name' => 'Malabar Partner Jewellers',
            'phone' => '9895003344',
            'latitude' => $kannur->latitude,
            'longitude' => $kannur->longitude,
            'service_radius_km' => 15,
            'commission_percent' => 2.5,
            'is_active' => true,
        ]);

        // Nearest to Angamaly (near Aluva) should rank Aluva Partner Jewellers first & within radius
        $angamaly = KeralaArea::where('name', 'Angamaly')->firstOrFail();
        $nearestJson = $this->getJson(route('jewellery.nearest_shops.index', ['area_id' => $angamaly->id]));
        $nearestJson->assertStatus(200)
            ->assertJsonPath('collaborators.0.id', $c1->id)
            ->assertJsonPath('collaborators.0.within_radius', true);

        // Customer GPS location fetch recommends nearest within-radius shop and stores it in session
        $locRes = $this->postJson(route('jewellery.customer_location.set'), [
            'lat' => $ernakulam->latitude,
            'lng' => $ernakulam->longitude,
        ]);
        $locRes->assertStatus(200)
            ->assertJsonPath('recommended_shop.id', $c1->id)
            ->assertJsonPath('recommended_shop.within_radius', true);
        $this->assertEquals($c1->id, session('selected_collaborator_id'));

        // Old gold submission attributed to c1 generates commission
        $ogRes = $this->post(route('jewellery.old_gold.submit'), [
            'collaborator_id' => $c1->id,
            'customer_name' => 'Ramesh Nair',
            'customer_mobile' => '9847123456',
            'gross_weight' => 10.0,
            'stone_wax_deduction' => 0.0,
            'touch_purity' => 91.6,
            'exchange_type' => 'exchange_jewellery',
        ]);
        $ogRes->assertRedirect();

        $comm = CollaboratorCommission::where('collaborator_id', $c1->id)
            ->where('transaction_type', 'old_gold_buy')
            ->first();
        $this->assertNotNull($comm);
        $this->assertEquals('pending', $comm->status);

        // Super Admin Commission Page & Mark Paid
        $this->actingAs($admin)->get(route('admin.commissions.index'))
            ->assertStatus(200)
            ->assertSee('Aluva Partner Jewellers')
            ->assertSee($comm->reference_number);

        $this->actingAs($admin)->post(route('admin.commissions.mark_paid', $comm))
            ->assertRedirect();
        $this->assertEquals('paid', $comm->fresh()->status);

        // Collaborator / Admin physically inspects and re-edits weight & touch, recalculating payout & commission
        $eval = \App\Models\OldGoldEvaluation::where('collaborator_id', $c1->id)->firstOrFail();
        $verifyRes = $this->actingAs($u1)->post(route('admin.old_gold.verify_buy', $eval), [
            'gross_weight' => 8.5,
            'stone_wax_deduction' => 0.5,
            'touch_purity' => 85.0,
            'exchange_type' => 'cash_payout',
            'status' => 'completed',
            'admin_notes' => 'XRF verified 85%, transferred via NEFT',
        ]);
        $verifyRes->assertRedirect();
        $eval->refresh();
        $this->assertEquals(8.5, (float) $eval->gross_weight);
        $this->assertEquals(85.0, (float) $eval->touch_purity);
        $this->assertEquals('completed', $eval->status);
        $this->assertEquals((float) $eval->total_exchange_value, (float) $comm->fresh()->gross_amount);

        // Admin/Collaborator viewing storefront does NOT see nearest-shop banner
        $this->actingAs($admin)->get(route('jewellery.home'))->assertDontSee('id="nearest-shop-banner"', false);
    }

    public function test_customer_enquiry_routes_to_nearest_shop_whatsapp_and_collaborator_inquiries_list(): void
    {
        KeralaArea::ensureSeeded();
        \App\Models\Setting::set('whatsapp_number', '919999900000'); // Super Admin number

        $aluva = KeralaArea::where('name', 'Aluva')->firstOrFail();
        $kannur = KeralaArea::where('name', 'Kannur')->firstOrFail();

        $uAluva = User::factory()->create(['role' => 'collaborator', 'is_active' => true]);
        $cAluva = Collaborator::create([
            'user_id' => $uAluva->id,
            'area_id' => $aluva->id,
            'shop_name' => 'Aluva Nearest Jewels',
            'phone' => '9895111222',
            'whatsapp_number' => '919895111222',
            'latitude' => $aluva->latitude,
            'longitude' => $aluva->longitude,
            'service_radius_km' => 15,
            'commission_percent' => 2.5,
            'is_active' => true,
        ]);

        $uKannur = User::factory()->create(['role' => 'collaborator', 'is_active' => true]);
        Collaborator::create([
            'user_id' => $uKannur->id,
            'area_id' => $kannur->id,
            'shop_name' => 'Kannur Far Jewels',
            'phone' => '9895333444',
            'whatsapp_number' => '919895333444',
            'latitude' => $kannur->latitude,
            'longitude' => $kannur->longitude,
            'service_radius_km' => 15,
            'commission_percent' => 2.5,
            'is_active' => true,
        ]);

        // Customer near Aluva submits an enquiry with live GPS coordinates
        $inqRes = $this->post(route('jewellery.inquiry.store'), [
            'name' => 'Anjali Menon',
            'phone' => '9847009988',
            'inquiry_type' => 'product_inquiry',
            'preferred_purity' => '22K',
            'message' => 'Need 22K necklace details',
            'lat' => $aluva->latitude,
            'lng' => $aluva->longitude,
        ]);

        $inqRes->assertRedirect();
        $targetLocation = $inqRes->headers->get('Location');
        $this->assertStringContainsString('https://wa.me/919895111222', (string) $targetLocation);
        $this->assertStringNotContainsString('919999900000', (string) $targetLocation);

        $this->assertDatabaseHas('jewellery_inquiries', [
            'name' => 'Anjali Menon',
            'collaborator_id' => $cAluva->id,
        ]);

        // Aluva collaborator sees the enquiry in their /admin/inquiries
        $this->actingAs($uAluva)->get(route('admin.inquiries.index'))
            ->assertStatus(200)
            ->assertSee('Anjali Menon');

        // Kannur collaborator does NOT see Aluva's customer enquiry
        $this->actingAs($uKannur)->get(route('admin.inquiries.index'))
            ->assertStatus(200)
            ->assertDontSee('Anjali Menon');

        // Login as Aluva shop user redirects straight to their admin panel (/admin/dashboard)
        $uAluva->update(['password' => bcrypt('shoppass123')]);
        $loginRes = $this->post('/login', [
            'email' => $uAluva->email,
            'password' => 'shoppass123',
        ]);
        $loginRes->assertRedirect(route('admin.dashboard'));

        // Create an order for Kannur shop; Aluva shop must NOT see Kannur's order or count on dashboard/orders
        $kannurCollab = Collaborator::where('user_id', $uKannur->id)->firstOrFail();
        $kannurOrder = \App\Models\JewelleryOrder::create([
            'order_number' => 'RCJ-KNR-001',
            'collaborator_id' => $kannurCollab->id,
            'customer_name' => 'Kannur Exclusive Buyer',
            'customer_email' => 'buyer@kannur.com',
            'customer_phone' => '9847998877',
            'shipping_address' => 'Main Road',
            'city' => 'Kannur',
            'state' => 'Kerala',
            'pincode' => '670001',
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'order_status' => 'pending',
            'gold_total' => 50000,
            'making_charge_total' => 5000,
            'stone_total' => 0,
            'tax_percent' => 3,
            'tax_total' => 1650,
            'grand_total' => 56650,
        ]);

        $this->actingAs($uAluva)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Anjali Menon')
            ->assertDontSee('Kannur Exclusive Buyer')
            ->assertDontSee("Edit Today's Rates")
            ->assertDontSee('Update Daily Rates');

        $this->actingAs($uAluva)->get(route('admin.orders.index'))
            ->assertStatus(200)
            ->assertDontSee('Kannur Exclusive Buyer');

        $this->actingAs($uAluva)->get(route('admin.orders.show', $kannurOrder))
            ->assertStatus(403);
    }

    public function test_advance_payment_checkout_routes_enquiry_to_item_shop_and_super_admin_sees_all(): void
    {
        KeralaArea::ensureSeeded();
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $aluva = KeralaArea::where('name', 'Aluva')->firstOrFail();

        $shopUser = User::factory()->create(['role' => 'collaborator', 'is_active' => true]);
        $shop = Collaborator::create([
            'user_id' => $shopUser->id,
            'area_id' => $aluva->id,
            'shop_name' => 'Aluva Advance Jewels',
            'phone' => '9895777888',
            'latitude' => $aluva->latitude,
            'longitude' => $aluva->longitude,
            'service_radius_km' => 15,
            'commission_percent' => 2.0,
            'is_active' => true,
        ]);

        $itemCat = JewelleryCategory::itemCategories()->firstOrFail();
        $touchCat = JewelleryCategory::touchCategories()->firstOrFail();
        $shopItem = JewelleryItem::create([
            'jewellery_category_id' => $itemCat->id,
            'touch_category_id' => $touchCat->id,
            'collaborator_id' => $shop->id,
            'name' => 'Aluva Shop Gold Chain',
            'slug' => 'aluva-shop-gold-chain',
            'sku' => 'ALV-001',
            'metal_type' => 'gold',
            'purity' => '22K',
            'gross_weight' => 8.0,
            'stone_weight' => 0.0,
            'net_gold_weight' => 8.0,
            'making_charge_type' => $touchCat->making_charge_type,
            'making_charge_value' => $touchCat->making_charge_value,
            'gender' => 'women',
            'stock_quantity' => 5,
            'is_available' => true,
        ]);

        // Add shop item to cart & checkout with Advance Payment
        $this->post(route('jewellery.cart.add'), [
            'jewellery_item_id' => $shopItem->id,
            'quantity' => 1,
        ])->assertRedirect();

        $placeRes = $this->post(route('jewellery.order.place'), [
            'customer_name' => 'Meera Nair',
            'customer_email' => 'meera@example.com',
            'customer_phone' => '9847556677',
            'shipping_address' => 'Periyar Nagar',
            'city' => 'Aluva',
            'state' => 'Kerala',
            'pincode' => '683101',
            'payment_method' => 'advance_payment',
            'advance_paid' => 15000,
        ]);
        $placeRes->assertRedirect();

        $order = \App\Models\JewelleryOrder::where('customer_name', 'Meera Nair')->firstOrFail();
        $this->assertEquals('advance_payment', $order->payment_method);
        $this->assertEquals(15000.0, (float) $order->advance_paid);
        $this->assertEquals((float) $order->grand_total - 15000.0, (float) $order->balance_due);
        $this->assertEquals($shop->id, $order->collaborator_id);

        // Shop user automatically gets the enquiry on their Enquiries page
        $this->actingAs($shopUser)->get(route('admin.inquiries.index'))
            ->assertStatus(200)
            ->assertSee('Meera Nair')
            ->assertSee('Aluva Shop Gold Chain');

        // Super Admin sees all shops' enquiries & shop name column
        $this->actingAs($admin)->get(route('admin.inquiries.index'))
            ->assertStatus(200)
            ->assertSee('Meera Nair')
            ->assertSee('Aluva Advance Jewels');
    }

    public function test_custom_jewellery_design_with_image_goes_to_super_admin_inquiries(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $this->get(route('jewellery.custom_design'))
            ->assertStatus(200)
            ->assertSee('Customize Your Jewellery With Your Preferred Image');

        \Illuminate\Support\Facades\Storage::fake('public');
        $fakeImage = \Illuminate\Http\UploadedFile::fake()->create('custom_necklace.jpg', 120, 'image/jpeg');

        $res = $this->post(route('jewellery.inquiry.store'), [
            'inquiry_type' => 'custom_design',
            'name' => 'Divya Krishnan',
            'phone' => '9847112233',
            'preferred_purity' => '22K',
            'desired_weight' => 24.0,
            'message' => 'Please craft this antique bridal haram',
            'reference_image' => $fakeImage,
        ]);
        $res->assertRedirect();

        $inquiry = \App\Models\JewelleryInquiry::where('name', 'Divya Krishnan')->firstOrFail();
        $this->assertNull($inquiry->collaborator_id);
        $this->assertNotNull($inquiry->reference_image);

        $this->actingAs($admin)->get(route('admin.inquiries.index'))
            ->assertStatus(200)
            ->assertSee('Divya Krishnan')
            ->assertSee('View Design Image');
    }
}
