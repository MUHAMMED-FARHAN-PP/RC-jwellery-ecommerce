@extends('layouts.admin')

@section('title', 'Gold Investment Scheme Accounts')
@section('page_title', 'Swarna Nidhi Investment Scheme Management')

@section('content')
<div class="space-y-6">

    <!-- Top Action / Title Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif font-bold text-xl text-stone-900">Customer Investment Accounts</h3>
            <p class="text-xs text-stone-500">Manage 11+1 monthly gold savings accounts, customer KYC (Aadhaar & Nominee), initial deposit verification, and installment ledgers.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('jewellery.scheme.index') }}" target="_blank" class="px-4 py-2 bg-emerald_theme-700 hover:bg-emerald_theme-800 text-white font-bold rounded-xl text-xs transition shadow flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                <span>Customer Enrolment Portal</span>
            </a>
        </div>
    </div>

    <!-- Summary Statistics Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Total Accounts</span>
                <span class="w-8 h-8 rounded-xl bg-stone-100 text-stone-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-users"></i>
                </span>
            </div>
            <div class="text-2xl font-serif font-bold text-stone-900">{{ number_format($stats['total_accounts']) }}</div>
            <div class="text-[11px] text-stone-500 mt-1">Enrolled customers</div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Active Plans</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
            </div>
            <div class="text-2xl font-serif font-bold text-emerald_theme-800">{{ number_format($stats['active_accounts']) }}</div>
            <div class="text-[11px] text-emerald-600 mt-1">Currently paying</div>
        </div>

        <!-- Pending Verifications Stat Card -->
        <div class="bg-white rounded-3xl p-5 border {{ $stats['pending_verifications'] > 0 ? 'border-amber-300 ring-2 ring-amber-200/50 bg-amber-50/20' : 'border-stone-200' }} shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-amber-700 uppercase tracking-wider">Verification Due</span>
                <span class="w-8 h-8 rounded-xl {{ $stats['pending_verifications'] > 0 ? 'bg-amber-500 text-white' : 'bg-stone-100 text-stone-500' }} flex items-center justify-center text-sm">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </span>
            </div>
            <div class="text-2xl font-serif font-bold {{ $stats['pending_verifications'] > 0 ? 'text-amber-800' : 'text-stone-900' }}">
                {{ number_format($stats['pending_verifications']) }}
            </div>
            <div class="text-[11px] text-amber-700 mt-1">Awaiting admin review</div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Total Deposited</span>
                <span class="w-8 h-8 rounded-xl bg-emerald_theme-100 text-emerald_theme-800 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                </span>
            </div>
            <div class="text-2xl font-serif font-bold text-emerald_theme-900">₹{{ number_format($stats['total_deposited']) }}</div>
            <div class="text-[11px] text-stone-500 mt-1">Verified installments</div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm col-span-2 md:col-span-1">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Accumulated Gold</span>
                <span class="w-8 h-8 rounded-xl bg-gold-100 text-gold-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-coins"></i>
                </span>
            </div>
            <div class="text-2xl font-serif font-bold text-gold-700">{{ number_format($stats['total_gold_grams'], 3) }} <span class="text-sm font-normal text-stone-600">g</span></div>
            <div class="text-[11px] text-stone-500 mt-1">22K Pure Fine Gold</div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm">
        <form method="GET" action="{{ route('admin.schemes.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs">
            <div class="sm:col-span-6 lg:col-span-7">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-stone-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Account No, Customer Name, Mobile, or Aadhaar..." class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
            </div>

            <div class="sm:col-span-4 lg:col-span-3">
                <select name="status" class="w-full py-2.5 px-3 rounded-xl border border-stone-200 text-xs focus:ring-1 focus:ring-emerald_theme-600 font-semibold">
                    <option value="">All Account Statuses</option>
                    <option value="pending_verification" {{ request('status') === 'pending_verification' ? 'selected' : '' }}>
                        ⚡ Pending Verification ({{ $stats['pending_verifications'] }})
                    </option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="matured" {{ request('status') === 'matured' ? 'selected' : '' }}>Matured (Eligible for Bonus)</option>
                    <option value="redeemed" {{ request('status') === 'redeemed' ? 'selected' : '' }}>Redeemed</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="w-full py-2.5 px-4 bg-stone-900 hover:bg-stone-800 text-white font-bold rounded-xl text-xs transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.schemes.index') }}" class="py-2.5 px-3 bg-stone-100 hover:bg-stone-200 text-stone-600 rounded-xl text-xs font-semibold flex items-center justify-center" title="Reset Filters">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Accounts Table -->
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-stone-50 border-b border-stone-200 text-stone-400 uppercase text-[10px] tracking-wider font-semibold">
                    <tr>
                        <th class="py-3.5 px-5">Account Number</th>
                        <th class="py-3.5 px-4">Customer Details & Aadhaar</th>
                        <th class="py-3.5 px-4">Nominee Details</th>
                        <th class="py-3.5 px-4">Bank Account</th>
                        <th class="py-3.5 px-4">Monthly Plan</th>
                        <th class="py-3.5 px-4">Paid / Total</th>
                        <th class="py-3.5 px-4">Gold Grams</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    @forelse($accounts as $acc)
                        <tr class="hover:bg-stone-50/60 transition {{ $acc->isPendingVerification() ? 'bg-amber-50/30' : '' }}">
                            <td class="py-3.5 px-5 font-mono font-bold text-stone-900">
                                <a href="{{ route('admin.schemes.show', $acc->id) }}" class="text-emerald_theme-800 hover:underline">
                                    {{ $acc->account_number }}
                                </a>
                                <div class="text-[10px] text-stone-400 font-sans font-normal">
                                    {{ \Carbon\Carbon::parse($acc->start_date)->format('d M Y') }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-stone-900">{{ $acc->customer_name }}</div>
                                <div class="text-[11px] text-stone-500"><i class="fa-solid fa-phone text-stone-400 mr-1"></i>{{ $acc->mobile_number }}</div>
                                <div class="text-[10px] text-emerald_theme-800 font-semibold mt-0.5">
                                    <i class="fa-solid fa-id-card mr-1 text-emerald_theme-600"></i>Aadhaar: {{ $acc->aadhaar_number }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-stone-800">{{ $acc->nominee_name }}</div>
                                <div class="text-[10px] text-stone-500">({{ $acc->nominee_relationship }})</div>
                                <div class="text-[10px] text-stone-500 font-mono">{{ $acc->nominee_id_card }}: {{ $acc->nominee_id_number }}</div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-[11px]">
                                <div class="font-semibold text-stone-900 font-sans">{{ $acc->bank_name }}</div>
                                <div class="text-stone-500">A/C: {{ substr($acc->bank_account_number, 0, 4) . '***' . substr($acc->bank_account_number, -4) }}</div>
                                <div class="text-emerald_theme-800 text-[10px]">IFSC: {{ $acc->bank_ifsc_code }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-emerald_theme-900 text-sm">₹{{ number_format($acc->monthly_amount) }}</div>
                                @if($acc->first_payment_method)
                                    <div class="text-[10px] text-stone-500 uppercase">{{ $acc->first_payment_method }} @if($acc->first_payment_reference) · {{ $acc->first_payment_reference }} @endif</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-semibold">
                                <span class="text-stone-900">{{ $acc->paid_installments_count }}</span> / {{ $acc->scheme->duration_months ?? 11 }}
                                <div class="w-16 bg-stone-200 h-1.5 rounded-full overflow-hidden mt-1">
                                    @php
                                        $prog = min(100, round(($acc->paid_installments_count / max(1, $acc->scheme->duration_months ?? 11)) * 100));
                                    @endphp
                                    <div class="bg-emerald_theme-700 h-full rounded-full" style="width: {{ $prog }}%"></div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-gold-700 text-sm">
                                {{ number_format($acc->total_gold_grams_accumulated, 3) }} g
                            </td>
                            <td class="py-3.5 px-4">
                                @if($acc->isPendingVerification())
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-900 border border-amber-300">
                                        Pending Review
                                    </span>
                                @elseif($acc->status === 'active')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">
                                        Active
                                    </span>
                                @elseif($acc->status === 'matured')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-800">
                                        Matured
                                    </span>
                                @elseif($acc->status === 'rejected')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-rose-100 text-rose-800">
                                        Rejected
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-stone-200 text-stone-700">
                                        {{ $acc->status }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                @if($acc->isPendingVerification())
                                    <a href="{{ route('admin.schemes.show', $acc->id) }}" class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs inline-flex items-center gap-1.5 shadow transition">
                                        <i class="fa-solid fa-user-check"></i>
                                        <span>Verify Amount</span>
                                    </a>
                                @else
                                    <a href="{{ route('admin.schemes.show', $acc->id) }}" class="px-3 py-1.5 rounded-lg bg-emerald_theme-50 hover:bg-emerald_theme-100 text-emerald_theme-800 font-bold text-xs inline-flex items-center gap-1.5 transition">
                                        <i class="fa-solid fa-receipt"></i>
                                        <span>Ledger / KYC</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-stone-400">
                                No investment scheme accounts match your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($accounts->hasPages())
            <div class="p-4 border-t border-stone-200 bg-stone-50">
                {{ $accounts->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
