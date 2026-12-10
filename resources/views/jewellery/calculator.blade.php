@extends('layouts.jewellery')

@section('title', 'Live Gold Price & Making Charge Calculator - RC Jewellery')

@section('content')
<div class="py-10 sm:py-14 bg-[#FAF7F2] min-h-screen text-[#003829]" x-data="jewelleryCalculator()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Header -->
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="text-[11px] font-bold text-[#A68246] tracking-[0.22em] uppercase">
                Transparent Cost Estimator
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#003829] mt-1">
                Live Gold Price &amp; Making Charge Calculator
            </h1>
            <p class="text-[#4a5f54] text-xs sm:text-sm mt-2">
                Calculate the exact estimated price for any gold weight, purity, and making charge percentage (0%–35%) based on today's live bullion rates.
            </p>
        </div>

        <!-- Live Daily Rates Bar -->
        <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-[#EBE4D8] mb-8 text-[#003829]">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4 border-b border-[#EBE4D8] pb-3">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 animate-pulse"></span>
                    <span class="text-xs font-bold text-[#003829] uppercase tracking-wider">Kerala Bullion Official Rates (AKGSMA Live)</span>
                </div>
                <span class="text-[11px] text-[#003829] font-semibold bg-[#FAF7F2] px-3 py-1 rounded-full border border-[#EBE4D8]">
                    1 Pavan = 8 Grams: ₹{{ number_format(\App\Models\MetalRate::getRate('gold', '22K') * 8) }}
                </span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                <div class="p-3.5 rounded-xl bg-[#FAF7F2] border border-[#EBE4D8]">
                    <div class="text-[11px] text-[#4a5f54] font-medium">24K Pure Gold</div>
                    <div class="text-lg font-bold text-[#003829] mt-0.5">₹{{ number_format(\App\Models\MetalRate::getRate('gold', '24K')) }} <span class="text-xs font-normal text-[#5e7368]">/g</span></div>
                    <div class="text-[10px] text-[#A68246] font-semibold">99.9% Bullion</div>
                </div>
                <div class="p-3.5 rounded-xl bg-[#F7F1E8] border-2 border-[#00563f] shadow-sm">
                    <div class="text-[11px] text-[#003829] font-bold">22K Standard Gold</div>
                    <div class="text-lg font-black text-[#003829] mt-0.5">₹{{ number_format(\App\Models\MetalRate::getRate('gold', '22K')) }} <span class="text-xs font-normal text-[#5e7368]">/g</span></div>
                    <div class="text-[10px] text-[#00563f] font-bold">₹{{ number_format(\App\Models\MetalRate::getRate('gold', '22K') * 8) }} / Pavan</div>
                </div>
                <div class="p-3.5 rounded-xl bg-[#FAF7F2] border border-[#EBE4D8]">
                    <div class="text-[11px] text-[#4a5f54] font-medium">18K Diamond Gold</div>
                    <div class="text-lg font-bold text-[#003829] mt-0.5">₹{{ number_format(\App\Models\MetalRate::getRate('gold', '18K')) }} <span class="text-xs font-normal text-[#5e7368]">/g</span></div>
                    <div class="text-[10px] text-[#A68246] font-semibold">75.0% Purity</div>
                </div>
                <div class="p-3.5 rounded-xl bg-[#FAF7F2] border border-[#EBE4D8]">
                    <div class="text-[11px] text-[#4a5f54] font-medium">Silver 999</div>
                    <div class="text-lg font-bold text-[#003829] mt-0.5">₹{{ number_format(\App\Models\MetalRate::getRate('silver', '999')) }} <span class="text-xs font-normal text-[#5e7368]">/g</span></div>
                    <div class="text-[10px] text-[#5e7368] font-semibold">Fine Silver</div>
                </div>
            </div>
        </div>

        <!-- Calculator Interactive Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Left: Inputs & Sliders (7 Cols) -->
            <div class="lg:col-span-7 bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-[#EBE4D8] space-y-6 text-[#003829]">

                <!-- Step 1: Making Charge % Slider (0% - 35%) -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="text-xs font-bold text-[#003829] uppercase tracking-wider">
                            1. Select Making Charge (0% – 35%)
                        </label>
                        <div class="flex items-center gap-1.5 text-sm font-bold text-[#003829] bg-[#F7F1E8] px-3 py-1 rounded-full border border-[#EBE4D8]">
                            <span x-text="makingPercent + '%'"></span>
                            <span class="text-[10px] font-medium text-[#4a5f54]">Making Charge</span>
                        </div>
                    </div>

                    <input type="range" min="0" max="35" step="0.5" x-model.number="makingPercent" @input="recalculate()"
                           class="w-full h-2 bg-[#EBE4D8] rounded-lg appearance-none cursor-pointer accent-[#00563f]">

                    <div class="flex flex-wrap items-center justify-between gap-2 mt-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-[#4a5f54] font-medium">Custom %:</span>
                            <input type="number" step="0.5" min="0" max="35" x-model.number="makingPercent" @input="recalculate()"
                                   class="w-20 px-3 py-1.5 text-xs font-bold border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829] rounded-lg focus:bg-white focus:outline-none focus:border-[#A68246] text-center">
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="pct in [0, 5, 8, 10, 12, 15, 20, 25, 35]" :key="pct">
                                <button type="button" @click="makingPercent = pct; recalculate()"
                                        :class="makingPercent == pct ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] hover:bg-[#F3ECE2] text-[#003829] border-[#EBE4D8]'"
                                        class="px-2.5 py-1 text-xs rounded-lg border transition" x-text="pct + '%'"></button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Gold Purity -->
                <div class="pt-5 border-t border-[#EBE4D8]">
                    <label class="block text-xs font-bold text-[#003829] uppercase tracking-wider mb-2.5">
                        2. Select Gold Purity
                    </label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <button type="button" @click="purity = '22K'; recalculate()"
                                :class="purity === '22K' ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#003829] border-[#EBE4D8] hover:bg-[#F3ECE2]'"
                                class="p-3 rounded-xl border text-center transition-all">
                            <div class="text-sm font-bold">22K</div>
                            <div class="text-[10px] opacity-85">BIS 916 (91.6%)</div>
                        </button>
                        <button type="button" @click="purity = '24K'; recalculate()"
                                :class="purity === '24K' ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#003829] border-[#EBE4D8] hover:bg-[#F3ECE2]'"
                                class="p-3 rounded-xl border text-center transition-all">
                            <div class="text-sm font-bold">24K</div>
                            <div class="text-[10px] opacity-85">Pure Gold (99.9%)</div>
                        </button>
                        <button type="button" @click="purity = '18K'; recalculate()"
                                :class="purity === '18K' ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#003829] border-[#EBE4D8] hover:bg-[#F3ECE2]'"
                                class="p-3 rounded-xl border text-center transition-all">
                            <div class="text-sm font-bold">18K</div>
                            <div class="text-[10px] opacity-85">Diamond (75.0%)</div>
                        </button>
                        <button type="button" @click="purity = '14K'; recalculate()"
                                :class="purity === '14K' ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#003829] border-[#EBE4D8] hover:bg-[#F3ECE2]'"
                                class="p-3 rounded-xl border text-center transition-all">
                            <div class="text-sm font-bold">14K</div>
                            <div class="text-[10px] opacity-85">Daily (58.5%)</div>
                        </button>
                    </div>
                </div>

                <!-- Step 3: Weight (Grams) Slider & Input -->
                <div class="pt-5 border-t border-[#EBE4D8]">
                    <div class="flex justify-between items-center mb-2">
                        <label class="text-xs font-bold text-[#003829] uppercase tracking-wider">
                            3. Gold Weight in Grams
                        </label>
                        <div class="flex items-center gap-1 text-sm font-bold text-[#003829] bg-[#F7F1E8] px-3 py-1 rounded-full border border-[#EBE4D8]">
                            <span x-text="weight"></span>
                            <span>Grams</span>
                            <span class="text-[10px] font-normal text-[#4a5f54] ml-1">(~<span x-text="(weight / 8).toFixed(2)"></span> Pavan)</span>
                        </div>
                    </div>

                    <input type="range" min="0.5" max="100" step="0.5" x-model.number="weight" @input="recalculate()"
                           class="w-full h-2 bg-[#EBE4D8] rounded-lg appearance-none cursor-pointer accent-[#00563f]">

                    <div class="flex flex-wrap items-center justify-between gap-2 mt-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-[#4a5f54] font-medium">Custom Grams:</span>
                            <input type="number" step="0.01" min="0.1" max="1000" x-model.number="weight" @input="recalculate()"
                                   class="w-24 px-3 py-1.5 text-xs font-bold border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829] rounded-lg focus:bg-white focus:outline-none focus:border-[#A68246]">
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            <button type="button" @click="weight = 2; recalculate()" :class="weight == 2 ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] hover:bg-[#F3ECE2] text-[#003829] border-[#EBE4D8]'" class="px-2.5 py-1 text-xs rounded-lg border transition">2g</button>
                            <button type="button" @click="weight = 4; recalculate()" :class="weight == 4 ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] hover:bg-[#F3ECE2] text-[#003829] border-[#EBE4D8]'" class="px-2.5 py-1 text-xs rounded-lg border transition">4g</button>
                            <button type="button" @click="weight = 8; recalculate()" :class="weight == 8 ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#F7F1E8] hover:bg-[#EFE5D5] text-[#003829] border-[#DFD2BC] font-semibold'" class="px-2.5 py-1 text-xs rounded-lg border transition">8g (1 Pavan)</button>
                            <button type="button" @click="weight = 16; recalculate()" :class="weight == 16 ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] hover:bg-[#F3ECE2] text-[#003829] border-[#EBE4D8]'" class="px-2.5 py-1 text-xs rounded-lg border transition">16g (2 Pavan)</button>
                            <button type="button" @click="weight = 32; recalculate()" :class="weight == 32 ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] hover:bg-[#F3ECE2] text-[#003829] border-[#EBE4D8]'" class="px-2.5 py-1 text-xs rounded-lg border transition">32g (4 Pavan)</button>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Optional Diamonds / Stones -->
                <div class="pt-5 border-t border-[#EBE4D8]">
                    <label class="block text-xs font-bold text-[#003829] uppercase tracking-wider mb-2">
                        4. Diamonds / Gemstones Cost (Optional)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-2.5 text-[#5e7368] font-bold text-xs">₹</span>
                        <input type="number" min="0" step="500" x-model.number="stoneCost" @input="recalculate()" placeholder="0.00"
                               class="w-full pl-8 pr-4 py-2 text-xs border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829] rounded-xl focus:bg-white focus:outline-none focus:border-[#A68246]">
                    </div>
                    <div class="text-[11px] text-[#5e7368] mt-1.5">If your item includes diamonds or rubies, enter the stone cost here.</div>
                </div>
            </div>

            <!-- Right: Live Detailed Breakdown Receipt (Royal Emerald Green Card) -->
            <div class="lg:col-span-5">
                <div class="bg-[#002d21] rounded-2xl p-6 sm:p-8 text-white shadow-xl border border-[#0a5440] sticky top-24">
                    <div class="flex items-center justify-between pb-4 border-b border-[#0a5440]">
                        <div>
                            <div class="font-serif text-xl font-bold text-white">Detailed Cost Estimate</div>
                            <div class="text-[11px] text-[#C8A464] mt-0.5" x-text="purity + ' Gold • ' + makingPercent + '% Making Charge'"></div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-[#002118] text-[#C8A464] text-[10px] font-bold border border-[#0a5440]">
                            LIVE CALC
                        </span>
                    </div>

                    <!-- Line items -->
                    <div class="py-5 space-y-3.5 text-xs">
                        <div class="flex justify-between items-center text-[#D6CFC5]">
                            <div>
                                <span class="font-medium text-white">Pure Gold Cost</span>
                                <div class="text-[10px] text-[#A8A096]"><span x-text="weight"></span>g @ ₹<span x-text="formatNumber(appliedRate)"></span> /g (<span x-text="purity"></span>)</div>
                            </div>
                            <span class="font-bold text-[#C8A464] text-sm" x-text="'₹' + formatNumber(goldValue)"></span>
                        </div>

                        <div class="flex justify-between items-center text-[#D6CFC5]">
                            <div>
                                <span class="font-medium text-white">Making Charges</span>
                                <div class="text-[10px] text-[#C8A464]" x-text="makingPercent + '% of Gold Value'"></div>
                            </div>
                            <span class="font-bold text-[#C8A464] text-sm" x-text="'₹' + formatNumber(makingCharge)"></span>
                        </div>

                        <template x-if="stoneCost > 0">
                            <div class="flex justify-between items-center text-[#D6CFC5]">
                                <div>
                                    <span class="font-medium text-white">Gemstones &amp; Diamonds</span>
                                </div>
                                <span class="font-bold text-[#C8A464] text-sm" x-text="'₹' + formatNumber(stoneCost)"></span>
                            </div>
                        </template>

                        <div class="pt-2.5 border-t border-[#0a5440] flex justify-between text-[#A8A096]">
                            <span>Subtotal</span>
                            <span class="text-white font-semibold" x-text="'₹' + formatNumber(subtotal)"></span>
                        </div>

                        <div class="flex justify-between items-center text-[#D6CFC5]">
                            <div>
                                <span class="font-medium text-white">Applicable GST</span>
                                <div class="text-[10px] text-[#A8A096]">Standard 3% on Gold Jewellery</div>
                            </div>
                            <span class="font-bold text-[#C8A464] text-sm" x-text="'₹' + formatNumber(gst)"></span>
                        </div>

                        <!-- Grand Total -->
                        <div class="pt-4 border-t border-[#0a5440] flex justify-between items-end">
                            <div>
                                <div class="text-[10px] text-[#C8A464] uppercase tracking-widest font-semibold">Total Estimated Price</div>
                                <div class="text-[11px] text-[#B8B0A6]">All Taxes &amp; Hallmark Included</div>
                            </div>
                            <div class="font-serif text-3xl font-bold text-white" x-text="'₹' + formatNumber(totalPrice)"></div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-4 pt-4 border-t border-[#0a5440] space-y-2.5">
                        <a :href="'https://wa.me/{{ \App\Services\WhatsAppNotificationService::resolveTargetNumber() }}?text=' + encodeURIComponent('Hi RC Jewellery, I calculated an estimate on your website for ' + purity + ' Gold, Weight: ' + weight + 'g, Making Charge: ' + makingPercent + '%. Estimated Price: ₹' + formatNumber(totalPrice) + '. Please share available designs.')"
                           target="_blank" class="w-full flex items-center justify-center gap-2 py-3 bg-[#002118] hover:bg-[#003829] text-white font-semibold rounded-xl text-xs transition-colors border border-[#0a5440]">
                            <i class="fa-brands fa-whatsapp text-sm text-[#25D366]"></i>
                            <span>Inquire via WhatsApp with Quote</span>
                        </a>

                        <a href="{{ route('jewellery.products.index') }}" class="w-full flex items-center justify-center gap-2 py-3 bg-[#C8A464] hover:bg-[#b59152] text-[#002d21] font-bold rounded-xl text-xs transition-colors shadow-sm">
                            <i class="fa-solid fa-gem text-xs"></i>
                            <span>Browse In-Stock Jewellery</span>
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
            makingPercent: {{ (float) request('making_percent', 10) }},
            stoneCost: 0,
            rates: {
                '24K': {{ \App\Models\MetalRate::getRate('gold', '24K') }},
                '22K': {{ \App\Models\MetalRate::getRate('gold', '22K') }},
                '18K': {{ \App\Models\MetalRate::getRate('gold', '18K') }},
                '14K': {{ \App\Models\MetalRate::getRate('gold', '14K') }}
            },
            appliedRate: 0,
            goldValue: 0,
            makingCharge: 0,
            subtotal: 0,
            gst: 0,
            totalPrice: 0,

            init() {
                this.recalculate();
            },

            recalculate() {
                const pct = Math.max(0, Math.min(35, parseFloat(this.makingPercent) || 0));
                this.makingPercent = pct;

                this.appliedRate = this.rates[this.purity] || 11420;
                this.goldValue = Math.round((parseFloat(this.weight) || 0) * this.appliedRate);
                this.makingCharge = Math.round((this.goldValue * pct) / 100);

                this.subtotal = this.goldValue + this.makingCharge + (parseFloat(this.stoneCost) || 0);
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
