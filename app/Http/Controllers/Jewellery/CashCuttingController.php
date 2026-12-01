<?php

namespace App\Http\Controllers\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\CashCuttingBooking;
use App\Models\MetalRate;
use App\Models\Setting;
use App\Services\JewelleryPriceCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CashCuttingController extends Controller
{
    /**
     * Show 24K Cash Cutting Scheme Portal with Buying & Selling and P&L Tracker
     */
    public function index(): View
    {
        $boardRate24k = MetalRate::getRate('gold', '24K');
        $cashCutRate24k = MetalRate::getCashCuttingRate24k(); // e.g. ₹12,500/g spot buying
        $sellRate24k = MetalRate::getCashCuttingSellRate24k(); // e.g. ₹12,450/g spot liquidation/buyback
        $pavanRate24k = round($cashCutRate24k * 8, 2); // e.g. ₹100,000 for 8g

        // Precalculated cash allocation examples
        $cashPresets = [50000, 100000, 200000, 500000, 1000000];
        $cashAllocations = [];
        foreach ($cashPresets as $amount) {
            $cashAllocations[$amount] = JewelleryPriceCalculator::calculateGramsFromCash($amount, $cashCutRate24k);
        }

        // Standard bullion coin/bar weights matching user benchmark (10g=125k, 50g=625k, 100g=1.25m, 1kg=12.5m)
        $weightPresets = [10, 20, 50, 100, 1000];
        $weightAllocations = [];
        foreach ($weightPresets as $w) {
            $weightAllocations[$w] = JewelleryPriceCalculator::calculateCashCutting24k($w, $boardRate24k, $cashCutRate24k);
        }

        // Auth customer history only
        $myBookings = collect();
        $savedPan = null;
        $savedAddress = null;
        $userCutGrams = 0.0;
        $userCutAmount = 0.0;
        $userCutCount = 0;

        if (Auth::check()) {
            $user = Auth::user();
            $myBookings = CashCuttingBooking::where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if ($user->phone) {
                    $q->orWhere('customer_mobile', $user->phone);
                }
            })->latest()->get();

            $activeBuyBookings = $myBookings->filter(function ($booking) {
                return $booking->isBuy() && $booking->booking_status !== 'cancelled';
            });
            $userCutGrams = (float) $activeBuyBookings->sum('gold_weight_grams');
            $userCutAmount = (float) $activeBuyBookings->sum('net_payable_amount');
            $userCutCount = $activeBuyBookings->count();

            $latestBooking = $myBookings->first();
            $savedPan = $latestBooking?->customer_pan ?? $user->pan_number ?? null;
            $savedAddress = $latestBooking?->address ?? $user->address ?? null;
        }

        $bankSettings = [
            'account_holder' => Setting::get('cash_receiving_account_holder', 'RC Jewellery Bullion Vault'),
            'bank_name' => Setting::get('cash_receiving_bank_name', 'HDFC Bank'),
            'account_number' => Setting::get('cash_receiving_account_number', '50200012345678'),
            'ifsc_code' => Setting::get('cash_receiving_ifsc', 'HDFC0000123'),
            'upi_id' => Setting::get('upi_id', 'rcjewellery@okhdfcbank'),
            'upi_qr' => Setting::get('upi_qr', ''),
        ];

        return view('jewellery.cash_cutting.index', compact(
            'boardRate24k',
            'cashCutRate24k',
            'sellRate24k',
            'pavanRate24k',
            'cashPresets',
            'cashAllocations',
            'weightPresets',
            'weightAllocations',
            'myBookings',
            'savedPan',
            'savedAddress',
            'bankSettings',
            'userCutGrams',
            'userCutAmount',
            'userCutCount'
        ));
    }

    /**
     * Book 24K Cash Cutting Bullion Order (Buying or Selling).
     * If customer is authenticated, auto-populates personal details without asking every time.
     */
    public function book(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $rules = [
            'trade_type' => 'nullable|in:buy,sell',
            'payment_method' => 'required|string|in:upi,credit_card',
            'upi_transaction_id' => 'nullable|string|min:8|max:50',
            'upi_id' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-Z0-9.\-_]{2,}@[a-zA-Z0-9.\-]{2,}$/'],
            'upi_verified' => 'nullable|in:0,1',
            'card_holder' => 'nullable|string|max:100',
            'card_last4' => 'nullable|digits:4',
            'card_reference' => 'nullable|string|max:50',
            'delivery_preference' => 'required|string|in:store_pickup,insured_vault,delivery',
            'advance_paid' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'cash_amount' => 'nullable|numeric|min:1000',
            'gold_weight_grams' => 'nullable|numeric|min:0.1|max:50000',
            'cost_price_per_gram' => 'nullable|numeric|min:100',
        ];

        // If authenticated, details are auto-taken from user auth account
        if ($user) {
            $rules['customer_name'] = 'nullable|string|max:255';
            $rules['customer_mobile'] = 'nullable|string|max:20';
            $rules['customer_pan'] = 'nullable|string|max:20';
            $rules['address'] = 'nullable|string|max:500';
        } else {
            $rules['customer_name'] = 'required|string|max:255';
            $rules['customer_mobile'] = 'required|string|max:20';
            $rules['customer_pan'] = 'required|string|max:20';
            $rules['address'] = 'nullable|string|max:500';
        }

        $validated = $request->validate($rules);

        $tradeType = $validated['trade_type'] ?? 'buy';
        $boardRate = MetalRate::getRate('gold', '24K');
        $cashCutRate = MetalRate::getCashCuttingRate24k();
        $sellRate = MetalRate::getCashCuttingSellRate24k();

        // Resolve customer details: use Auth user info if logged in and not explicitly overridden
        $customerName = !empty($validated['customer_name']) ? $validated['customer_name'] : ($user?->name ?? 'Customer');
        $customerMobile = !empty($validated['customer_mobile']) ? $validated['customer_mobile'] : ($user?->phone ?? '9876543210');

        // Look up saved PAN / Address for user if empty
        $latestUserBooking = $user ? CashCuttingBooking::where('user_id', $user->id)->latest()->first() : null;
        $customerPan = !empty($validated['customer_pan'])
            ? strtoupper($validated['customer_pan'])
            : ($latestUserBooking?->customer_pan ?? $user?->pan_number ?? 'ABCDE1234F');
        $customerAddress = !empty($validated['address'])
            ? $validated['address']
            : ($latestUserBooking?->address ?? $user?->address ?? null);

        $bookingNumber = 'CC-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        $advance = (float) ($validated['advance_paid'] ?? 0);

        if ($tradeType === 'sell') {
            // SELLING (Gold-to-Cash / Bullion Buyback via Verified UPI or Credit Card)
            $sellUpiId = null;
            $cardSummary = null;
            if ($validated['payment_method'] === 'upi') {
                $sellUpiId = trim((string) ($validated['upi_id'] ?? ''));
                if (empty($sellUpiId) || !preg_match('/^[a-zA-Z0-9.\-_]{2,}@[a-zA-Z0-9.\-]{2,}$/', $sellUpiId)) {
                    return back()
                        ->withInput()
                        ->withErrors(['upi_id' => 'Please enter a valid UPI ID (e.g. yourname@okhdfcbank) to receive your digital gold payout.'])
                        ->with('error', 'Valid receiving UPI ID is required for UPI payout verification.');
                }
            } else {
                $cardHolder = trim((string) ($validated['card_holder'] ?? ''));
                $cardLast4 = trim((string) ($validated['card_last4'] ?? ''));
                if ($cardHolder === '' || !preg_match('/^\d{4}$/', $cardLast4)) {
                    return back()
                        ->withInput()
                        ->withErrors(['card_last4' => 'Please enter cardholder name and last 4 digits of your credit card for payout.'])
                        ->with('error', 'Valid Credit Card details (holder name & last 4 digits) are required.');
                }
                $cardSummary = "Credit Card ****{$cardLast4} ({$cardHolder})";
            }

            $weight = (float) ($validated['gold_weight_grams'] ?? 10);
            $costPricePerGram = (float) ($validated['cost_price_per_gram'] ?? $cashCutRate);
            $sellCalc = JewelleryPriceCalculator::calculateCashCuttingSell24k($weight, $costPricePerGram, $sellRate);

            $netPayable = $sellCalc['total_payout'];
            $balance = max(0, $netPayable - $advance);

            $booking = CashCuttingBooking::create([
                'booking_number' => $bookingNumber,
                'trade_type' => 'sell',
                'user_id' => Auth::id(),
                'customer_name' => $customerName,
                'customer_mobile' => $customerMobile,
                'customer_pan' => $customerPan,
                'address' => $customerAddress,
                'gold_weight_grams' => $weight,
                'board_rate_24k' => $boardRate,
                'cash_cut_rate_24k' => $cashCutRate,
                'cost_price_per_gram' => $costPricePerGram,
                'payout_rate_24k' => $sellRate,
                'cash_discount_per_gram' => 0.00,
                'total_amount_at_board_rate' => round($weight * $boardRate, 2),
                'total_discount' => 0.00,
                'net_payable_amount' => $netPayable,
                'profit_loss_amount' => $sellCalc['profit_loss_amount'],
                'profit_loss_percent' => $sellCalc['profit_loss_percent'],
                'advance_paid' => $advance,
                'balance_due' => $balance,
                'payment_method' => $validated['payment_method'],
                'upi_transaction_id' => $validated['upi_transaction_id'] ?? null,
                'upi_id' => $sellUpiId,
                'payment_status' => 'pending_verification',
                'delivery_preference' => $validated['delivery_preference'],
                'booking_status' => 'pending_verification',
                'notes' => $validated['notes'] ?? ($cardSummary ? "Bullion liquidation via {$cardSummary}" : 'Bullion liquidation (Gold to Cash via UPI)'),
            ]);

            $pnlText = $sellCalc['is_profit']
                ? "+₹" . number_format($sellCalc['profit_loss_amount']) . " profit"
                : "-₹" . number_format(abs($sellCalc['profit_loss_amount'])) . " loss";

            return redirect()->route('jewellery.cash_cutting.voucher', $booking->booking_number)
                ->with('auto_admin_whatsapp_url', \App\Services\WhatsAppNotificationService::adminCashCuttingAlertUrl($booking))
                ->with('success', "24K Bullion Sell Order #{$booking->booking_number} locked! Sold {$weight}g at ₹{$sellRate}/g for ₹" . number_format($netPayable) . " ({$pnlText}).");
        }

        // BUYING (Cash-to-Gold / Bullion Allocation)
        // Require verified payment reference (UTR for UPI, or cardholder + last 4 digits for Credit Card)
        $upiTransactionId = strtoupper(trim((string) ($validated['upi_transaction_id'] ?? '')));
        $cardBuyNote = null;

        if ($validated['payment_method'] === 'upi') {
            if (!preg_match('/^[A-Z0-9]{10,35}$/', $upiTransactionId)) {
                return back()
                    ->withInput()
                    ->withErrors(['upi_transaction_id' => 'Please enter a valid 10–35 character UPI Transaction / UTR Reference ID after completing your payment.'])
                    ->with('error', 'Valid UPI UTR Reference ID is required to submit a UPI bullion purchase.');
            }

            if (CashCuttingBooking::where('upi_transaction_id', $upiTransactionId)->exists()) {
                return back()
                    ->withInput()
                    ->withErrors(['upi_transaction_id' => 'This UPI Transaction / UTR ID has already been submitted on another order.'])
                    ->with('error', 'Duplicate UPI UTR Reference ID detected. Please enter the unique UTR from your latest payment.');
            }
        } else {
            $cardHolder = trim((string) ($validated['card_holder'] ?? ''));
            $cardLast4 = trim((string) ($validated['card_last4'] ?? ''));
            $cardRef = strtoupper(trim((string) ($validated['card_reference'] ?? '')));
            if ($cardHolder === '' || !preg_match('/^\d{4}$/', $cardLast4)) {
                return back()
                    ->withInput()
                    ->withErrors(['card_last4' => 'Please enter cardholder name and last 4 digits of your credit card to make payment.'])
                    ->with('error', 'Valid Credit Card details (holder name & last 4 digits) are required.');
            }
            $upiTransactionId = $cardRef !== '' ? $cardRef : ('CC-' . $cardLast4 . '-' . strtoupper(Str::random(6)));
            $cardBuyNote = "Credit Card ****{$cardLast4} ({$cardHolder})";
        }

        if (!empty($validated['cash_amount']) && empty($validated['gold_weight_grams'])) {
            $cash = (float) $validated['cash_amount'];
            $weight = round($cash / $cashCutRate, 3);
        } else {
            $weight = (float) ($validated['gold_weight_grams'] ?? 10);
            $cash = round($weight * $cashCutRate, 2);
        }

        $calc = JewelleryPriceCalculator::calculateCashCutting24k($weight, $boardRate, $cashCutRate);
        $netPayable = !empty($validated['cash_amount']) ? (float) $validated['cash_amount'] : $calc['net_payable_cash_amount'];

        // Hold both UPI and Credit Card payments in pending_verification until Admin confirms receipt
        $advance = 0.00;
        $balance = $netPayable;
        $paymentStatus = 'pending_verification';
        $bookingStatus = 'pending_verification';

        $booking = CashCuttingBooking::create([
            'booking_number' => $bookingNumber,
            'trade_type' => 'buy',
            'user_id' => Auth::id(),
            'customer_name' => $customerName,
            'customer_mobile' => $customerMobile,
            'customer_pan' => $customerPan,
            'address' => $customerAddress,
            'gold_weight_grams' => $calc['weight_grams'],
            'board_rate_24k' => $calc['board_rate_24k'],
            'cash_cut_rate_24k' => $calc['cash_cut_rate_24k'],
            'cost_price_per_gram' => $calc['cash_cut_rate_24k'],
            'payout_rate_24k' => null,
            'cash_discount_per_gram' => $calc['discount_per_gram'],
            'total_amount_at_board_rate' => $calc['total_board_amount'],
            'total_discount' => $calc['total_discount'],
            'net_payable_amount' => $netPayable,
            'profit_loss_amount' => 0.00,
            'profit_loss_percent' => 0.00,
            'advance_paid' => $advance,
            'balance_due' => $balance,
            'payment_method' => $validated['payment_method'],
            'upi_transaction_id' => $upiTransactionId ?: null,
            'upi_id' => $validated['upi_id'] ?? null,
            'payment_status' => $paymentStatus,
            'delivery_preference' => $validated['delivery_preference'],
            'booking_status' => $bookingStatus,
            'notes' => trim(($validated['notes'] ?? '') . ($cardBuyNote ? " [{$cardBuyNote}]" : '')) ?: null,
        ]);

        $whatsappUrl = \App\Services\WhatsAppNotificationService::adminCashCuttingAlertUrl($booking);

        if ($validated['payment_method'] === 'upi' || $validated['payment_method'] === 'credit_card') {
            $methodLabel = $validated['payment_method'] === 'credit_card' ? 'Credit Card' : 'UPI';
            return redirect()->route('jewellery.cash_cutting.voucher', $booking->booking_number)
                ->with('auto_admin_whatsapp_url', $whatsappUrl)
                ->with('success', "{$methodLabel} Payment submitted (Ref: {$upiTransactionId})! Held in PENDING VERIFICATION until Admin confirms receipt.");
        }

        return redirect()->route('jewellery.cash_cutting.voucher', $booking->booking_number)
            ->with('auto_admin_whatsapp_url', $whatsappUrl)
            ->with('success', "24K Bullion Cash Order #{$booking->booking_number} locked at ₹{$cashCutRate}/g! Allocated {$calc['weight_grams']}g pure gold.");
    }

    /**
     * Show Booking Voucher
     */
    public function voucher(string $bookingNumber): View
    {
        $booking = CashCuttingBooking::where('booking_number', $bookingNumber)->firstOrFail();
        $currentSpotRate = MetalRate::getCashCuttingRate24k();
        $pnl = $booking->calculateCurrentPnL($currentSpotRate);

        return view('jewellery.cash_cutting.voucher', compact('booking', 'currentSpotRate', 'pnl'));
    }

    /**
     * AJAX Live Estimator for Cash Cutting (Buy, Sell & P&L)
     */
    public function calculateAjax(Request $request): JsonResponse
    {
        $cashCutRate = MetalRate::getCashCuttingRate24k();
        $sellRate = MetalRate::getCashCuttingSellRate24k();
        $mode = $request->input('mode', 'buy');

        if ($mode === 'sell') {
            $weight = (float) $request->input('weight', 10);
            $costPrice = (float) $request->input('cost_price', $cashCutRate);
            $data = JewelleryPriceCalculator::calculateCashCuttingSell24k($weight, $costPrice, $sellRate);
        } else {
            if ($request->has('cash_amount') && !empty($request->input('cash_amount'))) {
                $cash = (float) $request->input('cash_amount');
                $data = JewelleryPriceCalculator::calculateGramsFromCash($cash, $cashCutRate);
            } else {
                $weight = (float) $request->input('weight', 10);
                $data = JewelleryPriceCalculator::calculateCashCutting24k($weight);
            }
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
