@extends('layouts.admin')

@section('title', 'Scheme Account #' . $account->account_number)
@section('page_title', 'Investment Scheme Profile & Ledger')

@section('content')
<div class="space-y-6">

    <!-- Top Navigation -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('admin.schemes.index') }}" class="text-xs font-semibold text-stone-500 hover:text-stone-800 flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Back to Investment Accounts
        </a>

        <div class="flex items-center gap-3">
            <a href="{{ route('jewellery.scheme.passbook', $account->account_number) }}" target="_blank" class="px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 font-bold rounded-xl text-xs transition inline-flex items-center gap-2">
                <i class="fa-solid fa-book-open"></i> Customer Passbook View
            </a>
        </div>
    </div>

    <!-- ACTION CARD: Admin Investment Amount Verification (When Pending Verification) -->
    @if($account->isPendingVerification())
        <div class="bg-gradient-to-r from-amber-500/15 via-amber-500/10 to-amber-600/15 border-2 border-amber-400 rounded-3xl p-6 sm:p-7 shadow-lg">
            <div class="flex flex-col lg:flex-row items-start justify-between gap-6">
                <!-- Left Details -->
                <div class="space-y-3 flex-1 text-xs text-stone-800">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center text-sm shadow">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </span>
                        <div>
                            <h3 class="font-serif font-bold text-lg text-amber-950">Action Required: Verify Enrolment Investment Amount</h3>
                            <p class="text-stone-600 text-xs">Customer has enrolled. Verify the received deposit before activating scheme and crediting gold grams.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                        <div class="bg-white/80 p-3 rounded-xl border border-amber-200">
                            <div class="text-[10px] text-stone-500 uppercase font-semibold">Submitted Deposit</div>
                            <div class="font-bold text-base text-stone-900 mt-0.5">₹{{ number_format($account->monthly_amount) }}</div>
                            <div class="text-[10px] text-amber-800 font-semibold uppercase">{{ $account->first_payment_method ?? 'Not specified' }}</div>
                        </div>

                        <div class="bg-white/80 p-3 rounded-xl border border-amber-200">
                            <div class="text-[10px] text-stone-500 uppercase font-semibold">Payment Reference</div>
                            <div class="font-mono font-bold text-stone-900 text-xs mt-1 truncate" title="{{ $account->first_payment_reference }}">
                                {{ $account->first_payment_reference ?? 'None provided' }}
                            </div>
                            <div class="text-[10px] text-stone-400">UTR / Ref</div>
                        </div>

                        <div class="bg-white/80 p-3 rounded-xl border border-amber-200">
                            <div class="text-[10px] text-stone-500 uppercase font-semibold">Today's 22K Rate</div>
                            <div class="font-bold text-base text-emerald_theme-800 mt-0.5">₹{{ number_format($rate22k) }}/g</div>
                            <div class="text-[10px] text-stone-500">Board lock rate</div>
                        </div>

                        <div class="bg-white/80 p-3 rounded-xl border border-amber-200">
                            <div class="text-[10px] text-stone-500 uppercase font-semibold">Gold to Credit</div>
                            @php
                                $expectedGrams = round($account->monthly_amount / $rate22k, 3);
                            @endphp
                            <div class="font-bold text-base text-gold-700 mt-0.5">{{ number_format($expectedGrams, 3) }} g</div>
                            <div class="text-[10px] text-gold-700">22K Fine gold</div>
                        </div>
                    </div>
                </div>

                <!-- Right Form Actions -->
                <div class="w-full lg:w-96 bg-white rounded-2xl p-5 border border-amber-200 shadow-sm space-y-4 text-xs">
                    <form action="{{ route('admin.schemes.verify_enrollment', $account->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <div class="font-bold text-stone-900 flex items-center justify-between pb-2 border-b border-stone-100">
                            <span>Approve & Credit Gold</span>
                            <span class="text-[10px] text-emerald-600 font-semibold uppercase">Step 1 of 1</span>
                        </div>

                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Verified Amount (₹) *</label>
                            <input type="number" step="100" min="100" name="verified_amount" required value="{{ old('verified_amount', $account->monthly_amount) }}" class="w-full px-3 py-2 rounded-xl border border-stone-300 font-bold text-stone-900 text-xs focus:ring-1 focus:ring-emerald_theme-600">
                        </div>

                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Bank Reference / UTR Confirmation</label>
                            <input type="text" name="first_payment_reference" value="{{ old('first_payment_reference', $account->first_payment_reference) }}" placeholder="Enter confirmed UTR..." class="w-full px-3 py-2 rounded-xl border border-stone-300 text-xs font-mono focus:ring-1 focus:ring-emerald_theme-600">
                        </div>

                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Verification Note</label>
                            <input type="text" name="admin_notes" placeholder="e.g. Verified via HDFC Bank statement" class="w-full px-3 py-2 rounded-xl border border-stone-300 text-xs focus:ring-1 focus:ring-emerald_theme-600">
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 bg-emerald_theme-700 hover:bg-emerald_theme-800 text-white font-bold text-xs rounded-xl shadow transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-check-circle text-gold-400"></i>
                            <span>Verify Amount & Activate Passbook</span>
                        </button>
                    </form>

                    <!-- Reject Form Accordion / Trigger -->
                    <div class="pt-3 border-t border-stone-100" x-data="{ showReject: false }">
                        <button type="button" @click="showReject = !showReject" class="w-full text-center text-xs text-rose-600 font-semibold hover:underline">
                            Reject Enrolment Application &rarr;
                        </button>

                        <form x-show="showReject" action="{{ route('admin.schemes.reject_enrollment', $account->id) }}" method="POST" class="mt-3 space-y-2">
                            @csrf
                            <label class="block font-semibold text-stone-700">Reason for Rejection *</label>
                            <input type="text" name="rejection_reason" required placeholder="e.g. Payment not received, invalid Aadhaar" class="w-full px-3 py-2 rounded-xl border border-rose-300 text-xs">
                            <button type="submit" class="w-full py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs transition">
                                Confirm Rejection
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @elseif($account->isVerified())
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-medium flex flex-wrap items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-shield-check text-emerald-600 text-base"></i>
                <div>
                    <strong>Enrolment Verified & Approved:</strong> Initial deposit of ₹{{ number_format($account->verified_amount ?? $account->monthly_amount) }} verified on {{ \Carbon\Carbon::parse($account->verified_at)->format('d M Y, h:i A') }} @if($account->verifiedByUser) by {{ $account->verifiedByUser->name }} @endif.
                </div>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-emerald-200/80 text-emerald-900 text-[10px] font-bold uppercase">
                Active & Verified
            </span>
        </div>
    @endif

    <!-- Account Overview Banner in Emerald Theme -->
    <div class="bg-gradient-to-r from-emerald_theme-900 to-emerald_theme-700 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6 border-b border-white/10 pb-6">
            <div>
                <div class="flex items-center gap-2.5 mb-2">
                    <span class="px-3 py-0.5 rounded-full bg-white/20 text-gold-300 text-[11px] font-bold uppercase tracking-wider">
                        {{ $account->scheme->name ?? 'Swarna Nidhi 11+1' }}
                    </span>
                    @if($account->isPendingVerification())
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-500/40 text-amber-200 border border-amber-400/50 text-[11px] font-bold uppercase">
                            Verification Pending
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full {{ $account->status === 'active' ? 'bg-emerald-500/30 text-emerald-200 border border-emerald-400/40' : 'bg-stone-500/30 text-stone-200' }} text-[11px] font-semibold uppercase">
                            {{ ucfirst($account->status) }}
                        </span>
                    @endif
                </div>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold">{{ $account->customer_name }}</h2>
                <div class="text-xs text-stone-200 mt-1 flex flex-wrap items-center gap-4">
                    <span><i class="fa-solid fa-receipt text-gold-300 mr-1"></i> A/C: <strong class="font-mono text-white">{{ $account->account_number }}</strong></span>
                    <span><i class="fa-solid fa-calendar text-gold-300 mr-1"></i> Enrolled: {{ \Carbon\Carbon::parse($account->start_date)->format('d M Y') }}</span>
                    <span><i class="fa-solid fa-flag-checkered text-gold-300 mr-1"></i> Maturity: {{ \Carbon\Carbon::parse($account->maturity_date)->format('d M Y') }}</span>
                </div>
            </div>

            <!-- Status Changer -->
            <div class="bg-black/25 rounded-2xl p-4 border border-white/10 min-w-[220px]">
                <form action="{{ route('admin.schemes.status', $account->id) }}" method="POST" class="space-y-2">
                    @csrf
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-300">Account Status</label>
                    <div class="flex gap-2">
                        <select name="status" class="w-full bg-stone-900 text-white text-xs rounded-xl px-3 py-1.5 border border-stone-700">
                            <option value="active" {{ $account->status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="matured" {{ $account->status === 'matured' ? 'selected' : '' }}>Matured</option>
                            <option value="redeemed" {{ $account->status === 'redeemed' ? 'selected' : '' }}>Redeemed</option>
                            <option value="cancelled" {{ $account->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 4 Metric Cards -->
        <div class="relative z-10 grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6 text-xs">
            <div class="bg-black/20 rounded-2xl p-4 border border-white/10">
                <div class="text-[11px] text-stone-300">Monthly Deposit</div>
                <div class="font-bold text-xl sm:text-2xl text-white mt-1">₹{{ number_format($account->monthly_amount) }}</div>
                <div class="text-[10px] text-emerald-200 mt-0.5">Fixed commitment</div>
            </div>

            <div class="bg-black/20 rounded-2xl p-4 border border-white/10">
                <div class="text-[11px] text-stone-300">Total Deposited</div>
                <div class="font-bold text-xl sm:text-2xl text-gold-300 mt-1">₹{{ number_format($account->total_amount_deposited) }}</div>
                <div class="text-[10px] text-stone-300 mt-0.5">{{ $account->paid_installments_count }} installments collected</div>
            </div>

            <div class="bg-black/20 rounded-2xl p-4 border border-white/10">
                <div class="text-[11px] text-stone-300">Accumulated 22K Gold</div>
                <div class="font-bold text-xl sm:text-2xl text-white mt-1">{{ number_format($account->total_gold_grams_accumulated, 3) }} <span class="text-xs font-normal">g</span></div>
                <div class="text-[10px] text-stone-300 mt-0.5">Credited into vault</div>
            </div>

            <div class="bg-black/20 rounded-2xl p-4 border border-white/10">
                <div class="text-[11px] text-stone-300">Current Valuation</div>
                @php
                    $valuation = round($account->total_gold_grams_accumulated * $rate22k, 2);
                @endphp
                <div class="font-bold text-xl sm:text-2xl text-emerald-200 mt-1">₹{{ number_format($valuation) }}</div>
                <div class="text-[10px] text-stone-300 mt-0.5">At ₹{{ number_format($rate22k) }}/g today</div>
            </div>
        </div>
    </div>

    <!-- KYC Profile: Customer, Nominee, and Bank Account Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
        <!-- Customer KYC -->
        <div class="bg-white rounded-3xl p-6 border border-stone-200 shadow-sm space-y-3">
            <div class="flex items-center gap-2 pb-3 border-b border-stone-100 font-bold text-sm text-emerald_theme-800">
                <i class="fa-solid fa-address-card text-emerald_theme-600"></i>
                <span>Customer Identity & Aadhaar</span>
            </div>
            <div class="space-y-2 text-stone-700">
                <div class="flex justify-between">
                    <span class="text-stone-500">Full Name:</span>
                    <span class="font-bold text-stone-900">{{ $account->customer_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">Mobile:</span>
                    <span class="font-semibold text-stone-900">{{ $account->mobile_number }}</span>
                </div>
                @if($account->email)
                <div class="flex justify-between">
                    <span class="text-stone-500">Email:</span>
                    <span class="font-semibold text-stone-900">{{ $account->email }}</span>
                </div>
                @endif
                <div class="flex justify-between bg-emerald_theme-50 p-2 rounded-xl border border-emerald_theme-200">
                    <span class="text-emerald_theme-900 font-semibold">Aadhaar Number:</span>
                    <span class="font-mono font-bold text-emerald_theme-900">{{ $account->aadhaar_number }}</span>
                </div>
                @if($account->pan_number)
                <div class="flex justify-between">
                    <span class="text-stone-500">PAN Number:</span>
                    <span class="font-mono font-semibold text-stone-900">{{ $account->pan_number }}</span>
                </div>
                @endif
                <div class="pt-2 border-t border-stone-100">
                    <span class="text-stone-500 block mb-0.5">Address:</span>
                    <span class="text-stone-800">{{ $account->address }}, {{ $account->city }}, {{ $account->state }} - {{ $account->pincode }}</span>
                </div>
            </div>
        </div>

        <!-- Nominee Details -->
        <div class="bg-white rounded-3xl p-6 border border-stone-200 shadow-sm space-y-3">
            <div class="flex items-center gap-2 pb-3 border-b border-stone-100 font-bold text-sm text-emerald_theme-800">
                <i class="fa-solid fa-users-viewfinder text-emerald_theme-600"></i>
                <span>Nominee Details & Identification</span>
            </div>
            <div class="space-y-2 text-stone-700">
                <div class="flex justify-between">
                    <span class="text-stone-500">Nominee Name:</span>
                    <span class="font-bold text-stone-900">{{ $account->nominee_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">Relationship:</span>
                    <span class="font-semibold text-stone-900">{{ $account->nominee_relationship }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">Nominee Mobile:</span>
                    <span class="font-semibold text-stone-900">{{ $account->nominee_mobile }}</span>
                </div>
                <div class="flex justify-between bg-stone-50 p-2 rounded-xl border border-stone-200">
                    <span class="text-stone-600 font-medium">Nominee ID Card:</span>
                    <span class="font-semibold text-stone-900">{{ $account->nominee_id_card }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">ID Number:</span>
                    <span class="font-mono font-bold text-stone-900">{{ $account->nominee_id_number }}</span>
                </div>
                <div class="pt-2 border-t border-stone-100 text-[11px] text-stone-500">
                    <i class="fa-solid fa-shield-check text-emerald-600 mr-1"></i> Nominee is registered for inheritance and settlement.
                </div>
            </div>
        </div>

        <!-- Bank Details -->
        <div class="bg-white rounded-3xl p-6 border border-stone-200 shadow-sm space-y-3">
            <div class="flex items-center gap-2 pb-3 border-b border-stone-100 font-bold text-sm text-emerald_theme-800">
                <i class="fa-solid fa-building-columns text-emerald_theme-600"></i>
                <span>Linked Bank Account</span>
            </div>
            <div class="space-y-2 text-stone-700">
                <div class="flex justify-between">
                    <span class="text-stone-500">Account Holder:</span>
                    <span class="font-bold text-stone-900">{{ $account->bank_account_holder_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">Bank Name:</span>
                    <span class="font-semibold text-stone-900">{{ $account->bank_name }}</span>
                </div>
                <div class="flex justify-between bg-stone-50 p-2 rounded-xl border border-stone-200">
                    <span class="text-stone-600 font-medium">Account Number:</span>
                    <span class="font-mono font-bold text-stone-900">{{ $account->bank_account_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">IFSC Code:</span>
                    <span class="font-mono font-bold text-emerald_theme-800">{{ $account->bank_ifsc_code }}</span>
                </div>
                @if($account->bank_branch)
                <div class="flex justify-between">
                    <span class="text-stone-500">Branch:</span>
                    <span class="font-semibold text-stone-900">{{ $account->bank_branch }}</span>
                </div>
                @endif
                <div class="pt-2 border-t border-stone-100 text-[11px] text-stone-500">
                    <i class="fa-solid fa-circle-check text-emerald-600 mr-1"></i> Direct bank disbursement / refund account.
                </div>
            </div>
        </div>
    </div>

    <!-- Record Installment Payment Box & Ledger Table Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Record Payment Form (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-stone-200 shadow-sm space-y-4 text-xs">
            <div class="border-b border-stone-100 pb-3">
                <h4 class="font-serif font-bold text-base text-stone-900">Record Installment Payment</h4>
                <p class="text-stone-500 text-[11px]">Collect monthly payment and lock 22K gold at today's rate.</p>
            </div>

            <div class="p-3 bg-emerald_theme-50 rounded-2xl border border-emerald_theme-200 flex items-center justify-between text-xs">
                <span>Today's 22K Rate:</span>
                <span class="font-bold text-emerald_theme-900 font-mono">₹{{ number_format($rate22k) }} / g</span>
            </div>

            <form action="{{ route('admin.schemes.record_payment', $account->id) }}" method="POST" class="space-y-3.5">
                @csrf

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Payment Amount (₹) *</label>
                    <input type="number" step="100" min="100" name="amount" required value="{{ old('amount', $account->monthly_amount) }}" class="w-full px-3 py-2 rounded-xl border border-stone-200 font-bold text-stone-900 text-xs focus:ring-1 focus:ring-emerald_theme-600">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Payment Method *</label>
                    <select name="payment_method" required class="w-full px-3 py-2 rounded-xl border border-stone-200 text-xs focus:ring-1 focus:ring-emerald_theme-600">
                        <option value="upi">UPI / QR</option>
                        <option value="bank_transfer">Bank Transfer (NEFT/RTGS/IMPS)</option>
                        <option value="cash">Counter Cash</option>
                        <option value="card">Debit / Credit Card</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Transaction Reference / UTR</label>
                    <input type="text" name="payment_reference" placeholder="e.g. UTR12345678, CASH-REC-45" class="w-full px-3 py-2 rounded-xl border border-stone-200 text-xs focus:ring-1 focus:ring-emerald_theme-600">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Payment Date *</label>
                    <input type="date" name="payment_date" required value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 rounded-xl border border-stone-200 text-xs focus:ring-1 focus:ring-emerald_theme-600">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Admin Notes</label>
                    <input type="text" name="notes" placeholder="Optional notes" class="w-full px-3 py-2 rounded-xl border border-stone-200 text-xs focus:ring-1 focus:ring-emerald_theme-600">
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald_theme-700 hover:bg-emerald_theme-800 text-white font-bold text-xs shadow transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Record Installment & Credit Gold</span>
                </button>
            </form>
        </div>

        <!-- Installments Ledger Table (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-stone-100 flex items-center justify-between">
                <h4 class="font-serif font-bold text-base text-stone-900">Installments Statement Ledger</h4>
                <span class="text-xs text-stone-500">{{ $account->installments->count() }} records</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-stone-50 text-stone-400 uppercase text-[10px] tracking-wider font-semibold border-b border-stone-100">
                        <tr>
                            <th class="py-3 px-4">Inst #</th>
                            <th class="py-3 px-4">Payment Date</th>
                            <th class="py-3 px-4">Amount</th>
                            <th class="py-3 px-4">Locked Rate</th>
                            <th class="py-3 px-4">Gold Grams</th>
                            <th class="py-3 px-4">Method & Ref</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-stone-700">
                        @forelse($account->installments as $inst)
                            <tr class="hover:bg-stone-50/60 transition {{ $inst->status === 'pending_verification' ? 'bg-amber-50/30' : '' }}">
                                <td class="py-3 px-4 font-bold text-stone-900">#{{ $inst->installment_number }}</td>
                                <td class="py-3 px-4">{{ \Carbon\Carbon::parse($inst->payment_date)->format('d M Y') }}</td>
                                <td class="py-3 px-4 font-bold text-emerald_theme-900 text-sm">₹{{ number_format($inst->amount) }}</td>
                                <td class="py-3 px-4 font-mono">
                                    @if($inst->gold_rate_on_date)
                                        ₹{{ number_format($inst->gold_rate_on_date) }}/g
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-bold text-gold-700 text-sm">
                                    @if($inst->status === 'paid')
                                        {{ number_format($inst->grams_credited, 3) }} g
                                    @else
                                        <span class="text-amber-600 font-semibold text-xs">Pending Review</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <div class="uppercase text-[11px] font-semibold text-stone-800">{{ $inst->payment_method }}</div>
                                    <div class="text-[10px] text-stone-400 font-mono">{{ $inst->payment_reference ?? '—' }}</div>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if($inst->status === 'paid')
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">
                                            Paid & Verified
                                        </span>
                                    @elseif($inst->status === 'pending_verification')
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-800">
                                            Under Review
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-stone-100 text-stone-700">
                                            {{ $inst->status }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right">
                                    @if($inst->status === 'pending_verification' && $inst->installment_number > 1)
                                        <form action="{{ route('admin.schemes.verify_installment', $inst->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-[11px] font-bold shadow-sm">
                                                Verify
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-stone-400 text-[11px]">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-stone-400">
                                    No installments recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-stone-50 font-bold border-t-2 border-stone-200 text-stone-900">
                        <tr>
                            <td colspan="2" class="py-3.5 px-4 text-stone-700">TOTAL:</td>
                            <td class="py-3.5 px-4 text-emerald_theme-900 text-sm">₹{{ number_format($account->total_amount_deposited) }}</td>
                            <td class="py-3.5 px-4">—</td>
                            <td class="py-3.5 px-4 text-gold-700 text-sm">{{ number_format($account->total_gold_grams_accumulated, 3) }} g</td>
                            <td colspan="3" class="py-3.5 px-4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection
