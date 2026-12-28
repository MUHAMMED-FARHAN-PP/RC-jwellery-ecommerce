@extends('layouts.jewellery')

@section('title', 'Order Confirmation #' . $order->order_number . ' - RC Jewellery')

@section('content')
<div class="py-12 bg-[#FAF7F2] min-h-screen text-[#00281e]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @php
            $isPaymentVerified = in_array($order->payment_status, ['paid', 'verified']);
        @endphp
        <!-- Order Status Banner -->
        <div class="text-center mb-8">
            @if($isPaymentVerified)
                <div class="w-16 h-16 mx-auto rounded-full bg-emerald-100 border border-emerald-300 flex items-center justify-center text-[#00563f] text-3xl mb-3 shadow">
                    <i class="fa-solid fa-check"></i>
                </div>
                <span class="text-xs font-bold text-[#00563f] tracking-widest uppercase">Order Confirmed &amp; Placed Successfully</span>
                <h1 class="font-serif text-3xl font-bold text-[#00281e] mt-1">
                    Thank You For Your Order!
                </h1>
                <p class="text-xs sm:text-sm text-[#4a5f54] mt-1">
                    Your payment has been verified and your jewellery order <strong class="text-[#00563f]">#{{ $order->order_number }}</strong> has been placed successfully with today's gold rate locked.
                </p>
            @else
                <div class="w-16 h-16 mx-auto rounded-full bg-amber-100 border border-amber-300 flex items-center justify-center text-amber-700 text-3xl mb-3 shadow">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <span class="text-xs font-bold text-amber-700 tracking-widest uppercase">Payment Verification Pending</span>
                <h1 class="font-serif text-3xl font-bold text-[#00281e] mt-1">
                    Complete Payment to Confirm Your Order
                </h1>
                <p class="text-xs sm:text-sm text-[#4a5f54] mt-1">
                    Your order request <strong class="text-[#00563f]">#{{ $order->order_number }}</strong> has been received. Your order will only be placed as successful once the seller/admin verifies your payment.
                </p>
            @endif
        </div>

        @include('partials.auto-whatsapp')

        <!-- Printable Invoice Card (Pearl Cream Card) -->
        <div class="bg-[#FFFDF9] rounded-3xl p-6 sm:p-10 shadow-2xl border border-[#E8DFD1] print:shadow-none print:border-none space-y-8 text-[#00281e]">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-[#E8DFD1] gap-4">
                <div>
                    <span class="font-serif text-2xl font-bold tracking-widest text-[#00563f] uppercase">
                        {{ \App\Models\Setting::get('site_name', 'RC JEWELLERY') }}
                    </span>
                    <div class="text-[11px] text-[#556960] mt-0.5">BIS Certified Fine Jewels & Bullion</div>
                    <div class="text-[10px] text-[#556960] font-mono mt-1">GSTIN: 27AABCR1234F1Z8</div>
                </div>
                <div class="sm:text-right text-xs">
                    <div class="font-bold text-[#00281e] text-sm">Invoice / Receipt</div>
                    <div class="text-[#556960]">Order Ref: <strong class="text-[#00563f]">{{ $order->order_number }}</strong></div>
                    <div class="text-[#556960] text-[11px]">Placed: {{ $order->created_at->format('d M Y, h:i A') }}</div>
                    <div class="mt-1">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald_theme-800 border border-emerald-300">
                            Status: {{ ucfirst($order->order_status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Customer & Delivery Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs text-[#4a5f54] pb-6 border-b border-[#E8DFD1]">
                <div>
                    <span class="font-bold text-[#00563f] uppercase tracking-wider text-[11px] block mb-1">Billed & Shipped To:</span>
                    <div class="font-semibold text-[#00281e]">{{ $order->customer_name }}</div>
                    <div>{{ $order->shipping_address }}</div>
                    <div>{{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}</div>
                    <div class="mt-1 text-[#556960]">Phone: {{ $order->customer_phone }}</div>
                    <div class="text-[#556960]">Email: {{ $order->customer_email }}</div>
                </div>
                <div class="sm:text-right">
                    <span class="font-bold text-[#00563f] uppercase tracking-wider text-[11px] block mb-1">Payment & Security:</span>
                    <div>Payment Method: <strong class="text-[#00281e]">{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</strong></div>
                    <div>Payment Status: <span class="font-semibold text-[#00563f] uppercase">{{ $order->payment_status }}</span></div>
                    <div class="mt-2 p-2.5 bg-[#FAF7F2] rounded-xl border border-[#D8CEBC] inline-block sm:max-w-xs text-[10px] text-left text-[#00281e]">
                        <i class="fa-solid fa-lock text-[#00563f] mr-1"></i>
                        Gold Rate Snapshot Locked:
                        @if(is_array($order->gold_rates_snapshot))
                            @foreach($order->gold_rates_snapshot as $pur => $rt)
                                <span class="font-semibold text-[#00563f]">{{ $pur }}: ₹{{ number_format($rt) }}/g</span>{{ !$loop->last ? ' | ' : '' }}
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <!-- Itemized Table -->
            <div>
                <div class="overflow-x-auto rounded-2xl border border-[#E8DFD1]">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-[#F5EFEB] border-b border-[#E8DFD1] text-[#004734] uppercase text-[10px] tracking-wider font-semibold">
                                <th class="py-2.5 px-3">Item & SKU</th>
                                <th class="py-2.5 px-3">Purity</th>
                                <th class="py-2.5 px-3">Net Gold</th>
                                <th class="py-2.5 px-3">Rate /g</th>
                                <th class="py-2.5 px-3">Gold Cost</th>
                                <th class="py-2.5 px-3">Making</th>
                                <th class="py-2.5 px-3 text-right">Line Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E8DFD1] text-[#00281e]">
                            @foreach($order->items as $oi)
                                <tr>
                                    <td class="py-3 px-3">
                                        <div class="flex items-center gap-3">
                                            @if($oi->item?->image_url)
                                                <img src="{{ $oi->item->image_url }}" alt="{{ $oi->item_name }}" class="w-11 h-11 rounded-xl object-cover border border-[#E8DFD1] flex-shrink-0">
                                            @endif
                                            <div>
                                                <div class="font-semibold text-[#00281e]">{{ $oi->item_name }}</div>
                                                <div class="text-[10px] text-[#556960] font-mono">{{ $oi->sku }} (Qty: {{ $oi->quantity }})</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3 font-semibold text-[#00563f]">{{ $oi->purity }}</td>
                                    <td class="py-3 px-3">{{ number_format($oi->net_gold_weight, 3) }}g</td>
                                    <td class="py-3 px-3 text-[#556960]">₹{{ number_format($oi->rate_per_gram_applied) }}</td>
                                    <td class="py-3 px-3 text-[#556960]">₹{{ number_format($oi->gold_amount, 2) }}</td>
                                    <td class="py-3 px-3 text-[#556960]">₹{{ number_format($oi->making_charge_amount, 2) }}</td>
                                    <td class="py-3 px-3 text-right font-bold text-[#00563f]">₹{{ number_format($oi->total_amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Totals -->
                <div class="mt-6 border-t border-[#E8DFD1] pt-4 flex flex-col sm:items-end text-xs space-y-1.5 text-[#556960]">
                    <div class="flex justify-between sm:w-64">
                        <span>Total Gold:</span>
                        <span class="font-semibold text-[#00281e]">₹{{ number_format($order->gold_total, 2) }}</span>
                    </div>
                    <div class="flex justify-between sm:w-64">
                        <span>Making Charges:</span>
                        <span class="font-semibold text-[#00281e]">₹{{ number_format($order->making_charge_total, 2) }}</span>
                    </div>
                    @if($order->stone_total > 0)
                        <div class="flex justify-between sm:w-64">
                            <span>Stones / Gems:</span>
                            <span class="font-semibold text-[#00281e]">₹{{ number_format($order->stone_total, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between sm:w-64">
                        <span>GST ({{ $order->tax_percent }}%):</span>
                        <span class="font-semibold text-[#00281e]">₹{{ number_format($order->tax_total, 2) }}</span>
                    </div>
                    <div class="pt-2 border-t-2 border-[#E8DFD1] flex justify-between sm:w-64 font-bold text-sm text-[#00281e]">
                        <span class="uppercase tracking-wider">Grand Total:</span>
                        <span class="font-serif text-lg text-[#00563f]">{{ $order->formatted_total }}</span>
                    </div>
                    @if((float) $order->advance_paid > 0)
                        <div class="flex justify-between sm:w-64 font-bold text-emerald-700">
                            <span>Advance Paid:</span>
                            <span>₹{{ number_format($order->advance_paid, 2) }}</span>
                        </div>
                        <div class="flex justify-between sm:w-64 font-bold text-[#00281e]">
                            <span>Balance Due:</span>
                            <span>₹{{ number_format($order->balance_due, 2) }}</span>
                        </div>
                        @if($order->advance_due_date)
                            <div class="flex justify-between sm:w-64 text-[11px] font-semibold text-[#00563f]">
                                <span>Selected Balance Date:</span>
                                <span>{{ $order->advance_due_date->format('d M Y') }}</span>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Payment Verification Box -->
            <div class="p-5 rounded-2xl border {{ in_array($order->payment_status, ['paid', 'verified']) ? 'bg-emerald-50 border-emerald-300' : 'bg-[#FAF7F2] border-[#E8DFD1]' }} print:hidden space-y-3 text-xs">
                @if(in_array($order->payment_status, ['paid', 'verified']))
                    <div class="flex items-center gap-3 text-emerald-900">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-xl"></i>
                        <div>
                            <div class="font-bold text-sm">Payment Verified</div>
                            <div class="text-[11px] text-emerald-700">
                                Your payment has been verified by the seller.
                                @if($order->payment_reference)
                                    Reference: <strong class="font-mono">{{ $order->payment_reference }}</strong>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="font-bold text-sm text-[#00281e]">Submit Payment Reference / Proof for Verification</div>
                            <div class="text-[11px] text-[#556960] mt-0.5">
                                After paying via QR / Bank Transfer on Seller WhatsApp, enter your UTR / Transaction ID below so the seller can verify your payment.
                            </div>
                        </div>
                        @if($order->payment_reference)
                            <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 border border-amber-300 text-[10px] font-bold whitespace-nowrap">
                                Pending Verification
                            </span>
                        @endif
                    </div>

                    @if($order->payment_reference)
                        <div class="p-3 rounded-xl bg-white border border-amber-200 text-amber-900 flex flex-wrap items-center justify-between gap-2">
                            <span>Submitted UTR / Ref: <strong class="font-mono">{{ $order->payment_reference }}</strong></span>
                            <span class="text-[11px] text-[#556960]">Awaiting seller confirmation.</span>
                        </div>
                    @endif

                    <form action="{{ route('jewellery.order.submit_payment', $order->order_number) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                        @csrf
                        <div>
                            <label class="block font-semibold text-[#00281e] mb-1">UTR / Transaction Reference *</label>
                            <input type="text" name="payment_reference" required value="{{ old('payment_reference', $order->payment_reference) }}" placeholder="e.g. UTR41234567890" class="w-full px-3 py-2 rounded-xl border border-[#D8CEBC] bg-white font-mono text-[#00281e]">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#00281e] mb-1">Payment Screenshot (Optional)</label>
                            <input type="file" name="payment_proof" accept="image/*" class="w-full px-2.5 py-1.5 rounded-xl border border-[#D8CEBC] bg-white text-[11px] text-[#00281e]">
                        </div>
                        <div>
                            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold uppercase tracking-wider text-[11px] transition">
                                Submit for Verification
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            <!-- Hallmark & Verification Guarantee -->
            <div class="p-4 rounded-2xl bg-[#E8F3EE] border border-emerald-300 text-xs text-[#004734] flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-stamp text-[#00563f] text-2xl"></i>
                    <div>
                        <div class="font-bold text-[#00281e]">100% BIS Hallmarked Genuine Jewellery</div>
                        <div class="text-[11px] text-[#4a5f54]">Includes Certificate of Authenticity and Lifetime Exchange Guarantee.</div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2 print:hidden">
                    <a href="{{ \App\Services\WhatsAppNotificationService::adminOrderAlertUrl($order) }}" target="_blank" rel="noopener" class="px-4 py-2 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold rounded-xl text-xs shadow inline-flex items-center gap-1.5 transition">
                        <i class="fa-brands fa-whatsapp text-sm"></i> Send Details to Admin WhatsApp
                    </a>
                    <button type="button" onclick="window.print()" class="px-4 py-2 bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-stone-950 font-bold rounded-xl text-xs shadow">
                        <i class="fa-solid fa-print mr-1"></i> Print Invoice
                    </button>
                </div>
            </div>
        </div>

        <div class="mt-8 text-center print:hidden">
            <a href="{{ route('jewellery.home') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#004734] hover:text-[#00563f]">
                <i class="fa-solid fa-arrow-left"></i> Back to Homepage
            </a>
        </div>
    </div>
</div>
@endsection
