@extends('layouts.jewellery')

@section('title', 'Your Jewellery Shopping Bag - RC Jewellery')

@section('content')
<div class="py-12 bg-[#FAF7F2] min-h-screen text-[#00281e]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-serif text-3xl font-bold text-[#00281e] mb-8">
            Your Jewellery Shopping Bag
        </h1>

        @if(count($cartItems) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Cart Items Table (8 cols - Pearl Cream Card) -->
                <div class="lg:col-span-8 bg-[#FFFDF9] rounded-3xl p-6 shadow-xl border border-[#E8DFD1] text-[#00281e]">
                    <div class="divide-y divide-[#E8DFD1]">
                        @foreach($cartItems as $c)
                            @php
                                $item = $c['item'];
                                $calc = $c['calculation'];
                                $qty = $c['quantity'];
                            @endphp
                            <div class="py-6 first:pt-0 last:pb-0 flex flex-col sm:flex-row gap-5 items-start">
                                <!-- Thumbnail -->
                                <div class="w-24 h-24 rounded-2xl bg-[#FAF7F2] overflow-hidden flex-shrink-0 border border-[#D8CEBC]">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                </div>

                                <!-- Item Details -->
                                <div class="flex-1 space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] font-bold text-[#00563f] uppercase tracking-wider">{{ $item->category?->name }}</span>
                                        <span class="text-stone-300">•</span>
                                        <span class="text-[10px] font-semibold text-[#00563f] bg-[#E8F3EE] border border-emerald-300 px-2 py-0.5 rounded">{{ $item->purity }} BIS</span>
                                    </div>
                                    <h3 class="font-serif font-bold text-base text-[#00281e]">
                                        <a href="{{ route('jewellery.products.show', $item->slug) }}" class="hover:text-[#00563f]">
                                            {{ $item->name }}
                                        </a>
                                    </h3>
                                    <div class="text-[11px] text-[#556960] font-mono">SKU: {{ $item->sku }}</div>

                                    <!-- Breakdown Details -->
                                    <div class="mt-2 text-xs text-[#556960] grid grid-cols-2 sm:grid-cols-3 gap-2 bg-[#FAF7F2] p-2 rounded-xl border border-[#E8DFD1]">
                                        <div>
                                            <span class="text-[#556960] text-[10px]">Net Weight:</span>
                                            <div class="font-semibold text-[#00281e]">{{ number_format($item->net_gold_weight, 3) }}g</div>
                                        </div>
                                        <div>
                                            <span class="text-[#556960] text-[10px]">Rate Applied:</span>
                                            <div class="font-semibold text-[#00563f]">₹{{ number_format($calc['rate_per_gram']) }} /g</div>
                                        </div>
                                        <div>
                                            <span class="text-[#556960] text-[10px]">Making Charge:</span>
                                            <div class="font-semibold text-[#00563f]">{{ $item->effective_making_charge_label }} (₹{{ number_format($calc['making_charge_amount']) }})</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Price & Controls -->
                                <div class="sm:text-right flex sm:flex-col justify-between items-end w-full sm:w-auto gap-4">
                                    <div>
                                        <div class="text-[10px] text-[#556960]">Total per unit:</div>
                                        <div class="font-serif font-bold text-lg text-[#00563f]">
                                            ₹{{ number_format($calc['final_price']) }}
                                        </div>
                                        @if($qty > 1)
                                            <div class="text-[11px] font-semibold text-[#004734]">
                                                Line: ₹{{ number_format($c['line_total']) }}
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Quantity form & Delete -->
                                    <div class="flex items-center gap-3">
                                        <form action="{{ route('jewellery.cart.update') }}" method="POST" class="flex items-center gap-1">
                                            @csrf
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <select name="quantity" onchange="this.form.submit()" class="text-xs bg-[#FAF7F2] text-[#00281e] border border-[#D8CEBC] rounded-lg px-2 py-1 font-semibold focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}" {{ $qty === $i ? 'selected' : '' }}>Qty: {{ $i }}</option>
                                                @endfor
                                            </select>
                                        </form>

                                        <form action="{{ route('jewellery.cart.remove', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-stone-400 hover:text-rose-600 p-1" title="Remove item">
                                                <i class="fa-solid fa-trash-can text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Summary (4 cols - Pearl Cream Card) -->
                <div class="lg:col-span-4 bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 shadow-xl border border-[#E8DFD1] space-y-5 text-[#00281e]"
                     x-data="{
                         exchangeOldGold: {{ !empty($exchangeState['enabled']) ? 'true' : 'false' }},
                         exchangeTouch: {{ (float) ($exchangeState['touch_purity'] ?? 91.6) }},
                         exchangeWeight: {{ (float) ($exchangeState['gross_weight'] ?? 4.0) }},
                         exchangeDeduction: {{ (float) ($exchangeState['deduction_weight'] ?? 0.0) }},
                         oldGoldRate: {{ (float) ($oldGoldBuyingRate24k ?? \App\Models\MetalRate::getOldGoldBuyingRate24k()) }},
                         meltingLossPercent: {{ (float) \App\Models\Setting::get('old_gold_melting_loss_percent', '1.0') }},
                         baseGrandTotal: {{ (float) $summary['grand_total'] }},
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
                             return Math.max(0, Math.round(this.baseGrandTotal - this.exchangeCredit));
                         },
                         get excessCredit() {
                             return Math.max(0, Math.round(this.exchangeCredit - this.baseGrandTotal));
                         }
                     }">
                    <h3 class="font-serif font-bold text-lg text-[#00281e] border-b border-[#E8DFD1] pb-3">
                        Order Summary
                    </h3>

                    <div class="space-y-3 text-xs">
                        <div class="flex justify-between text-[#556960]">
                            <span>Total Gold Value:</span>
                            <span class="font-semibold text-[#00281e]">₹{{ number_format($summary['total_gold_amount'], 2) }}</span>
                        </div>
                        <div class="flex justify-between text-[#556960]">
                            <span>Total Making Charges:</span>
                            <span class="font-semibold text-[#00281e]">₹{{ number_format($summary['total_making_charge'], 2) }}</span>
                        </div>
                        @if($summary['total_stone_amount'] > 0)
                            <div class="flex justify-between text-[#556960]">
                                <span>Total Stones / Diamonds:</span>
                                <span class="font-semibold text-[#00281e]">₹{{ number_format($summary['total_stone_amount'], 2) }}</span>
                            </div>
                        @endif
                        <div class="pt-2 border-t border-[#E8DFD1] flex justify-between text-[#556960]">
                            <span>Subtotal:</span>
                            <span class="font-semibold text-[#00281e]">₹{{ number_format($summary['subtotal'], 2) }}</span>
                        </div>
                        <div class="flex justify-between text-[#556960]">
                            <span>GST ({{ $summary['tax_percent'] }}%):</span>
                            <span class="font-semibold text-[#00281e]">₹{{ number_format($summary['tax_amount'], 2) }}</span>
                        </div>
                        <div class="flex justify-between text-[#00563f] font-medium">
                            <span>Insured Delivery:</span>
                            <span class="font-bold">FREE</span>
                        </div>

                        <!-- Exchange Old Gold Option -->
                        <div class="p-3.5 rounded-2xl bg-[#FAF7F2] border border-[#E8DFD1] space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-[#00281e] flex items-center gap-1.5">
                                    <i class="fa-solid fa-scale-balanced text-[#00563f]"></i>
                                    Exchange Old Gold
                                </span>
                                <label class="inline-flex items-center gap-1.5 cursor-pointer font-semibold text-[#00563f]">
                                    <input type="checkbox" x-model="exchangeOldGold" class="accent-[#00563f] rounded">
                                    <span>Apply</span>
                                </label>
                            </div>

                            <div x-show="exchangeOldGold" x-cloak x-transition class="space-y-2.5 pt-2 border-t border-[#E8DFD1]">
                                <div class="grid grid-cols-5 gap-1">
                                    <button type="button" @click="exchangeTouch = 99.9" :class="exchangeTouch == 99.9 ? 'bg-[#00563f] text-white font-bold border-[#00563f]' : 'bg-white text-[#00281e] border-[#D8CEBC]'" class="py-1 rounded-lg border text-[10px]">99.9</button>
                                    <button type="button" @click="exchangeTouch = 99.5" :class="exchangeTouch == 99.5 ? 'bg-[#00563f] text-white font-bold border-[#00563f]' : 'bg-white text-[#00281e] border-[#D8CEBC]'" class="py-1 rounded-lg border text-[10px]">99.5</button>
                                    <button type="button" @click="exchangeTouch = 91.6" :class="exchangeTouch == 91.6 ? 'bg-[#00563f] text-white font-bold border-[#00563f]' : 'bg-white text-[#00281e] border-[#D8CEBC]'" class="py-1 rounded-lg border text-[10px]">92</button>
                                    <button type="button" @click="exchangeTouch = 85.0" :class="exchangeTouch == 85.0 ? 'bg-[#00563f] text-white font-bold border-[#00563f]' : 'bg-white text-[#00281e] border-[#D8CEBC]'" class="py-1 rounded-lg border text-[10px]">85</button>
                                    <button type="button" @click="exchangeTouch = 75.0" :class="exchangeTouch == 75.0 ? 'bg-[#00563f] text-white font-bold border-[#00563f]' : 'bg-white text-[#00281e] border-[#D8CEBC]'" class="py-1 rounded-lg border text-[10px]">75</button>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-[10px] text-[#556960] mb-0.5">Gross Wt (g)</label>
                                        <input type="number" step="0.01" min="0.1" max="1000" x-model.number="exchangeWeight" class="w-full px-2.5 py-1.5 rounded-lg border border-[#D8CEBC] bg-white font-bold text-[#00281e]">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] text-[#556960] mb-0.5">Deduction (g)</label>
                                        <input type="number" step="0.01" min="0" max="500" x-model.number="exchangeDeduction" class="w-full px-2.5 py-1.5 rounded-lg border border-[#D8CEBC] bg-white font-bold text-[#00281e]">
                                    </div>
                                </div>
                                <div class="flex justify-between text-[11px] text-[#556960] pt-1">
                                    <span>Melting Loss (<span x-text="meltingLossPercent.toFixed(1)"></span>%):</span>
                                    <span class="font-semibold text-amber-700" x-text="'- ' + meltingLossGrams.toFixed(3) + ' g'"></span>
                                </div>
                            </div>
                        </div>

                        <div x-show="exchangeOldGold && exchangeCredit > 0" x-cloak class="flex justify-between text-emerald-700 font-bold">
                            <span>Old Gold Exchange Credit:</span>
                            <span x-text="'- ₹' + exchangeCredit.toLocaleString('en-IN')"></span>
                        </div>

                        <!-- Grand Total / Balance Amount -->
                        <div class="pt-4 border-t-2 border-[#E8DFD1] flex justify-between items-baseline">
                            <span class="font-bold text-[#00281e] uppercase tracking-wider text-xs" x-text="exchangeOldGold ? 'Balance Amount:' : 'Total Amount:'">Total Amount:</span>
                            <span class="font-serif font-bold text-2xl text-[#00563f]" x-text="'₹' + balanceAmount.toLocaleString('en-IN')">₹{{ number_format($summary['grand_total']) }}</span>
                        </div>
                        <div x-show="exchangeOldGold && excessCredit > 0" x-cloak class="text-[11px] text-amber-700 font-semibold text-right">
                            Excess Old Gold Balance: ₹<span x-text="excessCredit.toLocaleString('en-IN')"></span>
                        </div>
                    </div>

                    <a :href="exchangeOldGold ? '{{ route('jewellery.checkout') }}?exchange_old_gold=1&exchange_touch_purity=' + exchangeTouch + '&exchange_gold_weight=' + exchangeWeight + '&exchange_deduction_weight=' + exchangeDeduction : '{{ route('jewellery.checkout') }}'"
                       class="w-full block text-center py-3.5 bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-stone-950 font-bold rounded-2xl shadow-lg transition-all text-xs uppercase tracking-wider">
                        Proceed To Checkout <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>

                    <div class="text-center pt-2">
                        <a href="{{ route('jewellery.products.index') }}" class="text-xs text-[#004734] hover:text-[#00563f] font-medium">
                            <i class="fa-solid fa-arrow-left mr-1"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-[#FFFDF9] rounded-3xl p-16 text-center border border-[#E8DFD1] max-w-xl mx-auto shadow-xl text-[#00281e]">
                <div class="w-20 h-20 mx-auto rounded-full bg-emerald-100 text-[#00563f] flex items-center justify-center text-3xl mb-4 border border-emerald-300">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <h3 class="font-serif text-2xl font-bold text-[#00281e]">Your Shopping Bag is Empty</h3>
                <p class="text-xs text-[#556960] mt-2 max-w-sm mx-auto">
                    Explore our exquisite collections of rings, necklaces, bangles, and gold coins with live daily transparent pricing.
                </p>
                <div class="mt-6 flex justify-center gap-3">
                    <a href="{{ route('jewellery.products.index') }}" class="px-6 py-3 bg-[#00563f] hover:bg-[#004734] text-white font-bold rounded-xl text-xs uppercase tracking-wider transition-colors shadow">
                        Browse Jewellery
                    </a>
                    <a href="{{ route('jewellery.calculator') }}" class="px-6 py-3 bg-[#FAF7F2] hover:bg-[#E8DFD1] text-[#004734] border border-[#D8CEBC] font-bold rounded-xl text-xs transition-colors">
                        Price Calculator
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
