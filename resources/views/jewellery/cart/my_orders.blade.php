@extends('layouts.jewellery')

@section('title', 'My Orders - RC Jewellery')

@section('content')
<div class="py-10 sm:py-14 bg-[#FAF7F2] min-h-screen text-[#003829]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold text-[#A68246] tracking-[0.22em] uppercase">Customer Account</span>
                <h1 class="font-serif text-3xl font-bold text-[#003829] mt-0.5">My Orders</h1>
                <p class="text-xs text-[#4a5f54] mt-1">Track your jewellery orders, payment verification status, and invoices.</p>
            </div>
            <a href="{{ route('jewellery.products.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold text-xs transition shadow-sm">
                <i class="fa-solid fa-gem text-[#C8A464]"></i>
                <span>Browse Jewellery</span>
            </a>
        </div>

        @if($orders->count() > 0)
            <div class="space-y-4">
                @foreach($orders as $order)
                    @php
                        $isPaymentVerified = in_array($order->payment_status, ['paid', 'verified']);
                    @endphp
                    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-[#EBE4D8] shadow-sm space-y-4 text-xs">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3.5 border-b border-[#EBE4D8]">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono font-bold text-sm text-[#003829]">#{{ $order->order_number }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $isPaymentVerified ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-800 border border-amber-300' }}">
                                        {{ $isPaymentVerified ? 'Order Confirmed (Payment Verified)' : 'Payment Verification Pending' }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#FAF7F2] text-[#003829] border border-[#EBE4D8]">
                                        Status: {{ ucfirst($order->order_status) }}
                                    </span>
                                </div>
                                <div class="text-[11px] text-[#5e7368] mt-1">
                                    Placed on {{ $order->created_at->format('d M Y, h:i A') }}
                                    • Shop: <strong class="text-[#003829]">{{ $order->collaborator?->shop_name ?? 'Main Store' }}</strong>
                                </div>
                            </div>

                            <div class="sm:text-right">
                                <div class="font-serif font-bold text-lg text-[#003829]">{{ $order->formatted_total }}</div>
                                @if((float) $order->advance_paid > 0)
                                    <div class="text-[11px] text-[#00563f] font-semibold">
                                        Advance: ₹{{ number_format($order->advance_paid) }} • Balance: ₹{{ number_format($order->balance_due) }}
                                    </div>
                                @endif
                                @if($order->advance_due_date)
                                    <div class="text-[10px] text-[#5e7368]">Selected Date: {{ $order->advance_due_date->format('d M Y') }}</div>
                                @endif
                            </div>
                        </div>

                        <!-- Ordered Items -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($order->items as $oi)
                                <div class="flex items-center gap-3 p-2.5 rounded-xl bg-[#FAF7F2] border border-[#EBE4D8]">
                                    @if($oi->item?->image_url)
                                        <img src="{{ $oi->item->image_url }}" alt="{{ $oi->item_name }}" class="w-12 h-12 rounded-lg object-cover border border-[#E8DFD1] flex-shrink-0">
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-[#003829] truncate">{{ $oi->item_name }}</div>
                                        <div class="text-[10px] text-[#5e7368]">{{ $oi->purity }} • {{ number_format($oi->net_gold_weight, 3) }}g × {{ $oi->quantity }}</div>
                                        <div class="font-bold text-[#003829] mt-0.5">₹{{ number_format($oi->total_amount) }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                            <div class="text-[11px] text-[#5e7368]">
                                Payment Mode: <strong class="uppercase text-[#003829]">{{ str_replace('_', ' ', $order->payment_method) }}</strong>
                                @if($order->payment_reference)
                                    • UTR: <strong class="font-mono text-[#003829]">{{ $order->payment_reference }}</strong>
                                @endif
                            </div>
                            <a href="{{ route('jewellery.order.confirmation', $order->order_number) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold text-[11px] transition">
                                <i class="fa-solid fa-file-invoice"></i>
                                <span>{{ $isPaymentVerified ? 'View Invoice & Receipt' : 'Submit Payment Proof / View Order' }}</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pt-4">
                {{ $orders->links() }}
            </div>
        @else
            <div class="bg-white rounded-2xl p-12 border border-[#EBE4D8] text-center space-y-3">
                <div class="w-14 h-14 mx-auto rounded-full bg-[#FAF7F2] border border-[#EBE4D8] flex items-center justify-center text-[#A68246] text-2xl">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <h3 class="font-serif text-xl font-bold text-[#003829]">No Orders Yet</h3>
                <p class="text-xs text-[#5e7368]">You haven't placed any jewellery orders yet.</p>
                <a href="{{ route('jewellery.products.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold text-xs transition">
                    <span>Explore Collections</span>
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
