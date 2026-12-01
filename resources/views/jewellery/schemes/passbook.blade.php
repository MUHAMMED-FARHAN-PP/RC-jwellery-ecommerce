@extends('layouts.jewellery')

@section('title', 'Digital Gold Passbook #' . $account->account_number . ' - RC Jewellery')

@section('content')
<div class="py-10 bg-[#FAF7F2] min-h-screen text-[#00281e]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Top Nav / Back to Schemes & Statement Actions -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <a href="{{ route('jewellery.scheme.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-emerald_theme-700 hover:text-emerald_theme-900 transition">
                <i class="fa-solid fa-arrow-left"></i> Back to Investment Schemes
            </a>
            <div class="flex flex-wrap items-center gap-3">
                <!-- Update / Refresh Statement Button -->
                <button onclick="window.location.reload()" title="Refresh live rates and ledger verification" class="px-3.5 py-2 bg-[#FFFDF9] border border-emerald_theme-300 text-emerald_theme-900 text-xs font-bold rounded-xl shadow-sm hover:bg-emerald_theme-50 transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-arrows-rotate text-emerald_theme-600 animate-spin-hover"></i>
                    <span>Update Statement</span>
                </button>

                <button onclick="window.print()" class="px-4 py-2 bg-[#FFFDF9] border border-[#E8DFD1] text-stone-700 text-xs font-bold rounded-xl shadow-sm hover:bg-stone-50 transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-print text-gold-600"></i> Print Passbook
                </button>

                <a href="{{ route('jewellery.home') }}" class="px-4 py-2 bg-emerald_theme-600 hover:bg-emerald_theme-700 text-white text-xs font-bold rounded-xl shadow transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-gem"></i> Explore Jewellery
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-start gap-3 shadow-sm">
                <i class="fa-solid fa-circle-check text-base text-emerald-600 mt-0.5"></i>
                <div class="flex-1">
                    <div class="font-bold text-sm">Enrolment Processed</div>
                    <div>{{ session('success') }}</div>
                </div>
            </div>
        @endif

        @if(session('info'))
            <div class="mb-6 p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-800 text-xs font-medium flex items-start gap-3 shadow-sm">
                <i class="fa-solid fa-circle-info text-base text-blue-600 mt-0.5"></i>
                <div class="flex-1">
                    <div>{{ session('info') }}</div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium flex items-start gap-3 shadow-sm">
                <i class="fa-solid fa-triangle-exclamation text-base text-rose-600 mt-0.5"></i>
                <div class="flex-1">
                    <div>{{ session('error') }}</div>
                </div>
            </div>
        @endif

        <!-- Enrolled User's Schemes List / Switcher ("Show only its schemes") -->
        @if(isset($userAccounts) && $userAccounts->count() > 0)
            <div class="mb-6 bg-[#FFFDF9] rounded-2xl p-4 sm:p-5 border border-[#E8DFD1] shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-3 border-b border-[#E8DFD1] pb-2.5">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-wallet text-emerald_theme-700"></i>
                        <h2 class="font-serif font-bold text-sm text-[#003326]">My Enrolled Gold Schemes</h2>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald_theme-100 text-emerald_theme-900">
                            {{ $userAccounts->count() }} {{ Str::plural('Account', $userAccounts->count()) }} Enrolled
                        </span>
                    </div>
                    <span class="text-[11px] text-stone-500">
                        <i class="fa-solid fa-shield text-emerald_theme-600 mr-1"></i> Isolated Customer Passbook
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($userAccounts as $item)
                        @php
                            $isCurrent = ($item->account_number === $account->account_number);
                        @endphp
                        <a href="{{ route('jewellery.scheme.passbook', $item->account_number) }}" class="p-3.5 rounded-xl border transition flex flex-col justify-between {{ $isCurrent ? 'bg-emerald_theme-50/80 border-emerald_theme-500 ring-2 ring-emerald_theme-500/20 shadow-sm' : 'bg-white border-[#E8DFD1] hover:border-emerald_theme-300 hover:bg-[#FAF7F2]' }}">
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <span class="font-mono font-bold text-xs text-[#00281e] {{ $isCurrent ? 'text-emerald_theme-900 font-extrabold' : '' }}">
                                    {{ $item->account_number }}
                                </span>
                                @if($item->isPendingVerification())
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                        Pending Admin Check
                                    </span>
                                @elseif($item->status === 'active')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        Active
                                    </span>
                                @elseif($item->status === 'matured')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800">
                                        Matured
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-stone-100 text-stone-700">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between text-xs text-stone-600 mt-1">
                                <span>{{ $item->scheme->name ?? 'Swarna Nidhi' }}</span>
                                <span class="font-bold text-[#003326]">₹{{ number_format($item->monthly_amount) }}/mo</span>
                            </div>

                            <div class="flex items-center justify-between text-[11px] text-stone-500 pt-2 mt-2 border-t border-[#E8DFD1]/60">
                                <span>Gold: <strong class="text-gold-700 font-semibold">{{ number_format($item->total_gold_grams_accumulated, 3) }}g</strong></span>
                                <span class="{{ $isCurrent ? 'text-emerald_theme-700 font-bold' : 'text-stone-400' }}">
                                    {{ $isCurrent ? '● Viewing Now' : 'Click to view &rarr;' }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Pending Verification Banner (When Enrolment Amount Awaits Admin Approval) -->
        @if($account->isPendingVerification())
            <div class="mb-6 bg-gradient-to-r from-amber-500/15 via-amber-400/20 to-amber-500/10 border-2 border-amber-400/80 rounded-3xl p-5 sm:p-6 text-stone-900 shadow-md">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-lg flex-shrink-0 shadow">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-serif font-bold text-base text-amber-950">Enrolment Deposit Pending Admin Verification</h3>
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-200/90 text-amber-900 text-[10px] font-bold uppercase tracking-wider">
                                    In Review
                                </span>
                            </div>
                            <p class="text-xs text-amber-900/90 mt-1 leading-relaxed">
                                Your enrolment deposit of <strong class="text-amber-950">₹{{ number_format($account->monthly_amount) }}</strong> via <span class="uppercase font-semibold">{{ $account->first_payment_method }}</span> (Ref: <code class="bg-amber-100 px-1.5 py-0.5 rounded text-amber-950 font-mono">{{ $account->first_payment_reference }}</code>) has been submitted. Our store admin is verifying the payment transaction.
                            </p>
                            <div class="text-[11px] text-amber-800 mt-2 flex flex-wrap items-center gap-3">
                                <span><i class="fa-solid fa-circle-check text-amber-600 mr-1"></i>KYC Details Submitted</span>
                                <span><i class="fa-solid fa-hourglass-half text-amber-600 mr-1"></i>Gold grams will be credited at today's rate upon admin approval</span>
                            </div>
                        </div>
                    </div>

                    <button onclick="window.location.reload()" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl shadow transition inline-flex items-center gap-2 flex-shrink-0">
                        <i class="fa-solid fa-rotate"></i> Check Status
                    </button>
                </div>
            </div>
        @elseif($account->isVerified())
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-xs font-medium flex items-center justify-between gap-3 shadow-sm">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-shield-check text-emerald-600 text-lg"></i>
                    <div>
                        <strong class="text-emerald-950 font-bold">Enrolment Verified by Admin:</strong> Initial investment of ₹{{ number_format($account->verified_amount ?? $account->monthly_amount) }} verified on {{ \Carbon\Carbon::parse($account->verified_at)->format('d M, Y h:i A') }}.
                    </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-200/80 text-emerald-900 text-[10px] font-bold uppercase">
                    Admin Verified
                </span>
            </div>
        @endif

        <!-- Passbook Header Card: Royal Emerald with Gold Metrics -->
        <div class="bg-gradient-to-r from-[#004734] via-[#00563f] to-[#003326] rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden mb-8 border border-gold-500/40">
            <!-- Decorative background pattern -->
            <div class="absolute -right-10 -bottom-10 opacity-10 pointer-events-none text-9xl">
                <i class="fa-solid fa-coins"></i>
            </div>

            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6 border-b border-white/10 pb-6">
                <div>
                    <div class="flex items-center gap-2.5 mb-2">
                        <span class="px-3 py-0.5 rounded-full bg-white/15 text-gold-300 text-[11px] font-bold uppercase tracking-wider border border-white/20">
                            RC Swarna Nidhi Digital Passbook
                        </span>
                        @if($account->isPendingVerification())
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-500/40 text-amber-200 border border-amber-400/50 text-[11px] font-bold uppercase">
                                Verification Pending
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full {{ $account->status === 'active' ? 'bg-emerald-500/30 text-emerald-100 border border-emerald-400/40' : 'bg-stone-500/30 text-stone-200' }} text-[11px] font-semibold uppercase">
                                {{ ucfirst($account->status) }}
                            </span>
                        @endif
                    </div>
                    <h1 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-[#FFFDF9]">
                        {{ $account->customer_name }}
                    </h1>
                    <p class="text-xs text-stone-200 mt-1 flex flex-wrap items-center gap-4">
                        <span><i class="fa-solid fa-id-card-clip text-gold-400 mr-1"></i> A/C No: <strong class="text-white tracking-wider">{{ $account->account_number }}</strong></span>
                        <span><i class="fa-solid fa-calendar text-gold-400 mr-1"></i> Started: {{ \Carbon\Carbon::parse($account->start_date)->format('d M, Y') }}</span>
                        <span><i class="fa-solid fa-flag-checkered text-gold-400 mr-1"></i> Maturity: {{ \Carbon\Carbon::parse($account->maturity_date)->format('d M, Y') }}</span>
                    </p>
                </div>

                <div class="text-right bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 min-w-[200px]">
                    <div class="text-[11px] text-stone-200 uppercase font-medium">Scheme Plan</div>
                    <div class="font-serif font-bold text-lg text-gold-300">{{ $account->scheme->name ?? 'Swarna Nidhi 11+1' }}</div>
                    <div class="text-xs text-stone-200 mt-1">
                        Duration: <strong>{{ $account->scheme->duration_months ?? 11 }} Months</strong> + <strong>1 Month Free</strong>
                    </div>
                </div>
            </div>

            <!-- Metrics Bar -->
            <div class="relative z-10 grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6">
                <div class="bg-black/20 rounded-2xl p-4 border border-white/10">
                    <div class="text-[11px] text-stone-300 font-medium">Monthly Installment</div>
                    <div class="font-bold text-xl sm:text-2xl text-white mt-1">
                        ₹{{ number_format($account->monthly_amount) }}
                    </div>
                    <div class="text-[10px] text-emerald-200 mt-0.5">Fixed commitment</div>
                </div>

                <div class="bg-black/20 rounded-2xl p-4 border border-white/10">
                    <div class="text-[11px] text-stone-300 font-medium">Total Deposited</div>
                    <div class="font-bold text-xl sm:text-2xl text-gold-300 mt-1">
                        ₹{{ number_format($account->total_amount_deposited) }}
                    </div>
                    <div class="text-[10px] text-stone-300 mt-0.5">
                        @if($account->isPendingVerification())
                            <span class="text-amber-300 font-semibold">1st Deposit In Verification</span>
                        @else
                            {{ $account->paid_installments_count }} of {{ $account->scheme->duration_months ?? 11 }} paid
                        @endif
                    </div>
                </div>

                <div class="bg-black/20 rounded-2xl p-4 border border-white/10">
                    <div class="text-[11px] text-stone-300 font-medium">Gold Grams Credited</div>
                    <div class="font-bold text-xl sm:text-2xl text-white mt-1">
                        {{ number_format($account->total_gold_grams_accumulated, 3) }} <span class="text-xs font-normal">g</span>
                    </div>
                    <div class="text-[10px] text-gold-300 mt-0.5">22K Fine Gold</div>
                </div>

                <div class="bg-black/20 rounded-2xl p-4 border border-white/10">
                    <div class="text-[11px] text-stone-300 font-medium">Current Valuation (22K)</div>
                    @php
                        $currentVal = round($account->total_gold_grams_accumulated * $rate22k, 2);
                    @endphp
                    <div class="font-bold text-xl sm:text-2xl text-emerald-200 mt-1">
                        ₹{{ number_format($currentVal) }}
                    </div>
                    <div class="text-[10px] text-stone-300 mt-0.5">At ₹{{ number_format($rate22k) }}/g today</div>
                </div>
            </div>

            <!-- Installment Progress Bar -->
            <div class="relative z-10 mt-6 pt-4 border-t border-white/10">
                <div class="flex items-center justify-between text-xs text-stone-200 mb-2 font-medium">
                    <span>Maturity Progress: {{ $account->paid_installments_count }} / {{ $account->scheme->duration_months ?? 11 }} Months Completed</span>
                    @php
                        $totalMonths = (int) ($account->scheme->duration_months ?? 11);
                        $percent = min(100, round(($account->paid_installments_count / max(1, $totalMonths)) * 100));
                    @endphp
                    <span class="text-gold-300 font-bold">{{ $percent }}%</span>
                </div>
                <div class="w-full bg-white/20 h-3 rounded-full overflow-hidden p-0.5">
                    <div class="bg-gradient-to-r from-gold-400 to-gold-200 h-full rounded-full transition-all duration-500" style="width: {{ $percent }}%"></div>
                </div>
            </div>
        </div>

        <!-- KYC & Account Holder Details: Pearl Cream Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 text-xs">
            <!-- Customer Details Card -->
            <div class="bg-[#FFFDF9] rounded-3xl p-6 border border-[#E8DFD1] shadow-md text-[#00281e]">
                <div class="flex items-center gap-2.5 pb-3 border-b border-[#E8DFD1] mb-4 text-emerald_theme-800 font-bold text-sm">
                    <i class="fa-solid fa-user-shield text-base text-emerald_theme-600"></i>
                    <span>Customer Details</span>
                </div>
                <div class="space-y-2.5">
                    <div class="flex justify-between">
                        <span class="text-stone-500">Full Name:</span>
                        <span class="font-semibold text-[#003326]">{{ $account->customer_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-500">Mobile:</span>
                        <span class="font-semibold text-[#003326]">{{ $account->mobile_number }}</span>
                    </div>
                    @if($account->email)
                    <div class="flex justify-between">
                        <span class="text-stone-500">Email:</span>
                        <span class="font-semibold text-[#003326]">{{ $account->email }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-stone-500">Aadhaar No:</span>
                        @php
                            $maskedAadhaar = strlen($account->aadhaar_number) >= 4 
                                ? 'XXXX XXXX ' . substr($account->aadhaar_number, -4) 
                                : $account->aadhaar_number;
                        @endphp
                        <span class="font-semibold text-emerald_theme-700 tracking-wider">{{ $maskedAadhaar }}</span>
                    </div>
                    @if($account->pan_number)
                    <div class="flex justify-between">
                        <span class="text-stone-500">PAN Card:</span>
                        <span class="font-semibold text-[#003326]">{{ $account->pan_number }}</span>
                    </div>
                    @endif
                    <div class="pt-2 border-t border-[#E8DFD1]">
                        <span class="text-stone-500 block mb-0.5">Registered Address:</span>
                        <span class="text-stone-700 leading-relaxed">{{ $account->address }}, {{ $account->city }}, {{ $account->state }} - {{ $account->pincode }}</span>
                    </div>
                </div>
            </div>

            <!-- Nominee Details Card -->
            <div class="bg-[#FFFDF9] rounded-3xl p-6 border border-[#E8DFD1] shadow-md text-[#00281e]">
                <div class="flex items-center gap-2.5 pb-3 border-b border-[#E8DFD1] mb-4 text-emerald_theme-800 font-bold text-sm">
                    <i class="fa-solid fa-users-viewfinder text-base text-emerald_theme-600"></i>
                    <span>Nominee Details</span>
                </div>
                <div class="space-y-2.5">
                    <div class="flex justify-between">
                        <span class="text-stone-500">Nominee Name:</span>
                        <span class="font-semibold text-[#003326]">{{ $account->nominee_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-500">Relationship:</span>
                        <span class="font-semibold text-[#003326]">{{ $account->nominee_relationship }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-500">Nominee Mobile:</span>
                        <span class="font-semibold text-[#003326]">{{ $account->nominee_mobile }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-500">Nominee ID Card:</span>
                        <span class="font-semibold text-[#003326]">{{ $account->nominee_id_card }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-500">Nominee ID No:</span>
                        <span class="font-semibold text-emerald_theme-700 tracking-wider">{{ $account->nominee_id_number }}</span>
                    </div>
                    <div class="pt-3 border-t border-[#E8DFD1] text-[11px] text-stone-500 flex items-center gap-1.5">
                        <i class="fa-solid fa-lock text-gold-600"></i>
                        <span>Nominee is legally recognized for scheme maturity claim.</span>
                    </div>
                </div>
            </div>

            <!-- Linked Bank Account Card -->
            <div class="bg-[#FFFDF9] rounded-3xl p-6 border border-[#E8DFD1] shadow-md text-[#00281e]">
                <div class="flex items-center gap-2.5 pb-3 border-b border-[#E8DFD1] mb-4 text-emerald_theme-800 font-bold text-sm">
                    <i class="fa-solid fa-building-columns text-base text-emerald_theme-600"></i>
                    <span>Linked Bank Account</span>
                </div>
                <div class="space-y-2.5">
                    <div class="flex justify-between">
                        <span class="text-stone-500">A/C Holder Name:</span>
                        <span class="font-semibold text-[#003326]">{{ $account->bank_account_holder_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-500">Bank Name:</span>
                        <span class="font-semibold text-[#003326]">{{ $account->bank_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-500">Account Number:</span>
                        @php
                            $maskedAcc = strlen($account->bank_account_number) >= 4
                                ? str_repeat('X', strlen($account->bank_account_number) - 4) . substr($account->bank_account_number, -4)
                                : $account->bank_account_number;
                        @endphp
                        <span class="font-semibold text-[#003326] font-mono">{{ $maskedAcc }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-500">IFSC Code:</span>
                        <span class="font-semibold text-emerald_theme-700 font-mono">{{ $account->bank_ifsc_code }}</span>
                    </div>
                    @if($account->bank_branch)
                    <div class="flex justify-between">
                        <span class="text-stone-500">Branch:</span>
                        <span class="font-semibold text-[#003326]">{{ $account->bank_branch }}</span>
                    </div>
                    @endif
                    <div class="pt-3 border-t border-[#E8DFD1] text-[11px] text-stone-500 flex items-center gap-1.5">
                        <i class="fa-solid fa-shield-check text-emerald-600"></i>
                        <span>Direct refund / maturity credit to this account.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Installments Ledger Table -->
        <div class="bg-[#FFFDF9] rounded-3xl border border-[#E8DFD1] shadow-xl overflow-hidden mb-12">
            <div class="p-6 border-b border-[#E8DFD1] flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-serif font-bold text-lg text-emerald_theme-800">Installment Ledger & Gold Grams Statement</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Every verified installment locks pure gold at that day's live 22K board rate.</p>
                </div>
                <div class="text-xs bg-emerald_theme-50 text-emerald_theme-900 border border-emerald_theme-200 rounded-xl px-3 py-1.5 font-medium flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Today's 22K Board Rate: <strong class="text-emerald_theme-800">₹{{ number_format($rate22k) }} / gram</strong></span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#FAF7F2] text-stone-500 uppercase text-[10px] tracking-wider border-b border-[#E8DFD1]">
                        <tr>
                            <th class="py-3.5 px-4 font-semibold">Inst #</th>
                            <th class="py-3.5 px-4 font-semibold">Payment Date</th>
                            <th class="py-3.5 px-4 font-semibold">Amount Paid</th>
                            <th class="py-3.5 px-4 font-semibold">Locked 22K Rate</th>
                            <th class="py-3.5 px-4 font-semibold">Gold Grams Credited</th>
                            <th class="py-3.5 px-4 font-semibold">Payment Mode</th>
                            <th class="py-3.5 px-4 font-semibold">Reference</th>
                            <th class="py-3.5 px-4 font-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8DFD1] text-stone-700">
                        @forelse($account->installments as $inst)
                            <tr class="hover:bg-[#FAF7F2] transition">
                                <td class="py-3.5 px-4 font-bold text-stone-900">
                                    #{{ $inst->installment_number }}
                                </td>
                                <td class="py-3.5 px-4 font-medium">
                                    {{ \Carbon\Carbon::parse($inst->payment_date)->format('d M, Y') }}
                                </td>
                                <td class="py-3.5 px-4 font-bold text-emerald_theme-800 text-sm">
                                    ₹{{ number_format($inst->amount) }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($inst->gold_rate_on_date)
                                        ₹{{ number_format($inst->gold_rate_on_date) }}/g
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-bold text-gold-700 text-sm">
                                    @if($inst->status === 'paid')
                                        {{ number_format($inst->grams_credited, 3) }} g
                                    @else
                                        <span class="text-amber-600 font-semibold text-xs">Pending Verification</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 uppercase text-[11px] font-medium text-stone-600">
                                    {{ $inst->payment_method }}
                                </td>
                                <td class="py-3.5 px-4 font-mono text-[11px] text-stone-500">
                                    {{ $inst->payment_reference ?? '—' }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if($inst->status === 'paid')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800 border border-emerald-300">
                                            <i class="fa-solid fa-check text-[9px] mr-1"></i> Verified
                                        </span>
                                    @elseif($inst->status === 'pending_verification')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-800 border border-amber-300">
                                            <i class="fa-solid fa-hourglass-half text-[9px] mr-1"></i> Under Review
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-stone-100 text-stone-700">
                                            {{ $inst->status }}
                                        </span>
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
                    <tfoot class="bg-[#FAF7F2] font-bold border-t-2 border-[#E8DFD1] text-[#00281e]">
                        <tr>
                            <td colspan="2" class="py-4 px-4 text-stone-700">TOTAL ACCUMULATED</td>
                            <td class="py-4 px-4 text-emerald_theme-800 text-sm">₹{{ number_format($account->total_amount_deposited) }}</td>
                            <td class="py-4 px-4">—</td>
                            <td class="py-4 px-4 text-gold-700 text-sm">{{ number_format($account->total_gold_grams_accumulated, 3) }} g</td>
                            <td colspan="3" class="py-4 px-4 text-right text-stone-600 text-xs font-normal">
                                12th Month Bonus will add <strong class="text-emerald_theme-700">₹{{ number_format($account->monthly_amount) }}</strong> at maturity!
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Maturity Terms & Store Assistance -->
        <div class="bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 border border-[#E8DFD1] shadow-md flex flex-col md:flex-row items-center justify-between gap-6 text-[#00281e]">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gold-100 text-gold-800 flex items-center justify-center text-xl flex-shrink-0 font-bold shadow-sm">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
                <div>
                    <h3 class="font-serif font-bold text-base text-emerald_theme-800">Maturity & Gold Jewellery Redemption</h3>
                    <p class="text-xs text-stone-600 mt-1 leading-relaxed max-w-2xl">
                        Upon paying all 11 installments, the 12th installment of <strong class="text-emerald_theme-700">₹{{ number_format($account->monthly_amount) }}</strong> is credited by RC Jewellery. You can redeem the full amount against any Touch 92–105 gold jewellery with <strong class="text-gold-700">100% waiver on making charges</strong>.
                    </p>
                </div>
            </div>
            <div class="flex-shrink-0">
                <a href="{{ route('jewellery.calculator') }}" class="px-5 py-2.5 rounded-xl bg-emerald_theme-600 hover:bg-emerald_theme-700 text-white font-bold text-xs shadow transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-calculator"></i> Try Live Price Calculator
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
