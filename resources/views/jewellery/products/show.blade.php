@extends('layouts.jewellery')

@section('title', $item->name . ' - ' . $item->purity . ' Gold Jewellery - RC Jewellery')

@section('content')
<div class="py-10 bg-[#FAF7F2] min-h-screen text-[#00281e]" x-data="{ inquiryModal: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs text-[#556960] mb-6">
            <a href="{{ route('jewellery.home') }}" class="hover:text-[#00563f]">Home</a>
            <span>/</span>
            <a href="{{ route('jewellery.products.index') }}" class="hover:text-[#00563f]">Jewellery</a>
            <span>/</span>
            <a href="{{ route('jewellery.products.index', ['category' => $item->category?->slug]) }}" class="hover:text-[#00563f]">{{ $item->category?->name }}</a>
            <span>/</span>
            <span class="text-[#00563f] font-semibold truncate">{{ $item->name }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <!-- Left: Product Image & Badges (5 cols) -->
            <div class="lg:col-span-5 space-y-4">
                <div class="bg-[#FFFDF9] rounded-3xl overflow-hidden border border-[#E8DFD1] shadow-xl relative">
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-96 sm:h-[480px] object-cover">

                    <!-- Purity Badge -->
                    <div class="absolute top-4 left-4 bg-[#00241b]/85 backdrop-blur-sm text-gold-300 text-xs font-bold px-3 py-1.5 rounded-full border border-gold-500/40 shadow">
                        <i class="fa-solid fa-stamp text-gold-400 mr-1.5"></i>{{ $item->purity }} BIS Hallmarked
                    </div>

                    @if($item->hallmark_certified)
                        <div class="absolute top-4 right-4 bg-[#00241b]/85 backdrop-blur-sm text-emerald-300 text-xs font-semibold px-3 py-1 rounded-full border border-emerald-400/40 shadow flex items-center gap-1.5">
                            <i class="fa-solid fa-shield-check text-emerald-400"></i> HUID: {{ $item->huid_code ?? 'BIS916' }}
                        </div>
                    @endif
                </div>

                <!-- Trust Points -->
                <div class="grid grid-cols-3 gap-2 text-center text-[11px] text-[#556960]">
                    <div class="p-3 bg-[#FFFDF9] rounded-xl border border-[#E8DFD1] shadow-sm">
                        <i class="fa-solid fa-truck-fast text-[#00563f] mb-1 text-sm"></i>
                        <div class="font-bold text-[#00281e]">Insured Shipping</div>
                        <div class="text-[10px] text-[#556960]">100% Safe Delivery</div>
                    </div>
                    <div class="p-3 bg-[#FFFDF9] rounded-xl border border-[#E8DFD1] shadow-sm">
                        <i class="fa-solid fa-rotate text-[#00563f] mb-1 text-sm"></i>
                        <div class="font-bold text-[#00281e]">Lifetime Exchange</div>
                        <div class="text-[10px] text-[#556960]">At Current Gold Rate</div>
                    </div>
                    <div class="p-3 bg-[#FFFDF9] rounded-xl border border-[#E8DFD1] shadow-sm">
                        <i class="fa-solid fa-certificate text-[#00563f] mb-1 text-sm"></i>
                        <div class="font-bold text-[#00281e]">100% Certified</div>
                        <div class="text-[10px] text-[#556960]">Govt. Hallmarked</div>
                    </div>
                </div>
            </div>

            <!-- Right: Product Info & Transparent Price Breakdown (7 cols) -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Title & Meta (Pearl Cream Card) -->
                <div class="bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 shadow-xl border border-[#E8DFD1] text-[#00281e]">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <div class="inline-flex items-center gap-2 text-xs font-bold text-[#00563f] tracking-wider uppercase">
                            <span>{{ $item->category?->name }}</span>
                            <span>•</span>
                            <span>{{ ucfirst($item->gender) }}</span>
                            @if($item->occasion)
                                <span>•</span>
                                <span>{{ $item->occasion }}</span>
                            @endif
                        </div>
                        <span class="text-xs font-mono text-[#556960]">SKU: {{ $item->sku }}</span>
                    </div>

                    <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#00281e] leading-snug">
                        {{ $item->name }}
                    </h1>

                    <!-- Live Price Banner (Royal Emerald Accent) -->
                    <div class="mt-4 p-4 rounded-2xl bg-gradient-to-r from-[#004734] via-[#003829] to-[#00241b] border border-gold-500/40 flex flex-wrap items-center justify-between gap-3 text-white shadow-lg">
                        <div>
                            <div class="text-xs text-stone-300">
                                Total Estimated Price (Incl. 3% GST):
                            </div>
                            <div class="font-serif text-3xl sm:text-4xl font-bold text-gold-300 mt-0.5">
                                {{ $priceBreakdown['formatted_final_price'] }}
                            </div>
                        </div>
                        <div class="text-right text-[11px] text-stone-300">
                            <div>Calculated at today's rate:</div>
                            <div class="font-bold text-gold-300 text-xs">₹{{ number_format($priceBreakdown['rate_per_gram']) }} / gram ({{ $item->purity }})</div>
                        </div>
                    </div>

                    <!-- TRANSPARENT PRICE BREAKDOWN TABLE -->
                    <div class="mt-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-[#00563f] uppercase tracking-wider">
                                <i class="fa-solid fa-receipt text-[#00563f] mr-1.5"></i>
                                Transparent Price Breakdown
                            </span>
                            <span class="text-[11px] text-[#556960]">Zero Hidden Charges</span>
                        </div>

                        <div class="border border-[#E8DFD1] rounded-2xl overflow-hidden divide-y divide-[#E8DFD1] text-xs">
                            <!-- 0a. Total Weight -->
                            <div class="p-3.5 bg-[#FFFDF9] flex items-center justify-between">
                                <span class="font-semibold text-[#00281e]">Total Weight</span>
                                <span class="font-bold text-[#00281e] text-sm">{{ number_format($item->gross_weight, 3) }} g</span>
                            </div>

                            <!-- 0b. Stone Weight -->
                            <div class="p-3.5 bg-[#FFFDF9] flex items-center justify-between">
                                <span class="font-semibold text-[#00281e]">Stone Weight</span>
                                <span class="font-bold text-[#00281e] text-sm">{{ number_format($item->stone_weight, 3) }} g</span>
                            </div>

                            <!-- 1. Gold Component -->
                            <div class="p-3.5 bg-[#FAF7F2] flex items-center justify-between">
                                <div>
                                    <span class="font-semibold text-[#00281e]">Gold Value</span>
                                    <div class="text-[11px] text-[#556960]">
                                        Net Gold: <strong class="text-[#00281e]">{{ number_format($item->net_gold_weight, 3) }}g</strong> × ₹{{ number_format($priceBreakdown['rate_per_gram']) }} /g ({{ $item->purity }} Purity)
                                    </div>
                                </div>
                                <span class="font-bold text-[#00281e] text-sm">{{ $priceBreakdown['formatted_gold_amount'] }}</span>
                            </div>

                            <!-- 2. Making Charges -->
                            <div class="p-3.5 bg-[#FFFDF9] flex items-center justify-between">
                                <div>
                                    <span class="font-semibold text-[#00281e]">Making Charges (Craftsmanship)</span>
                                    <div class="text-[11px] text-[#00563f]">
                                        Category: {{ $item->category?->name }} ({{ $item->effective_making_charge_label }})
                                    </div>
                                </div>
                                <span class="font-bold text-[#00563f] text-sm">{{ $priceBreakdown['formatted_making_charge'] }}</span>
                            </div>

                            <!-- 3. Stones / Gemstones (if any) -->
                            @if($priceBreakdown['stone_amount'] > 0)
                                <div class="p-3.5 bg-[#FAF7F2] flex items-center justify-between">
                                <div>
                                    <span class="font-semibold text-[#00281e]">Stones & Diamonds</span>
                                    <div class="text-[11px] text-[#556960]">{{ $item->stone_description ?? 'Natural certified gems' }}</div>
                                </div>
                                <span class="font-bold text-[#00281e] text-sm">₹{{ number_format($priceBreakdown['stone_amount'], 2) }}</span>
                            </div>
                            @endif

                            <!-- 4. Subtotal -->
                            <div class="p-3.5 bg-[#FFFDF9] flex items-center justify-between text-[#556960]">
                                <span>Subtotal</span>
                                <span class="font-semibold text-[#00281e]">₹{{ number_format($priceBreakdown['subtotal'], 2) }}</span>
                            </div>

                            <!-- 5. Tax (GST 3%) -->
                            <div class="p-3.5 bg-[#FAF7F2] flex items-center justify-between">
                                <div>
                                    <span class="font-semibold text-[#00281e]">GST (Goods & Services Tax)</span>
                                    <div class="text-[11px] text-[#556960]">Government mandatory 3% on Gold Jewellery</div>
                                </div>
                                <span class="font-bold text-[#00563f] text-sm">{{ $priceBreakdown['formatted_tax_amount'] }}</span>
                            </div>

                            <!-- Grand Total Footer -->
                            <div class="p-4 bg-[#E8F3EE] flex items-center justify-between font-bold border-t border-emerald-300">
                                <span class="text-[#00281e] uppercase tracking-wider">Final Total Payable</span>
                                <span class="font-serif text-xl text-[#00563f]">{{ $priceBreakdown['formatted_final_price'] }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- WEIGHT & PRODUCT SPECIFICATIONS -->
                    <div class="mt-6 pt-6 border-t border-[#E8DFD1]">
                        <span class="text-xs font-bold text-[#00563f] uppercase tracking-wider block mb-3">
                            Specifications & Hallmark
                        </span>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                            <div class="p-3 rounded-xl bg-[#FAF7F2] border border-[#D8CEBC]">
                                <div class="text-[#556960] text-[10px]">Gross Weight</div>
                                <div class="font-bold text-[#00281e]">{{ number_format($item->gross_weight, 3) }} g</div>
                            </div>
                            <div class="p-3 rounded-xl bg-[#FAF7F2] border border-[#D8CEBC]">
                                <div class="text-[#556960] text-[10px]">Stone Weight</div>
                                <div class="font-bold text-[#00281e]">{{ number_format($item->stone_weight, 3) }} g</div>
                            </div>
                            <div class="p-3 rounded-xl bg-[#E8F3EE] border-2 border-[#00563f]">
                                <div class="text-[#00563f] text-[10px] font-semibold">Net Gold Weight</div>
                                <div class="font-bold text-[#00563f] text-sm">{{ number_format($item->net_gold_weight, 3) }} g</div>
                            </div>
                            <div class="p-3 rounded-xl bg-[#FAF7F2] border border-[#D8CEBC]">
                                <div class="text-[#556960] text-[10px]">Purity Standard</div>
                                <div class="font-bold text-[#00281e]">{{ $item->purity }} (BIS 916)</div>
                            </div>
                        </div>

                        @if($item->size)
                            <div class="mt-3 text-xs text-[#556960]">
                                <strong>Size / Dimension:</strong> {{ $item->size }}
                            </div>
                        @endif

                        @if($item->description)
                            <div class="mt-4 text-xs text-[#4a5f54] leading-relaxed border-t border-[#E8DFD1] pt-3">
                                {{ $item->description }}
                            </div>
                        @endif
                    </div>

                    <!-- EXCHANGE OLD GOLD & ACTION BUTTONS -->
                    <div class="mt-8 pt-6 border-t border-[#E8DFD1] space-y-4"
                         x-data="{
                             exchangeOldGold: false,
                             exchangeTouch: 91.6,
                             exchangeWeight: 4.0,
                             exchangeDeduction: 0.0,
                             oldGoldRate: {{ (float) \App\Models\MetalRate::getOldGoldBuyingRate24k() }},
                             meltingLossPercent: {{ (float) \App\Models\Setting::get('old_gold_melting_loss_percent', '1.0') }},
                             productPrice: {{ (float) $priceBreakdown['final_price'] }},
                             get meltingLossGrams() {
                                 const net = Math.max(0, (parseFloat(this.exchangeWeight) || 0) - (parseFloat(this.exchangeDeduction) || 0));
                                 return net * ((parseFloat(this.exchangeTouch) || 0) / 100) * (this.meltingLossPercent / 100);
                             },
                             get exchangeCredit() {
                                 if (!this.exchangeOldGold) return 0;
                                 const net = Math.max(0, (parseFloat(this.exchangeWeight) || 0) - (parseFloat(this.exchangeDeduction) || 0));
                                 const fine = net * ((parseFloat(this.exchangeTouch) || 0) / 100) * ((100 - this.meltingLossPercent) / 100);
                                 return Math.round(fine * this.oldGoldRate);
                             },
                             get balanceAmount() {
                                 return Math.max(0, Math.round(this.productPrice - this.exchangeCredit));
                             },
                             get excessCredit() {
                                 return Math.max(0, Math.round(this.exchangeCredit - this.productPrice));
                             }
                         }">

                        <!-- Optional Old Gold Exchange Calculator -->
                        <div class="p-4 rounded-2xl bg-[#FAF7F2] border border-[#E8DFD1] space-y-3 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-scale-balanced text-[#00563f]"></i>
                                    <div>
                                        <div class="font-bold text-[#00281e]">Exchange Old Gold</div>
                                        <div class="text-[10px] text-[#556960]">Rate: ₹{{ number_format(\App\Models\MetalRate::getOldGoldBuyingRate24k()) }}/g • Instant balance recalculation</div>
                                    </div>
                                </div>
                                <label class="inline-flex items-center gap-2 cursor-pointer px-3 py-1.5 rounded-xl bg-white border border-[#D8CEBC] font-bold text-[#00281e]">
                                    <input type="checkbox" x-model="exchangeOldGold" class="accent-[#00563f] rounded">
                                    <span>Exchange</span>
                                </label>
                            </div>

                            <div x-show="exchangeOldGold" x-cloak x-transition class="space-y-3 pt-2 border-t border-[#E8DFD1]">
                                <div>
                                    <label class="block font-semibold text-[#2d473e] mb-1.5">Old Gold Touch / Purity</label>
                                    <div class="grid grid-cols-5 gap-1.5">
                                        <button type="button" @click="exchangeTouch = 99.9" :class="exchangeTouch == 99.9 ? 'bg-[#00563f] text-white font-bold border-[#00563f]' : 'bg-white text-[#00281e] border-[#D8CEBC]'" class="py-1.5 px-1 rounded-lg border text-center text-[11px] transition">99.9</button>
                                        <button type="button" @click="exchangeTouch = 99.5" :class="exchangeTouch == 99.5 ? 'bg-[#00563f] text-white font-bold border-[#00563f]' : 'bg-white text-[#00281e] border-[#D8CEBC]'" class="py-1.5 px-1 rounded-lg border text-center text-[11px] transition">99.5</button>
                                        <button type="button" @click="exchangeTouch = 91.6" :class="exchangeTouch == 91.6 ? 'bg-[#00563f] text-white font-bold border-[#00563f]' : 'bg-white text-[#00281e] border-[#D8CEBC]'" class="py-1.5 px-1 rounded-lg border text-center text-[11px] transition">92</button>
                                        <button type="button" @click="exchangeTouch = 85.0" :class="exchangeTouch == 85.0 ? 'bg-[#00563f] text-white font-bold border-[#00563f]' : 'bg-white text-[#00281e] border-[#D8CEBC]'" class="py-1.5 px-1 rounded-lg border text-center text-[11px] transition">85</button>
                                        <button type="button" @click="exchangeTouch = 75.0" :class="exchangeTouch == 75.0 ? 'bg-[#00563f] text-white font-bold border-[#00563f]' : 'bg-white text-[#00281e] border-[#D8CEBC]'" class="py-1.5 px-1 rounded-lg border text-center text-[11px] transition">75</button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block font-semibold text-[#2d473e] mb-1">Gross Weight (g)</label>
                                        <input type="number" step="0.01" min="0.1" max="1000" x-model.number="exchangeWeight" class="w-full px-3 py-2 rounded-xl border border-[#D8CEBC] bg-white font-bold text-[#00281e]">
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-[#2d473e] mb-1">Stone Deduction (g)</label>
                                        <input type="number" step="0.01" min="0" max="500" x-model.number="exchangeDeduction" class="w-full px-3 py-2 rounded-xl border border-[#D8CEBC] bg-white font-bold text-[#00281e]">
                                    </div>
                                </div>

                                <div class="p-3 rounded-xl bg-white border border-[#E8DFD1] space-y-1.5">
                                    <div class="flex justify-between text-[#556960]">
                                        <span>Product Total:</span>
                                        <span class="font-semibold text-[#00281e]" x-text="'₹' + Math.round(productPrice).toLocaleString('en-IN')"></span>
                                    </div>
                                    <div class="flex justify-between text-[#556960]">
                                        <span>Melting Loss (<span x-text="meltingLossPercent.toFixed(1)"></span>%):</span>
                                        <span class="font-semibold text-amber-700" x-text="'- ' + meltingLossGrams.toFixed(3) + ' g'"></span>
                                    </div>
                                    <div class="flex justify-between text-emerald-700 font-semibold">
                                        <span>Old Gold Exchange Value:</span>
                                        <span x-text="'- ₹' + exchangeCredit.toLocaleString('en-IN')"></span>
                                    </div>
                                    <div class="pt-1.5 border-t border-[#E8DFD1] flex justify-between items-baseline font-bold">
                                        <span class="text-[#00281e] uppercase tracking-wider text-[11px]">Balance Amount to Pay:</span>
                                        <span class="font-serif text-lg text-[#00563f]" x-text="'₹' + balanceAmount.toLocaleString('en-IN')"></span>
                                    </div>
                                    <div x-show="excessCredit > 0" class="text-[11px] text-amber-700 font-semibold">
                                        Excess Old Gold Balance Credit: ₹<span x-text="excessCredit.toLocaleString('en-IN')"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <!-- Add to Bag -->
                            <form action="{{ route('jewellery.cart.add') }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="jewellery_item_id" value="{{ $item->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <input type="hidden" name="exchange_old_gold" :value="exchangeOldGold ? 1 : 0">
                                <input type="hidden" name="exchange_touch_purity" :value="exchangeTouch" :disabled="!exchangeOldGold">
                                <input type="hidden" name="exchange_gold_weight" :value="exchangeWeight" :disabled="!exchangeOldGold">
                                <input type="hidden" name="exchange_deduction_weight" :value="exchangeDeduction" :disabled="!exchangeOldGold">
                                <button type="submit" class="w-full py-3.5 px-6 bg-[#FAF7F2] hover:bg-[#E8DFD1] text-[#004734] font-bold rounded-2xl border border-[#D8CEBC] transition-all shadow-sm text-xs uppercase tracking-wider flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-bag-shopping text-sm text-[#00563f]"></i>
                                    <span>Add to Shopping Bag</span>
                                </button>
                            </form>

                            <!-- Buy Now -->
                            <form action="{{ route('jewellery.cart.add') }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="jewellery_item_id" value="{{ $item->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <input type="hidden" name="buy_now" value="1">
                                <input type="hidden" name="exchange_old_gold" :value="exchangeOldGold ? 1 : 0">
                                <input type="hidden" name="exchange_touch_purity" :value="exchangeTouch" :disabled="!exchangeOldGold">
                                <input type="hidden" name="exchange_gold_weight" :value="exchangeWeight" :disabled="!exchangeOldGold">
                                <input type="hidden" name="exchange_deduction_weight" :value="exchangeDeduction" :disabled="!exchangeOldGold">
                                <button type="submit" class="w-full py-3.5 px-6 bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-stone-950 font-bold rounded-2xl transition-all shadow-lg text-xs uppercase tracking-wider flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-bolt text-sm"></i>
                                    <span x-text="exchangeOldGold ? 'Checkout (Balance ₹' + balanceAmount.toLocaleString('en-IN') + ')' : 'Instant Checkout'">Instant Checkout</span>
                                </button>
                            </form>
                        </div>

                        <!-- Secondary actions -->
                        <div class="flex flex-col sm:flex-row gap-3 pt-2">
                            @php
                                $waMsg = "Hello RC Jewellery! I am interested in purchasing:\nItem: {$item->name}\nSKU: {$item->sku}\nPurity: {$item->purity}\nNet Weight: {$item->net_gold_weight}g\nToday's Calculated Price: {$priceBreakdown['formatted_final_price']}\nPlease guide me on availability.";
                            @endphp
                            <a href="https://wa.me/{{ \App\Services\WhatsAppNotificationService::resolveTargetNumber($item->collaborator_id) }}?text={{ urlencode($waMsg) }}" target="_blank"
                               class="flex-1 py-3 px-4 bg-[#00563f] hover:bg-[#004734] text-white font-semibold rounded-2xl text-xs flex items-center justify-center gap-2 transition-colors shadow">
                                <i class="fa-brands fa-whatsapp text-emerald-300 text-base"></i>
                                <span>Inquire on WhatsApp with Quote</span>
                            </a>

                            <button type="button" @click="inquiryModal = true"
                                    class="py-3 px-4 bg-[#FAF7F2] hover:bg-[#E8DFD1] text-[#004734] border border-[#D8CEBC] font-semibold rounded-2xl text-xs transition-colors">
                                <i class="fa-solid fa-pencil mr-1 text-[#00563f]"></i> Request Custom Size / Design
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RELATED ITEMS -->
        @if($relatedItems->count() > 0)
            <div class="mt-16">
                <div class="mb-6">
                    <span class="text-xs font-bold text-[#00563f] tracking-widest uppercase">More From {{ $item->category?->name }}</span>
                    <h2 class="font-serif text-2xl font-bold text-[#00281e] mt-1">You May Also Like</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedItems as $rel)
                        @php $rCalc = $rel->price_breakdown; @endphp
                        <div class="bg-[#FFFDF9] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-[#E8DFD1] hover:border-[#00563f]/60 transition-all flex flex-col group luxury-card">
                            <div class="relative h-48 bg-[#F5EFEB] overflow-hidden">
                                <a href="{{ route('jewellery.products.show', $rel->slug) }}">
                                    <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-106 transition-transform">
                                </a>
                                <div class="absolute top-2 left-2 bg-[#00241b]/80 text-gold-300 text-[10px] font-bold px-2 py-0.5 rounded-full border border-gold-500/40">
                                    {{ $rel->purity }}
                                </div>
                            </div>
                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <div>
                                    <h4 class="font-serif font-bold text-sm text-[#00281e] line-clamp-1 group-hover:text-[#00563f]">
                                        <a href="{{ route('jewellery.products.show', $rel->slug) }}">{{ $rel->name }}</a>
                                    </h4>
                                    <div class="text-[11px] text-[#556960] mt-0.5">Net: {{ number_format($rel->net_gold_weight, 2) }}g</div>
                                </div>
                                <div class="mt-3 pt-2 border-t border-[#E8DFD1] flex items-center justify-between">
                                    <span class="font-serif font-bold text-base text-[#00563f]">{{ $rCalc['formatted_final_price'] }}</span>
                                    <a href="{{ route('jewellery.products.show', $rel->slug) }}" class="text-xs text-[#00563f] font-semibold hover:underline">View</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- CUSTOM DESIGN / INQUIRY MODAL (Pearl Cream Modal) -->
    <div x-show="inquiryModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="inquiryModal = false" class="bg-[#FFFDF9] rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-[#E8DFD1] relative text-[#00281e]">
            <button @click="inquiryModal = false" class="absolute top-5 right-5 text-stone-400 hover:text-[#00281e]">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>

            <div class="mb-4">
                <span class="text-[10px] font-bold text-[#00563f] uppercase tracking-wider">Bespoke Jewellery Concierge</span>
                <h3 class="font-serif text-xl font-bold text-[#00281e] mt-1">Request Custom Design / Sizing</h3>
                <p class="text-xs text-[#556960] mt-1">Inquiring for: <strong class="text-[#00563f]">{{ $item->name }}</strong> (SKU: {{ $item->sku }})</p>
            </div>

            <form action="{{ route('jewellery.inquiry.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <input type="hidden" name="jewellery_item_id" value="{{ $item->id }}">
                <input type="hidden" name="inquiry_type" value="custom_design">

                <div>
                    <label class="block font-semibold text-[#2d473e] mb-1">Your Full Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Ananya Roy" class="w-full px-3 py-2 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">Phone / WhatsApp *</label>
                        <input type="text" name="phone" required placeholder="+91 98765 43210" class="w-full px-3 py-2 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">Email Address</label>
                        <input type="email" name="email" placeholder="name@domain.com" class="w-full px-3 py-2 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">Target Weight (g)</label>
                        <input type="number" step="0.1" name="desired_weight" value="{{ $item->net_gold_weight }}" class="w-full px-3 py-2 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">Preferred Purity</label>
                        <select name="preferred_purity" class="w-full px-3 py-2 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                            <option value="22K" {{ $item->purity === '22K' ? 'selected' : '' }}>22K BIS 916</option>
                            <option value="18K" {{ $item->purity === '18K' ? 'selected' : '' }}>18K Diamond</option>
                            <option value="24K" {{ $item->purity === '24K' ? 'selected' : '' }}>24K Pure</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-[#2d473e] mb-1">Custom Request / Sizing Details</label>
                    <textarea name="message" rows="3" placeholder="Specify ring size, bangle diameter, chain length, or engraving..." class="w-full px-3 py-2 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]"></textarea>
                </div>

                <button type="submit" class="w-full py-3 bg-gradient-to-r from-[#00563f] to-[#004734] hover:from-[#004734] hover:to-[#003326] text-white font-bold rounded-xl transition-colors shadow">
                    Submit Inquiry to Concierge
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
