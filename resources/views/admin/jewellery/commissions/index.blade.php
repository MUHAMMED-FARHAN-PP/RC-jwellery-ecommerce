@extends('layouts.admin')

@section('title', 'Collaborator Commissions & Payouts')
@section('page_title', 'Super Admin Commission Management')

@section('content')
<div class="space-y-6">

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-[#E8DFD1] shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Collab Jewellery Sales</div>
            <div class="font-serif text-2xl font-bold text-[#003829] mt-1">₹{{ number_format($stats['total_sales_gross']) }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#E8DFD1] shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Collab Old Gold Bought</div>
            <div class="font-serif text-2xl font-bold text-amber-700 mt-1">₹{{ number_format($stats['total_old_gold_gross']) }}</div>
        </div>
        <div class="bg-[#002d21] text-white rounded-2xl p-5 border border-[#0a5440] shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wider text-gold-300">Total Commission</div>
            <div class="font-serif text-2xl font-bold text-white mt-1">₹{{ number_format($stats['total_commission'], 2) }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-amber-200 shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Pending Settlement</div>
            <div class="font-serif text-2xl font-bold text-amber-800 mt-1">₹{{ number_format($stats['pending_commission'], 2) }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-emerald-200 shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Paid Commissions</div>
            <div class="font-serif text-2xl font-bold text-emerald-800 mt-1">₹{{ number_format($stats['paid_commission'], 2) }}</div>
        </div>
    </div>

    <!-- Default Commission Rate + Partner Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-[#E8DFD1] shadow-sm space-y-4">
            <h4 class="font-serif font-bold text-lg text-stone-900 border-b border-[#E8DFD1] pb-2">Default Commission Rate</h4>
            <form action="{{ route('admin.commissions.settings') }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Default Collaborator Commission (%)</label>
                    <input type="number" step="0.1" min="0" max="50" name="default_collaborator_commission_percent" value="{{ $defaultCommission }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-[#FAF7F2] font-bold text-stone-900">
                    <span class="text-[10px] text-stone-500 mt-1 block">Pre-filled when onboarding new Kerala area collaborators.</span>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold uppercase tracking-wider transition">
                    Save Commission Rate
                </button>
            </form>
        </div>

        <div class="lg:col-span-8 bg-white rounded-2xl border border-[#E8DFD1] shadow-sm overflow-hidden">
            <div class="p-4 bg-[#FAF7F2] border-b border-[#E8DFD1]">
                <h4 class="font-serif font-bold text-lg text-stone-900">Partner-Wise Commission Summary</h4>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F5EFEB] text-stone-700 uppercase text-[10px] border-b border-[#E8DFD1]">
                        <tr>
                            <th class="py-3 px-4">Collaborator &amp; Area</th>
                            <th class="py-3 px-4 text-center">Rate</th>
                            <th class="py-3 px-4 text-right">Gross Volume</th>
                            <th class="py-3 px-4 text-right">Commission</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8DFD1]">
                        @forelse($collaborators as $c)
                            <tr class="hover:bg-[#FAF7F2]">
                                <td class="py-3 px-4">
                                    <div class="font-bold text-stone-900">{{ $c->shop_name }}</div>
                                    <div class="text-[10px] text-stone-500">{{ $c->area?->name }}, {{ $c->area?->district }}</div>
                                </td>
                                <td class="py-3 px-4 text-center font-semibold">{{ number_format($c->commission_percent, 2) }}%</td>
                                <td class="py-3 px-4 text-right font-mono">₹{{ number_format((float) ($c->total_gross_sum ?? 0), 2) }}</td>
                                <td class="py-3 px-4 text-right font-bold text-[#003829]">₹{{ number_format((float) ($c->total_commission_sum ?? 0), 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-stone-500">No collaborators found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Commission Transactions Ledger -->
    <div class="bg-white rounded-2xl border border-[#E8DFD1] shadow-sm overflow-hidden">
        <div class="p-5 bg-[#FAF7F2] border-b border-[#E8DFD1] flex flex-wrap items-center justify-between gap-3">
            <h4 class="font-serif font-bold text-lg text-stone-900">Commission Transactions Ledger</h4>
            <form method="GET" action="{{ route('admin.commissions.index') }}" class="flex flex-wrap items-center gap-2 text-xs">
                <select name="collaborator_id" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl border border-stone-300 bg-white">
                    <option value="">All Collaborators</option>
                    @foreach($collaborators as $c)
                        <option value="{{ $c->id }}" {{ request('collaborator_id') == $c->id ? 'selected' : '' }}>{{ $c->shop_name }} ({{ $c->area?->name }})</option>
                    @endforeach
                </select>
                <select name="transaction_type" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl border border-stone-300 bg-white">
                    <option value="">All Types</option>
                    <option value="jewellery_sale" {{ request('transaction_type') === 'jewellery_sale' ? 'selected' : '' }}>Jewellery Sale</option>
                    <option value="old_gold_buy" {{ request('transaction_type') === 'old_gold_buy' ? 'selected' : '' }}>Old Gold Buy</option>
                </select>
                <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl border border-stone-300 bg-white">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5EFEB] text-stone-700 uppercase text-[10px] border-b border-[#E8DFD1]">
                    <tr>
                        <th class="py-3 px-4">Reference</th>
                        <th class="py-3 px-4">Collaborator &amp; Area</th>
                        <th class="py-3 px-4">Type</th>
                        <th class="py-3 px-4 text-right">Gross Amount</th>
                        <th class="py-3 px-4 text-center">Comm %</th>
                        <th class="py-3 px-4 text-right">Commission</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8DFD1]">
                    @forelse($commissions as $comm)
                        <tr class="hover:bg-[#FAF7F2]">
                            <td class="py-3 px-4 font-mono font-bold text-stone-900">
                                {{ $comm->reference_number }}
                                <div class="text-[10px] text-stone-400 font-sans font-normal">{{ $comm->created_at->format('d M Y') }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-stone-900">{{ $comm->collaborator?->shop_name }}</div>
                                <div class="text-[10px] text-stone-500">{{ $comm->area?->name }}, {{ $comm->area?->district }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $comm->transaction_type === 'jewellery_sale' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $comm->transaction_type === 'jewellery_sale' ? 'Jewellery Sale' : 'Old Gold Buy' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-mono">₹{{ number_format($comm->gross_amount, 2) }}</td>
                            <td class="py-3 px-4 text-center font-semibold">{{ number_format($comm->commission_percent, 2) }}%</td>
                            <td class="py-3 px-4 text-right font-bold text-[#003829]">₹{{ number_format($comm->commission_amount, 2) }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $comm->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $comm->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                @if($comm->status !== 'paid')
                                    <form action="{{ route('admin.commissions.mark_paid', $comm) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 rounded-lg bg-[#003829] hover:bg-[#00563f] text-white font-bold text-[11px] transition">
                                            Mark Paid
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[10px] text-stone-400">Paid {{ $comm->paid_at?->format('d M') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-stone-500">
                                No commission records yet. Commissions are generated automatically when orders or old gold exchanges are placed through area collaborators.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-[#E8DFD1]">
            {{ $commissions->links() }}
        </div>
    </div>
</div>
@endsection
