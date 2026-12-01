@extends('layouts.admin')

@section('title', 'Jewellery Products Inventory')
@section('page_title', 'Jewellery Inventory & Pricing')

@section('content')
<div class="space-y-6">
    <!-- Header with Add Button -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif font-bold text-xl text-stone-900">Jewellery Catalogue</h3>
            <p class="text-xs text-stone-500">All prices below are calculated live at today's rate (22K: ₹{{ number_format(\App\Models\MetalRate::getRate('gold', '22K')) }}/g)</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-stone-950 font-bold rounded-xl text-xs uppercase tracking-wider transition-all shadow flex items-center gap-1.5 self-start sm:self-auto">
            <i class="fa-solid fa-plus"></i>
            <span>Add Jewellery Item</span>
        </a>
    </div>

    <!-- Quick Category Filter Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none text-xs">
        <a href="{{ route('admin.products.index', request()->except('category_id', 'page')) }}"
           class="px-3.5 py-1.5 rounded-full font-semibold whitespace-nowrap transition border {{ !request('category_id') ? 'bg-[#00563f] text-white border-[#00563f] shadow' : 'bg-white text-stone-700 border-stone-200 hover:bg-stone-50' }}">
            All Categories
        </a>
        @foreach($categories as $c)
            <a href="{{ route('admin.products.index', array_merge(request()->except('page'), ['category_id' => $c->id])) }}"
               class="px-3.5 py-1.5 rounded-full font-semibold whitespace-nowrap transition border {{ request('category_id') == $c->id ? 'bg-[#00563f] text-white border-[#00563f] shadow' : 'bg-white text-stone-700 border-stone-200 hover:bg-stone-50' }}">
                <i class="fa-solid {{ $c->icon ?? 'fa-gem' }} mr-1 text-gold-500"></i>
                {{ $c->name }}
            </a>
        @endforeach
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl p-4 border border-stone-200 shadow-sm flex flex-wrap items-center justify-between gap-3 text-xs">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative w-64">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or SKU..." class="w-full pl-8 pr-3 py-1.5 border border-stone-300 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-gold-500">
                <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2 text-stone-400 text-xs"></i>
            </div>

            <select name="category_id" onchange="this.form.submit()" class="px-3 py-1.5 border border-stone-300 rounded-lg text-xs focus:outline-none">
                <option value="">All Categories</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>

            <select name="touch_category_id" onchange="this.form.submit()" class="px-3 py-1.5 border border-emerald-300 rounded-lg text-xs focus:outline-none bg-emerald-50/50 text-emerald-950 font-medium">
                <option value="">All Touch Benchmarks</option>
                @foreach($touchCategories as $tc)
                    <option value="{{ $tc->id }}" {{ request('touch_category_id') == $tc->id ? 'selected' : '' }}>{{ $tc->effective_touch_label }} ({{ $tc->name }})</option>
                @endforeach
            </select>

            <select name="purity" onchange="this.form.submit()" class="px-3 py-1.5 border border-stone-300 rounded-lg text-xs focus:outline-none">
                <option value="">All Purities</option>
                <option value="22K" {{ request('purity') === '22K' ? 'selected' : '' }}>22K</option>
                <option value="24K" {{ request('purity') === '24K' ? 'selected' : '' }}>24K</option>
                <option value="18K" {{ request('purity') === '18K' ? 'selected' : '' }}>18K</option>
            </select>

            @if(request()->anyFilled(['search', 'category_id', 'touch_category_id', 'purity']))
                <a href="{{ route('admin.products.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>

        <span class="text-stone-500">Total: <strong>{{ $items->total() }}</strong> pieces</span>
    </div>

    <!-- Inventory Table -->
    <div class="bg-white rounded-3xl p-6 border border-stone-200 shadow-sm overflow-hidden">
        @if($items->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-stone-200 text-stone-400 uppercase text-[10px] tracking-wider font-semibold">
                            <th class="py-3">Jewellery Item</th>
                            <th class="py-3">Category</th>
                            <th class="py-3">Purity & Hallmark</th>
                            <th class="py-3">Weights (Gross / Net)</th>
                            <th class="py-3">Making Charge</th>
                            <th class="py-3">Live Total Price</th>
                            <th class="py-3">Stock</th>
                            <th class="py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($items as $item)
                            @php $calc = $item->price_breakdown; @endphp
                            <tr class="hover:bg-stone-50/60 transition-colors">
                                <td class="py-3.5 pr-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl bg-stone-100 overflow-hidden flex-shrink-0 border border-stone-200">
                                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <div class="font-bold text-stone-900 text-sm hover:text-gold-700">
                                                <a href="{{ route('jewellery.products.show', $item->slug) }}" target="_blank">
                                                    {{ $item->name }}
                                                </a>
                                            </div>
                                            <div class="text-[10px] font-mono text-stone-400">SKU: {{ $item->sku }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 font-semibold text-stone-700">
                                    <div class="font-bold text-stone-900">{{ $item->category?->name }}</div>
                                    @if($item->touchCategory || $item->touch_value)
                                        <div class="mt-1">
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                <i class="fa-solid fa-stamp text-[9px] text-emerald-600"></i>
                                                <span>{{ $item->touchCategory?->effective_touch_label ?? $item->effective_touch_label }}</span>
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3.5">
                                    <div class="font-bold text-gold-900">{{ $item->purity }}</div>
                                    @if($item->hallmark_certified)
                                        <div class="text-[10px] text-emerald-700 font-medium">HUID: {{ $item->huid_code ?? 'BIS916' }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5">
                                    <div class="font-bold text-stone-900">Net: {{ number_format($item->net_gold_weight, 3) }}g</div>
                                    <div class="text-[10px] text-stone-400">Gross: {{ number_format($item->gross_weight, 3) }}g | St: {{ number_format($item->stone_weight, 3) }}g</div>
                                </td>
                                <td class="py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-gold-100 text-gold-900">
                                        {{ $item->effective_making_charge_label }}
                                    </span>
                                </td>
                                <td class="py-3.5">
                                    <div class="font-serif font-bold text-base text-stone-950">{{ $calc['formatted_final_price'] }}</div>
                                    <div class="text-[10px] text-stone-400">Gold: ₹{{ number_format($calc['gold_amount']) }} + Mk: ₹{{ number_format($calc['making_charge_amount']) }}</div>
                                </td>
                                <td class="py-3.5">
                                    @if($item->stock_quantity > 0)
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-semibold">
                                            {{ $item->stock_quantity }} in stock
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-semibold">
                                            Out of stock
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('jewellery.products.show', $item->slug) }}" target="_blank" class="p-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-600" title="View Customer Page">
                                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        </a>
                                        <a href="{{ route('admin.products.edit', $item->id) }}" class="p-1.5 rounded-lg bg-stone-100 hover:bg-gold-100 text-stone-700 hover:text-gold-900" title="Edit Item">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this jewellery piece?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg bg-stone-100 hover:bg-rose-100 text-stone-400 hover:text-rose-700" title="Delete">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $items->links() }}
            </div>
        @else
            <div class="p-12 text-center text-xs text-stone-500">
                No jewellery items found matching criteria.
            </div>
        @endif
    </div>
</div>
@endsection
