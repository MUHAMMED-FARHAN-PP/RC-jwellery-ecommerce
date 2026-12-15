@extends('layouts.admin')

@section('title', 'Add Jewellery Item')
@section('page_title', 'Create Jewellery Product')

@section('content')
<div class="max-w-6xl mx-auto space-y-6" x-data="productForm()">
    <!-- Top Action Bar -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 hover:text-stone-900 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Jewellery Inventory</span>
        </a>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                <i class="fa-solid fa-bolt text-gold-600"></i> Fast Item Creation Mode
            </span>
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

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="createProductForm">
        @csrf
        <input type="hidden" name="touch_value" x-model="touchValue">
        <input type="hidden" name="making_charge_type" :value="makingMode === 'inherit' ? 'inherit' : customMakingType">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Express 4-Step Form (8 cols) -->
            <div class="lg:col-span-8 space-y-5 text-xs">

                <!-- PRIMARY CARD: Express Item Creation -->
                <div class="bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 border border-[#E8DFD1] shadow-sm space-y-5">
                    <div class="flex items-center justify-between border-b border-[#E8DFD1] pb-3">
                        <div>
                            <h3 class="font-serif font-bold text-xl text-[#00281e]">Quick Add Jewellery Item</h3>
                            <p class="text-[11px] text-stone-500">Just enter Name, Category, Touch &amp; Weight — everything else is auto-filled.</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-200">
                            4-Field Express
                        </span>
                    </div>

                    <!-- 1. ITEM NAME -->
                    <div>
                        <label class="block font-bold text-[#00281e] mb-1">1. Item Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" required x-model="name" placeholder="e.g. Royal Traditional Kerala Kasu Mala" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] bg-white rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00563f] font-semibold text-xs">
                        <div class="flex flex-wrap items-center gap-1.5 mt-2">
                            <span class="text-[10px] text-stone-400 font-medium">Quick fill:</span>
                            <button type="button" @click="suggestTitle('Royal Traditional Kerala Kasu Mala')" class="px-2 py-0.5 rounded-md bg-[#FAF7F2] hover:bg-gold-100 text-stone-700 border border-[#E8DFD1] text-[10px] transition">+ Kerala Kasu Mala</button>
                            <button type="button" @click="suggestTitle('Heritage Antique Temple Necklace')" class="px-2 py-0.5 rounded-md bg-[#FAF7F2] hover:bg-gold-100 text-stone-700 border border-[#E8DFD1] text-[10px] transition">+ Temple Necklace</button>
                            <button type="button" @click="suggestTitle('Aura Solitaire 22K Gold Ring')" class="px-2 py-0.5 rounded-md bg-[#FAF7F2] hover:bg-gold-100 text-stone-700 border border-[#E8DFD1] text-[10px] transition">+ Solitaire Ring</button>
                            <button type="button" @click="suggestTitle('Daily Wear Sleek Gold Chain')" class="px-2 py-0.5 rounded-md bg-[#FAF7F2] hover:bg-gold-100 text-stone-700 border border-[#E8DFD1] text-[10px] transition">+ Sleek Chain</button>
                        </div>
                    </div>

                    <!-- 2. CATEGORY & TOUCH CATEGORY BENCHMARK -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-[#00281e] mb-1">2. Storefront Category <span class="text-rose-500">*</span></label>
                            <select name="jewellery_category_id" required x-model.number="categoryId" @change="updateCategory()" class="w-full px-3.5 py-2.5 border border-[#D8CEBC] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00563f] font-bold bg-white text-[#00281e]">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (old('jewellery_category_id', $selectedCategoryId ?? null) == $cat->id) ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-[#00281e] mb-1">3. Touch Category Benchmark <span class="text-rose-500">*</span></label>
                            <select name="touch_category_id" x-model.number="touchCategoryId" @change="updateTouchCategory()" class="w-full px-3.5 py-2.5 border border-emerald-600/40 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00563f] font-bold bg-white text-[#00281e] text-xs">
                                <option value="">-- No Touch Benchmark (Manual) --</option>
                                @foreach($touchCategories as $tc)
                                    <option value="{{ $tc->id }}"
                                            data-touch="{{ (float)$tc->touch_value }}"
                                            data-type="{{ $tc->making_charge_type }}"
                                            data-value="{{ (float)$tc->making_charge_value }}"
                                            data-label="{{ $tc->effective_touch_label }}"
                                            {{ (old('touch_category_id', $selectedTouchCategoryId ?? ($touchCategories->firstWhere('slug', 'touch-95')?->id ?? 4)) == $tc->id) ? 'selected' : '' }}>
                                        {{ $tc->name }} — {{ $tc->making_charge_label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- 4. GROSS WEIGHT (GRAMS) -->
                    <div class="p-4 rounded-2xl bg-[#FAF7F2] border border-[#E8DFD1] space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="font-bold text-[#00281e] text-xs flex items-center gap-1.5">
                                <i class="fa-solid fa-scale-balanced text-gold-600"></i> 4. Gross Weight (Grams) <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-[11px] font-mono font-bold text-[#00563f]" x-text="'Net: ' + netGoldWeight.toFixed(3) + ' g'"></span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                            <div class="sm:col-span-5 relative">
                                <input type="number" step="0.001" min="0.01" name="gross_weight" required x-model.number="grossWeight" @input="recalculate()" placeholder="8.000" class="w-full pl-3.5 pr-12 py-2.5 border border-[#D8CEBC] rounded-xl bg-white font-bold text-sm focus:outline-none focus:ring-2 focus:ring-[#00563f] text-[#00281e]">
                                <span class="absolute right-3.5 top-1/2 -translate-y-1/2 font-mono text-stone-400 font-bold">g</span>
                            </div>
                            <div class="sm:col-span-7 flex flex-wrap items-center gap-1.5">
                                <button type="button" @click="setWeight(2.000)" class="px-2.5 py-1.5 rounded-lg bg-white border border-[#D8CEBC] hover:border-[#00563f] font-mono text-[11px] font-bold text-[#00281e]">2g</button>
                                <button type="button" @click="setWeight(4.000)" class="px-2.5 py-1.5 rounded-lg bg-white border border-[#D8CEBC] hover:border-[#00563f] font-mono text-[11px] font-bold text-[#00281e]">4g</button>
                                <button type="button" @click="setWeight(8.000)" class="px-2.5 py-1.5 rounded-lg bg-emerald-50 border border-emerald-400 hover:bg-emerald-100 font-mono text-[11px] font-black text-emerald-950">8g (1 Pavan)</button>
                                <button type="button" @click="setWeight(16.000)" class="px-2.5 py-1.5 rounded-lg bg-emerald-50 border border-emerald-400 hover:bg-emerald-100 font-mono text-[11px] font-black text-emerald-950">16g (2 Pavan)</button>
                                <button type="button" @click="setWeight(24.000)" class="px-2.5 py-1.5 rounded-lg bg-white border border-[#D8CEBC] hover:border-[#00563f] font-mono text-[11px] font-bold text-[#00281e]">24g</button>
                                <button type="button" @click="setWeight(50.000)" class="px-2.5 py-1.5 rounded-lg bg-white border border-[#D8CEBC] hover:border-[#00563f] font-mono text-[11px] font-bold text-[#00281e]">50g</button>
                            </div>
                        </div>
                    </div>

                    <!-- 5. PRODUCT PHOTO (Optional) -->
                    <div>
                        <label class="block font-bold text-[#00281e] mb-1">Product Photo <span class="text-stone-400 font-normal">(Optional — auto-uses category photo if skipped)</span></label>
                        <input type="file" name="primary_image_file" accept="image/*" class="w-full px-3 py-2 border border-[#D8CEBC] rounded-xl bg-[#FAF7F2] text-xs">
                    </div>
                </div>

                <!-- COLLAPSIBLE ACCORDION: Optional Overrides & Advanced Specs -->
                <div class="bg-[#FFFDF9] rounded-3xl border border-[#E8DFD1] shadow-sm overflow-hidden" x-data="{ open: false }">
                    <button type="button" @click="open = !open" class="w-full p-5 flex items-center justify-between hover:bg-[#FAF7F2] transition-colors text-left">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#FAF7F2] border border-[#E8DFD1] flex items-center justify-center text-[#00563f] font-bold">
                                <i class="fa-solid fa-sliders"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-[#00281e] text-sm">Optional Details (Purity, Custom Making, Stones, SKU, HUID)</h4>
                                <p class="text-[11px] text-stone-500">Already pre-filled with 22K Gold, Touch Standard Making, Stock 5 &amp; BIS Hallmark.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 text-xs font-semibold text-[#00563f]">
                            <span x-text="open ? 'Hide' : 'Customize'"></span>
                            <i class="fa-solid fa-chevron-down transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </div>
                    </button>

                    <div x-show="open" x-cloak class="p-6 border-t border-[#E8DFD1] space-y-5 bg-[#FAF7F2]/50">
                        <!-- Metal & Purity + Touch Slider -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Metal Type</label>
                                <select name="metal_type" x-model="metalType" @change="recalculate()" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white font-medium">
                                    <option value="gold">Gold</option>
                                    <option value="silver">Silver</option>
                                    <option value="platinum">Platinum</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Purity</label>
                                <select name="purity" x-model="purity" @change="recalculate()" class="w-full px-3 py-2 border border-stone-300 rounded-xl font-bold bg-white text-stone-900">
                                    <option value="22K">22K - BIS 916</option>
                                    <option value="24K">24K - Pure 999</option>
                                    <option value="18K">18K - Diamond</option>
                                    <option value="14K">14K - Everyday</option>
                                    <option value="999">999 Fine Silver</option>
                                    <option value="925">925 Sterling Silver</option>
                                </select>
                            </div>
                        </div>

                        <!-- Touch Scale Slider -->
                        <div class="p-3.5 rounded-xl bg-white border border-stone-200 space-y-1.5">
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="font-semibold text-stone-700">Fine-tune Touch Scale:</span>
                                <span class="font-mono font-bold text-[#00563f]" x-text="touchValue + ' Touch'"></span>
                            </div>
                            <input type="range" min="80" max="110" step="0.5" x-model.number="touchValue" @input="onSliderTouchChange()" class="w-full h-2 bg-gradient-to-r from-amber-200 via-gold-400 to-emerald-600 rounded-lg appearance-none cursor-pointer accent-emerald-800">
                        </div>

                        @if(auth()->user()?->isSuperAdmin())
                        <!-- Making Charge Mode -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="flex items-center gap-2 p-3 bg-white rounded-xl border border-stone-200 cursor-pointer">
                                <input type="radio" name="making_mode" value="inherit" x-model="makingMode" @change="onMakingModeChange()" class="accent-emerald-700">
                                <div>
                                    <div class="font-bold text-stone-900">Use Touch Standard</div>
                                    <div class="text-[10px] text-stone-500" x-text="activeTouchCat ? activeTouchCat.making_label : 'Category Default'"></div>
                                </div>
                            </label>
                            <label class="flex items-center gap-2 p-3 bg-white rounded-xl border border-stone-200 cursor-pointer">
                                <input type="radio" name="making_mode" value="custom" x-model="makingMode" @change="onMakingModeChange()" class="accent-emerald-700">
                                <div>
                                    <div class="font-bold text-stone-900">Custom Making Override</div>
                                    <div class="text-[10px] text-stone-500">Custom % or ₹/g</div>
                                </div>
                            </label>
                        </div>

                        <div x-show="makingMode === 'custom'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Override Type</label>
                                <select name="making_charge_type" x-model="customMakingType" @change="recalculate()" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white text-xs">
                                    <option value="percentage">Custom Percentage (%)</option>
                                    <option value="per_gram">Custom Per Gram Rate (₹ / g)</option>
                                    <option value="flat">Custom Flat Amount (₹)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Override Value</label>
                                <input type="number" step="0.01" min="0" name="making_charge_value" x-model.number="customMakingValue" @input="recalculate()" placeholder="12.00" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white font-bold text-xs">
                            </div>
                        </div>
                        @else
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-[11px] text-emerald-900">
                            <i class="fa-solid fa-lock text-emerald-700 mr-1"></i>
                            Making charge &amp; Touch Base pricing are locked to Super Admin's Touch Standard.
                        </div>
                        @endif

                        <!-- SKU, Gender & Stock -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block font-semibold text-stone-700">SKU / Code</label>
                                    <button type="button" @click="regenerateSku()" class="text-[10px] text-gold-700 font-bold hover:underline">Regenerate</button>
                                </div>
                                <input type="text" name="sku" x-model="sku" class="w-full px-3 py-2 border border-stone-300 rounded-xl font-mono text-xs bg-white">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Target Gender</label>
                                <select name="gender" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white">
                                    <option value="women" selected>Women</option>
                                    <option value="men">Men</option>
                                    <option value="unisex">Unisex</option>
                                    <option value="kids">Kids</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Stock Quantity</label>
                                <input type="number" name="stock_quantity" min="0" value="5" class="w-full px-3 py-2 border border-stone-300 rounded-xl font-bold bg-white">
                            </div>
                        </div>

                        <!-- Stones -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Stone Weight (g)</label>
                                <input type="number" step="0.001" min="0" name="stone_weight" x-model.number="stoneWeight" @input="recalculate()" placeholder="0.000" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Stone Cost (₹)</label>
                                <input type="number" step="100" min="0" name="stone_price" x-model.number="stonePrice" @input="recalculate()" placeholder="0.00" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Stone Description</label>
                                <input type="text" name="stone_description" placeholder="e.g. VVS-EF Solitaire" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white">
                            </div>
                        </div>

                        <!-- HUID & Image URL -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">HUID Code</label>
                                <input type="text" name="huid_code" placeholder="e.g. RC916X" class="w-full px-3 py-2 border border-stone-300 rounded-xl font-mono uppercase bg-white">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Or Image URL</label>
                                <input type="text" name="primary_image" placeholder="https://..." class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Product Description</label>
                            <textarea name="description" rows="2" placeholder="Leave empty to auto-generate..." class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white"></textarea>
                        </div>

                        <div class="flex flex-wrap items-center gap-6 pt-1">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="hallmark_certified" value="1" checked class="accent-emerald-700 rounded">
                                <span class="font-semibold text-stone-800">BIS 916 Hallmark</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_available" value="1" checked class="accent-emerald-700 rounded">
                                <span class="font-semibold text-stone-800">Available For Sale</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_featured" value="1" class="accent-emerald-700 rounded">
                                <span class="font-semibold text-stone-800">Featured</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_trending" value="1" class="accent-emerald-700 rounded">
                                <span class="font-semibold text-stone-800">Trending</span>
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
                <div class="bg-gradient-to-b from-[#003a2b] via-[#00291e] to-[#001711] rounded-3xl p-6 text-white shadow-xl border border-gold-400/40 space-y-4">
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

                    <!-- Fast Submit Button -->
                    <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-gold-500 via-gold-400 to-gold-500 hover:from-gold-400 hover:to-gold-300 text-stone-950 font-black rounded-2xl shadow-lg transition-all text-xs uppercase tracking-wider mt-4 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Save & Publish Item</span>
                    </button>
                    
                    <p class="text-[10px] text-center text-stone-400">Item appears immediately on storefront with live price calculation.</p>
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
            name: '{{ old('name', '') }}',
            sku: '{{ old('sku', 'RC-' . strtoupper(substr(md5(microtime()), 0, 6))) }}',
            metalType: '{{ old('metal_type', 'gold') }}',
            purity: '{{ old('purity', '22K') }}',
            categoryId: {{ (int) (old('jewellery_category_id', $selectedCategoryId ?? $categories->first()?->id ?? 1)) }},
            touchCategoryId: {{ (int) (old('touch_category_id', $selectedTouchCategoryId ?? ($touchCategories->firstWhere('slug', 'touch-95')?->id ?? $touchCategories->first()?->id ?? 0))) }},
            touchValue: {{ (float) (old('touch_value', 95.00)) }},
            selectedTouchLabel: 'Touch 95',
            activeTouchCat: null,
            grossWeight: {{ (float) (old('gross_weight', 8.000)) }},
            stoneWeight: {{ (float) (old('stone_weight', 0.000)) }},
            netGoldWeight: 8.000,
            makingMode: 'inherit',
            customMakingType: 'percentage',
            customMakingValue: 10.00,
            stonePrice: {{ (float) (old('stone_price', 0)) }},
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
                        benchmark_weight: {{ (float) ($c->benchmark_weight ?? 8.000) }},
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

            suggestTitle(title) {
                this.name = title;
            },

            setWeight(val) {
                this.grossWeight = val;
                this.recalculate();
            },

            regenerateSku() {
                const cat = this.categories[this.categoryId];
                const prefix = 'RC-' + (cat ? cat.slug.substring(0, 3).toUpperCase() : 'GLD');
                const random = Math.random().toString(36).substring(2, 7).toUpperCase();
                this.sku = prefix + '-' + random;
            },

            updateCategory() {
                this.regenerateSku();
                const cat = this.categories[this.categoryId];
                if (cat && cat.benchmark_weight) {
                    this.grossWeight = cat.benchmark_weight;
                }
                this.recalculate();
            },

            onSliderTouchChange() {
                // Find matching or closest touch category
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
                    this.selectedTouchLabel = 'None';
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
