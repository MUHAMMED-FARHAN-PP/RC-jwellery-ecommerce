<?php

namespace App\Http\Controllers\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\JewelleryItem;
use App\Models\JewelleryOrder;
use App\Models\JewelleryOrderItem;
use App\Models\MetalRate;
use App\Models\OldGoldEvaluation;
use App\Models\Setting;
use App\Services\JewelleryPriceCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class JewelleryCartController extends Controller
{
    /**
     * Show Cart with dynamic price calculation for each item
     */
    public function index(): View
    {
        $cart = session()->get('jewellery_cart', []);
        $cartItems = [];
        $totalGoldAmount = 0.00;
        $totalMakingCharge = 0.00;
        $totalStoneAmount = 0.00;
        $subtotal = 0.00;

        foreach ($cart as $id => $details) {
            $item = JewelleryItem::with('category')->find($id);
            if ($item && $item->is_available) {
                $calc = JewelleryPriceCalculator::calculateItemPrice($item);
                $qty = (int) ($details['quantity'] ?? 1);

                $itemSubtotal = $calc['subtotal'] * $qty;
                $itemTotal = $calc['final_price'] * $qty;

                $cartItems[] = [
                    'item' => $item,
                    'quantity' => $qty,
                    'calculation' => $calc,
                    'line_total' => $itemTotal,
                ];

                $totalGoldAmount += ($calc['gold_amount'] * $qty);
                $totalMakingCharge += ($calc['making_charge_amount'] * $qty);
                $totalStoneAmount += ($calc['stone_amount'] * $qty);
                $subtotal += $itemSubtotal;
            }
        }

        $gstPercent = (float) Setting::get('gst_rate', 3.00);
        $totalGst = round(($subtotal * $gstPercent) / 100, 2);
        $grandTotal = round($subtotal + $totalGst);

        $summary = [
            'total_gold_amount' => $totalGoldAmount,
            'total_making_charge' => $totalMakingCharge,
            'total_stone_amount' => $totalStoneAmount,
            'subtotal' => $subtotal,
            'tax_percent' => $gstPercent,
            'tax_amount' => $totalGst,
            'grand_total' => $grandTotal,
        ];

        $oldGoldBuyingRate24k = MetalRate::getOldGoldBuyingRate24k();
        $exchangeState = session('jewellery_exchange', [
            'enabled' => false,
            'touch_purity' => 91.6,
            'gross_weight' => 4.0,
            'deduction_weight' => 0.0,
        ]);

        return view('jewellery.cart.index', compact('cartItems', 'summary', 'oldGoldBuyingRate24k', 'exchangeState'));
    }

    /**
     * Add item to cart
     */
    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'jewellery_item_id' => 'required|exists:jewellery_items,id',
            'quantity' => 'nullable|integer|min:1|max:10',
        ]);

        $itemId = $request->input('jewellery_item_id');
        $qty = (int) ($request->input('quantity', 1));

        $item = JewelleryItem::findOrFail($itemId);

        $cart = session()->get('jewellery_cart', []);

        if (isset($cart[$itemId])) {
            $cart[$itemId]['quantity'] += $qty;
        } else {
            $cart[$itemId] = [
                'item_id' => $itemId,
                'quantity' => $qty,
                'name' => $item->name,
                'sku' => $item->sku,
            ];
        }

        session()->put('jewellery_cart', $cart);

        if ($request->boolean('exchange_old_gold')) {
            session()->put('jewellery_exchange', [
                'enabled' => true,
                'touch_purity' => (float) $request->input('exchange_touch_purity', 91.6),
                'gross_weight' => max(0.1, (float) $request->input('exchange_gold_weight', 4.0)),
                'deduction_weight' => max(0, (float) $request->input('exchange_deduction_weight', 0.0)),
            ]);
        }

        if ($request->input('buy_now')) {
            return redirect()->route('jewellery.checkout');
        }

        return redirect()->back()->with('success', "{$item->name} added to your jewellery cart!");
    }

    /**
     * Update quantity or remove item
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'item_id' => 'required|exists:jewellery_items,id',
            'quantity' => 'required|integer|min:0|max:10',
        ]);

        $cart = session()->get('jewellery_cart', []);
        $itemId = $request->input('item_id');
        $qty = (int) $request->input('quantity');

        if ($qty <= 0) {
            unset($cart[$itemId]);
        } else {
            if (isset($cart[$itemId])) {
                $cart[$itemId]['quantity'] = $qty;
            }
        }

        session()->put('jewellery_cart', $cart);

        return redirect()->route('jewellery.cart')->with('success', 'Cart updated successfully.');
    }

    /**
     * Remove single item from cart
     */
    public function remove(int $id): RedirectResponse
    {
        $cart = session()->get('jewellery_cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('jewellery_cart', $cart);
        }

        return redirect()->route('jewellery.cart')->with('success', 'Item removed from cart.');
    }

    /**
     * Checkout page
     */
    public function checkout(): View|RedirectResponse
    {
        $cart = session()->get('jewellery_cart', []);
        if (empty($cart)) {
            return redirect()->route('jewellery.products.index')->with('info', 'Your cart is empty. Please select jewellery pieces first.');
        }

        $cartItems = [];
        $totalGoldAmount = 0.00;
        $totalMakingCharge = 0.00;
        $totalStoneAmount = 0.00;
        $subtotal = 0.00;

        foreach ($cart as $id => $details) {
            $item = JewelleryItem::with('category')->find($id);
            if ($item && $item->is_available) {
                $calc = JewelleryPriceCalculator::calculateItemPrice($item);
                $qty = (int) ($details['quantity'] ?? 1);

                $cartItems[] = [
                    'item' => $item,
                    'quantity' => $qty,
                    'calculation' => $calc,
                    'line_total' => $calc['final_price'] * $qty,
                ];

                $totalGoldAmount += ($calc['gold_amount'] * $qty);
                $totalMakingCharge += ($calc['making_charge_amount'] * $qty);
                $totalStoneAmount += ($calc['stone_amount'] * $qty);
                $subtotal += ($calc['subtotal'] * $qty);
            }
        }

        $gstPercent = (float) Setting::get('gst_rate', 3.00);
        $totalGst = round(($subtotal * $gstPercent) / 100, 2);
        $grandTotal = round($subtotal + $totalGst);

        $rates = MetalRate::getAllActive();
        $oldGoldBuyingRate24k = MetalRate::getOldGoldBuyingRate24k();

        if (request()->has('exchange_old_gold')) {
            session()->put('jewellery_exchange', [
                'enabled' => request()->boolean('exchange_old_gold'),
                'touch_purity' => (float) request()->input('exchange_touch_purity', 91.6),
                'gross_weight' => max(0.1, (float) request()->input('exchange_gold_weight', 4.0)),
                'deduction_weight' => max(0, (float) request()->input('exchange_deduction_weight', 0.0)),
            ]);
        }

        $exchangeState = session('jewellery_exchange', [
            'enabled' => false,
            'touch_purity' => 91.6,
            'gross_weight' => 4.0,
            'deduction_weight' => 0.0,
        ]);

        return view('jewellery.cart.checkout', compact(
            'cartItems',
            'totalGoldAmount',
            'totalMakingCharge',
            'totalStoneAmount',
            'subtotal',
            'gstPercent',
            'totalGst',
            'grandTotal',
            'rates',
            'oldGoldBuyingRate24k',
            'exchangeState'
        ));
    }

    /**
     * Place Jewellery Order with locked Gold Rate snapshot
     */
    public function placeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:1000',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'payment_method' => 'required|in:cod,upi,bank_transfer,store_pickup,advance_payment',
            'advance_paid' => 'nullable|numeric|min:0',
            'advance_due_date' => 'nullable|date|after_or_equal:today',
            'notes' => 'nullable|string|max:1000',
            'exchange_old_gold' => 'nullable|boolean',
            'exchange_touch_purity' => 'nullable|numeric|min:50|max:100',
            'exchange_gold_weight' => 'nullable|numeric|min:0.1|max:1000',
            'exchange_deduction_weight' => 'nullable|numeric|min:0|max:500',
        ]);

        $cart = session()->get('jewellery_cart', []);
        if (empty($cart)) {
            return redirect()->route('jewellery.products.index')->with('error', 'Cart is empty.');
        }

        // Snapshot of live rates at this exact second
        $ratesSnapshot = MetalRate::where('is_active', true)
            ->pluck('rate_per_gram', 'purity')
            ->toArray();

        $order = DB::transaction(function () use ($validated, $cart, $ratesSnapshot) {
            $orderNumber = 'RCJ-' . date('Ymd') . '-' . strtoupper(Str::random(5));

            $totalGoldAmount = 0.00;
            $totalMakingCharge = 0.00;
            $totalStoneAmount = 0.00;
            $subtotal = 0.00;
            $orderCollaboratorId = null;

            $order = JewelleryOrder::create([
                'order_number' => $orderNumber,
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'pincode' => $validated['pincode'],
                'payment_method' => $validated['payment_method'],
                'payment_status' => $validated['payment_method'] === 'cod' ? 'pending' : 'pending',
                'order_status' => 'pending',
                'gold_rates_snapshot' => $ratesSnapshot,
                'notes' => $validated['notes'] ?? null,
            ]);

            if (Auth::check()) {
                $user = Auth::user();
                $user->update([
                    'phone' => $validated['customer_phone'] ?: $user->phone,
                    'address' => $validated['shipping_address'],
                    'city' => $validated['city'],
                    'state' => $validated['state'],
                    'pincode' => $validated['pincode'],
                ]);
            }

            foreach ($cart as $id => $details) {
                $item = JewelleryItem::with('category')->find($id);
                if (! $item) {
                    continue;
                }
                if ($orderCollaboratorId === null && $item->collaborator_id) {
                    $orderCollaboratorId = $item->collaborator_id;
                }

                $qty = (int) ($details['quantity'] ?? 1);
                $calc = JewelleryPriceCalculator::calculateItemPrice($item);

                $itemGoldTotal = $calc['gold_amount'] * $qty;
                $itemMakingTotal = $calc['making_charge_amount'] * $qty;
                $itemStoneTotal = $calc['stone_amount'] * $qty;
                $itemSubtotal = $calc['subtotal'] * $qty;
                $itemTax = $calc['tax_amount'] * $qty;
                $itemTotal = $calc['final_price'] * $qty;

                JewelleryOrderItem::create([
                    'jewellery_order_id' => $order->id,
                    'jewellery_item_id' => $item->id,
                    'item_name' => $item->name,
                    'sku' => $item->sku,
                    'metal_type' => $item->metal_type,
                    'purity' => $item->purity,
                    'gross_weight' => $item->gross_weight,
                    'stone_weight' => $item->stone_weight,
                    'net_gold_weight' => $item->net_gold_weight,
                    'rate_per_gram_applied' => $calc['rate_per_gram'],
                    'gold_amount' => $itemGoldTotal,
                    'making_charge_type' => $calc['making_charge_type'],
                    'making_charge_rate' => $calc['making_charge_value'],
                    'making_charge_amount' => $itemMakingTotal,
                    'stone_amount' => $itemStoneTotal,
                    'subtotal_amount' => $itemSubtotal,
                    'tax_amount' => $itemTax,
                    'total_amount' => $itemTotal,
                    'quantity' => $qty,
                ]);

                $totalGoldAmount += $itemGoldTotal;
                $totalMakingCharge += $itemMakingTotal;
                $totalStoneAmount += $itemStoneTotal;
                $subtotal += $itemSubtotal;

                // Decrease stock
                $item->decrement('stock_quantity', $qty);
            }

            $gstPercent = (float) Setting::get('gst_rate', 3.00);
            $totalTax = round(($subtotal * $gstPercent) / 100, 2);
            $grandTotal = round($subtotal + $totalTax);
            $orderNotes = $validated['notes'] ?? '';

            if (!empty($validated['exchange_old_gold']) && !empty($validated['exchange_gold_weight'])) {
                $exchangeGross = (float) $validated['exchange_gold_weight'];
                $exchangeDed = (float) ($validated['exchange_deduction_weight'] ?? 0);
                $exchangeTouch = (float) ($validated['exchange_touch_purity'] ?? 91.6);
                $exchangeRate24k = MetalRate::getOldGoldBuyingRate24k();
                $meltingLossPercent = (float) Setting::get('old_gold_melting_loss_percent', '1.0');

                $exchangeCalc = JewelleryPriceCalculator::calculateOldGold(
                    $exchangeGross,
                    $exchangeDed,
                    $exchangeTouch,
                    $meltingLossPercent,
                    $exchangeRate24k
                );
                $exchangeCredit = (float) $exchangeCalc['exchange_value'];
                $grandTotal = max(0, round($grandTotal - $exchangeCredit));

                $exchangeNote = "[Old Gold Exchange: {$exchangeCalc['net_melting_weight']}g @ Touch {$exchangeTouch}% = -₹" . number_format($exchangeCredit) . "]";
                $orderNotes = trim($orderNotes . ' ' . $exchangeNote);

                OldGoldEvaluation::create([
                    'evaluation_number' => 'OGE-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
                    'customer_name' => $validated['customer_name'],
                    'customer_mobile' => $validated['customer_phone'],
                    'item_description' => "Old Gold Exchange on Order #{$orderNumber}",
                    'gross_weight' => $exchangeGross,
                    'stone_wax_deduction' => $exchangeDed,
                    'net_melting_weight' => $exchangeCalc['net_melting_weight'],
                    'touch_purity' => $exchangeTouch,
                    'melting_loss_percent' => $exchangeCalc['melting_loss_percent'],
                    'fine_gold_grams' => $exchangeCalc['fine_gold_weight'],
                    'applied_buying_rate' => $exchangeRate24k,
                    'total_exchange_value' => $exchangeCredit,
                    'cash_payout_value' => $exchangeCalc['cash_payout_value'],
                    'exchange_type' => 'exchange_jewellery',
                    'status' => 'pending',
                    'admin_notes' => "Linked to Order #{$orderNumber}",
                ]);
            }

            $advancePaid = 0.0;
            $advanceDueDate = null;
            if ($validated['payment_method'] === 'advance_payment' || !empty($validated['advance_paid'])) {
                $rawAdvance = (float) ($validated['advance_paid'] ?? round($grandTotal * 0.20));
                $advancePaid = min($grandTotal, max(0.0, round($rawAdvance, 2)));
                $advanceDueDate = $validated['advance_due_date'] ?? null;
            }
            $balanceDue = max(0.0, round($grandTotal - $advancePaid, 2));
            if ($advancePaid > 0) {
                $dateNote = $advanceDueDate ? " | Balance Date: {$advanceDueDate}" : '';
                $orderNotes = trim($orderNotes . " [Advance Paid: ₹" . number_format($advancePaid) . " | Balance Due: ₹" . number_format($balanceDue) . "{$dateNote}]");
            }

            $order->update([
                'collaborator_id' => $orderCollaboratorId ?? session('selected_collaborator_id'),
                'gold_total' => $totalGoldAmount,
                'making_charge_total' => $totalMakingCharge,
                'stone_total' => $totalStoneAmount,
                'tax_percent' => $gstPercent,
                'tax_total' => $totalTax,
                'grand_total' => $grandTotal,
                'advance_paid' => $advancePaid,
                'balance_due' => $balanceDue,
                'advance_due_date' => $advanceDueDate,
                'notes' => $orderNotes ?: null,
            ]);

            // Auto-create shop enquiry for selected product(s) so the shop owner & Super Admin both see it
            foreach ($cart as $id => $details) {
                $purchasedItem = JewelleryItem::find($id);
                if (!$purchasedItem) {
                    continue;
                }
                $targetCollabId = $purchasedItem->collaborator_id ?? $order->collaborator_id;
                if ($targetCollabId) {
                    \App\Models\JewelleryInquiry::create([
                        'jewellery_item_id' => $purchasedItem->id,
                        'collaborator_id' => $targetCollabId,
                        'name' => $validated['customer_name'],
                        'phone' => $validated['customer_phone'],
                        'email' => $validated['customer_email'],
                        'inquiry_type' => 'product_inquiry',
                        'desired_weight' => $purchasedItem->net_gold_weight,
                        'preferred_purity' => $purchasedItem->purity,
                        'message' => "Order #{$orderNumber} placed for {$purchasedItem->name}" . ($advancePaid > 0 ? " (Advance: ₹" . number_format($advancePaid) . ", Balance: ₹" . number_format($balanceDue) . ")" : ''),
                        'status' => 'new',
                    ]);
                }
            }

            if ($order->collaborator_id) {
                $collab = \App\Models\Collaborator::find($order->collaborator_id);
                if ($collab) {
                    $commPct = (float) $collab->commission_percent;
                    \App\Models\CollaboratorCommission::create([
                        'collaborator_id' => $collab->id,
                        'area_id' => $collab->area_id,
                        'jewellery_order_id' => $order->id,
                        'transaction_type' => 'jewellery_sale',
                        'reference_number' => $orderNumber,
                        'gross_amount' => $grandTotal,
                        'commission_percent' => $commPct,
                        'commission_amount' => round(($grandTotal * $commPct) / 100, 2),
                        'status' => 'pending',
                    ]);
                }
            }

            return $order;
        });

        // Clear cart and exchange state
        session()->forget(['jewellery_cart', 'jewellery_exchange']);

        $whatsappUrl = \App\Services\WhatsAppNotificationService::adminOrderAlertUrl($order);

        if ($validated['payment_method'] === 'advance_payment') {
            return redirect()->away($whatsappUrl);
        }

        return redirect()->route('jewellery.order.confirmation', $order->order_number)
            ->with('auto_admin_whatsapp_url', $whatsappUrl)
            ->with('success', 'Order request submitted! Your order will be confirmed once the seller/admin verifies your payment.');
    }

    /**
     * Order Confirmation Receipt
     */
    public function orderConfirmation(string $orderNumber): View
    {
        $order = JewelleryOrder::where('order_number', $orderNumber)
            ->with('items')
            ->firstOrFail();

        return view('jewellery.cart.confirmation', compact('order'));
    }

    /**
     * Customer My Orders page showing placed & pending-verification orders.
     */
    public function myOrders(): View
    {
        $user = auth()->user();

        $orders = JewelleryOrder::with(['items.item', 'collaborator.area'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('customer_email', $user->email);
                if (!empty($user->phone)) {
                    $q->orWhere('customer_phone', $user->phone);
                }
            })
            ->latest()
            ->paginate(10);

        return view('jewellery.cart.my_orders', compact('orders'));
    }

    /**
     * Customer submits UTR / Transaction Reference & optional payment screenshot for verification.
     */
    public function submitPaymentProof(Request $request, string $orderNumber): RedirectResponse
    {
        $order = JewelleryOrder::where('order_number', $orderNumber)->firstOrFail();

        $validated = $request->validate([
            'payment_reference' => 'required|string|max:100',
            'payment_proof' => 'nullable|image|max:5120',
        ]);

        $updateData = [
            'payment_reference' => trim($validated['payment_reference']),
        ];

        if ($request->hasFile('payment_proof')) {
            $updateData['payment_proof'] = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $order->update($updateData);

        return redirect()->back()->with('success', 'Payment reference submitted! Our team will verify your payment shortly.');
    }

    /**
     * Serve a partner shop's uploaded Payment QR image.
     */
    public function shopQr(\App\Models\Collaborator $collaborator): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        if (!$collaborator->upi_qr || !\Illuminate\Support\Facades\Storage::disk('public')->exists($collaborator->upi_qr)) {
            abort(404);
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->response($collaborator->upi_qr);
    }

    /**
     * Serve the main store's uploaded Payment QR image.
     */
    public function storeQr(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $qrPath = \App\Models\Setting::get('upi_qr', '');
        if (!$qrPath || !\Illuminate\Support\Facades\Storage::disk('public')->exists($qrPath)) {
            abort(404);
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->response($qrPath);
    }
}
