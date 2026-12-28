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

        // Admin and Collaborator users are redirected away from customer landing pages to Admin Dashboard
        $this->actingAs($admin)->get(route('home'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('jewellery.home'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('jewellery.products.index'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('jewellery.custom_design'))->assertRedirect(route('admin.dashboard'));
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

        $selectedDate = now()->addDays(15)->format('Y-m-d');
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
            'advance_due_date' => $selectedDate,
        ]);
        $placeRes->assertRedirect();
        $redirectLocation = (string) $placeRes->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/919895777888?text=', $redirectLocation);
        $this->assertStringContainsString('QR%20code%20or%20Bank%20Account', $redirectLocation);

        $order = \App\Models\JewelleryOrder::where('customer_name', 'Meera Nair')->firstOrFail();
        $this->assertEquals('advance_payment', $order->payment_method);
        $this->assertEquals(15000.0, (float) $order->advance_paid);
        $this->assertEquals((float) $order->grand_total - 15000.0, (float) $order->balance_due);
        $this->assertEquals($selectedDate, $order->advance_due_date?->format('Y-m-d'));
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

        // Before verification, order confirmation page shows pending verification (NOT Order Confirmed)
        $this->get(route('jewellery.order.confirmation', $order->order_number))
            ->assertStatus(200)
            ->assertSee('Payment Verification Pending')
            ->assertDontSee('Order Confirmed &amp; Placed Successfully', false);

        // Customer submits UTR & payment proof for verification
        \Illuminate\Support\Facades\Storage::fake('public');
        $shopQrImg = \Illuminate\Http\UploadedFile::fake()->create('aluva_qr.png', 80, 'image/png');
        $this->actingAs($shopUser)->post(route('admin.orders.upi_qr'), [
            'upi_id' => 'aluva@okicici',
            'upi_qr' => $shopQrImg,
        ])->assertRedirect();

        $shop->refresh();
        $this->assertEquals('aluva@okicici', $shop->upi_id);
        $this->assertNotNull($shop->upi_qr);
        $this->get(route('jewellery.shop_qr', $shop))->assertStatus(200);

        $waCustomerUrl = \App\Services\WhatsAppNotificationService::customerPaymentQrUrl(
            $order->customer_phone,
            $order->customer_name,
            $order->order_number,
            (float) $order->grand_total,
            'Jewellery Order',
            $order
        );
        $this->assertStringContainsString('aluva%40okicici', $waCustomerUrl);
        $this->assertStringContainsString(rawurlencode(route('jewellery.shop_qr', $shop)), $waCustomerUrl);

        $proofImg = \Illuminate\Http\UploadedFile::fake()->create('upi_receipt.jpg', 100, 'image/jpeg');
        $this->post(route('jewellery.order.submit_payment', $order->order_number), [
            'payment_reference' => 'UTR-99887766',
            'payment_proof' => $proofImg,
        ])->assertRedirect();

        $order->refresh();
        $this->assertEquals('UTR-99887766', $order->payment_reference);
        $this->assertNotNull($order->payment_proof);

        // Seller sees UTR + proof, Advance Pending status, and verifies payment
        $this->actingAs($shopUser)->get(route('admin.orders.index'))
            ->assertStatus(200)
            ->assertSee('UTR-99887766')
            ->assertSee('View Proof')
            ->assertSee('Advance Status: Advance Pending')
            ->assertSee('Advance Payment')
            ->assertSee('Verify Payment');

        $this->actingAs($shopUser)->get(route('admin.orders.payment_proof', $order->id))
            ->assertStatus(200);

        $this->actingAs($shopUser)->post(route('admin.orders.confirm_payment', $order->id), [
            'payment_reference' => 'UTR-99887766',
        ])->assertRedirect();

        $order->refresh();
        $this->assertEquals('verified', $order->payment_status);
        $this->assertEquals('confirmed', $order->order_status);

        // Admin Orders & Dashboard show Advance Verified & Payment Status
        $this->actingAs($shopUser)->get(route('admin.orders.index'))
            ->assertStatus(200)
            ->assertSee('Advance Status: Advance Verified');

        // Super Admin sees Seller / Shop name on Customer Orders & Dashboard
        $this->actingAs($admin)->get(route('admin.orders.index'))
            ->assertStatus(200)
            ->assertSee('Seller / Shop')
            ->assertSee('Aluva Advance Jewels');

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Seller: Aluva Advance Jewels');

        $this->actingAs($shopUser)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Pay: Verified')
            ->assertSee('Adv: ₹15,000 (Verified)');

        // Inline payment_status update works without requiring order_status
        $this->actingAs($shopUser)->post(route('admin.orders.status', $order->id), [
            'payment_status' => 'paid',
        ])->assertRedirect();
        $order->refresh();
        $this->assertEquals('paid', $order->payment_status);

        $this->get(route('jewellery.order.confirmation', $order->order_number))
            ->assertStatus(200)
            ->assertSee('Order Confirmed &amp; Placed Successfully', false)
            ->assertSee('Payment Verified');

        // Customer My Orders page shows their order and hides other users' orders
        $customerUser = User::factory()->create(['role' => 'user', 'email' => 'meera@example.com']);
        $otherUser = User::factory()->create(['role' => 'user', 'email' => 'other@example.com']);

        $this->actingAs($customerUser)->get(route('jewellery.my_orders'))
            ->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('Order Confirmed (Payment Verified)');

        $this->actingAs($otherUser)->get(route('jewellery.my_orders'))
            ->assertStatus(200)
            ->assertDontSee($order->order_number);
    }

    public function test_custom_jewellery_design_with_image_goes_to_super_admin_inquiries(): void
    {
        KeralaArea::ensureSeeded();
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $area = KeralaArea::firstOrFail();
        $shopUser = User::factory()->create(['role' => 'collaborator', 'is_active' => true]);
        $shop = Collaborator::create([
            'user_id' => $shopUser->id,
            'area_id' => $area->id,
            'shop_name' => 'Hidden Shop On Custom Page',
            'phone' => '9895777888',
            'whatsapp_number' => '919895777888',
            'latitude' => $area->latitude,
            'longitude' => $area->longitude,
            'service_radius_km' => 15,
            'commission_percent' => 2.0,
            'is_active' => true,
        ]);

        // Even with a selected partner shop in session, customise page must NOT show the shop banner/list
        $this->withSession(['selected_collaborator_id' => $shop->id])
            ->get(route('jewellery.custom_design'))
            ->assertStatus(200)
            ->assertSee('Customize Your Jewellery With Your Preferred Image')
            ->assertDontSee('Hidden Shop On Custom Page');

        \Illuminate\Support\Facades\Storage::fake('public');
        $fakeImage = \Illuminate\Http\UploadedFile::fake()->create('custom_necklace.jpg', 120, 'image/jpeg');

        $res = $this->post(route('jewellery.inquiry.store'), [
            'inquiry_type' => 'custom_design',
            'preferred_reply_channel' => 'in_house_chat',
            'collaborator_id' => $shop->id,
            'name' => 'Divya Krishnan',
            'phone' => '9847112233',
            'preferred_purity' => '22K',
            'desired_weight' => 24.0,
            'message' => 'Please craft this antique bridal haram',
            'reference_image' => $fakeImage,
        ]);
        $inquiry = \App\Models\JewelleryInquiry::where('name', 'Divya Krishnan')->firstOrFail();
        $res->assertRedirect(route('jewellery.inquiries.chat', $inquiry->id));
        $this->assertNull($inquiry->collaborator_id);
        $this->assertNotNull($inquiry->reference_image);
        $this->assertEquals('in_house_chat', $inquiry->preferred_reply_channel);

        // Collaborator must NOT see custom design image or enquiry
        $this->actingAs($shopUser)->get(route('admin.inquiries.index'))
            ->assertStatus(200)
            ->assertDontSee('Divya Krishnan')
            ->assertDontSee('View Design Image');

        // Only Super Admin sees the custom design image, In-House Chat & WhatsApp options
        $this->actingAs($admin)->get(route('admin.inquiries.index'))
            ->assertStatus(200)
            ->assertSee('Divya Krishnan')
            ->assertSee('View Design Image')
            ->assertSee('In-House Chat (1)')
            ->assertSee('WhatsApp');

        // Super Admin can open the uploaded design image; collaborator gets 403
        $this->actingAs($admin)->get(route('admin.inquiries.design_image', $inquiry))
            ->assertStatus(200);
        $this->actingAs($shopUser)->get(route('admin.inquiries.design_image', $inquiry))
            ->assertStatus(403);

        // Super Admin replies via In-House Chat
        $this->actingAs($admin)->get(route('admin.inquiries.chat', $inquiry))
            ->assertStatus(200)
            ->assertSee('Reply via WhatsApp');

        $this->actingAs($admin)->post(route('admin.inquiries.reply', $inquiry), [
            'message' => 'We can craft this haram in 24g 22K gold within 12 days.',
        ])->assertRedirect();

        $inquiry->refresh();
        $this->assertEquals('responded', $inquiry->status);

        // Customer sees Super Admin's reply in In-House Chat, can view their design image, and can reply back
        auth()->logout();
        $this->withSession(['recent_inquiry_ids' => [$inquiry->id]])
            ->get(route('jewellery.inquiries.design_image', $inquiry))
            ->assertStatus(200);

        $this->withSession(['recent_inquiry_ids' => [$inquiry->id]])
            ->get(route('jewellery.inquiries.chat', $inquiry))
            ->assertStatus(200)
            ->assertSee('We can craft this haram in 24g 22K gold within 12 days.')
            ->assertSee(route('jewellery.inquiries.design_image', $inquiry))
            ->assertSee('Continue on WhatsApp');

        $this->withSession(['recent_inquiry_ids' => [$inquiry->id]])
            ->post(route('jewellery.inquiries.reply', $inquiry), [
                'message' => 'Great! Please proceed with the quote.',
            ])->assertRedirect();

        $this->assertEquals(3, $inquiry->messages()->count());

        // Recently replied chat appears first on the customer's /my-inquiries list
        $custUser = User::factory()->create(['role' => 'user', 'email' => 'divya@example.com']);
        $olderInq = \App\Models\JewelleryInquiry::create([
            'user_id' => $custUser->id,
            'name' => 'Divya Krishnan',
            'phone' => '9847112233',
            'email' => 'divya@example.com',
            'inquiry_type' => 'custom_design',
            'preferred_reply_channel' => 'in_house_chat',
            'message' => 'Older custom ring',
            'status' => 'new',
        ]);
        $newerInq = \App\Models\JewelleryInquiry::create([
            'user_id' => $custUser->id,
            'name' => 'Divya Krishnan',
            'phone' => '9847112233',
            'email' => 'divya@example.com',
            'inquiry_type' => 'custom_design',
            'preferred_reply_channel' => 'in_house_chat',
            'message' => 'Newer custom bangle',
            'status' => 'new',
        ]);

        \Illuminate\Support\Facades\DB::table('jewellery_inquiries')
            ->where('id', $olderInq->id)
            ->update(['created_at' => now()->subDays(2), 'updated_at' => now()->subDays(2)]);
        \Illuminate\Support\Facades\DB::table('jewellery_inquiries')
            ->where('id', $newerInq->id)
            ->update(['created_at' => now()->subHour(), 'updated_at' => now()->subHour()]);

        // Reply on the older inquiry so it becomes the most recently replied chat
        $this->actingAs($admin)->post(route('admin.inquiries.reply', $olderInq), [
            'message' => 'Updated quote for your older custom ring!',
        ])->assertRedirect();

        $listRes = $this->actingAs($custUser)->get(route('jewellery.inquiries.index'));
        $listRes->assertStatus(200);
        $listRes->assertSeeInOrder(['Older custom ring', 'Newer custom bangle']);
    }

    public function test_dashboard_inline_selling_and_buying_rates_update(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $collabUser = User::factory()->create(['role' => 'collaborator', 'is_active' => true]);

        $dash = $this->actingAs($admin)->get(route('admin.dashboard'));
        $dash->assertStatus(200)
            ->assertSee('Selling Rates (Per Gram)')
            ->assertSee('Buying Rates (Per Gram)')
            ->assertSee(route('admin.metal-rates.quick_update'));

        // Collaborator cannot update global rates
        $this->actingAs($collabUser)->post(route('admin.metal-rates.quick_update'), [
            'sell_24k' => 13000,
        ])->assertRedirect();

        // Super Admin updates both Selling and Buying rates inline from dashboard
        $res = $this->actingAs($admin)->post(route('admin.metal-rates.quick_update'), [
            'sell_24k' => 13000,
            'sell_22k' => 11915,
            'sell_cash_cut_24k' => 12950,
            'sell_old_gold_24k' => 12920,
            'sell_18k' => 9750,
            'sell_silver' => 112,
            'buy_24k' => 12850,
            'buy_22k' => 11700,
            'buy_cash_cut_24k' => 12880,
            'buy_old_gold_24k' => 12800,
            'buy_18k' => 9500,
            'buy_silver' => 104,
        ]);

        $res->assertRedirect(route('admin.dashboard'));

        $this->assertEquals(13000.0, MetalRate::getRate('gold', '24K'));
        $this->assertEquals(11915.0, MetalRate::getRate('gold', '22K'));
        $this->assertEquals(12950.0, MetalRate::getCashCuttingRate24k());
        $this->assertEquals(12920.0, MetalRate::getOldGoldSellingRate24k());
        $this->assertEquals(9750.0, MetalRate::getRate('gold', '18K'));
        $this->assertEquals(112.0, MetalRate::getRate('silver', '999'));

        $this->assertEquals(12850.0, MetalRate::getBuyingRate('gold', '24K'));
        $this->assertEquals(11700.0, MetalRate::getBuyingRate('gold', '22K'));
        $this->assertEquals(12880.0, MetalRate::getCashCuttingSellRate24k());
        $this->assertEquals(12800.0, MetalRate::getOldGoldBuyingRate24k());
        $this->assertEquals(9500.0, MetalRate::getBuyingRate('gold', '18K'));
        $this->assertEquals(104.0, MetalRate::getBuyingRate('silver', '999'));
    }
}
