@extends('layouts.admin')

@section('title', 'Old Gold Evaluations & Scrap Buying')
@section('page_title', 'Old Gold Exchange Desk Management')

@section('content')
<div class="space-y-6"
     x-data="{
         inspectOpen: false,
         buyingRate: {{ (float) $buyingRate24k }},
         meltingLossPct: {{ (float) ($meltingLossPercent ?? 1.0) }},
         formAction: '',
         evalNumber: '',
         customerName: '',
         grossWeight: 0,
         deductionWeight: 0,
         touchPurity: 91.6,
         exchangeType: 'exchange_jewellery',
         status: 'verified_at_store',
         adminNotes: '',
         openInspect(ev) {
             this.formAction = ev.action;
             this.evalNumber = ev.number;
             this.customerName = ev.customer;
             this.grossWeight = parseFloat(ev.gross) || 0;
             this.deductionWeight = parseFloat(ev.deduction) || 0;
             this.touchPurity = parseFloat(ev.touch) || 91.6;
             this.exchangeType = ev.exchange_type || 'exchange_jewellery';
             this.status = (ev.status === 'estimated') ? 'verified_at_store' : ev.status;
             this.adminNotes = ev.notes || '';
             this.inspectOpen = true;
         },
         get netWeight() {
             return Math.max(0, (parseFloat(this.grossWeight) || 0) - (parseFloat(this.deductionWeight) || 0));
         },
         get fineGold() {
             return Math.max(0, this.netWeight * ((parseFloat(this.touchPurity) || 0) / 100) * ((100 - this.meltingLossPct) / 100));
         },
         get exchangeVal() {
             return Math.round(this.fineGold * this.buyingRate);
         },
         get cashVal() {
             return Math.round(this.exchangeVal * 0.98);
         }
     }">

    <!-- Top Action / Title Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif font-bold text-xl text-stone-900">Old Gold Valuations & Melt Evaluations</h3>
            <p class="text-xs text-stone-500">Manage customer old gold scrap valuations, computerized touch assay records, and exchange credits.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('jewellery.old_gold.index') }}" target="_blank" class="px-4 py-2 bg-emerald_theme-700 hover:bg-emerald_theme-800 text-white font-bold rounded-xl text-xs transition shadow flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                <span>Customer Scrap Calculator</span>
            </a>
        </div>
    </div>

    <!-- Rate Updater Box & Quick Statistics Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        <!-- Old Gold Buying & Selling Rate Update Form (5 cols) -->
        <div class="lg:col-span-5 bg-gradient-to-br from-emerald_theme-900 to-emerald_theme-800 rounded-3xl p-6 text-white shadow-lg space-y-4">
            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-gold-400 text-emerald_theme-950 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </span>
                    <h4 class="font-serif font-bold text-base text-white">Old Gold 24K Buying &amp; Selling Bhav</h4>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-white/20 text-gold-300 text-[10px] font-bold uppercase">
                    Admin Controlled
                </span>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="bg-black/20 p-3.5 rounded-2xl border border-white/10">
                    <div class="text-[10px] text-stone-300 uppercase">Scrap Buying Rate</div>
                    <div class="text-xl font-black text-gold-300 mt-0.5">₹{{ number_format($buyingRate24k) }}</div>
                    <div class="text-[10px] text-emerald-200">Per gram fine gold</div>
                </div>
                <div class="bg-black/20 p-3.5 rounded-2xl border border-emerald-400/30">
                    <div class="text-[10px] text-emerald-300 uppercase font-semibold">Old Gold Selling Rate</div>
                    <div class="text-xl font-black text-emerald-300 mt-0.5">₹{{ number_format($sellingRate24k) }}</div>
                    <div class="text-[10px] text-stone-300">Per gram resale</div>
                </div>
            </div>

            @if(auth()->user()?->isSuperAdmin())
            <form action="{{ route('admin.old_gold.rate') }}" method="POST" class="space-y-3 pt-1">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-stone-200 mb-1">Buying Rate (₹ / gram)</label>
                        <input type="number" step="1" min="1" name="old_gold_buying_rate" value="{{ $buyingRate24k }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white text-stone-900 font-bold text-sm focus:ring-2 focus:ring-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-emerald-200 mb-1">Selling Rate (₹ / gram)</label>
                        <input type="number" step="1" min="1" name="old_gold_selling_rate" value="{{ $sellingRate24k }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white text-stone-900 font-bold text-sm focus:ring-2 focus:ring-emerald-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-amber-200 mb-1">Melting Loss Weight (%)</label>
                        <input type="number" step="0.1" min="0" max="20" name="old_gold_melting_loss_percent" value="{{ $meltingLossPercent ?? 1.0 }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white text-stone-900 font-bold text-sm focus:ring-2 focus:ring-amber-400 focus:outline-none">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gold-500 hover:bg-gold-400 text-emerald_theme-950 font-bold text-xs uppercase tracking-wider transition shadow whitespace-nowrap">
                        Update Buying &amp; Selling Rates
                    </button>
                </div>
            </form>
            @else
                <div class="p-3 rounded-xl bg-black/20 border border-white/10 text-[11px] text-stone-200">
                    Old Gold buying/selling rates and melting loss ({{ number_format((float) ($meltingLossPercent ?? 1.0), 1) }}%) are managed by Super Admin.
                </div>
            @endif
        </div>

        <!-- 3 Stats Cards (7 cols) -->
        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-stone-400 uppercase tracking-wider block mb-2">Total Evaluations</span>
                    <div class="text-2xl font-serif font-bold text-stone-900">{{ number_format($stats['total_evaluations']) }}</div>
                </div>
                <div class="text-[11px] text-stone-500 mt-2">Valuation requests</div>
            </div>

            <div class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-stone-400 uppercase tracking-wider block mb-2">Evaluated Weight</span>
                    <div class="text-2xl font-serif font-bold text-emerald_theme-800">{{ number_format($stats['total_weight_evaluated'], 2) }} <span class="text-sm font-normal text-stone-600">g</span></div>
                </div>
                <div class="text-[11px] text-stone-500 mt-2">Net melting weight</div>
            </div>

            <div class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-stone-400 uppercase tracking-wider block mb-2">Total Exchange Value</span>
                    <div class="text-2xl font-serif font-bold text-gold-700">₹{{ number_format($stats['total_exchange_value']) }}</div>
                </div>
                <div class="text-[11px] text-stone-500 mt-2">Estimated credit value</div>
            </div>
        </div>

    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm">
        <form method="GET" action="{{ route('admin.old_gold.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs">
            <div class="sm:col-span-7">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-stone-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Evaluation No, Customer Name, Mobile..." class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
            </div>

            <div class="sm:col-span-3">
                <select name="status" class="w-full py-2.5 px-3 rounded-xl border border-stone-200 text-xs focus:ring-1 focus:ring-emerald_theme-600">
                    <option value="">All Statuses</option>
                    <option value="estimated" {{ request('status') === 'estimated' ? 'selected' : '' }}>Estimated (Online)</option>
                    <option value="verified_at_store" {{ request('status') === 'verified_at_store' ? 'selected' : '' }}>Verified at Store</option>
                    <option value="exchanged" {{ request('status') === 'exchanged' ? 'selected' : '' }}>Exchanged for Jewellery</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Cash Disbursed / Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="w-full py-2.5 px-4 bg-stone-900 hover:bg-stone-800 text-white font-bold rounded-xl text-xs transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.old_gold.index') }}" class="py-2.5 px-3 bg-stone-100 hover:bg-stone-200 text-stone-600 rounded-xl text-xs font-semibold flex items-center justify-center">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Evaluations Table -->
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-stone-50 border-b border-stone-200 text-stone-400 uppercase text-[10px] tracking-wider font-semibold">
                    <tr>
                        <th class="py-3.5 px-5">Ref Number</th>
                        <th class="py-3.5 px-4">Customer Details</th>
                        <th class="py-3.5 px-4">Description</th>
                        <th class="py-3.5 px-4">Gross / Net Weight</th>
                        <th class="py-3.5 px-4">Touch Purity</th>
                        <th class="py-3.5 px-4">Fine Gold</th>
                        <th class="py-3.5 px-4">Exchange Value</th>
                        <th class="py-3.5 px-4">Mode</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    @forelse($evaluations as $ev)
                        <tr class="hover:bg-stone-50/60 transition">
                            <td class="py-3.5 px-5 font-mono font-bold text-stone-900">
                                {{ $ev->evaluation_number }}
                                <div class="text-[10px] text-stone-400 font-sans font-normal">
                                    {{ $ev->created_at->format('d M Y') }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-stone-900">{{ $ev->customer_name }}</div>
                                <div class="text-[11px] text-stone-500"><i class="fa-solid fa-phone text-stone-400 mr-1"></i>{{ $ev->customer_mobile }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-stone-600">
                                {{ $ev->item_description }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-stone-900">{{ number_format($ev->gross_weight, 2) }}g Gross</div>
                                <div class="text-[10px] text-amber-700">Ded: -{{ number_format($ev->stone_wax_deduction, 2) }}g</div>
                                <div class="text-[11px] text-stone-600 font-medium">Net: {{ number_format($ev->net_melting_weight, 2) }}g</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald_theme-100 text-emerald_theme-900 border border-emerald_theme-200">
                                    Touch {{ number_format($ev->touch_purity, 1) }}%
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-gold-700 text-sm">
                                {{ number_format($ev->fine_gold_grams, 3) }} g
                            </td>
                            <td class="py-3.5 px-4 font-serif font-black text-emerald_theme-900 text-sm">
                                ₹{{ number_format($ev->total_exchange_value) }}
                                <div class="text-[10px] text-stone-400 font-sans font-normal">Cash: ₹{{ number_format($ev->cash_payout_value) }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="text-[11px] font-semibold text-stone-800">
                                    {{ $ev->exchange_type === 'exchange_jewellery' ? 'Jewellery Exchange' : 'Cash Payout' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $ev->status === 'exchanged' || $ev->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($ev->status === 'verified_at_store' ? 'bg-blue-100 text-blue-800' : 'bg-stone-200 text-stone-700') }}">
                                    {{ str_replace('_', ' ', $ev->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                            @click="openInspect(@js([
                                                'action' => route('admin.old_gold.verify_buy', $ev->id),
                                                'number' => $ev->evaluation_number,
                                                'customer' => $ev->customer_name,
                                                'gross' => (float) $ev->gross_weight,
                                                'deduction' => (float) $ev->stone_wax_deduction,
                                                'touch' => (float) $ev->touch_purity,
                                                'exchange_type' => $ev->exchange_type,
                                                'status' => $ev->status,
                                                'notes' => $ev->admin_notes,
                                            ]))"
                                            class="px-2.5 py-1 rounded-lg bg-[#003829] hover:bg-[#00563f] text-white font-bold text-[10px] inline-flex items-center gap-1 whitespace-nowrap" title="Physical Checkup & Buy / Exchange">
                                        <i class="fa-solid fa-scale-balanced text-gold-300"></i> Inspect &amp; Buy
                                    </button>
                                    <a href="{{ \App\Services\WhatsAppNotificationService::customerOldGoldWhatsAppUrl($ev) }}" target="_blank" rel="noopener" class="px-2.5 py-1 rounded-lg bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-[10px] inline-flex items-center gap-1 whitespace-nowrap" title="Message Customer on WhatsApp">
                                        <i class="fa-brands fa-whatsapp"></i> WhatsApp
                                    </a>
                                    <form action="{{ route('admin.old_gold.status', $ev->id) }}" method="POST" class="inline-flex items-center gap-1">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" class="text-[11px] py-1 px-2 rounded-lg border border-stone-200 bg-white focus:ring-1 focus:ring-emerald_theme-600">
                                            <option value="estimated" {{ $ev->status === 'estimated' ? 'selected' : '' }}>Estimated</option>
                                            <option value="verified_at_store" {{ $ev->status === 'verified_at_store' ? 'selected' : '' }}>Verified</option>
                                            <option value="exchanged" {{ $ev->status === 'exchanged' ? 'selected' : '' }}>Exchanged</option>
                                            <option value="completed" {{ $ev->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="cancelled" {{ $ev->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-10 text-center text-stone-400">
                                No old gold valuation requests found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($evaluations->hasPages())
            <div class="p-4 border-t border-stone-200 bg-stone-50">
                {{ $evaluations->links() }}
            </div>
        @endif
    </div>

    <!-- Physical Checkup, Re-Edit Weight/Touch & Buy/Transfer Modal -->
    <div x-show="inspectOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="inspectOpen = false">
        <div x-show="inspectOpen" x-transition.opacity @click="inspectOpen = false" class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>

        <div x-show="inspectOpen" x-transition class="relative z-10 w-full max-w-lg bg-white rounded-3xl border border-[#E8DFD1] shadow-2xl overflow-hidden text-xs">
            <div class="p-5 bg-[#002d21] text-white flex items-center justify-between">
                <div>
                    <div class="text-[10px] uppercase tracking-widest text-gold-300 font-bold">Physical Checkup &amp; Settlement</div>
                    <h4 class="font-serif font-bold text-lg" x-text="'Inspect #' + evalNumber + ' — ' + customerName"></h4>
                </div>
                <button type="button" @click="inspectOpen = false" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form :action="formAction" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Actual Gross Wt (g) *</label>
                        <input type="number" step="0.01" min="0.01" name="gross_weight" x-model.number="grossWeight" required class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-[#FAF7F2] font-bold text-stone-900">
                    </div>
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Stone / Wax Ded (g)</label>
                        <input type="number" step="0.01" min="0" name="stone_wax_deduction" x-model.number="deductionWeight" class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-[#FAF7F2] font-bold text-stone-900">
                    </div>
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Actual Touch (%) *</label>
                        <input type="number" step="0.1" min="40" max="105" name="touch_purity" x-model.number="touchPurity" required class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-[#FAF7F2] font-bold text-stone-900">
                    </div>
                </div>

                <!-- Recalculated Market Value Preview -->
                <div class="p-4 rounded-2xl bg-[#FAF7F2] border border-[#E8DFD1] space-y-1.5">
                    <div class="flex justify-between text-stone-600">
                        <span>Net Weight / Fine Gold (after <span x-text="meltingLossPct"></span>% loss):</span>
                        <span class="font-bold text-stone-900"><span x-text="netWeight.toFixed(2)"></span>g / <span x-text="fineGold.toFixed(3)"></span>g</span>
                    </div>
                    <div class="flex justify-between text-emerald-800 font-bold">
                        <span>Jewellery Exchange Value (100%):</span>
                        <span class="font-serif text-base" x-text="'₹' + exchangeVal.toLocaleString('en-IN')"></span>
                    </div>
                    <div class="flex justify-between text-amber-800 font-bold">
                        <span>Money Transfer / Cash Payout:</span>
                        <span class="font-serif text-base" x-text="'₹' + cashVal.toLocaleString('en-IN')"></span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Settlement Mode *</label>
                        <select name="exchange_type" x-model="exchangeType" required class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white font-semibold">
                            <option value="exchange_jewellery">Exchange for New Jewellery</option>
                            <option value="cash_payout">Transfer Money / Cash Payout</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Final Status *</label>
                        <select name="status" x-model="status" required class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white font-semibold">
                            <option value="verified_at_store">Verified at Store</option>
                            <option value="exchanged">Exchanged for Jewellery</option>
                            <option value="completed">Money Transferred / Bought</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-stone-700 mb-1">Physical Checkup / Transfer Reference Note</label>
                    <input type="text" name="admin_notes" x-model="adminNotes" placeholder="e.g. XRF Touch 88.5% verified, UPI UTR #123456 transferred" class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-[#FAF7F2]">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="inspectOpen = false" class="px-4 py-2.5 rounded-xl bg-stone-100 text-stone-700 font-semibold">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold uppercase tracking-wider shadow">
                        Save Checkup &amp; Complete
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection