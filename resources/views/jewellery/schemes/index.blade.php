@extends('layouts.jewellery')

@section('title', 'Gold Investment Scheme (11 + 1 Months) - RC Jewellery')

@section('content')
<div class="py-12 bg-[#FAF7F2] min-h-screen text-[#00281e]" x-data="schemeCalculator()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-8">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-emerald_theme-50 text-emerald_theme-800 text-xs font-bold uppercase tracking-wider mb-2 border border-emerald_theme-200 shadow-sm">
                <i class="fa-solid fa-piggy-bank text-gold-600"></i>
                RC Swarna Nidhi Savings Scheme
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-emerald_theme-800">
                Save in Pure Gold with 1 Month Bonus
            </h1>
            <p class="text-stone-600 text-xs sm:text-sm mt-2 max-w-2xl mx-auto">
                Pay 11 monthly installments of your chosen amount. RC Jewellery contributes the <strong class="text-emerald_theme-700">12th installment completely FREE</strong>, plus enjoy <strong class="text-gold-700">100% waiver on making charges</strong> upon redemption!
            </p>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-start gap-3 shadow-sm">
                <i class="fa-solid fa-circle-check text-base text-emerald-600 mt-0.5"></i>
                <div class="flex-1">
                    <div class="font-bold text-sm">Enrolment Success</div>
                    <div>{{ session('success') }}</div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium flex items-start gap-3 shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-base text-rose-600 mt-0.5"></i>
                <div class="flex-1">
                    <div>{{ session('error') }}</div>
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

        <!-- Enrolled Customers Passbook Lookup & Existing Accounts Bar -->
        <div class="mb-10 bg-[#FFFDF9] rounded-3xl p-6 sm:p-7 border border-[#E8DFD1] shadow-md">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-5">
                    <div class="flex items-center gap-2 mb-1">
                        <i class="fa-solid fa-book-bookmark text-emerald_theme-700 text-base"></i>
                        <h2 class="font-serif font-bold text-base sm:text-lg text-[#003326]">Already Enrolled? View Your Passbook</h2>
                    </div>
                    <p class="text-xs text-stone-600">Enter your Account Number (e.g. <code>RCIS-2026-XXXXX</code>) or registered Mobile Number to access your isolated digital passbook statement.</p>
                </div>

                <div class="lg:col-span-7">
                    <form action="{{ route('jewellery.scheme.find_passbook') }}" method="POST" class="flex flex-col sm:flex-row gap-2.5">
                        @csrf
                        <div class="relative flex-1">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-stone-400 text-xs"></i>
                            <input type="text" name="identifier" required placeholder="Account Number or Mobile Number..." class="w-full pl-9 pr-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-xs text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600 font-semibold shadow-inner">
                        </div>
                        <button type="submit" class="px-5 py-2.5 bg-emerald_theme-700 hover:bg-emerald_theme-800 text-white text-xs font-bold rounded-xl shadow transition flex items-center justify-center gap-2 whitespace-nowrap">
                            <i class="fa-solid fa-arrow-right-to-bracket text-gold-400"></i>
                            <span>Open My Passbook</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- If user has already enrolled accounts in this session or account -->
            @if(isset($myAccounts) && $myAccounts->count() > 0)
                <div class="mt-4 pt-4 border-t border-[#E8DFD1]">
                    <div class="text-[11px] font-bold text-stone-500 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                        <i class="fa-solid fa-clock-rotate-left text-emerald_theme-600"></i>
                        <span>Your Enrolled Schemes:</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($myAccounts as $mAcc)
                            <a href="{{ route('jewellery.scheme.passbook', $mAcc->account_number) }}" class="px-3 py-1.5 rounded-xl bg-[#FAF7F2] hover:bg-emerald_theme-50 border border-[#D8CEBC] hover:border-emerald_theme-400 text-xs text-stone-800 font-medium inline-flex items-center gap-2 transition">
                                <span class="font-mono font-bold text-emerald_theme-900">{{ $mAcc->account_number }}</span>
                                <span class="text-stone-500">({{ $mAcc->customer_name }})</span>
                                @if($mAcc->isPendingVerification())
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-100 text-amber-800">Pending</span>
                                @else
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-100 text-emerald-800">Active</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- 3 Feature Highlight Cards: Pearl Cream on Silk Canvas -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="p-6 bg-[#FFFDF9] rounded-3xl border border-[#E8DFD1] shadow-md flex items-start gap-4 luxury-card">
                <div class="w-12 h-12 rounded-2xl bg-emerald_theme-50 text-emerald_theme-700 border border-emerald_theme-200 flex items-center justify-center text-xl flex-shrink-0 font-bold shadow-sm">
                    <i class="fa-solid fa-gift text-gold-600"></i>
                </div>
                <div>
                    <h3 class="font-serif font-bold text-base text-[#003326]">1 Month Free Bonus</h3>
                    <p class="text-xs text-stone-600 mt-1 leading-relaxed">Pay 11 installments. The 12th installment is paid by RC Jewellery on your behalf.</p>
                </div>
            </div>

            <div class="p-6 bg-[#FFFDF9] rounded-3xl border border-[#E8DFD1] shadow-md flex items-start gap-4 luxury-card">
                <div class="w-12 h-12 rounded-2xl bg-gold-50 text-gold-700 border border-gold-200 flex items-center justify-center text-xl flex-shrink-0 font-bold shadow-sm">
                    <i class="fa-solid fa-percent text-gold-600"></i>
                </div>
                <div>
                    <h3 class="font-serif font-bold text-base text-[#003326]">0% Making Charges</h3>
                    <p class="text-xs text-stone-600 mt-1 leading-relaxed">Redeem your accumulated maturity amount against any gold jewellery with 100% making charge waiver.</p>
                </div>
            </div>

            <div class="p-6 bg-[#FFFDF9] rounded-3xl border border-[#E8DFD1] shadow-md flex items-start gap-4 luxury-card">
                <div class="w-12 h-12 rounded-2xl bg-emerald_theme-50 text-emerald_theme-700 border border-emerald_theme-200 flex items-center justify-center text-xl flex-shrink-0 font-bold shadow-sm">
                    <i class="fa-solid fa-shield-halved text-emerald_theme-600"></i>
                </div>
                <div>
                    <h3 class="font-serif font-bold text-base text-[#003326]">Full KYC & Nominee Security</h3>
                    <p class="text-xs text-stone-600 mt-1 leading-relaxed">Government compliant Aadhaar identification, nominee assignment, and linked bank account protection.</p>
                </div>
            </div>
        </div>

        <!-- Scheme Enrolment Form & Live Benefit Calculator -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Enrolment Form in Pearl Cream Card (8 cols) -->
            <div class="lg:col-span-8 bg-[#FFFDF9] rounded-3xl p-6 sm:p-10 border border-[#E8DFD1] shadow-xl space-y-6 text-xs text-[#00281e]">
                <div class="border-b border-[#E8DFD1] pb-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-serif font-bold text-2xl text-emerald_theme-800">Scheme Enrolment Application</h2>
                        <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold">
                            <i class="fa-solid fa-user-check text-amber-600 mr-1"></i> Admin Amount Verification
                        </span>
                    </div>
                    <p class="text-stone-500 text-xs mt-0.5">Please provide accurate personal, Aadhaar, nominee, and bank details for your digital passbook</p>
                </div>

                <form action="{{ route('jewellery.scheme.enroll') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Scheme Selection & Monthly Deposit -->
                    <div class="p-5 rounded-2xl bg-[#FAF7F2] border border-[#E8DFD1] space-y-4">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-coins text-gold-600 text-sm"></i>
                            <h3 class="font-bold text-xs uppercase tracking-wider text-emerald_theme-800">1. Select Scheme & Monthly Deposit</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Select Investment Scheme *</label>
                                <select name="investment_scheme_id" required class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600 font-semibold text-xs">
                                    @foreach($schemes as $s)
                                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Monthly Amount (₹) *</label>
                                <div class="flex items-center gap-2">
                                    <input type="number" step="500" min="500" max="100000" name="monthly_amount" required x-model.number="monthlyAmount" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl font-bold text-[#003326] bg-white focus:outline-none focus:ring-1 focus:ring-emerald_theme-600 text-sm">
                                </div>
                                <div class="flex flex-wrap gap-1 mt-2">
                                    <button type="button" @click="monthlyAmount = 2000" class="px-2.5 py-1 bg-white border border-[#D8CEBC] text-stone-700 rounded font-semibold text-[10px]">₹2,000</button>
                                    <button type="button" @click="monthlyAmount = 5000" class="px-2.5 py-1 bg-emerald_theme-600 border border-emerald_theme-600 text-white rounded font-bold text-[10px] shadow-sm">₹5,000 (Popular)</button>
                                    <button type="button" @click="monthlyAmount = 10000" class="px-2.5 py-1 bg-white border border-[#D8CEBC] text-stone-700 rounded font-semibold text-[10px]">₹10,000</button>
                                    <button type="button" @click="monthlyAmount = 25000" class="px-2.5 py-1 bg-white border border-[#D8CEBC] text-stone-700 rounded font-semibold text-[10px]">₹25,000</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Personal & Aadhaar Details -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 border-b border-[#E8DFD1] pb-2">
                            <i class="fa-solid fa-user-shield text-emerald_theme-600 text-sm"></i>
                            <h3 class="font-bold text-xs uppercase tracking-wider text-emerald_theme-800">2. Customer KYC & Aadhaar Details</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Customer Full Name (as on Aadhaar) *</label>
                                <input type="text" name="customer_name" required value="{{ auth()->user()?->name ?? old('customer_name') }}" placeholder="e.g. Priya Sharma" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Mobile Phone (linked with Aadhaar) *</label>
                                <input type="text" name="mobile_number" required value="{{ auth()->user()?->phone ?? old('mobile_number') }}" placeholder="+91 98765 43210" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Customer Aadhaar Card Number (12 Digits) *</label>
                                <input type="text" name="aadhaar_number" required placeholder="XXXX XXXX XXXX" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl font-mono bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600 font-bold">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">PAN Card Number (Optional)</label>
                                <input type="text" name="pan_number" placeholder="ABCDE1234F" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl font-mono uppercase bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">Full Residential Address *</label>
                                <textarea name="address" required rows="2" placeholder="House/Flat No., Street, Landmark" class="w-full px-3.5 py-2 border border-[#D8CEBC] rounded-xl bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600"></textarea>
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">City *</label>
                                <input type="text" name="city" required value="Mumbai" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">PIN / Postal Code *</label>
                                <input type="text" name="pincode" required value="400001" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600">
                            </div>

                            <input type="hidden" name="state" value="Maharashtra">
                            <input type="hidden" name="email" value="{{ auth()->user()?->email ?? 'customer@example.com' }}">
                        </div>
                    </div>

                    <!-- Nominee Details -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 border-b border-[#E8DFD1] pb-2">
                            <i class="fa-solid fa-users text-emerald_theme-600 text-sm"></i>
                            <h3 class="font-bold text-xs uppercase tracking-wider text-emerald_theme-800">3. Nominee Details (Mandatory)</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Nominee Full Name *</label>
                                <input type="text" name="nominee_name" required placeholder="e.g. Rohit Sharma" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Relationship with Customer *</label>
                                <select name="nominee_relationship" required class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600">
                                    <option value="Spouse">Spouse</option>
                                    <option value="Father">Father</option>
                                    <option value="Mother">Mother</option>
                                    <option value="Son">Son</option>
                                    <option value="Daughter">Daughter</option>
                                    <option value="Brother">Brother</option>
                                    <option value="Sister">Sister</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Nominee Mobile Phone *</label>
                                <input type="text" name="nominee_mobile" required placeholder="+91 98111 99887" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Nominee ID Card Type *</label>
                                <select name="nominee_id_card" required class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600">
                                    <option value="Aadhaar Card">Aadhaar Card</option>
                                    <option value="PAN Card">PAN Card</option>
                                    <option value="Voter ID Card">Voter ID Card</option>
                                    <option value="Passport">Passport</option>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">Nominee ID Card Number *</label>
                                <input type="text" name="nominee_id_number" required placeholder="Enter Nominee's ID number" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl font-mono bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600 font-bold">
                            </div>
                        </div>
                    </div>

                    <!-- Customer Bank Account Details -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 border-b border-[#E8DFD1] pb-2">
                            <i class="fa-solid fa-building-columns text-emerald_theme-600 text-sm"></i>
                            <h3 class="font-bold text-xs uppercase tracking-wider text-emerald_theme-800">4. Customer Bank Account Details</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Account Holder Name *</label>
                                <input type="text" name="bank_account_holder_name" required placeholder="As shown on passbook / cheque" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Bank Name *</label>
                                <input type="text" name="bank_name" required placeholder="e.g. State Bank of India, HDFC, ICICI" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Bank Account Number *</label>
                                <input type="text" name="bank_account_number" required placeholder="Enter full account number" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl font-mono bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600 font-bold">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Bank IFSC Code *</label>
                                <input type="text" name="bank_ifsc_code" required placeholder="e.g. HDFC0000128" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl font-mono uppercase bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600 font-bold">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">Bank Branch Location (Optional)</label>
                                <input type="text" name="bank_branch" placeholder="Branch City / Area" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600">
                            </div>
                        </div>
                    </div>

                    <!-- 1st Installment Payment & Reference -->
                    <div class="p-5 rounded-2xl bg-[#FAF7F2] border border-[#E8DFD1] space-y-4">
                        <div class="flex items-center justify-between">
                            <label class="block font-bold text-xs uppercase tracking-wider text-emerald_theme-800">5. 1st Installment Deposit Method</label>
                            <span class="text-[11px] text-amber-700 font-semibold flex items-center gap-1">
                                <i class="fa-solid fa-shield text-amber-600"></i> Admin Verified Before Credit
                            </span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                            <label class="p-3 rounded-xl border border-[#D8CEBC] bg-white flex items-center gap-2 cursor-pointer hover:border-emerald_theme-600">
                                <input type="radio" name="first_payment_method" value="upi" checked class="accent-emerald_theme-600">
                                <span class="font-bold text-[#00281e]">UPI / QR</span>
                            </label>
                            <label class="p-3 rounded-xl border border-[#D8CEBC] bg-white flex items-center gap-2 cursor-pointer hover:border-emerald_theme-600">
                                <input type="radio" name="first_payment_method" value="netbanking" class="accent-emerald_theme-600">
                                <span class="font-bold text-[#00281e]">Netbanking</span>
                            </label>
                            <label class="p-3 rounded-xl border border-[#D8CEBC] bg-white flex items-center gap-2 cursor-pointer hover:border-emerald_theme-600">
                                <input type="radio" name="first_payment_method" value="cash" class="accent-emerald_theme-600">
                                <span class="font-bold text-[#00281e]">Store Cash</span>
                            </label>
                            <label class="p-3 rounded-xl border border-[#D8CEBC] bg-white flex items-center gap-2 cursor-pointer hover:border-emerald_theme-600">
                                <input type="radio" name="first_payment_method" value="card" class="accent-emerald_theme-600">
                                <span class="font-bold text-[#00281e]">Debit Card</span>
                            </label>
                        </div>

                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Transaction Reference / UTR Number (Optional)</label>
                            <input type="text" name="first_payment_reference" placeholder="e.g. UPI-12345678, IMPS-REF-9988, Counter receipt" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl bg-white text-xs font-mono text-[#00281e] focus:outline-none focus:ring-1 focus:ring-emerald_theme-600">
                            <p class="text-[11px] text-stone-500 mt-1">Our store administrator will verify this initial deposit against your transaction reference.</p>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-stone-950 font-bold rounded-2xl shadow-lg transition-all text-xs uppercase tracking-wider">
                        Enroll in Gold Investment Scheme & Open Digital Passbook &rarr;
                    </button>
                </form>
            </div>

            <!-- Right: Live Benefit Calculator in Deep Royal Emerald (4 cols) -->
            <div class="lg:col-span-4 space-y-6 sticky top-28">
                <div class="bg-gradient-to-b from-[#004734] to-[#00241b] rounded-3xl p-6 sm:p-8 text-white shadow-2xl border border-gold-500/50 space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-white/10">
                        <span class="text-xs font-bold text-gold-300 uppercase tracking-wider">Maturity Returns Benefit</span>
                        <span class="px-2 py-0.5 rounded bg-[#001c15] text-gold-300 text-[10px] font-bold border border-gold-500/30">11 + 1 Bonus</span>
                    </div>

                    <div class="space-y-3 text-xs">
                        <div class="flex justify-between text-stone-200">
                            <span>Your Monthly Deposit:</span>
                            <span class="font-bold text-white text-sm" x-text="'₹' + formatNumber(monthlyAmount)"></span>
                        </div>
                        <div class="flex justify-between text-stone-200">
                            <span>Your 11 Months Contribution:</span>
                            <span class="font-bold text-white text-sm" x-text="'₹' + formatNumber(monthlyAmount * 11)"></span>
                        </div>
                        <div class="p-3 rounded-xl bg-gold-500/20 border border-gold-400/40 text-gold-300 flex justify-between items-center">
                            <div>
                                <span class="font-bold block text-xs">12th Month Free Bonus</span>
                                <span class="text-[10px] text-stone-300">Paid by RC Jewellery</span>
                            </div>
                            <span class="font-bold text-sm text-gold-300" x-text="'+₹' + formatNumber(monthlyAmount)"></span>
                        </div>

                        <div class="pt-2 border-t border-white/10 flex justify-between items-end">
                            <div>
                                <div class="text-[10px] text-gold-300 uppercase tracking-wider font-semibold">Total Maturity Credit</div>
                                <div class="text-[10px] text-stone-300">To buy any 22K/24K Gold</div>
                            </div>
                            <div class="font-serif text-2xl font-bold text-gold-300" x-text="'₹' + formatNumber(monthlyAmount * 12)"></div>
                        </div>

                        <div class="pt-3 border-t border-white/10 text-[11px] text-stone-200 space-y-1">
                            <div class="flex items-center gap-1.5 text-gold-300 font-semibold">
                                <i class="fa-solid fa-check text-xs"></i> 100% Making Charge Discount
                            </div>
                            <div class="flex items-center gap-1.5 text-gold-300 font-semibold">
                                <i class="fa-solid fa-check text-xs"></i> Pure 22K (Touch 92-105) BIS Hallmarked
                            </div>
                            <div class="flex items-center gap-1.5 text-gold-300 font-semibold">
                                <i class="fa-solid fa-check text-xs"></i> Nominee Protection & Security
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function schemeCalculator() {
        return {
            monthlyAmount: 5000,
            formatNumber(num) {
                return Number(num).toLocaleString('en-IN');
            }
        }
    }
</script>
@endpush
