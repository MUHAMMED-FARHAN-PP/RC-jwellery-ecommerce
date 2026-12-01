@extends('layouts.jewellery')

@section('title', 'RC Jewellery - Fine Touch-Based Gold & Diamond Jewellery | Live Daily Rates')

@section('content')
    <!-- 1. HERO SECTION: ROYAL EMERALD ATELIER WITH CHAMPAGNE GOLD & SILK CREAM -->
    <section class="relative bg-gradient-to-br from-[#003a2b] via-[#004734] to-[#001d15] text-white overflow-hidden py-16 sm:py-24 border-b border-gold-500/30">
        <!-- Subtle luxury decorative glow & atelier lattice -->
        <div class="absolute inset-0 atelier-grid opacity-35 pointer-events-none"></div>
        <div class="absolute -top-28 -right-28 w-[28rem] h-[28rem] bg-gold-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-28 -left-28 w-[26rem] h-[26rem] bg-emerald-400/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Hero Left: Text & CTA -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#001a13]/85 backdrop-blur-md border border-gold-400/40 text-gold-300 text-xs font-semibold tracking-wider uppercase shadow-lg">
                        <i class="fa-solid fa-crown text-gold-400"></i>
                        Purity Guaranteed • BIS 916 Hallmarked Fine Jewellery
                    </div>
                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-[#FFFDF9] leading-[1.08]">
                        Timeless Elegance.<br>
                        <span class="gold-text-gradient italic font-semibold">Pure Live Bullion Pricing.</span>
                    </h1>
                    <p class="text-[#FAF7F2]/85 text-sm sm:text-base leading-relaxed max-w-xl mx-auto lg:mx-0 font-light">
                        Explore masterfully crafted gold jewellery with complete price transparency. Our prices are dynamically calculated with today's live bullion market rates and honest category-wise making charges.
                    </p>

                    <!-- Rate Quick Bar with 24K, 22K (Gram & Kerala Pavan), Cash Cutting & Old Gold -->
                    <div class="inline-flex flex-wrap items-center justify-center lg:justify-start gap-3 sm:gap-4 p-4 sm:p-4.5 rounded-2xl bg-[#001811]/85 backdrop-blur-md border border-gold-400/30 text-xs shadow-2xl">
                        <div>
                            <div class="text-[10px] text-stone-300 uppercase tracking-wider">Kerala 22K (1g)</div>
                            <div class="text-gold-300 font-bold text-sm sm:text-base">₹{{ number_format($goldRate22k) }} <span class="text-[10px] font-normal text-stone-300">/g</span></div>
                        </div>
                        <div class="w-px h-8 bg-emerald_theme-700"></div>
                        <div>
                            <div class="text-[10px] text-emerald-300 uppercase tracking-wider font-semibold">22K 1 Pavan (8g)</div>
                            <div class="text-gold-300 font-extrabold text-sm sm:text-base">₹{{ number_format($goldRate22k * 8) }}</div>
                        </div>
                        <div class="w-px h-8 bg-emerald_theme-700"></div>
                        <div>
                            <div class="text-[10px] text-stone-300 uppercase tracking-wider">24K Pure Gold</div>
                            <div class="text-gold-300 font-bold text-sm sm:text-base">₹{{ number_format($goldRate24k) }} <span class="text-[10px] font-normal text-stone-300">/g</span></div>
                        </div>
                        <div class="w-px h-8 bg-emerald_theme-700"></div>
                        <div>
                            <div class="text-[10px] text-emerald-300 uppercase tracking-wider font-semibold">24K Cash Bhav</div>
                            <div class="text-emerald-300 font-bold text-sm sm:text-base">₹{{ number_format($cashCutRate24k) }} <span class="text-[10px] font-normal text-emerald-200">/g</span></div>
                        </div>
                        <div class="w-px h-8 bg-emerald_theme-700"></div>
                        <div>
                            <div class="text-[10px] text-amber-300 uppercase tracking-wider font-semibold">Old Gold Buying</div>
                            <div class="text-amber-300 font-bold text-sm sm:text-base">₹{{ number_format($oldGoldBuyingRate24k) }} <span class="text-[10px] font-normal text-amber-200">/g</span></div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                        <a href="{{ route('jewellery.products.index') }}" class="px-8 py-3.5 bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-stone-950 font-bold rounded-full shadow-lg hover:shadow-gold-500/30 transition-all text-sm tracking-wide uppercase">
                            Explore Jewellery
                        </a>
                        <a href="{{ route('jewellery.calculator') }}" class="px-7 py-3.5 bg-[#FAF7F2] hover:bg-white text-emerald_theme-700 font-bold rounded-full transition-all text-sm flex items-center gap-2 shadow">
                            <i class="fa-solid fa-calculator text-gold-600"></i>
                            Calculate Gold Price
                        </a>
                    </div>
                </div>

                <!-- Hero Right: Old Gold Price Calculator in Pearl Cream Card -->
                <div class="lg:col-span-5">
                    <div class="relative mx-auto max-w-md bg-[#FFFDF9] text-[#00281e] rounded-3xl border border-gold-400/50 shadow-[0_25px_50px_-12px_rgba(0,0,0,0.45)] overflow-hidden">
                        <div class="h-1.5 w-full bg-gradient-to-r from-gold-600 via-gold-300 to-gold-500"></div>
                        <div class="p-6 sm:p-7">
                        <div class="flex items-center justify-between pb-3.5 border-b border-[#E8DFD1]">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald_theme-600 animate-ping"></span>
                                <h3 class="font-serif text-lg font-bold text-emerald_theme-700 flex items-center gap-1.5">
                                    <i class="fa-solid fa-scale-balanced text-gold-600 text-sm"></i>
                                    Old Gold Price Calculator
                                </h3>
                            </div>
                            <span class="text-[11px] text-gold-800 font-semibold bg-gold-50 px-2.5 py-0.5 rounded-full border border-gold-300">
                                24K Buying: ₹{{ number_format($oldGoldBuyingRate24k) }}/g
                            </span>
                        </div>

                        <!-- Mini Old Gold Calculator with Alpine.js -->
                        <div x-data="homeOldGoldCalculator({{ $oldGoldBuyingRate24k }})" class="mt-4 space-y-3.5 text-xs">
                            
                            <!-- 1. Gross Weight of Old Gold -->
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <label class="text-stone-700 font-semibold">Old Gold Gross Weight</label>
                                    <span class="text-emerald_theme-700 font-bold" x-text="grossWeight.toFixed(2) + ' g'"></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <input type="number" step="0.1" min="0.1" max="500" x-model.number="grossWeight" @input="calculate()" class="w-24 bg-[#FAF7F2] text-[#00281e] font-bold px-3 py-2 rounded-xl border border-[#E8DFD1] focus:outline-none focus:border-emerald_theme-600 text-center">
                                    <div class="flex flex-wrap gap-1">
                                        <button type="button" @click="setWeight(4)" :class="grossWeight == 4 ? 'bg-emerald_theme-600 text-white font-bold' : 'bg-[#FAF7F2] text-stone-700 hover:bg-emerald_theme-50'" class="px-2 py-1 rounded-lg text-[11px] border border-[#E8DFD1] transition">4g</button>
                                        <button type="button" @click="setWeight(8)" :class="grossWeight == 8 ? 'bg-emerald_theme-600 text-white font-bold' : 'bg-emerald_theme-50 text-emerald_theme-800 font-semibold'" class="px-2 py-1 rounded-lg text-[11px] border border-emerald_theme-200 transition">8g (1 Pavan)</button>
                                        <button type="button" @click="setWeight(16)" :class="grossWeight == 16 ? 'bg-emerald_theme-600 text-white font-bold' : 'bg-[#FAF7F2] text-stone-700 hover:bg-emerald_theme-50'" class="px-2 py-1 rounded-lg text-[11px] border border-[#E8DFD1] transition">16g</button>
                                        <button type="button" @click="setWeight(24)" :class="grossWeight == 24 ? 'bg-emerald_theme-600 text-white font-bold' : 'bg-[#FAF7F2] text-stone-700 hover:bg-emerald_theme-50'" class="px-2 py-1 rounded-lg text-[11px] border border-[#E8DFD1] transition">24g</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Stone / Wax Deduction -->
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <label class="text-stone-700 font-semibold">Stone / Wax / Lac Deduction</label>
                                    <span class="text-amber-700 font-semibold text-[11px]" x-text="deductionWeight > 0 ? ('- ' + deductionWeight.toFixed(2) + ' g') : '0.00 g (None)'"></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <input type="number" step="0.1" min="0" max="100" x-model.number="deductionWeight" @input="calculate()" placeholder="0.0" class="w-24 bg-[#FAF7F2] text-[#00281e] font-bold px-3 py-1.5 rounded-xl border border-[#E8DFD1] focus:outline-none focus:border-emerald_theme-600 text-center">
                                    <span class="text-[10px] text-stone-500">Weight of stones, lac, wax, or beads</span>
                                </div>
                            </div>

                            <!-- 3. Gold Touch Purity -->
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <label class="text-stone-700 font-semibold">Gold Purity / Touch</label>
                                    <span class="text-emerald_theme-700 font-bold" x-text="'Touch ' + touchPurity + '%'"></span>
                                </div>
                                <div class="grid grid-cols-4 gap-1.5">
                                    <button type="button" @click="setTouch(91.6)" :class="touchPurity == 91.6 ? 'bg-emerald_theme-600 text-white font-bold border-emerald_theme-600 shadow' : 'bg-[#FAF7F2] text-stone-700 hover:bg-[#F5EFEB] border-[#E8DFD1]'" class="py-1.5 px-1 rounded-xl text-center border transition">
                                        <div class="font-bold text-[11px]">Touch 92</div>
                                        <div class="text-[9px] opacity-80">22K 916</div>
                                    </button>
                                    <button type="button" @click="setTouch(85.0)" :class="touchPurity == 85.0 ? 'bg-emerald_theme-600 text-white font-bold border-emerald_theme-600 shadow' : 'bg-[#FAF7F2] text-stone-700 hover:bg-[#F5EFEB] border-[#E8DFD1]'" class="py-1.5 px-1 rounded-xl text-center border transition">
                                        <div class="font-bold text-[11px]">Touch 85</div>
                                        <div class="text-[9px] opacity-80">20K KDM</div>
                                    </button>
                                    <button type="button" @click="setTouch(75.0)" :class="touchPurity == 75.0 ? 'bg-emerald_theme-600 text-white font-bold border-emerald_theme-600 shadow' : 'bg-[#FAF7F2] text-stone-700 hover:bg-[#F5EFEB] border-[#E8DFD1]'" class="py-1.5 px-1 rounded-xl text-center border transition">
                                        <div class="font-bold text-[11px]">Touch 75</div>
                                        <div class="text-[9px] opacity-80">18K Gold</div>
                                    </button>
                                    <button type="button" @click="setTouch(99.5)" :class="touchPurity == 99.5 ? 'bg-emerald_theme-600 text-white font-bold border-emerald_theme-600 shadow' : 'bg-[#FAF7F2] text-stone-700 hover:bg-[#F5EFEB] border-[#E8DFD1]'" class="py-1.5 px-1 rounded-xl text-center border transition">
                                        <div class="font-bold text-[11px]">Touch 99.5</div>
                                        <div class="text-[9px] opacity-80">24K Pure</div>
                                    </button>
                                </div>
                            </div>

                            <!-- 4. Estimated Meltdown Receipt Box -->
                            <div class="bg-[#FAF7F2] p-3.5 rounded-xl border border-[#E8DFD1] space-y-1.5 text-[11px]">
                                <div class="flex justify-between text-stone-600">
                                    <span>Net Melting Weight:</span>
                                    <span class="text-[#003326] font-semibold" x-text="netMeltingWeight.toFixed(2) + ' g'"></span>
                                </div>
                                <div class="flex justify-between text-stone-600">
                                    <span>Fine 24K Equivalent (after 1% melt loss):</span>
                                    <span class="text-[#003326] font-semibold" x-text="fineGoldGrams.toFixed(3) + ' g'"></span>
                                </div>
                                <div class="flex justify-between text-stone-600">
                                    <span>24K Scrap Buying Rate:</span>
                                    <span class="text-[#003326] font-mono font-semibold">₹{{ number_format($oldGoldBuyingRate24k) }}/g</span>
                                </div>
                                <div class="pt-2 border-t border-[#E8DFD1] flex justify-between items-baseline">
                                    <div>
                                        <span class="font-bold text-stone-800 uppercase tracking-wider text-xs block">Exchange Value:</span>
                                        <span class="text-[10px] text-emerald_theme-700 font-medium">100% Full Value on New Jewellery</span>
                                    </div>
                                    <span class="font-serif font-extrabold text-emerald_theme-700 text-lg" x-text="'₹' + formatMoney(exchangeValue)"></span>
                                </div>
                                <div class="pt-1 flex justify-between items-center text-[10px] text-stone-500 border-t border-[#E8DFD1]/60">
                                    <span>Instant Cash / Bank Payout:</span>
                                    <span class="font-semibold text-stone-800" x-text="'₹' + formatMoney(cashPayoutValue)"></span>
                                </div>
                            </div>

                            <!-- Link to full valuation & doorstep service -->
                            <a :href="'{{ route('jewellery.old_gold.index') }}?gross_weight=' + grossWeight + '&deduction_weight=' + deductionWeight + '&touch_purity=' + touchPurity" class="w-full block text-center py-3 bg-gradient-to-r from-[#00563f] to-[#004734] hover:from-[#004734] hover:to-[#003326] text-white font-bold rounded-xl shadow-md transition-all text-xs uppercase tracking-wider">
                                Lock Value &amp; Book Exchange <i class="fa-solid fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 1.5 SPECIAL OFFERINGS: SILK CREAM CANVAS WITH DEEP ROYAL EMERALD CARDS -->
    <section class="py-14 bg-[#F5EFEB] border-b border-[#E8DFD1] text-[#00281e]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-8">
                <span class="text-xs font-bold text-gold-700 tracking-widest uppercase">Special Store Services</span>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-emerald_theme-800 mt-0.5">
                    Savings Schemes, Spot Bullion & Gold Exchange
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- PAUSED: Swarna Nidhi Investment Scheme
                <div class="bg-gradient-to-b from-[#004734] to-[#002f23] rounded-3xl p-6 sm:p-7 border border-emerald_theme-500/50 shadow-xl flex flex-col justify-between group hover:border-gold-400 transition luxury-card text-white">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="w-10 h-10 rounded-2xl bg-gold-400 text-emerald_theme-950 flex items-center justify-center text-lg font-bold shadow">
                                <i class="fa-solid fa-piggy-bank"></i>
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/30 text-emerald-200 border border-emerald-400/30 text-[10px] font-bold uppercase">
                                11 + 1 Months
                            </span>
                        </div>
                        <h3 class="font-serif font-bold text-xl text-[#FFFDF9] group-hover:text-gold-300 transition-colors">
                            Swarna Nidhi Savings
                        </h3>
                        <p class="text-xs text-stone-200 mt-2 leading-relaxed">
                            Pay 11 installments, get the <strong>12th installment FREE</strong> + 100% waiver on making charges. Aadhaar KYC & Nominee protection.
                        </p>
                        <div class="mt-4 pt-4 border-t border-white/10 text-xs text-gold-300 font-semibold flex items-center gap-2">
                            <i class="fa-solid fa-coins text-gold-400"></i>
                            <span>Lock 22K Gold Monthly Grams</span>
                        </div>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('jewellery.scheme.index') }}" class="w-full py-2.5 px-4 rounded-xl bg-gold-500 hover:bg-gold-400 text-emerald_theme-950 font-bold text-xs shadow transition flex items-center justify-center gap-2">
                            <span>Enroll Now / View Passbook</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
                --}}

                <!-- 2. 24K Cash Cutting Scheme -->
                <div class="bg-gradient-to-b from-[#004734] to-[#002f23] rounded-3xl p-6 sm:p-7 border border-emerald_theme-500/50 shadow-xl flex flex-col justify-between group hover:border-gold-400 transition luxury-card text-white">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="w-10 h-10 rounded-2xl bg-gold-400 text-emerald_theme-950 flex items-center justify-center text-lg font-bold shadow">
                                <i class="fa-solid fa-coins"></i>
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/30 text-emerald-200 border border-emerald-400/30 text-[10px] font-bold uppercase">
                                Cash-To-Gold Spot
                            </span>
                        </div>
                        <h3 class="font-serif font-bold text-xl text-[#FFFDF9] group-hover:text-gold-300 transition-colors">
                            24K Cash Cutting Scheme
                        </h3>
                        <p class="text-xs text-stone-200 mt-2 leading-relaxed">
                            Allocate cash directly for 24K pure bullion at <strong>₹{{ number_format($cashCutRate24k) }}/g</strong>. Enter your cash budget to calculate your exact allocated grams in real-time.
                        </p>
                        <div class="mt-4 pt-4 border-t border-white/10 text-xs text-gold-300 font-semibold flex items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-gold-400"></i>
                            <span>Zero Making Charge • 999 Assay Minted Gold</span>
                        </div>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('jewellery.cash_cutting.index') }}" class="w-full py-2.5 px-4 rounded-xl bg-white/15 hover:bg-white/25 text-[#FFFDF9] font-bold text-xs border border-white/25 shadow transition flex items-center justify-center gap-2">
                            <span>Calculate & Allocate Cash</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- 3. Old Gold Rate Calculator -->
                <div class="bg-gradient-to-b from-[#004734] to-[#002f23] rounded-3xl p-6 sm:p-7 border border-emerald_theme-500/50 shadow-xl flex flex-col justify-between group hover:border-gold-400 transition luxury-card text-white">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="w-10 h-10 rounded-2xl bg-gold-400 text-emerald_theme-950 flex items-center justify-center text-lg font-bold shadow">
                                <i class="fa-solid fa-scale-balanced"></i>
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/30 text-emerald-200 border border-emerald-400/30 text-[10px] font-bold uppercase">
                                XRF Touch Assay
                            </span>
                        </div>
                        <h3 class="font-serif font-bold text-xl text-[#FFFDF9] group-hover:text-gold-300 transition-colors">
                            Old Gold Exchange Desk
                        </h3>
                        <p class="text-xs text-stone-200 mt-2 leading-relaxed">
                            Exchange scrap gold at today's buying rate of <strong>₹{{ number_format($oldGoldBuyingRate24k) }}/g</strong>. Instant computerized touch evaluation & cash/exchange payout.
                        </p>
                        <div class="mt-4 pt-4 border-t border-white/10 text-xs text-gold-300 font-semibold flex items-center gap-2">
                            <i class="fa-solid fa-arrow-right-arrow-left text-gold-400"></i>
                            <span>100% Full Value on Jewellery Exchange</span>
                        </div>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('jewellery.old_gold.index') }}" class="w-full py-2.5 px-4 rounded-xl bg-white/15 hover:bg-white/25 text-[#FFFDF9] font-bold text-xs border border-white/25 shadow transition flex items-center justify-center gap-2">
                            <span>Calculate Old Gold Value</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 2. CURATED JEWELLERY CATEGORIES: WARM SILK CREAM CANVAS WITH LUXURY CARDS -->
    <section class="py-16 sm:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold text-emerald_theme-600 tracking-[0.22em] uppercase">Curated Collections</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-emerald_theme-800 mt-1">
                Shop By Jewellery Category
            </h2>
            <div class="w-24 h-px hairline-gold mx-auto my-3"></div>
            <p class="text-stone-600 text-xs sm:text-sm mt-2">
                Discover heirloom-grade yellow gold, sparkling diamond solitaires, and 24K pure bullion bars categorized by style and craftsmanship.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            @foreach($categories as $category)
                <a href="{{ route('jewellery.products.index', ['category' => $category->slug]) }}" class="group bg-[#FFFDF9] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-[#E8DFD1] hover:border-gold-400/70 transition-all flex flex-col luxury-card">
                    <div class="relative h-44 sm:h-52 overflow-hidden bg-[#FAF7F2]">
                        <img src="{{ $category->image }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#00241b]/45 via-transparent to-transparent pointer-events-none"></div>
                        <div class="absolute top-3 right-3 bg-[#FFFDF9]/95 backdrop-blur-sm text-emerald_theme-900 text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow border border-gold-300/60">
                            {{ $category->active_items_count }} Designs
                        </div>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <i class="fa-solid {{ $category->icon ?? 'fa-gem' }} text-gold-600 text-xs"></i>
                                <h3 class="font-serif font-bold text-base text-[#003326] group-hover:text-emerald_theme-600 transition-colors">
                                    {{ $category->name }}
                                </h3>
                            </div>
                            <p class="text-[11px] text-stone-500 line-clamp-2 leading-relaxed">
                                {{ $category->description }}
                            </p>
                        </div>
                        <div class="mt-3 pt-3 border-t border-[#E8DFD1] flex items-center justify-between text-xs font-semibold text-emerald_theme-700 group-hover:text-gold-700">
                            <span>Explore Collection</span>
                            <i class="fa-solid fa-chevron-right text-[10px] transition-transform group-hover:translate-x-1"></i>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- 2.5 CATEGORY-BASED JEWELLERY SHOWCASE (INTERACTIVE CATEGORY FILTER TABS & ITEMS GRID) -->
    <section class="py-16 sm:py-20 bg-[#FAF7F2] border-b border-[#E8DFD1]" x-data="{ activeCategory: 'all' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                <div>
                    <span class="text-xs font-bold text-emerald_theme-600 tracking-widest uppercase">Direct Category Catalog</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-emerald_theme-800 mt-1">
                        Category-Based Jewellery Designs
                    </h2>
                    <p class="text-stone-600 text-xs sm:text-sm mt-1">
                        Browse handcrafted gold & silver ornaments categorized by style with live bullion-linked pricing.
                    </p>
                </div>
                <a :href="activeCategory === 'all' ? '{{ route('jewellery.products.index') }}' : '{{ url('/category') }}/' + activeCategory" class="inline-flex items-center gap-2 text-xs font-bold text-emerald_theme-700 hover:text-gold-700">
                    <span x-text="activeCategory === 'all' ? 'View All Designs' : 'View Full Category Catalog'"></span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <!-- Horizontal Scrollable Category Filter Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto pb-4 scrollbar-none">
                <button type="button" @click="activeCategory = 'all'"
                        :class="activeCategory === 'all' ? 'bg-[#00563f] text-white shadow-md font-bold border-[#00563f]' : 'bg-[#FFFDF9] text-[#00281e] hover:bg-[#F5EFEB] border-[#E8DFD1]'"
                        class="px-4 py-2 rounded-full text-xs whitespace-nowrap border transition-all flex items-center gap-2">
                    <i class="fa-solid fa-shapes text-gold-400"></i>
                    <span>All Collections</span>
                </button>
                @foreach($categoryShowcase as $cat)
                    <button type="button" @click="activeCategory = '{{ $cat->slug }}'"
                            :class="activeCategory === '{{ $cat->slug }}' ? 'bg-[#00563f] text-white shadow-md font-bold border-[#00563f]' : 'bg-[#FFFDF9] text-[#00281e] hover:bg-[#F5EFEB] border-[#E8DFD1]'"
                            class="px-4 py-2 rounded-full text-xs whitespace-nowrap border transition-all flex items-center gap-2">
                        <i class="fa-solid {{ $cat->icon ?? 'fa-gem' }} text-gold-500"></i>
                        <span>{{ $cat->name }}</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px]" :class="activeCategory === '{{ $cat->slug }}' ? 'bg-white/20 text-white' : 'bg-stone-100 text-stone-600'">
                            {{ $cat->active_items_count }}
                        </span>
                    </button>
                @endforeach
            </div>

            <!-- Category Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-4">
                @foreach($categoryShowcase as $cat)
                    @foreach($cat->activeItems as $item)
                        @php $calc = $item->price_breakdown; @endphp
                        <div x-show="activeCategory === 'all' || activeCategory === '{{ $cat->slug }}'"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="bg-[#FFFDF9] rounded-2xl overflow-hidden shadow-md hover:shadow-xl border border-[#E8DFD1] hover:border-emerald_theme-600/60 transition-all flex flex-col luxury-card group text-[#00281e]">
                            <!-- Product Image & Badges -->
                            <div class="relative h-56 bg-[#FAF7F2] overflow-hidden">
                                <a href="{{ route('jewellery.products.show', $item->slug) }}">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-106 transition-transform duration-500">
                                </a>

                                <!-- Purity Badge -->
                                <div class="absolute top-3 left-3 bg-[#003829]/90 backdrop-blur-sm text-gold-300 text-[11px] font-bold px-2.5 py-1 rounded-full border border-gold-600/50 shadow">
                                    <i class="fa-solid fa-stamp text-gold-400 mr-1"></i>{{ $item->purity }}
                                </div>

                                @if($item->hallmark_certified)
                                    <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm text-emerald-800 text-[10px] font-semibold px-2 py-0.5 rounded-full border border-emerald-200 shadow flex items-center gap-1">
                                        <i class="fa-solid fa-shield-check text-emerald-600"></i> HUID
                                    </div>
                                @endif

                                <!-- Weight Pill -->
                                <div class="absolute bottom-3 left-3 bg-white/95 backdrop-blur-sm text-[#003326] text-[11px] font-semibold px-2.5 py-0.5 rounded-full shadow border border-[#E8DFD1]">
                                    Net: <strong class="text-emerald_theme-700">{{ number_format($item->net_gold_weight, 3) }}g</strong>
                                </div>
                            </div>

                            <!-- Content & Price Breakdown -->
                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="text-[10px] font-semibold text-gold-700 tracking-wider uppercase mb-1 flex items-center justify-between">
                                        <span>{{ $cat->name }}</span>
                                        <span class="text-stone-400 capitalize">{{ $item->gender }}</span>
                                    </div>
                                    <h3 class="font-serif font-bold text-sm text-[#003326] group-hover:text-emerald_theme-600 transition-colors line-clamp-1">
                                        <a href="{{ route('jewellery.products.show', $item->slug) }}">
                                            {{ $item->name }}
                                        </a>
                                    </h3>
                                    <div class="text-[10px] text-stone-400 font-mono mt-0.5">SKU: {{ $item->sku }}</div>

                                    <!-- Transparent Calculation Summary -->
                                    <div class="mt-2.5 p-2 bg-[#FAF7F2] rounded-xl border border-[#E8DFD1] text-[10px] space-y-1">
                                        <div class="flex justify-between text-stone-600">
                                            <span>{{ $item->metal_type === 'silver' ? 'Silver' : 'Gold' }} ({{ number_format($item->net_gold_weight, 2) }}g):</span>
                                            <span class="font-medium text-[#003326]">₹{{ number_format($calc['gold_amount']) }}</span>
                                        </div>
                                        <div class="flex justify-between text-stone-600">
                                            <span>Making ({{ $item->effective_making_charge_label }}):</span>
                                            <span class="font-medium text-[#003326]">₹{{ number_format($calc['making_charge_amount']) }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Final Calculated Price & CTA -->
                                <div class="mt-3 pt-2.5 border-t border-[#E8DFD1] flex items-center justify-between">
                                    <div>
                                        <div class="text-[9px] text-stone-500">Incl. 3% GST</div>
                                        <div class="font-serif font-bold text-base text-emerald_theme-700">
                                            {{ $calc['formatted_final_price'] }}
                                        </div>
                                    </div>
                                    <form action="{{ route('jewellery.cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="jewellery_item_id" value="{{ $item->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="p-2 rounded-xl bg-emerald_theme-600 hover:bg-emerald_theme-700 text-white font-bold transition-colors shadow" title="Add to Bag">
                                            <i class="fa-solid fa-bag-shopping text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>

            <!-- View All in Selected Category Banner -->
            <div class="mt-10 text-center" x-show="activeCategory !== 'all'">
                <a :href="'{{ url('/category') }}/' + activeCategory" class="inline-flex items-center gap-2 px-8 py-3 bg-[#00563f] hover:bg-emerald_theme-700 text-white font-bold rounded-full shadow-lg transition text-xs tracking-wider uppercase">
                    <span>Explore All Designs In This Category</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- 3. FEATURED JEWELLERY PIECES: ROYAL EMERALD SHOWCASE WITH PEARL CREAM PRODUCT CARDS -->
    <section class="py-16 bg-[#00241b] border-y border-emerald_theme-800/80 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="text-xs font-bold text-gold-400 tracking-widest uppercase">Signature Collection</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#FFFDF9] mt-1">
                        Featured Gold & Diamond Jewels
                    </h2>
                    <p class="text-stone-300 text-xs sm:text-sm mt-1">
                        Prices dynamically calculated based on today's gold rate of <strong class="text-gold-300">₹{{ number_format($goldRate22k) }}/g (22K)</strong>
                    </p>
                </div>
                <a href="{{ route('jewellery.products.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-gold-300 hover:text-white">
                    <span>View All Jewellery</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <!-- Product Cards Grid: Pearl Cream Cards on Emerald Canvas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredItems as $item)
                    @php
                        $calc = $item->price_breakdown;
                    @endphp
                    <div class="bg-[#FFFDF9] rounded-2xl overflow-hidden shadow-xl border border-gold-500/30 transition-all flex flex-col luxury-card group text-[#00281e]">
                        <!-- Image & Badges -->
                        <div class="relative h-60 bg-[#FAF7F2] overflow-hidden">
                            <a href="{{ route('jewellery.products.show', $item->slug) }}">
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-106 transition-transform duration-500">
                            </a>

                            <!-- Purity Badge -->
                            <div class="absolute top-3 left-3 bg-[#003829]/90 backdrop-blur-sm text-gold-300 text-[11px] font-bold px-2.5 py-1 rounded-full border border-gold-600/50 shadow">
                                <i class="fa-solid fa-stamp text-gold-400 mr-1"></i>{{ $item->purity }} BIS
                            </div>

                            @if($item->hallmark_certified)
                                <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm text-emerald-800 text-[10px] font-semibold px-2 py-0.5 rounded-full border border-emerald-200 shadow flex items-center gap-1">
                                    <i class="fa-solid fa-shield-check text-emerald-600"></i> HUID Certified
                                </div>
                            @endif

                            <!-- Weight Pill -->
                            <div class="absolute bottom-3 left-3 bg-white/95 backdrop-blur-sm text-[#003326] text-[11px] font-semibold px-2.5 py-0.5 rounded-full shadow border border-[#E8DFD1]">
                                Net: <strong class="text-emerald_theme-700">{{ number_format($item->net_gold_weight, 3) }}g</strong>
                            </div>
                        </div>

                        <!-- Content & Price Breakdown -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="text-[10px] font-semibold text-gold-700 tracking-wider uppercase mb-1">
                                    {{ $item->category?->name }} • {{ $item->gender }}
                                </div>
                                <h3 class="font-serif font-bold text-base text-[#003326] group-hover:text-emerald_theme-600 transition-colors line-clamp-1">
                                    <a href="{{ route('jewellery.products.show', $item->slug) }}">
                                        {{ $item->name }}
                                    </a>
                                </h3>
                                <div class="text-[10px] text-stone-400 font-mono mt-0.5">SKU: {{ $item->sku }}</div>

                                <!-- Transparent Calculation Summary -->
                                <div class="mt-3 p-2.5 bg-[#FAF7F2] rounded-xl border border-[#E8DFD1] text-[11px] space-y-1">
                                    <div class="flex justify-between text-stone-600">
                                        <span>Gold ({{ number_format($item->net_gold_weight, 2) }}g @ ₹{{ number_format($calc['rate_per_gram']) }}):</span>
                                        <span class="font-medium text-[#003326]">₹{{ number_format($calc['gold_amount']) }}</span>
                                    </div>
                                    <div class="flex justify-between text-stone-600">
                                        <span>Making ({{ $item->effective_making_charge_label }}):</span>
                                        <span class="font-medium text-[#003326]">₹{{ number_format($calc['making_charge_amount']) }}</span>
                                    </div>
                                    @if($calc['stone_amount'] > 0)
                                        <div class="flex justify-between text-stone-600">
                                            <span>Stone / Diamond:</span>
                                            <span class="font-medium text-[#003326]">₹{{ number_format($calc['stone_amount']) }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Final Calculated Price & CTA -->
                            <div class="mt-4 pt-3 border-t border-[#E8DFD1] flex items-center justify-between">
                                <div>
                                    <div class="text-[10px] text-stone-500">Total Incl. 3% GST</div>
                                    <div class="font-serif font-bold text-xl text-emerald_theme-700">
                                        {{ $calc['formatted_final_price'] }}
                                    </div>
                                </div>
                                <form action="{{ route('jewellery.cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="jewellery_item_id" value="{{ $item->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="p-2.5 rounded-xl bg-emerald_theme-600 hover:bg-emerald_theme-700 text-white font-bold transition-colors shadow" title="Add to Bag">
                                        <i class="fa-solid fa-bag-shopping text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. TRANSPARENT PRICING PHILOSOPHY & TRUST -->
    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-[#003829] via-[#004a37] to-[#002e21] rounded-3xl p-8 sm:p-12 text-white border border-gold-500/40 relative overflow-hidden shadow-2xl">
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4">
                    <span class="text-xs font-bold text-gold-300 tracking-widest uppercase">The RC Jewellery Promise</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#FFFDF9]">
                        Zero Hidden Costs. 100% Honest Gold Weight.
                    </h2>
                    <p class="text-stone-200 text-sm leading-relaxed max-w-2xl">
                        In traditional jewellery stores, customers are often confused by bundled prices, heavy wastage, and undisclosed stone weights. At RC Jewellery, every single rupee is accounted for:
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4">
                        <div class="p-4 bg-[#FFFDF9] rounded-2xl border border-gold-400/40 shadow-md text-[#00281e]">
                            <div class="text-emerald_theme-700 font-bold text-sm mb-1"><i class="fa-solid fa-scale-balanced mr-1.5 text-gold-600"></i>Net Weight Billing</div>
                            <p class="text-[11px] text-stone-600">Stone weight is strictly deducted before calculating gold price. You pay only for real gold.</p>
                        </div>
                        <div class="p-4 bg-[#FFFDF9] rounded-2xl border border-gold-400/40 shadow-md text-[#00281e]">
                            <div class="text-emerald_theme-700 font-bold text-sm mb-1"><i class="fa-solid fa-chart-line mr-1.5 text-gold-600"></i>Live Bullion Rate</div>
                            <p class="text-[11px] text-stone-600">Market bullion rate automatically updates every morning directly to your cart with zero delay.</p>
                        </div>
                        <div class="p-4 bg-[#FFFDF9] rounded-2xl border border-gold-400/40 shadow-md text-[#00281e]">
                            <div class="text-emerald_theme-700 font-bold text-sm mb-1"><i class="fa-solid fa-stamp mr-1.5 text-gold-600"></i>Category Making Charges</div>
                            <p class="text-[11px] text-stone-600">Fixed category rates from 8% onwards without arbitrary inflated markups.</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4 text-center p-6 bg-[#001f17]/90 rounded-2xl border border-gold-500/50 shadow">
                    <div class="w-16 h-16 mx-auto rounded-full bg-gold-500/20 border border-gold-400 flex items-center justify-center text-gold-400 text-2xl mb-3">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div class="font-serif text-xl font-bold text-gold-300">BIS Hallmark 916</div>
                    <p class="text-[11px] text-stone-300 mt-1">Laser engraved 6-digit HUID code with government laboratory certification.</p>
                    <a href="https://www.bis.gov.in" target="_blank" class="inline-block mt-4 text-xs text-gold-300 hover:text-gold-200 underline">
                        Verify HUID on BIS Portal <i class="fa-solid fa-arrow-up-right-from-square ml-1 text-[10px]"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function homeOldGoldCalculator(buyingRate24k) {
        return {
            buyingRate: buyingRate24k,
            grossWeight: 8.0,
            deductionWeight: 0.0,
            touchPurity: 91.6,
            meltingLoss: 1.0,

            netMeltingWeight: 8.0,
            fineGoldGrams: 7.255,
            exchangeValue: 0,
            cashPayoutValue: 0,

            init() {
                this.calculate();
            },

            setWeight(w) {
                this.grossWeight = w;
                this.calculate();
            },

            setTouch(t) {
                this.touchPurity = t;
                this.calculate();
            },

            calculate() {
                const gross = Math.max(0, parseFloat(this.grossWeight) || 0);
                const ded = Math.max(0, parseFloat(this.deductionWeight) || 0);
                const net = Math.max(0, gross - ded);
                const touch = Math.max(0, Math.min(105, parseFloat(this.touchPurity) || 0));
                const lossPct = Math.max(0, parseFloat(this.meltingLoss) || 0);

                this.netMeltingWeight = net;
                const pureBeforeLoss = net * (touch / 100);
                const fineGold = pureBeforeLoss * (1 - (lossPct / 100));
                this.fineGoldGrams = Math.max(0, fineGold);

                const exch = Math.round(this.fineGoldGrams * this.buyingRate);
                this.exchangeValue = exch;
                this.cashPayoutValue = Math.round(exch * 0.98); // 2% cash processing / liquidation
            },

            formatMoney(val) {
                return Number(val).toLocaleString('en-IN');
            }
        }
    }
</script>
@endpush
