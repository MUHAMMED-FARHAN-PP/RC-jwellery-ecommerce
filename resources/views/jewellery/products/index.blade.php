@extends('layouts.jewellery')

@section('title', ($currentCategory ? $currentCategory->name . ' - ' : '') . 'All Jewellery - RC Jewellery')

@section('content')
<div class="py-10 bg-[#FAF7F2] min-h-screen text-[#00281e]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header & Breadcrumb -->
        <div class="mb-8">
            <div class="flex items-center gap-2 text-xs text-[#556960] mb-2">
                <a href="{{ route('jewellery.home') }}" class="hover:text-[#00563f]">Home</a>
                <span>/</span>
                <span class="text-[#00563f] font-semibold">{{ $currentCategory ? $currentCategory->name : 'All Jewellery' }}</span>
            </div>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#00281e]">
                        {{ $currentCategory ? $currentCategory->name : 'Exquisite Jewellery Collection' }}
                    </h1>
                    <p class="text-xs sm:text-sm text-[#4a5f54] mt-1 max-w-2xl">
                        {{ $currentCategory ? $currentCategory->description : 'Browse all handcrafted gold & diamond jewellery. Dynamic prices calculated with today\'s gold rates and honest category making charges.' }}
                    </p>
                </div>

                @if($currentCategory)
                    <div class="p-3 bg-[#FFFDF9] rounded-xl border border-[#E8DFD1] shadow flex items-center gap-3">
                        <div class="text-xs">
                            <div class="text-[#556960] font-medium">Category:</div>
                            <div class="text-[#00563f] font-bold">{{ $currentCategory->name }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Catalog Layout: Filters Sidebar + Products Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar Filters (Pearl Cream Card) -->
            <div class="lg:col-span-1">
                <div class="bg-[#FFFDF9] rounded-2xl p-5 shadow-lg border border-[#E8DFD1] space-y-6 sticky top-28 text-[#00281e]">
                    <div class="flex items-center justify-between border-b border-[#E8DFD1] pb-3">
                        <span class="font-serif font-bold text-base text-[#00281e]">Filters</span>
                        @if(request()->anyFilled(['category', 'purity', 'weight_range', 'gender', 'q']))
                            <a href="{{ route('jewellery.products.index') }}" class="text-[11px] font-semibold text-[#00563f] hover:underline">
                                Clear All
                            </a>
                        @endif
                    </div>

                    <form action="{{ route('jewellery.products.index') }}" method="GET" class="space-y-5 text-xs">
                        @if(request('q'))
                            <input type="hidden" name="q" value="{{ request('q') }}">
                        @endif

                        <!-- Filter: Categories -->
                        <div>
                            <label class="block font-bold text-[#00563f] mb-2 uppercase tracking-wider text-[11px]">Categories</label>
                            <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                                <a href="{{ route('jewellery.products.index', request()->except('category', 'page')) }}" class="flex items-center justify-between py-1.5 px-2 rounded hover:bg-[#FAF7F2] {{ !request('category') ? 'bg-[#E8F3EE] text-[#00563f] font-bold border border-emerald-300' : 'text-[#2d473e]' }}">
                                    <span>All Categories</span>
                                </a>
                                @foreach($categories as $cat)
                                    <a href="{{ route('jewellery.products.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}" class="flex items-center justify-between py-1.5 px-2 rounded hover:bg-[#FAF7F2] {{ request('category') === $cat->slug ? 'bg-[#E8F3EE] text-[#00563f] font-bold border border-emerald-300' : 'text-[#2d473e]' }}">
                                        <span>{{ $cat->name }}</span>
                                        <span class="text-[10px] text-[#556960]">({{ $cat->active_items_count }})</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Filter: Purity -->
                        <div>
                            <label class="block font-bold text-[#00563f] mb-2 uppercase tracking-wider text-[11px]">Gold Purity</label>
                            <div class="grid grid-cols-2 gap-1.5">
                                @foreach(['22K', '24K', '18K', '14K'] as $p)
                                    <a href="{{ route('jewellery.products.index', array_merge(request()->except('page'), ['purity' => request('purity') === $p ? null : $p])) }}"
                                       class="py-1.5 px-2 text-center rounded border transition-colors {{ request('purity') === $p ? 'bg-[#00563f] text-white font-bold border-[#00563f]' : 'bg-[#FAF7F2] border-[#D8CEBC] text-[#2d473e] hover:bg-[#F5EFEB]' }}">
                                        {{ $p }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Filter: Weight Range -->
                        <div>
                            <label class="block font-bold text-[#00563f] mb-2 uppercase tracking-wider text-[11px]">Gold Weight (Grams)</label>
                            <div class="space-y-1">
                                @php
                                    $ranges = [
                                        '0-5' => 'Under 5 Grams',
                                        '5-10' => '5g to 10g (~1 Pavan)',
                                        '10-20' => '10g to 20g',
                                        '20-50' => '20g to 50g',
                                        '50+' => '50g+ Heavy Bridal',
                                    ];
                                @endphp
                                @foreach($ranges as $val => $label)
                                    <a href="{{ route('jewellery.products.index', array_merge(request()->except('page'), ['weight_range' => request('weight_range') === $val ? null : $val])) }}"
                                       class="flex items-center gap-2 py-1.5 px-2 rounded hover:bg-[#FAF7F2] {{ request('weight_range') === $val ? 'bg-[#E8F3EE] text-[#00563f] font-bold border border-emerald-300' : 'text-[#2d473e]' }}">
                                        <i class="fa-regular {{ request('weight_range') === $val ? 'fa-circle-check text-[#00563f]' : 'fa-circle text-stone-400' }} text-[11px]"></i>
                                        <span>{{ $label }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Filter: Gender -->
                        <div>
                            <label class="block font-bold text-[#00563f] mb-2 uppercase tracking-wider text-[11px]">Gender</label>
                            <div class="grid grid-cols-2 gap-1.5">
                                @foreach(['women' => 'Women', 'men' => 'Men', 'unisex' => 'Unisex'] as $gVal => $gLabel)
                                    <a href="{{ route('jewellery.products.index', array_merge(request()->except('page'), ['gender' => request('gender') === $gVal ? null : $gVal])) }}"
                                       class="py-1.5 px-2 text-center rounded border transition-colors {{ request('gender') === $gVal ? 'bg-[#00563f] text-white font-bold border-[#00563f]' : 'bg-[#FAF7F2] border-[#D8CEBC] text-[#2d473e] hover:bg-[#F5EFEB]' }}">
                                        {{ $gLabel }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Products Grid & Sort -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Category Quick Navigation Bar -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
                    <a href="{{ route('jewellery.products.index', request()->except('category', 'page')) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition border {{ !request('category') ? 'bg-[#00563f] text-white border-[#00563f] shadow' : 'bg-[#FFFDF9] text-stone-700 border-[#E8DFD1] hover:bg-[#FAF7F2]' }}">
                        <i class="fa-solid fa-shapes mr-1.5 text-gold-500"></i>All Jewellery
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('jewellery.category.show', $cat->slug) }}"
                           class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition border {{ request('category') === $cat->slug ? 'bg-[#00563f] text-white border-[#00563f] shadow' : 'bg-[#FFFDF9] text-stone-700 border-[#E8DFD1] hover:bg-[#FAF7F2]' }}">
                            <i class="fa-solid {{ $cat->icon ?? 'fa-gem' }} mr-1.5 text-gold-500"></i>
                            {{ $cat->name }}
                            <span class="ml-1 text-[10px] opacity-75">({{ $cat->active_items_count }})</span>
                        </a>
                    @endforeach
                </div>

                <!-- Sorting Bar -->
                <div class="bg-[#FFFDF9] rounded-2xl p-4 shadow-sm border border-[#E8DFD1] flex flex-wrap items-center justify-between gap-3 text-xs text-[#00281e]">
                    <span class="text-[#4a5f54] font-medium">
                        Showing <strong class="text-[#00563f]">{{ $items->total() }}</strong> jewellery designs
                    </span>

                    <div class="flex items-center gap-2">
                        <span class="text-[#556960]">Sort by:</span>
                        <div class="flex flex-wrap gap-1">
                            <a href="{{ route('jewellery.products.index', array_merge(request()->except('sort', 'page'), ['sort' => 'latest'])) }}"
                               class="px-2.5 py-1 rounded-lg {{ !request('sort') || request('sort') === 'latest' ? 'bg-[#00563f] text-white font-semibold' : 'bg-[#FAF7F2] text-[#2d473e] hover:bg-[#F5EFEB] border border-[#D8CEBC]' }}">
                                Latest
                            </a>
                            <a href="{{ route('jewellery.products.index', array_merge(request()->except('sort', 'page'), ['sort' => 'weight_asc'])) }}"
                               class="px-2.5 py-1 rounded-lg {{ request('sort') === 'weight_asc' ? 'bg-[#00563f] text-white font-semibold' : 'bg-[#FAF7F2] text-[#2d473e] hover:bg-[#F5EFEB] border border-[#D8CEBC]' }}">
                                Weight: Low to High
                            </a>
                            <a href="{{ route('jewellery.products.index', array_merge(request()->except('sort', 'page'), ['sort' => 'weight_desc'])) }}"
                               class="px-2.5 py-1 rounded-lg {{ request('sort') === 'weight_desc' ? 'bg-[#00563f] text-white font-semibold' : 'bg-[#FAF7F2] text-[#2d473e] hover:bg-[#F5EFEB] border border-[#D8CEBC]' }}">
                                Weight: High to Low
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                @if($items->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($items as $item)
                            @php
                                $calc = $item->price_breakdown;
                            @endphp
                            <div class="bg-[#FFFDF9] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-[#E8DFD1] hover:border-[#00563f]/60 transition-all flex flex-col luxury-card group">
                                <!-- Image -->
                                <div class="relative h-60 bg-[#F5EFEB] overflow-hidden">
                                    <a href="{{ route('jewellery.products.show', $item->slug) }}">
                                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-106 transition-transform duration-500">
                                    </a>

                                    <div class="absolute top-3 left-3 bg-[#00241b]/80 backdrop-blur-sm text-gold-300 text-[10px] font-bold px-2.5 py-1 rounded-full border border-gold-500/40 shadow">
                                        {{ $item->purity }} BIS
                                    </div>

                                    @if($item->hallmark_certified)
                                        <div class="absolute top-3 right-3 bg-[#00241b]/80 backdrop-blur-sm text-emerald-300 text-[10px] font-semibold px-2 py-0.5 rounded-full border border-emerald-400/40 shadow">
                                            HUID
                                        </div>
                                    @endif

                                    <div class="absolute bottom-3 left-3 bg-[#FFFDF9]/95 backdrop-blur-sm text-[#00281e] text-[11px] font-semibold px-2.5 py-0.5 rounded-full shadow border border-[#E8DFD1]">
                                        Net: <strong class="text-[#00563f]">{{ number_format($item->net_gold_weight, 3) }}g</strong>
                                    </div>
                                </div>

                                <!-- Body -->
                                <div class="p-5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="text-[10px] font-semibold text-[#00563f] tracking-wider uppercase mb-1">
                                            {{ $item->category?->name }}
                                        </div>
                                        <h3 class="font-serif font-bold text-base text-[#00281e] group-hover:text-[#00563f] transition-colors line-clamp-1">
                                            <a href="{{ route('jewellery.products.show', $item->slug) }}">
                                                {{ $item->name }}
                                            </a>
                                        </h3>
                                        <div class="text-[10px] text-[#556960] font-mono mt-0.5">SKU: {{ $item->sku }}</div>

                                        <!-- Breakdown summary -->
                                        <div class="mt-3 p-2 bg-[#FAF7F2] rounded-xl border border-[#E8DFD1] text-[11px] space-y-1">
                                            <div class="flex justify-between text-[#556960]">
                                                <span>Gold Cost:</span>
                                                <span class="font-medium text-[#00281e]">₹{{ number_format($calc['gold_amount']) }}</span>
                                            </div>
                                            <div class="flex justify-between text-[#556960]">
                                                <span>Making ({{ $item->effective_making_charge_label }}):</span>
                                                <span class="font-medium text-[#00563f]">₹{{ number_format($calc['making_charge_amount']) }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Price & Cart -->
                                    <div class="mt-4 pt-3 border-t border-[#E8DFD1] flex items-center justify-between">
                                        <div>
                                            <div class="text-[10px] text-[#556960]">Total Incl. 3% GST</div>
                                            <div class="font-serif font-bold text-xl text-[#00563f]">
                                                {{ $calc['formatted_final_price'] }}
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <a href="{{ route('jewellery.products.show', $item->slug) }}" class="p-2.5 rounded-xl bg-[#FAF7F2] hover:bg-[#E8DFD1] text-[#004734] transition-colors border border-[#D8CEBC]" title="View Breakdown">
                                                <i class="fa-solid fa-eye text-xs"></i>
                                            </a>
                                            <form action="{{ route('jewellery.cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="jewellery_item_id" value="{{ $item->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="p-2.5 rounded-xl bg-[#00563f] hover:bg-[#004734] text-white font-bold transition-colors shadow-md" title="Add to Bag">
                                                    <i class="fa-solid fa-bag-shopping text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $items->links() }}
                    </div>
                @else
                    <div class="bg-[#FFFDF9] rounded-2xl p-12 text-center border border-[#E8DFD1] text-[#00281e]">
                        <i class="fa-solid fa-magnifying-glass text-[#00563f] text-4xl mb-3"></i>
                        <h3 class="font-serif text-lg font-bold text-[#00281e]">No Jewellery Found</h3>
                        <p class="text-xs text-[#556960] mt-1 max-w-sm mx-auto">
                            No pieces matched your selected filter criteria. Try clearing some filters or browse all categories.
                        </p>
                        <a href="{{ route('jewellery.products.index') }}" class="inline-block mt-4 px-5 py-2.5 bg-gradient-to-r from-[#00563f] to-[#004734] hover:from-[#004734] hover:to-[#003326] text-white font-bold rounded-xl text-xs">
                            Reset Filters
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
