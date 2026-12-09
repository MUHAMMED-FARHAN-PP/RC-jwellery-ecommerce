@extends('layouts.jewellery')

@section('title', 'Old Gold Rate Calculator & Exchange - RC Jewellery')

@section('content')
<div class="py-10 sm:py-14 bg-[#FAF7F2] min-h-screen text-[#003829]" x-data="oldGoldCalculator({{ $rate24kBuying }}, {{ (float) ($meltingLossPercent ?? 1.0) }}, @js(old('customer_name', auth()->user()->name ?? '')), @js(old('customer_mobile', '')), @js(old('item_description', '')))">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Compact Header -->
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="text-[11px] font-bold text-[#A68246] tracking-[0.22em] uppercase">
                Old Gold Exchange Desk
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#003829] mt-1">
                Old Gold Calculator &amp; Exchange
            </h1>
            <p class="text-[#4a5f54] text-xs sm:text-sm mt-2">
                Select your gold touch purity and weight to see your instant exchange price, then submit to send directly to Admin WhatsApp.
            </p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- 1. EXCHANGE PRICE FIRST: PROMINENT LIVE VALUATION CARD -->
        <div class="bg-[#002d21] text-white rounded-2xl p-6 sm:p-8 border border-[#0a5440] shadow-xl mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#C8A464]">
                        Estimated Exchange Price
                    </span>
                    <div class="font-serif font-bold text-4xl sm:text-5xl text-white mt-1" x-text="'₹' + formatMoney(exchangeValue)"></div>
                    <p class="text-xs text-[#B8B0A6] mt-1.5">
                        100% full value credit on new jewellery exchange with computerized XRF touch assay.
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-4 sm:gap-6 pt-4 md:pt-0 border-t md:border-t-0 md:border-l border-[#0a5440] md:pl-8 text-xs">
                    <div>
                        <div class="text-[10px] uppercase tracking-wider text-[#A8A096]">Old Gold Rate</div>
                        <div class="font-bold text-base sm:text-lg text-[#C8A464] mt-0.5">₹{{ number_format($rate24kBuying) }}<span class="text-[10px] font-normal text-[#A8A096]">/g</span></div>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase tracking-wider text-[#A8A096]">Touch Purity</div>
                        <div class="font-bold text-base sm:text-lg text-white mt-0.5" x-text="'Touch ' + touchPurity + '%'"></div>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase tracking-wider text-[#A8A096]">Net Weight</div>
                        <div class="font-bold text-base sm:text-lg text-white mt-0.5" x-text="netMeltingWeight.toFixed(2) + ' g'"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. SIMPLE CALCULATOR, REGISTRATION & LIVE BILL PREVIEW -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 bg-white rounded-2xl p-6 sm:p-8 border border-[#EBE4D8] shadow-sm space-y-6 text-xs">

            <!-- Step 1: Gold Purity / Touch (Placed Before Weight) -->
            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="font-bold text-[#003829] text-xs uppercase tracking-wider">
                        1. Gold Purity / Touch
                    </label>
                    <span class="text-[#A68246] font-bold" x-text="'Touch ' + touchPurity + '%'"></span>
                </div>
                <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                    <button type="button" @click="setTouch(99.9)" :class="touchPurity == 99.9 ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-2.5 px-2 rounded-xl text-center border transition">
                        <div class="font-bold text-xs">Touch 99.9</div>
                        <div class="text-[10px] opacity-80">24K Pure</div>
                    </button>
                    <button type="button" @click="setTouch(99.5)" :class="touchPurity == 99.5 ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-2.5 px-2 rounded-xl text-center border transition">
                        <div class="font-bold text-xs">Touch 99.5</div>
                        <div class="text-[10px] opacity-80">24K Bullion</div>
                    </button>
                    <button type="button" @click="setTouch(91.6)" :class="touchPurity == 91.6 ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-2.5 px-2 rounded-xl text-center border transition">
                        <div class="font-bold text-xs">Touch 92</div>
                        <div class="text-[10px] opacity-80">22K 916</div>
                    </button>
                    <button type="button" @click="setTouch(85.0)" :class="touchPurity == 85.0 ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-2.5 px-2 rounded-xl text-center border transition">
                        <div class="font-bold text-xs">Touch 85</div>
                        <div class="text-[10px] opacity-80">20K KDM</div>
                    </button>
                    <button type="button" @click="setTouch(75.0)" :class="touchPurity == 75.0 ? 'bg-[#003829] text-white font-bold border-[#003829] shadow-sm' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-2.5 px-2 rounded-xl text-center border transition">
                        <div class="font-bold text-xs">Touch 75</div>
                        <div class="text-[10px] opacity-80">18K Gold</div>
                    </button>
                </div>
            </div>

            <!-- Step 2: Gross Weight & Stone Deduction -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-5 border-t border-[#EBE4D8]">
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="font-bold text-[#003829] text-xs uppercase tracking-wider">
                            2. Old Gold Gross Weight (g)
                        </label>
                        <span class="text-[#A68246] font-bold" x-text="grossWeight.toFixed(2) + ' g'"></span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <input type="number" step="0.01" min="0.1" max="500" x-model.number="grossWeight" @input="calculate()" class="w-28 bg-[#FAF7F2] text-[#003829] font-bold px-3 py-2 rounded-xl border border-[#EBE4D8] focus:outline-none focus:border-[#A68246] text-center">
                        <button type="button" @click="setWeight(4)" :class="grossWeight == 4 ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="px-2.5 py-1.5 rounded-lg text-[11px] border transition">4g</button>
                        <button type="button" @click="setWeight(8)" :class="grossWeight == 8 ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#F7F1E8] text-[#003829] font-semibold border-[#E5D7BF]'" class="px-2.5 py-1.5 rounded-lg text-[11px] border transition">8g (1 Pavan)</button>
                        <button type="button" @click="setWeight(16)" :class="grossWeight == 16 ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="px-2.5 py-1.5 rounded-lg text-[11px] border transition">16g</button>
                        <button type="button" @click="setWeight(24)" :class="grossWeight == 24 ? 'bg-[#003829] text-white font-bold border-[#003829]' : 'bg-[#FAF7F2] text-[#4a5f54] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="px-2.5 py-1.5 rounded-lg text-[11px] border transition">24g</button>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="font-bold text-[#003829] text-xs uppercase tracking-wider">
                            3. Stone / Wax Deduction (g)
                        </label>
                        <span class="text-[#8E6D36] font-semibold text-[11px]" x-text="deductionWeight > 0 ? ('- ' + deductionWeight.toFixed(2) + ' g') : '0.00 g (None)'"></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="number" step="0.01" min="0" max="100" x-model.number="deductionWeight" @input="calculate()" placeholder="0.0" class="w-28 bg-[#FAF7F2] text-[#003829] font-bold px-3 py-2 rounded-xl border border-[#EBE4D8] focus:outline-none focus:border-[#A68246] text-center">
                        <span class="text-[11px] text-[#5e7368]">Optional weight of stones, lac, or wax</span>
                    </div>
                </div>
            </div>

            <!-- Step 3: Simple Registration Form (Sends Directly to Admin WhatsApp) -->
            <div class="pt-6 border-t border-[#EBE4D8]">
                <h2 class="font-serif font-bold text-xl text-[#003829] mb-1">Register Old Gold Exchange</h2>
                <p class="text-[#4a5f54] text-xs mb-5">Enter your details below to register and send your valuation directly to Admin WhatsApp.</p>

                <form action="{{ route('jewellery.old_gold.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="gross_weight" :value="grossWeight">
                    <input type="hidden" name="stone_wax_deduction" :value="deductionWeight">
                    <input type="hidden" name="touch_purity" :value="touchPurity">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-[#003829] mb-1.5">Your Name <span class="text-[#A68246]">*</span></label>
                            <input type="text" name="customer_name" required x-model="customerName" placeholder="Full Name" class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829] text-xs focus:bg-white focus:outline-none focus:border-[#A68246]">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#003829] mb-1.5">Mobile Number <span class="text-[#A68246]">*</span></label>
                            <input type="tel" name="customer_mobile" required x-model="customerMobile" placeholder="10-digit mobile number" class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829] text-xs focus:bg-white focus:outline-none focus:border-[#A68246]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-[#003829] mb-1.5">Item Description</label>
                            <input type="text" name="item_description" x-model="itemDescription" placeholder="e.g. 2 Old Bangles, 1 Chain" class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829] text-xs focus:bg-white focus:outline-none focus:border-[#A68246]">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#003829] mb-1.5">Exchange Preference <span class="text-[#A68246]">*</span></label>
                            <select name="exchange_type" required x-model="exchangeType" class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829] text-xs focus:bg-white focus:outline-none focus:border-[#A68246]">
                                <option value="exchange_jewellery">Exchange for New Jewellery (100% Value)</option>
                                <option value="cash_payout">Cash / Bank Transfer</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-semibold text-xs uppercase tracking-[0.14em] shadow-sm transition flex items-center justify-center gap-2">
                        <i class="fa-brands fa-whatsapp text-[#25D366] text-base"></i>
                        <span>Register &amp; Send to Admin WhatsApp</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Live Old Gold Bill Preview (5 Cols) -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-2xl border border-[#EBE4D8] shadow-sm overflow-hidden sticky top-24">
                <div class="bg-[#F7F1E8] px-6 py-4 border-b border-[#EBE4D8] flex items-center justify-between">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#A68246]">Live Estimate</div>
                        <h3 class="font-serif text-lg font-bold text-[#003829]">Old Gold Bill Preview</h3>
                    </div>
                    <span class="text-[11px] font-mono text-[#4a5f54]">{{ now()->format('d M Y') }}</span>
                </div>

                <div class="p-6 space-y-4 text-xs">
                    <!-- Store & Customer Summary -->
                    <div class="flex items-center justify-between pb-3 border-b border-dashed border-[#DFD6C7]">
                        <div>
                            <div class="font-serif font-bold text-sm tracking-wider uppercase text-[#003829]">{{ \App\Models\Setting::get('site_name', 'RC JEWELLERY') }}</div>
                            <div class="text-[10px] text-[#5e7368]">XRF Touch Assay Valuation</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-[#FAF7F2] border border-[#EBE4D8] text-[10px] font-semibold text-[#003829]" x-text="exchangeType === 'exchange_jewellery' ? 'Jewellery Exchange' : 'Cash / Bank'"></span>
                    </div>

                    <div class="space-y-1.5 text-[11px] pb-3 border-b border-dashed border-[#DFD6C7]">
                        <div class="flex justify-between">
                            <span class="text-[#5e7368]">Customer:</span>
                            <span class="font-semibold text-[#003829]" x-text="customerName ? customerName : 'Walk-in Customer'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#5e7368]">Mobile:</span>
                            <span class="font-mono text-[#003829]" x-text="customerMobile ? customerMobile : '—'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#5e7368]">Item:</span>
                            <span class="text-[#003829] text-right max-w-[180px] truncate" x-text="itemDescription ? itemDescription : 'Old Gold Ornaments'"></span>
                        </div>
                    </div>

                    <!-- Weight & Purity Calculation Rows -->
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between text-[#4a5f54]">
                            <span>Touch Purity:</span>
                            <span class="font-semibold text-[#003829]" x-text="'Touch ' + touchPurity + '%'"></span>
                        </div>
                        <div class="flex justify-between text-[#4a5f54]">
                            <span>Gross Weight:</span>
                            <span class="font-semibold text-[#003829]" x-text="grossWeight.toFixed(2) + ' g'"></span>
                        </div>
                        <div class="flex justify-between text-[#4a5f54]">
                            <span>Stone / Wax Deduction:</span>
                            <span class="font-semibold text-[#8E6D36]" x-text="'- ' + deductionWeight.toFixed(2) + ' g'"></span>
                        </div>
                        <div class="flex justify-between text-[#4a5f54]">
                            <span>Net Melting Weight:</span>
                            <span class="font-semibold text-[#003829]" x-text="netMeltingWeight.toFixed(2) + ' g'"></span>
                        </div>
                        <div class="flex justify-between text-[#4a5f54]">
                            <span>Melting Loss ({{ number_format((float) ($meltingLossPercent ?? 1.0), 1) }}%):</span>
                            <span class="font-semibold text-[#8E6D36]" x-text="'- ' + meltingLossGrams.toFixed(3) + ' g'"></span>
                        </div>
                        <div class="flex justify-between text-[#4a5f54]">
                            <span>Old Gold Rate:</span>
                            <span class="font-mono font-semibold text-[#003829]">₹{{ number_format($rate24kBuying) }}/g</span>
                        </div>
                    </div>

                    <!-- Total Exchange Value -->
                    <div class="pt-4 border-t border-[#EBE4D8] flex items-baseline justify-between">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-[#003829]">Exchange Value</div>
                            <div class="text-[10px] text-[#A68246]">100% value on new jewellery</div>
                        </div>
                        <div class="font-serif text-2xl font-bold text-[#003829]" x-text="'₹' + formatMoney(exchangeValue)"></div>
                    </div>
                </div>
            </div>
        </div>
        </div>

    </div>
</div>

<script>
function oldGoldCalculator(buyingRate24k, meltingLossPct = 1.0, initialName = '', initialMobile = '', initialItem = '') {
    const urlParams = new URLSearchParams(window.location.search);
    const initialGross = parseFloat(urlParams.get('gross_weight')) || 10.0;
    const initialDed = parseFloat(urlParams.get('deduction_weight')) || 0.0;
    const initialTouch = parseFloat(urlParams.get('touch_purity')) || 91.6;

    return {
        buyingRate: buyingRate24k,
        grossWeight: initialGross,
        deductionWeight: initialDed,
        touchPurity: initialTouch,
        meltingLoss: parseFloat(meltingLossPct) || 0,
        customerName: initialName,
        customerMobile: initialMobile,
        itemDescription: initialItem,
        exchangeType: 'exchange_jewellery',

        netMeltingWeight: 10.0,
        meltingLossGrams: 0.0,
        fineGoldGrams: 9.068,
        exchangeValue: 0,

        init() {
            this.calculate();
        },

        setTouch(val) {
            this.touchPurity = val;
            this.calculate();
        },

        setWeight(val) {
            this.grossWeight = val;
            this.calculate();
        },

        calculate() {
            const gross = Math.max(0, parseFloat(this.grossWeight) || 0);
            const ded = Math.max(0, parseFloat(this.deductionWeight) || 0);
            const net = Math.max(0, gross - ded);
            const touch = Math.max(0, Math.min(105, parseFloat(this.touchPurity) || 0));
            const lossPct = Math.max(0, parseFloat(this.meltingLoss) || 0);

            this.netMeltingWeight = net;
            const pureBeforeLoss = net * (touch / 100);
            this.meltingLossGrams = pureBeforeLoss * (lossPct / 100);
            const fineGold = pureBeforeLoss * (1 - (lossPct / 100));
            this.fineGoldGrams = Math.max(0, fineGold);

            this.exchangeValue = Math.round(this.fineGoldGrams * this.buyingRate);
        },

        formatMoney(val) {
            return Number(val).toLocaleString('en-IN');
        }
    }
}
</script>
@endsection
