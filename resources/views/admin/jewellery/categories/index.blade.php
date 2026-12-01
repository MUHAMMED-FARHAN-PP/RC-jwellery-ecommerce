@extends('layouts.admin')

@section('title', 'Categories & Touch Setup')
@section('page_title', 'Categories & Touch Setup')

@section('content')
<div class="space-y-5" x-data="{ tab: 'touch', selectedTouch: null, selectedCategoryId: null }">

    <!-- Simple Top Header -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="font-serif font-bold text-xl text-[#00281e]">Touch &amp; Category Manager</h3>
            <p class="text-xs text-stone-500">Select a touch (92–105) to view its categories &amp; items, or update making charges.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-[#00563f] hover:bg-[#004734] text-white font-bold rounded-xl text-xs shadow-sm inline-flex items-center gap-1.5 transition">
            <i class="fa-solid fa-plus text-gold-300"></i>
            <span>Add Category</span>
        </a>
    </div>

    <!-- 1. Compact Touch Base Selector (92 - 105) -->
    <div class="bg-[#FFFDF9] rounded-2xl p-4 sm:p-5 border border-[#E8DFD1] shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="text-xs font-bold text-[#00281e]">Touch Base Quick Selector (92 — 105)</span>
            <div class="flex items-center gap-2">
                <button type="button" x-show="selectedTouch !== null" x-cloak @click="selectedTouch = null; selectedCategoryId = null" class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold text-[11px]">
                    Clear
                </button>
                <a x-show="selectedTouch !== null" x-cloak :href="'{{ route('admin.categories.create') }}?touch=' + selectedTouch" class="px-3 py-1 rounded-lg bg-gold-500 hover:bg-gold-400 text-stone-950 font-bold text-[11px] inline-flex items-center gap-1">
                    <i class="fa-solid fa-plus"></i>
                    <span x-text="'Add in Touch ' + selectedTouch"></span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-7 gap-2">
            @foreach(range(92, 105) as $t)
                <button type="button"
                    @click="selectedTouch = (selectedTouch === {{ $t }} ? null : {{ $t }}); selectedCategoryId = null"
                    :class="selectedTouch === {{ $t }} ? 'bg-[#00563f] text-gold-300 font-extrabold border-[#00291e] shadow' : 'bg-[#FAF7F2] hover:bg-emerald-50 text-[#00281e] border-[#E8DFD1] font-bold'"
                    class="py-2.5 px-1 rounded-xl border text-xs transition flex flex-col items-center justify-center">
                    <span>{{ $t }}</span>
                    <span class="text-[9px] opacity-75 font-normal">{{ $itemsByTouch[$t]->count() }}</span>
                </button>
            @endforeach
        </div>

        <!-- Expanded View for Selected Touch -->
        <div x-show="selectedTouch !== null" x-cloak x-transition class="pt-4 border-t border-[#E8DFD1] space-y-4">
            @foreach(range(92, 105) as $t)
                @php $touchCatObj = $touchMcRows[$t]['category'] ?? null; @endphp
                <div x-show="selectedTouch === {{ $t }}" class="space-y-4">
                    <!-- Categories in Touch {{ $t }} -->
                    <div class="space-y-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <span class="font-bold text-[#00563f]">Categories in Touch {{ $t }} ({{ $categoriesByTouch[$t]->count() }})</span>
                            <div class="flex items-center gap-2">
                                <button type="button" x-show="selectedCategoryId !== null" @click="selectedCategoryId = null" class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold text-[11px]">
                                    Show All ({{ $itemsByTouch[$t]->count() }})
                                </button>
                                <a href="{{ route('admin.categories.create', ['touch' => $t]) }}" class="text-[11px] font-bold text-[#00563f] hover:underline">+ Add Category</a>
                            </div>
                        </div>

                        @if($categoriesByTouch[$t]->count() > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                                @foreach($categoriesByTouch[$t] as $tCat)
                                    <div @click="selectedCategoryId = (selectedCategoryId === {{ $tCat['id'] }} ? null : {{ $tCat['id'] }})"
                                         :class="selectedCategoryId === {{ $tCat['id'] }} ? 'bg-[#00563f] text-white border-[#00291e] shadow-sm' : 'bg-white text-[#00281e] border-[#E8DFD1] hover:bg-emerald-50/70'"
                                         class="p-2.5 rounded-xl border transition cursor-pointer flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <div :class="selectedCategoryId === {{ $tCat['id'] }} ? 'bg-white/15 text-gold-300' : 'bg-[#FAF7F2] text-gold-600'"
                                                 class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 text-xs">
                                                <i class="fa-solid {{ $tCat['icon'] }}"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-bold text-xs truncate">{{ $tCat['name'] }}</div>
                                                <div :class="selectedCategoryId === {{ $tCat['id'] }} ? 'text-emerald-100' : 'text-stone-500'" class="text-[10px]">
                                                    {{ $tCat['count'] }} {{ Str::plural('item', $tCat['count']) }}
                                                </div>
                                            </div>
                                        </div>

                                        <a x-show="selectedCategoryId === {{ $tCat['id'] }}"
                                           x-cloak
                                           @click.stop
                                           href="{{ route('admin.products.create', array_filter(['category_id' => $tCat['id'], 'touch_category_id' => $touchCatObj?->id])) }}"
                                           class="px-2.5 py-1.5 rounded-lg bg-gold-500 hover:bg-gold-400 text-stone-950 font-bold text-[11px] inline-flex items-center gap-1 flex-shrink-0 shadow-sm transition">
                                            <i class="fa-solid fa-plus text-[10px]"></i>
                                            <span>Add Item</span>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-xs text-stone-500">No categories in Touch {{ $t }} yet.</div>
                        @endif
                    </div>

                    <!-- Items in Touch {{ $t }} -->
                    <div class="space-y-2.5 pt-3 border-t border-[#E8DFD1]/70">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <span class="font-bold text-[#00563f]">Touch {{ $t }} Categorized Items ({{ $itemsByTouch[$t]->count() }})</span>
                            @if($touchCatObj)
                                <a :href="'{{ route('admin.products.create', ['touch_category_id' => $touchCatObj->id]) }}' + (selectedCategoryId ? '&category_id=' + selectedCategoryId : '')"
                                   class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-[#00563f] border border-emerald-200 text-[11px] font-bold inline-flex items-center gap-1 transition">
                                    <i class="fa-solid fa-plus text-[10px]"></i>
                                    <span x-text="selectedCategoryId ? 'Add Item in Category' : 'Add Item'"></span>
                                </a>
                            @endif
                        </div>

                        @if($itemsByTouch[$t]->count() > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                                @foreach($itemsByTouch[$t] as $tItem)
                                    @php $tCalc = $tItem->price_breakdown; @endphp
                                    <div x-show="selectedCategoryId === null || selectedCategoryId === {{ (int) $tItem->jewellery_category_id }}" class="p-2.5 rounded-xl bg-[#FAF7F2] border border-[#E8DFD1] flex items-center justify-between gap-2.5">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <img src="{{ $tItem->image_url }}" alt="{{ $tItem->name }}" class="w-10 h-10 rounded-lg object-cover border border-[#E8DFD1] flex-shrink-0">
                                            <div class="min-w-0">
                                                <div class="font-bold text-xs text-[#00281e] truncate">{{ $tItem->name }}</div>
                                                <div class="text-[10px] text-stone-500 truncate">{{ $tItem->category?->name ?? 'General' }} • {{ number_format($tItem->net_gold_weight, 2) }}g • <strong class="text-[#00563f]">{{ $tCalc['formatted_final_price'] }}</strong></div>
                                            </div>
                                        </div>
                                        <a href="{{ route('admin.products.edit', $tItem->id) }}" class="p-1.5 rounded-lg bg-white hover:bg-gold-100 text-stone-600 border border-[#E8DFD1]" title="Edit">
                                            <i class="fa-solid fa-pen text-[10px]"></i>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-xs text-stone-500">No items under Touch {{ $t }} yet.</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 2. Simple Tabs -->
    <div class="flex flex-wrap items-center gap-2">
        <button type="button" @click="tab = 'touch'" :class="tab === 'touch' ? 'bg-[#00563f] text-white font-bold shadow-sm' : 'bg-white text-stone-700 border border-[#E8DFD1]'" class="px-4 py-2 rounded-xl text-xs transition">
            Touch Base Categories (Admin Benchmarks) ({{ $categories->count() }})
        </button>
        <button type="button" @click="tab = 'mc_setup'" :class="tab === 'mc_setup' ? 'bg-[#00563f] text-white font-bold shadow-sm' : 'bg-white text-stone-700 border border-[#E8DFD1]'" class="px-4 py-2 rounded-xl text-xs transition font-semibold">
            Touch MC Setup (92–105)
        </button>
        <button type="button" @click="tab = 'item'" :class="tab === 'item' ? 'bg-[#00563f] text-white font-bold shadow-sm' : 'bg-white text-stone-700 border border-[#E8DFD1]'" class="px-4 py-2 rounded-xl text-xs transition">
            Storefront Categories ({{ $itemCategories->count() }})
        </button>
    </div>

    <!-- Tab 1: Touch Categories (Minimal Table) -->
    <div x-show="tab === 'touch'" class="bg-[#FFFDF9] rounded-2xl border border-[#E8DFD1] shadow-sm overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-[#E8DFD1] bg-[#FAF7F2]/70 text-stone-500 uppercase text-[10px] font-bold tracking-wider">
                    <th class="px-4 py-3">Touch</th>
                    <th class="px-4 py-3">Weight</th>
                    <th class="px-4 py-3">Making Charge</th>
                    <th class="px-4 py-3 text-center">Items</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8DFD1]">
                @forelse($categories as $category)
                    <tr x-show="selectedTouch === null || Math.round({{ (float) ($category->touch_value ?? 0) }}) === selectedTouch" class="hover:bg-[#FAF7F2] transition">
                        <td class="px-4 py-3 align-middle font-bold text-[#00281e] whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 rounded-md bg-emerald-100 text-[#00563f] font-mono text-[10px] mr-2">{{ $category->touch_label ?? ('Touch ' . (int) $category->touch_value) }}</span>
                            <span>{{ $category->name }}</span>
                        </td>
                        <td class="px-4 py-3 align-middle font-mono text-stone-600 whitespace-nowrap">{{ number_format($category->benchmark_weight ?? 8, 3) }}g</td>
                        <td class="px-4 py-3 align-middle font-bold text-[#00563f] whitespace-nowrap">{{ $category->making_charge_label }}</td>
                        <td class="px-4 py-3 align-middle text-center font-semibold text-stone-700">{{ $category->items_count }}</td>
                        <td class="px-4 py-3 align-middle text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.categories.create', ['touch' => (int) ($category->touch_value ?? 95)]) }}" class="px-2.5 py-1 rounded-lg bg-gold-50 hover:bg-gold-100 text-gold-900 font-semibold border border-gold-300 text-[11px]">+ Category</a>
                                <a href="{{ route('admin.products.create', ['touch_category_id' => $category->id]) }}" class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-semibold border border-emerald-300 text-[11px]">Add Item</a>
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="p-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-stone-400">No touch categories found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tab 2: Touch MC Setup (92-105 Separate Editor) -->
    <div x-show="tab === 'mc_setup'" x-cloak class="bg-[#FFFDF9] rounded-2xl p-5 border border-[#E8DFD1] shadow-sm">
        <form action="{{ route('admin.categories.touch_mc') }}" method="POST" class="space-y-4">
            @csrf
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#E8DFD1]">
                <div>
                    <h4 class="font-bold text-sm text-[#00281e]">Separate Making Charge (MC) Setup per Touch</h4>
                    <p class="text-[11px] text-stone-500">Adjust MC type and value for each touch individually.</p>
                </div>
                <button type="submit" class="px-4 py-2 bg-[#00563f] hover:bg-[#004734] text-white font-bold rounded-xl text-xs shadow-sm">
                    Save All Touch MC
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#E8DFD1] bg-[#FAF7F2]/70 text-stone-500 uppercase text-[10px] font-bold tracking-wider">
                            <th class="px-3 py-2.5">Touch</th>
                            <th class="px-3 py-2.5">MC Type</th>
                            <th class="px-3 py-2.5">MC Value</th>
                            <th class="px-3 py-2.5">Min MC (₹)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8DFD1]">
                        @foreach($touchMcRows as $t => $row)
                            <tr x-show="selectedTouch === null || selectedTouch === {{ $t }}" class="hover:bg-[#FAF7F2]">
                                <td class="px-3 py-2.5 align-middle font-bold text-[#00563f] font-mono whitespace-nowrap">Touch {{ $t }}</td>
                                <td class="px-3 py-2.5 align-middle">
                                    <select name="touches[{{ $t }}][making_charge_type]" class="w-full sm:w-44 px-2.5 py-1.5 rounded-lg border border-[#D8CEBC] bg-white text-xs font-semibold">
                                        <option value="percentage" {{ $row['making_charge_type'] === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                        <option value="per_gram" {{ $row['making_charge_type'] === 'per_gram' ? 'selected' : '' }}>Per Gram (₹/g)</option>
                                        <option value="flat" {{ $row['making_charge_type'] === 'flat' ? 'selected' : '' }}>Flat (₹)</option>
                                    </select>
                                </td>
                                <td class="px-3 py-2.5 align-middle">
                                    <input type="number" step="0.01" min="0" name="touches[{{ $t }}][making_charge_value]" value="{{ $row['making_charge_value'] }}" required class="w-28 px-2.5 py-1.5 rounded-lg border border-[#D8CEBC] bg-white font-mono font-bold text-xs">
                                </td>
                                <td class="px-3 py-2.5 align-middle">
                                    <input type="number" step="1" min="0" name="touches[{{ $t }}][min_making_charge]" value="{{ $row['min_making_charge'] }}" placeholder="Optional" class="w-28 px-2.5 py-1.5 rounded-lg border border-[#D8CEBC] bg-white font-mono text-xs">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>
    </div>

    <!-- Tab 3: Storefront Categories (Minimal Table) -->
    <div x-show="tab === 'item'" x-cloak class="bg-[#FFFDF9] rounded-2xl border border-[#E8DFD1] shadow-sm overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-[#E8DFD1] bg-[#FAF7F2]/70 text-stone-500 uppercase text-[10px] font-bold tracking-wider">
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Benchmark Weight</th>
                    <th class="px-4 py-3">Default Making</th>
                    <th class="px-4 py-3 text-center">Designs</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8DFD1]">
                @forelse($itemCategories as $icat)
                    <tr x-show="selectedTouch === null || Math.round({{ (float) ($icat->touch_value ?? 0) }}) === selectedTouch" class="hover:bg-[#FAF7F2] transition">
                        <td class="px-4 py-3 align-middle font-bold text-[#00281e] whitespace-nowrap">
                            <i class="fa-solid {{ $icat->icon ?? 'fa-gem' }} text-gold-600 mr-2"></i>
                            <span>{{ $icat->name }}</span>
                        </td>
                        <td class="px-4 py-3 align-middle font-mono text-stone-600 whitespace-nowrap">{{ number_format($icat->benchmark_weight ?? 8, 3) }}g</td>
                        <td class="px-4 py-3 align-middle font-bold text-[#00563f] whitespace-nowrap">{{ $icat->making_charge_label }}</td>
                        <td class="px-4 py-3 align-middle text-center font-semibold text-stone-700">{{ $icat->items_count }}</td>
                        <td class="px-4 py-3 align-middle text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.products.create', ['category_id' => $icat->id]) }}" class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-semibold border border-emerald-300 text-[11px]">Add Item</a>
                                <a href="{{ route('admin.categories.edit', $icat->id) }}" class="p-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-stone-400">No storefront categories found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
