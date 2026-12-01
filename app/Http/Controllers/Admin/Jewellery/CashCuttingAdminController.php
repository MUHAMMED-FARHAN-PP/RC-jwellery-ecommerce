<?php

namespace App\Http\Controllers\Admin\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\CashCuttingBooking;
use App\Models\MetalRate;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CashCuttingAdminController extends Controller
{
    /**
     * List all 24K Cash Cutting bookings & current cash cutting margin
     */
    public function index(Request $request): View
    {
        $query = CashCuttingBooking::latest();

        if ($request->filled('status')) {
            $query->where('booking_status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where(function ($q) use ($s) {
                $q->where('booking_number', 'like', "%{$s}%")
                  ->orWhere('customer_name', 'like', "%{$s}%")
                  ->orWhere('customer_mobile', 'like', "%{$s}%")
                  ->orWhere('customer_pan', 'like', "%{$s}%");
            });
        }

        $bookings = $query->paginate(15)->withQueryString();

        $boardRate24k = MetalRate::getRate('gold', '24K');
        $cashCutRate24k = MetalRate::getCashCuttingRate24k();
        $cashCutSellRate24k = MetalRate::getCashCuttingSellRate24k();

        $stats = [
            'total_bookings' => CashCuttingBooking::count(),
            'total_weight_booked' => CashCuttingBooking::sum('gold_weight_grams'),
            'total_cash_value' => CashCuttingBooking::sum('net_payable_amount'),
            'pending_upi_verifications' => CashCuttingBooking::where('payment_method', 'upi')
                ->where('payment_status', 'pending_verification')
                ->count(),
        ];

        $bankSettings = [
            'account_holder' => Setting::get('cash_receiving_account_holder', 'RC Jewellery Bullion Vault'),
            'bank_name' => Setting::get('cash_receiving_bank_name', 'HDFC Bank'),
            'account_number' => Setting::get('cash_receiving_account_number', '50200012345678'),
            'ifsc_code' => Setting::get('cash_receiving_ifsc', 'HDFC0000123'),
            'upi_id' => Setting::get('upi_id', 'rcjewellery@okhdfcbank'),
            'upi_qr' => Setting::get('upi_qr', ''),
        ];

        return view('admin.jewellery.cash_cutting.index', compact(
            'bookings',
            'boardRate24k',
            'cashCutRate24k',
            'cashCutSellRate24k',
            'stats',
            'bankSettings'
        ));
    }

    /**
     * Update 24K Cash Cutting Buy Rate & Customer Digital Gold Sell Rate
     */
    public function updateRate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cash_cutting_rate' => 'required|numeric|min:1',
            'cash_cutting_sell_rate' => 'nullable|numeric|min:1',
        ]);

        $rate24k = MetalRate::where('metal', 'gold')->where('purity', '24K')->first();
        if ($rate24k) {
            $updateData = ['cash_cutting_rate' => $validated['cash_cutting_rate']];
            if (isset($validated['cash_cutting_sell_rate']) && $validated['cash_cutting_sell_rate'] !== null) {
                $updateData['old_gold_buying_rate'] = $validated['cash_cutting_sell_rate'];
            }
            $rate24k->update($updateData);
            MetalRate::clearRateCache('gold', '24K');
        }

        $sellMsg = isset($validated['cash_cutting_sell_rate'])
            ? " | Customer Digital Gold Sell Rate: ₹" . number_format((float) $validated['cash_cutting_sell_rate']) . "/g"
            : '';

        return redirect()->back()->with('success', "24K Cash Cutting Buy Rate updated to ₹" . number_format((float) $validated['cash_cutting_rate']) . "/g{$sellMsg}.");
    }

    /**
     * Update booking status (Confirmed -> Completed / Delivered)
     */
    public function updateStatus(Request $request, CashCuttingBooking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'booking_status' => 'required|in:confirmed,completed,cancelled',
            'advance_paid' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        if (isset($validated['advance_paid'])) {
            $advance = (float) $validated['advance_paid'];
            $validated['balance_due'] = max(0, $booking->net_payable_amount - $advance);
        }

        $booking->update($validated);

        return redirect()->back()->with('success', "Booking #{$booking->booking_number} updated successfully.");
    }

    /**
     * Save Cash-Receiving Bank Account & UPI QR Code Settings
     */
    public function updateBankSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'account_holder' => ['required', 'string', 'max:255'],
            'bank_name' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:50'],
            'ifsc_code' => ['required', 'string', 'max:20'],
            'upi_id' => ['required', 'string', 'max:100'],
            'upi_qr' => ['nullable', 'image', 'max:2048'],
        ]);

        Setting::set('cash_receiving_account_holder', $validated['account_holder']);
        Setting::set('cash_receiving_bank_name', $validated['bank_name']);
        Setting::set('cash_receiving_account_number', $validated['account_number']);
        Setting::set('cash_receiving_ifsc', strtoupper($validated['ifsc_code']));
        Setting::set('upi_id', $validated['upi_id']);
        Setting::set(
            'bank_details',
            "{$validated['account_holder']}\nBank: {$validated['bank_name']}\nAccount: {$validated['account_number']}\nIFSC: " . strtoupper($validated['ifsc_code'])
        );

        if ($request->hasFile('upi_qr')) {
            $file = $request->file('upi_qr');
            $filename = 'upi_qr_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            Setting::set('upi_qr', 'uploads/' . $filename);
        }

        return redirect()->back()->with('success', 'Cash-receiving bank account and UPI QR code updated successfully.');
    }

    /**
     * Verify Real UPI Payment Received & Approve 24K Bullion Purchase
     */
    public function verifyUpiPayment(CashCuttingBooking $booking): RedirectResponse
    {
        $booking->update([
            'payment_status' => 'paid',
            'booking_status' => 'confirmed',
            'advance_paid' => $booking->net_payable_amount,
            'balance_due' => 0.00,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()->back()->with(
            'success',
            "UPI Payment (UTR: {$booking->upi_transaction_id}) verified! Order #{$booking->booking_number} is now PAID & CONFIRMED."
        );
    }

    /**
     * Reject Unverified/Fake UPI Payment & Cancel Booking
     */
    public function rejectUpiPayment(Request $request, CashCuttingBooking $booking): RedirectResponse
    {
        $reason = trim((string) $request->input('reason', 'Amount not received in bank account'));

        $booking->update([
            'payment_status' => 'rejected',
            'booking_status' => 'cancelled',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'notes' => trim(($booking->notes ? $booking->notes . ' | ' : '') . "UPI Rejected: {$reason}"),
        ]);

        return redirect()->back()->with(
            'success',
            "UPI Payment for Order #{$booking->booking_number} marked as Rejected / Cancelled."
        );
    }
}
