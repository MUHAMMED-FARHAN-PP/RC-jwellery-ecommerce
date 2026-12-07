@extends('layouts.jewellery')

@section('title', 'Old Gold Rate Calculator & Exchange - RC Jewellery')

@section('content')
<div class="py-10 sm:py-14 bg-[#FAF7F2] min-h-screen text-[#1A1816]" x-data="oldGoldCalculator({{ $rate24kBuying }})">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Compact Header -->
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="text-[11px] font-bold text-[#A68246] tracking-[0.22em] uppercase">
                Old Gold Exchange Desk
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#1A1816] mt-1">
                Old Gold Calculator &amp; Exchange
            </h1>
            <p class="text-[#6B655E] text-xs sm:text-sm mt-2">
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
        <div class="bg-[#0E0D0C] text-white rounded-2xl p-6 sm:p-8 border border-[#2C2823] shadow-xl mb-8">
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

                <div class="grid grid-cols-3 gap-4 sm:gap-6 pt-4 md:pt-0 border-t md:border-t-0 md:border-l border-[#2C2823] md:pl-8 text-xs">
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

        <!-- 2. SIMPLE CALCULATOR & DIRECT WHATSAPP REGISTRATION FORM -->
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-[#EBE4D8] shadow-sm space-y-6 text-xs">

            <!-- Step 1: Gold Purity / Touch (Placed Before Weight) -->
            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="font-bold text-[#1A1816] text-xs uppercase tracking-wider">
                        1. Gold Purity / Touch
                    </label>
                    <span class="text-[#A68246] font-bold" x-text="'Touch ' + touchPurity + '%'"></span>
                </div>
                <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                    <button type="button" @click="setTouch(99.9)" :class="touchPurity == 99.9 ? 'bg-[#1A1816] text-white font-bold border-[#1A1816] shadow-sm' : 'bg-[#FAF7F2] text-[#6B655E] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-2.5 px-2 rounded-xl text-center border transition">
                        <div class="font-bold text-xs">Touch 99.9</div>
                        <div class="text-[10px] opacity-80">24K Pure</div>
                    </button>
                    <button type="button" @click="setTouch(99.5)" :class="touchPurity == 99.5 ? 'bg-[#1A1816] text-white font-bold border-[#1A1816] shadow-sm' : 'bg-[#FAF7F2] text-[#6B655E] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-2.5 px-2 rounded-xl text-center border transition">
                        <div class="font-bold text-xs">Touch 99.5</div>
                        <div class="text-[10px] opacity-80">24K Bullion</div>
                    </button>
                    <button type="button" @click="setTouch(91.6)" :class="touchPurity == 91.6 ? 'bg-[#1A1816] text-white font-bold border-[#1A1816] shadow-sm' : 'bg-[#FAF7F2] text-[#6B655E] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-2.5 px-2 rounded-xl text-center border transition">
                        <div class="font-bold text-xs">Touch 92</div>
                        <div class="text-[10px] opacity-80">22K 916</div>
                    </button>
                    <button type="button" @click="setTouch(85.0)" :class="touchPurity == 85.0 ? 'bg-[#1A1816] text-white font-bold border-[#1A1816] shadow-sm' : 'bg-[#FAF7F2] text-[#6B655E] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-2.5 px-2 rounded-xl text-center border transition">
                        <div class="font-bold text-xs">Touch 85</div>
                        <div class="text-[10px] opacity-80">20K KDM</div>
                    </button>
                    <button type="button" @click="setTouch(75.0)" :class="touchPurity == 75.0 ? 'bg-[#1A1816] text-white font-bold border-[#1A1816] shadow-sm' : 'bg-[#FAF7F2] text-[#6B655E] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="py-2.5 px-2 rounded-xl text-center border transition">
                        <div class="font-bold text-xs">Touch 75</div>
                        <div class="text-[10px] opacity-80">18K Gold</div>
                    </button>
                </div>
            </div>

            <!-- Step 2: Gross Weight & Stone Deduction -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-5 border-t border-[#EBE4D8]">
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="font-bold text-[#1A1816] text-xs uppercase tracking-wider">
                            2. Old Gold Gross Weight (g)
                        </label>
                        <span class="text-[#A68246] font-bold" x-text="grossWeight.toFixed(2) + ' g'"></span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <input type="number" step="0.01" min="0.1" max="500" x-model.number="grossWeight" @input="calculate()" class="w-28 bg-[#FAF7F2] text-[#1A1816] font-bold px-3 py-2 rounded-xl border border-[#EBE4D8] focus:outline-none focus:border-[#A68246] text-center">
                        <button type="button" @click="setWeight(4)" :class="grossWeight == 4 ? 'bg-[#1A1816] text-white font-bold border-[#1A1816]' : 'bg-[#FAF7F2] text-[#6B655E] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="px-2.5 py-1.5 rounded-lg text-[11px] border transition">4g</button>
                        <button type="button" @click="setWeight(8)" :class="grossWeight == 8 ? 'bg-[#1A1816] text-white font-bold border-[#1A1816]' : 'bg-[#F7F1E8] text-[#1A1816] font-semibold border-[#E5D7BF]'" class="px-2.5 py-1.5 rounded-lg text-[11px] border transition">8g (1 Pavan)</button>
                        <button type="button" @click="setWeight(16)" :class="grossWeight == 16 ? 'bg-[#1A1816] text-white font-bold border-[#1A1816]' : 'bg-[#FAF7F2] text-[#6B655E] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="px-2.5 py-1.5 rounded-lg text-[11px] border transition">16g</button>
                        <button type="button" @click="setWeight(24)" :class="grossWeight == 24 ? 'bg-[#1A1816] text-white font-bold border-[#1A1816]' : 'bg-[#FAF7F2] text-[#6B655E] hover:bg-[#F3ECE2] border-[#EBE4D8]'" class="px-2.5 py-1.5 rounded-lg text-[11px] border transition">24g</button>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="font-bold text-[#1A1816] text-xs uppercase tracking-wider">
                            3. Stone / Wax Deduction (g)
                        </label>
                        <span class="text-[#8E6D36] font-semibold text-[11px]" x-text="deductionWeight > 0 ? ('- ' + deductionWeight.toFixed(2) + ' g') : '0.00 g (None)'"></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="number" step="0.01" min="0" max="100" x-model.number="deductionWeight" @input="calculate()" placeholder="0.0" class="w-28 bg-[#FAF7F2] text-[#1A1816] font-bold px-3 py-2 rounded-xl border border-[#EBE4D8] focus:outline-none focus:border-[#A68246] text-center">
                        <span class="text-[11px] text-[#8A8278]">Optional weight of stones, lac, or wax</span>
                    </div>
                </div>
            </div>

            <!-- Step 3: Simple Registration Form (Sends Directly to Admin WhatsApp) -->
            <div class="pt-6 border-t border-[#EBE4D8]">
                <h2 class="font-serif font-bold text-xl text-[#1A1816] mb-1">Register Old Gold Exchange</h2>
                <p class="text-[#6B655E] text-xs mb-5">Enter your details below to register and send your valuation directly to Admin WhatsApp.</p>

                <form action="{{ route('jewellery.old_gold.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="gross_weight" :value="grossWeight">
                    <input type="hidden" name="stone_wax_deduction" :value="deductionWeight">
                    <input type="hidden" name="touch_purity" :value="touchPurity">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-[#1A1816] mb-1.5">Your Name <span class="text-[#A68246]">*</span></label>
                            <input type="text" name="customer_name" required value="{{ old('customer_name', auth()->user()->name ?? '') }}" placeholder="Full Name" class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#1A1816] text-xs focus:bg-white focus:outline-none focus:border-[#A68246]">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#1A1816] mb-1.5">Mobile Number <span class="text-[#A68246]">*</span></label>
                            <input type="tel" name="customer_mobile" required value="{{ old('customer_mobile') }}" placeholder="10-digit mobile number" class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#1A1816] text-xs focus:bg-white focus:outline-none focus:border-[#A68246]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-[#1A1816] mb-1.5">Item Description</label>
                            <input type="text" name="item_description" value="{{ old('item_description') }}" placeholder="e.g. 2 Old Bangles, 1 Chain" class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#1A1816] text-xs focus:bg-white focus:outline-none focus:border-[#A68246]">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#1A1816] mb-1.5">Exchange Preference <span class="text-[#A68246]">*</span></label>
                            <select name="exchange_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#1A1816] text-xs focus:bg-white focus:outline-none focus:border-[#A68246]">
                                <option value="exchange_jewellery">Exchange for New Jewellery (100% Value)</option>
                                <option value="cash_payout">Cash / Bank Transfer</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-[#1A1816] hover:bg-[#332E29] text-white font-semibold text-xs uppercase tracking-[0.14em] shadow-sm transition flex items-center justify-center gap-2">
                        <i class="fa-brands fa-whatsapp text-[#25D366] text-base"></i>
                        <span>Register &amp; Send to Admin WhatsApp</span>
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
function oldGoldCalculator(buyingRate24k) {
    const urlParams = new URLSearchParams(window.location.search);
    const initialGross = parseFloat(urlParams.get('gross_weight')) || 10.0;
    const initialDed = parseFloat(urlParams.get('deduction_weight')) || 0.0;
    const initialTouch = parseFloat(urlParams.get('touch_purity')) || 91.6;

    return {
        buyingRate: buyingRate24k,
        grossWeight: initialGross,
        deductionWeight: initialDed,
        touchPurity: initialTouch,
        meltingLoss: 1.0,

        netMeltingWeight: 10.0,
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
