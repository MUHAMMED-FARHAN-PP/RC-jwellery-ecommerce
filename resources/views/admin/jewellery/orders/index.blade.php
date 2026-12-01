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
        <a href="{{ route('admin.orders.index') }}" class="px-3.5 py-1.5 rounded-xl font-semibold transition-colors {{ !request('status') ? 'bg-stone-900 text-white' : 'bg-white text-stone-700 hover:bg-stone-100 border border-stone-200' }}">
            All Orders ({{ $counts['all'] }})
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
                                <td class="py-3.5">
                                    <span class="font-semibold uppercase text-[10px] text-stone-800">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                                    <div class="text-[10px] {{ $order->payment_status === 'paid' ? 'text-emerald-700 font-semibold' : 'text-amber-700' }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </div>
                                </td>
                                <td class="py-3.5 font-serif font-bold text-base text-stone-950">
                                    {{ $order->formatted_total }}
                                </td>
                                <td class="py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $order->status_badge }}">
                                        {{ ucfirst($order->order_status) }}
                                    </span>
                                </td>
                                <td class="py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @if($order->payment_status !== 'paid')
                                            <form action="{{ route('admin.orders.confirm_payment', $order->id) }}" method="POST" onsubmit="return confirm('Confirm payment received for Order #{{ $order->order_number }}?');">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald_theme-700 hover:bg-emerald_theme-800 text-white font-bold inline-flex items-center gap-1.5 transition-colors shadow-sm" title="Confirm Payment Manually">
                                                    <i class="fa-solid fa-check-double"></i>
                                                    <span>Confirm Paid</span>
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
