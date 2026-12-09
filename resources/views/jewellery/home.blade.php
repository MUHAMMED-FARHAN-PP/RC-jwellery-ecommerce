@extends('layouts.jewellery')

@section('title', 'RC Jewellery - Fine Touch-Based Gold & Diamond Jewellery | Live Daily Rates')

@section('content')
    <!-- 1. HERO SECTION: LUMIÈRE CHAMPAGNE SILK & CHARCOAL ONYX -->
    <section class="relative bg-gradient-to-br from-[#F7F1E8] via-[#FAF7F2] to-[#EFE6D8] text-[#003829] overflow-hidden py-14 sm:py-20 border-b border-[#EBE4D8]">
        <!-- Subtle warm silk ambient glow -->
        <div class="absolute -top-28 -right-28 w-[28rem] h-[28rem] bg-[#A68246]/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-28 -left-28 w-[24rem] h-[24rem] bg-[#E8DCCB]/40 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Hero Left: Editorial Headline, Live Rate Bar & CTAs -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 text-[#A68246] text-[11px] font-bold tracking-[0.22em] uppercase">
                        <i class="fa-solid fa-crown text-[#A68246]"></i>
                        Timeless Elegance • BIS 916 Hallmarked Fine Jewellery
                    </div>

                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-[#003829] leading-[1.06]">
                        Crafted to<br>
                        Shine <span class="italic font-semibold text-[#A68246]">Forever</span>
                    </h1>

                    <p class="text-[#4a5f54] text-sm sm:text-base leading-relaxed max-w-xl mx-auto lg:mx-0">
                        Explore masterfully crafted gold jewellery with complete price transparency. Our prices are dynamically calculated with today's live bullion market rates and honest category-wise making charges.
                    </p>

                    <!-- Rate Quick Bar with 24K, 22K, 18K and Silver Rates -->
                    <div class="inline-flex flex-wrap items-center justify-center lg:justify-start gap-4 sm:gap-5 px-5 py-3.5 rounded-2xl bg-[#FCFBF9]/95 backdrop-blur-md border border-[#EBE4D8] text-xs shadow-sm">
                        <div>
                            <div class="text-[10px] text-[#5e7368] uppercase tracking-wider">24K Gold</div>
                            <div class="text-[#003829] font-bold text-sm sm:text-base">₹{{ number_format($goldRate24k) }} <span class="text-[10px] font-normal text-[#5e7368]">/g</span></div>
                        </div>
                        <div class="w-px h-8 bg-[#EBE4D8]"></div>
                        <div>
                            <div class="text-[10px] text-[#5e7368] uppercase tracking-wider">22K Gold</div>
                            <div class="text-[#A68246] font-bold text-sm sm:text-base">₹{{ number_format($goldRate22k) }} <span class="text-[10px] font-normal text-[#5e7368]">/g</span></div>
                        </div>
                        <div class="w-px h-8 bg-[#EBE4D8]"></div>
                        <div>
                            <div class="text-[10px] text-[#5e7368] uppercase tracking-wider">18K Gold</div>
                            <div class="text-[#003829] font-bold text-sm sm:text-base">₹{{ number_format($goldRate18k) }} <span class="text-[10px] font-normal text-[#5e7368]">/g</span></div>
                        </div>
                        <div class="w-px h-8 bg-[#EBE4D8]"></div>
                        <div>
                            <div class="text-[10px] text-[#5e7368] uppercase tracking-wider font-semibold">Silver</div>
                            <div class="text-[#003829] font-bold text-sm sm:text-base">₹{{ number_format($silverRate) }} <span class="text-[10px] font-normal text-[#5e7368]">/g</span></div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-1">
                        <a href="{{ route('jewellery.products.index') }}" class="px-8 py-3.5 bg-[#003829] hover:bg-[#00563f] text-white font-semibold rounded-md shadow-sm transition-all text-xs tracking-[0.16em] uppercase inline-flex items-center gap-2.5">
                            <span>Shop Collection</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                        <a href="{{ route('jewellery.calculator') }}" class="px-6 py-3.5 bg-white/90 hover:bg-white text-[#003829] border border-[#DDD4C5] font-semibold rounded-md transition-all text-xs tracking-wider uppercase flex items-center gap-2 shadow-sm">
                            <i class="fa-solid fa-calculator text-[#A68246]"></i>
                            <span>Calculate Gold Price</span>
                        </a>
                    </div>

                    <!-- Lumière Hero Trust Highlights -->
                    <div class="grid grid-cols-3 gap-4 pt-4 max-w-lg mx-auto lg:mx-0 border-t border-[#E6DDD0]">
                        <div class="flex items-center gap-2.5 text-left">
                            <span class="w-8 h-8 rounded-full bg-white border border-[#EBE4D8] flex items-center justify-center text-[#A68246] shrink-0">
                                <i class="fa-regular fa-gem text-xs"></i>
                            </span>
                            <div>
                                <div class="text-[11px] font-semibold text-[#003829]">BIS 916 HUID</div>
                                <div class="text-[10px] text-[#5e7368]">Certified purity</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 text-left">
                            <span class="w-8 h-8 rounded-full bg-white border border-[#EBE4D8] flex items-center justify-center text-[#A68246] shrink-0">
                                <i class="fa-solid fa-scale-balanced text-xs"></i>
                            </span>
                            <div>
                                <div class="text-[11px] font-semibold text-[#003829]">Touch Pricing</div>
                                <div class="text-[10px] text-[#5e7368]">Zero hidden cost</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 text-left">
                            <span class="w-8 h-8 rounded-full bg-white border border-[#EBE4D8] flex items-center justify-center text-[#A68246] shrink-0">
                                <i class="fa-solid fa-chart-line text-xs"></i>
                            </span>
                            <div>
                                <div class="text-[11px] font-semibold text-[#003829]">Live Bullion</div>
                                <div class="text-[10px] text-[#5e7368]">Real-time sync</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hero Right: Old Gold Price Calculator in Crisp Ivory Card -->
                <div class="lg:col-span-5">
                    <div class="relative mx-auto max-w-md bg-white text-[#003829] rounded-2xl border border-[#EBE4D8] shadow-[0_20px_45px_-18px_rgba(26,24,22,0.16)] overflow-hidden">
                        <div class="h-1 w-full bg-gradient-to-r from-[#A68246] via-[#C8A464] to-[#A68246]"></div>
                        <div class="p-6 sm:p-7">
                            <div class="flex items-center justify-between pb-3.5 border-b border-[#EBE4D8]">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-[#A68246] animate-pulse"></span>
                                    <h3 class="font-serif text-lg font-bold text-[#003829] flex items-center gap-1.5">
                                        <i class="fa-solid fa-scale-balanced text-[#A68246] text-sm"></i>
                                        Old Gold Price Calculator
                                    </h3>
                                </div>
                                <span class="text-[11px] text-[#8E6D36] font-semibold bg-[#FAF7F2] px-2.5 py-0.5 rounded-full border border-[#E5D7BF]">
                                    Old Gold Rate: ₹{{ number_format($oldGoldBuyingRate24k) }}/g
                                </span>
                            </div>

                            <!-- Mini Old Gold Calculator with Alpine.js -->
                            <div x-data="homeOldGoldCalculator({{ $oldGoldBuyingRate24k }})" class="mt-4 space-y-3.5 text-xs">
                                <!-- 1. Gold Touch Purity (Placed before Gross Weight) -->
                                <div>
                                    <div class="flex justify-between items-center mb-1.5">
                                        <label class="text-[#003829] font-semibold">Gold Purity / Touch</label>
                                        <span class="text-[#A68246] font-bold" x-text="'Touch ' + touchPurity + '%'"></span>
                                    </div>
                                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-1.5">
                                        <button type="button" @click="setTouch(99.9)" :class="touchPurity == 99.9 ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-1.5 px-1 rounded-xl text-center border transition">
                                            <div class="font-bold text-[11px]">Touch 99.9</div>
                                            <div class="text-[9px] opacity-80">24K Pure</div>
                                        </button>
                                        <button type="button" @click="setTouch(99.5)" :class="touchPurity == 99.5 ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-1.5 px-1 rounded-xl text-center border transition">
                                            <div class="font-bold text-[11px]">Touch 99.5</div>
                                            <div class="text-[9px] opacity-80">24K Bullion</div>
                                        </button>
                                        <button type="button" @click="setTouch(91.6)" :class="touchPurity == 91.6 ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-1.5 px-1 rounded-xl text-center border transition">
                                            <div class="font-bold text-[11px]">Touch 92</div>
                                            <div class="text-[9px] opacity-80">22K 916</div>
                                        </button>
                                        <button type="button" @click="setTouch(85.0)" :class="touchPurity == 85.0 ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-1.5 px-1 rounded-xl text-center border transition">
                                            <div class="font-bold text-[11px]">Touch 85</div>
                                            <div class="text-[9px] opacity-80">20K KDM</div>
                                        </button>
                                        <button type="button" @click="setTouch(75.0)" :class="touchPurity == 75.0 ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-1.5 px-1 rounded-xl text-center border transition">
                                            <div class="font-bold text-[11px]">Touch 75</div>
                                            <div class="text-[9px] opacity-80">18K Gold</div>
                                        </button>
                                    </div>
                                </div>

                                <!-- 2. Gross Weight of Old Gold -->
                                <div>
                                    <div class="flex justify-between items-center mb-1.5">
                                        <label class="text-[#003829] font-semibold">Old Gold Gross Weight</label>
                                        <span class="text-[#A68246] font-bold" x-text="grossWeight.toFixed(2) + ' g'"></span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="number" step="0.1" min="0.1" max="500" x-model.number="grossWeight" @input="calculate()" class="w-24 bg-[#FAF7F2] text-[#003829] font-bold px-3 py-2 rounded-xl border border-[#EBE4D8] focus:outline-none focus:border-[#A68246] text-center">
                                        <div class="flex flex-wrap gap-1">
                                            <button type="button" @click="setWeight(4)" :class="grossWeight == 4 ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="px-2 py-1 rounded-lg text-[11px] border transition">4g</button>
                                            <button type="button" @click="setWeight(8)" :class="grossWeight == 8 ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#F7F1E8] text-[#003829] font-semibold border-[#E5D7BF]'" class="px-2 py-1 rounded-lg text-[11px] border transition">8g (1 Pavan)</button>
                                            <button type="button" @click="setWeight(16)" :class="grossWeight == 16 ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="px-2 py-1 rounded-lg text-[11px] border transition">16g</button>
                                            <button type="button" @click="setWeight(24)" :class="grossWeight == 24 ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="px-2 py-1 rounded-lg text-[11px] border transition">24g</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Stone / Wax Deduction -->
                                <div>
                                    <div class="flex justify-between items-center mb-1.5">
                                        <label class="text-[#003829] font-semibold">Stone / Wax / Lac Deduction</label>
                                        <span class="text-[#8E6D36] font-semibold text-[11px]" x-text="deductionWeight > 0 ? ('- ' + deductionWeight.toFixed(2) + ' g') : '0.00 g (None)'"></span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="number" step="0.1" min="0" max="100" x-model.number="deductionWeight" @input="calculate()" placeholder="0.0" class="w-24 bg-[#FAF7F2] text-[#003829] font-bold px-3 py-1.5 rounded-xl border border-[#EBE4D8] focus:outline-none focus:border-[#A68246] text-center">
                                        <span class="text-[10px] text-[#5e7368]">Weight of stones, lac, wax, or beads</span>
                                    </div>
                                </div>

                                <!-- 4. Estimated Meltdown Receipt Box -->
                                <div class="bg-[#FAF7F2] p-3.5 rounded-xl border border-[#EBE4D8] space-y-1.5 text-[11px]">
                                    <div class="flex justify-between text-[#4a5f54]">
                                        <span>Net Melting Weight:</span>
                                        <span class="text-[#003829] font-semibold" x-text="netMeltingWeight.toFixed(2) + ' g'"></span>
                                    </div>
                                    <div class="flex justify-between text-[#4a5f54]">
                                        <span>Old Gold Rate:</span>
                                        <span class="text-[#003829] font-mono font-semibold">₹{{ number_format($oldGoldBuyingRate24k) }}/g</span>
                                    </div>
                                    <div class="pt-2 border-t border-[#EBE4D8] flex justify-between items-baseline">
                                        <div>
                                            <span class="font-bold text-[#003829] uppercase tracking-wider text-xs block">Exchange Value:</span>
                                            <span class="text-[10px] text-[#A68246] font-medium">100% Full Value on New Jewellery</span>
                                        </div>
                                        <span class="font-serif font-extrabold text-[#003829] text-xl" x-text="'₹' + formatMoney(exchangeValue)"></span>
                                    </div>
                                </div>

                                <!-- Link to full valuation & doorstep service -->
                                <a :href="'{{ route('jewellery.old_gold.index') }}?gross_weight=' + grossWeight + '&deduction_weight=' + deductionWeight + '&touch_purity=' + touchPurity" class="w-full block text-center py-3 bg-[#003829] hover:bg-[#00563f] text-white font-semibold rounded-xl shadow-sm transition-all text-xs uppercase tracking-[0.14em]">
                                    Lock Value &amp; Book Exchange <i class="fa-solid fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. SHOP BY CATEGORY: CLEAN LUMIÈRE PORTRAIT CARDS -->
    <section class="py-16 sm:py-20 bg-white border-b border-[#EBE4D8]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-[11px] font-bold text-[#A68246] tracking-[0.24em] uppercase">Shop By Category</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#003829] mt-1.5">
                    Shop By Jewellery Category
                </h2>
                <p class="text-[#4a5f54] text-xs sm:text-sm mt-2">
                    Discover heirloom-grade yellow gold, sparkling diamond solitaires, and 24K pure bullion bars categorized by style and craftsmanship.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-5 sm:gap-6">
                @foreach($categories as $category)
                    <a href="{{ route('jewellery.products.index', ['category' => $category->slug]) }}" class="group bg-[#FAF7F2] rounded-xl overflow-hidden border border-[#EBE4D8] hover:border-[#A68246] hover:shadow-md transition-all flex flex-col">
                        <div class="relative h-44 sm:h-52 overflow-hidden bg-[#F2EBE0]">
                            <img src="{{ $category->image }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm text-[#003829] text-[10px] font-semibold px-2.5 py-0.5 rounded-full border border-[#EBE4D8]">
                                {{ $category->active_items_count }} Designs
                            </div>
                        </div>
                        <div class="p-4 text-center flex-1 flex flex-col justify-between bg-[#FAF7F2]">
                            <div>
                                <h3 class="font-serif font-bold text-sm sm:text-base tracking-wide text-[#003829] uppercase group-hover:text-[#A68246] transition-colors">
                                    {{ $category->name }}
                                </h3>
                                <p class="text-[11px] text-[#5e7368] line-clamp-1 mt-1">
                                    {{ $category->description }}
                                </p>
                            </div>
                            <div class="mt-3 text-[11px] font-medium text-[#4a5f54] group-hover:text-[#003829] inline-flex items-center justify-center gap-1.5">
                                <span>Explore Now</span>
                                <i class="fa-solid fa-arrow-right text-[9px] transition-transform group-hover:translate-x-1"></i>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. BEST SELLERS / FEATURED JEWELLERY PIECES: LUMIÈRE PRODUCT GRID -->
    <section class="py-16 sm:py-20 bg-[#FAF7F2] border-b border-[#EBE4D8]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="text-[11px] font-bold text-[#A68246] tracking-[0.22em] uppercase">Best Sellers • Signature Collection</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#003829] mt-1">
                        Our Most Loved Pieces
                    </h2>
                    <p class="text-[#4a5f54] text-xs sm:text-sm mt-1">
                        Featured Gold &amp; Diamond Jewels — calculated live on today's gold rate of <strong class="text-[#003829]">₹{{ number_format($goldRate22k) }}/g (22K)</strong>
                    </p>
                </div>
                <a href="{{ route('jewellery.products.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-[#003829] hover:text-[#A68246] transition-colors">
                    <span>View All Products</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                @foreach($featuredItems as $item)
                    @php
                        $calc = $item->price_breakdown;
                    @endphp
                    <div class="bg-white rounded-xl overflow-hidden border border-[#EBE4D8] hover:border-[#A68246] hover:shadow-lg transition-all flex flex-col group text-[#003829]">
                        <!-- Image & Badges -->
                        <div class="relative h-40 sm:h-60 bg-[#F7F1E8] overflow-hidden">
                            <a href="{{ route('jewellery.products.show', $item->slug) }}">
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </a>

                            <!-- Purity Badge -->
                            <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm text-[#003829] text-[10px] font-bold px-2.5 py-1 rounded-full border border-[#EBE4D8]">
                                {{ $item->purity }} BIS
                            </div>

                            @if($item->hallmark_certified)
                                <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm text-[#A68246] text-[10px] font-semibold px-2 py-0.5 rounded-full border border-[#EBE4D8] flex items-center gap-1">
                                    <i class="fa-solid fa-shield-check"></i> HUID
                                </div>
                            @endif

                            <!-- Weight Pill -->
                            <div class="absolute bottom-3 left-3 bg-white/95 backdrop-blur-sm text-[#003829] text-[11px] font-medium px-2.5 py-0.5 rounded-full border border-[#EBE4D8]">
                                Net: <strong class="font-semibold">{{ number_format($item->net_gold_weight, 3) }}g</strong>
                            </div>
                        </div>

                        <!-- Content & Price Breakdown -->
                        <div class="p-3 sm:p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="text-[10px] font-semibold text-[#A68246] tracking-wider uppercase mb-1">
                                    {{ $item->category?->name }} • {{ $item->gender }}
                                </div>
                                <h3 class="font-serif font-bold text-base text-[#003829] group-hover:text-[#A68246] transition-colors line-clamp-1">
                                    <a href="{{ route('jewellery.products.show', $item->slug) }}">
                                        {{ $item->name }}
                                    </a>
                                </h3>
                                <div class="text-[10px] text-[#5e7368] font-mono mt-0.5">SKU: {{ $item->sku }}</div>

                                <!-- Transparent Calculation Summary -->
                                <div class="mt-3 p-2.5 bg-[#FAF7F2] rounded-lg border border-[#EBE4D8] text-[11px] space-y-1">
                                    <div class="flex justify-between text-[#4a5f54]">
                                        <span>Gold ({{ number_format($item->net_gold_weight, 2) }}g @ ₹{{ number_format($calc['rate_per_gram']) }}):</span>
                                        <span class="font-medium text-[#003829]">₹{{ number_format($calc['gold_amount']) }}</span>
                                    </div>
                                    <div class="flex justify-between text-[#4a5f54]">
                                        <span>Making ({{ $item->effective_making_charge_label }}):</span>
                                        <span class="font-medium text-[#003829]">₹{{ number_format($calc['making_charge_amount']) }}</span>
                                    </div>
                                    @if($calc['stone_amount'] > 0)
                                        <div class="flex justify-between text-[#4a5f54]">
                                            <span>Stone / Diamond:</span>
                                            <span class="font-medium text-[#003829]">₹{{ number_format($calc['stone_amount']) }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Final Calculated Price & CTA -->
                            <div class="mt-4 pt-3 border-t border-[#EBE4D8] flex items-center justify-between">
                                <div>
                                    <div class="text-[10px] text-[#5e7368]">Total Incl. 3% GST</div>
                                    <div class="font-serif font-bold text-xl text-[#003829]">
                                        {{ $calc['formatted_final_price'] }}
                                    </div>
                                </div>
                                <form action="{{ route('jewellery.cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="jewellery_item_id" value="{{ $item->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="p-2.5 rounded-lg bg-[#003829] hover:bg-[#00563f] text-white font-bold transition-colors shadow-sm" title="Add to Bag">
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

    <!-- 4. MID-PAGE DARK OBSIDIAN EDITORIAL BANNER: SPOT BULLION & OLD GOLD EXCHANGE -->
    <section class="py-12 sm:py-14 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#002d21] text-white rounded-2xl overflow-hidden border border-[#0a5440] shadow-2xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
                    <!-- Left Editorial Headline -->
                    <div class="lg:col-span-5 p-8 sm:p-10 flex flex-col justify-between bg-gradient-to-br from-[#003a2b] to-[#002d21] border-b lg:border-b-0 lg:border-r border-[#0a5440]">
                        <div class="space-y-4">
                            <span class="text-[10px] font-bold text-[#C8A464] tracking-[0.24em] uppercase">Special Store Services</span>
                            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-white leading-tight">
                                Modern Bullion &amp; <span class="italic font-normal text-[#C8A464]">Gold Exchange</span>
                            </h2>
                            <p class="text-[#B8B0A6] text-xs sm:text-sm leading-relaxed">
                                Reserve 24K Pure Bullion &amp; Coins at live spot rates or exchange your old gold with computerized XRF touch assay and zero hidden deductions.
                            </p>
                        </div>
                        <div class="pt-6">
                            <a href="{{ route('jewellery.products.index') }}" class="inline-flex items-center gap-2.5 px-6 py-3 border border-[#C8A464]/60 hover:border-[#C8A464] hover:bg-[#C8A464] hover:text-[#002d21] text-white text-xs font-semibold tracking-[0.16em] uppercase rounded-md transition-all">
                                <span>Discover Collection</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Right Service Cards inside Obsidian Frame -->
                    <div class="lg:col-span-7 p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 gap-5 bg-[#002d21]">
                        <!-- 24K Cash Cutting Scheme -->
                        <div class="bg-[#002118] rounded-xl p-6 border border-[#0a5440] hover:border-[#C8A464]/60 transition-all flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <span class="w-9 h-9 rounded-full bg-[#C8A464]/15 border border-[#C8A464]/40 text-[#C8A464] flex items-center justify-center text-sm">
                                        <i class="fa-solid fa-coins"></i>
                                    </span>
                                    <span class="text-[10px] font-semibold uppercase tracking-wider text-[#C8A464]">
                                        Cash-To-Gold Spot
                                    </span>
                                </div>
                                <h3 class="font-serif font-bold text-xl text-white">
                                    24K Cash Cutting Scheme
                                </h3>
                                <p class="text-xs text-[#A8A096] mt-2 leading-relaxed">
                                    Allocate cash directly for 24K pure bullion at <strong class="text-white">₹{{ number_format($cashCutRate24k) }}/g</strong>. Enter your cash budget to calculate your exact allocated grams in real-time.
                                </p>
                            </div>
                            <div class="mt-5 pt-4 border-t border-[#0a5440]">
                                <a href="{{ route('jewellery.cash_cutting.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#C8A464] hover:text-white transition-colors">
                                    <span>Calculate &amp; Allocate Cash</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Old Gold Exchange Desk -->
                        <div class="bg-[#002118] rounded-xl p-6 border border-[#0a5440] hover:border-[#C8A464]/60 transition-all flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <span class="w-9 h-9 rounded-full bg-[#C8A464]/15 border border-[#C8A464]/40 text-[#C8A464] flex items-center justify-center text-sm">
                                        <i class="fa-solid fa-scale-balanced"></i>
                                    </span>
                                    <span class="text-[10px] font-semibold uppercase tracking-wider text-[#C8A464]">
                                        XRF Touch Assay
                                    </span>
                                </div>
                                <h3 class="font-serif font-bold text-xl text-white">
                                    Old Gold Exchange Desk
                                </h3>
                                <p class="text-xs text-[#A8A096] mt-2 leading-relaxed">
                                    Exchange scrap gold at today's buying rate of <strong class="text-white">₹{{ number_format($oldGoldBuyingRate24k) }}/g</strong>. Instant computerized touch evaluation &amp; cash/exchange payout.
                                </p>
                            </div>
                            <div class="mt-5 pt-4 border-t border-[#0a5440]">
                                <a href="{{ route('jewellery.old_gold.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#C8A464] hover:text-white transition-colors">
                                    <span>Calculate Old Gold Value</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. CATEGORY-BASED JEWELLERY SHOWCASE (INTERACTIVE CATEGORY FILTER TABS) -->
    <section class="py-16 sm:py-20 bg-[#FAF7F2] border-y border-[#EBE4D8]" x-data="{ activeCategory: 'all' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                <div>
                    <span class="text-[11px] font-bold text-[#A68246] tracking-[0.22em] uppercase">Direct Category Catalog</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#003829] mt-1">
                        Category-Based Jewellery Designs
                    </h2>
                    <p class="text-[#4a5f54] text-xs sm:text-sm mt-1">
                        Browse handcrafted gold &amp; silver ornaments categorized by style with live bullion-linked pricing.
                    </p>
                </div>
                <a :href="activeCategory === 'all' ? '{{ route('jewellery.products.index') }}' : '{{ url('/category') }}/' + activeCategory" class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#003829] hover:text-[#A68246]">
                    <span x-text="activeCategory === 'all' ? 'View All Designs' : 'View Full Category Catalog'"></span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <!-- Horizontal Scrollable Category Filter Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto pb-4 scrollbar-none">
                <button type="button" @click="activeCategory = 'all'"
                        :class="activeCategory === 'all' ? 'bg-[#003829] text-white shadow-sm font-semibold border-[#003829]' : 'bg-white text-[#003829] hover:bg-[#F3ECE2] border-[#EBE4D8]'"
                        class="px-4 py-2 rounded-full text-xs whitespace-nowrap border transition-all flex items-center gap-2">
                    <i class="fa-solid fa-shapes text-[#A68246]"></i>
                    <span>All Collections</span>
                </button>
                @foreach($categoryShowcase as $cat)
                    <button type="button" @click="activeCategory = '{{ $cat->slug }}'"
                            :class="activeCategory === '{{ $cat->slug }}' ? 'bg-[#003829] text-white shadow-sm font-semibold border-[#003829]' : 'bg-white text-[#003829] hover:bg-[#F3ECE2] border-[#EBE4D8]'"
                            class="px-4 py-2 rounded-full text-xs whitespace-nowrap border transition-all flex items-center gap-2">
                        <i class="fa-solid {{ $cat->icon ?? 'fa-gem' }} text-[#A68246]"></i>
                        <span>{{ $cat->name }}</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px]" :class="activeCategory === '{{ $cat->slug }}' ? 'bg-white/20 text-white' : 'bg-[#FAF7F2] text-[#4a5f54]'">
                            {{ $cat->active_items_count }}
                        </span>
                    </button>
                @endforeach
            </div>

            <!-- Category Products Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 mt-4">
                @foreach($categoryShowcase as $cat)
                    @foreach($cat->activeItems as $item)
                        @php $calc = $item->price_breakdown; @endphp
                        <div x-show="activeCategory === 'all' || activeCategory === '{{ $cat->slug }}'"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="bg-white rounded-xl overflow-hidden border border-[#EBE4D8] hover:border-[#A68246] hover:shadow-lg transition-all flex flex-col group text-[#003829]">
                            <!-- Product Image & Badges -->
                            <div class="relative h-40 sm:h-56 bg-[#F7F1E8] overflow-hidden">
                                <a href="{{ route('jewellery.products.show', $item->slug) }}">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </a>

                                <!-- Purity Badge -->
                                <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm text-[#003829] text-[10px] font-bold px-2.5 py-1 rounded-full border border-[#EBE4D8]">
                                    {{ $item->purity }}
                                </div>

                                @if($item->hallmark_certified)
                                    <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm text-[#A68246] text-[10px] font-semibold px-2 py-0.5 rounded-full border border-[#EBE4D8] flex items-center gap-1">
                                        <i class="fa-solid fa-shield-check"></i> HUID
                                    </div>
                                @endif

                                <!-- Weight Pill -->
                                <div class="absolute bottom-3 left-3 bg-white/95 backdrop-blur-sm text-[#003829] text-[11px] font-medium px-2.5 py-0.5 rounded-full border border-[#EBE4D8]">
                                    Net: <strong class="font-semibold">{{ number_format($item->net_gold_weight, 3) }}g</strong>
                                </div>
                            </div>

                            <!-- Content & Price Breakdown -->
                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="text-[10px] font-semibold text-[#A68246] tracking-wider uppercase mb-1 flex items-center justify-between">
                                        <span>{{ $cat->name }}</span>
                                        <span class="text-[#5e7368] capitalize">{{ $item->gender }}</span>
                                    </div>
                                    <h3 class="font-serif font-bold text-sm text-[#003829] group-hover:text-[#A68246] transition-colors line-clamp-1">
                                        <a href="{{ route('jewellery.products.show', $item->slug) }}">
                                            {{ $item->name }}
                                        </a>
                                    </h3>
                                    <div class="text-[10px] text-[#5e7368] font-mono mt-0.5">SKU: {{ $item->sku }}</div>

                                    <!-- Transparent Calculation Summary -->
                                    <div class="mt-2.5 p-2 bg-[#FAF7F2] rounded-lg border border-[#EBE4D8] text-[10px] space-y-1">
                                        <div class="flex justify-between text-[#4a5f54]">
                                            <span>{{ $item->metal_type === 'silver' ? 'Silver' : 'Gold' }} ({{ number_format($item->net_gold_weight, 2) }}g):</span>
                                            <span class="font-medium text-[#003829]">₹{{ number_format($calc['gold_amount']) }}</span>
                                        </div>
                                        <div class="flex justify-between text-[#4a5f54]">
                                            <span>Making ({{ $item->effective_making_charge_label }}):</span>
                                            <span class="font-medium text-[#003829]">₹{{ number_format($calc['making_charge_amount']) }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Final Calculated Price & CTA -->
                                <div class="mt-3 pt-2.5 border-t border-[#EBE4D8] flex items-center justify-between">
                                    <div>
                                        <div class="text-[9px] text-[#5e7368]">Incl. 3% GST</div>
                                        <div class="font-serif font-bold text-base text-[#003829]">
                                            {{ $calc['formatted_final_price'] }}
                                        </div>
                                    </div>
                                    <form action="{{ route('jewellery.cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="jewellery_item_id" value="{{ $item->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="p-2 rounded-lg bg-[#003829] hover:bg-[#00563f] text-white font-bold transition-colors shadow-sm" title="Add to Bag">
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
                <a :href="'{{ url('/category') }}/' + activeCategory" class="inline-flex items-center gap-2 px-8 py-3 bg-[#003829] hover:bg-[#00563f] text-white font-semibold rounded-md shadow-sm transition text-xs tracking-[0.16em] uppercase">
                    <span>Explore All Designs In This Category</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- 6. TRANSPARENT PRICING PHILOSOPHY & TRUST -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#F7F1E8] rounded-2xl p-8 sm:p-12 text-[#003829] border border-[#EBE4D8] relative overflow-hidden">
                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-8 space-y-4">
                        <span class="text-[11px] font-bold text-[#A68246] tracking-[0.22em] uppercase">The RC Jewellery Promise</span>
                        <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#003829]">
                            Zero Hidden Costs. 100% Honest Gold Weight.
                        </h2>
                        <p class="text-[#4a5f54] text-sm leading-relaxed max-w-2xl">
                            In traditional jewellery stores, customers are often confused by bundled prices, heavy wastage, and undisclosed stone weights. At RC Jewellery, every single rupee is accounted for across 22K, 18K, and 24K Pure Bullion &amp; Coins:
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4">
                            <div class="p-4 bg-white rounded-xl border border-[#EBE4D8]">
                                <div class="text-[#003829] font-bold text-sm mb-1"><i class="fa-solid fa-scale-balanced mr-1.5 text-[#A68246]"></i>Net Weight Billing</div>
                                <p class="text-[11px] text-[#4a5f54]">Stone weight is strictly deducted before calculating gold price. You pay only for real gold.</p>
                            </div>
                            <div class="p-4 bg-white rounded-xl border border-[#EBE4D8]">
                                <div class="text-[#003829] font-bold text-sm mb-1"><i class="fa-solid fa-chart-line mr-1.5 text-[#A68246]"></i>Live Bullion Rate</div>
                                <p class="text-[11px] text-[#4a5f54]">Market bullion rate automatically updates every morning directly to your cart with zero delay.</p>
                            </div>
                            <div class="p-4 bg-white rounded-xl border border-[#EBE4D8]">
                                <div class="text-[#003829] font-bold text-sm mb-1"><i class="fa-solid fa-stamp mr-1.5 text-[#A68246]"></i>Touch-Based Making</div>
                                <p class="text-[11px] text-[#4a5f54]">Transparent purity and category making charges without arbitrary inflated markups.</p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-4 text-center p-7 bg-[#003829] text-white rounded-xl border border-[#0a5440] shadow-lg">
                        <div class="w-14 h-14 mx-auto rounded-full bg-[#C8A464]/15 border border-[#C8A464]/50 flex items-center justify-center text-[#C8A464] text-xl mb-3">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <div class="font-serif text-xl font-bold text-white">BIS Hallmark 916</div>
                        <p class="text-[11px] text-[#B8B0A6] mt-1">Laser engraved 6-digit HUID code with government laboratory certification.</p>
                        <a href="https://www.bis.gov.in" target="_blank" class="inline-block mt-4 text-xs text-[#C8A464] hover:text-white underline">
                            Verify HUID on BIS Portal <i class="fa-solid fa-arrow-up-right-from-square ml-1 text-[10px]"></i>
                        </a>
                    </div>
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
