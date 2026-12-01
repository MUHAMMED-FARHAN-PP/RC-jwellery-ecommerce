<?php

namespace App\Http\Controllers\Admin\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\CustomerInvestmentAccount;
use App\Models\InvestmentScheme;
use App\Models\InvestmentSchemeInstallment;
use App\Models\MetalRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InvestmentSchemeAdminController extends Controller
{
    /**
     * List all customer investment scheme accounts with filtering and pending verification tracking
     */
    public function index(Request $request): View
    {
        $query = CustomerInvestmentAccount::with(['scheme', 'installments', 'verifiedByUser'])->latest();

        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'pending_verification') {
                $query->where('status', 'pending_verification')
                      ->orWhere('verification_status', 'pending');
            } else {
                $query->where('status', $status);
            }
        }

        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where(function ($q) use ($s) {
                $q->where('account_number', 'like', "%{$s}%")
                  ->orWhere('customer_name', 'like', "%{$s}%")
                  ->orWhere('mobile_number', 'like', "%{$s}%")
                  ->orWhere('aadhaar_number', 'like', "%{$s}%");
            });
        }

        $accounts = $query->paginate(15)->withQueryString();

        $stats = [
            'total_accounts' => CustomerInvestmentAccount::count(),
            'active_accounts' => CustomerInvestmentAccount::where('status', 'active')->count(),
            'pending_verifications' => CustomerInvestmentAccount::where('status', 'pending_verification')
                ->orWhere('verification_status', 'pending')
                ->count(),
            'total_deposited' => CustomerInvestmentAccount::where('status', '!=', 'pending_verification')->sum('total_amount_deposited'),
            'total_gold_grams' => CustomerInvestmentAccount::where('status', '!=', 'pending_verification')->sum('total_gold_grams_accumulated'),
        ];

        return view('admin.jewellery.schemes.index', compact('accounts', 'stats'));
    }

    /**
     * View detailed account profile (KYC Aadhaar, Nominee, Bank Details & Installments)
     */
    public function show(CustomerInvestmentAccount $account): View
    {
        $account->load(['scheme', 'installments', 'verifiedByUser']);
        $rate22k = MetalRate::getRate('gold', '22K');

        return view('admin.jewellery.schemes.show', compact('account', 'rate22k'));
    }

    /**
     * Verify and Approve Customer Enrolment and Initial Investment Amount
     */
    public function verifyEnrollment(Request $request, CustomerInvestmentAccount $account): RedirectResponse
    {
        $validated = $request->validate([
            'verified_amount' => 'required|numeric|min:100',
            'first_payment_reference' => 'nullable|string|max:100',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $rate22k = MetalRate::getRate('gold', '22K');
        $verifiedAmount = (float) $validated['verified_amount'];
        $gramsCredited = round($verifiedAmount / $rate22k, 3);

        DB::transaction(function () use ($account, $verifiedAmount, $rate22k, $gramsCredited, $validated) {
            $account->update([
                'status' => 'active',
                'verification_status' => 'verified',
                'verified_at' => now(),
                'verified_by' => Auth::id(),
                'verified_amount' => $verifiedAmount,
                'paid_installments_count' => 1,
                'total_amount_deposited' => $verifiedAmount,
                'total_gold_grams_accumulated' => $gramsCredited,
                'first_payment_reference' => $validated['first_payment_reference'] ?? $account->first_payment_reference,
                'admin_notes' => $validated['admin_notes'] ?? $account->admin_notes,
            ]);

            // Update 1st installment
            $firstInstallment = $account->installments()->where('installment_number', 1)->first();
            if ($firstInstallment) {
                $firstInstallment->update([
                    'amount' => $verifiedAmount,
                    'gold_rate_on_date' => $rate22k,
                    'grams_credited' => $gramsCredited,
                    'payment_reference' => $validated['first_payment_reference'] ?? $firstInstallment->payment_reference,
                    'status' => 'paid',
                    'verified_at' => now(),
                    'verified_by' => Auth::id(),
                    'notes' => 'Enrollment verified and approved by admin. ' . ($validated['admin_notes'] ?? ''),
                ]);
            }
        });

        return redirect()->back()->with('success', "Account {$account->account_number} verified successfully! ₹" . number_format($verifiedAmount) . " approved and {$gramsCredited}g of 22K gold credited at ₹" . number_format($rate22k) . "/g.");
    }

    /**
     * Reject Customer Enrolment with Reason
     */
    public function rejectEnrollment(Request $request, CustomerInvestmentAccount $account): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        DB::transaction(function () use ($account, $validated) {
            $account->update([
                'status' => 'rejected',
                'verification_status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'verified_by' => Auth::id(),
            ]);

            $firstInstallment = $account->installments()->where('installment_number', 1)->first();
            if ($firstInstallment) {
                $firstInstallment->update([
                    'status' => 'rejected',
                    'notes' => 'Enrollment rejected: ' . $validated['rejection_reason'],
                ]);
            }
        });

        return redirect()->back()->with('warning', "Account {$account->account_number} enrollment has been rejected. Reason: {$validated['rejection_reason']}");
    }

    /**
     * Verify an individual installment
     */
    public function verifyInstallment(Request $request, InvestmentSchemeInstallment $installment): RedirectResponse
    {
        $account = $installment->account;

        if ($installment->status === 'paid') {
            return redirect()->back()->with('info', "Installment #{$installment->installment_number} is already marked as paid.");
        }

        $rate22k = MetalRate::getRate('gold', '22K');
        $gramsCredited = round($installment->amount / $rate22k, 3);

        DB::transaction(function () use ($installment, $account, $rate22k, $gramsCredited) {
            $installment->update([
                'status' => 'paid',
                'gold_rate_on_date' => $rate22k,
                'grams_credited' => $gramsCredited,
                'verified_at' => now(),
                'verified_by' => Auth::id(),
            ]);

            $account->increment('paid_installments_count');
            $account->increment('total_amount_deposited', $installment->amount);
            $account->increment('total_gold_grams_accumulated', $gramsCredited);
        });

        return redirect()->back()->with('success', "Installment #{$installment->installment_number} verified and {$gramsCredited}g gold credited.");
    }

    /**
     * Record new monthly installment payment for a customer
     */
    public function recordPayment(Request $request, CustomerInvestmentAccount $account): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|string|in:upi,bank_transfer,cash,card',
            'payment_reference' => 'nullable|string|max:100',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string|max:255',
        ]);

        $rate22k = MetalRate::getRate('gold', '22K');
        $amount = (float) $validated['amount'];
        $gramsCredited = round($amount / $rate22k, 3);
        $nextInstallmentNumber = $account->installments()->count() + 1;

        InvestmentSchemeInstallment::create([
            'customer_investment_account_id' => $account->id,
            'installment_number' => $nextInstallmentNumber,
            'amount' => $amount,
            'gold_rate_on_date' => $rate22k,
            'grams_credited' => $gramsCredited,
            'payment_method' => $validated['payment_method'],
            'payment_reference' => $validated['payment_reference'],
            'payment_date' => $validated['payment_date'],
            'status' => 'paid',
            'verified_at' => now(),
            'verified_by' => Auth::id(),
            'notes' => $validated['notes'] ?? null,
        ]);

        // Update account totals
        $account->increment('paid_installments_count');
        $account->increment('total_amount_deposited', $amount);
        $account->increment('total_gold_grams_accumulated', $gramsCredited);

        return redirect()->back()->with('success', "Installment #{$nextInstallmentNumber} (₹" . number_format($amount) . ") recorded! {$gramsCredited}g of gold credited at ₹" . number_format($rate22k) . "/g.");
    }

    /**
     * Update account status (e.g. Matured, Redeemed)
     */
    public function updateStatus(Request $request, CustomerInvestmentAccount $account): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:active,matured,redeemed,closed',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $account->update($validated);

        return redirect()->back()->with('success', "Account {$account->account_number} status updated to " . ucfirst($validated['status']));
    }
}
