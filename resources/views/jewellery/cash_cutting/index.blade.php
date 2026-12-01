@extends('layouts.jewellery')

@section('title', '24K Cash Cutting Scheme (Spot Bullion Bhav) - RC Jewellery')

@section('content')
<div class="py-12 bg-[#FAF7F2] min-h-screen text-[#00281e]" x-data="cashCuttingApp({{ $cashCutRate24k }}, {{ $sellRate24k }})">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-8">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#004734] text-gold-300 text-xs font-bold uppercase tracking-wider mb-2 border border-gold-500/40 shadow-sm">
                <i class="fa-solid fa-coins text-gold-400"></i>
                24K Pure 999 Bullion Spot Trading & P&L Calculator
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-[#00281e]">
                24K Gold Cash Cutting Scheme
            </h1>
            <p class="text-[#4a5f54] text-xs sm:text-sm mt-2 max-w-2xl mx-auto leading-relaxed">
                Allocate cash directly for certified pure 24K (999 Purity) investment bullion bars and coins at today's official Kerala bullion spot market rate. Buy or sell with real-time profit & loss calculation.
            </p>
        </div>

        @if(session('success'))
            <div class="mb-8 p-4 rounded-2xl bg-[#004734] border border-emerald-500/50 text-emerald-100 text-xs font-medium flex items-start gap-3 shadow-lg">
                <i class="fa-solid fa-circle-check text-base text-gold-400 mt-0.5"></i>
                <div class="flex-1">
                    <div class="font-bold text-sm text-white">Spot Order Processed!</div>
                    <div>{{ session('success') }}</div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-8 p-4 rounded-2xl bg-rose-900 border border-rose-500 text-rose-100 text-xs font-medium flex items-start gap-3 shadow-lg">
                <i class="fa-solid fa-triangle-exclamation text-base text-rose-300 mt-0.5"></i>
                <div class="flex-1">
                    <div>{{ session('error') }}</div>
                </div>
            </div>
        @endif

        <!-- Live Cash Cut Bhav Board (Hero Royal Emerald Board) -->
        <div class="bg-gradient-to-br from-[#004734] via-[#003829] to-[#00241b] rounded-3xl p-6 sm:p-8 text-white shadow-2xl relative overflow-hidden mb-10 border border-gold-500/30">
            <div class="absolute -right-12 -top-12 text-white/5 text-9xl pointer-events-none">
                <i class="fa-solid fa-vault"></i>
            </div>

            <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
                <div>
                    <span class="px-3 py-0.5 rounded-full bg-[#001c15] text-gold-300 text-[11px] font-bold uppercase tracking-wider border border-gold-500/30">
                        Kerala Bullion Spot Market
                    </span>
                    <h2 class="font-serif text-2xl font-bold mt-2 text-white">24K 999 Pure Gold</h2>
                </div>

                <div class="bg-[#001c15]/80 backdrop-blur-sm rounded-2xl p-4 border border-gold-500/30 flex items-center justify-between">
                    <div>
                        <div class="text-[11px] text-stone-400 uppercase">Today's Market Rate</div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-gold-300">₹{{ number_format($cashCutRate24k) }}</div>
                        <div class="text-[10px] text-emerald-300 font-medium">Per gram 24K spot rate</div>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-gold-400/20 text-gold-300 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                </div>

                <div class="bg-[#001c15]/80 backdrop-blur-sm rounded-2xl p-4 border border-gold-500/30 flex items-center justify-between">
                    @auth
                        <div>
                            <div class="text-[11px] text-emerald-300 uppercase font-semibold">Your Cutted Gold</div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-white">{{ number_format($userCutGrams, 3) }} g</div>
                            <div class="text-[10px] text-stone-300">
                                {{ $userCutCount }} {{ Str::plural('cut', $userCutCount) }} • ₹{{ number_format($userCutAmount) }} total
                            </div>
                        </div>
                        <div class="w-11 h-11 rounded-xl bg-emerald-400/20 text-emerald-300 flex items-center justify-center text-lg flex-shrink-0">
                            <i class="fa-solid fa-coins"></i>
                        </div>
                    @else
                        <div>
                            <div class="text-[11px] text-emerald-300 uppercase font-semibold">Your Cutted Gold</div>
                            <div class="text-2xl font-extrabold text-white">0.000 g</div>
                            <a href="{{ route('login') }}" class="text-[10px] text-gold-300 hover:underline font-semibold inline-block mt-0.5">
                                Sign in to view your cutted total →
                            </a>
                        </div>
                        <div class="w-11 h-11 rounded-xl bg-emerald-400/20 text-emerald-300 flex items-center justify-center text-lg flex-shrink-0">
                            <i class="fa-solid fa-user-lock"></i>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- 3-Tab Trade Engine Navigation inside Hero Card -->
            <div class="relative z-10 pt-5 mt-6 border-t border-emerald_theme-700/60 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <button type="button" @click="tradeType = 'buy'; inputMode = 'cash'; recalcFromCash()" :class="tradeType === 'buy' ? 'bg-gradient-to-r from-gold-400 to-gold-500 text-[#001f17] shadow-lg font-bold border-gold-300' : 'bg-[#001c15]/80 text-stone-200 hover:bg-[#001c15] border-emerald_theme-700/60'" class="px-5 py-2.5 rounded-xl text-xs border transition flex items-center gap-2">
                        <i class="fa-solid fa-coins" :class="tradeType === 'buy' ? 'text-[#001f17]' : 'text-gold-400'"></i>
                        <span>BUY BULLION (Cash → Gold)</span>
                        <span class="text-[10px] opacity-85 font-bold">₹{{ number_format($cashCutRate24k) }}/g</span>
                    </button>

                    <button type="button" @click="tradeType = 'sell'; inputMode = 'grams'; recalcFromWeight()" :class="tradeType === 'sell' ? 'bg-amber-600 text-white shadow-lg font-bold border-amber-400' : 'bg-[#001c15]/80 text-stone-200 hover:bg-[#001c15] border-emerald_theme-700/60'" class="px-5 py-2.5 rounded-xl text-xs border transition flex items-center gap-2">
                        <i class="fa-solid fa-arrow-right-arrow-left" :class="tradeType === 'sell' ? 'text-white' : 'text-amber-300'"></i>
                        <span>SELL BULLION (Gold → Cash)</span>
                        <span class="text-[10px] opacity-85 font-bold">₹{{ number_format($sellRate24k) }}/g</span>
                    </button>

                    <button type="button" @click="tradeType = 'pnl_sim'" :class="tradeType === 'pnl_sim' ? 'bg-emerald-500 text-[#001f17] shadow-lg font-bold border-emerald-300' : 'bg-[#001c15]/80 text-stone-200 hover:bg-[#001c15] border-emerald_theme-700/60'" class="px-5 py-2.5 rounded-xl text-xs border transition flex items-center gap-2">
                        <i class="fa-solid fa-chart-line" :class="tradeType === 'pnl_sim' ? 'text-[#001f17]' : 'text-emerald-400'"></i>
                        <span>PROFIT & LOSS CALCULATOR</span>
                    </button>
                </div>

                <div class="text-xs text-stone-300 flex items-center gap-2 bg-[#001c15]/70 px-3 py-1.5 rounded-full border border-emerald_theme-700/50">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Live Bullion Spread: <strong class="text-gold-300">₹{{ number_format($cashCutRate24k - $sellRate24k) }}/g</strong></span>
                </div>
            </div>
        </div>

        <!-- Interactive Cash Adding / Selling Section & Booking Form -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-14">

            <!-- Left: Engine & Booking Form (7 Cols - Pearl Cream Card) -->
            <div class="lg:col-span-7 bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 border border-[#E8DFD1] shadow-xl space-y-6 text-xs text-[#00281e]">
                
                <!-- BUYING SECTION HEADER -->
                <div x-show="tradeType === 'buy'" class="border-b border-[#E8DFD1] pb-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-2">
                        <span class="text-[#00563f] font-bold uppercase text-[10px] tracking-wider block">
                            <i class="fa-solid fa-calculator mr-1"></i> Cash Allocation Engine (Buy)
                        </span>
                        <div class="inline-flex rounded-xl bg-[#FAF7F2] p-1 border border-[#D8CEBC]">
                            <button type="button" @click="inputMode = 'cash'; recalcFromCash()" :class="inputMode === 'cash' ? 'bg-[#00563f] text-white shadow font-bold' : 'text-[#2d473e] hover:text-[#00563f]'" class="px-3 py-1 text-xs rounded-lg transition">
                                <i class="fa-solid fa-indian-rupee-sign mr-1"></i> By Cash Amount
                            </button>
                            <button type="button" @click="inputMode = 'grams'; recalcFromWeight()" :class="inputMode === 'grams' ? 'bg-[#00563f] text-white shadow font-bold' : 'text-[#2d473e] hover:text-[#00563f]'" class="px-3 py-1 text-xs rounded-lg transition">
                                <i class="fa-solid fa-scale-balanced mr-1"></i> By Gold Weight
                            </button>
                        </div>
                    </div>
                    <h2 class="font-serif font-bold text-2xl text-[#00281e]">
                        <span x-show="inputMode === 'cash'">Enter Cash to Calculate Allocated 24K Grams</span>
                        <span x-show="inputMode === 'grams'">Enter Gold Weight to Calculate Total Cash</span>
                    </h2>
                    <p class="text-[#556960] text-xs mt-1">Calculated in real-time as per today's Kerala bullion spot rate (<strong>₹{{ number_format($cashCutRate24k) }} / g</strong>).</p>
                </div>

                <!-- SELLING SECTION HEADER -->
                <div x-show="tradeType === 'sell'" class="border-b border-[#E8DFD1] pb-4">
                    <div class="flex items-center justify-between gap-3 mb-2">
                        <span class="text-amber-800 font-bold uppercase text-[10px] tracking-wider block">
                            <i class="fa-solid fa-arrow-trend-up mr-1"></i> Spot Bullion Liquidation (Sell)
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[11px] font-bold">
                            Spot Buyback: ₹{{ number_format($sellRate24k) }}/g
                        </span>
                    </div>
                    <h2 class="font-serif font-bold text-2xl text-[#00281e]">
                        Sell 24K Bullion with Live Profit / Loss Calculation
                    </h2>
                    <p class="text-[#556960] text-xs mt-1">Liquidate your 24K pure bullion for immediate cash or RTGS payout at current spot bhav.</p>
                </div>

                <!-- SIMULATOR SECTION HEADER -->
                <div x-show="tradeType === 'pnl_sim'" class="border-b border-[#E8DFD1] pb-4">
                    <span class="text-emerald-800 font-bold uppercase text-[10px] tracking-wider block mb-1">
                        <i class="fa-solid fa-chart-pie mr-1"></i> Bullion Investment P&L Analyzer
                    </span>
                    <h2 class="font-serif font-bold text-2xl text-[#00281e]">
                        Simulate Your Gold Investment Returns
                    </h2>
                    <p class="text-[#556960] text-xs mt-1">Calculate how much profit you would make at different purchase prices and weights.</p>
                </div>

                <!-- FORM: Supports both Buy and Sell (UPI & Credit Card Make Payment with Verification) -->
                <form action="{{ route('jewellery.cash_cutting.book') }}" method="POST" class="space-y-6" @submit="if (tradeType === 'buy' && paymentMethod === 'upi' && (!upiPaidConfirmed || !/^[A-Za-z0-9]{10,35}$/.test(upiTransactionId.trim()))) { $event.preventDefault(); upiError = 'Please complete the UPI transfer, check the confirmation box, and enter a valid 10–35 character UTR Reference ID.'; } else if (tradeType === 'buy' && paymentMethod === 'credit_card' && (!cardPaidConfirmed || cardHolder.trim().length < 2 || !/^\d{4}$/.test(cardLast4.trim()))) { $event.preventDefault(); upiError = 'Please enter cardholder name, last 4 digits of your credit card, and confirm Make Payment.'; } else if (tradeType === 'sell' && paymentMethod === 'upi' && !/^[a-zA-Z0-9.\-_]{2,}@[a-zA-Z0-9.\-]{2,}$/.test(upiId.trim())) { $event.preventDefault(); upiError = 'Please enter a valid receiving UPI ID (e.g. yourname@okhdfcbank) for payout verification.'; } else if (tradeType === 'sell' && paymentMethod === 'credit_card' && (cardHolder.trim().length < 2 || !/^\d{4}$/.test(cardLast4.trim()))) { $event.preventDefault(); upiError = 'Please enter cardholder name and last 4 digits of your credit card for payout.'; }">
                    @csrf
                    <input type="hidden" name="trade_type" :value="tradeType === 'sell' ? 'sell' : 'buy'">

                    <!-- 1. BUYING: CASH ADDING SECTION -->
                    <div x-show="tradeType === 'buy' && inputMode === 'cash'" class="space-y-4 p-5 rounded-2xl bg-[#FAF7F2] border border-[#E8DFD1]">
                        <div class="flex items-center justify-between">
                            <label class="block font-bold text-[#00281e] text-xs">
                                Enter Cash Amount (₹) <span class="text-[#00563f]">*</span>
                            </label>
                            <span class="text-[11px] text-[#556960]">Rate: ₹{{ number_format($cashCutRate24k) }}/g</span>
                        </div>

                        <div class="relative">
                            <span class="absolute left-4 top-3.5 text-[#00563f] font-serif font-bold text-lg">₹</span>
                            <input type="number" step="1000" min="1000" max="50000000" name="cash_amount" x-model.number="cashAmount" @input="recalcFromCash()" placeholder="e.g. 125000" class="w-full pl-9 pr-24 py-3 rounded-xl border border-[#D8CEBC] bg-white text-[#00281e] focus:ring-2 focus:ring-[#00563f] focus:border-transparent text-base font-bold">
                            <span class="absolute right-4 top-3.5 text-[#556960] font-bold text-xs uppercase">INR (Cash)</span>
                        </div>

                        <!-- Quick Cash Adding Pills -->
                        <div>
                            <div class="text-[11px] font-semibold text-[#556960] mb-2 flex items-center justify-between">
                                <span>Quick Add Cash Amount:</span>
                                <button type="button" @click="cashAmount = 0; recalcFromCash()" class="text-[10px] text-stone-500 hover:text-stone-700 underline">Reset</button>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" @click="addCash(25000)" class="px-3 py-1.5 rounded-xl bg-white hover:bg-[#E8F3EE] text-[#004734] border border-[#D8CEBC] font-semibold text-xs transition">+ ₹25,000</button>
                                <button type="button" @click="addCash(50000)" class="px-3 py-1.5 rounded-xl bg-white hover:bg-[#E8F3EE] text-[#004734] border border-[#D8CEBC] font-semibold text-xs transition">+ ₹50,000</button>
                                <button type="button" @click="addCash(100000)" class="px-3 py-1.5 rounded-xl bg-white hover:bg-[#E8F3EE] text-[#004734] border border-[#D8CEBC] font-semibold text-xs transition">+ ₹1,00,000</button>
                                <button type="button" @click="addCash(125000)" class="px-3 py-1.5 rounded-xl bg-emerald-100 hover:bg-emerald-200 text-emerald-950 border border-emerald-400 font-bold text-xs transition">+ ₹1,25,000 (10g)</button>
                                <button type="button" @click="addCash(625000)" class="px-3 py-1.5 rounded-xl bg-white hover:bg-[#E8F3EE] text-[#004734] border border-[#D8CEBC] font-semibold text-xs transition">+ ₹6,25,000 (50g)</button>
                                <button type="button" @click="addCash(1250000)" class="px-3 py-1.5 rounded-xl bg-white hover:bg-[#E8F3EE] text-[#004734] border border-[#D8CEBC] font-semibold text-xs transition">+ ₹12,50,000 (100g)</button>
                            </div>
                        </div>

                        <!-- Live Result Banner for Cash Adding -->
                        <div class="p-4 rounded-xl bg-[#E8F3EE] border border-emerald-300 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] uppercase font-bold text-[#00563f] tracking-wider block">Allocated 24K Gold Weight</span>
                                <span class="text-[11px] text-[#556960]">As per day market rate</span>
                            </div>
                            <div class="text-right">
                                <div class="font-serif font-black text-2xl text-[#00563f]" x-text="formatGrams(weight) + ' Grams'"></div>
                                <div class="text-[11px] font-bold text-emerald-800" x-text="'~' + (weight / 8).toFixed(2) + ' Kerala Pavan (8g)'"></div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. BUYING: WEIGHT INPUT SECTION -->
                    <div x-show="tradeType === 'buy' && inputMode === 'grams'" class="space-y-4 p-5 rounded-2xl bg-[#FAF7F2] border border-[#E8DFD1]">
                        <div class="flex items-center justify-between">
                            <label class="block font-bold text-[#00281e] text-xs">
                                Enter 24K Gold Weight (in Grams) <span class="text-[#00563f]">*</span>
                            </label>
                            <span class="text-[11px] text-[#556960]">Rate: ₹{{ number_format($cashCutRate24k) }}/g</span>
                        </div>

                        <div class="relative">
                            <input type="number" step="0.001" min="0.1" max="50000" name="gold_weight_grams" x-model.number="weight" @input="recalcFromWeight()" placeholder="e.g. 10.0" class="w-full pl-4 pr-24 py-3 rounded-xl border border-[#D8CEBC] bg-white text-[#00281e] focus:ring-2 focus:ring-[#00563f] focus:border-transparent text-base font-bold">
                            <span class="absolute right-4 top-3.5 text-[#556960] font-bold text-xs uppercase">Grams (24K)</span>
                        </div>

                        <!-- Quick Grams Pills -->
                        <div class="flex flex-wrap gap-2">
                            <button type="button" @click="setGrams(8)" class="px-3 py-1.5 rounded-xl bg-white hover:bg-[#E8F3EE] text-[#004734] border border-[#D8CEBC] font-semibold text-xs transition">8g (1 Pavan)</button>
                            <button type="button" @click="setGrams(10)" class="px-3 py-1.5 rounded-xl bg-white hover:bg-[#E8F3EE] text-[#004734] border border-[#D8CEBC] font-semibold text-xs transition">10g Coin</button>
                            <button type="button" @click="setGrams(50)" class="px-3 py-1.5 rounded-xl bg-white hover:bg-[#E8F3EE] text-[#004734] border border-[#D8CEBC] font-semibold text-xs transition">50g Bar</button>
                            <button type="button" @click="setGrams(100)" class="px-3 py-1.5 rounded-xl bg-white hover:bg-[#E8F3EE] text-[#004734] border border-[#D8CEBC] font-semibold text-xs transition">100g Bar</button>
                            <button type="button" @click="setGrams(1000)" class="px-3 py-1.5 rounded-xl bg-white hover:bg-[#E8F3EE] text-[#004734] border border-[#D8CEBC] font-semibold text-xs transition">1000g (1 Kg)</button>
                        </div>

                        <!-- Live Result Banner for Weight -->
                        <div class="p-4 rounded-xl bg-[#E8F3EE] border border-emerald-300 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] uppercase font-bold text-[#00563f] tracking-wider block">Total Cash Payable</span>
                                <span class="text-[11px] text-[#556960]">At spot market rate</span>
                            </div>
                            <div class="text-right">
                                <div class="font-serif font-black text-2xl text-[#00563f]" x-text="'₹' + formatMoney(cashAmount)"></div>
                                <div class="text-[11px] font-bold text-emerald-800" x-text="formatGrams(weight) + 'g allocated'"></div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. SELLING SECTION (Gold to Cash with Profit/Loss Calculation) -->
                    <div x-show="tradeType === 'sell'" class="space-y-4 p-5 rounded-2xl bg-amber-50/40 border border-amber-200">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-bold text-[#00281e] text-xs mb-1">
                                    Gold Weight to Sell (Grams 24K) *
                                </label>
                                <input type="number" step="0.001" min="0.1" max="50000" name="gold_weight_grams" x-model.number="weight" @input="recalcFromWeight()" placeholder="e.g. 50" class="w-full px-3.5 py-2.5 rounded-xl border border-amber-300 bg-white font-bold text-stone-900 text-sm">
                            </div>

                            <div>
                                <label class="block font-bold text-[#00281e] text-xs mb-1">
                                    Original Purchase Price /g (₹)
                                </label>
                                <input type="number" step="10" min="100" name="cost_price_per_gram" x-model.number="costPricePerGram" placeholder="e.g. 11800" class="w-full px-3.5 py-2.5 rounded-xl border border-amber-300 bg-white font-bold text-stone-900 text-sm">
                                <span class="text-[10px] text-stone-500">Your bought rate (for P&L)</span>
                            </div>
                        </div>

                        <!-- Real-time Profit / Loss Card -->
                        <div class="p-4 rounded-xl border transition" :class="isProfit ? 'bg-emerald-50 border-emerald-300' : 'bg-rose-50 border-rose-300'">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[11px] font-bold uppercase tracking-wider" :class="isProfit ? 'text-emerald-900' : 'text-rose-900'">
                                    <i class="fa-solid" :class="isProfit ? 'fa-arrow-trend-up text-emerald-600' : 'fa-arrow-trend-down text-rose-600'"></i>
                                    Calculated Profit / Loss
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold" :class="isProfit ? 'bg-emerald-200 text-emerald-900' : 'bg-rose-200 text-rose-900'" x-text="(isProfit ? '+' : '') + sellProfitLossPercent + '% Return'"></span>
                            </div>

                            <div class="grid grid-cols-3 gap-2 pt-2 border-t border-black/10 text-xs">
                                <div>
                                    <span class="text-[10px] text-stone-500 block">Total Cost:</span>
                                    <span class="font-bold text-stone-800" x-text="'₹' + formatMoney(sellTotalCost)"></span>
                                </div>
                                <div>
                                    <span class="text-[10px] text-stone-500 block">Total Payout:</span>
                                    <span class="font-bold text-[#00563f]" x-text="'₹' + formatMoney(sellTotalPayout)"></span>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] block" :class="isProfit ? 'text-emerald-700' : 'text-rose-700'">Net Gain / Loss:</span>
                                    <span class="font-bold text-sm" :class="isProfit ? 'text-emerald-800' : 'text-rose-800'" x-text="(isProfit ? '+₹' : '-₹') + formatMoney(Math.abs(sellProfitLossAmount))"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. P&L SIMULATOR TAB CONTENT -->
                    <div x-show="tradeType === 'pnl_sim'" class="space-y-4 p-5 rounded-2xl bg-[#FAF7F2] border border-[#E8DFD1]">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Simulated 24K Gold Quantity (g)</label>
                                <input type="number" step="1" min="1" x-model.number="weight" @input="recalcFromWeight()" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white font-bold text-stone-900">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Simulated Buy Price (₹/g)</label>
                                <input type="number" step="100" min="1000" x-model.number="costPricePerGram" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white font-bold text-stone-900">
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-xs space-y-2">
                            <div class="flex justify-between">
                                <span class="text-stone-600">If you bought at:</span>
                                <strong class="text-stone-900" x-text="'₹' + formatMoney(costPricePerGram) + ' / g'"></strong>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-stone-600">And sell at today's rate:</span>
                                <strong class="text-[#00563f]">₹{{ number_format($sellRate24k) }} / g</strong>
                            </div>
                            <div class="pt-2 border-t border-emerald-200 flex justify-between items-center">
                                <span class="font-bold text-emerald-950">Net Simulated Profit / Loss:</span>
                                <span class="font-bold text-base" :class="isProfit ? 'text-emerald-800' : 'text-rose-800'" x-text="(isProfit ? '+₹' : '-₹') + formatMoney(Math.abs(sellProfitLossAmount)) + ' (' + (isProfit ? '+' : '') + sellProfitLossPercent + '%)'"></span>
                            </div>
                        </div>

                        <div class="text-center pt-2">
                            <button type="button" @click="tradeType = 'buy'; inputMode = 'grams'" class="px-4 py-2 bg-[#00563f] text-white rounded-xl font-bold text-xs">
                                Proceed to Buy at ₹{{ number_format($cashCutRate24k) }}/g &rarr;
                            </button>
                        </div>
                    </div>

                    <!-- Hidden fields to ensure both values are submitted -->
                    <input type="hidden" name="cash_amount" :value="cashAmount" x-show="inputMode === 'grams' || tradeType === 'sell'">
                    <input type="hidden" name="gold_weight_grams" :value="weight" x-show="inputMode === 'cash' && tradeType === 'buy'">

                    <!-- 5. CUSTOMER KYC & AUTH DETAILS (NO ASKING EVERY TIME FOR AUTH USERS!) -->
                    <div x-show="tradeType !== 'pnl_sim'" class="space-y-4 pt-2">
                        @auth
                            <!-- Sleek 1-Click Authenticated Customer Profile -->
                            <div class="p-4 rounded-2xl bg-emerald_theme-50/90 border border-emerald_theme-300 shadow-sm">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-2xl bg-[#00563f] text-white flex items-center justify-center font-bold text-sm shadow">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-xs text-[#00281e]">Trading as: {{ auth()->user()->name }}</span>
                                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-200/80 text-emerald-900 uppercase tracking-wider">
                                                    <i class="fa-solid fa-circle-check text-emerald-700 mr-0.5"></i> Authenticated
                                                </span>
                                            </div>
                                            <div class="text-[11px] text-stone-600 mt-0.5 flex flex-wrap gap-3">
                                                <span><i class="fa-solid fa-phone text-stone-400 mr-1"></i>{{ auth()->user()->phone ?? 'On file' }}</span>
                                                <span><i class="fa-solid fa-id-card text-stone-400 mr-1"></i>PAN: <strong class="font-mono text-[#00281e]">{{ $savedPan ?? 'On file' }}</strong></span>
                                            </div>
                                        </div>
                                    </div>

                                    <span class="hidden sm:inline-flex items-center gap-1 text-[11px] font-bold text-emerald-800 bg-white/80 px-2.5 py-1 rounded-xl border border-emerald-300">
                                        <i class="fa-solid fa-bolt text-gold-500"></i> 1-Click Fast Execution
                                    </span>
                                </div>

                                <p class="text-[10px] text-stone-500 mt-2 pt-2 border-t border-emerald_theme-200/60">
                                    ✓ Customer identity and KYC are auto-linked from your authenticated account. No repetitive form filling required.
                                </p>

                                <!-- Hidden Inputs for 1-click execution -->
                                <input type="hidden" name="customer_name" value="{{ auth()->user()->name }}">
                                <input type="hidden" name="customer_mobile" value="{{ auth()->user()->phone ?? '9876543210' }}">
                                <input type="hidden" name="customer_pan" value="{{ $savedPan ?? 'ABCDE1234F' }}">
                            </div>

                            <!-- Optional Preferences (Delivery & Payment Settlement) -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1">
                                        Settlement Mode <span class="text-[#00563f]">*</span>
                                    </label>
                                    <select name="payment_method" x-model="paymentMethod" @change="resetUpiState()" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs font-semibold focus:bg-white focus:ring-1 focus:ring-[#00563f]">
                                        <option value="upi">UPI Payment (Make Payment &amp; Verify)</option>
                                        <option value="credit_card">Credit Card (Make Payment)</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1">
                                        Custody / Delivery <span class="text-[#00563f]">*</span>
                                    </label>
                                    <select name="delivery_preference" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs font-semibold focus:bg-white focus:ring-1 focus:ring-[#00563f]">
                                        <option value="store_pickup">Immediate Store Counter Pickup</option>
                                        <option value="insured_vault">RC Safe Deposit Vault Custody</option>
                                        <option value="delivery">Insured Armored Doorstep Delivery</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Collapsible Optional Details (Address / Notes) -->
                            <div x-data="{ openDetails: false }" class="pt-1">
                                <button type="button" @click="openDetails = !openDetails" class="text-[11px] text-[#00563f] font-semibold hover:underline inline-flex items-center gap-1">
                                    <i class="fa-solid fa-sliders"></i>
                                    <span x-text="openDetails ? 'Hide additional delivery notes' : '+ Edit delivery address or special instructions'"></span>
                                </button>

                                <div x-show="openDetails" class="mt-3 space-y-3 pt-3 border-t border-[#E8DFD1]">
                                    <div>
                                        <label class="block font-semibold text-[#2d473e] mb-1">Delivery Address</label>
                                        <textarea name="address" rows="2" placeholder="Full address with city & pincode" class="w-full px-3.5 py-2 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs focus:bg-white">{{ $savedAddress }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-[#2d473e] mb-1">Special Notes / Bar Serial Preference</label>
                                        <input type="text" name="notes" placeholder="e.g. Prefer 10x 10g coins instead of 100g bar" class="w-full px-3.5 py-2 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs focus:bg-white">
                                    </div>
                                </div>
                            </div>

                        @else
                            <!-- Unauthenticated Guest Input Fields -->
                            <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-xs flex items-center justify-between">
                                <div class="text-amber-900">
                                    <strong>Already registered?</strong> Log in to cut spot bullion with 1 click without re-entering details.
                                </div>
                                <a href="{{ route('login') }}" class="px-3 py-1 bg-[#00563f] text-white font-bold rounded-lg text-[11px]">
                                    Log In
                                </a>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1">Full Name <span class="text-[#00563f]">*</span></label>
                                    <input type="text" name="customer_name" required value="{{ old('customer_name') }}" placeholder="As per PAN card" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs focus:bg-white">
                                </div>
                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1">Mobile Phone <span class="text-[#00563f]">*</span></label>
                                    <input type="tel" name="customer_mobile" required value="{{ old('customer_mobile') }}" placeholder="10-digit mobile" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs focus:bg-white">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1">Customer PAN Card <span class="text-[#00563f]">*</span></label>
                                    <input type="text" name="customer_pan" required value="{{ old('customer_pan') }}" placeholder="ABCDE1234F" maxlength="10" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs font-mono uppercase focus:bg-white">
                                    <span class="text-[10px] text-[#556960] mt-0.5 block">Mandatory for bullion spot trade in India</span>
                                </div>
                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1">Delivery Preference <span class="text-[#00563f]">*</span></label>
                                    <select name="delivery_preference" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs focus:bg-white">
                                        <option value="store_pickup">Immediate Store Counter Pickup</option>
                                        <option value="insured_vault">RC Safe Deposit Vault Custody</option>
                                        <option value="delivery">Insured Armored Doorstep Delivery</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1">Settlement Method <span class="text-[#00563f]">*</span></label>
                                    <select name="payment_method" x-model="paymentMethod" @change="resetUpiState()" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs font-semibold focus:bg-white focus:ring-1 focus:ring-[#00563f]">
                                        <option value="upi">UPI Payment (Make Payment &amp; Verify)</option>
                                        <option value="credit_card">Credit Card (Make Payment)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1">Token Advance (₹)</label>
                                    <input type="number" step="100" min="0" name="advance_paid" placeholder="Optional token" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs focus:bg-white">
                                </div>
                            </div>
                        @endauth

                        <!-- SELL MODE: RECEIVING UPI ID OR CREDIT CARD FOR PAYOUT -->
                        <div x-show="tradeType === 'sell' && paymentMethod === 'upi'" x-cloak x-transition class="p-5 rounded-2xl bg-gradient-to-br from-[#F4FAF7] to-[#FAF7F2] border-2 border-[#00563f]/40 space-y-3 shadow-sm">
                            <div class="flex items-center gap-2 pb-2 border-b border-[#00563f]/15">
                                <span class="w-8 h-8 rounded-xl bg-[#00563f] text-white flex items-center justify-center text-sm shadow-sm">
                                    <i class="fa-solid fa-wallet"></i>
                                </span>
                                <div>
                                    <h4 class="font-bold text-xs text-[#00281e]">Receiving UPI ID for Digital Gold Payout</h4>
                                    <p class="text-[11px] text-[#4a5f54]">Enter your active UPI ID. Admin will verify your gold balance and transfer the payout via UPI.</p>
                                </div>
                            </div>
                            <div>
                                <label class="block font-bold text-[#00281e] mb-1 text-xs">Your Receiving UPI ID <span class="text-rose-500">*</span></label>
                                <input type="text" name="upi_id" x-model="upiId" :disabled="tradeType !== 'sell' || paymentMethod !== 'upi'" :required="tradeType === 'sell' && paymentMethod === 'upi'" placeholder="e.g. yourname@okhdfcbank" class="w-full px-3.5 py-2.5 rounded-xl border border-[#00563f]/40 bg-white text-[#00281e] text-xs font-mono focus:ring-2 focus:ring-[#00563f]">
                            </div>
                        </div>

                        <!-- MAKE PAYMENT VIA CREDIT CARD PANEL (BUY & SELL) -->
                        <div x-show="paymentMethod === 'credit_card'" x-cloak x-transition class="p-5 rounded-2xl bg-gradient-to-br from-[#F4FAF7] to-[#FAF7F2] border-2 border-[#00563f]/40 space-y-4 shadow-sm">
                            <div class="flex items-center justify-between pb-3 border-b border-[#00563f]/15">
                                <div class="flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-xl bg-[#00563f] text-gold-300 flex items-center justify-center text-sm shadow-sm">
                                        <i class="fa-regular fa-credit-card"></i>
                                    </span>
                                    <div>
                                        <h4 class="font-bold text-xs text-[#00281e]" x-text="tradeType === 'sell' ? 'Credit Card Payout Details' : 'Make Payment via Credit Card'"></h4>
                                        <p class="text-[11px] text-[#4a5f54]" x-text="tradeType === 'sell' ? 'Enter cardholder & last 4 digits for payout verification.' : 'Enter your credit card reference details to make payment and lock your spot rate.'"></p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-[#00563f] text-[10px] font-bold">Make Payment</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1">Cardholder Name <span class="text-rose-500">*</span></label>
                                    <input type="text" name="card_holder" x-model="cardHolder" :disabled="paymentMethod !== 'credit_card'" :required="paymentMethod === 'credit_card'" placeholder="Name on card" class="w-full px-3 py-2.5 rounded-xl border border-[#D8CEBC] bg-white text-[#00281e] text-xs focus:ring-1 focus:ring-[#00563f]">
                                </div>
                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1">Card Last 4 Digits <span class="text-rose-500">*</span></label>
                                    <input type="text" name="card_last4" x-model="cardLast4" :disabled="paymentMethod !== 'credit_card'" :required="paymentMethod === 'credit_card'" maxlength="4" pattern="\d{4}" placeholder="1234" class="w-full px-3 py-2.5 rounded-xl border border-[#D8CEBC] bg-white text-[#00281e] text-xs font-mono focus:ring-1 focus:ring-[#00563f]">
                                </div>
                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1">Card Auth / Ref ID <span class="text-stone-400 font-normal">(Optional)</span></label>
                                    <input type="text" name="card_reference" x-model="cardReference" :disabled="paymentMethod !== 'credit_card'" placeholder="e.g. AUTH98765" class="w-full px-3 py-2.5 rounded-xl border border-[#D8CEBC] bg-white text-[#00281e] text-xs font-mono uppercase focus:ring-1 focus:ring-[#00563f]">
                                </div>
                            </div>

                            <div x-show="tradeType === 'buy'" class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                <button type="button"
                                        @click="openGateway('credit_card')"
                                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#00563f] to-[#004734] hover:from-[#004734] hover:to-[#00291e] text-gold-300 font-bold text-xs shadow inline-flex items-center gap-2 transition">
                                    <i class="fa-solid fa-credit-card"></i>
                                    <span>Pay Now ₹<span x-text="formatMoney(cashAmount)"></span></span>
                                </button>
                                <span x-show="cardPaidConfirmed" x-cloak class="text-[11px] font-bold text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full border border-emerald-300">
                                    <i class="fa-solid fa-circle-check mr-1"></i> Card Payment Authorized (Ref: <span x-text="cardReference"></span>)
                                </span>
                            </div>

                            <label x-show="tradeType === 'buy'" class="flex items-start gap-2.5 p-3 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-900 cursor-pointer">
                                <input type="checkbox" x-model="cardPaidConfirmed" class="mt-0.5 rounded accent-[#00563f]">
                                <span>
                                    I confirm I am making a Credit Card payment of <strong>₹<span x-text="formatMoney(cashAmount)"></span></strong>. My bullion order will be confirmed after Admin verifies the settlement.
                                </span>
                            </label>
                        </div>

                        <!-- REAL UPI PAYMENT & RECEIVING BANK ACCOUNT PANEL -->
                        <div x-show="tradeType === 'buy' && paymentMethod === 'upi'" x-cloak x-transition class="p-5 rounded-2xl bg-gradient-to-br from-[#F4FAF7] to-[#FAF7F2] border-2 border-[#00563f]/40 space-y-4 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#00563f]/15">
                                <div class="flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-xl bg-[#00563f] text-white flex items-center justify-center text-sm shadow-sm">
                                        <i class="fa-solid fa-building-columns"></i>
                                    </span>
                                    <div>
                                        <h4 class="font-bold text-xs text-[#00281e]">UPI / Bank Transfer Details</h4>
                                        <p class="text-[11px] text-[#4a5f54]">Transfer the exact amount or pay via details shared by Admin, then enter your 12-digit UTR for manual verification</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold border border-amber-300">
                                    <i class="fa-solid fa-shield-halved mr-1"></i> Admin Manual Verification
                                </span>
                            </div>

                            <!-- Cash Receiving Bank Account Details -->
                            <div class="bg-white p-4 rounded-2xl border border-[#E8DFD1] space-y-2 text-xs">
                                    <div class="flex items-center justify-between border-b border-stone-100 pb-1.5">
                                        <span class="text-stone-500">Payable Amount:</span>
                                        <span class="font-extrabold text-[#00563f] text-base" x-text="'₹' + formatMoney(cashAmount)"></span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-stone-500">UPI ID:</span>
                                        <strong class="font-mono text-[#00281e]">{{ $bankSettings['upi_id'] }}</strong>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-stone-500">Account Holder:</span>
                                        <strong class="text-[#00281e]">{{ $bankSettings['account_holder'] }}</strong>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-stone-500">Bank Name:</span>
                                        <strong class="text-[#00281e]">{{ $bankSettings['bank_name'] }}</strong>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-stone-500">Account Number:</span>
                                        <strong class="font-mono text-[#00281e]">{{ $bankSettings['account_number'] }}</strong>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-stone-500">IFSC Code:</span>
                                        <strong class="font-mono text-[#00281e]">{{ $bankSettings['ifsc_code'] }}</strong>
                                    </div>
                                    <div class="pt-2 border-t border-stone-100 flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-[11px] text-stone-500">Scan QR or pay via UPI app in the payment gateway:</span>
                                        <button type="button"
                                           @click="openGateway('upi')"
                                           class="px-4 py-2 rounded-xl bg-gradient-to-r from-[#00563f] to-[#004734] hover:from-[#004734] hover:to-[#00291e] text-gold-300 font-bold text-xs shadow inline-flex items-center gap-1.5 transition">
                                            <i class="fa-solid fa-bolt"></i>
                                            <span>Pay Now ₹<span x-text="formatMoney(cashAmount)"></span></span>
                                        </button>
                                    </div>
                            </div>

                            <!-- Real UTR / Transaction Reference Input -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1">Your UPI ID (VPA) <span class="text-stone-400 font-normal">(Optional)</span></label>
                                    <input type="text" name="upi_id" x-model="upiId" :disabled="tradeType !== 'buy'" placeholder="e.g. yourname@okicici" class="w-full px-3 py-2.5 rounded-xl border border-[#D8CEBC] bg-white text-[#00281e] text-xs font-mono focus:ring-1 focus:ring-[#00563f]">
                                </div>
                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1">12-Digit UPI UTR / Transaction Ref ID <span class="text-rose-600">*</span></label>
                                    <input type="text" name="upi_transaction_id" x-model="upiTransactionId" :required="tradeType === 'buy' && paymentMethod === 'upi'" placeholder="e.g. 432198765432" class="w-full px-3 py-2.5 rounded-xl border border-[#D8CEBC] bg-white text-[#00281e] text-xs font-mono uppercase focus:ring-1 focus:ring-[#00563f]">
                                    <span class="text-[10px] text-[#556960] mt-0.5 block">Copy the 12-digit UTR / Ref No. from your UPI payment receipt</span>
                                </div>
                            </div>

                            <label class="flex items-start gap-2.5 p-3 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-900 cursor-pointer">
                                <input type="checkbox" x-model="upiPaidConfirmed" class="mt-0.5 rounded accent-[#00563f]">
                                <span>
                                    I confirm I have actually transferred <strong>₹<span x-text="formatMoney(cashAmount)"></span></strong> to <strong>{{ $bankSettings['upi_id'] }}</strong>. My purchase will only be confirmed after admin verifies the payment in the bank account.
                                </span>
                            </label>

                            <!-- Error Message -->
                            <div x-show="upiError" class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span x-text="upiError"></span>
                            </div>
                            @error('upi_transaction_id')
                                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <!-- Terms agreement -->
                        <div class="p-3.5 rounded-2xl bg-[#F5EFEB] border border-[#E8DFD1] flex items-start gap-3">
                            <input type="checkbox" id="terms" required class="mt-0.5 rounded accent-[#00563f]">
                            <label for="terms" class="text-[11px] text-[#4a5f54] leading-relaxed cursor-pointer">
                                I confirm 24K spot bullion booking locked against live Kerala market bhav. All settlements are guaranteed under BIS assay guidelines.
                            </label>
                        </div>
                    </div>

                    <button x-show="tradeType !== 'pnl_sim'" type="submit"
                            :disabled="(tradeType === 'buy' && paymentMethod === 'upi' && (!upiPaidConfirmed || upiTransactionId.trim().length < 10)) || (tradeType === 'buy' && paymentMethod === 'credit_card' && (!cardPaidConfirmed || cardHolder.trim().length < 2 || !/^\d{4}$/.test(cardLast4.trim())))"
                            :class="((tradeType === 'buy' && paymentMethod === 'upi' && (!upiPaidConfirmed || upiTransactionId.trim().length < 10)) || (tradeType === 'buy' && paymentMethod === 'credit_card' && (!cardPaidConfirmed || cardHolder.trim().length < 2 || !/^\d{4}$/.test(cardLast4.trim())))) ? 'opacity-60 cursor-not-allowed from-stone-500 to-stone-600' : 'from-[#00563f] to-[#004734] hover:from-[#004734] hover:to-[#003326]'"
                            class="w-full py-4 px-6 rounded-2xl bg-gradient-to-r text-white font-bold text-sm shadow-xl transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-lock text-gold-400"></i>
                        <span x-text="tradeType === 'sell' ? 'Request Verified Payout' : (paymentMethod === 'credit_card' ? 'Pay Now via Credit Card & Verify' : 'Pay Now via UPI & Submit UTR')"></span>
                    </button>
                </form>
            </div>

            <!-- Right: Real-time Live Price Summary Card (5 Cols - Pearl Cream Card) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 border border-gold-500/40 shadow-xl sticky top-6 text-[#00281e]">
                    <div class="flex items-center justify-between pb-4 border-b border-[#E8DFD1]">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#00563f]">
                            <span x-text="tradeType === 'sell' ? 'Bullion Liquidation Receipt' : 'Live Allocation Receipt'"></span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald_theme-800 text-[11px] font-bold border border-emerald-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span> Market Active
                        </span>
                    </div>

                    <div class="space-y-4 py-4 text-xs">
                        <div class="flex justify-between items-center text-[#556960]">
                            <span x-text="tradeType === 'sell' ? 'Total Payout Cash:' : 'Total Cash Amount:'"></span>
                            <span class="font-bold text-[#00281e] text-sm" x-text="'₹' + formatMoney(tradeType === 'sell' ? sellTotalPayout : cashAmount)"></span>
                        </div>

                        <div class="flex justify-between items-center text-[#556960]">
                            <span>Locked Spot Bhav:</span>
                            <span class="font-bold text-[#00563f]" x-text="'₹' + formatMoney(tradeType === 'sell' ? sellRate : cashCutRate) + ' / g'"></span>
                        </div>

                        <div class="flex justify-between items-center text-[#556960]">
                            <span>Purity Standard:</span>
                            <span class="font-semibold text-[#00281e]">24K (999.0 Fine Bullion)</span>
                        </div>

                        <div class="flex justify-between items-center text-[#00563f] font-bold bg-[#E8F3EE] p-3.5 rounded-xl border border-emerald-200">
                            <span class="flex items-center gap-1.5">
                                <i class="fa-solid fa-coins text-gold-600"></i>
                                <span x-text="tradeType === 'sell' ? 'Pure Gold Sold:' : 'Pure Gold You Get:'"></span>
                            </span>
                            <span class="text-base" x-text="formatGrams(weight) + ' Grams'"></span>
                        </div>

                        <div class="flex justify-between items-center text-[#556960]">
                            <span>Equivalent in Kerala Pavan:</span>
                            <span class="font-bold text-[#00281e]" x-text="(weight / 8).toFixed(2) + ' Pavan (8g)'"></span>
                        </div>

                        <!-- If Selling: Show P&L in the receipt -->
                        <div x-show="tradeType === 'sell'" class="p-3 rounded-xl border" :class="isProfit ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-rose-50 border-rose-300 text-rose-900'">
                            <div class="flex justify-between font-bold">
                                <span>Realized P&L:</span>
                                <span x-text="(isProfit ? '+₹' : '-₹') + formatMoney(Math.abs(sellProfitLossAmount)) + ' (' + (isProfit ? '+' : '') + sellProfitLossPercent + '%)'"></span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center text-[#556960]">
                            <span>Making Charges:</span>
                            <span class="font-bold text-emerald-700">₹0 (Zero / Nil)</span>
                        </div>

                        <div class="pt-4 border-t-2 border-[#E8DFD1] flex justify-between items-baseline">
                            <div>
                                <span class="font-serif font-bold text-base text-[#00281e] block" x-text="tradeType === 'sell' ? 'Net Cash Payout' : 'Net Settlement Amount'"></span>
                                <span class="text-[10px] text-[#556960]">Guaranteed against market fluctuations</span>
                            </div>
                            <div class="text-right">
                                <div class="font-serif font-extrabold text-2xl text-[#00563f]" x-text="'₹' + formatMoney(tradeType === 'sell' ? sellTotalPayout : cashAmount)"></div>
                                <div class="text-[11px] text-emerald-700 font-bold" x-text="formatGrams(weight) + 'g 24K pure gold'"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Certified Bullion Assurances -->
                    <div class="mt-6 pt-5 border-t border-[#E8DFD1] space-y-2.5 text-[11px] text-[#556960]">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-[#00563f]"></i>
                            <span>BIS Hallmarked & 999 Fine Gold Certified Assay</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-[#00563f]"></i>
                            <span>Tamper-evident security packaging with serial number</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-[#00563f]"></i>
                            <span>100% buyback guarantee at prevailing cash bhav</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- =============================================================== -->
        <!-- DEDICATED AUTH CUSTOMER HISTORY & LIVE P&L PORTFOLIO CARD      -->
        <!-- "in this card only show the auth customer history"              -->
        <!-- =============================================================== -->
        <div class="mb-16 bg-[#FFFDF9] rounded-3xl border border-[#E8DFD1] shadow-xl overflow-hidden">
            <div class="p-6 sm:p-8 bg-gradient-to-r from-[#003829] via-[#004734] to-[#00241b] text-white flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5 mb-1.5">
                        <span class="px-2.5 py-0.5 rounded-full bg-white/20 text-gold-300 text-[10px] font-bold uppercase tracking-wider">
                            Customer Vault & Ledger
                        </span>
                        <span class="text-xs text-emerald-200">
                            <i class="fa-solid fa-lock text-gold-400 mr-1"></i> Isolated Customer Portfolio
                        </span>
                    </div>
                    <h2 class="font-serif font-bold text-2xl text-white">My 24K Bullion Trade History & P&L Statement</h2>
                    <p class="text-xs text-stone-300 mt-1">Real-time valuation of your allocated 24K bullion bars and coins calculated against today's live rate (₹{{ number_format($cashCutRate24k) }}/g).</p>
                </div>

                @auth
                    @php
                        $totalGoldBought = $myBookings->where('trade_type', '!=', 'sell')->sum('gold_weight_grams');
                        $totalGoldSold = $myBookings->where('trade_type', 'sell')->sum('gold_weight_grams');
                        $netGoldHoldings = max(0, $totalGoldBought - $totalGoldSold);
                        $currentHoldingsValue = round($netGoldHoldings * $cashCutRate24k, 2);
                        $totalCostBasis = $myBookings->where('trade_type', '!=', 'sell')->sum('net_payable_amount');
                        $totalUnrealizedPnL = round($currentHoldingsValue - $totalCostBasis, 2);
                    @endphp
                    <div class="bg-black/30 backdrop-blur-md rounded-2xl p-4 border border-white/10 text-right min-w-[220px]">
                        <div class="text-[10px] text-stone-300 uppercase">My Active 24K Bullion Holdings</div>
                        <div class="font-serif font-bold text-xl text-gold-300">{{ number_format($netGoldHoldings, 3) }} g</div>
                        <div class="text-xs text-white font-semibold mt-0.5">Valuation: ₹{{ number_format($currentHoldingsValue) }}</div>
                    </div>
                @endauth
            </div>

            @auth
                @if($myBookings->count() > 0)
                    <!-- Summary Metric Bar for Authenticated User -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-[#E8DFD1] bg-[#FAF7F2] border-b border-[#E8DFD1] text-xs">
                        <div class="p-4 sm:p-5">
                            <span class="text-stone-500 block text-[11px]">Total Orders:</span>
                            <span class="font-bold text-base text-[#00281e]">{{ $myBookings->count() }} Trades</span>
                        </div>
                        <div class="p-4 sm:p-5">
                            <span class="text-stone-500 block text-[11px]">Net 24K Gold in Vault:</span>
                            <span class="font-bold text-base text-[#00563f]">{{ number_format($netGoldHoldings, 3) }} g</span>
                        </div>
                        <div class="p-4 sm:p-5">
                            <span class="text-stone-500 block text-[11px]">Today's Valuation:</span>
                            <span class="font-bold text-base text-gold-700">₹{{ number_format($currentHoldingsValue) }}</span>
                        </div>
                        <div class="p-4 sm:p-5">
                            <span class="text-stone-500 block text-[11px]">Live Portfolio Return:</span>
                            <span class="font-bold text-base {{ $totalUnrealizedPnL >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $totalUnrealizedPnL >= 0 ? '+₹' : '-₹' }}{{ number_format(abs($totalUnrealizedPnL)) }}
                            </span>
                        </div>
                    </div>

                    <!-- Bookings Table: Only Authenticated Customer History -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-[#00281e]">
                            <thead class="bg-[#F5EFEB] text-[#004734] uppercase text-[10px] tracking-wider border-b border-[#E8DFD1]">
                                <tr>
                                    <th class="py-3.5 px-4 font-semibold">Order / Slip #</th>
                                    <th class="py-3.5 px-4 font-semibold">Trade Type</th>
                                    <th class="py-3.5 px-4 font-semibold">24K Weight</th>
                                    <th class="py-3.5 px-4 font-semibold">Booked Rate</th>
                                    <th class="py-3.5 px-4 font-semibold">Settlement Amount</th>
                                    <th class="py-3.5 px-4 font-semibold">Current Valuation</th>
                                    <th class="py-3.5 px-4 font-semibold">Profit / Loss</th>
                                    <th class="py-3.5 px-4 font-semibold text-center">Status</th>
                                    <th class="py-3.5 px-4 text-right font-semibold">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E8DFD1]">
                                @foreach($myBookings as $b)
                                    @php
                                        $pnl = $b->calculateCurrentPnL($cashCutRate24k);
                                    @endphp
                                    <tr class="hover:bg-[#FAF7F2] transition">
                                        <td class="py-3.5 px-4 font-mono font-bold text-stone-900">
                                            <a href="{{ route('jewellery.cash_cutting.voucher', $b->booking_number) }}" class="text-[#00563f] hover:underline">
                                                {{ $b->booking_number }}
                                            </a>
                                            <div class="text-[10px] text-stone-400 font-sans font-normal">
                                                {{ $b->created_at->format('d M Y') }}
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            @if($b->isSell())
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-900 border border-amber-300">
                                                    <i class="fa-solid fa-arrow-down mr-1"></i> SELL (Liquidation)
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-900 border border-emerald-300">
                                                    <i class="fa-solid fa-arrow-up mr-1"></i> BUY (Allocation)
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 font-bold text-[#00281e]">
                                            {{ number_format($b->gold_weight_grams, 3) }} g
                                            <div class="text-[10px] text-stone-400 font-normal">~{{ number_format($b->gold_weight_grams / 8, 2) }} Pavan</div>
                                        </td>
                                        <td class="py-3.5 px-4 font-mono">
                                            ₹{{ number_format($b->isSell() ? ($b->payout_rate_24k ?? $b->cash_cut_rate_24k) : $b->cash_cut_rate_24k) }}/g
                                        </td>
                                        <td class="py-3.5 px-4 font-bold text-[#00563f]">
                                            ₹{{ number_format($b->net_payable_amount) }}
                                        </td>
                                        <td class="py-3.5 px-4 font-bold text-stone-800">
                                            ₹{{ number_format($pnl['current_value']) }}
                                            <div class="text-[10px] text-stone-400 font-normal">@ ₹{{ number_format($cashCutRate24k) }}/g</div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="inline-flex items-center gap-1 font-bold {{ $pnl['is_profit'] ? 'text-emerald-700' : 'text-rose-700' }}">
                                                <i class="fa-solid {{ $pnl['is_profit'] ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} text-[11px]"></i>
                                                <span>{{ $pnl['is_profit'] ? '+₹' : '-₹' }}{{ number_format(abs($pnl['pnl_amount'])) }}</span>
                                            </div>
                                            <div class="text-[10px] font-semibold {{ $pnl['is_profit'] ? 'text-emerald-600' : 'text-rose-600' }}">
                                                {{ $pnl['is_profit'] ? '+' : '' }}{{ number_format($pnl['pnl_percent'], 2) }}% ({{ $pnl['type'] }})
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-stone-100 text-stone-700">
                                                {{ $b->booking_status }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-right">
                                            <a href="{{ route('jewellery.cash_cutting.voucher', $b->booking_number) }}" class="px-2.5 py-1 rounded-lg bg-[#E8F3EE] hover:bg-emerald-100 text-[#004734] font-bold text-[11px] inline-flex items-center gap-1 transition">
                                                <i class="fa-solid fa-receipt"></i> Slip
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-10 text-center text-xs text-stone-500 space-y-2">
                        <i class="fa-solid fa-coins text-3xl text-gold-400 block mb-2"></i>
                        <p class="font-bold text-sm text-[#00281e]">No Cash Cutting Bullion Orders Yet</p>
                        <p class="max-w-md mx-auto text-stone-500">Your confirmed 24K pure bullion spot purchases and sales will appear here automatically with real-time valuation and Profit & Loss tracking.</p>
                    </div>
                @endif
            @else
                <div class="p-8 sm:p-10 text-center text-xs text-stone-600 space-y-3">
                    <i class="fa-solid fa-shield-halved text-4xl text-[#00563f] block mb-2"></i>
                    <h3 class="font-serif font-bold text-base text-[#00281e]">Customer Portfolio Protection</h3>
                    <p class="max-w-md mx-auto text-stone-500">
                        Please log in to your account to view your private 24K bullion trading history, vault custody balances, and live Profit / Loss calculations.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('login') }}" class="px-5 py-2.5 bg-[#00563f] hover:bg-[#004734] text-white font-bold rounded-xl text-xs transition inline-flex items-center gap-2 shadow">
                            <i class="fa-solid fa-arrow-right-to-bracket text-gold-400"></i>
                            <span>Log In to View My Bullion History</span>
                        </a>
                    </div>
                </div>
            @endauth
        </div>

    </div>

    <!-- SECURE PAYMENT GATEWAY MODAL (UPI QR & CREDIT CARD) -->
    <div x-show="gatewayOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="gatewayOpen = false">
        <div x-show="gatewayOpen" x-transition.opacity @click="gatewayOpen = false" class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>

        <div x-show="gatewayOpen" x-transition class="relative z-10 max-w-md w-full bg-[#FFFDF9] rounded-3xl shadow-2xl border border-gold-400/40 overflow-hidden text-[#00281e]">
            <!-- Gateway Header -->
            <div class="p-5 bg-gradient-to-r from-[#003628] to-[#00241a] text-white flex items-center justify-between border-b border-gold-400/30">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-gold-500 text-stone-950 flex items-center justify-center font-bold text-sm">
                        <i class="fa-solid fa-shield-halved"></i>
                    </span>
                    <div>
                        <div class="font-serif font-bold text-base text-gold-300">RC Secure Payment Gateway</div>
                        <div class="text-[10px] text-emerald-200/80">24K Bullion Spot Settlement • ₹<span x-text="formatMoney(cashAmount)"></span></div>
                    </div>
                </div>
                <button type="button" @click="gatewayOpen = false" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Gateway Mode Switcher -->
            <div class="px-5 pt-4 flex gap-2 text-xs">
                <button type="button" @click="paymentMethod = 'upi'; gatewayError = ''" :class="paymentMethod === 'upi' ? 'bg-[#00563f] text-white font-bold' : 'bg-[#FAF7F2] text-[#00281e] border border-[#E8DFD1]'" class="flex-1 py-2 rounded-xl transition">
                    <i class="fa-solid fa-qrcode mr-1"></i> UPI / QR
                </button>
                <button type="button" @click="paymentMethod = 'credit_card'; gatewayError = ''" :class="paymentMethod === 'credit_card' ? 'bg-[#00563f] text-white font-bold' : 'bg-[#FAF7F2] text-[#00281e] border border-[#E8DFD1]'" class="flex-1 py-2 rounded-xl transition">
                    <i class="fa-regular fa-credit-card mr-1"></i> Credit Card
                </button>
            </div>

            <!-- Gateway Body -->
            <div class="p-5 space-y-4 text-xs">
                <div x-show="gatewayError" x-cloak class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span x-text="gatewayError"></span>
                </div>

                <!-- UPI GATEWAY TAB -->
                <div x-show="paymentMethod === 'upi'" class="space-y-4">
                    <div class="bg-white rounded-2xl p-4 border border-[#E8DFD1] flex flex-col items-center text-center space-y-2.5">
                        <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=170x170&data=' + encodeURIComponent('upi://pay?pa={{ $bankSettings['upi_id'] }}&pn={{ $bankSettings['account_holder'] }}&am=' + cashAmount + '&cu=INR&tn=RCJ-24K-Bullion')"
                             alt="Scan UPI QR" class="w-40 h-40 rounded-xl border border-stone-200 p-1.5 bg-white">
                        <div class="text-[11px] text-stone-600">
                            Scan with GPay, PhonePe, or Paytm to pay <strong class="text-[#00563f]">₹<span x-text="formatMoney(cashAmount)"></span></strong>
                        </div>
                        <div class="flex items-center gap-2 bg-[#FAF7F2] px-3 py-1.5 rounded-xl border border-[#E8DFD1]">
                            <span class="font-mono font-bold text-[#00281e]">{{ $bankSettings['upi_id'] }}</span>
                            <button type="button" @click="copyStoreUpi()" class="text-[10px] font-bold text-[#00563f] hover:underline">
                                <span x-text="upiCopied ? 'Copied!' : 'Copy'"></span>
                            </button>
                        </div>
                        <a :href="'upi://pay?pa={{ urlencode($bankSettings['upi_id']) }}&pn={{ urlencode($bankSettings['account_holder']) }}&am=' + cashAmount + '&cu=INR&tn=RCJ-24K-Bullion'"
                           class="text-[11px] font-bold text-[#00563f] hover:underline inline-flex items-center gap-1">
                            <i class="fa-solid fa-mobile-screen-button"></i> Open Installed UPI App
                        </a>
                    </div>

                    <div>
                        <label class="block font-bold text-[#00281e] mb-1">Enter 12-Digit UTR / Transaction Ref ID *</label>
                        <input type="text" x-model="upiTransactionId" placeholder="e.g. 432198765432" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white font-mono uppercase text-xs focus:ring-2 focus:ring-[#00563f]">
                    </div>

                    <button type="button" @click="confirmGatewayUpi()" class="w-full py-3 rounded-xl bg-gradient-to-r from-[#00563f] to-[#004734] text-gold-300 font-bold text-xs uppercase tracking-wider shadow-lg">
                        <i class="fa-solid fa-check-double mr-1.5"></i> Confirm UPI Payment
                    </button>
                </div>

                <!-- CREDIT CARD GATEWAY TAB -->
                <div x-show="paymentMethod === 'credit_card'" class="space-y-3.5">
                    <div>
                        <label class="block font-bold text-[#00281e] mb-1">Cardholder Name *</label>
                        <input type="text" x-model="cardHolder" placeholder="Name as on card" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white text-xs focus:ring-2 focus:ring-[#00563f]">
                    </div>
                    <div>
                        <label class="block font-bold text-[#00281e] mb-1">Card Number *</label>
                        <input type="text" x-model="gatewayCardNumber" maxlength="19" placeholder="4242 4242 4242 4242" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white font-mono text-xs focus:ring-2 focus:ring-[#00563f]">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-[#00281e] mb-1">Expiry (MM/YY) *</label>
                            <input type="text" x-model="gatewayCardExpiry" maxlength="5" placeholder="12/28" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white font-mono text-xs focus:ring-2 focus:ring-[#00563f]">
                        </div>
                        <div>
                            <label class="block font-bold text-[#00281e] mb-1">CVV *</label>
                            <input type="password" x-model="gatewayCardCvv" maxlength="4" placeholder="123" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white font-mono text-xs focus:ring-2 focus:ring-[#00563f]">
                        </div>
                    </div>

                    <button type="button" @click="confirmGatewayCard()" class="w-full py-3 rounded-xl bg-gradient-to-r from-[#00563f] to-[#004734] text-gold-300 font-bold text-xs uppercase tracking-wider shadow-lg mt-2">
                        <i class="fa-solid fa-lock mr-1.5"></i> Authorize &amp; Pay ₹<span x-text="formatMoney(cashAmount)"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function cashCuttingApp(cashCutRate, sellRate) {
    return {
        tradeType: 'buy', // 'buy', 'sell', 'pnl_sim'
        inputMode: 'cash', // 'cash' or 'grams'
        cashCutRate: parseFloat(cashCutRate) || 12500,
        sellRate: parseFloat(sellRate) || 12450,
        cashAmount: 125000,
        weight: 10,
        costPricePerGram: 12000,
        paymentMethod: 'upi',
        upiId: '{{ old('upi_id', '') }}',
        upiTransactionId: '{{ old('upi_transaction_id', '') }}',
        upiPaidConfirmed: false,
        cardHolder: '{{ old('card_holder', '') }}',
        cardLast4: '{{ old('card_last4', '') }}',
        cardReference: '{{ old('card_reference', '') }}',
        cardPaidConfirmed: false,
        gatewayOpen: false,
        gatewayError: '',
        gatewayCardNumber: '',
        gatewayCardExpiry: '',
        gatewayCardCvv: '',
        upiCopied: false,
        upiError: '',

        openGateway(mode) {
            this.paymentMethod = mode;
            this.gatewayError = '';
            this.upiError = '';
            this.gatewayOpen = true;
        },

        copyStoreUpi() {
            navigator.clipboard?.writeText('{{ $bankSettings['upi_id'] }}');
            this.upiCopied = true;
            setTimeout(() => { this.upiCopied = false; }, 2000);
        },

        confirmGatewayUpi() {
            const utr = this.upiTransactionId.trim().toUpperCase();
            if (!/^[A-Z0-9]{10,35}$/.test(utr)) {
                this.gatewayError = 'Please enter a valid 10–35 character UPI UTR / Reference ID after paying.';
                return;
            }
            this.upiTransactionId = utr;
            this.upiPaidConfirmed = true;
            this.gatewayError = '';
            this.gatewayOpen = false;
        },

        confirmGatewayCard() {
            const digits = this.gatewayCardNumber.replace(/\D/g, '');
            const holder = this.cardHolder.trim();
            if (holder.length < 2) {
                this.gatewayError = 'Please enter the cardholder name.';
                return;
            }
            if (digits.length < 12 && !/^\d{4}$/.test(this.cardLast4.trim())) {
                this.gatewayError = 'Please enter a valid card number (or last 4 digits).';
                return;
            }
            if (digits.length >= 4) {
                this.cardLast4 = digits.slice(-4);
            }
            if (!/^\d{2}\/\d{2}$/.test(this.gatewayCardExpiry.trim())) {
                this.gatewayError = 'Please enter card expiry in MM/YY format.';
                return;
            }
            if (!/^\d{3,4}$/.test(this.gatewayCardCvv.trim())) {
                this.gatewayError = 'Please enter a valid 3 or 4 digit CVV.';
                return;
            }
            if (!this.cardReference.trim()) {
                this.cardReference = 'CC' + Math.random().toString(36).substring(2, 8).toUpperCase();
            }
            this.cardPaidConfirmed = true;
            this.gatewayError = '';
            this.gatewayOpen = false;
        },

        resetUpiState() {
            this.upiPaidConfirmed = false;
            this.cardPaidConfirmed = false;
            this.upiError = '';
            this.gatewayError = '';
        },

        get sellTotalPayout() {
            const w = parseFloat(this.weight) || 0;
            return Math.round(w * this.sellRate);
        },
        get sellTotalCost() {
            const w = parseFloat(this.weight) || 0;
            const cost = parseFloat(this.costPricePerGram) || this.sellRate;
            return Math.round(w * cost);
        },
        get sellProfitLossAmount() {
            return this.sellTotalPayout - this.sellTotalCost;
        },
        get sellProfitLossPercent() {
            if (this.sellTotalCost <= 0) return 0;
            return ((this.sellProfitLossAmount / this.sellTotalCost) * 100).toFixed(2);
        },
        get isProfit() {
            return this.sellProfitLossAmount >= 0;
        },

        addCash(extra) {
            this.cashAmount = (parseFloat(this.cashAmount) || 0) + extra;
            this.recalcFromCash();
        },

        setGrams(g) {
            this.inputMode = 'grams';
            this.weight = parseFloat(g) || 0;
            this.recalcFromWeight();
        },

        recalcFromCash() {
            const cash = Math.max(0, parseFloat(this.cashAmount) || 0);
            this.weight = (cash / this.cashCutRate).toFixed(3);
        },

        recalcFromWeight() {
            const w = Math.max(0, parseFloat(this.weight) || 0);
            if (this.tradeType === 'buy') {
                this.cashAmount = Math.round(w * this.cashCutRate);
            } else {
                this.cashAmount = Math.round(w * this.sellRate);
            }
        },

        formatMoney(val) {
            return Number(val || 0).toLocaleString('en-IN');
        },

        formatGrams(val) {
            return Number(val || 0).toLocaleString('en-IN', {
                minimumFractionDigits: 3,
                maximumFractionDigits: 3
            });
        }
    };
}
</script>
@endpush
@endsection
