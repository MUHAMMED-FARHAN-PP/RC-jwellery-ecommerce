@extends('layouts.admin')

@section('title', 'Edit Category - ' . $category->name)
@section('page_title', 'Edit Jewellery Category & Benchmark')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="editCategoryForm()">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 hover:text-stone-800 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Categories</span>
        </a>

        <div class="flex items-center gap-2">
            <span class="px-2.5 py-1 rounded-full text-[11px] font-mono font-bold bg-stone-100 text-stone-700 border border-stone-200">
                {{ $category->slug }}
            </span>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200 shadow-sm">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-6 text-xs">
            @csrf
            @method('PUT')
            <input type="hidden" name="category_type" value="{{ $category->category_type ?? 'item' }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block font-semibold text-stone-800 mb-1">Category Name *</label>
                    <input type="text" name="name" required value="{{ old('name', $category->name) }}" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs font-bold text-stone-900">
                </div>

                <div>
                    <label class="block font-semibold text-stone-800 mb-1">URL Slug *</label>
                    <input type="text" name="slug" required value="{{ old('slug', $category->slug) }}" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs font-mono">
                </div>

                <div>
                    <label class="block font-semibold text-stone-800 mb-1">FontAwesome Icon Class</label>
                    <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs">
                </div>
            </div>

            <!-- CATEGORY WEIGHT SPECIFICATIONS (Requested by user) -->
            <div class="p-5 rounded-2xl bg-emerald-50/70 border border-emerald-200/90 space-y-3">
                <div class="flex items-center justify-between">
                    <label class="block font-bold text-emerald-950 text-xs uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-scale-balanced text-emerald-700"></i>
                        <span>Category Weight Specifications (Grams) *</span>
                    </label>
                    <span class="text-[10px] text-stone-500">Benchmark & default weight for items in this category</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Benchmark / Default Weight (g) *</label>
                        <div class="relative">
                            <input type="number" step="0.001" min="0.01" name="benchmark_weight" x-model.number="benchmarkWeight" placeholder="8.000" class="w-full pl-3 pr-10 py-2 border border-stone-300 rounded-xl bg-white font-bold text-xs focus:outline-none focus:ring-1 focus:ring-emerald-600 text-stone-950">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 font-mono text-stone-400 font-bold text-[10px]">g</span>
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Typical Min Weight (g)</label>
                        <input type="number" step="0.001" min="0" name="min_weight" x-model.number="minWeight" placeholder="Optional min" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white text-xs focus:outline-none focus:ring-1 focus:ring-emerald-600">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Typical Max Weight (g)</label>
                        <input type="number" step="0.001" min="0" name="max_weight" x-model.number="maxWeight" placeholder="Optional max" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white text-xs focus:outline-none focus:ring-1 focus:ring-emerald-600">
                    </div>
                </div>

                <!-- Quick Weight Selection Pills -->
                <div class="flex flex-wrap items-center gap-1.5 pt-1">
                    <span class="text-[10px] text-stone-500 font-semibold mr-1">Quick Benchmark Weight:</span>
                    <button type="button" @click="setBenchmarkWeight(2.000, 1.000, 6.000)" class="px-2.5 py-1 rounded-lg bg-white border border-stone-300 hover:bg-emerald-100 hover:border-emerald-300 text-[10px] font-bold text-stone-800 transition-colors">2g (Rings/Studs)</button>
                    <button type="button" @click="setBenchmarkWeight(4.000, 2.000, 10.000)" class="px-2.5 py-1 rounded-lg bg-white border border-stone-300 hover:bg-emerald-100 hover:border-emerald-300 text-[10px] font-bold text-stone-800 transition-colors">4g</button>
                    <button type="button" @click="setBenchmarkWeight(8.000, 4.000, 20.000)" class="px-2.5 py-1 rounded-lg bg-emerald-100 border-2 border-emerald-400 hover:bg-emerald-200 text-[10px] font-black text-emerald-950 transition-colors shadow-xs">8g (1 Pavan)</button>
                    <button type="button" @click="setBenchmarkWeight(16.000, 8.000, 32.000)" class="px-2.5 py-1 rounded-lg bg-emerald-100 border-2 border-emerald-400 hover:bg-emerald-200 text-[10px] font-black text-emerald-950 transition-colors shadow-xs">16g (2 Pavan)</button>
                    <button type="button" @click="setBenchmarkWeight(24.000, 12.000, 48.000)" class="px-2.5 py-1 rounded-lg bg-white border border-stone-300 hover:bg-emerald-100 hover:border-emerald-300 text-[10px] font-bold text-stone-800 transition-colors">24g (3 Pavan)</button>
                    <button type="button" @click="setBenchmarkWeight(48.000, 24.000, 96.000)" class="px-2.5 py-1 rounded-lg bg-white border border-stone-300 hover:bg-emerald-100 hover:border-emerald-300 text-[10px] font-bold text-stone-800 transition-colors">48g (Temple Haar)</button>
                    <button type="button" @click="setBenchmarkWeight(64.000, 40.000, 150.000)" class="px-2.5 py-1 rounded-lg bg-white border border-stone-300 hover:bg-emerald-100 hover:border-emerald-300 text-[10px] font-bold text-stone-800 transition-colors">64g (Bridal Set)</button>
                </div>
            </div>

            <!-- INTERACTIVE TOUCH SCALE SCROLL BAR / SLIDER (Requested by user) -->
            <div class="p-5 rounded-2xl bg-gradient-to-br from-amber-50/80 via-gold-50/50 to-orange-50/40 border-2 border-amber-300/80 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-sliders text-amber-700 text-sm"></i>
                        <h4 class="font-serif font-bold text-sm text-stone-900">Touch Scale Scroll Bar & Selector</h4>
                    </div>
                    <span class="text-[11px] text-amber-900 font-semibold">Slide scroll bar to set fine purity scale</span>
                </div>

                <!-- Interactive Range Slider / Scroll Bar -->
                <div class="space-y-2 pt-1">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-[11px] font-semibold text-stone-600">Drag touch scale scroll bar:</span>
                        <div class="flex items-center gap-1.5">
                            <span class="text-[11px] text-stone-500">Fine Tune:</span>
                            <input type="number" step="0.1" min="50" max="115" x-model.number="touchValue" @input="onNumberChange()" class="w-20 px-2 py-1 text-center border-2 border-amber-400 rounded-lg font-mono font-black text-amber-950 text-xs bg-white focus:outline-none focus:ring-1 focus:ring-amber-600">
                        </div>
                    </div>

                    <div class="relative py-2">
                        <input type="range" min="80" max="110" step="0.5" x-model.number="touchValue" @input="onSliderChange()" class="w-full h-3 bg-gradient-to-r from-amber-200 via-gold-400 to-emerald-600 rounded-lg appearance-none cursor-pointer accent-amber-800 shadow-inner">
                        
                        <!-- Tick Scale Labels -->
                        <div class="flex justify-between text-[10px] text-stone-500 font-mono pt-1.5 px-0.5 font-semibold">
                            <span>80 (Alloy)</span>
                            <span>85</span>
                            <span>90</span>
                            <span class="text-amber-800 font-bold">92 (Lt)</span>
                            <span class="text-emerald-700 font-bold">95 (BIS 916)</span>
                            <span>97</span>
                            <span>100 (24K)</span>
                            <span>105 (Bridal)</span>
                            <span>110</span>
                        </div>
                    </div>

                    <!-- Touch Milestone Quick Buttons -->
                    <div class="flex flex-wrap items-center gap-1.5 pt-1">
                        <span class="text-[10px] text-stone-500 font-semibold mr-1">Milestones:</span>
                        <button type="button" @click="setTouch(92)" :class="touchValue == 92 ? 'bg-amber-600 text-white font-bold' : 'bg-white text-stone-700 border border-stone-300'" class="px-2 py-0.5 rounded-md text-[10px] transition-colors">Touch 92</button>
                        <button type="button" @click="setTouch(93)" :class="touchValue == 93 ? 'bg-amber-600 text-white font-bold' : 'bg-white text-stone-700 border border-stone-300'" class="px-2 py-0.5 rounded-md text-[10px] transition-colors">Touch 93</button>
                        <button type="button" @click="setTouch(94)" :class="touchValue == 94 ? 'bg-amber-600 text-white font-bold' : 'bg-white text-stone-700 border border-stone-300'" class="px-2 py-0.5 rounded-md text-[10px] transition-colors">Touch 94</button>
                        <button type="button" @click="setTouch(95)" :class="touchValue == 95 ? 'bg-emerald-800 text-gold-300 font-bold border-2 border-emerald-950 shadow-xs' : 'bg-white text-stone-700 border border-stone-300'" class="px-2 py-0.5 rounded-md text-[10px] transition-colors font-bold">Touch 95 ★ (BIS 916)</button>
                        <button type="button" @click="setTouch(96)" :class="touchValue == 96 ? 'bg-amber-600 text-white font-bold' : 'bg-white text-stone-700 border border-stone-300'" class="px-2 py-0.5 rounded-md text-[10px] transition-colors">Touch 96</button>
                        <button type="button" @click="setTouch(97)" :class="touchValue == 97 ? 'bg-amber-600 text-white font-bold' : 'bg-white text-stone-700 border border-stone-300'" class="px-2 py-0.5 rounded-md text-[10px] transition-colors">Touch 97</button>
                        <button type="button" @click="setTouch(98)" :class="touchValue == 98 ? 'bg-amber-600 text-white font-bold' : 'bg-white text-stone-700 border border-stone-300'" class="px-2 py-0.5 rounded-md text-[10px] transition-colors">Touch 98</button>
                        <button type="button" @click="setTouch(100)" :class="touchValue == 100 ? 'bg-amber-600 text-white font-bold' : 'bg-white text-stone-700 border border-stone-300'" class="px-2 py-0.5 rounded-md text-[10px] transition-colors">Touch 100 (24K)</button>
                        <button type="button" @click="setTouch(105)" :class="touchValue == 105 ? 'bg-amber-600 text-white font-bold' : 'bg-white text-stone-700 border border-stone-300'" class="px-2 py-0.5 rounded-md text-[10px] transition-colors">Touch 105</button>
                    </div>

                    <!-- Live Indicator Info Box -->
                    <div class="p-3 bg-white rounded-xl border border-amber-200 flex flex-wrap items-center justify-between gap-2 shadow-xs mt-2">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-lg bg-amber-900 text-gold-300 font-mono font-black text-xs" x-text="'Touch ' + touchValue"></span>
                            <span class="font-bold text-stone-900" x-text="touchClassification"></span>
                        </div>
                        <div class="text-[11px] text-stone-600 font-mono">
                            Live Rate Formula: <b class="text-amber-900" x-text="'₹' + Math.round(12458 * (touchValue / 100)).toLocaleString('en-IN') + ' /g'"></b>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-amber-200">
                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Touch Value Numeric</label>
                        <input type="number" step="0.01" min="50" max="115" name="touch_value" x-model.number="touchValue" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-amber-600 text-xs font-bold text-stone-900">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Touch Display Label</label>
                        <input type="text" name="touch_label" x-model="touchLabel" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-amber-600 text-xs font-semibold">
                    </div>
                </div>
            </div>

            <!-- MAKING CHARGE CONFIGURATION BOX -->
            <div class="p-5 rounded-2xl bg-gold-50 border border-gold-300 space-y-4">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-calculator text-gold-700 text-base"></i>
                    <h4 class="font-serif font-bold text-sm text-stone-900">Craftsmanship Making Charge Configuration</h4>
                </div>
                <p class="text-[11px] text-stone-600">
                    Updating this making charge will immediately update the calculated price of all products in this category (unless overridden at the product level).
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Charge Type *</label>
                        <select name="making_charge_type" required class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs font-semibold">
                            <option value="percentage" {{ old('making_charge_type', $category->making_charge_type) === 'percentage' ? 'selected' : '' }}>Percentage (%) of Gold Value</option>
                            <option value="per_gram" {{ old('making_charge_type', $category->making_charge_type) === 'per_gram' ? 'selected' : '' }}>Per Gram Rate (₹ / gram)</option>
                            <option value="flat" {{ old('making_charge_type', $category->making_charge_type) === 'flat' ? 'selected' : '' }}>Flat Fixed Amount (₹)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Making Charge Value *</label>
                        <input type="number" step="0.01" min="0" name="making_charge_value" required value="{{ old('making_charge_value', $category->making_charge_value) }}" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs font-bold text-stone-900">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Minimum Making Charge (₹)</label>
                        <input type="number" step="1" min="0" name="min_making_charge" value="{{ old('min_making_charge', $category->min_making_charge) }}" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs">
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-stone-800 mb-1">Category Image URL</label>
                <input type="text" name="image" value="{{ old('image', $category->image) }}" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs">
            </div>

            <div>
                <label class="block font-semibold text-stone-800 mb-1">Category Description</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="flex items-center gap-6 pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="accent-gold-600 rounded">
                    <span class="font-semibold text-stone-800">Active & Visible in Storefront</span>
                </label>
            </div>

            <div class="pt-4 border-t border-stone-100 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-stone-950 font-bold rounded-xl text-xs uppercase tracking-wider transition-colors shadow flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Update Category & Benchmarks</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function editCategoryForm() {
        return {
            categoryType: '{{ old('category_type', $category->category_type ?? ($category->is_touch_base ? 'touch' : 'item')) }}',
            benchmarkWeight: {{ (float) old('benchmark_weight', $category->benchmark_weight ?? 8.000) }},
            minWeight: {{ ($category->min_weight !== null) ? (float) $category->min_weight : 'null' }},
            maxWeight: {{ ($category->max_weight !== null) ? (float) $category->max_weight : 'null' }},
            touchValue: {{ (float) old('touch_value', $category->touch_value ?? 95.00) }},
            touchLabel: '{{ old('touch_label', $category->effective_touch_label) }}',

            get touchClassification() {
                const t = this.touchValue;
                if (t >= 105) return 'Heavy Masterpiece / Antique Temple Bridal Grade';
                if (t >= 100) return '24K Pure Gold / Nakshi Handcrafted';
                if (t >= 97) return 'Chiseled Men’s Kadas & Heavy Signet Rings';
                if (t >= 95) return 'Standard BIS 916 Hallmark Fine Jewellery';
                if (t >= 93) return 'Faceted Daily Bangles & Floral Studs';
                if (t >= 91.6) return 'Lightweight 22K Chains & Plain Bands';
                return 'Traditional Alloy Benchmark';
            },

            setTouch(val) {
                this.touchValue = val;
                this.touchLabel = 'Touch ' + val;
            },

            onSliderChange() {
                this.touchLabel = 'Touch ' + this.touchValue;
            },

            onNumberChange() {
                this.touchLabel = 'Touch ' + this.touchValue;
            },

            setBenchmarkWeight(b, min, max) {
                this.benchmarkWeight = b;
                this.minWeight = min;
                this.maxWeight = max;
            }
        }
    }
</script>
@endpush
