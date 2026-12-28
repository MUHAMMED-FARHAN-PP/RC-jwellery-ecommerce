@extends('layouts.admin')

@section('title', 'Customer Orders')
@section('page_title', 'Customer Jewellery Orders')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif font-bold text-xl text-stone-900">Orders &amp; Invoices</h3>
            <p class="text-xs text-stone-500">Track orders with locked gold rate snapshots and manually confirm customer payments</p>
        </div>
    </div>

    <!-- Shop Payment QR & UPI Setup (Per Shop / Main Store) -->
    <div class="bg-[#FFFDF9] rounded-2xl p-5 border border-[#E8DFD1] shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                @if(!empty($upiQrUrl))
                    <a href="{{ $upiQrUrl }}" target="_blank" class="w-14 h-14 rounded-xl border border-[#D8CEBC] bg-white p-1 flex-shrink-0 overflow-hidden shadow-xs" title="View Uploaded QR">
                        <img src="{{ $upiQrUrl }}" alt="Shop Payment QR" class="w-full h-full object-contain">
                    </a>
                @else
                    <div class="w-14 h-14 rounded-xl border border-dashed border-[#D8CEBC] bg-[#FAF7F2] flex items-center justify-center text-stone-400 flex-shrink-0">
                        <i class="fa-solid fa-qrcode text-xl"></i>
                    </div>
                @endif
                <div>
                    <h4 class="font-serif font-bold text-base text-stone-900">{{ $qrOwnerLabel ?? 'Shop' }} — Payment QR &amp; UPI</h4>
                    <p class="text-[11px] text-stone-500">Upload your shop's QR code &amp; UPI ID so customers receive your shop's QR directly when you click WhatsApp.</p>
                </div>
            </div>

            <form action="{{ route('admin.orders.upi_qr') }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2.5 text-xs">
                @csrf
                <input type="text" name="upi_id" value="{{ old('upi_id', $upiId ?? '') }}" placeholder="Shop UPI ID (e.g. shop@okicici)" class="px-3 py-2 rounded-xl border border-[#D8CEBC] bg-white font-mono text-xs w-52">
                <input type="file" name="upi_qr" accept="image/*" class="px-2.5 py-1.5 rounded-xl border border-[#D8CEBC] bg-white text-[11px] w-52">
                @if(!empty($upiQrUrl))
                    <label class="inline-flex items-center gap-1 text-[11px] text-rose-700 font-semibold cursor-pointer">
                        <input type="checkbox" name="remove_qr" value="1" class="accent-rose-600"> Remove QR
                    </label>
                @endif
                <button type="submit" class="px-4 py-2 bg-[#003829] hover:bg-[#00563f] text-white font-bold rounded-xl text-xs transition shadow-sm">
                    Save Shop QR
                </button>
            </form>
        </div>
    </div>

    <!-- Search by Order ID / Customer -->
    <div class="bg-[#FFFDF9] rounded-2xl p-4 border border-[#E8DFD1] shadow-sm">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-col sm:flex-row gap-3 text-xs">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-stone-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Order ID (e.g. RCJ-2026...), Customer Name, Phone, or Email..." class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white focus:outline-none focus:ring-1 focus:ring-emerald_theme-600 text-xs font-mono">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2.5 bg-emerald_theme-700 hover:bg-emerald_theme-800 text-white font-bold rounded-xl text-xs transition shadow-sm whitespace-nowrap">
                    <i class="fa-solid fa-search mr-1"></i> Search Order
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.orders.index') }}" class="px-3.5 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-xs font-semibold flex items-center justify-center" title="Clear Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Status Tabs -->
    <div class="flex flex-wrap gap-2 text-xs">
        <a href="{{ route('admin.orders.index') }}" class="px-3.5 py-1.5 rounded-xl font-semibold transition-colors {{ !request('status') && !request('payment_method') && !request('payment_status') ? 'bg-stone-900 text-white' : 'bg-white text-stone-700 hover:bg-stone-100 border border-stone-200' }}">
            All Orders ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['payment_method' => 'advance_payment']) }}" class="px-3.5 py-1.5 rounded-xl font-semibold transition-colors {{ request('payment_method') === 'advance_payment' ? 'bg-[#00563f] text-white' : 'bg-white text-[#00563f] hover:bg-emerald-50 border border-emerald-200' }}">
            Advance Payment ({{ $counts['advance'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['payment_status' => 'pending']) }}" class="px-3.5 py-1.5 rounded-xl font-semibold transition-colors {{ request('payment_status') === 'pending' ? 'bg-rose-600 text-white' : 'bg-white text-rose-700 hover:bg-rose-50 border border-rose-200' }}">
            Payment Pending ({{ $counts['payment_pending'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="px-3.5 py-1.5 rounded-xl font-semibold transition-colors {{ request('status') === 'pending' ? 'bg-amber-600 text-white' : 'bg-white text-stone-700 hover:bg-stone-100 border border-stone-200' }}">
            Pending ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'confirmed']) }}" class="px-3.5 py-1.5 rounded-xl font-semibold transition-colors {{ request('status') === 'confirmed' ? 'bg-blue-600 text-white' : 'bg-white text-stone-700 hover:bg-stone-100 border border-stone-200' }}">
            Confirmed ({{ $counts['confirmed'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'crafting']) }}" class="px-3.5 py-1.5 rounded-xl font-semibold transition-colors {{ request('status') === 'crafting' ? 'bg-purple-600 text-white' : 'bg-white text-stone-700 hover:bg-stone-100 border border-stone-200' }}">
            Crafting / Sizing ({{ $counts['crafting'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'dispatched']) }}" class="px-3.5 py-1.5 rounded-xl font-semibold transition-colors {{ request('status') === 'dispatched' ? 'bg-indigo-600 text-white' : 'bg-white text-stone-700 hover:bg-stone-100 border border-stone-200' }}">
            Dispatched ({{ $counts['dispatched'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" class="px-3.5 py-1.5 rounded-xl font-semibold transition-colors {{ request('status') === 'delivered' ? 'bg-emerald-600 text-white' : 'bg-white text-stone-700 hover:bg-stone-100 border border-stone-200' }}">
            Delivered ({{ $counts['delivered'] }})
        </a>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl p-6 border border-stone-200 shadow-sm overflow-hidden">
        @if($orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-stone-200 text-stone-400 uppercase text-[10px] tracking-wider font-semibold">
                            <th class="py-3">Order # & Date</th>
                            <th class="py-3">Customer</th>
                            @if(auth()->user()?->isAdmin())
                                <th class="py-3">Seller / Shop</th>
                            @endif
                            <th class="py-3">Ordered Items &amp; Images</th>
                            <th class="py-3">Payment</th>
                            <th class="py-3">Total Amount</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-right">Invoice</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($orders as $order)
                            <tr class="hover:bg-stone-50/60 transition-colors">
                                <td class="py-3.5 font-mono">
                                    <div class="font-bold text-stone-900">{{ $order->order_number }}</div>
                                    <div class="text-[10px] text-stone-400">ID #{{ $order->id }} • {{ $order->created_at->format('d M Y, h:i A') }}</div>
                                </td>
                                <td class="py-3.5">
                                    <div class="font-semibold text-stone-900">{{ $order->customer_name }}</div>
                                    <div class="text-[10px] text-stone-500">{{ $order->customer_phone }} • {{ $order->city }}</div>
                                </td>
                                @if(auth()->user()?->isAdmin())
                                    <td class="py-3.5">
                                        @if($order->collaborator)
                                            <div class="font-semibold text-[#00563f]">{{ $order->collaborator->shop_name }}</div>
                                            @if($order->collaborator->area)
                                                <div class="text-[10px] text-stone-500">{{ $order->collaborator->area->name }}, {{ $order->collaborator->area->district }}</div>
                                            @endif
                                        @else
                                            <span class="font-semibold text-stone-700">Main Store</span>
                                        @endif
                                    </td>
                                @endif
                                <td class="py-3.5">
                                    <div class="space-y-1.5 max-w-xs">
                                        @foreach($order->items as $oi)
                                            <div class="flex items-center gap-2">
                                                @if($oi->item?->image_url)
                                                    <img src="{{ $oi->item->image_url }}" alt="{{ $oi->item_name }}" class="w-9 h-9 rounded-lg object-cover border border-[#E8DFD1] flex-shrink-0 shadow-sm">
                                                @endif
                                                <div class="min-w-0">
                                                    <div class="font-semibold text-stone-900 truncate">{{ $oi->item_name }}</div>
                                                    <div class="text-[10px] text-stone-500">{{ $oi->purity }} • {{ number_format($oi->net_gold_weight, 2) }}g × {{ $oi->quantity }}</div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-3.5 space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-semibold uppercase text-[10px] text-stone-800">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ in_array($order->payment_status, ['paid', 'verified']) ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : ($order->payment_status === 'failed' ? 'bg-rose-100 text-rose-800 border border-rose-300' : 'bg-amber-100 text-amber-800 border border-amber-300') }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </div>
                                    @if($order->payment_method === 'advance_payment' || (float) $order->advance_paid > 0)
                                        <div class="p-1.5 rounded-lg bg-[#FAF7F2] border border-[#E8DFD1] text-[10px] space-y-0.5">
                                            <div class="font-bold {{ in_array($order->payment_status, ['paid', 'verified']) ? 'text-emerald-700' : 'text-amber-700' }}">
                                                Advance Status: {{ in_array($order->payment_status, ['paid', 'verified']) ? 'Advance Verified' : ($order->payment_status === 'failed' ? 'Advance Failed' : 'Advance Pending') }}
                                            </div>
                                            <div class="text-stone-700">Adv: ₹{{ number_format($order->advance_paid) }} • Bal: ₹{{ number_format($order->balance_due) }}</div>
                                            @if($order->advance_due_date)
                                                <div class="text-stone-500">Due: {{ $order->advance_due_date->format('d M Y') }}</div>
                                            @endif
                                        </div>
                                    @endif
                                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <select name="payment_status" onchange="this.form.submit()" class="text-[10px] px-2 py-1 border border-stone-300 rounded-lg bg-white font-semibold text-stone-800">
                                            <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pay: Pending</option>
                                            <option value="verified" {{ $order->payment_status === 'verified' ? 'selected' : '' }}>Pay: Verified</option>
                                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Pay: Paid</option>
                                            <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Pay: Failed</option>
                                        </select>
                                    </form>
                                    @if($order->payment_reference)
                                        <div class="text-[10px] font-mono text-stone-600">UTR: {{ $order->payment_reference }}</div>
                                    @endif
                                    @if($order->payment_proof)
                                        <a href="{{ route('admin.orders.payment_proof', $order->id) }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald_theme-700 hover:underline">
                                            <i class="fa-regular fa-image"></i> View Proof
                                        </a>
                                    @endif
                                </td>
                                <td class="py-3.5 font-serif font-bold text-base text-stone-950">
                                    {{ $order->formatted_total }}
                                    @if((float) $order->advance_paid > 0)
                                        <div class="text-[10px] font-sans font-semibold text-emerald-700">Adv: ₹{{ number_format($order->advance_paid) }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $order->status_badge }}">
                                        {{ ucfirst($order->order_status) }}
                                    </span>
                                </td>
                                <td class="py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @if(!in_array($order->payment_status, ['paid', 'verified']))
                                            <form action="{{ route('admin.orders.confirm_payment', $order->id) }}" method="POST" onsubmit="return confirm('Verify payment received for Order #{{ $order->order_number }}?');">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald_theme-700 hover:bg-emerald_theme-800 text-white font-bold inline-flex items-center gap-1.5 transition-colors shadow-sm" title="Verify Payment Manually">
                                                    <i class="fa-solid fa-check-double"></i>
                                                    <span>Verify Payment</span>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ \App\Services\WhatsAppNotificationService::customerPaymentQrUrl($order->customer_phone, $order->customer_name, $order->order_number, (float) $order->grand_total, 'Jewellery Order', $order) }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold inline-flex items-center gap-1.5 transition-colors shadow-sm" title="Message Customer on WhatsApp">
                                            <i class="fa-brands fa-whatsapp"></i>
                                            <span>WhatsApp</span>
                                        </a>
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-gold-100 text-stone-700 hover:text-gold-900 font-semibold inline-flex items-center gap-1.5 transition-colors">
                                            <i class="fa-solid fa-file-invoice"></i>
                                            <span>View Invoice</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @else
            <div class="p-12 text-center text-xs text-stone-500">
                No orders found. When customers place orders through the storefront, they will be listed here with locked gold rates.
            </div>
        @endif
    </div>
</div>
@endsection
