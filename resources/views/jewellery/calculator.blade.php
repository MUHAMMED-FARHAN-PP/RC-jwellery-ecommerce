@extends('layouts.jewellery')

@section('title', 'Live Gold Price & Making Charge Calculator - RC Jewellery')

@section('content')
<div class="py-12 bg-[#FAF7F2] min-h-screen text-[#00281e]" x-data="jewelleryCalculator()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#004734] text-gold-300 text-xs font-bold uppercase tracking-wider mb-2 border border-gold-500/40 shadow-sm">
                <i class="fa-solid fa-calculator text-gold-400"></i>
                Transparent Cost Estimator
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#00281e]">
                Live Gold Price & Making Charge Calculator
            </h1>
            <p class="text-[#4a5f54] text-xs sm:text-sm mt-2">
                Calculate the exact estimated price for any gold weight, purity, and jewellery category based on today's official live bullion gold rates.
            </p>
        </div>

        <!-- Live Daily Rates Bar (Kerala Bullion Rates & Pavan Reference) -->
        <div class="bg-[#FFFDF9] rounded-2xl p-4 sm:p-6 shadow-md border border-[#E8DFD1] mb-8 text-[#00281e]">
            <div class="flex items-center justify-between mb-3 border-b border-[#E8DFD1] pb-2">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 animate-pulse"></span>
                    <span class="text-xs font-bold text-[#00281e] uppercase tracking-wider">Kerala Bullion Official Rates (AKGSMA Live)</span>
                </div>
                <span class="text-[11px] text-[#00563f] font-semibold bg-[#E8F3EE] px-2.5 py-0.5 rounded-full border border-emerald-300">
                    1 Pavan = 8 Grams: ₹{{ number_format(\App\Models\MetalRate::getRate('gold', '22K') * 8) }}
                </span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                <div class="p-3 rounded-xl bg-[#FAF7F2] border border-[#D8CEBC]">
                    <div class="text-[11px] text-[#556960] font-medium">24K Pure Gold</div>
                    <div class="text-lg font-bold text-[#00563f]">₹{{ number_format(\App\Models\MetalRate::getRate('gold', '24K')) }} <span class="text-xs font-normal text-[#556960]">/g</span></div>
                    <div class="text-[10px] text-emerald-700 font-semibold">99.9% Bullion</div>
                </div>
                <div class="p-3 rounded-xl bg-[#E8F3EE] border-2 border-[#00563f] shadow-sm">
                    <div class="text-[11px] text-[#004734] font-bold">22K Standard Gold</div>
                    <div class="text-lg font-black text-[#00563f]">₹{{ number_format(\App\Models\MetalRate::getRate('gold', '22K')) }} <span class="text-xs font-normal text-[#556960]">/g</span></div>
                    <div class="text-[10px] text-emerald-800 font-bold">₹{{ number_format(\App\Models\MetalRate::getRate('gold', '22K') * 8) }} / Pavan</div>
                </div>
                <div class="p-3 rounded-xl bg-[#FAF7F2] border border-[#D8CEBC]">
                    <div class="text-[11px] text-[#556960] font-medium">18K Diamond Gold</div>
                    <div class="text-lg font-bold text-[#00563f]">₹{{ number_format(\App\Models\MetalRate::getRate('gold', '18K')) }} <span class="text-xs font-normal text-[#556960]">/g</span></div>
                    <div class="text-[10px] text-emerald-700 font-semibold">75.0% Purity</div>
                </div>
                <div class="p-3 rounded-xl bg-[#FAF7F2] border border-[#D8CEBC]">
                    <div class="text-[11px] text-[#556960] font-medium">Silver 999</div>
                    <div class="text-lg font-bold text-[#2d473e]">₹{{ number_format(\App\Models\MetalRate::getRate('silver', '999')) }} <span class="text-xs font-normal text-[#556960]">/g</span></div>
                    <div class="text-[10px] text-[#556960] font-semibold">Fine Silver</div>
                </div>
            </div>
        </div>

        <!-- Calculator Interactive Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Inputs & Options (Pearl Cream Card) -->
            <div class="lg:col-span-7 bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 shadow-xl border border-[#E8DFD1] space-y-6 text-[#00281e]">
                <!-- Step 1: Jewellery Category -->
                <div>
                    <label class="block text-xs font-bold text-[#00563f] uppercase tracking-wider mb-2">
                        1. Select Jewellery Category & Making Charge
                    </label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        @foreach($categories as $cat)
                            <button type="button" @click="selectCategory({{ $cat->id }})"
                                    :class="categoryId === {{ $cat->id }} ? 'bg-[#00563f] border-[#00563f] ring-2 ring-[#00563f] text-white font-bold shadow' : 'bg-[#FAF7F2] hover:bg-[#F5EFEB] border-[#D8CEBC] text-[#2d473e]'"
                                    class="p-3 rounded-xl border text-left transition-all flex flex-col justify-between">
                                <div class="flex items-center gap-1.5 mb-1">
                                    <i class="fa-solid {{ $cat->icon ?? 'fa-gem' }} text-xs" :class="categoryId === {{ $cat->id }} ? 'text-gold-300' : 'text-[#00563f]'"></i>
                                    <span class="text-xs truncate">{{ $cat->name }}</span>
                                </div>
                                <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded" :class="categoryId === {{ $cat->id }} ? 'bg-[#004734] text-gold-200' : 'text-[#00563f] bg-[#E8F3EE] border border-emerald-200'">
                                    {{ $cat->making_charge_label }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Step 2: Gold Purity -->
                <div>
                    <label class="block text-xs font-bold text-[#00563f] uppercase tracking-wider mb-2">
                        2. Select Gold Purity
                    </label>
                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                        <button type="button" @click="purity = '22K'; recalculate()"
                                :class="purity === '22K' ? 'bg-[#00563f] text-white font-bold border-[#00563f] shadow' : 'bg-[#FAF7F2] text-[#2d473e] border-[#D8CEBC] hover:bg-[#F5EFEB]'"
                                class="p-3 rounded-xl border text-center transition-all">
                            <div class="text-sm font-bold">22K</div>
                            <div class="text-[10px] opacity-90">BIS 916 (91.6%)</div>
                        </button>
                        <button type="button" @click="purity = '24K'; recalculate()"
                                :class="purity === '24K' ? 'bg-[#00563f] text-white font-bold border-[#00563f] shadow' : 'bg-[#FAF7F2] text-[#2d473e] border-[#D8CEBC] hover:bg-[#F5EFEB]'"
                                class="p-3 rounded-xl border text-center transition-all">
                            <div class="text-sm font-bold">24K</div>
                            <div class="text-[10px] opacity-90">Pure Gold (99.9%)</div>
                        </button>
                        <button type="button" @click="purity = '18K'; recalculate()"
                                :class="purity === '18K' ? 'bg-[#00563f] text-white font-bold border-[#00563f] shadow' : 'bg-[#FAF7F2] text-[#2d473e] border-[#D8CEBC] hover:bg-[#F5EFEB]'"
                                class="p-3 rounded-xl border text-center transition-all">
                            <div class="text-sm font-bold">18K</div>
                            <div class="text-[10px] opacity-90">Diamond (75.0%)</div>
                        </button>
                        <button type="button" @click="purity = '14K'; recalculate()"
                                :class="purity === '14K' ? 'bg-[#00563f] text-white font-bold border-[#00563f] shadow' : 'bg-[#FAF7F2] text-[#2d473e] border-[#D8CEBC] hover:bg-[#F5EFEB]'"
                                class="p-3 rounded-xl border text-center transition-all">
                            <div class="text-sm font-bold">14K</div>
                            <div class="text-[10px] opacity-90">Daily (58.5%)</div>
                        </button>
                    </div>
                </div>

                <!-- Step 3: Weight (Grams) Slider & Input -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="text-xs font-bold text-[#00563f] uppercase tracking-wider">
                            3. Gold Weight in Grams
                        </label>
                        <div class="flex items-center gap-1 text-sm font-bold text-[#00563f] bg-[#E8F3EE] px-3 py-1 rounded-full border border-emerald-200">
                            <span x-text="weight"></span>
                            <span>Grams</span>
                            <span class="text-[10px] font-normal text-[#556960] ml-1">(~<span x-text="(weight / 8).toFixed(2)"></span> Pavan)</span>
                        </div>
                    </div>

                    <!-- Slider -->
                    <input type="range" min="0.5" max="100" step="0.5" x-model.number="weight" @input="recalculate()" class="w-full h-2 bg-[#E8DFD1] rounded-lg appearance-none cursor-pointer accent-[#00563f]">

                    <!-- Direct Number Input + Quick Chips -->
                    <div class="flex flex-wrap items-center justify-between gap-2 mt-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-[#556960] font-medium">Custom Grams:</span>
                            <input type="number" step="0.01" min="0.1" max="1000" x-model.number="weight" @input="recalculate()" class="w-24 px-3 py-1.5 text-xs font-bold border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-lg focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                        </div>
                        <div class="flex flex-wrap gap-1">
                            <button type="button" @click="weight = 2; recalculate()" class="px-2.5 py-1 text-xs bg-[#FAF7F2] hover:bg-[#F5EFEB] rounded-lg font-medium text-[#004734] border border-[#D8CEBC]">2g</button>
                            <button type="button" @click="weight = 4; recalculate()" class="px-2.5 py-1 text-xs bg-[#FAF7F2] hover:bg-[#F5EFEB] rounded-lg font-medium text-[#004734] border border-[#D8CEBC]">4g</button>
                            <button type="button" @click="weight = 8; recalculate()" class="px-2.5 py-1 text-xs bg-[#00563f] hover:bg-[#004734] rounded-lg font-bold text-white shadow-sm">8g (1 Pavan)</button>
                            <button type="button" @click="weight = 16; recalculate()" class="px-2.5 py-1 text-xs bg-[#FAF7F2] hover:bg-[#F5EFEB] rounded-lg font-medium text-[#004734] border border-[#D8CEBC]">16g (2 Pavan)</button>
                            <button type="button" @click="weight = 32; recalculate()" class="px-2.5 py-1 text-xs bg-[#FAF7F2] hover:bg-[#F5EFEB] rounded-lg font-medium text-[#004734] border border-[#D8CEBC]">32g (4 Pavan)</button>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Optional Diamonds / Stones -->
                <div>
                    <label class="block text-xs font-bold text-[#00563f] uppercase tracking-wider mb-2">
                        4. Diamonds / Gemstones Cost (Optional)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-[#556960] font-bold text-xs">₹</span>
                        <input type="number" min="0" step="500" x-model.number="stoneCost" @input="recalculate()" placeholder="0.00" class="w-full pl-8 pr-4 py-2 text-xs border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                    </div>
                    <div class="text-[11px] text-[#556960] mt-1">If your item includes diamonds or rubies, enter the stone cost here.</div>
                </div>
            </div>

            <!-- Right: Live Detailed Breakdown Receipt (Royal Emerald Receipt Card) -->
            <div class="lg:col-span-5">
                <div class="bg-gradient-to-b from-[#004734] via-[#003829] to-[#00241b] rounded-3xl p-6 sm:p-8 text-white shadow-2xl border border-gold-500/40 sticky top-28">
                    <div class="flex items-center justify-between pb-4 border-b border-emerald_theme-700/60">
                        <div>
                            <div class="font-serif text-xl font-bold text-gold-300">Detailed Cost Estimate</div>
                            <div class="text-[11px] text-stone-300" x-text="categoryName + ' • ' + purity"></div>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-[#001711] text-gold-300 text-[10px] font-bold border border-gold-500/30">
                            LIVE CALC
                        </span>
                    </div>

                    <!-- Line items -->
                    <div class="py-5 space-y-3.5 text-xs">
                        <div class="flex justify-between items-center text-stone-300">
                            <div>
                                <span class="font-medium text-white">Pure Gold Cost</span>
                                <div class="text-[10px] text-stone-400"><span x-text="weight"></span>g @ ₹<span x-text="formatNumber(appliedRate)"></span> /g (<span x-text="purity"></span>)</div>
                            </div>
                            <span class="font-bold text-gold-300 text-sm" x-text="'₹' + formatNumber(goldValue)"></span>
                        </div>

                        <div class="flex justify-between items-center text-stone-300">
                            <div>
                                <span class="font-medium text-white">Making Charges</span>
                                <div class="text-[10px] text-gold-400" x-text="makingChargeLabel"></div>
                            </div>
                            <span class="font-bold text-gold-300 text-sm" x-text="'₹' + formatNumber(makingCharge)"></span>
                        </div>

                        <template x-if="stoneCost > 0">
                            <div class="flex justify-between items-center text-stone-300">
                                <div>
                                    <span class="font-medium text-white">Gemstones & Diamonds</span>
                                </div>
                                <span class="font-bold text-gold-300 text-sm" x-text="'₹' + formatNumber(stoneCost)"></span>
                            </div>
                        </template>

                        <div class="pt-2 border-t border-emerald_theme-700/60 flex justify-between text-stone-400">
                            <span>Subtotal:</span>
                            <span class="text-stone-200 font-semibold" x-text="'₹' + formatNumber(subtotal)"></span>
                        </div>

                        <div class="flex justify-between items-center text-stone-300">
                            <div>
                                <span class="font-medium text-white">Applicable GST</span>
                                <div class="text-[10px] text-stone-400">Standard 3% on Gold Jewellery</div>
                            </div>
                            <span class="font-bold text-gold-300 text-sm" x-text="'₹' + formatNumber(gst)"></span>
                        </div>

                        <!-- Grand Total -->
                        <div class="pt-4 border-t border-emerald_theme-700 flex justify-between items-end">
                            <div>
                                <div class="text-[10px] text-gold-400 uppercase tracking-widest font-semibold">Total Estimated Price</div>
                                <div class="text-[11px] text-stone-400">All Taxes & Hallmark Included</div>
                            </div>
                            <div class="font-serif text-3xl font-bold text-gold-300" x-text="'₹' + formatNumber(totalPrice)"></div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-6 pt-4 border-t border-emerald_theme-700/60 space-y-2.5">
                        <a :href="'https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '919876543210') }}?text=' + encodeURIComponent('Hi RC Jewellery, I calculated an estimate on your website for ' + categoryName + ' in ' + purity + ', Weight: ' + weight + 'g. Estimated Price: ₹' + formatNumber(totalPrice) + '. Please share available designs.')"
                           target="_blank" class="w-full flex items-center justify-center gap-2 py-3 bg-[#001c15] hover:bg-[#00241b] text-emerald-300 font-bold rounded-xl text-xs transition-colors border border-emerald_theme-700 shadow">
                            <i class="fa-brands fa-whatsapp text-sm text-emerald-400"></i>
                            <span>Inquire via WhatsApp with Quote</span>
                        </a>

                        <a :href="'{{ route('jewellery.products.index') }}?category=' + categorySlug" class="w-full flex items-center justify-center gap-2 py-3 bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-stone-950 font-bold rounded-xl text-xs transition-colors shadow">
                            <i class="fa-solid fa-gem text-xs"></i>
                            <span>Browse In-Stock <span x-text="categoryName"></span></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function jewelleryCalculator() {
        return {
            weight: {{ request('weight', 8) }},
            purity: '{{ request('purity', '22K') }}',
            categoryId: {{ request('category_id', $categories->first()?->id ?? 1) }},
            stoneCost: 0,
            rates: {
                '24K': {{ \App\Models\MetalRate::getRate('gold', '24K') }},
                '22K': {{ \App\Models\MetalRate::getRate('gold', '22K') }},
                '18K': {{ \App\Models\MetalRate::getRate('gold', '18K') }},
                '14K': {{ \App\Models\MetalRate::getRate('gold', '14K') }}
            },
            categories: {
                @foreach($categories as $cat)
                    {{ $cat->id }}: {
                        name: '{{ addslashes($cat->name) }}',
                        slug: '{{ $cat->slug }}',
                        type: '{{ $cat->making_charge_type }}',
                        value: {{ $cat->making_charge_value }},
                        label: '{{ addslashes($cat->making_charge_label) }}'
                    },
                @endforeach
            },
            categoryName: '',
            categorySlug: '',
            makingChargeLabel: '',
            appliedRate: 0,
            goldValue: 0,
            makingCharge: 0,
            subtotal: 0,
            gst: 0,
            totalPrice: 0,

            init() {
                this.selectCategory(this.categoryId);
            },

            selectCategory(id) {
                this.categoryId = id;
                const cat = this.categories[id];
                if (cat) {
                    this.categoryName = cat.name;
                    this.categorySlug = cat.slug;
                    this.makingChargeLabel = cat.label;
                }
                this.recalculate();
            },

            recalculate() {
                this.appliedRate = this.rates[this.purity] || 11420;
                this.goldValue = Math.round(this.weight * this.appliedRate);

                const cat = this.categories[this.categoryId];
                if (cat) {
                    if (cat.type === 'per_gram') {
                        this.makingCharge = Math.round(this.weight * cat.value);
                    } else if (cat.type === 'flat') {
                        this.makingCharge = Math.round(cat.value);
                    } else {
                        // percentage
                        this.makingCharge = Math.round((this.goldValue * cat.value) / 100);
                    }
                } else {
                    this.makingCharge = Math.round((this.goldValue * 12) / 100);
                }

                this.subtotal = this.goldValue + this.makingCharge + (this.stoneCost || 0);
                this.gst = Math.round((this.subtotal * 3) / 100);
                this.totalPrice = this.subtotal + this.gst;
            },

            formatNumber(num) {
                return Number(num).toLocaleString('en-IN');
            }
        }
    }
</script>
@endpush
