@extends('layouts.jewellery')

@section('title', 'Secure Checkout - RC Jewellery')

@section('content')
<div class="py-12 bg-[#FAF7F2] min-h-screen text-[#00281e]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-serif text-3xl font-bold text-[#00281e] mb-8">
            Complete Your Jewellery Order
        </h1>

        <form action="{{ route('jewellery.order.place') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left: Shipping & Payment Details (7 cols - Pearl Cream Cards) -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Customer & Shipping Form -->
                    @php
                        $authUser = auth()->user();
                        $hasSavedAddress = $authUser && filled($authUser->address) && filled($authUser->city) && filled($authUser->pincode);
                    @endphp
                    <div class="bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 shadow-xl border border-[#E8DFD1] space-y-4 text-[#00281e]"
                         x-data="{
                             editingAddress: {{ $hasSavedAddress && !$errors->any() ? 'false' : 'true' }},
                             customerName: @js(old('customer_name', $authUser?->name ?? '')),
                             customerEmail: @js(old('customer_email', $authUser?->email ?? '')),
                             customerPhone: @js(old('customer_phone', $authUser?->phone ?? '')),
                             shippingAddress: @js(old('shipping_address', $authUser?->address ?? '')),
                             city: @js(old('city', $authUser?->city ?? 'Mumbai')),
                             state: @js(old('state', $authUser?->state ?? 'Maharashtra')),
                             pincode: @js(old('pincode', $authUser?->pincode ?? '400001'))
                         }">
                        <div class="flex items-center justify-between gap-2 border-b border-[#E8DFD1] pb-3">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-location-dot text-[#00563f] text-base"></i>
                                <h2 class="font-serif font-bold text-lg text-[#00281e]">Delivery Address &amp; Contact</h2>
                            </div>
                            @if($hasSavedAddress)
                                <button type="button"
                                        @click="editingAddress = !editingAddress"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold border transition"
                                        :class="editingAddress ? 'bg-stone-100 hover:bg-stone-200 text-stone-700 border-stone-300' : 'bg-emerald-50 hover:bg-emerald-100 text-[#00563f] border-emerald-300'">
                                    <i class="fa-solid" :class="editingAddress ? 'fa-check' : 'fa-pen-to-square'"></i>
                                    <span x-text="editingAddress ? 'Done' : 'Edit'"></span>
                                </button>
                            @endif
                        </div>

                        <!-- Saved Default Address Summary Card -->
                        @if($hasSavedAddress)
                            <div x-show="!editingAddress" x-cloak class="p-4 rounded-2xl bg-[#FAF7F2] border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-sm text-[#00281e]" x-text="customerName"></span>
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-[#00563f] text-[10px] font-bold">Default Address</span>
                                    </div>
                                    <div class="text-[#2d473e] leading-relaxed">
                                        <span x-text="shippingAddress"></span>,
                                        <span x-text="city"></span>,
                                        <span x-text="state"></span> - <span class="font-mono font-bold" x-text="pincode"></span>
                                    </div>
                                    <div class="text-[11px] text-[#556960] flex flex-wrap items-center gap-3 pt-0.5">
                                        <span><i class="fa-solid fa-phone mr-1 text-[#00563f]"></i><span x-text="customerPhone"></span></span>
                                        <span><i class="fa-regular fa-envelope mr-1 text-[#00563f]"></i><span x-text="customerEmail"></span></span>
                                    </div>
                                </div>
                                <button type="button" @click="editingAddress = true" class="self-start sm:self-center px-3.5 py-2 rounded-xl bg-white hover:bg-emerald-50 text-[#00563f] border border-[#D8CEBC] font-bold text-xs inline-flex items-center gap-1.5 shadow-sm transition flex-shrink-0">
                                    <i class="fa-solid fa-pen"></i>
                                    <span>Edit Address</span>
                                </button>
                            </div>
                        @endif

                        <!-- Editable Address Form Fields -->
                        <div x-show="editingAddress" x-transition class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-[#2d473e] mb-1">Full Name *</label>
                                <input type="text" name="customer_name" required x-model="customerName" placeholder="e.g. Priya Sharma" class="w-full px-3 py-2.5 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                            </div>

                            <div>
                                <label class="block font-semibold text-[#2d473e] mb-1">Email Address *</label>
                                <input type="email" name="customer_email" required x-model="customerEmail" placeholder="name@domain.com" class="w-full px-3 py-2.5 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                            </div>

                            <div>
                                <label class="block font-semibold text-[#2d473e] mb-1">Mobile Phone (for delivery OTP) *</label>
                                <input type="text" name="customer_phone" required x-model="customerPhone" placeholder="+91 98765 43210" class="w-full px-3 py-2.5 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-[#2d473e] mb-1">Street Address / House No. *</label>
                                <textarea name="shipping_address" required rows="2" x-model="shippingAddress" placeholder="House/Flat No., Building Name, Street" class="w-full px-3 py-2 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]"></textarea>
                            </div>

                            <div>
                                <label class="block font-semibold text-[#2d473e] mb-1">City *</label>
                                <input type="text" name="city" required x-model="city" class="w-full px-3 py-2.5 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                            </div>

                            <div>
                                <label class="block font-semibold text-[#2d473e] mb-1">State *</label>
                                <input type="text" name="state" required x-model="state" class="w-full px-3 py-2.5 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                            </div>

                            <div>
                                <label class="block font-semibold text-[#2d473e] mb-1">PIN / Postal Code *</label>
                                <input type="text" name="pincode" required x-model="pincode" class="w-full px-3 py-2.5 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                            </div>

                            <div>
                                <label class="block font-semibold text-[#2d473e] mb-1">Special Order / Gift Note</label>
                                <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Gift wrap, ring sizing note, etc." class="w-full px-3 py-2.5 border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#00563f]">
                            </div>

                            @auth
                                <div class="sm:col-span-2 text-[11px] text-[#00563f] bg-emerald-50/70 border border-emerald-200 rounded-xl px-3 py-2 flex items-center gap-2">
                                    <i class="fa-solid fa-circle-info"></i>
                                    <span>This address will be saved as your default delivery address for future purchases.</span>
                                </div>
                            @endauth
                        </div>
                    </div>

                    <!-- Payment Method Selector -->
                    <div class="bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 shadow-xl border border-[#E8DFD1] space-y-4 text-[#00281e]" x-data="{ method: 'cod' }">
                        <div class="flex items-center gap-2 border-b border-[#E8DFD1] pb-3">
                            <i class="fa-solid fa-credit-card text-[#00563f] text-base"></i>
                            <h2 class="font-serif font-bold text-lg text-[#00281e]">Payment Option</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <label class="p-4 rounded-2xl border cursor-pointer transition-all flex items-start gap-3"
                                   :class="method === 'cod' ? 'border-[#00563f] bg-[#E8F3EE] ring-2 ring-[#00563f]' : 'border-[#D8CEBC] bg-[#FAF7F2] hover:bg-[#F5EFEB]'">
                                <input type="radio" name="payment_method" value="cod" x-model="method" class="mt-0.5 accent-[#00563f]">
                                <div>
                                    <div class="font-bold text-[#00281e]">Cash on Delivery (COD)</div>
                                    <div class="text-[11px] text-[#556960] mt-0.5">Pay upon insured doorstep delivery</div>
                                </div>
                            </label>

                            <label class="p-4 rounded-2xl border cursor-pointer transition-all flex items-start gap-3"
                                   :class="method === 'upi' ? 'border-[#00563f] bg-[#E8F3EE] ring-2 ring-[#00563f]' : 'border-[#D8CEBC] bg-[#FAF7F2] hover:bg-[#F5EFEB]'">
                                <input type="radio" name="payment_method" value="upi" x-model="method" class="mt-0.5 accent-[#00563f]">
                                <div>
                                    <div class="font-bold text-[#00281e]">UPI / QR Code</div>
                                    <div class="text-[11px] text-[#556960] mt-0.5">Google Pay, PhonePe, Paytm QR</div>
                                </div>
                            </label>

                            <label class="p-4 rounded-2xl border cursor-pointer transition-all flex items-start gap-3"
                                   :class="method === 'bank_transfer' ? 'border-[#00563f] bg-[#E8F3EE] ring-2 ring-[#00563f]' : 'border-[#D8CEBC] bg-[#FAF7F2] hover:bg-[#F5EFEB]'">
                                <input type="radio" name="payment_method" value="bank_transfer" x-model="method" class="mt-0.5 accent-[#00563f]">
                                <div>
                                    <div class="font-bold text-[#00281e]">RTGS / NEFT Bank Transfer</div>
                                    <div class="text-[11px] text-[#556960] mt-0.5">Direct official bank account transfer</div>
                                </div>
                            </label>

                            <label class="p-4 rounded-2xl border cursor-pointer transition-all flex items-start gap-3"
                                   :class="method === 'store_pickup' ? 'border-[#00563f] bg-[#E8F3EE] ring-2 ring-[#00563f]' : 'border-[#D8CEBC] bg-[#FAF7F2] hover:bg-[#F5EFEB]'">
                                <input type="radio" name="payment_method" value="store_pickup" x-model="method" class="mt-0.5 accent-[#00563f]">
                                <div>
                                    <div class="font-bold text-[#00281e]">In-Store Pickup & Trial</div>
                                    <div class="text-[11px] text-[#556960] mt-0.5">Collect at Zaveri Bazaar flagship store</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Right: Order Items & Rate Lock Guarantee (5 cols - Pearl Cream Card) -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 shadow-xl border border-[#E8DFD1] space-y-5 text-[#00281e]">
                        <div class="flex items-center justify-between border-b border-[#E8DFD1] pb-3">
                            <h3 class="font-serif font-bold text-lg text-[#00281e]">Order Summary</h3>
                            <span class="text-xs text-[#00563f] font-semibold">{{ count($cartItems) }} Items</span>
                        </div>

                        <!-- Mini Items List -->
                        <div class="divide-y divide-[#E8DFD1] max-h-64 overflow-y-auto pr-1">
                            @foreach($cartItems as $c)
                                @php
                                    $item = $c['item'];
                                    $calc = $c['calculation'];
                                    $qty = $c['quantity'];
                                @endphp
                                <div class="py-3 flex items-center justify-between text-xs gap-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-12 h-12 rounded-lg object-cover flex-shrink-0 border border-[#D8CEBC]">
                                        <div>
                                            <div class="font-medium text-[#00281e] line-clamp-1">{{ $item->name }}</div>
                                            <div class="text-[11px] text-[#556960]">
                                                {{ $qty }} × {{ number_format($item->net_gold_weight, 2) }}g ({{ $item->purity }})
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right font-bold text-[#00563f] whitespace-nowrap">
                                        ₹{{ number_format($c['line_total']) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Price Breakdown -->
                        <div class="border-t border-[#E8DFD1] pt-4 space-y-2 text-xs">
                            <div class="flex justify-between text-[#556960]">
                                <span>Gold Value:</span>
                                <span class="font-semibold text-[#00281e]">₹{{ number_format($totalGoldAmount, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-[#556960]">
                                <span>Category Making Charges:</span>
                                <span class="font-semibold text-[#00281e]">₹{{ number_format($totalMakingCharge, 2) }}</span>
                            </div>
                            @if($totalStoneAmount > 0)
                                <div class="flex justify-between text-[#556960]">
                                    <span>Diamonds & Stones:</span>
                                    <span class="font-semibold text-[#00281e]">₹{{ number_format($totalStoneAmount, 2) }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between text-[#556960]">
                                <span>Subtotal:</span>
                                <span class="font-semibold text-[#00281e]">₹{{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-[#556960]">
                                <span>GST ({{ $gstPercent }}%):</span>
                                <span class="font-semibold text-[#00281e]">₹{{ number_format($totalGst, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-[#00563f] font-semibold">
                                <span>Doorstep Delivery:</span>
                                <span>FREE INSURED</span>
                            </div>
                            <div class="pt-3 border-t-2 border-[#E8DFD1] flex justify-between items-baseline font-bold">
                                <span class="text-[#00281e] uppercase tracking-wider text-xs">Total Amount:</span>
                                <span class="font-serif text-2xl text-[#00563f]">₹{{ number_format($grandTotal) }}</span>
                            </div>
                        </div>

                        <!-- Gold Rate Locked Badge -->
                        <div class="p-3.5 bg-[#E8F3EE] border border-emerald-300 rounded-2xl text-[11px] text-[#004734] space-y-1">
                            <div class="font-bold flex items-center gap-1.5 text-[#00563f]">
                                <i class="fa-solid fa-lock text-[#00563f]"></i>
                                Today's Rate Locked Upon Placing Order
                            </div>
                            <p class="text-[#4a5f54] text-[10px] leading-relaxed">
                                Your order locks today's live rate (22K: ₹{{ number_format(\App\Models\MetalRate::getRate('gold', '22K')) }}/g, 24K: ₹{{ number_format(\App\Models\MetalRate::getRate('gold', '24K')) }}/g). Any future gold price fluctuations will not affect this purchase.
                            </p>
                        </div>

                        <button type="submit" class="w-full py-4 bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-stone-950 font-bold rounded-2xl shadow-xl transition-all text-xs uppercase tracking-wider">
                            Place Order & Lock Rate <i class="fa-solid fa-shield-check ml-1 text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
