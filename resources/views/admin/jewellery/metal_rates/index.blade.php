@extends('layouts.admin')

@section('title', 'Gold Rate Changing Methods - Manual & Bullion Automation')
@section('page_title', 'Gold Rate Control Desk')

@section('content')
<div class="space-y-8">

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-start gap-3 shadow-sm">
            <i class="fa-solid fa-circle-check text-base text-emerald-600 mt-0.5"></i>
            <div class="flex-1">
                <div class="font-bold text-sm">Update Successful!</div>
                <div>{{ session('success') }}</div>
            </div>
        </div>
    @endif

    <!-- 0. GOLD RATE CHANGING METHOD MASTER SELECTOR -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200 shadow-sm space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-stone-100 pb-5">
            <div>
                <span class="text-xs font-bold text-emerald_theme-700 uppercase tracking-wider block mb-1">
                    <i class="fa-solid fa-sliders mr-1"></i> Rate Setting Strategy
                </span>
                <h2 class="font-serif font-bold text-2xl text-stone-900">Choose Gold Rate Changing Method</h2>
                <p class="text-xs text-stone-500 mt-1 max-w-2xl leading-relaxed">
                    Select how gold and silver prices are controlled across your storefront. You can switch between <strong>Live Bullion Automation</strong> and <strong>Direct Manual Admin Pricing</strong> at any time.
                </p>
            </div>

            <!-- Current Active Mode Indicator -->
            <div class="flex-shrink-0">
                @if($currentMode === 'automation')
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald_theme-800 text-xs font-bold shadow-sm">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                        <span>Active: Bullion Automation (AKGSMA Live)</span>
                    </div>
                @else
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-bold shadow-sm">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                        <span>Active: Manual Gold Rate Changing</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- 2 Mode Select Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            
            <!-- Method 1: Manual Gold Rate Changing -->
            <div class="p-5 sm:p-6 rounded-2xl border transition-all flex flex-col justify-between {{ $currentMode === 'manual' ? 'bg-amber-50/50 border-amber-400 ring-2 ring-amber-300 shadow-md' : 'bg-stone-50 border-stone-200 hover:border-stone-300' }}">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-lg font-bold">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </span>
                        @if($currentMode === 'manual')
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-200 text-amber-900 text-[10px] font-bold uppercase tracking-wider">
                                Currently Active
                            </span>
                        @endif
                    </div>
                    <h3 class="font-serif font-bold text-lg text-stone-900">Manual Gold Rate Changing</h3>
                    <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                        Direct administrative control. Manually set and update daily gram rates for 24K, 22K, 18K, 14K, Silver, 24K Cash Cut Bhav, and Old Gold Scrap rate.
                    </p>
                    <ul class="mt-3 space-y-1 text-[11px] text-stone-500">
                        <li><i class="fa-solid fa-check text-emerald-600 mr-1.5"></i> Rates will not be overwritten by background feeds</li>
                        <li><i class="fa-solid fa-check text-emerald-600 mr-1.5"></i> One-click auto-derivation of standard Kerala ratios</li>
                        <li><i class="fa-solid fa-check text-emerald-600 mr-1.5"></i> Instant price recalculation for all products</li>
                    </ul>
                </div>

                <div class="mt-5 pt-4 border-t border-stone-200/60">
                    <form action="{{ route('admin.metal-rates.switch_mode') }}" method="POST">
                        @csrf
                        <input type="hidden" name="gold_rate_mode" value="manual">
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 {{ $currentMode === 'manual' ? 'bg-amber-600 text-white shadow hover:bg-amber-700' : 'bg-white border border-stone-300 text-stone-700 hover:bg-stone-100' }}">
                            <i class="fa-solid fa-hand"></i>
                            <span>{{ $currentMode === 'manual' ? 'Active: Managing Manual Rates Below' : 'Switch to Manual Changing Mode' }}</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Method 2: Bullion Automation Method -->
            <div class="p-5 sm:p-6 rounded-2xl border transition-all flex flex-col justify-between {{ $currentMode === 'automation' ? 'bg-emerald_theme-50/60 border-emerald_theme-400 ring-2 ring-emerald_theme-300 shadow-md' : 'bg-stone-50 border-stone-200 hover:border-stone-300' }}">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="w-10 h-10 rounded-xl bg-emerald_theme-100 text-emerald_theme-900 flex items-center justify-center text-lg font-bold">
                            <i class="fa-solid fa-satellite-dish"></i>
                        </span>
                        @if($currentMode === 'automation')
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-200 text-emerald-900 text-[10px] font-bold uppercase tracking-wider flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-ping"></span>
                                Currently Active
                            </span>
                        @endif
                    </div>
                    <h3 class="font-serif font-bold text-lg text-stone-900">Bullion Automation Method</h3>
                    <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                        Automatic synchronization from Kerala Bullion Market feed (AKGSMA benchmark). Automatically applies hidden store charges without mentioning them to customers.
                    </p>
                    <ul class="mt-3 space-y-1 text-[11px] text-stone-500">
                        <li><i class="fa-solid fa-check text-emerald-600 mr-1.5"></i> Real-time Kerala 22K (1g) & 22K 1 Pavan (8g) tracking</li>
                        <li><i class="fa-solid fa-check text-emerald-600 mr-1.5"></i> Configurable hidden store markup (+₹/gram)</li>
                        <li><i class="fa-solid fa-check text-emerald-600 mr-1.5"></i> Automated cron schedule (Hourly, Twice Daily, Daily)</li>
                    </ul>
                </div>

                <div class="mt-5 pt-4 border-t border-stone-200/60">
                    <form action="{{ route('admin.metal-rates.switch_mode') }}" method="POST">
                        @csrf
                        <input type="hidden" name="gold_rate_mode" value="automation">
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 {{ $currentMode === 'automation' ? 'bg-[#00563f] text-white shadow hover:bg-emerald_theme-700' : 'bg-white border border-stone-300 text-stone-700 hover:bg-stone-100' }}">
                            <i class="fa-solid fa-rotate"></i>
                            <span>{{ $currentMode === 'automation' ? 'Active: Managing Automation Below' : 'Switch to Bullion Automation Mode' }}</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- 1. METHOD: MANUAL GOLD RATE CHANGING DESK -->
    <div id="manual-method-section" x-data="manualRateManager({
        purity22k: {{ (float) ($rate22k->rate_per_gram ?? 11420) }},
        purity24k: {{ (float) ($rate24k->rate_per_gram ?? 12458) }},
        purity18k: {{ (float) ($rate18k->rate_per_gram ?? 9344) }},
        purity14k: {{ (float) ($rate14k->rate_per_gram ?? 7267) }},
        silver999: {{ (float) ($rateSilver->rate_per_gram ?? 105) }},
        cashCut24k: {{ (float) ($rate24k->cash_cutting_rate ?? 12418) }},
        oldGold24k: {{ (float) ($rate24k->old_gold_buying_rate ?? 12358) }}
    })" class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200 shadow-sm space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-stone-100 pb-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold uppercase tracking-wider">
                        <i class="fa-solid fa-pen-nib"></i> Method 1
                    </span>
                    @if($currentMode === 'manual')
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase border border-emerald-300">
                            Active on Storefront
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded-full bg-stone-100 text-stone-500 text-[10px] font-semibold">
                            Inactive (Automation Mode Active)
                        </span>
                    @endif
                </div>
                <h3 class="font-serif font-bold text-xl text-stone-900">Manual Gold Rate Changing Desk</h3>
                <p class="text-xs text-stone-500 mt-0.5">
                    Enter the exact per-gram rate you want customers to see. You can also use the Kerala Standard Ratio calculator below.
                </p>
            </div>
            
            <div class="text-right">
                <span class="text-xs text-stone-400">Currency: INR (₹)</span>
            </div>
        </div>

        <!-- Quick Ratio Derivation Helper Bar -->
        <div class="bg-stone-50 rounded-2xl p-4 border border-stone-200 space-y-3">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div>
                    <span class="font-bold text-xs text-stone-800 block">Kerala Standard Ratio Quick-Fill</span>
                    <span class="text-[11px] text-stone-500">Enter today's 22K rate to auto-derive all standards (24K, 18K, 14K, 1 Pavan, Cash Bhav, Old Gold).</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-stone-400 font-bold text-xs">₹</span>
                        <input type="number" step="1" x-model.number="base22kInput" placeholder="11420" class="w-36 pl-7 pr-3 py-1.5 rounded-xl border border-stone-300 text-xs font-bold text-stone-900 focus:ring-2 focus:ring-[#00563f]">
                    </div>
                    <button type="button" @click="autoFillKeralaStandards()" class="px-4 py-2 rounded-xl bg-gold-500 hover:bg-gold-400 text-stone-950 font-bold text-xs shadow transition flex items-center gap-1.5">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        <span>Auto-Fill Standards</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Manual Edit Form -->
        <form action="{{ route('admin.metal-rates.update') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($rates as $index => $rate)
                    <div class="p-4 rounded-2xl border transition-all relative {{ $rate->purity === '22K' ? 'bg-gold-50/70 border-gold-300 ring-2 ring-gold-200' : 'bg-stone-50 border-stone-200' }}">
                        <input type="hidden" name="rates[{{ $index }}][id]" value="{{ $rate->id }}">

                        <div class="flex items-center justify-between mb-2">
                            <div>
                                <span class="font-serif font-bold text-base text-stone-900">{{ $rate->name }}</span>
                                <div class="text-[10px] text-stone-500 uppercase font-semibold">{{ $rate->metal }} • {{ $rate->purity }}</div>
                            </div>
                            @if($rate->purity === '22K')
                                <span class="px-2 py-0.5 rounded-full bg-gold-200 text-gold-900 text-[10px] font-bold">Kerala 916</span>
                            @endif
                        </div>

                        <div>
                            <label class="block text-stone-600 text-xs font-semibold mb-1">Rate Per Gram (₹)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-2.5 text-stone-400 font-bold text-xs">₹</span>
                                <input type="number" step="0.01" min="1" required
                                       name="rates[{{ $index }}][rate_per_gram]"
                                       @if($rate->purity === '24K') x-model.number="purity24k"
                                       @elseif($rate->purity === '22K') x-model.number="purity22k"
                                       @elseif($rate->purity === '18K') x-model.number="purity18k"
                                       @elseif($rate->purity === '14K') x-model.number="purity14k"
                                       @elseif($rate->metal === 'silver') x-model.number="silver999"
                                       @else value="{{ $rate->rate_per_gram }}"
                                       @endif
                                       class="w-full pl-7 pr-3 py-2 text-sm font-bold text-stone-900 bg-white border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00563f]">
                            </div>
                        </div>

                        <!-- Quick Increment / Decrement Buttons -->
                        <div class="mt-2.5 flex items-center justify-between text-[10px]">
                            <span class="text-stone-400 font-semibold">Quick adjust:</span>
                            <div class="flex items-center gap-1">
                                @if($rate->metal === 'silver')
                                    <button type="button" @click="silver999 = Math.max(1, silver999 - 2)" class="px-1.5 py-0.5 rounded bg-stone-200 hover:bg-stone-300 text-stone-700 font-mono">-2</button>
                                    <button type="button" @click="silver999 = silver999 + 2" class="px-1.5 py-0.5 rounded bg-stone-200 hover:bg-stone-300 text-stone-700 font-mono">+2</button>
                                @else
                                    <button type="button" @click="adjustRate('{{ $rate->purity }}', -50)" class="px-1.5 py-0.5 rounded bg-stone-200 hover:bg-stone-300 text-stone-700 font-mono">-50</button>
                                    <button type="button" @click="adjustRate('{{ $rate->purity }}', -10)" class="px-1.5 py-0.5 rounded bg-stone-200 hover:bg-stone-300 text-stone-700 font-mono">-10</button>
                                    <button type="button" @click="adjustRate('{{ $rate->purity }}', 10)" class="px-1.5 py-0.5 rounded bg-stone-200 hover:bg-stone-300 text-stone-700 font-mono">+10</button>
                                    <button type="button" @click="adjustRate('{{ $rate->purity }}', 50)" class="px-1.5 py-0.5 rounded bg-stone-200 hover:bg-stone-300 text-stone-700 font-mono">+50</button>
                                @endif
                            </div>
                        </div>

                        <!-- Pavan Display for 22K & 24K -->
                        @if($rate->purity === '22K')
                            <div class="mt-2 pt-2 border-t border-gold-200/80 flex items-center justify-between text-[11px] text-gold-900 font-bold">
                                <span>22K 1 Pavan (8g):</span>
                                <span class="font-mono text-emerald_theme-800" x-text="'₹' + formatMoney(purity22k * 8)">₹{{ number_format($rate->rate_per_gram * 8) }}</span>
                            </div>
                        @elseif($rate->purity === '24K')
                            <div class="mt-2 pt-2 border-t border-stone-200 flex items-center justify-between text-[11px] text-stone-600 font-semibold">
                                <span>24K 1 Pavan (8g):</span>
                                <span class="font-mono text-stone-900" x-text="'₹' + formatMoney(purity24k * 8)">₹{{ number_format($rate->rate_per_gram * 8) }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Margins for 24K Cash Cutting & Old Gold Scrap -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-stone-100">
                <!-- 24K Cash Cutting Spot Bhav -->
                <div class="p-4 rounded-2xl bg-emerald_theme-50/50 border border-emerald_theme-200 space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="font-bold text-stone-800 text-xs">
                            24K Cash Cutting Spot Bhav (₹ / gram)
                        </label>
                        <span class="text-[10px] text-emerald-700 font-bold uppercase">Wholesale Cash Bhav</span>
                    </div>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-stone-400 font-bold text-xs">₹</span>
                        <input type="number" step="1" min="1" required name="cash_cutting_rate_24k" x-model.number="cashCut24k" class="w-full pl-7 pr-3 py-2 rounded-xl border border-stone-300 text-sm font-bold text-stone-900 focus:ring-2 focus:ring-[#00563f]">
                    </div>
                    <div class="flex justify-between items-center text-[10px] text-stone-500">
                        <span>Customer rate when paying cash for 999 bullion bars</span>
                        <span class="text-emerald_theme-700 font-bold" x-text="'Diff: ₹' + (purity24k - cashCut24k) + '/g'"></span>
                    </div>
                </div>

                <!-- Old Gold Scrap Buying Rate -->
                <div class="p-4 rounded-2xl bg-amber-50/50 border border-amber-200 space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="font-bold text-stone-800 text-xs">
                            Old Gold Buying Rate (₹ / gram, 24K Basis)
                        </label>
                        <span class="text-[10px] text-amber-800 font-bold uppercase">Scrap Buying Bhav</span>
                    </div>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-stone-400 font-bold text-xs">₹</span>
                        <input type="number" step="1" min="1" required name="old_gold_buying_rate_24k" x-model.number="oldGold24k" class="w-full pl-7 pr-3 py-2 rounded-xl border border-stone-300 text-sm font-bold text-stone-900 focus:ring-2 focus:ring-[#00563f]">
                    </div>
                    <div class="flex justify-between items-center text-[10px] text-stone-500">
                        <span>Used by Old Gold Calculator for 100% exchange &amp; cash buyback</span>
                        <span class="text-amber-800 font-bold" x-text="'Diff: ₹' + (purity24k - oldGold24k) + '/g'"></span>
                    </div>
                </div>

                <!-- Old Gold Selling Rate -->
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200 space-y-2 sm:col-span-2">
                    <div class="flex items-center justify-between">
                        <label class="font-bold text-stone-800 text-xs">
                            Old Gold Selling Rate (₹ / gram, 24K Basis)
                        </label>
                        <span class="text-[10px] text-emerald-700 font-bold uppercase">Old Gold Resale Bhav</span>
                    </div>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-stone-400 font-bold text-xs">₹</span>
                        <input type="number" step="1" min="1" name="old_gold_selling_rate_24k" value="{{ $oldGoldSellingRate24k }}" class="w-full pl-7 pr-3 py-2 rounded-xl border border-stone-300 text-sm font-bold text-stone-900 focus:ring-2 focus:ring-[#00563f]">
                    </div>
                    <div class="text-[10px] text-stone-500">
                        Admin selling rate for refined / melted old gold (also editable on the Old Gold Exchange Desk).
                    </div>
                </div>
            </div>

            <!-- Notes & Submission -->
            <div class="pt-4 border-t border-stone-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="w-full sm:w-1/2">
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Rate Change Audit Reason (Optional)</label>
                    <input type="text" name="notes" placeholder="e.g. Daily market morning opening rate" class="w-full px-3 py-2 text-xs border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00563f]">
                </div>

                <div class="w-full sm:w-auto self-end">
                    <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-[#00563f] hover:bg-emerald_theme-700 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition shadow-md flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk text-gold-400"></i>
                        <span>Save Manual Rates & Publish to Store</span>
                    </button>
                </div>
            </div>

        </form>
    </div>

    <!-- 2. METHOD: BULLION AUTOMATION METHOD (AKGSMA LIVE UPDATES) -->
    <div id="automation-method-section" class="bg-gradient-to-br from-emerald_theme-900 via-emerald_theme-800 to-emerald_theme-700 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden space-y-6">
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6 border-b border-white/10 pb-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-white/20 text-gold-300 text-[11px] font-bold uppercase tracking-wider">
                        <i class="fa-solid fa-satellite-dish"></i> Method 2
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full bg-black/30 text-emerald-200 text-[11px] font-mono">
                        {{ $bullionInfo['source'] }}
                    </span>
                    @if($currentMode === 'automation')
                        <span class="px-2 py-0.5 rounded-full bg-emerald-400 text-emerald_theme-950 text-[10px] font-bold uppercase">
                            Active on Storefront
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded-full bg-white/20 text-stone-300 text-[10px]">
                            Inactive (Manual Mode Active)
                        </span>
                    @endif
                </div>
                <h3 class="font-serif font-bold text-2xl sm:text-3xl text-white">Bullion & Kerala Gold Rate JSON API Engine</h3>
                <p class="text-xs text-stone-200 mt-1 max-w-2xl leading-relaxed">
                    Live Kerala bullion market spot prices via <strong>Kerala Gold Rate JSON API</strong> (ponn.in / AKGSMA benchmark) are automatically synced. Your custom store charges are seamlessly added on top <strong>without mentioning them to customers</strong>.
                </p>
            </div>

            <!-- Instant Sync Button -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-shrink-0">
                <form action="{{ route('admin.metal-rates.sync_bullion') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-2xl bg-gold-500 hover:bg-gold-400 text-emerald_theme-950 font-bold text-xs uppercase tracking-wider shadow-lg transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-rotate animate-spin-hover"></i>
                        <span>Sync Kerala JSON API Now</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Breakdown: Raw Bullion Base + Hidden Store Charges = Customer Rate -->
        <div class="relative z-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2 text-xs">
            <!-- 24K Pure -->
            <div class="bg-black/25 rounded-2xl p-4 border border-white/10 space-y-2">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-gold-300 uppercase text-[11px]">24K Pure Gold (999)</span>
                    <span class="text-[10px] text-stone-400 font-mono">100% Fine</span>
                </div>
                <div class="space-y-1 text-stone-300 text-[11px]">
                    <div class="flex justify-between">
                        <span>Live Bullion Base:</span>
                        <span class="font-mono text-white">₹{{ number_format($bullionInfo['raw_24k'], 2) }}</span>
                    </div>
                    <div class="flex justify-between text-emerald-300 font-semibold">
                        <span>+ Hidden Store Charge:</span>
                        <span class="font-mono">+₹{{ number_format($bullionInfo['charge_24k'], 2) }}</span>
                    </div>
                </div>
                <div class="pt-2 border-t border-white/10 flex justify-between items-baseline">
                    <span class="text-[11px] text-stone-300">Customer Rate:</span>
                    @php $eff24k = $bullionInfo['raw_24k'] + $bullionInfo['charge_24k']; @endphp
                    <span class="font-serif font-extrabold text-xl text-gold-300 font-mono">₹{{ number_format($eff24k, 2) }}</span>
                </div>
                <div class="text-[10px] text-emerald-200/80 italic">Customer sees only ₹{{ number_format($eff24k) }}/g</div>
            </div>

            <!-- 22K Hallmark -->
            <div class="bg-black/25 rounded-2xl p-4 border border-white/10 space-y-2">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-gold-300 uppercase text-[11px]">22K Standard (916)</span>
                    <span class="text-[10px] text-stone-400 font-mono">91.67% Fine</span>
                </div>
                <div class="space-y-1 text-stone-300 text-[11px]">
                    <div class="flex justify-between">
                        <span>Derived Bullion Base:</span>
                        @php $raw22k = round($bullionInfo['raw_24k'] * (22/24), 2); @endphp
                        <span class="font-mono text-white">₹{{ number_format($raw22k, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-emerald-300 font-semibold">
                        <span>+ Hidden Store Charge:</span>
                        <span class="font-mono">+₹{{ number_format($bullionInfo['charge_22k'], 2) }}</span>
                    </div>
                </div>
                <div class="pt-2 border-t border-white/10 flex justify-between items-baseline">
                    <span class="text-[11px] text-stone-300">Customer Rate:</span>
                    @php $eff22k = $raw22k + $bullionInfo['charge_22k']; @endphp
                    <span class="font-serif font-extrabold text-xl text-gold-300 font-mono">₹{{ number_format($eff22k, 2) }}</span>
                </div>
                <div class="text-[10px] text-emerald-300 font-bold">Kerala 1 Pavan (8g): ₹{{ number_format($eff22k * 8) }}</div>
            </div>

            <!-- 24K Cash Cutting Bhav -->
            <div class="bg-black/25 rounded-2xl p-4 border border-white/10 space-y-2">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-emerald-200 uppercase text-[11px]">24K Cash Cut Bhav</span>
                    <span class="text-[10px] text-emerald-300 font-mono">Spot Bullion</span>
                </div>
                <div class="space-y-1 text-stone-300 text-[11px]">
                    <div class="flex justify-between">
                        <span>Board Rate:</span>
                        <span class="font-mono text-white">₹{{ number_format($eff24k, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-amber-300 font-semibold">
                        <span>- Wholesale Margin:</span>
                        <span class="font-mono">-₹{{ number_format($bullionInfo['cash_cut_discount'], 2) }}</span>
                    </div>
                </div>
                <div class="pt-2 border-t border-white/10 flex justify-between items-baseline">
                    <span class="text-[11px] text-stone-300">Spot Cash Bhav:</span>
                    @php $effCashCut = max(0, $eff24k - $bullionInfo['cash_cut_discount']); @endphp
                    <span class="font-serif font-extrabold text-xl text-emerald-200 font-mono">₹{{ number_format($effCashCut, 2) }}</span>
                </div>
                <div class="text-[10px] text-emerald-200/80 italic">Customer enters cash → gets exact allocated grams</div>
            </div>

            <!-- Old Gold Buying Rate -->
            <div class="bg-black/25 rounded-2xl p-4 border border-white/10 space-y-2">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-amber-200 uppercase text-[11px]">Old Gold Buying Bhav</span>
                    <span class="text-[10px] text-amber-300 font-mono">Fine Scrap Rate</span>
                </div>
                <div class="space-y-1 text-stone-300 text-[11px]">
                    <div class="flex justify-between">
                        <span>Raw Bullion 24K:</span>
                        <span class="font-mono text-white">₹{{ number_format($bullionInfo['raw_24k'], 2) }}</span>
                    </div>
                    <div class="flex justify-between text-stone-400">
                        <span>- Melt / Assay Margin:</span>
                        <span class="font-mono">-₹{{ number_format($bullionInfo['old_gold_margin'], 2) }}</span>
                    </div>
                </div>
                <div class="pt-2 border-t border-white/10 flex justify-between items-baseline">
                    <span class="text-[11px] text-stone-300">Buying Rate (24K):</span>
                    @php $effOldGold = max(0, $bullionInfo['raw_24k'] - $bullionInfo['old_gold_margin']); @endphp
                    <span class="font-serif font-extrabold text-xl text-amber-300 font-mono">₹{{ number_format($effOldGold, 2) }}</span>
                </div>
                <div class="text-[10px] text-stone-300 italic">Net payout for 100% fine gold</div>
            </div>
        </div>

        <!-- Synchronization Footer & Status -->
        <div class="relative z-10 pt-4 border-t border-white/10 flex flex-wrap items-center justify-between text-[11px] text-stone-300">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-clock text-gold-300"></i>
                <span>Last live bullion synchronization: <strong>{{ $bullionInfo['last_synced_at'] ? \Carbon\Carbon::parse($bullionInfo['last_synced_at'])->format('d M Y, h:i:s A') : 'Just now' }}</strong></span>
            </div>
            <div class="flex items-center gap-1.5 text-emerald-200">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>Automated Sync Frequency: <strong>{{ ucfirst(str_replace('_', ' ', $bullionInfo['sync_interval'])) }}</strong></span>
            </div>
        </div>

    </div>

    <!-- 2.1 CONFIGURE BULLION AUTOMATION SETTINGS & HIDDEN STORE CHARGES -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200 shadow-sm space-y-6 text-xs">
        <div class="border-b border-stone-100 pb-4">
            <span class="text-emerald_theme-700 font-bold uppercase text-[10px] tracking-wider block mb-1">
                <i class="fa-solid fa-gears mr-1"></i> Automation & Margins Config
            </span>
            <h3 class="font-serif font-bold text-xl text-stone-900">Configure Bullion Automation Schedule & Hidden Charges</h3>
            <p class="text-stone-500 text-xs mt-1">
                Customize how frequently the live feed updates and set your private store charges that get added automatically. Customers only see the seamless final rate.
            </p>
        </div>

        <form action="{{ route('admin.metal-rates.store_charges') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Sync Schedule -->
            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200">
                <label class="block font-bold text-stone-800 text-xs mb-1">
                    <i class="fa-solid fa-business-time mr-1 text-gold-600"></i> Automated Sync Frequency Schedule
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 mt-2">
                    <label class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer {{ $bullionInfo['sync_interval'] === 'hourly' ? 'bg-emerald_theme-50 border-emerald_theme-300 text-emerald_theme-900 font-bold' : 'bg-white border-stone-200 text-stone-700' }}">
                        <input type="radio" name="bullion_auto_sync_interval" value="hourly" {{ $bullionInfo['sync_interval'] === 'hourly' ? 'checked' : '' }} class="accent-emerald_theme-600">
                        <div>
                            <div class="text-xs">Hourly</div>
                            <div class="text-[10px] text-stone-400 font-normal">Every 60 minutes</div>
                        </div>
                    </label>

                    <label class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer {{ $bullionInfo['sync_interval'] === 'twice_daily' ? 'bg-emerald_theme-50 border-emerald_theme-300 text-emerald_theme-900 font-bold' : 'bg-white border-stone-200 text-stone-700' }}">
                        <input type="radio" name="bullion_auto_sync_interval" value="twice_daily" {{ $bullionInfo['sync_interval'] === 'twice_daily' ? 'checked' : '' }} class="accent-emerald_theme-600">
                        <div>
                            <div class="text-xs">Twice Daily</div>
                            <div class="text-[10px] text-stone-400 font-normal">9:30 AM & 2:30 PM</div>
                        </div>
                    </label>

                    <label class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer {{ $bullionInfo['sync_interval'] === 'daily_morning' ? 'bg-emerald_theme-50 border-emerald_theme-300 text-emerald_theme-900 font-bold' : 'bg-white border-stone-200 text-stone-700' }}">
                        <input type="radio" name="bullion_auto_sync_interval" value="daily_morning" {{ $bullionInfo['sync_interval'] === 'daily_morning' ? 'checked' : '' }} class="accent-emerald_theme-600">
                        <div>
                            <div class="text-xs">Daily Morning</div>
                            <div class="text-[10px] text-stone-400 font-normal">9:30 AM AKGSMA Open</div>
                        </div>
                    </label>

                    <label class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer {{ $bullionInfo['sync_interval'] === 'every_30_min' ? 'bg-emerald_theme-50 border-emerald_theme-300 text-emerald_theme-900 font-bold' : 'bg-white border-stone-200 text-stone-700' }}">
                        <input type="radio" name="bullion_auto_sync_interval" value="every_30_min" {{ $bullionInfo['sync_interval'] === 'every_30_min' ? 'checked' : '' }} class="accent-emerald_theme-600">
                        <div>
                            <div class="text-xs">Every 30 Minutes</div>
                            <div class="text-[10px] text-stone-400 font-normal">Fast intra-day updates</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Hidden Store Charges -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Charge on 24K -->
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200 space-y-1.5">
                    <label class="block font-bold text-stone-800">
                        24K Store Charge (+ ₹ / gram)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-stone-400 font-bold text-xs">₹</span>
                        <input type="number" step="1" min="0" name="bullion_store_charge_24k" value="{{ $bullionInfo['charge_24k'] }}" required class="w-full pl-7 pr-3 py-2 rounded-xl border border-stone-300 text-xs font-bold text-stone-900 focus:ring-2 focus:ring-emerald_theme-600">
                    </div>
                    <span class="text-[10px] text-stone-400 block">Added to live 24K bullion base</span>
                </div>

                <!-- Charge on 22K -->
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200 space-y-1.5">
                    <label class="block font-bold text-stone-800">
                        22K Store Charge (+ ₹ / gram)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-stone-400 font-bold text-xs">₹</span>
                        <input type="number" step="1" min="0" name="bullion_store_charge_22k" value="{{ $bullionInfo['charge_22k'] }}" required class="w-full pl-7 pr-3 py-2 rounded-xl border border-stone-300 text-xs font-bold text-stone-900 focus:ring-2 focus:ring-emerald_theme-600">
                    </div>
                    <span class="text-[10px] text-stone-400 block">Added to derived 22K base</span>
                </div>

                <!-- Charge on 18K -->
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200 space-y-1.5">
                    <label class="block font-bold text-stone-800">
                        18K Store Charge (+ ₹ / gram)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-stone-400 font-bold text-xs">₹</span>
                        <input type="number" step="1" min="0" name="bullion_store_charge_18k" value="{{ $bullionInfo['charge_18k'] }}" required class="w-full pl-7 pr-3 py-2 rounded-xl border border-stone-300 text-xs font-bold text-stone-900 focus:ring-2 focus:ring-emerald_theme-600">
                    </div>
                    <span class="text-[10px] text-stone-400 block">Added to derived 18K base</span>
                </div>

                <!-- Charge on Silver -->
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200 space-y-1.5">
                    <label class="block font-bold text-stone-800">
                        Silver Store Charge (+ ₹ / gram)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-stone-400 font-bold text-xs">₹</span>
                        <input type="number" step="0.5" min="0" name="bullion_store_charge_silver" value="{{ $bullionInfo['charge_silver'] }}" required class="w-full pl-7 pr-3 py-2 rounded-xl border border-stone-300 text-xs font-bold text-stone-900 focus:ring-2 focus:ring-emerald_theme-600">
                    </div>
                    <span class="text-[10px] text-stone-400 block">Added to raw silver spot</span>
                </div>
            </div>

            <!-- Wholesale Margins -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-stone-100">
                <!-- 24K Cash Cutting Wholesale Discount -->
                <div class="p-4 rounded-2xl bg-emerald_theme-50/50 border border-emerald_theme-200 space-y-1.5">
                    <label class="block font-bold text-stone-800">
                        24K Cash Cutting Spot Discount (- ₹ / gram)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-stone-400 font-bold text-xs">₹</span>
                        <input type="number" step="1" min="0" name="cash_cutting_discount_per_gram" value="{{ $bullionInfo['cash_cut_discount'] }}" required class="w-full pl-7 pr-3 py-2 rounded-xl border border-stone-300 text-xs font-bold text-stone-900 focus:ring-2 focus:ring-emerald_theme-600">
                    </div>
                    <span class="text-[10px] text-stone-500 block">Deducted from 24K board rate for cash spot bullion buyers</span>
                </div>

                <!-- Old Gold Scrap Meltdown Margin -->
                <div class="p-4 rounded-2xl bg-amber-50/50 border border-amber-200 space-y-1.5">
                    <label class="block font-bold text-stone-800">
                        Old Gold Buying Margin (- ₹ / gram from 24K base)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-stone-400 font-bold text-xs">₹</span>
                        <input type="number" step="1" min="0" name="old_gold_scrap_margin" value="{{ $bullionInfo['old_gold_margin'] }}" required class="w-full pl-7 pr-3 py-2 rounded-xl border border-stone-300 text-xs font-bold text-stone-900 focus:ring-2 focus:ring-emerald_theme-600">
                    </div>
                    <span class="text-[10px] text-stone-500 block">Covers store melt handling, assay testing, and refining cost</span>
                </div>
            </div>

            <!-- Kerala Gold Rate JSON API & Live Feed Provider Settings -->
            <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-stone-200/70 pb-3">
                    <div>
                        <span class="font-bold text-stone-900 text-sm flex items-center gap-2">
                            <i class="fa-solid fa-code text-[#00563f]"></i> Kerala Gold Rate JSON API Integration
                        </span>
                        <p class="text-[11px] text-stone-500 mt-0.5">
                            Connects directly to the open Kerala gold rate JSON feed (covering 22K 916 per gram, 24K pure 999, and 18K per pavan).
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ url('/api/kerala-gold-rate/today.json') }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-white border border-stone-300 hover:border-emerald-500 text-stone-700 hover:text-emerald-700 text-[11px] font-bold shadow-sm transition inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            <span>View Store JSON API</span>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Provider Dropdown -->
                    <div>
                        <label class="block text-stone-700 text-xs mb-1 font-bold">API Feed Provider</label>
                        <select name="bullion_api_provider" class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-xs font-semibold focus:ring-2 focus:ring-[#00563f] bg-white">
                            <option value="ponn_in" {{ in_array(($bullionInfo['api_provider'] ?? 'ponn_in'), ['ponn_in', 'kerala_gold_json']) ? 'selected' : '' }}>
                                ponn.in Live Kerala Gold Rate API (Open Source - Official Default)
                            </option>
                            <option value="custom_json" {{ ($bullionInfo['api_provider'] ?? '') === 'custom_json' ? 'selected' : '' }}>
                                Custom Kerala Gold Rate JSON API Endpoint
                            </option>
                            <option value="kerala_bullion" {{ ($bullionInfo['api_provider'] ?? '') === 'kerala_bullion' ? 'selected' : '' }}>
                                Kerala Bullion Market Feed (AKGSMA Benchmark Offline)
                            </option>
                            <option value="goldapi" {{ ($bullionInfo['api_provider'] ?? '') === 'goldapi' ? 'selected' : '' }}>
                                GoldAPI.io (Live XAU/INR Forex Spot)
                            </option>
                        </select>
                        <span class="text-[10px] text-stone-400 mt-1 block">Active: https://ponn.in/kerala_gold_rate_today.json</span>
                    </div>

                    <!-- JSON API URL -->
                    <div>
                        <label class="block text-stone-700 text-xs mb-1 font-bold">ponn.in API Endpoint URL</label>
                        <input type="url" name="kerala_gold_api_url" value="{{ $bullionInfo['kerala_gold_api_url'] ?? 'https://ponn.in/kerala_gold_rate_today.json' }}" placeholder="https://ponn.in/kerala_gold_rate_today.json" class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-xs font-mono focus:ring-2 focus:ring-[#00563f] bg-white">
                        <span class="text-[10px] text-stone-400 mt-1 block">GitHub Mirror: raw.githubusercontent.com/rafipkb/kerala-gold-rate-api</span>
                    </div>
                </div>

                <!-- ponn.in Live In-Browser Test Widget -->
                <div x-data="ponnApiTester()" class="mt-3 p-4 bg-emerald-50/70 rounded-2xl border border-emerald-200 text-xs space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full" :class="status === 'connected' ? 'bg-emerald-500 animate-ping' : (status === 'error' ? 'bg-amber-500' : 'bg-gold-500')"></span>
                            <div>
                                <span class="font-bold text-stone-900 block">ponn.in Live API Inspector</span>
                                <span class="text-[10px] text-stone-500 font-mono" x-text="endpointUrl">https://ponn.in/kerala_gold_rate_today.json</span>
                            </div>
                        </div>
                        <button type="button" @click="fetchLive()" :disabled="loading" class="px-3.5 py-2 rounded-xl bg-[#00563f] hover:bg-emerald-800 text-white font-bold text-xs shadow transition flex items-center gap-1.5 self-start sm:self-auto">
                            <i class="fa-solid fa-arrows-rotate" :class="{ 'animate-spin': loading }"></i>
                            <span x-text="loading ? 'Connecting ponn.in...' : 'Test ponn.in Live Feed'"></span>
                        </button>
                    </div>

                    <div x-show="data" class="pt-3 border-t border-emerald-200/80 grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                        <div class="bg-white p-2.5 rounded-xl border border-emerald-100 shadow-sm">
                            <span class="text-stone-500 block text-[10px]">22K (916) per gram</span>
                            <strong class="text-emerald_theme-800 font-bold text-sm" x-text="data?.rates?.k22 ? '₹' + Number(data.rates.k22.per_gram).toLocaleString('en-IN') : '—'"></strong>
                        </div>
                        <div class="bg-white p-2.5 rounded-xl border border-emerald-100 shadow-sm">
                            <span class="text-stone-500 block text-[10px]">22K 1 Pavan (8g)</span>
                            <strong class="text-emerald_theme-800 font-bold text-sm" x-text="data?.rates?.k22 ? '₹' + Number(data.rates.k22.per_pavan || data.rates.k22.per_gram * 8).toLocaleString('en-IN') : '—'"></strong>
                        </div>
                        <div class="bg-white p-2.5 rounded-xl border border-emerald-100 shadow-sm">
                            <span class="text-stone-500 block text-[10px]">24K Pure per gram</span>
                            <strong class="text-emerald_theme-800 font-bold text-sm" x-text="data?.rates?.k24 ? '₹' + Number(data.rates.k24.per_gram).toLocaleString('en-IN') : '—'"></strong>
                        </div>
                        <div class="bg-white p-2.5 rounded-xl border border-emerald-100 shadow-sm">
                            <span class="text-stone-500 block text-[10px]">API Status</span>
                            <span class="inline-flex items-center gap-1 font-bold text-emerald-700 text-xs">
                                <i class="fa-solid fa-circle-check"></i> <span x-text="data?.rate_date ? data.rate_date : '200 OK Live'"></span>
                            </span>
                        </div>
                    </div>

                    <div x-show="errorMsg" class="p-2 rounded-lg bg-amber-100/70 border border-amber-300 text-amber-900 text-[11px]" x-text="errorMsg"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-stone-200/50">
                    <!-- Optional GoldAPI Key -->
                    <div>
                        <label class="block text-stone-600 text-[11px] mb-1 font-semibold">GoldAPI.io Access Token (Only if GoldAPI chosen)</label>
                        <input type="password" name="bullion_api_key" value="{{ $bullionInfo['api_key'] }}" placeholder="goldapi-xxxx-token" class="w-full px-3 py-2 rounded-xl border border-stone-300 text-xs bg-white">
                    </div>

                    <!-- Public Local API Endpoint Details -->
                    <div class="bg-white p-3 rounded-xl border border-stone-200/80 text-[11px] space-y-1">
                        <div class="font-bold text-stone-800 flex items-center justify-between">
                            <span>Store JSON API Endpoints:</span>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[9px] font-bold">CORS Enabled</span>
                        </div>
                        <div class="font-mono text-stone-600 text-[10px] truncate select-all">
                            GET {{ url('/api/kerala-gold-rate/today.json') }}
                        </div>
                        <div class="font-mono text-stone-600 text-[10px] truncate select-all">
                            GET {{ url('/kerala_gold_rate_today.json') }}
                        </div>
                    </div>
                </div>

                @if(!empty($bullionInfo['last_json_payload']))
                    <div x-data="{ showRawJson: false }" class="pt-2 border-t border-stone-200/50">
                        <button type="button" @click="showRawJson = !showRawJson" class="text-[11px] text-[#00563f] font-bold hover:underline flex items-center gap-1">
                            <i class="fa-solid fa-code"></i>
                            <span x-text="showRawJson ? 'Hide Last Fetched JSON Payload' : 'Inspect Last Fetched Kerala Gold Rate JSON Payload'"></span>
                        </button>
                        <div x-show="showRawJson" class="mt-2 p-3 bg-stone-900 text-emerald-400 rounded-xl font-mono text-[10px] overflow-x-auto max-h-48 border border-stone-800">
                            <pre>{{ json_encode(json_decode($bullionInfo['last_json_payload']), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                        </div>
                    </div>
                @endif
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-8 py-3 bg-emerald_theme-700 hover:bg-emerald_theme-800 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition shadow-md flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk text-gold-400"></i>
                    <span>Save Automation Settings & Run Sync</span>
                </button>
            </div>
        </form>
    </div>

    <!-- 3. HISTORICAL RATE CHANGE AUDIT LOG -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200 shadow-sm space-y-4">
        <div class="flex items-center justify-between border-b border-stone-100 pb-3">
            <div>
                <h4 class="font-serif font-bold text-base text-stone-900">Historical Rate Change Audit Log</h4>
                <p class="text-[11px] text-stone-500">Tracks changes made via both Manual Rate Editing and Bullion Automation Sync.</p>
            </div>
            <span class="text-xs text-stone-400">Last 30 updates</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-stone-50 border-b border-stone-100 text-stone-400 uppercase text-[10px] tracking-wider font-semibold">
                    <tr>
                        <th class="py-2.5 px-3">Date & Time</th>
                        <th class="py-2.5 px-3">Metal / Purity</th>
                        <th class="py-2.5 px-3">Previous Rate</th>
                        <th class="py-2.5 px-3">Updated Rate</th>
                        <th class="py-2.5 px-3">Variance</th>
                        <th class="py-2.5 px-3">Audit Notes & Method</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    @forelse($histories as $h)
                        <tr class="hover:bg-stone-50/60 transition">
                            <td class="py-2.5 px-3 font-mono text-[11px]">{{ $h->created_at->format('d M Y, h:i A') }}</td>
                            <td class="py-2.5 px-3 font-bold text-stone-900">{{ strtoupper($h->metal) }} • {{ $h->purity }}</td>
                            <td class="py-2.5 px-3 font-mono text-stone-500">₹{{ number_format($h->old_rate, 2) }}</td>
                            <td class="py-2.5 px-3 font-mono font-bold text-emerald_theme-900 text-sm">₹{{ number_format($h->new_rate, 2) }}</td>
                            <td class="py-2.5 px-3 font-mono font-bold">
                                @php $diff = $h->new_rate - $h->old_rate; @endphp
                                @if($diff > 0)
                                    <span class="text-emerald-700">+₹{{ number_format($diff, 2) }}</span>
                                @elseif($diff < 0)
                                    <span class="text-rose-700">-₹{{ number_format(abs($diff), 2) }}</span>
                                @else
                                    <span class="text-stone-400">—</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-stone-600 text-[11px]">{{ $h->notes }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-stone-400">No rate changes recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
    function manualRateManager(initial) {
        return {
            base22kInput: initial.purity22k || 11420,
            purity22k: initial.purity22k || 11420,
            purity24k: initial.purity24k || 12458,
            purity18k: initial.purity18k || 9344,
            purity14k: initial.purity14k || 7267,
            silver999: initial.silver999 || 105,
            cashCut24k: initial.cashCut24k || 12418,
            oldGold24k: initial.oldGold24k || 12358,

            autoFillKeralaStandards() {
                const b22 = Math.max(100, parseFloat(this.base22kInput) || 11420);
                this.purity22k = b22;
                
                // 24K = 22K * (24/22)
                const b24 = Math.round(b22 * (24 / 22));
                this.purity24k = b24;
                
                // 18K = 24K * 75%
                this.purity18k = Math.round(b24 * 0.75);
                
                // 14K = 24K * (14/24)
                this.purity14k = Math.round(b24 * (14 / 24));
                
                // Cash cut 24K: 24K - ₹40
                this.cashCut24k = b24 - 40;
                
                // Old gold 24K: 24K - ₹100
                this.oldGold24k = b24 - 100;
            },

            adjustRate(purity, delta) {
                if (purity === '24K') {
                    this.purity24k = Math.max(1, this.purity24k + delta);
                    this.cashCut24k = Math.max(1, this.cashCut24k + delta);
                    this.oldGold24k = Math.max(1, this.oldGold24k + delta);
                } else if (purity === '22K') {
                    this.purity22k = Math.max(1, this.purity22k + delta);
                } else if (purity === '18K') {
                    this.purity18k = Math.max(1, this.purity18k + delta);
                } else if (purity === '14K') {
                    this.purity14k = Math.max(1, this.purity14k + delta);
                }
            },

            formatMoney(val) {
                return Number(val).toLocaleString('en-IN');
            }
        }
    }

    function ponnApiTester() {
        return {
            endpointUrl: 'https://ponn.in/kerala_gold_rate_today.json',
            loading: false,
            status: 'idle',
            data: null,
            errorMsg: null,

            async fetchLive() {
                this.loading = true;
                this.errorMsg = null;
                try {
                    // Try direct ponn.in API in browser
                    const res = await fetch('https://ponn.in/kerala_gold_rate_today.json', { cache: 'no-cache' });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    this.data = await res.json();
                    this.status = 'connected';
                } catch (e) {
                    // Fallback to local store API if external network is blocked
                    try {
                        const localRes = await fetch('{{ url("/api/kerala-gold-rate/today.json") }}');
                        this.data = await localRes.json();
                        this.status = 'connected';
                        this.errorMsg = 'Note: Directly connected via local mirrored feed (' + (e.message || 'network') + ')';
                    } catch (err2) {
                        this.status = 'error';
                        this.errorMsg = 'Could not connect to ponn.in API: ' + (e.message || 'Network blocked');
                    }
                } finally {
                    this.loading = false;
                }
            }
        }
    }
</script>
@endpush
@endsection
