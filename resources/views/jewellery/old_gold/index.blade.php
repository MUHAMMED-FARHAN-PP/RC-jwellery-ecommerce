@extends('layouts.jewellery')

@section('title', 'Old Gold Rate Calculator & Scrap Exchange - RC Jewellery')

@section('content')
<div class="py-12 bg-[#FAF7F2] min-h-screen text-[#00281e]" x-data="oldGoldCalculator({{ $rate24kBuying }})">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#004734] text-gold-300 text-xs font-bold uppercase tracking-wider mb-2 border border-gold-500/40 shadow-sm">
                <i class="fa-solid fa-scale-balanced text-gold-400"></i>
                Transparent Scrap Gold Evaluation
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-[#00281e]">
                Old Gold Rate Calculator & Exchange
            </h1>
            <p class="text-[#4a5f54] text-xs sm:text-sm mt-2 max-w-2xl mx-auto leading-relaxed">
                Get the highest market valuation for your old, broken, or ancestral gold jewellery. Instant valuation with computerized XRF Karatmeter touch purity and zero hidden deductions.
            </p>
        </div>

        @if(session('success'))
            <div class="mb-8 p-4 rounded-2xl bg-[#004734] border border-emerald-500/50 text-emerald-100 text-xs font-medium flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-lg">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-circle-check text-base text-gold-400 mt-0.5"></i>
                    <div class="flex-1">
                        <div class="font-bold text-sm text-white">Request Submitted Successfully!</div>
                        <div>{{ session('success') }}</div>
                    </div>
                </div>
                @if(session('old_gold_whatsapp_url'))
                    <a href="{{ session('old_gold_whatsapp_url') }}" target="_blank" rel="noopener" class="px-4 py-2.5 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold rounded-xl text-xs shadow inline-flex items-center justify-center gap-2 whitespace-nowrap transition">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Send Details to Admin WhatsApp</span>
                    </a>
                @endif
            </div>
        @endif

        @include('partials.auto-whatsapp')

        <!-- Live Buying Rate Board (Royal Emerald Banner) -->
        <div class="bg-gradient-to-br from-[#004734] via-[#003829] to-[#00241b] rounded-3xl p-6 sm:p-8 text-white shadow-2xl relative overflow-hidden mb-10 border border-gold-500/30">
            <div class="absolute -right-12 -top-12 text-white/5 text-9xl pointer-events-none">
                <i class="fa-solid fa-fire-flame-curved"></i>
            </div>

            <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
                <div>
                    <span class="px-3 py-0.5 rounded-full bg-[#001c15] text-gold-300 text-[11px] font-bold uppercase tracking-wider border border-gold-500/30">
                        Today's Scrap Buying Bhav
                    </span>
                    <h2 class="font-serif text-2xl font-bold mt-2 text-white">Old Gold Exchange Desk</h2>
                    <p class="text-xs text-stone-300 mt-0.5">Guaranteed highest valuation based on pure fine gold</p>
                </div>

                <div class="bg-[#001c15]/80 backdrop-blur-sm rounded-2xl p-4 border border-gold-500/30 flex items-center justify-between">
                    <div>
                        <div class="text-[11px] text-stone-400 uppercase">24K Buying Rate</div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-gold-300 mt-0.5">₹{{ number_format($rate24kBuying) }}</div>
                        <div class="text-[10px] text-emerald-300">Per gram fine gold</div>
                    </div>
                    <div class="text-right">
                        <div class="text-[11px] text-stone-400 uppercase">Retail Selling 24K</div>
                        <div class="text-lg font-bold text-stone-200">₹{{ number_format($rate24kSelling) }}/g</div>
                        <div class="text-[10px] text-stone-400">Board rate</div>
                    </div>
                </div>

                <div class="bg-[#001c15]/80 backdrop-blur-sm rounded-2xl p-4 border border-gold-500/30 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gold-400/20 text-gold-300 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="fa-solid fa-arrows-rotate"></i>
                    </div>
                    <div>
                        <div class="text-[11px] uppercase tracking-wider text-emerald-300 font-semibold">100% Full Value on Exchange</div>
                        <div class="text-sm font-bold text-white mt-0.5">Exchange for New Jewellery</div>
                        <div class="text-[10px] text-stone-300">Enjoy 0% cash deduction when you upgrade to new items!</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calculator & Submission Form Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-16">

            <!-- Left: Interactive Sliders & Inputs (7 Cols - Pearl Cream Card) -->
            <div class="lg:col-span-7 bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 border border-[#E8DFD1] shadow-xl space-y-6 text-xs text-[#00281e]">
                <div class="border-b border-[#E8DFD1] pb-4">
                    <span class="text-[#00563f] font-bold uppercase text-[10px] tracking-wider block mb-1">
                        <i class="fa-solid fa-sliders mr-1"></i> Interactive Valuation Tool
                    </span>
                    <h2 class="font-serif font-bold text-2xl text-[#00281e]">Calculate Your Gold's Pure Meltdown Value</h2>
                    <p class="text-[#556960] text-xs mt-1">Adjust the weight and touch purity to view your instant estimated value.</p>
                </div>

                <!-- 1. Gross Weight Slider & Input -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="font-bold text-[#00281e] text-xs">
                            1. Gross Weight of Old Gold (Grams)
                        </label>
                        <span class="font-bold text-[#00563f] text-sm" x-text="grossWeight.toFixed(2) + ' g'"></span>
                    </div>
                    <input type="range" min="1" max="500" step="0.5" x-model.number="grossWeight" @input="calculate()" class="w-full accent-[#00563f] cursor-pointer">
                    <div class="flex items-center gap-2">
                        <input type="number" step="0.01" min="0.1" x-model.number="grossWeight" @input="calculate()" class="w-32 px-3 py-1.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-xs font-bold text-[#00281e] focus:bg-white focus:ring-2 focus:ring-[#00563f]">
                        <span class="text-[11px] text-[#556960]">Total weight on weighing scale</span>
                    </div>
                </div>

                <!-- 2. Stone / Wax / Enamel Deductions -->
                <div class="space-y-2 pt-2 border-t border-[#E8DFD1]">
                    <div class="flex justify-between items-center">
                        <label class="font-bold text-[#00281e] text-xs">
                            2. Stone / Wax / Dust Deduction (Grams)
                        </label>
                        <span class="font-bold text-amber-700 text-sm" x-text="'- ' + deductionWeight.toFixed(2) + ' g'"></span>
                    </div>
                    <input type="range" min="0" max="100" step="0.2" x-model.number="deductionWeight" @input="calculate()" class="w-full accent-amber-600 cursor-pointer">
                    <div class="flex items-center gap-2">
                        <input type="number" step="0.01" min="0" x-model.number="deductionWeight" @input="calculate()" class="w-32 px-3 py-1.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-xs font-bold text-[#00281e] focus:bg-white focus:ring-2 focus:ring-[#00563f]">
                        <span class="text-[11px] text-[#556960]">Weight of stones, wax, lac, beads, or dirt</span>
                    </div>
                </div>

                <!-- 3. Touch Purity Level -->
                <div class="space-y-2 pt-2 border-t border-[#E8DFD1]">
                    <div class="flex justify-between items-center">
                        <label class="font-bold text-[#00281e] text-xs">
                            3. Gold Touch Purity (Karat / Touch)
                        </label>
                        <span class="font-bold text-[#00563f] text-sm" x-text="'Touch ' + touchPurity.toFixed(1) + '%'"></span>
                    </div>
                    
                    <!-- Touch Preset Quick Pills -->
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2 pt-1">
                        <button type="button" @click="setTouch(99.9)" :class="touchPurity == 99.9 ? 'bg-[#00563f] text-white font-bold border-[#00563f] shadow' : 'bg-[#FAF7F2] text-[#004734] hover:bg-[#F5EFEB] border-[#D8CEBC]'" class="py-2 px-2 rounded-xl text-center text-xs transition border">
                            <div>Touch 99.9</div>
                            <div class="text-[10px] opacity-75">24K Pure</div>
                        </button>
                        <button type="button" @click="setTouch(99.5)" :class="touchPurity == 99.5 ? 'bg-[#00563f] text-white font-bold border-[#00563f] shadow' : 'bg-[#FAF7F2] text-[#004734] hover:bg-[#F5EFEB] border-[#D8CEBC]'" class="py-2 px-2 rounded-xl text-center text-xs transition border">
                            <div>Touch 99.5</div>
                            <div class="text-[10px] opacity-75">24K Bullion</div>
                        </button>
                        <button type="button" @click="setTouch(91.6)" :class="touchPurity == 91.6 ? 'bg-[#00563f] text-white font-bold border-[#00563f] shadow' : 'bg-[#FAF7F2] text-[#004734] hover:bg-[#F5EFEB] border-[#D8CEBC]'" class="py-2 px-2 rounded-xl text-center text-xs transition border">
                            <div>Touch 92</div>
                            <div class="text-[10px] opacity-75">22K Hallmark</div>
                        </button>
                        <button type="button" @click="setTouch(85.0)" :class="touchPurity == 85.0 ? 'bg-[#00563f] text-white font-bold border-[#00563f] shadow' : 'bg-[#FAF7F2] text-[#004734] hover:bg-[#F5EFEB] border-[#D8CEBC]'" class="py-2 px-2 rounded-xl text-center text-xs transition border">
                            <div>Touch 85</div>
                            <div class="text-[10px] opacity-75">Old 20K KDM</div>
                        </button>
                        <button type="button" @click="setTouch(75.0)" :class="touchPurity == 75.0 ? 'bg-[#00563f] text-white font-bold border-[#00563f] shadow' : 'bg-[#FAF7F2] text-[#004734] hover:bg-[#F5EFEB] border-[#D8CEBC]'" class="py-2 px-2 rounded-xl text-center text-xs transition border">
                            <div>Touch 75</div>
                            <div class="text-[10px] opacity-75">18K Diamond</div>
                        </button>
                    </div>

                    <div class="pt-2">
                        <input type="range" min="50" max="100" step="0.5" x-model.number="touchPurity" @input="calculate()" class="w-full accent-[#00563f] cursor-pointer">
                    </div>
                </div>

                <!-- 4. Melting Loss % -->
                <div class="space-y-2 pt-2 border-t border-[#E8DFD1]">
                    <div class="flex justify-between items-center">
                        <label class="font-bold text-[#00281e] text-xs">
                            4. Standard Melting Loss Allowance
                        </label>
                        <span class="font-bold text-[#00563f] text-xs" x-text="meltingLoss.toFixed(1) + '%'"></span>
                    </div>
                    <div class="flex items-center gap-4">
                        <input type="range" min="0" max="3" step="0.1" x-model.number="meltingLoss" @input="calculate()" class="flex-1 accent-[#00563f] cursor-pointer">
                        <span class="text-[11px] text-[#556960] whitespace-nowrap">Standard 1.0% Crucible loss</span>
                    </div>
                </div>

                <!-- Submit In-store Valuation Request Form -->
                <div class="pt-6 border-t-2 border-[#E8DFD1]">
                    <div class="mb-4">
                        <h3 class="font-serif font-bold text-base text-[#00281e]">Request In-Store Free Verification / Home Testing</h3>
                        <p class="text-[#556960] text-xs">Leave your details to lock this valuation or schedule our gold appraiser.</p>
                    </div>

                    <form action="{{ route('jewellery.old_gold.submit') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="gross_weight" :value="grossWeight">
                        <input type="hidden" name="stone_wax_deduction" :value="deductionWeight">
                        <input type="hidden" name="touch_purity" :value="touchPurity">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-[#2d473e] mb-1">Your Name <span class="text-[#00563f]">*</span></label>
                                <input type="text" name="customer_name" required value="{{ old('customer_name', auth()->user()->name ?? '') }}" placeholder="Full Name" class="w-full px-3 py-2 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs focus:bg-white focus:ring-2 focus:ring-[#00563f]">
                            </div>
                            <div>
                                <label class="block font-semibold text-[#2d473e] mb-1">Mobile Number <span class="text-[#00563f]">*</span></label>
                                <input type="tel" name="customer_mobile" required value="{{ old('customer_mobile') }}" placeholder="10-digit number" class="w-full px-3 py-2 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs focus:bg-white focus:ring-2 focus:ring-[#00563f]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-[#2d473e] mb-1">Item Description</label>
                                <input type="text" name="item_description" placeholder="e.g. 2 Old Bangles, 1 Broken Chain" class="w-full px-3 py-2 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs focus:bg-white focus:ring-2 focus:ring-[#00563f]">
                            </div>
                            <div>
                                <label class="block font-semibold text-[#2d473e] mb-1">Preferred Mode <span class="text-[#00563f]">*</span></label>
                                <select name="exchange_type" required class="w-full px-3 py-2 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-[#00281e] text-xs focus:bg-white focus:ring-2 focus:ring-[#00563f]">
                                    <option value="exchange_jewellery">Exchange for New Jewellery (100% Value)</option>
                                    <option value="cash_payout">Cash / Direct Bank Transfer (Instant Payout)</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-[#00563f] to-[#004734] hover:from-[#004734] hover:to-[#003326] text-white font-bold text-xs shadow-lg transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-paper-plane text-gold-400"></i>
                            <span>Register Old Gold Valuation Request</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Real-time Value Cards (5 Cols - Pearl Cream Card) -->
            <div class="lg:col-span-5 space-y-6">

                <!-- Primary Value Card -->
                <div class="bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 border border-gold-500/40 shadow-xl sticky top-6 space-y-5 text-[#00281e]">
                    <div class="flex items-center justify-between pb-3 border-b border-[#E8DFD1]">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#00563f]">Live Meltdown Estimate</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald_theme-800 text-[11px] font-bold border border-emerald-300">
                            Live Rate ₹{{ number_format($rate24kBuying) }}/g
                        </span>
                    </div>

                    <!-- Breakdown Table -->
                    <div class="space-y-3 text-xs text-[#556960]">
                        <div class="flex justify-between items-center">
                            <span>Gross Weight:</span>
                            <span class="font-bold text-[#00281e]" x-text="grossWeight.toFixed(2) + ' g'"></span>
                        </div>
                        <div class="flex justify-between items-center text-amber-700">
                            <span>Deductions (Stones/Wax):</span>
                            <span class="font-bold" x-text="'- ' + deductionWeight.toFixed(2) + ' g'"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Net Melting Weight:</span>
                            <span class="font-bold text-[#00281e]" x-text="netMeltingWeight.toFixed(2) + ' g'"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Touch Purity:</span>
                            <span class="font-bold text-[#00563f]" x-text="touchPurity.toFixed(1) + '%'"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Melting Loss (1.0%):</span>
                            <span class="font-mono text-stone-400" x-text="'- ' + meltingLossGrams.toFixed(3) + ' g'"></span>
                        </div>
                        <div class="flex justify-between items-center bg-[#E8F3EE] p-2.5 rounded-xl font-bold text-[#00281e] border border-emerald-200">
                            <span>Fine 24K Gold Equivalent:</span>
                            <span class="text-[#00563f] text-sm" x-text="fineGoldGrams.toFixed(3) + ' g'"></span>
                        </div>
                    </div>

                    <!-- Valuation Results (Exchange vs Cash) -->
                    <div class="space-y-3 pt-3 border-t border-[#E8DFD1]">
                        
                        <!-- Option A: Exchange for New Jewellery (100% Value - Royal Emerald Banner) -->
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-[#004734] via-[#003829] to-[#00241b] text-white shadow-lg border border-gold-500/30">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-gold-300 uppercase tracking-wide">Option 1: Jewellery Exchange</span>
                                <span class="px-2 py-0.5 rounded-full bg-gold-400 text-emerald_theme-950 font-bold text-[10px]">100% Value</span>
                            </div>
                            <div class="font-serif font-black text-2xl sm:text-3xl text-gold-300 mt-1" x-text="'₹' + formatMoney(exchangeValue)"></div>
                            <div class="text-[11px] text-stone-200 mt-1">Full credit towards any Touch 92–105 jewellery with zero deduction.</div>
                        </div>

                        <!-- Option B: Cash / Bank Payout -->
                        <div class="p-4 rounded-2xl bg-[#FAF7F2] border border-[#E8DFD1]">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-[#2d473e] uppercase tracking-wide">Option 2: Direct Cash / NEFT</span>
                                <span class="px-2 py-0.5 rounded-full bg-stone-200 text-stone-700 font-bold text-[10px]">Immediate Payout</span>
                            </div>
                            <div class="font-serif font-bold text-xl text-[#00563f] mt-1" x-text="'₹' + formatMoney(cashPayoutValue)"></div>
                            <div class="text-[11px] text-[#556960] mt-0.5">Credited directly to your linked bank account within 10 minutes.</div>
                        </div>

                    </div>

                    <!-- Process Steps -->
                    <div class="pt-4 border-t border-[#E8DFD1] space-y-2 text-[11px] text-[#556960]">
                        <div class="font-bold text-[#00563f] uppercase text-[10px]">How We Test Your Gold:</div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-microscope text-[#00563f]"></i>
                            <span>Non-destructive computerized XRF laser testing</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-scale-unbalanced-flip text-[#00563f]"></i>
                            <span>0.001g certified optical precision scales in front of you</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-receipt text-[#00563f]"></i>
                            <span>Computer-generated printed purity certificate</span>
                        </div>
                    </div>
                </div>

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
        meltingLossGrams: 0.09,
        fineGoldGrams: 9.068,
        exchangeValue: 67557,
        cashPayoutValue: 66205,

        init() {
            this.calculate();
        },

        setTouch(val) {
            this.touchPurity = val;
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

            const exch = Math.round(this.fineGoldGrams * this.buyingRate);
            this.exchangeValue = exch;
            this.cashPayoutValue = Math.round(exch * 0.98); // 2% cash processing / TDS
        },

        formatMoney(val) {
            return Number(val).toLocaleString('en-IN');
        }
    }
}
</script>
@endsection
