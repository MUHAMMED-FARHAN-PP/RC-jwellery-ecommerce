@extends('layouts.jewellery')

@section('title', '24K Bullion Cash Voucher #' . $booking->booking_number . ' - RC Jewellery')

@section('content')
<div class="py-10 bg-[#FAF7F2] min-h-screen text-[#00281e]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">

        <!-- Action bar -->
        <div class="flex items-center justify-between mb-6 print:hidden">
            <a href="{{ route('jewellery.cash_cutting.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#004734] hover:text-[#00563f] transition">
                <i class="fa-solid fa-arrow-left"></i> Back to 24K Cash Cutting Portal
            </a>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ \App\Services\WhatsAppNotificationService::adminCashCuttingAlertUrl($booking) }}" target="_blank" rel="noopener" class="px-5 py-2.5 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-xs shadow transition inline-flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-sm"></i> Send Details to Admin WhatsApp
                </a>
                <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-stone-950 font-bold text-xs shadow transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-print"></i> Print Spot Booking Voucher
                </button>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-[#004734] border border-emerald-500/50 text-emerald-100 text-xs font-medium flex items-start gap-3 shadow-lg print:hidden">
                <i class="fa-solid fa-circle-check text-base text-gold-400 mt-0.5"></i>
                <div class="flex-1">
                    <div class="font-bold text-sm text-white">Rate Successfully Locked!</div>
                    <div>{{ session('success') }}</div>
                </div>
            </div>
        @endif

        @include('partials.auto-whatsapp')

        <!-- Printable Voucher Card (Pearl Cream Card with Emerald Header) -->
        <div class="bg-[#FFFDF9] rounded-3xl border border-[#E8DFD1] shadow-2xl overflow-hidden print:shadow-none print:border-none print:rounded-none">
            
            <!-- Emerald Brand Header -->
            <div class="bg-gradient-to-r from-[#00241b] via-[#004734] to-[#00241b] p-8 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-6 border-b border-gold-500/30">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="w-8 h-8 rounded-lg bg-gold-400 text-emerald_theme-950 font-serif font-black flex items-center justify-center text-sm shadow">RC</span>
                        <span class="font-serif font-bold text-xl tracking-tight text-white">RC JEWELLERY</span>
                    </div>
                    <p class="text-xs text-stone-300">Wholesale Bullion Desk & Pure Gold Vaults</p>
                    <p class="text-[11px] text-stone-400">GSTIN: 33AAAAA0000A1Z5 | BIS Hallmark License: HM-999-RC</p>
                </div>

                <div class="text-left sm:text-right bg-[#001c15]/80 backdrop-blur-md rounded-2xl p-4 border border-gold-500/30">
                    <div class="text-[10px] text-gold-300 uppercase tracking-widest font-bold">
                        {{ $booking->isSell() ? '24K Spot Liquidation Slip (Sell)' : '24K Spot Booking Slip (Buy)' }}
                    </div>
                    <div class="font-mono text-xl font-black text-white mt-0.5">{{ $booking->booking_number }}</div>
                    <div class="text-[11px] text-stone-300 mt-1">Date: {{ $booking->created_at->format('d M Y, h:i A') }}</div>
                </div>
            </div>

            <!-- Customer & Order Meta -->
            <div class="p-8 border-b border-[#E8DFD1] grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs text-[#00281e]">
                <div>
                    <span class="text-[#00563f] font-bold uppercase text-[10px] tracking-wider block mb-2">Customer Information</span>
                    <div class="space-y-1.5">
                        <div class="font-bold text-sm text-[#00281e]">{{ $booking->customer_name }}</div>
                        <div class="text-[#4a5f54]"><i class="fa-solid fa-phone text-[#00563f] mr-1.5"></i> {{ $booking->customer_mobile }}</div>
                        <div class="text-[#4a5f54]"><i class="fa-solid fa-id-card text-[#00563f] mr-1.5"></i> PAN: <strong class="font-mono text-[#00281e]">{{ $booking->customer_pan }}</strong></div>
                        @if($booking->address)
                            <div class="text-[#4a5f54]"><i class="fa-solid fa-location-dot text-[#00563f] mr-1.5"></i> {{ $booking->address }}</div>
                        @endif
                    </div>
                </div>

                <div>
                    <span class="text-[#00563f] font-bold uppercase text-[10px] tracking-wider block mb-2">Booking Status & Settlement</span>
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-2">
                            <span class="text-[#556960]">Trade Type:</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $booking->isSell() ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-emerald-100 text-emerald_theme-800 border border-emerald-300' }}">
                                {{ $booking->isSell() ? 'SELL (Gold to Cash)' : 'BUY (Cash to Gold)' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[#556960]">Status:</span>
                            @if($booking->booking_status === 'pending_verification')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-800 border border-amber-300">
                                    Pending UPI Verification
                                </span>
                            @elseif($booking->booking_status === 'cancelled')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-rose-100 text-rose-800 border border-rose-300">
                                    Cancelled / Rejected
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    {{ $booking->booking_status }} (Purchased)
                                </span>
                            @endif
                        </div>
                        <div class="text-[#4a5f54]">Settlement Mode: <strong class="uppercase text-[#00281e]">{{ $booking->payment_method }}</strong>
                            @if($booking->payment_status === 'paid')
                                <span class="ml-1 px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[10px] border border-emerald-300">PAID &amp; VERIFIED</span>
                            @elseif($booking->payment_status === 'pending_verification')
                                <span class="ml-1 px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-bold text-[10px] border border-amber-300">AWAITING BANK CHECK</span>
                            @elseif($booking->payment_status === 'rejected')
                                <span class="ml-1 px-2 py-0.5 rounded bg-rose-100 text-rose-800 font-bold text-[10px] border border-rose-300">REJECTED</span>
                            @endif
                        </div>
                        @if($booking->upi_transaction_id)
                            <div class="text-[#4a5f54]">UPI UTR / Ref: <strong class="font-mono text-[#00563f]">{{ $booking->upi_transaction_id }}</strong></div>
                        @endif
                        <div class="text-[#4a5f54]">Delivery / Custody: <strong class="capitalize text-[#00281e]">{{ str_replace('_', ' ', $booking->delivery_preference) }}</strong></div>
                    </div>
                </div>
            </div>

            <!-- Bullion Details Table -->
            <div class="p-8">
                <div class="overflow-x-auto rounded-2xl border border-[#E8DFD1]">
                    <table class="w-full text-xs">
                        <thead class="bg-[#F5EFEB] text-[#004734] uppercase text-[10px] tracking-wider border-b border-[#E8DFD1]">
                            <tr>
                                <th class="py-3 px-4 text-left font-semibold">Description</th>
                                <th class="py-3 px-4 text-center font-semibold">Purity</th>
                                <th class="py-3 px-4 text-right font-semibold">Gold Weight</th>
                                <th class="py-3 px-4 text-right font-semibold">Kerala Pavan Equiv.</th>
                                <th class="py-3 px-4 text-right font-semibold">Spot Bhav /g</th>
                                <th class="py-3 px-4 text-right font-semibold">{{ $booking->isSell() ? 'Total Cash Payout' : 'Total Cash Settlement' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E8DFD1] text-[#00281e]">
                            <tr>
                                <td class="py-4 px-4">
                                    <div class="font-bold text-[#00281e] text-sm">24K Pure Gold Bullion</div>
                                    <div class="text-[11px] text-[#556960]">
                                        {{ $booking->isSell() ? 'Minted Bar / Coin Meltdown & Liquidation' : 'Minted Investment Bar / Coin with Assay Certificate' }}
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded bg-emerald-100 text-[#00563f] font-bold text-[11px] border border-emerald-200">
                                        999 Pure
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right font-bold text-[#00281e] text-sm">
                                    {{ number_format($booking->gold_weight_grams, 3) }} g
                                </td>
                                <td class="py-4 px-4 text-right text-[#556960] font-medium">
                                    ~{{ number_format($booking->gold_weight_grams / 8, 2) }} Pavan
                                </td>
                                <td class="py-4 px-4 text-right font-bold text-[#00563f] text-sm">
                                    ₹{{ number_format($booking->isSell() ? ($booking->payout_rate_24k ?? $booking->cash_cut_rate_24k) : $booking->cash_cut_rate_24k) }}
                                </td>
                                <td class="py-4 px-4 text-right font-black text-[#00563f] text-base">
                                    ₹{{ number_format($booking->net_payable_amount) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Financial Calculation Breakdown & P&L Statement -->
                <div class="mt-6 pt-6 border-t border-[#E8DFD1] grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                    <div class="space-y-2 text-xs text-[#00281e] bg-[#FAF7F2] p-4 rounded-2xl border border-[#E8DFD1]">
                        <div class="font-bold text-[#00563f] flex items-center gap-1.5 mb-1">
                            <i class="fa-solid fa-shield-halved text-gold-500"></i> Bullion Settlement Specification
                        </div>
                        <div>Spot Rate Locked: <strong class="text-[#00281e]">₹{{ number_format($booking->isSell() ? ($booking->payout_rate_24k ?? $booking->cash_cut_rate_24k) : $booking->cash_cut_rate_24k) }} / gram</strong></div>
                        <div>24K Pure Gold Quantity: <strong class="text-[#00563f] text-sm">{{ number_format($booking->gold_weight_grams, 3) }} Grams</strong></div>
                        <div class="text-[11px] text-[#556960] pt-1">Making & Wastage Charges: <strong class="text-emerald-700">₹0 (Zero / Nil on 24K Bullion)</strong></div>

                        @if(isset($pnl))
                            <div class="pt-2 border-t border-black/10 mt-2">
                                <div class="font-bold text-xs {{ $pnl['is_profit'] ? 'text-emerald-800' : 'text-rose-800' }}">
                                    P&L Analysis ({{ ucfirst($pnl['type']) }}):
                                    <span>{{ $pnl['is_profit'] ? '+₹' : '-₹' }}{{ number_format(abs($pnl['pnl_amount'])) }} ({{ $pnl['is_profit'] ? '+' : '' }}{{ number_format($pnl['pnl_percent'], 2) }}%)</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-2 text-xs text-[#4a5f54]">
                        <div class="flex justify-between py-1.5 border-b-2 border-[#E8DFD1] font-bold text-sm text-[#00281e]">
                            <span>{{ $booking->isSell() ? 'Total Cash Payout:' : 'Total Cash Amount:' }}</span>
                            <span class="text-[#00563f] text-base font-serif">₹{{ number_format($booking->net_payable_amount) }}</span>
                        </div>
                        <div class="flex justify-between py-1 text-[#556960]">
                            <span>Advance Deposited:</span>
                            <span class="font-mono text-[#00281e]">₹{{ number_format($booking->advance_paid) }}</span>
                        </div>
                        <div class="flex justify-between py-1.5 bg-[#E8F3EE] p-2.5 rounded-xl font-bold text-[#00281e] text-sm border border-emerald-200">
                            <span>Balance at Settlement:</span>
                            <span class="text-[#00563f] font-mono">₹{{ number_format($booking->balance_due) }}</span>
                        </div>
                    </div>
                </div>

                @if($booking->notes)
                    <div class="mt-6 p-3.5 bg-[#FAF7F2] rounded-xl text-xs text-[#4a5f54] border border-[#E8DFD1]">
                        <strong class="text-[#00563f]">Special Notes:</strong> {{ $booking->notes }}
                    </div>
                @endif

                <!-- Terms and Signatures -->
                <div class="mt-8 pt-6 border-t border-[#E8DFD1] grid grid-cols-1 sm:grid-cols-2 gap-8 text-[11px] text-[#556960]">
                    <div>
                        <div class="font-bold text-[#00281e] uppercase mb-1">Bullion Terms & Verification</div>
                        <ul class="list-disc pl-4 space-y-1">
                            <li>All bullion items are 999 certified fine gold with assay testing report.</li>
                            <li>Customer must present this original voucher along with Govt ID / PAN card.</li>
                            <li>The spot cash cutting rate is legally guaranteed for 24 hours from voucher generation.</li>
                        </ul>
                    </div>

                    <div class="flex flex-col justify-end items-end text-right">
                        <div class="w-48 border-b border-[#004734] mb-1"></div>
                        <div class="font-bold text-[#00281e] text-xs">For RC JEWELLERY</div>
                        <div class="text-[10px] text-[#556960]">Authorized Bullion Officer Signature</div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>
@endsection
