@extends('layouts.admin')

@section('title', 'Edit ' . $item->name)
@section('page_title', 'Edit Jewellery Product')

@section('content')
<div class="max-w-6xl mx-auto space-y-6" x-data="productForm()">
    <!-- Top Action Bar -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 hover:text-stone-900 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Jewellery Inventory</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('jewellery.products.show', $item->slug) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold bg-stone-100 hover:bg-stone-200 text-stone-700 transition-colors">
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i> View on Storefront
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <div class="font-bold mb-1 flex items-center gap-1.5">
                <i class="fa-solid fa-triangle-exclamation"></i> Please correct the following errors:
            </div>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="touch_value" x-model="touchValue">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Main Form Inputs (8 cols) -->
            <div class="lg:col-span-8 space-y-6 text-xs">
                
                <!-- PRIMARY CARD: Product Specifications -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200 shadow-sm space-y-6">
                    <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                        <div>
                            <h3 class="font-serif font-bold text-lg text-stone-900">Edit Product Specifications</h3>
                            <p class="text-[11px] text-stone-500">Update category, touch benchmark, weight, and making charge settings.</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-mono font-bold bg-stone-100 text-stone-700 border border-stone-200">
                            {{ $item->sku }}
                        </span>
                    </div>

                    <!-- 1. TOUCH CATEGORY BENCHMARK DROPDOWN -->
                    <div class="p-5 rounded-2xl bg-gradient-to-r from-emerald-950/[0.04] to-gold-500/[0.07] border-2 border-emerald-700/30 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label class="block font-bold text-stone-900 text-xs uppercase tracking-wider flex items-center gap-1.5">
                                <i class="fa-solid fa-stamp text-emerald-800"></i>
                                <span>Touch Category Benchmark</span>
                            </label>
                            <span class="text-[11px] text-emerald-800 font-semibold flex items-center gap-1">
                                <i class="fa-solid fa-circle-info"></i> Benchmark for purity & craftsmanship
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                            <div class="sm:col-span-8">
                                <select name="touch_category_id" x-model.number="touchCategoryId" @change="updateTouchCategory()" class="w-full px-3.5 py-2.5 border-2 border-emerald-600/40 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 font-bold bg-white text-stone-900 shadow-sm text-xs">
                                    <option value="">-- No Touch Benchmark (Manual Custom Making) --</option>
                                    @foreach($touchCategories as $tc)
                                        <option value="{{ $tc->id }}" 
                                                data-touch="{{ (float)$tc->touch_value }}" 
                                                data-type="{{ $tc->making_charge_type }}" 
                                                data-value="{{ (float)$tc->making_charge_value }}"
                                                data-label="{{ $tc->effective_touch_label }}"
                                                {{ (old('touch_category_id', $item->touch_category_id) == $tc->id) ? 'selected' : '' }}>
                                            {{ $tc->name }} — {{ $tc->making_charge_label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sm:col-span-4">
                                <div class="px-3 py-2 bg-emerald-900 text-gold-300 rounded-xl flex items-center justify-between shadow-xs">
                                    <span class="text-[10px] uppercase tracking-wider font-semibold text-emerald-200">Active Touch:</span>
                                    <span class="text-sm font-black font-mono tracking-tight" x-text="selectedTouchLabel"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Active Touch Description Banner -->
                        <div x-show="activeTouchCat" class="flex flex-wrap items-center gap-3 pt-1 text-[11px] text-emerald-900 bg-white/80 p-2.5 rounded-xl border border-emerald-200/60">
                            <span class="font-bold text-emerald-950 flex items-center gap-1">
                                <i class="fa-solid fa-check-circle text-emerald-600"></i>
                                <span x-text="activeTouchCat ? activeTouchCat.name : ''"></span>
                            </span>
                            <span class="text-stone-300">|</span>
                            <span class="text-stone-600">Touch Purity: <b class="text-stone-900 font-mono" x-text="(activeTouchCat ? activeTouchCat.touch_value : 95) + ' Touch'"></b></span>
                            <span class="text-stone-300">|</span>
                            <span class="text-stone-600">Benchmark Making: <b class="text-emerald-800 font-mono" x-text="activeTouchCat ? activeTouchCat.making_label : '10%'"></b></span>
                        </div>

                        <!-- Interactive Touch Scale Scroll Bar / Slider -->
                        <div class="space-y-1.5 pt-2 border-t border-emerald-700/20">
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="font-semibold text-stone-700 flex items-center gap-1">
                                    <i class="fa-solid fa-sliders text-emerald-800"></i> Touch Scale Scroll Bar:
                                </span>
                                <span class="font-mono font-bold text-emerald-950" x-text="touchValue + ' Touch Scale'"></span>
                            </div>

                            <div class="relative py-1">
                                <input type="range" min="80" max="110" step="0.5" x-model.number="touchValue" @input="onSliderTouchChange()" class="w-full h-2.5 bg-gradient-to-r from-amber-200 via-gold-400 to-emerald-600 rounded-lg appearance-none cursor-pointer accent-emerald-800 shadow-inner">
                                <div class="flex justify-between text-[9px] text-stone-500 font-mono pt-1 px-0.5 font-semibold">
                                    <span>80</span>
                                    <span>85</span>
                                    <span>90</span>
                                    <span class="text-amber-800 font-bold">92</span>
                                    <span class="text-emerald-800 font-black">95★ (BIS 916)</span>
                                    <span>97</span>
                                    <span>100</span>
                                    <span>105</span>
                                    <span>110</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. ITEM TITLE & CATEGORY -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block font-semibold text-stone-800 mb-1">Item Title / Name *</label>
                            <input type="text" name="name" required x-model="name" value="{{ old('name', $item->name) }}" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gold-500 font-bold text-xs">
                        </div>

                        <div>
                            <label class="block font-semibold text-stone-800 mb-1">Storefront Item Category *</label>
                            <select name="jewellery_category_id" required x-model.number="categoryId" @change="updateCategory()" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gold-500 font-bold bg-white text-stone-900">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ ($item->jewellery_category_id == $cat->id) ? 'selected' : '' }}>
                                        {{ $cat->name }} ({{ $cat->making_charge_label }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-stone-800 mb-1">Metal & Purity Standard</label>
                            <div class="grid grid-cols-2 gap-2">
                                <select name="metal_type" x-model="metalType" @change="recalculate()" class="w-full px-3 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gold-500 bg-white font-medium">
                                    <option value="gold" {{ $item->metal_type === 'gold' ? 'selected' : '' }}>Gold</option>
                                    <option value="silver" {{ $item->metal_type === 'silver' ? 'selected' : '' }}>Silver</option>
                                    <option value="platinum" {{ $item->metal_type === 'platinum' ? 'selected' : '' }}>Platinum</option>
                                </select>

                                <select name="purity" x-model="purity" @change="recalculate()" class="w-full px-3 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gold-500 font-bold bg-white text-stone-900">
                                    <option value="22K" {{ $item->purity === '22K' ? 'selected' : '' }}>22K - BIS 916</option>
                                    <option value="24K" {{ $item->purity === '24K' ? 'selected' : '' }}>24K - Pure 999</option>
                                    <option value="18K" {{ $item->purity === '18K' ? 'selected' : '' }}>18K - Diamond</option>
                                    <option value="14K" {{ $item->purity === '14K' ? 'selected' : '' }}>14K - Everyday</option>
                                    <option value="999" {{ $item->purity === '999' ? 'selected' : '' }}>999 Fine Silver</option>
                                    <option value="925" {{ $item->purity === '925' ? 'selected' : '' }}>925 Sterling Silver</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 3. WEIGHT & QUICK PRESET BUTTONS -->
                    <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-stone-900 uppercase tracking-wider text-[11px] flex items-center gap-1.5">
                                <i class="fa-solid fa-scale-balanced text-gold-600"></i> Gross Weight (Grams) *
                            </span>
                            <span class="text-[10px] text-stone-500">Gross - Stone = Net Gold Weight</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                            <div class="sm:col-span-6">
                                <div class="relative">
                                    <input type="number" step="0.001" min="0.01" name="gross_weight" required x-model.number="grossWeight" @input="recalculate()" class="w-full pl-3.5 pr-10 py-2.5 border border-stone-300 rounded-xl bg-white font-bold text-sm focus:outline-none focus:ring-2 focus:ring-gold-500 text-stone-950">
                                    <span class="absolute right-3.5 top-1/2 -translate-y-1/2 font-mono text-stone-400 font-bold">grams</span>
                                </div>
                            </div>

                            <div class="sm:col-span-6">
                                <div class="p-2.5 bg-gold-100/70 border border-gold-300 rounded-xl flex items-center justify-between">
                                    <div>
                                        <div class="text-[10px] font-bold text-gold-950 uppercase">Calculated Billed Gold:</div>
                                        <div class="text-xs text-stone-600">(Gross - Stones)</div>
                                    </div>
                                    <div class="text-base font-black text-stone-950 font-mono" x-text="netGoldWeight.toFixed(3) + ' g'"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Weight Selector Buttons -->
                        <div class="flex flex-wrap items-center gap-1.5 pt-1">
                            <span class="text-[10px] text-stone-500 font-semibold mr-1">Quick Select:</span>
                            <button type="button" @click="setWeight(2.000)" class="px-2.5 py-1 rounded-lg bg-white border border-stone-300 hover:border-gold-500 hover:bg-gold-50 font-mono text-[11px] font-bold text-stone-800 transition-colors">2g</button>
                            <button type="button" @click="setWeight(4.000)" class="px-2.5 py-1 rounded-lg bg-white border border-stone-300 hover:border-gold-500 hover:bg-gold-50 font-mono text-[11px] font-bold text-stone-800 transition-colors">4g</button>
                            <button type="button" @click="setWeight(8.000)" class="px-2.5 py-1 rounded-lg bg-gold-50 border-2 border-gold-400 hover:bg-gold-100 font-mono text-[11px] font-black text-gold-950 transition-colors shadow-xs">8g (1 Pavan)</button>
                            <button type="button" @click="setWeight(16.000)" class="px-2.5 py-1 rounded-lg bg-gold-50 border-2 border-gold-400 hover:bg-gold-100 font-mono text-[11px] font-black text-gold-950 transition-colors shadow-xs">16g (2 Pavan)</button>
                            <button type="button" @click="setWeight(24.000)" class="px-2.5 py-1 rounded-lg bg-white border border-stone-300 hover:border-gold-500 hover:bg-gold-50 font-mono text-[11px] font-bold text-stone-800 transition-colors">24g (3 Pavan)</button>
                            <button type="button" @click="setWeight(32.000)" class="px-2.5 py-1 rounded-lg bg-white border border-stone-300 hover:border-gold-500 hover:bg-gold-50 font-mono text-[11px] font-bold text-stone-800 transition-colors">32g (4 Pavan)</button>
                            <button type="button" @click="setWeight(50.000)" class="px-2.5 py-1 rounded-lg bg-white border border-stone-300 hover:border-gold-500 hover:bg-gold-50 font-mono text-[11px] font-bold text-stone-800 transition-colors">50g</button>
                        </div>
                    </div>

                    <!-- 4. MAKING CHARGES RESOLUTION -->
                    <div class="p-5 rounded-2xl bg-gold-50/60 border border-gold-200/80 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-stone-900 uppercase tracking-wider text-[11px]">Making Charge Configuration</span>
                            <span class="text-[10px] text-stone-500" x-text="activeMakingLabel"></span>
                        </div>

                        @if(auth()->user()?->isSuperAdmin())
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="flex items-center gap-2 p-3 bg-white rounded-xl border border-stone-200 cursor-pointer hover:border-gold-400 transition-colors">
                                <input type="radio" name="making_mode" value="inherit" x-model="makingMode" @change="onMakingModeChange()" class="accent-gold-600">
                                <div>
                                    <div class="font-bold text-stone-900">Use Touch Benchmark Standard</div>
                                    <div class="text-[10px] text-stone-500" x-text="activeTouchCat ? activeTouchCat.making_label : 'Category Default'"></div>
                                </div>
                            </label>

                            <label class="flex items-center gap-2 p-3 bg-white rounded-xl border border-stone-200 cursor-pointer hover:border-gold-400 transition-colors">
                                <input type="radio" name="making_mode" value="custom" x-model="makingMode" @change="onMakingModeChange()" class="accent-gold-600">
                                <div>
                                    <div class="font-bold text-stone-900">Custom Making Charge Override</div>
                                    <div class="text-[10px] text-stone-500">Specify custom percentage or per gram rate</div>
                                </div>
                            </label>
                        </div>
                        @else
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-[11px] text-emerald-900">
                            <i class="fa-solid fa-lock text-emerald-700 mr-1"></i>
                            Making charge &amp; Touch Base pricing are locked to Super Admin's Touch Benchmark Standard.
                        </div>
                        @endif

                        <!-- Custom Making Charge Inputs -->
                        <div x-show="makingMode === 'custom'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-gold-200">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Override Type</label>
                                <select name="making_charge_type" x-model="customMakingType" @change="recalculate()" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs">
                                    <option value="percentage">Custom Percentage (%)</option>
                                    <option value="per_gram">Custom Per Gram Rate (₹ / g)</option>
                                    <option value="flat">Custom Flat Amount (₹)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Override Value</label>
                                <input type="number" step="0.01" min="0" name="making_charge_value" x-model.number="customMakingValue" @input="recalculate()" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white font-bold focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs">
                            </div>
                        </div>
                        <input type="hidden" name="making_charge_type" :value="makingMode === 'inherit' ? 'inherit' : customMakingType">
                    </div>
                </div>

                <!-- COLLAPSIBLE ACCORDION: Advanced / Optional Specifications -->
                <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden" x-data="{ open: true }">
                    <button type="button" @click="open = !open" class="w-full p-5 sm:p-6 flex items-center justify-between hover:bg-stone-50/80 transition-colors text-left">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-stone-100 flex items-center justify-center text-stone-700 font-bold">
                                <i class="fa-solid fa-sliders"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-stone-900 text-sm">Additional Specifications</h4>
                                <p class="text-[11px] text-stone-500">Stones & diamonds, SKU, HUID hallmark, stock quantity, images & description.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 text-xs font-semibold text-gold-700">
                            <span x-text="open ? 'Hide Options' : 'Show Options'"></span>
                            <i class="fa-solid fa-chevron-down transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </div>
                    </button>

                    <div x-show="open" x-cloak class="p-6 sm:p-8 border-t border-stone-100 space-y-5 bg-stone-50/30">
                        <!-- SKU, Gender & Stock -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">SKU / Item Code *</label>
                                <input type="text" name="sku" required value="{{ old('sku', $item->sku) }}" class="w-full px-3 py-2 border border-stone-300 rounded-xl font-mono text-xs focus:outline-none focus:ring-1 focus:ring-gold-500 bg-white">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Target Gender</label>
                                <select name="gender" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-gold-500">
                                    <option value="women" {{ $item->gender === 'women' ? 'selected' : '' }}>Women</option>
                                    <option value="men" {{ $item->gender === 'men' ? 'selected' : '' }}>Men</option>
                                    <option value="unisex" {{ $item->gender === 'unisex' ? 'selected' : '' }}>Unisex</option>
                                    <option value="kids" {{ $item->gender === 'kids' ? 'selected' : '' }}>Kids</option>
                                </select>
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Stock Quantity</label>
                                <input type="number" name="stock_quantity" min="0" value="{{ old('stock_quantity', $item->stock_quantity) }}" class="w-full px-3 py-2 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 font-bold bg-white">
                            </div>
                        </div>

                        <!-- Stones and Beads -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Stone Weight (g)</label>
                                <input type="number" step="0.001" min="0" name="stone_weight" x-model.number="stoneWeight" @input="recalculate()" value="{{ old('stone_weight', $item->stone_weight) }}" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-gold-500">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Stone / Diamond Cost (₹)</label>
                                <input type="number" step="100" min="0" name="stone_price" x-model.number="stonePrice" @input="recalculate()" value="{{ old('stone_price', $item->stone_price) }}" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-gold-500">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Stone Description</label>
                                <input type="text" name="stone_description" value="{{ old('stone_description', $item->stone_description) }}" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-gold-500">
                            </div>
                        </div>

                        <!-- HUID Code & Image URL -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">HUID Laser Code (BIS Hallmark)</label>
                                <input type="text" name="huid_code" value="{{ old('huid_code', $item->huid_code) }}" class="w-full px-3 py-2 border border-stone-300 rounded-xl font-mono uppercase bg-white focus:outline-none focus:ring-1 focus:ring-gold-500">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Image URL</label>
                                <input type="text" name="primary_image" value="{{ old('primary_image', $item->primary_image) }}" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-gold-500">
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Product Description</label>
                            <textarea name="description" rows="2" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-gold-500">{{ old('description', $item->description) }}</textarea>
                        </div>

                        <!-- Checkbox Toggles -->
                        <div class="flex flex-wrap items-center gap-6 pt-2">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="hallmark_certified" value="1" {{ $item->hallmark_certified ? 'checked' : '' }} class="accent-gold-600 rounded">
                                <span class="font-semibold text-stone-800">BIS 916 Hallmark Certified</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_available" value="1" {{ $item->is_available ? 'checked' : '' }} class="accent-gold-600 rounded">
                                <span class="font-semibold text-stone-800">Available For Sale</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_featured" value="1" {{ $item->is_featured ? 'checked' : '' }} class="accent-gold-600 rounded">
                                <span class="font-semibold text-stone-800">Featured On Homepage</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_trending" value="1" {{ $item->is_trending ? 'checked' : '' }} class="accent-gold-600 rounded">
                                <span class="font-semibold text-stone-800">Trending Badge</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Real-time Price Breakdown Preview (4 cols) -->
            <div class="lg:col-span-4 space-y-6 sticky top-24">
                @php
                    $gold24kRate = (float) ($rates->first(fn ($r) => $r->metal === 'gold' && strtoupper($r->purity) === '24K')?->rate_per_gram ?? \App\Models\MetalRate::getRate('gold', '24K'));
                    $gold22kRate = (float) ($rates->first(fn ($r) => $r->metal === 'gold' && strtoupper($r->purity) === '22K')?->rate_per_gram ?? \App\Models\MetalRate::getRate('gold', '22K'));
                    $gold18kRate = (float) ($rates->first(fn ($r) => $r->metal === 'gold' && strtoupper($r->purity) === '18K')?->rate_per_gram ?? \App\Models\MetalRate::getRate('gold', '18K'));
                    $gold14kRate = (float) ($rates->first(fn ($r) => $r->metal === 'gold' && strtoupper($r->purity) === '14K')?->rate_per_gram ?? \App\Models\MetalRate::getRate('gold', '14K'));
                    $silver999Rate = (float) ($rates->first(fn ($r) => $r->metal === 'silver' && strtoupper($r->purity) === '999')?->rate_per_gram ?? (\App\Models\MetalRate::getRate('silver', '999') ?: 105.00));
                    $silver925Rate = (float) ($rates->first(fn ($r) => $r->metal === 'silver' && strtoupper($r->purity) === '925')?->rate_per_gram ?? (\App\Models\MetalRate::getRate('silver', '925') ?: 97.13));
                @endphp
                <div class="bg-gradient-to-b from-stone-950 via-stone-900 to-onyx-950 rounded-3xl p-6 text-white shadow-xl border border-gold-800/50 space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-stone-800">
                        <div>
                            <span class="text-xs font-bold text-gold-400 uppercase tracking-wider block">Price Preview</span>
                            <span class="text-[10px] text-stone-400">22K: ₹{{ number_format($gold22kRate, 2) }}/g • 24K: ₹{{ number_format($gold24kRate, 2) }}/g</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-950 text-emerald-400 border border-emerald-800/80 text-[10px] font-bold">
                            Metal Rates
                        </span>
                    </div>

                    <!-- Price Itemization -->
                    <div class="space-y-3 text-xs">
                        <!-- Metal Rate -->
                        <div class="p-2.5 bg-stone-900/80 rounded-xl border border-stone-800 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-stone-400 block uppercase">Metal &amp; Purity:</span>
                                <span class="font-bold text-gold-300" x-text="(metalType === 'silver' ? 'Silver ' : 'Gold ') + purity"></span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] text-stone-400 block uppercase">Metal Rate:</span>
                                <span class="font-mono font-bold text-white" x-text="'₹' + formatNumber(appliedRate) + ' /g'"></span>
                            </div>
                        </div>

                        <!-- Gold Value -->
                        <div class="flex justify-between text-stone-300 pt-1">
                            <div>
                                <span class="font-medium text-white">Pure Metal Value</span>
                                <div class="text-[10px] text-stone-400"><span x-text="netGoldWeight.toFixed(3)"></span>g @ ₹<span x-text="formatNumber(appliedRate)"></span>/g</div>
                            </div>
                            <span class="font-bold text-white font-mono" x-text="'₹' + formatNumber(goldValue)"></span>
                        </div>

                        <!-- Making Charge -->
                        <div class="flex justify-between text-stone-300">
                            <div>
                                <span class="font-medium text-white">Artisan Making Charge</span>
                                <div class="text-[10px] text-gold-400" x-text="activeMakingLabel"></div>
                            </div>
                            <span class="font-bold text-white font-mono" x-text="'₹' + formatNumber(makingCharge)"></span>
                        </div>

                        <!-- Stone Price -->
                        <template x-if="stonePrice > 0">
                            <div class="flex justify-between text-stone-300">
                                <span>Stone / Diamond:</span>
                                <span class="font-bold text-white font-mono" x-text="'₹' + formatNumber(stonePrice)"></span>
                            </div>
                        </template>

                        <!-- Subtotal -->
                        <div class="pt-2 border-t border-stone-800 flex justify-between text-stone-400">
                            <span>Subtotal:</span>
                            <span class="text-stone-200 font-mono" x-text="'₹' + formatNumber(subtotal)"></span>
                        </div>

                        <!-- GST (3%) -->
                        <div class="flex justify-between text-stone-300">
                            <span>GST (3% Standard):</span>
                            <span class="font-bold text-white font-mono" x-text="'₹' + formatNumber(gst)"></span>
                        </div>

                        <!-- Total Customer Price -->
                        <div class="pt-3 border-t border-gold-800/60 flex justify-between items-end">
                            <div>
                                <div class="text-[10px] text-gold-400 uppercase tracking-wider font-bold">Total Customer Price</div>
                                <div class="text-[10px] text-stone-400">Net Hallmarked Price</div>
                            </div>
                            <div class="font-serif text-2xl font-black text-gold-400 tracking-tight" x-text="'₹' + formatNumber(totalPrice)"></div>
                        </div>
                    </div>

                    <!-- Update Button -->
                    <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-gold-500 via-gold-400 to-gold-500 hover:from-gold-400 hover:to-gold-300 text-stone-950 font-black rounded-2xl shadow-lg transition-all text-xs uppercase tracking-wider mt-4 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Update Jewellery Item</span>
                    </button>
                    
                    <p class="text-[10px] text-center text-stone-400">Updates sync instantly across catalogue and live pricing engines.</p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function productForm() {
        return {
            name: '{{ old('name', addslashes($item->name)) }}',
            metalType: '{{ old('metal_type', $item->metal_type) }}',
            purity: '{{ old('purity', $item->purity) }}',
            categoryId: {{ (int) (old('jewellery_category_id', $item->jewellery_category_id)) }},
            touchCategoryId: {{ (int) (old('touch_category_id', $item->touch_category_id ?? 0)) }},
            touchValue: {{ (float) (old('touch_value', $item->touch_value ?? 95.00)) }},
            selectedTouchLabel: '{{ $item->effective_touch_label }}',
            activeTouchCat: null,
            grossWeight: {{ (float) (old('gross_weight', $item->gross_weight)) }},
            stoneWeight: {{ (float) (old('stone_weight', $item->stone_weight ?? 0.000)) }},
            netGoldWeight: {{ (float) $item->net_gold_weight }},
            makingMode: '{{ ($item->making_charge_type === null || $item->making_charge_type === "inherit") ? "inherit" : "custom" }}',
            customMakingType: '{{ $item->making_charge_type ?? "percentage" }}',
            customMakingValue: {{ (float) ($item->making_charge_value ?? 10.00) }},
            stonePrice: {{ (float) (old('stone_price', $item->stone_price ?? 0)) }},
            rates: {
                '24K': {{ $gold24kRate }},
                '22K': {{ $gold22kRate }},
                '18K': {{ $gold18kRate }},
                '14K': {{ $gold14kRate }}
            },
            silverRates: {
                '999': {{ $silver999Rate }},
                '925': {{ $silver925Rate }}
            },
            categories: {
                @foreach($categories as $c)
                    {{ $c->id }}: {
                        id: {{ $c->id }},
                        name: '{{ addslashes($c->name) }}',
                        slug: '{{ $c->slug }}',
                        type: '{{ $c->making_charge_type }}',
                        value: {{ (float) $c->making_charge_value }},
                        label: '{{ addslashes($c->making_charge_label) }}'
                    },
                @endforeach
            },
            touchCategories: {
                @foreach($touchCategories as $tc)
                    {{ $tc->id }}: {
                        id: {{ $tc->id }},
                        name: '{{ addslashes($tc->name) }}',
                        slug: '{{ $tc->slug }}',
                        touch_value: {{ (float) $tc->touch_value }},
                        touch_label: '{{ addslashes($tc->effective_touch_label) }}',
                        type: '{{ $tc->making_charge_type }}',
                        value: {{ (float) $tc->making_charge_value }},
                        making_label: '{{ addslashes($tc->making_charge_label) }}'
                    },
                @endforeach
            },
            activeMakingLabel: '',
            appliedRate: 0,
            goldValue: 0,
            makingCharge: 0,
            subtotal: 0,
            gst: 0,
            totalPrice: 0,

            init() {
                this.updateTouchCategory();
                this.recalculate();
            },

            setWeight(val) {
                this.grossWeight = val;
                this.recalculate();
            },

            updateCategory() {
                this.recalculate();
            },

            onSliderTouchChange() {
                const val = this.touchValue;
                const match = Object.values(this.touchCategories).find(t => Math.abs(t.touch_value - val) < 0.25);
                if (match) {
                    this.touchCategoryId = match.id;
                    this.activeTouchCat = match;
                    this.selectedTouchLabel = match.touch_label;
                    if (this.makingMode === 'inherit') {
                        this.customMakingType = match.type;
                        this.customMakingValue = match.value;
                    }
                } else {
                    this.activeTouchCat = null;
                    this.selectedTouchLabel = 'Touch ' + val;
                }
                this.recalculate();
            },

            updateTouchCategory() {
                const tc = this.touchCategories[this.touchCategoryId];
                if (tc) {
                    this.activeTouchCat = tc;
                    this.touchValue = tc.touch_value;
                    this.selectedTouchLabel = tc.touch_label;
                    if (this.makingMode === 'inherit') {
                        this.customMakingType = tc.type;
                        this.customMakingValue = tc.value;
                    }
                } else {
                    this.activeTouchCat = null;
                    this.selectedTouchLabel = '{{ $item->effective_touch_label }}';
                }
                this.recalculate();
            },

            onMakingModeChange() {
                if (this.makingMode === 'inherit' && this.activeTouchCat) {
                    this.customMakingType = this.activeTouchCat.type;
                    this.customMakingValue = this.activeTouchCat.value;
                }
                this.recalculate();
            },

            recalculate() {
                this.netGoldWeight = Math.max(0.001, (this.grossWeight || 0) - (this.stoneWeight || 0));

                const tc = this.touchCategories[this.touchCategoryId];

                if (this.metalType === 'silver') {
                    const silverBase = this.silverRates['999'] || 105;
                    this.appliedRate = this.silverRates[this.purity] || silverBase;
                } else {
                    this.appliedRate = this.rates[this.purity] || this.rates['22K'] || 11420;
                }

                this.goldValue = Math.round(this.netGoldWeight * this.appliedRate);

                // Making charge calculation
                const cat = this.categories[this.categoryId];
                let type = this.makingMode === 'inherit' ? (tc ? tc.type : (cat ? cat.type : 'percentage')) : this.customMakingType;
                let value = this.makingMode === 'inherit' ? (tc ? tc.value : (cat ? cat.value : 10)) : (this.customMakingValue || 0);

                if (type === 'per_gram') {
                    this.makingCharge = Math.round(this.netGoldWeight * value);
                    this.activeMakingLabel = `₹${value} / gram (${this.makingMode === 'inherit' ? 'Touch Standard' : 'Custom'})`;
                } else if (type === 'flat') {
                    this.makingCharge = Math.round(value);
                    this.activeMakingLabel = `₹${value} Flat (${this.makingMode === 'inherit' ? 'Touch Standard' : 'Custom'})`;
                } else {
                    this.makingCharge = Math.round((this.goldValue * value) / 100);
                    this.activeMakingLabel = `${value}% of Gold (${this.makingMode === 'inherit' ? 'Touch Standard' : 'Custom'})`;
                }

                this.subtotal = this.goldValue + this.makingCharge + (this.stonePrice || 0);
                this.gst = Math.round((this.subtotal * 3) / 100);
                this.totalPrice = this.subtotal + this.gst;
            },

            formatNumber(num) {
                return Number(num).toLocaleString('en-IN');
            }
        }
    }
</script>
@endpush
