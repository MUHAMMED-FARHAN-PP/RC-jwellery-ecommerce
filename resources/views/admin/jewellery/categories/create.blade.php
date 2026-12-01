@extends('layouts.admin')

@section('title', 'Add New Category')
@section('page_title', 'Create Jewellery Category')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="categoryForm()">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 hover:text-stone-800 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Categories</span>
        </a>
    </div>

    <!-- Quick Category Presets -->
    <div class="p-5 rounded-3xl bg-gradient-to-br from-emerald-50 via-gold-50 to-amber-50 border border-emerald-200 shadow-sm space-y-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-emerald-950 uppercase tracking-wider flex items-center gap-1.5">
                <i class="fa-solid fa-wand-magic-sparkles text-amber-500"></i> Fast Presets — Click to Auto-Fill Categories with Weights & Touch
            </span>
            <span class="text-[10px] text-stone-500">1-Click Auto Fill</span>
        </div>
        <div class="flex flex-wrap gap-2 text-xs">
            <button type="button" @click="fillPreset('Gold Bracelets & Kadas', 'bracelets', 'fa-shield', 'percentage', 11.0, 14.0, 6.0, 35.0, 95.0, 'https://images.unsplash.com/photo-1622434641406-a158123450f9?auto=format&fit=crop&w=800&q=80', 'Solid curb cuban bracelets, textured lion-head kadas, and Italian mesh bands.')" class="px-3 py-1.5 bg-white hover:bg-emerald-100 text-emerald-900 border border-emerald-300 rounded-xl font-semibold shadow-sm transition">
                <i class="fa-solid fa-shield text-gold-600 mr-1"></i> Bracelets (14g)
            </button>
            <button type="button" @click="fillPreset('Diamond Nose Pins & Studs', 'nose-pins', 'fa-star', 'flat', 450.0, 0.6, 0.2, 2.5, 94.0, 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=800&q=80', 'Single diamond solitaires, floral mukuthi, south Indian wire and screw nose studs.')" class="px-3 py-1.5 bg-white hover:bg-emerald-100 text-emerald-900 border border-emerald-300 rounded-xl font-semibold shadow-sm transition">
                <i class="fa-solid fa-star text-gold-600 mr-1"></i> Nose Pins (0.6g)
            </button>
            <button type="button" @click="fillPreset('Anklets & Silver Kolusu', 'anklets', 'fa-bell', 'percentage', 9.5, 20.0, 10.0, 80.0, 92.0, 'https://images.unsplash.com/photo-1535632787350-4e68ef0ac584?auto=format&fit=crop&w=800&q=80', 'Traditional musical ghungroo payal, lightweight daily silver & gold link anklets.')" class="px-3 py-1.5 bg-white hover:bg-emerald-100 text-emerald-900 border border-emerald-300 rounded-xl font-semibold shadow-sm transition">
                <i class="fa-solid fa-bell text-gold-600 mr-1"></i> Anklets (20g)
            </button>
            <button type="button" @click="fillPreset('Grand Bridal Chokers & Sets', 'bridal-sets', 'fa-chess-queen', 'percentage', 15.0, 64.0, 40.0, 150.0, 102.0, 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80', 'Grand heirloom bridal necklace sets, meenakari chokers, and matching maang tikka sets.')" class="px-3 py-1.5 bg-white hover:bg-emerald-100 text-emerald-900 border border-emerald-300 rounded-xl font-semibold shadow-sm transition">
                <i class="fa-solid fa-chess-queen text-gold-600 mr-1"></i> Bridal Sets (64g)
            </button>
            <button type="button" @click="fillPreset('Antique Temple Jewellery', 'temple-jewellery', 'fa-monument', 'percentage', 14.0, 48.0, 24.0, 125.0, 105.0, 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80', 'Authentic South Indian nakshi temple jewellery with Lakshmi and peacock engravings.')" class="px-3 py-1.5 bg-white hover:bg-emerald-100 text-emerald-900 border border-emerald-300 rounded-xl font-semibold shadow-sm transition">
                <i class="fa-solid fa-monument text-gold-600 mr-1"></i> Temple (48g)
            </button>
            <button type="button" @click="fillPreset('Kids & Baby Jewellery', 'kids-jewellery', 'fa-child', 'percentage', 8.5, 3.5, 1.0, 8.0, 92.0, 'https://images.unsplash.com/photo-1596944924616-7b38e7cfac36?auto=format&fit=crop&w=800&q=80', 'Nazariya black bead bangles, baby kadas, evil eye bracelets, and lightweight ear studs.')" class="px-3 py-1.5 bg-white hover:bg-emerald-100 text-emerald-900 border border-emerald-300 rounded-xl font-semibold shadow-sm transition">
                <i class="fa-solid fa-child text-gold-600 mr-1"></i> Kids (3.5g)
            </button>
            <button type="button" @click="fillPreset('Silver Articles & Pooja Essentials', 'silver-articles', 'fa-place-of-worship', 'per_gram', 25.0, 100.0, 20.0, 500.0, 99.0, 'https://images.unsplash.com/photo-1610375461246-83df859d849d?auto=format&fit=crop&w=800&q=80', 'Pure 999 silver diyas, kalash, pooja thalis, god idols, and gifting bullion bars.')" class="px-3 py-1.5 bg-white hover:bg-emerald-100 text-emerald-900 border border-emerald-300 rounded-xl font-semibold shadow-sm transition">
                <i class="fa-solid fa-place-of-worship text-gold-600 mr-1"></i> Silver Articles (100g)
            </button>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200 shadow-sm">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-6 text-xs">
            @csrf
            <input type="hidden" name="category_type" value="item">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block font-semibold text-stone-800 mb-1">Category Name *</label>
                    <input type="text" id="catName" name="name" required x-model="name" placeholder="e.g. Traditional Bangles, Chokers, Bracelets" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs font-semibold">
                </div>

                <div>
                    <label class="block font-semibold text-stone-800 mb-1">URL Slug (Optional)</label>
                    <input type="text" id="catSlug" name="slug" x-model="slug" placeholder="auto-generated-if-empty" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs">
                </div>

                <div>
                    <label class="block font-semibold text-stone-800 mb-1">FontAwesome Icon Class</label>
                    <input type="text" id="catIcon" name="icon" x-model="icon" placeholder="fa-ring, fa-gem, fa-shield, fa-bell" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs">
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

                    <!-- Touch Base Button Mode (92 through 105) -->
                    <div class="pt-2">
                        <div class="text-[11px] font-bold text-amber-950 mb-2 flex items-center justify-between">
                            <span>Select Touch Base (Click to Add Category Inside Touch):</span>
                            <span class="text-[10px] font-mono text-emerald_theme-800 bg-emerald-100 px-2 py-0.5 rounded-full">Touch 92 — Touch 105</span>
                        </div>
                        <div class="grid grid-cols-4 sm:grid-cols-7 gap-2">
                            @foreach(range(92, 105) as $t)
                                <button type="button" @click="setTouch({{ $t }})"
                                    :class="Math.round(touchValue) == {{ $t }} ? 'bg-[#00563f] text-gold-300 font-extrabold border-2 border-[#00291e] shadow-md scale-[1.03]' : 'bg-white text-stone-800 hover:bg-amber-100 border border-amber-300/80 font-semibold'"
                                    class="py-2 px-2 rounded-xl text-xs transition-all flex flex-col items-center justify-center">
                                    <span>Touch {{ $t }}</span>
                                    @if($t === 95)
                                        <span class="text-[9px] opacity-90">★ BIS 916</span>
                                    @elseif($t === 100)
                                        <span class="text-[9px] opacity-90">24K Pure</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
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
            <div class="p-5 rounded-2xl bg-gold-50 border border-gold-200 space-y-4">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-calculator text-gold-700 text-base"></i>
                    <h4 class="font-serif font-bold text-sm text-stone-900">Craftsmanship Making Charge Configuration</h4>
                </div>
                <p class="text-[11px] text-stone-600">
                    Set how making charge is calculated for items belonging to this category.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Charge Type *</label>
                        <select id="catChargeType" name="making_charge_type" required x-model="chargeType" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs font-semibold">
                            <option value="percentage">Percentage (%) of Gold Value</option>
                            <option value="per_gram">Per Gram Rate (₹ / gram)</option>
                            <option value="flat">Flat Fixed Amount (₹)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Making Charge Value *</label>
                        <input type="number" step="0.01" min="0" id="catChargeVal" name="making_charge_value" required x-model.number="chargeValue" placeholder="e.g. 12 for 12%, 550 for ₹550/g" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs font-bold">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Minimum Making Charge (₹)</label>
                        <input type="number" step="1" min="0" name="min_making_charge" x-model.number="minMakingCharge" placeholder="Optional minimum" class="w-full px-3 py-2 border border-stone-300 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs">
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-stone-800 mb-1">Category Image URL</label>
                <input type="text" id="catImage" name="image" x-model="image" placeholder="https://images.unsplash.com/photo-..." class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs">
            </div>

            <div>
                <label class="block font-semibold text-stone-800 mb-1">Category Description</label>
                <textarea id="catDesc" name="description" rows="3" x-model="description" placeholder="Brief description of jewellery styles in this category" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 text-xs"></textarea>
            </div>

            <div class="flex items-center gap-6 pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="accent-gold-600 rounded">
                    <span class="font-semibold text-stone-800">Active & Published</span>
                </label>
            </div>

            <div class="pt-4 border-t border-stone-100 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-stone-950 font-bold rounded-xl text-xs uppercase tracking-wider transition-colors shadow flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Create Category & Set Benchmark</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function categoryForm() {
        return {
            categoryType: 'item',
            name: '{{ old('name', '') }}',
            slug: '{{ old('slug', '') }}',
            icon: '{{ old('icon', 'fa-gem') }}',
            benchmarkWeight: {{ (float) old('benchmark_weight', 8.000) }},
            minWeight: {{ old('min_weight') ? (float) old('min_weight') : 'null' }},
            maxWeight: {{ old('max_weight') ? (float) old('max_weight') : 'null' }},
            touchValue: {{ (float) old('touch_value', $selectedTouch ?? 95.00) }},
            touchLabel: '{{ old('touch_label', 'Touch ' . rtrim(rtrim((string) ($selectedTouch ?? 95), '0'), '.')) }}',
            chargeType: '{{ old('making_charge_type', 'percentage') }}',
            chargeValue: {{ (float) old('making_charge_value', 10.00) }},
            minMakingCharge: {{ old('min_making_charge') ? (float) old('min_making_charge') : 'null' }},
            image: '{{ old('image', '') }}',
            description: '{{ old('description', '') }}',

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
                if (this.chargeType === 'percentage') {
                    if (val >= 105) this.chargeValue = 16.0;
                    else if (val >= 100) this.chargeValue = 12.5;
                    else if (val >= 97) this.chargeValue = 11.0;
                    else if (val >= 95) this.chargeValue = 10.0;
                    else if (val >= 92) this.chargeValue = 8.0;
                }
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
            },

            fillPreset(name, slug, icon, chargeType, chargeVal, benchmarkWeight, minWeight, maxWeight, touchVal, image, desc) {
                this.name = name;
                this.slug = slug;
                this.icon = icon;
                this.chargeType = chargeType;
                this.chargeValue = chargeVal;
                this.benchmarkWeight = benchmarkWeight;
                this.minWeight = minWeight;
                this.maxWeight = maxWeight;
                this.touchValue = touchVal;
                this.touchLabel = 'Touch ' + touchVal;
                this.image = image;
                this.description = desc;
                this.categoryType = 'item';
            }
        }
    }
</script>
@endpush
