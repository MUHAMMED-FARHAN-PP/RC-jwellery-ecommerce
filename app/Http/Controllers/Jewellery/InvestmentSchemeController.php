<?php

namespace App\Http\Controllers\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\CustomerInvestmentAccount;
use App\Models\InvestmentScheme;
use App\Models\InvestmentSchemeInstallment;
use App\Models\MetalRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InvestmentSchemeController extends Controller
{
    /**
     * Show Investment Schemes Landing & Enrolment Page
     */
    public function index(): View
    {
        $schemes = InvestmentScheme::where('is_active', true)->get();
        $rate22k = MetalRate::getRate('gold', '22K');
        $rate24k = MetalRate::getRate('gold', '24K');

        // If user is logged in, fetch their existing enrolled accounts for quick access
        $myAccounts = collect();
        if (Auth::check()) {
            $user = Auth::user();
            $myAccounts = CustomerInvestmentAccount::where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if ($user->phone) {
                    $q->orWhere('mobile_number', $user->phone);
                }
            })->with('scheme')->get();
        } elseif (session()->has('my_scheme_accounts')) {
            $accountNumbers = session('my_scheme_accounts', []);
            $myAccounts = CustomerInvestmentAccount::whereIn('account_number', $accountNumbers)
                ->with('scheme')
                ->get();
        }

        return view('jewellery.schemes.index', compact('schemes', 'rate22k', 'rate24k', 'myAccounts'));
    }

    /**
     * Handle Customer Scheme Enrolment with Aadhaar, Nominee, and Bank Details.
     * Enrollment starts in 'pending_verification' status until verified by Admin.
     */
    public function enroll(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'investment_scheme_id' => 'required|exists:investment_schemes,id',
            'monthly_amount' => 'required|numeric|min:500|max:500000',
            // Customer Details
            'customer_name' => 'required|string|max:255',
            'mobile_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'aadhaar_number' => 'required|string|min:12|max:20',
            'pan_number' => 'nullable|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            // Nominee Details
            'nominee_name' => 'required|string|max:255',
            'nominee_relationship' => 'required|string|max:100',
            'nominee_mobile' => 'required|string|max:20',
            'nominee_id_card' => 'required|string|max:100',
            'nominee_id_number' => 'required|string|max:100',
            // Bank Account Details
            'bank_account_holder_name' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'bank_account_number' => 'required|string|max:50',
            'bank_ifsc_code' => 'required|string|max:20',
            'bank_branch' => 'nullable|string|max:255',
            'first_payment_method' => 'required|string|in:upi,netbanking,cash,card',
            'first_payment_reference' => 'nullable|string|max:100',
        ]);

        $scheme = InvestmentScheme::findOrFail($validated['investment_scheme_id']);
        $rate22k = MetalRate::getRate('gold', '22K');

        $account = DB::transaction(function () use ($validated, $scheme, $rate22k) {
            $accountNumber = 'RCIS-' . date('Y') . '-' . strtoupper(Str::random(5));
            $monthlyAmount = (float) $validated['monthly_amount'];
            $paymentRef = $validated['first_payment_reference'] ?? ('INIT-' . strtoupper(Str::random(6)));

            // Customer investment account created in pending_verification status
            $account = CustomerInvestmentAccount::create([
                'account_number' => $accountNumber,
                'investment_scheme_id' => $scheme->id,
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'mobile_number' => $validated['mobile_number'],
                'email' => $validated['email'] ?? null,
                'aadhaar_number' => $validated['aadhaar_number'],
                'pan_number' => $validated['pan_number'] ?? null,
                'address' => $validated['address'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'pincode' => $validated['pincode'],
                // Nominee Details
                'nominee_name' => $validated['nominee_name'],
                'nominee_relationship' => $validated['nominee_relationship'],
                'nominee_mobile' => $validated['nominee_mobile'],
                'nominee_id_card' => $validated['nominee_id_card'],
                'nominee_id_number' => $validated['nominee_id_number'],
                // Bank Details
                'bank_account_holder_name' => $validated['bank_account_holder_name'],
                'bank_name' => $validated['bank_name'],
                'bank_account_number' => $validated['bank_account_number'],
                'bank_ifsc_code' => $validated['bank_ifsc_code'],
                'bank_branch' => $validated['bank_branch'] ?? null,
                // Financials - Pending Admin Verification
                'monthly_amount' => $monthlyAmount,
                'start_date' => now()->toDateString(),
                'maturity_date' => now()->addMonths($scheme->duration_months)->toDateString(),
                'paid_installments_count' => 0,
                'total_amount_deposited' => 0.00,
                'total_gold_grams_accumulated' => 0.000,
                'status' => 'pending_verification',
                'verification_status' => 'pending',
                'first_payment_method' => $validated['first_payment_method'],
                'first_payment_reference' => $paymentRef,
            ]);

            // Create initial installment record awaiting verification
            InvestmentSchemeInstallment::create([
                'customer_investment_account_id' => $account->id,
                'installment_number' => 1,
                'amount' => $monthlyAmount,
                'gold_rate_on_date' => $rate22k,
                'grams_credited' => 0.000,
                'payment_method' => $validated['first_payment_method'],
                'payment_reference' => $paymentRef,
                'payment_date' => now()->toDateString(),
                'status' => 'pending_verification',
                'notes' => '1st Installment deposit submitted. Pending admin verification.',
            ]);

            return $account;
        });

        // Remember this account in user session so passbook can be accessed
        $myAccounts = session('my_scheme_accounts', []);
        $myAccounts[] = $account->account_number;
        session(['my_scheme_accounts' => array_unique($myAccounts)]);

        return redirect()->route('jewellery.scheme.passbook', $account->account_number)
            ->with('success', "Enrolment submitted successfully! Account {$account->account_number} created. Your initial investment deposit of ₹" . number_format($account->monthly_amount) . " is awaiting admin verification. Gold grams will be credited immediately upon verification.");
    }

    /**
     * Digital Passbook Viewer with strict customer access isolation ("show only its schemes")
     * and dynamic account switcher for enrolled users.
     */
    public function passbook(string $accountNumber): View|RedirectResponse
    {
        $account = CustomerInvestmentAccount::where('account_number', $accountNumber)
            ->with(['scheme', 'installments' => function ($q) {
                $q->orderBy('installment_number', 'asc');
            }])
            ->firstOrFail();

        // Passbook Isolation Check:
        // Authenticated non-admin customers can only view their own accounts.
        if (Auth::check()) {
            $user = Auth::user();
            if (!$user->isAdmin()) {
                $isOwner = ($account->user_id === $user->id)
                    || ($user->phone && $account->mobile_number === $user->phone)
                    || ($user->email && $account->email === $user->email);

                if (!$isOwner) {
                    // Try to redirect customer to their own passbook if available
                    $ownAccount = CustomerInvestmentAccount::where('user_id', $user->id)
                        ->orWhere('mobile_number', $user->phone)
                        ->first();

                    if ($ownAccount) {
                        return redirect()->route('jewellery.scheme.passbook', $ownAccount->account_number)
                            ->with('error', "You do not have access to account {$accountNumber}. Viewing your own passbook.");
                    }

                    return redirect()->route('jewellery.scheme.index')
                        ->with('error', 'Unauthorized access: You can only view your own enrolled investment scheme passbooks.');
                }
            }
        } else {
            // Guest access check: must be in current session or not belong to a different registered user
            $sessionAccounts = session('my_scheme_accounts', []);
            if (!in_array($account->account_number, $sessionAccounts, true)) {
                if ($account->user_id !== null) {
                    return redirect()->route('jewellery.scheme.index')
                        ->with('error', 'This investment scheme is registered to an account. Please log in or verify your mobile number to view.');
                }
                // Allow guest lookup but store in session for subsequent clicks
                $sessionAccounts[] = $account->account_number;
                session(['my_scheme_accounts' => array_unique($sessionAccounts)]);
            }
        }

        // Fetch all enrolled schemes belonging to this customer ("show only its schemes")
        if (Auth::check() && !Auth::user()->isAdmin()) {
            $user = Auth::user();
            $userAccounts = CustomerInvestmentAccount::where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if ($user->phone) {
                    $q->orWhere('mobile_number', $user->phone);
                }
            })->with('scheme')->latest()->get();
        } else {
            $userAccounts = CustomerInvestmentAccount::where('mobile_number', $account->mobile_number)
                ->with('scheme')
                ->latest()
                ->get();
        }

        $rate22k = MetalRate::getRate('gold', '22K');

        return view('jewellery.schemes.passbook', compact('account', 'userAccounts', 'rate22k'));
    }

    /**
     * Find Enrolled Passbook by Account Number or Mobile Number
     */
    public function findPassbook(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'identifier' => 'required|string|max:50',
        ]);

        $identifier = trim($validated['identifier']);

        // 1. Search by exact Account Number
        $account = CustomerInvestmentAccount::where('account_number', $identifier)->first();

        // 2. Search by Mobile Number
        if (!$account) {
            $account = CustomerInvestmentAccount::where('mobile_number', $identifier)->latest()->first();
        }

        // 3. Search by sanitized digits
        if (!$account) {
            $digits = preg_replace('/\D/', '', $identifier);
            if (strlen($digits) >= 10) {
                $account = CustomerInvestmentAccount::where('mobile_number', 'like', "%{$digits}%")->latest()->first();
            }
        }

        if (!$account) {
            return redirect()->route('jewellery.scheme.index')
                ->with('error', "No investment account found for '{$identifier}'. Please double check your Account Number or registered Mobile Number.");
        }

        // Store account and any sibling accounts in session
        $sessionAccounts = session('my_scheme_accounts', []);
        $sessionAccounts[] = $account->account_number;
        $siblings = CustomerInvestmentAccount::where('mobile_number', $account->mobile_number)->pluck('account_number')->toArray();
        session(['my_scheme_accounts' => array_unique(array_merge($sessionAccounts, $siblings))]);

        return redirect()->route('jewellery.scheme.passbook', $account->account_number)
            ->with('info', "Found investment passbook for {$account->customer_name}.");
    }
}
