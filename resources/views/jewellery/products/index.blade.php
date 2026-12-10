@extends('layouts.jewellery')

@section('title', ($currentCategory ? $currentCategory->name . ' - ' : '') . 'All Jewellery - RC Jewellery')

@section('content')
<div class="py-10 bg-[#FAF7F2] min-h-screen text-[#00281e]"
     x-data="{
         mobileFilterDrawer: false,
         selectedCategory: '{{ request('category', $currentCategory?->slug ?? '') }}',
         selectedPurity: '{{ request('purity', '') }}',
         selectedWeight: '{{ request('weight_range', '') }}',
         selectedGender: '{{ request('gender', '') }}'
     }">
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

            @if(!empty($activeCollaborator))
                <div class="mt-4 p-3.5 rounded-xl bg-white border border-[#EBE4D8] flex flex-wrap items-center justify-between gap-3 text-xs shadow-sm">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-full bg-[#003829] text-[#C8A464] flex items-center justify-center">
                            <i class="fa-solid fa-location-dot"></i>
                        </span>
                        <div>
                            <div class="font-bold text-[#003829]">Browsing Nearest Partner Shop: {{ $activeCollaborator->shop_name }}</div>
                            <div class="text-[11px] text-[#4a5f54]">{{ $activeCollaborator->area?->name }}, {{ $activeCollaborator->area?->district }} • Within {{ number_format($activeCollaborator->service_radius_km, 0) }} km radius</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('jewellery.nearest_shops.index') }}" class="px-3 py-1.5 rounded-lg bg-[#FAF7F2] border border-[#EBE4D8] text-[#003829] font-semibold">Change Shop</a>
                        <a href="{{ route('jewellery.products.index', ['shop_scope' => 'all']) }}" class="px-3 py-1.5 rounded-lg bg-[#003829] text-white font-semibold">Show All Shops</a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Mobile Category & Filter Trigger Bar (Visible < lg) -->
        <div class="lg:hidden mb-5 flex items-center justify-between gap-3">
            <button type="button" @click="mobileFilterDrawer = true"
                    class="flex-1 py-3 px-4 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-semibold text-xs flex items-center justify-between shadow-sm transition">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-bars-staggered text-[#C8A464]"></i>
                    <span>Select Category &amp; Filters</span>
                </span>
                <span class="px-2 py-0.5 rounded-full bg-white/15 text-[#C8A464] text-[10px]">
                    {{ $currentCategory ? $currentCategory->name : 'All' }}
                </span>
            </button>

            @if(request()->anyFilled(['category', 'purity', 'weight_range', 'gender', 'q']) || $currentCategory)
                <a href="{{ route('jewellery.products.index') }}" class="py-3 px-3.5 rounded-xl bg-white border border-[#EBE4D8] text-[#003829] font-semibold text-xs">
                    Reset
                </a>
            @endif
        </div>

        <!-- Mobile Slide-In Category & Filter Drawer from Left -->
        <div x-show="mobileFilterDrawer" x-cloak class="fixed inset-0 z-50 lg:hidden flex" role="dialog" aria-modal="true">
            <!-- Backdrop -->
            <div x-show="mobileFilterDrawer"
                 x-transition:enter="transition-opacity ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="mobileFilterDrawer = false"
                 class="fixed inset-0 bg-black/50 backdrop-blur-xs"></div>

            <!-- Left Slide Panel -->
            <aside x-show="mobileFilterDrawer"
                   x-transition:enter="transition ease-out duration-300 transform"
                   x-transition:enter-start="-translate-x-full"
                   x-transition:enter-end="translate-x-0"
                   x-transition:leave="transition ease-in duration-200 transform"
                   x-transition:leave-start="translate-x-0"
                   x-transition:leave-end="-translate-x-full"
                   class="relative z-10 w-80 max-w-[85vw] h-full bg-white shadow-2xl flex flex-col text-[#003829]">

                <div class="px-5 py-4 bg-[#002d21] text-white flex items-center justify-between border-b border-[#0a5440]">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-layer-group text-[#C8A464]"></i>
                        <span class="font-serif font-bold text-base">Select Category</span>
                    </div>
                    <button type="button" @click="mobileFilterDrawer = false" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center text-white">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <form action="{{ route('jewellery.products.index') }}" method="GET" class="flex-1 flex flex-col overflow-hidden">
                    @if(request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif
                    <input type="hidden" name="category" :value="selectedCategory">
                    <input type="hidden" name="purity" :value="selectedPurity">
                    <input type="hidden" name="weight_range" :value="selectedWeight">
                    <input type="hidden" name="gender" :value="selectedGender">

                    <div class="flex-1 overflow-y-auto p-5 space-y-5 text-xs">
                        <!-- Categories -->
                        <div>
                            <div class="font-bold text-[#A68246] uppercase tracking-wider text-[10px] mb-2">Categories</div>
                            <div class="space-y-1.5">
                                <button type="button" @click="selectedCategory = ''"
                                        :class="selectedCategory === '' ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] text-[#003829] border-[#EBE4D8]'"
                                        class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl border transition text-left">
                                    <span>All Categories</span>
                                    <i class="fa-solid fa-check text-[10px]" x-show="selectedCategory === ''"></i>
                                </button>
                                @foreach($categories as $cat)
                                    <button type="button" @click="selectedCategory = '{{ $cat->slug }}'"
                                            :class="selectedCategory === '{{ $cat->slug }}' ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] text-[#003829] border-[#EBE4D8]'"
                                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl border transition text-left">
                                        <span>{{ $cat->name }}</span>
                                        <span class="text-[10px] opacity-80">({{ $cat->active_items_count }})</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Purity -->
                        <div class="pt-4 border-t border-[#EBE4D8]">
                            <div class="font-bold text-[#A68246] uppercase tracking-wider text-[10px] mb-2">Gold Purity</div>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach(['22K', '24K', '18K', '14K'] as $p)
                                    <button type="button" @click="selectedPurity = (selectedPurity === '{{ $p }}' ? '' : '{{ $p }}')"
                                            :class="selectedPurity === '{{ $p }}' ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] text-[#003829] border-[#EBE4D8]'"
                                            class="py-2 px-3 rounded-xl border text-center transition">
                                        {{ $p }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Weight Range -->
                        <div class="pt-4 border-t border-[#EBE4D8]">
                            <div class="font-bold text-[#A68246] uppercase tracking-wider text-[10px] mb-2">Gold Weight</div>
                            <div class="space-y-1.5">
                                @foreach(['0-5' => 'Under 5 Grams', '5-10' => '5g to 10g (~1 Pavan)', '10-20' => '10g to 20g', '20-50' => '20g to 50g', '50+' => '50g+ Heavy Bridal'] as $val => $label)
                                    <button type="button" @click="selectedWeight = (selectedWeight === '{{ $val }}' ? '' : '{{ $val }}')"
                                            :class="selectedWeight === '{{ $val }}' ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] text-[#003829] border-[#EBE4D8]'"
                                            class="w-full text-left px-3 py-2 rounded-xl border transition">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Gender -->
                        <div class="pt-4 border-t border-[#EBE4D8]">
                            <div class="font-bold text-[#A68246] uppercase tracking-wider text-[10px] mb-2">Gender</div>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach(['women' => 'Women', 'men' => 'Men', 'unisex' => 'Unisex'] as $gVal => $gLabel)
                                    <button type="button" @click="selectedGender = (selectedGender === '{{ $gVal }}' ? '' : '{{ $gVal }}')"
                                            :class="selectedGender === '{{ $gVal }}' ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] text-[#003829] border-[#EBE4D8]'"
                                            class="py-2 px-2 rounded-xl border text-center transition">
                                        {{ $gLabel }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Sticky Drawer Footer with Clear & OK Button -->
                    <div class="p-4 border-t border-[#EBE4D8] bg-[#FAF7F2] flex items-center gap-2.5">
                        <a href="{{ route('jewellery.products.index') }}" class="px-4 py-3 rounded-xl bg-white border border-[#EBE4D8] text-[#003829] font-semibold text-xs text-center">
                            Clear
                        </a>
                        <button type="submit" class="flex-1 py-3 px-5 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold text-xs uppercase tracking-wider shadow-sm transition">
                            OK — Show Filtered
                        </button>
                    </div>
                </form>
            </aside>
        </div>

        <!-- Catalog Layout: Filters Sidebar + Products Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Desktop Sidebar Filters (Hidden on mobile, slide-in drawer used on mobile) -->
            <div class="hidden lg:block lg:col-span-1">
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
