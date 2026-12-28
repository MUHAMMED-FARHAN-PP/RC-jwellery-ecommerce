@extends('layouts.admin')

@section('title', 'Order #' . $order->order_number)
@section('page_title', 'Order #' . $order->order_number)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-stone-500 hover:text-stone-800">
            <i class="fa-solid fa-arrow-left mr-1"></i> Back to Orders
        </a>

        <!-- Status Update Form -->
        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="flex items-center gap-2">
            @csrf
            <span class="text-xs text-stone-500 font-semibold">Update Status:</span>
            <select name="order_status" class="text-xs px-3 py-1.5 border border-stone-300 rounded-xl bg-white font-bold focus:outline-none">
                <option value="pending" {{ $order->order_status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ $order->order_status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="crafting" {{ $order->order_status === 'crafting' ? 'selected' : '' }}>Crafting / Sizing</option>
                <option value="dispatched" {{ $order->order_status === 'dispatched' ? 'selected' : '' }}>Dispatched</option>
                <option value="delivered" {{ $order->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>

            <select name="payment_status" class="text-xs px-3 py-1.5 border border-stone-300 rounded-xl bg-white font-bold focus:outline-none">
                <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Payment: Pending</option>
                <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Payment: Paid</option>
                <option value="verified" {{ $order->payment_status === 'verified' ? 'selected' : '' }}>Payment: Verified</option>
                <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Payment: Failed</option>
            </select>

            <button type="submit" class="px-3.5 py-1.5 bg-stone-900 hover:bg-gold-600 hover:text-stone-950 text-white rounded-xl text-xs font-bold transition-colors">
                Save
            </button>

            <a href="{{ \App\Services\WhatsAppNotificationService::customerPaymentQrUrl($order->customer_phone, $order->customer_name, $order->order_number, (float) $order->grand_total, 'Jewellery Order', $order) }}" target="_blank" rel="noopener" class="px-3.5 py-1.5 bg-[#25D366] hover:bg-[#1ebe5d] text-white rounded-xl text-xs font-bold inline-flex items-center gap-1.5 transition-colors shadow-sm">
                <i class="fa-brands fa-whatsapp"></i>
                <span>WhatsApp</span>
            </a>
        </form>

        @if(!in_array($order->payment_status, ['paid', 'verified']))
            <form action="{{ route('admin.orders.confirm_payment', $order->id) }}" method="POST" class="flex items-center gap-2" onsubmit="return confirm('Verify payment received for Order #{{ $order->order_number }}?');">
                @csrf
                <input type="text" name="payment_reference" value="{{ $order->payment_reference }}" placeholder="UTR / Ref (Optional)" class="text-xs px-3 py-1.5 border border-stone-300 rounded-xl bg-white font-mono w-40">
                <button type="submit" class="px-4 py-1.5 bg-emerald_theme-700 hover:bg-emerald_theme-800 text-white rounded-xl text-xs font-bold inline-flex items-center gap-1.5 transition-colors shadow-sm">
                    <i class="fa-solid fa-check-double"></i>
                    <span>Verify Payment</span>
                </button>
            </form>
        @endif
    </div>

    <!-- Invoice Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-stone-200 shadow-sm space-y-6">
        <!-- Top Info -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-stone-200 gap-4">
            <div>
                <span class="font-serif text-2xl font-bold tracking-widest text-stone-950 uppercase">
                    {{ \App\Models\Setting::get('site_name', 'RC JEWELLERY') }}
                </span>
                <div class="text-[11px] text-stone-500">Official Tax Invoice & Authenticity Certificate</div>
            </div>
            <div class="sm:text-right text-xs">
                <div class="font-bold text-stone-900 text-sm">Order #{{ $order->order_number }}</div>
                <div class="text-stone-500">Seller / Shop: <strong class="text-[#00563f]">{{ $order->collaborator?->shop_name ?? 'Main Store' }}</strong></div>
                <div class="text-stone-500">Date: {{ $order->created_at->format('d M Y, h:i A') }}</div>
                <div class="mt-1">
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $order->status_badge }}">
                        {{ ucfirst($order->order_status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Customer & Payment -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs text-stone-600 pb-6 border-b border-stone-200">
            <div>
                <span class="font-bold text-stone-900 uppercase tracking-wider text-[11px] block mb-1">Customer & Delivery:</span>
                <div class="font-bold text-stone-900 text-sm">{{ $order->customer_name }}</div>
                <div>{{ $order->shipping_address }}</div>
                <div>{{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}</div>
                <div class="mt-1">Phone: <strong>{{ $order->customer_phone }}</strong></div>
                <div>Email: {{ $order->customer_email }}</div>
            </div>
            <div class="sm:text-right">
                <span class="font-bold text-stone-900 uppercase tracking-wider text-[11px] block mb-1">Payment &amp; Verification:</span>
                <div>Payment Method: <strong>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</strong></div>
                <div>
                    Payment Status:
                    <strong class="uppercase {{ in_array($order->payment_status, ['paid', 'verified']) ? 'text-emerald-700' : 'text-amber-800' }}">{{ $order->payment_status }}</strong>
                </div>
                @if($order->payment_method === 'advance_payment' || (float) $order->advance_paid > 0)
                    <div class="mt-1">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ in_array($order->payment_status, ['paid', 'verified']) ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-800 border border-amber-300' }}">
                            Advance Payment Status: {{ in_array($order->payment_status, ['paid', 'verified']) ? 'Advance Verified' : ($order->payment_status === 'failed' ? 'Advance Failed' : 'Advance Pending') }}
                        </span>
                    </div>
                    <div class="text-emerald-700 font-semibold mt-0.5">Advance Paid: ₹{{ number_format($order->advance_paid, 2) }} | Balance: ₹{{ number_format($order->balance_due, 2) }}</div>
                @endif
                @if($order->advance_due_date)
                    <div class="text-stone-600 text-[11px]">Selected Balance Date: <strong>{{ $order->advance_due_date->format('d M Y') }}</strong></div>
                @endif
                @if($order->payment_reference)
                    <div class="text-stone-700 text-[11px] font-mono mt-0.5">UTR / Ref: <strong>{{ $order->payment_reference }}</strong></div>
                @endif
                @if($order->payment_proof)
                    <div class="mt-1">
                        <a href="{{ route('admin.orders.payment_proof', $order->id) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald_theme-700 hover:underline">
                            <i class="fa-regular fa-image"></i> View Payment Screenshot
                        </a>
                    </div>
                @endif
                
                <!-- Gold Rate Snapshot -->
                <div class="mt-2 p-2.5 bg-gold-50 rounded-xl border border-gold-200 inline-block text-[10px] text-left text-gold-950">
                    <div class="font-bold text-gold-900"><i class="fa-solid fa-lock mr-1"></i>Gold Rate Locked at Order:</div>
                    @if(is_array($order->gold_rates_snapshot))
                        @foreach($order->gold_rates_snapshot as $pur => $rt)
                            <span>{{ $pur }}: ₹{{ number_format($rt) }}/g</span>{{ !$loop->last ? ' | ' : '' }}
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-stone-200 text-stone-400 uppercase text-[10px] tracking-wider font-semibold">
                            <th class="py-2.5">Item & SKU</th>
                            <th class="py-2.5">Purity</th>
                            <th class="py-2.5">Net Gold</th>
                            <th class="py-2.5">Rate /g</th>
                            <th class="py-2.5">Gold Cost</th>
                            <th class="py-2.5">Making</th>
                            <th class="py-2.5 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($order->items as $oi)
                            <tr>
                                <td class="py-3">
                                    <div class="flex items-center gap-3">
                                        @if($oi->item?->image_url)
                                            <img src="{{ $oi->item->image_url }}" alt="{{ $oi->item_name }}" class="w-12 h-12 rounded-xl object-cover border border-[#E8DFD1] flex-shrink-0 shadow-sm">
                                        @endif
                                        <div>
                                            <div class="font-semibold text-stone-900">{{ $oi->item_name }}</div>
                                            <div class="text-[10px] text-stone-400 font-mono">{{ $oi->sku }} (Qty: {{ $oi->quantity }})</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 font-semibold text-gold-800">{{ $oi->purity }}</td>
                                <td class="py-3">{{ number_format($oi->net_gold_weight, 3) }}g</td>
                                <td class="py-3">₹{{ number_format($oi->rate_per_gram_applied) }}</td>
                                <td class="py-3">₹{{ number_format($oi->gold_amount, 2) }}</td>
                                <td class="py-3">₹{{ number_format($oi->making_charge_amount, 2) }}</td>
                                <td class="py-3 text-right font-bold text-stone-900">₹{{ number_format($oi->total_amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Totals -->
            <div class="mt-6 border-t border-stone-200 pt-4 flex flex-col items-end text-xs space-y-1.5">
                <div class="flex justify-between w-64 text-stone-600">
                    <span>Gold Subtotal:</span>
                    <span class="font-semibold text-stone-900">₹{{ number_format($order->gold_total, 2) }}</span>
                </div>
                <div class="flex justify-between w-64 text-stone-600">
                    <span>Making Charges:</span>
                    <span class="font-semibold text-stone-900">₹{{ number_format($order->making_charge_total, 2) }}</span>
                </div>
                @if($order->stone_total > 0)
                    <div class="flex justify-between w-64 text-stone-600">
                        <span>Stones / Diamonds:</span>
                        <span class="font-semibold text-stone-900">₹{{ number_format($order->stone_total, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between w-64 text-stone-600">
                    <span>GST ({{ $order->tax_percent }}%):</span>
                    <span class="font-semibold text-stone-900">₹{{ number_format($order->tax_total, 2) }}</span>
                </div>
                <div class="pt-2 border-t border-stone-200 flex justify-between w-64 font-bold text-sm text-stone-950">
                    <span class="uppercase tracking-wider">Grand Total:</span>
                    <span class="font-serif text-lg text-gold-900">{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-stone-100 flex justify-end">
            <button type="button" onclick="window.print()" class="px-5 py-2 bg-stone-900 hover:bg-stone-800 text-white font-semibold rounded-xl text-xs print:hidden">
                <i class="fa-solid fa-print mr-1"></i> Print Invoice
            </button>
        </div>
    </div>
</div>
@endsection
