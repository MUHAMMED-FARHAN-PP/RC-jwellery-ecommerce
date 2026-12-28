@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'Jewellery Business Overview')

@section('content')
<div class="space-y-8">
    <!-- 1. LIVE GOLD & METAL RATES STATUS BANNER (ROYAL EMERALD & GOLD) -->
    <div class="bg-gradient-to-br from-[#003a2b] via-[#00291e] to-[#001711] rounded-3xl p-6 sm:p-8 text-white border border-gold-400/40 shadow-xl relative overflow-hidden">
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-gold-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-gold-400/20">
            <div>
                <span class="text-[10px] font-bold text-gold-300 uppercase tracking-[0.2em]">Active Market Rates</span>
                <h3 class="font-serif text-xl sm:text-2xl font-bold text-white mt-0.5">Today's Live Gram Rates</h3>
            </div>
            @if(auth()->user()?->isSuperAdmin())
            <a href="{{ route('admin.metal-rates.index') }}" class="px-4 py-2 bg-gradient-to-r from-gold-400 to-gold-600 hover:from-gold-300 hover:to-gold-500 text-[#001f17] font-bold rounded-xl text-xs flex items-center gap-1.5 transition-all self-start sm:self-auto shadow-md">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Today's Rates</span>
            </a>
            @endif
        </div>

        <div class="relative z-10 grid grid-cols-2 sm:grid-cols-6 gap-3 mt-5 text-center">
            <div class="p-3.5 rounded-2xl bg-[#001610]/85 border border-gold-400/30 shadow-inner">
                <div class="text-[10px] text-stone-300">24K Pure Gold</div>
                <div class="text-lg font-bold text-gold-300 mt-1">₹{{ number_format($rate24k) }} <span class="text-xs font-normal text-stone-400">/g</span></div>
                <div class="text-[10px] text-stone-400 mt-0.5">Retail Board Rate</div>
            </div>
            <div class="p-3.5 rounded-2xl bg-gradient-to-b from-gold-500/20 to-[#001610]/90 border border-gold-400/50 shadow-inner">
                <div class="text-[10px] text-gold-300 font-semibold">22K Standard Gold</div>
                <div class="text-lg font-bold text-white mt-1">₹{{ number_format($rate22k) }} <span class="text-xs font-normal text-stone-300">/g</span></div>
                <div class="text-[10px] text-gold-300 mt-0.5">BIS 916 Hallmark</div>
            </div>
            <div class="p-3.5 rounded-2xl bg-emerald_theme-700/45 border border-emerald-400/40 shadow-inner">
                <div class="text-[10px] text-emerald-200 font-bold uppercase">24K Cash Cut Bhav</div>
                <div class="text-lg font-black text-emerald-300 mt-1">₹{{ number_format($cashCutRate24k) }} <span class="text-xs font-normal text-stone-300">/g</span></div>
                <div class="text-[10px] text-emerald-200 mt-0.5">Spot Discount Rate</div>
            </div>
            <div class="p-3.5 rounded-2xl bg-amber-500/15 border border-amber-400/40 shadow-inner">
                <div class="text-[10px] text-amber-200 font-bold uppercase">Old Gold Buying</div>
                <div class="text-lg font-black text-amber-300 mt-1">₹{{ number_format($oldGoldBuyingRate24k) }} <span class="text-xs font-normal text-stone-300">/g</span></div>
                <div class="text-[10px] text-amber-200 mt-0.5">Fine Scrap Rate</div>
            </div>
            <div class="p-3.5 rounded-2xl bg-[#001610]/85 border border-gold-400/30 shadow-inner">
                <div class="text-[10px] text-stone-300">18K Diamond Gold</div>
                <div class="text-lg font-bold text-gold-300 mt-1">₹{{ number_format($rate18k) }} <span class="text-xs font-normal text-stone-400">/g</span></div>
                <div class="text-[10px] text-stone-400 mt-0.5">Diamond Jewels</div>
            </div>
            <div class="p-3.5 rounded-2xl bg-[#001610]/85 border border-emerald_theme-700/50 shadow-inner">
                <div class="text-[10px] text-stone-300">Pure Silver (99.9%)</div>
                <div class="text-lg font-bold text-stone-100 mt-1">₹{{ number_format($rateSilver) }} <span class="text-xs font-normal text-stone-400">/g</span></div>
                <div class="text-[10px] text-stone-400 mt-0.5">Fine Silver</div>
            </div>
        </div>
    </div>

    <!-- 2. INVENTORY & FINANCIAL KPIS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Stock Gold Weight -->
        <div class="bg-[#FFFDF9] rounded-2xl p-5 border border-[#E8DFD1] hover:border-gold-400/70 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
            <div>
                <div class="text-xs text-[#4a5f54] font-semibold">In-Stock Gold Weight</div>
                <div class="font-serif font-bold text-2xl text-[#00281e] mt-1">{{ number_format($totalStockGoldGrams, 2) }} <span class="text-sm font-sans font-normal text-stone-500">grams</span></div>
                <div class="text-[10px] text-gold-700 font-semibold mt-1">~{{ number_format($totalStockGoldGrams / 8, 1) }} Pavan / Sovereigns</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gold-100 text-gold-700 border border-gold-300/60 flex items-center justify-center text-xl shadow-sm">
                <i class="fa-solid fa-scale-balanced"></i>
            </div>
        </div>

        <!-- Inventory Market Value At Today's Rate -->
        <div class="bg-[#FFFDF9] rounded-2xl p-5 border border-[#E8DFD1] hover:border-emerald_theme-500/60 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
            <div>
                <div class="text-xs text-[#4a5f54] font-semibold">Total Inventory Value</div>
                <div class="font-serif font-bold text-2xl text-emerald_theme-700 mt-1">₹{{ number_format($totalInventoryValue) }}</div>
                <div class="text-[10px] text-stone-500 mt-1">At Today's Dynamic Rates</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald_theme-50 text-emerald_theme-700 border border-emerald_theme-200 flex items-center justify-center text-xl shadow-sm">
                <i class="fa-solid fa-vault"></i>
            </div>
        </div>

        <!-- Total Products / Designs -->
        <div class="bg-[#FFFDF9] rounded-2xl p-5 border border-[#E8DFD1] hover:border-gold-400/70 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
            <div>
                <div class="text-xs text-[#4a5f54] font-semibold">Jewellery Designs</div>
                <div class="font-serif font-bold text-2xl text-[#00281e] mt-1">{{ $totalProducts }} <span class="text-sm font-sans font-normal text-stone-500">Items</span></div>
                <div class="text-[10px] text-emerald_theme-700 font-medium mt-1">Across {{ $totalCategories }} Categories</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#F5EFEB] text-emerald_theme-700 border border-[#E8DFD1] flex items-center justify-center text-xl shadow-sm">
                <i class="fa-solid fa-gem text-gold-600"></i>
            </div>
        </div>

        <!-- Customer Orders & Revenue -->
        <div class="bg-[#FFFDF9] rounded-2xl p-5 border border-[#E8DFD1] hover:border-gold-400/70 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
            <div>
                <div class="text-xs text-[#4a5f54] font-semibold">Customer Orders</div>
                <div class="font-serif font-bold text-2xl text-[#00281e] mt-1">{{ $totalOrders }} <span class="text-sm font-sans font-normal text-stone-500">Orders</span></div>
                <div class="text-[10px] text-amber-700 font-semibold mt-1">{{ $pendingOrders }} Pending Dispatch</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center text-xl shadow-sm">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
        </div>
    </div>

    <!-- 2.5 SPECIAL BUSINESS MODULES: 24K CASH CUTTING & OLD GOLD (EMERALD THEME) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- PAUSED: Investment Schemes Card
        <div class="bg-gradient-to-br from-emerald_theme-900 to-emerald_theme-800 rounded-3xl p-6 text-white shadow-md flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="w-10 h-10 rounded-2xl bg-gold-400 text-emerald_theme-950 flex items-center justify-center text-lg font-bold">
                        <i class="fa-solid fa-piggy-bank"></i>
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full bg-white/20 text-gold-300 text-[10px] font-bold uppercase">
                        11 + 1 Savings
                    </span>
                </div>
                <h4 class="font-serif font-bold text-lg text-white">Swarna Nidhi Schemes</h4>
                <div class="mt-3 space-y-1.5 text-xs text-stone-200">
                    <div class="flex justify-between">
                        <span class="text-stone-300">Active Accounts:</span>
                        <strong class="text-white">{{ $activeSchemeAccounts }} of {{ $totalSchemeAccounts }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-300">Total Deposits:</span>
                        <strong class="text-gold-300 font-bold">₹{{ number_format($totalSchemeDeposited) }}</strong>
                    </div>
                    <div class="text-[11px] text-emerald-200 pt-1">
                        Full Aadhaar, Nominee & Bank KYC protection
                    </div>
                </div>
            </div>
            <div class="mt-5 pt-4 border-t border-white/10">
                <a href="{{ route('admin.schemes.index') }}" class="w-full py-2 px-3 rounded-xl bg-gold-500 hover:bg-gold-400 text-emerald_theme-950 font-bold text-xs flex items-center justify-center gap-1.5 transition">
                    <span>Manage Scheme Accounts</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
        --}}

        <!-- 2. 24K Cash Cutting Bullion -->
        <div class="bg-gradient-to-br from-emerald_theme-900 to-emerald_theme-800 rounded-3xl p-6 text-white shadow-md flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="w-10 h-10 rounded-2xl bg-gold-400 text-emerald_theme-950 flex items-center justify-center text-lg font-bold">
                        <i class="fa-solid fa-tag"></i>
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full bg-gold-400/20 text-gold-300 text-[10px] font-bold uppercase">
                        Wholesale Spot
                    </span>
                </div>
                <h4 class="font-serif font-bold text-lg text-white">24K Cash Cutting Desk</h4>
                <div class="mt-3 space-y-1.5 text-xs text-stone-200">
                    <div class="flex justify-between">
                        <span class="text-stone-300">Total Bookings:</span>
                        <strong class="text-white">{{ $totalCashCuttingBookings }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-300">Bullion Weight:</span>
                        <strong class="text-gold-300 font-bold">{{ number_format($totalCashCuttingWeight, 2) }} g</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-300">Active Cash Bhav:</span>
                        <strong class="text-white">₹{{ number_format($cashCutRate24k) }}/g</strong>
                    </div>
                </div>
            </div>
            <div class="mt-5 pt-4 border-t border-white/10">
                <a href="{{ route('admin.cash_cutting.index') }}" class="w-full py-2 px-3 rounded-xl bg-white/20 hover:bg-white/30 text-white font-bold text-xs flex items-center justify-center gap-1.5 transition border border-white/20">
                    <span>Manage Cash Cutting Bhav</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>

        <!-- 3. Old Gold Scrap Exchange -->
        <div class="bg-gradient-to-br from-emerald_theme-900 to-emerald_theme-800 rounded-3xl p-6 text-white shadow-md flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="w-10 h-10 rounded-2xl bg-gold-400 text-emerald_theme-950 flex items-center justify-center text-lg font-bold">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full bg-white/20 text-gold-300 text-[10px] font-bold uppercase">
                        XRF Karatmeter
                    </span>
                </div>
                <h4 class="font-serif font-bold text-lg text-white">Old Gold Exchange Desk</h4>
                <div class="mt-3 space-y-1.5 text-xs text-stone-200">
                    <div class="flex justify-between">
                        <span class="text-stone-300">Total Evaluations:</span>
                        <strong class="text-white">{{ $totalOldGoldEvaluations }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-300">Buying Rate (24K):</span>
                        <strong class="text-gold-300 font-bold">₹{{ number_format($oldGoldBuyingRate24k) }}/g</strong>
                    </div>
                    <div class="text-[11px] text-emerald-200 pt-1">
                        Computerized melt & purity testing ledger
                    </div>
                </div>
            </div>
            <div class="mt-5 pt-4 border-t border-white/10">
                <a href="{{ route('admin.old_gold.index') }}" class="w-full py-2 px-3 rounded-xl bg-white/20 hover:bg-white/30 text-white font-bold text-xs flex items-center justify-center gap-1.5 transition border border-white/20">
                    <span>Manage Scrap Buying</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- 3. CATEGORIES & MAKING CHARGES QUICK OVERVIEW -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200 shadow-sm space-y-4">
        <div class="flex items-center justify-between border-b border-stone-100 pb-3">
            <div>
                <h3 class="font-serif font-bold text-lg text-stone-900">Categories & Their Making Charges</h3>
                <p class="text-xs text-stone-500">Each category has its own distinct making charge formula applied automatically</p>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="text-xs font-bold text-gold-700 hover:text-gold-900">
                Manage All Categories &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach($categories as $cat)
                <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1.5 text-stone-700 font-bold text-xs mb-1">
                            <i class="fa-solid {{ $cat->icon ?? 'fa-gem' }} text-gold-600 text-xs"></i>
                            <span class="truncate">{{ $cat->name }}</span>
                        </div>
                        <div class="text-[10px] text-stone-500">{{ $cat->items_count }} items</div>
                    </div>
                    <div class="mt-3 pt-2 border-t border-stone-200 flex flex-col gap-1 items-start">
                        @if($cat->touch_label)
                            <span class="text-[10px] font-bold text-emerald_theme-900 bg-emerald_theme-100 px-2 py-0.5 rounded-full inline-block border border-emerald_theme-300">
                                {{ $cat->touch_label }}
                            </span>
                        @endif
                        <span class="text-[10px] font-bold text-stone-800 bg-stone-200/80 px-2 py-0.5 rounded-full inline-block">
                            {{ $cat->making_charge_label }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 4. RECENT ORDERS & INQUIRIES TABLES (2 COLS) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Recent Orders (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-stone-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h3 class="font-serif font-bold text-lg text-stone-900">Recent Customer Orders</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-gold-700 hover:underline">
                    View All Orders &rarr;
                </a>
            </div>

            @if($recentOrders->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="text-stone-400 uppercase text-[10px] border-b border-stone-100 font-semibold">
                                <th class="pb-2">Order #</th>
                                <th class="pb-2">Customer</th>
                                <th class="pb-2">Total</th>
                                <th class="pb-2">Payment / Advance</th>
                                <th class="pb-2">Status</th>
                                <th class="pb-2 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach($recentOrders as $order)
                                <tr>
                                    <td class="py-3 font-mono font-semibold text-stone-900">{{ $order->order_number }}</td>
                                    <td class="py-3">
                                        <div class="font-medium text-stone-800">{{ $order->customer_name }}</div>
                                        <div class="text-[10px] text-stone-400">{{ $order->city }}</div>
                                        @if(auth()->user()?->isAdmin())
                                            <div class="text-[10px] font-semibold text-[#00563f]">Seller: {{ $order->collaborator?->shop_name ?? 'Main Store' }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 font-serif font-bold text-stone-950">{{ $order->formatted_total }}</td>
                                    <td class="py-3 space-y-0.5">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ in_array($order->payment_status, ['paid', 'verified']) ? 'bg-emerald-100 text-emerald-800' : ($order->payment_status === 'failed' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                            Pay: {{ ucfirst($order->payment_status) }}
                                        </span>
                                        @if($order->payment_method === 'advance_payment' || (float) $order->advance_paid > 0)
                                            <div class="text-[10px] font-semibold {{ in_array($order->payment_status, ['paid', 'verified']) ? 'text-emerald-700' : 'text-amber-700' }}">
                                                Adv: ₹{{ number_format($order->advance_paid) }} ({{ in_array($order->payment_status, ['paid', 'verified']) ? 'Verified' : 'Pending' }})
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $order->status_badge }}">
                                            {{ ucfirst($order->order_status) }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="p-1.5 text-stone-500 hover:text-gold-700">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 text-center text-xs text-stone-500">
                    No orders placed yet. Orders will appear here with live gold rates locked at purchase time.
                </div>
            @endif
        </div>

        <!-- Recent Customer Inquiries (5 cols) -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-stone-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h3 class="font-serif font-bold text-lg text-stone-900">Custom Design Inquiries</h3>
                <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-semibold text-gold-700 hover:underline">
                    View All &rarr;
                </a>
            </div>

            @if($recentInquiries->count() > 0)
                <div class="space-y-3">
                    @foreach($recentInquiries as $inq)
                        <div class="p-3 bg-stone-50 rounded-2xl border border-stone-200/80 text-xs space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-stone-900">{{ $inq->name }}</span>
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $inq->status === 'new' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ ucfirst($inq->status) }}
                                </span>
                            </div>
                            <div class="text-[11px] text-stone-500">Phone: <strong>{{ $inq->phone }}</strong></div>
                            @if($inq->item)
                                <div class="text-[11px] text-gold-800 font-medium">Item: {{ $inq->item->name }}</div>
                            @endif
                            @if($inq->message)
                                <p class="text-[11px] text-stone-600 line-clamp-2 italic">"{{ $inq->message }}"</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-8 text-center text-xs text-stone-500">
                    No inquiries received yet. Customer quote and sizing requests will appear here.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
