@extends('layouts.admin')

@section('title', '24K Cash Cutting Bullion Bookings')
@section('page_title', '24K Cash Cutting Scheme Management')

@section('content')
<div class="space-y-6">

    <!-- Top Action / Title Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif font-bold text-xl text-stone-900">24K Bullion Cash Cutting Bookings</h3>
            <p class="text-xs text-stone-500">Manage wholesale spot bullion bookings, verify real UPI bank transfers, and settle deliveries.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('jewellery.cash_cutting.index') }}" target="_blank" class="px-4 py-2 bg-emerald_theme-700 hover:bg-emerald_theme-800 text-white font-bold rounded-xl text-xs transition shadow flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                <span>Customer Spot Portal</span>
            </a>
        </div>
    </div>

    <!-- Rate Updater Box & Quick Statistics Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        <!-- 24K Cash Cut Rate Setting Form (5 cols) -->
        <div class="lg:col-span-5 bg-gradient-to-br from-emerald_theme-900 to-emerald_theme-800 rounded-3xl p-6 text-white shadow-lg space-y-4">
            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-gold-400 text-emerald_theme-950 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-gauge-high"></i>
                    </span>
                    <h4 class="font-serif font-bold text-base text-white">Daily 24K Cash Cut Bhav</h4>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-white/20 text-gold-300 text-[10px] font-bold uppercase">
                    Admin Controlled
                </span>
            </div>

            <div class="grid grid-cols-3 gap-2.5 text-xs">
                <div class="bg-black/20 p-3 rounded-2xl border border-white/10">
                    <div class="text-[10px] text-stone-300 uppercase">24K Board Rate</div>
                    <div class="text-base font-bold text-stone-200 line-through">₹{{ number_format($boardRate24k) }}</div>
                </div>
                <div class="bg-black/20 p-3 rounded-2xl border border-white/10">
                    <div class="text-[10px] text-gold-300 uppercase font-semibold">Buy Rate (Cash Cut)</div>
                    <div class="text-lg font-black text-gold-300">₹{{ number_format($cashCutRate24k) }}</div>
                </div>
                <div class="bg-black/20 p-3 rounded-2xl border border-emerald-400/30">
                    <div class="text-[10px] text-emerald-300 uppercase font-semibold">Customer Sell Rate</div>
                    <div class="text-lg font-black text-emerald-300">₹{{ number_format($cashCutSellRate24k) }}</div>
                </div>
            </div>

            <form action="{{ route('admin.cash_cutting.rate') }}" method="POST" class="space-y-3 pt-1">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-stone-200 mb-1">24K Spot Buy Rate (₹ / gram)</label>
                        <input type="number" step="1" min="1" name="cash_cutting_rate" value="{{ $cashCutRate24k }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white text-stone-900 font-bold text-sm focus:ring-2 focus:ring-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-emerald-200 mb-1">Customer Digital Gold Sell Rate (₹ / g)</label>
                        <input type="number" step="1" min="1" name="cash_cutting_sell_rate" value="{{ $cashCutSellRate24k }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white text-stone-900 font-bold text-sm focus:ring-2 focus:ring-emerald-400 focus:outline-none">
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="text-[11px] text-emerald-200 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Buy discount: ₹{{ number_format(max(0, $boardRate24k - $cashCutRate24k)) }}/g • Spread: ₹{{ number_format(max(0, $cashCutRate24k - $cashCutSellRate24k)) }}/g</span>
                    </div>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gold-500 hover:bg-gold-400 text-emerald_theme-950 font-bold text-xs uppercase tracking-wider transition shadow whitespace-nowrap">
                        Update Bhav
                    </button>
                </div>
            </form>
        </div>

        <!-- 3 Stats Cards (7 cols) -->
        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-stone-400 uppercase tracking-wider block mb-2">Total Bullion Bookings</span>
                    <div class="text-2xl font-serif font-bold text-stone-900">{{ number_format($stats['total_bookings']) }}</div>
                </div>
                <div class="text-[11px] text-stone-500 mt-2">Locked spot orders</div>
            </div>

            <div class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-stone-400 uppercase tracking-wider block mb-2">Weight Booked</span>
                    <div class="text-2xl font-serif font-bold text-emerald_theme-800">{{ number_format($stats['total_weight_booked'], 2) }} <span class="text-sm font-normal text-stone-600">g</span></div>
                </div>
                <div class="text-[11px] text-stone-500 mt-2">24K 999 Bullion</div>
            </div>

            <div class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-stone-400 uppercase tracking-wider block mb-2">Total Cash Value</span>
                    <div class="text-2xl font-serif font-bold text-gold-700">₹{{ number_format($stats['total_cash_value']) }}</div>
                </div>
                <div class="text-[11px] text-stone-500 mt-2">Gross spot turnover</div>
            </div>
        </div>

    </div>

    <!-- Cash-Receiving Bank Account & UPI QR Code Configuration -->
    <div class="bg-white rounded-3xl p-6 border border-stone-200 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 mb-5 border-b border-stone-100">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-emerald_theme-700 text-white flex items-center justify-center text-sm shadow-sm">
                    <i class="fa-solid fa-building-columns"></i>
                </span>
                <div>
                    <h4 class="font-serif font-bold text-base text-stone-900">Cash-Receiving Bank Account &amp; UPI QR Code</h4>
                    <p class="text-[11px] text-stone-500">Shown to customers on the Cash Cutting portal for real UPI / Bank transfers. Verify received UTRs below before approving purchases.</p>
                </div>
            </div>
            @if(($stats['pending_upi_verifications'] ?? 0) > 0)
                <a href="{{ route('admin.cash_cutting.index', ['status' => 'pending_verification']) }}" class="px-3 py-1.5 rounded-full bg-amber-100 text-amber-900 border border-amber-300 text-xs font-bold animate-pulse">
                    <i class="fa-solid fa-bell mr-1"></i> {{ $stats['pending_upi_verifications'] }} Pending UPI Verification(s)
                </a>
            @endif
        </div>

        <form action="{{ route('admin.cash_cutting.bank_settings') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start text-xs">
            @csrf
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Account Holder Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="account_holder" value="{{ old('account_holder', $bankSettings['account_holder']) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Bank Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $bankSettings['bank_name']) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Account Number <span class="text-rose-500">*</span></label>
                    <input type="text" name="account_number" value="{{ old('account_number', $bankSettings['account_number']) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 font-mono focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">IFSC Code <span class="text-rose-500">*</span></label>
                    <input type="text" name="ifsc_code" value="{{ old('ifsc_code', $bankSettings['ifsc_code']) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 font-mono uppercase focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Receiving UPI ID (VPA) <span class="text-rose-500">*</span></label>
                    <input type="text" name="upi_id" value="{{ old('upi_id', $bankSettings['upi_id']) }}" required placeholder="e.g. rcjewellery@okhdfcbank" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 font-mono focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Upload Custom UPI QR Image (Optional)</label>
                    <input type="file" name="upi_qr" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs">
                </div>

                <div class="sm:col-span-2 pt-1">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald_theme-700 hover:bg-emerald_theme-800 text-white font-bold text-xs shadow transition inline-flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Save Bank Account &amp; QR Code</span>
                    </button>
                </div>
            </div>

            <!-- Live QR Preview -->
            <div class="lg:col-span-4 bg-stone-50 rounded-2xl p-4 border border-stone-200 flex flex-col items-center justify-center text-center">
                @if(!empty($bankSettings['upi_qr']) && file_exists(public_path($bankSettings['upi_qr'])))
                    <img src="{{ asset($bankSettings['upi_qr']) }}" alt="Uploaded Store UPI QR" class="w-36 h-36 object-contain rounded-xl border border-stone-200 bg-white p-1.5 shadow-sm">
                    <span class="text-[11px] font-bold text-emerald_theme-800 mt-2">Custom Uploaded QR Active</span>
                @else
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode('upi://pay?pa=' . $bankSettings['upi_id'] . '&pn=' . $bankSettings['account_holder'] . '&cu=INR') }}" alt="Auto-Generated UPI QR" class="w-36 h-36 object-contain rounded-xl border border-stone-200 bg-white p-1.5 shadow-sm">
                    <span class="text-[11px] font-bold text-stone-700 mt-2">Auto-Generated QR for {{ $bankSettings['upi_id'] }}</span>
                @endif
                <span class="text-[10px] text-stone-500 mt-0.5">{{ $bankSettings['bank_name'] }} • {{ $bankSettings['account_number'] }}</span>
            </div>
        </form>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm">
        <form method="GET" action="{{ route('admin.cash_cutting.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs">
            <div class="sm:col-span-7">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-stone-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Booking No, Customer Name, Mobile, or PAN..." class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
            </div>

            <div class="sm:col-span-3">
                <select name="status" class="w-full py-2.5 px-3 rounded-xl border border-stone-200 text-xs focus:ring-1 focus:ring-emerald_theme-600">
                    <option value="">All Booking Statuses</option>
                    <option value="pending_verification" {{ request('status') === 'pending_verification' ? 'selected' : '' }}>Pending UPI Verification</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed (Pending Delivery)</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed / Delivered</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="w-full py-2.5 px-4 bg-stone-900 hover:bg-stone-800 text-white font-bold rounded-xl text-xs transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.cash_cutting.index') }}" class="py-2.5 px-3 bg-stone-100 hover:bg-stone-200 text-stone-600 rounded-xl text-xs font-semibold flex items-center justify-center">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-stone-50 border-b border-stone-200 text-stone-400 uppercase text-[10px] tracking-wider font-semibold">
                    <tr>
                        <th class="py-3.5 px-5">Booking No</th>
                        <th class="py-3.5 px-4">Type</th>
                        <th class="py-3.5 px-4">Customer Details & PAN</th>
                        <th class="py-3.5 px-4">Bullion Weight</th>
                        <th class="py-3.5 px-4">Cash Cut Bhav</th>
                        <th class="py-3.5 px-4">Total Amount</th>
                        <th class="py-3.5 px-4">P&amp;L</th>
                        <th class="py-3.5 px-4">Payment &amp; UTR</th>
                        <th class="py-3.5 px-4">Delivery Mode</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    @forelse($bookings as $b)
                        <tr class="hover:bg-stone-50/60 transition {{ $b->booking_status === 'pending_verification' ? 'bg-amber-50/40' : '' }}">
                            <td class="py-3.5 px-5 font-mono font-bold text-stone-900">
                                <a href="{{ route('jewellery.cash_cutting.voucher', $b->booking_number) }}" target="_blank" class="text-emerald_theme-800 hover:underline">
                                    {{ $b->booking_number }}
                                </a>
                                <div class="text-[10px] text-stone-400 font-sans font-normal">
                                    {{ $b->created_at->format('d M Y, h:i A') }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($b->isSell())
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-900 border border-amber-300">
                                        SELL
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-900 border border-emerald-300">
                                        BUY
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-stone-900">{{ $b->customer_name }}</div>
                                <div class="text-[11px] text-stone-500"><i class="fa-solid fa-phone text-stone-400 mr-1"></i>{{ $b->customer_mobile }}</div>
                                <div class="text-[10px] text-emerald_theme-800 font-mono font-semibold">PAN: {{ $b->customer_pan }}</div>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-stone-900 text-sm">
                                {{ number_format($b->gold_weight_grams, 2) }} g
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-emerald_theme-900">₹{{ number_format($b->isSell() ? ($b->payout_rate_24k ?? $b->cash_cut_rate_24k) : $b->cash_cut_rate_24k) }}/g</div>
                                @if(!$b->isSell())
                                    <div class="text-[10px] text-stone-400 line-through">₹{{ number_format($b->board_rate_24k) }}/g</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-serif font-black text-stone-900 text-sm">
                                ₹{{ number_format($b->net_payable_amount) }}
                                @if(!$b->isSell())
                                    <div class="text-[10px] text-emerald-600 font-sans font-bold">Saved ₹{{ number_format($b->total_discount) }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                @if($b->isSell())
                                    <span class="font-bold {{ $b->profit_loss_amount >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $b->profit_loss_amount >= 0 ? '+₹' : '-₹' }}{{ number_format(abs($b->profit_loss_amount)) }}
                                    </span>
                                    <div class="text-[10px] text-stone-400">({{ $b->profit_loss_percent }}%)</div>
                                @else
                                    <span class="text-stone-400">—</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-mono text-[11px]">
                                <div class="uppercase font-bold text-stone-800">{{ $b->payment_method }}</div>
                                @if($b->upi_transaction_id)
                                    <div class="text-[10px] text-emerald_theme-800 font-bold">UTR: {{ $b->upi_transaction_id }}</div>
                                @endif
                                <div>Adv: ₹{{ number_format($b->advance_paid) }}</div>
                                <div class="text-rose-600 font-bold">Bal: ₹{{ number_format($b->balance_due) }}</div>
                            </td>
                            <td class="py-3.5 px-4 capitalize text-[11px] font-medium text-stone-700">
                                {{ str_replace('_', ' ', $b->delivery_preference) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $b->booking_status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($b->booking_status === 'confirmed' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($b->booking_status === 'pending_verification' ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-rose-100 text-rose-800')) }}">
                                    {{ str_replace('_', ' ', $b->booking_status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ \App\Services\WhatsAppNotificationService::customerPaymentQrUrl($b->customer_mobile, $b->customer_name, $b->booking_number, (float) $b->net_payable_amount, '24K Cash Cutting') }}" target="_blank" rel="noopener" class="px-2.5 py-1.5 rounded-lg bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-[10px] inline-flex items-center gap-1 whitespace-nowrap" title="Message Customer on WhatsApp">
                                        <i class="fa-brands fa-whatsapp"></i> WhatsApp
                                    </a>
                                    <a href="{{ route('jewellery.cash_cutting.voucher', $b->booking_number) }}" target="_blank" class="p-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700" title="Print Slip">
                                        <i class="fa-solid fa-print"></i>
                                    </a>

                                    @if($b->payment_status === 'pending_verification')
                                        <form action="{{ route('admin.cash_cutting.verify_upi', $b->id) }}" method="POST" onsubmit="return confirm('Confirm you received ₹{{ number_format($b->net_payable_amount) }} for UTR {{ $b->upi_transaction_id }} in your bank account?');">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] whitespace-nowrap" title="Verify UPI Payment Received">
                                                <i class="fa-solid fa-check-double mr-1"></i> Verify Paid
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.cash_cutting.reject_upi', $b->id) }}" method="POST" onsubmit="return confirm('Reject this UPI payment as NOT received and cancel booking?');">
                                            @csrf
                                            <button type="submit" class="p-1.5 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-700 font-bold text-[10px]" title="Reject / Not Received">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </form>
                                    @elseif($b->booking_status === 'confirmed')
                                        <form action="{{ route('admin.cash_cutting.status', $b->id) }}" method="POST" onsubmit="return confirm('Mark this 24K bullion booking as Completed/Delivered?');">
                                            @csrf
                                            <input type="hidden" name="booking_status" value="completed">
                                            <button type="submit" class="p-1.5 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-800 font-bold" title="Mark Completed / Delivered">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="py-10 text-center text-stone-400">
                                No 24K Cash Cutting spot bookings found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="p-4 border-t border-stone-200 bg-stone-50">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
