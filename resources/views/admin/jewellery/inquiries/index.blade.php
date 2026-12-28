@extends('layouts.admin')

@section('title', 'Customer Inquiries & Quotes')
@section('page_title', 'Customer Design & Price Inquiries')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif font-bold text-xl text-stone-900">Custom Jewellery & Quote Inquiries</h3>
            <p class="text-xs text-stone-500">Customer requests for custom jewellery designs, sizing, and price estimates</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-stone-200 shadow-sm overflow-hidden">
        @if($inquiries->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-stone-200 text-stone-400 uppercase text-[10px] tracking-wider font-semibold">
                            <th class="py-3">Date</th>
                            <th class="py-3">Customer Contact</th>
                            @if(auth()->user()?->isSuperAdmin())
                                <th class="py-3">Shop / Area</th>
                            @endif
                            <th class="py-3">Type</th>
                            <th class="py-3">Item / Target Specs</th>
                            <th class="py-3">Message</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-right">Update</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($inquiries as $inq)
                            <tr class="hover:bg-stone-50/60 transition-colors">
                                <td class="py-3.5 text-stone-500 whitespace-nowrap">
                                    {{ $inq->created_at->format('d M, h:i A') }}
                                </td>
                                <td class="py-3.5">
                                    <div class="font-bold text-stone-900">{{ $inq->name }}</div>
                                    <div class="text-[11px] text-stone-600 flex items-center gap-1.5 mt-0.5">
                                        <i class="fa-solid fa-phone text-stone-400 text-[10px]"></i>
                                        <a href="tel:{{ $inq->phone }}" class="hover:underline">{{ $inq->phone }}</a>
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $inq->phone) }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 ml-1">
                                            <i class="fa-brands fa-whatsapp"></i>
                                        </a>
                                    </div>
                                    @if($inq->email)
                                        <div class="text-[10px] text-stone-400">{{ $inq->email }}</div>
                                    @endif
                                </td>
                                @if(auth()->user()?->isSuperAdmin())
                                    <td class="py-3.5">
                                        @if($inq->collaborator)
                                            <div class="font-bold text-[#003829]">{{ $inq->collaborator->shop_name }}</div>
                                            <div class="text-[10px] text-stone-500">{{ $inq->collaborator->area?->name }}</div>
                                        @else
                                            <span class="text-stone-400">Main Store</span>
                                        @endif
                                    </td>
                                @endif
                                <td class="py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-stone-100 text-stone-700">
                                        {{ ucfirst(str_replace('_', ' ', $inq->inquiry_type)) }}
                                    </span>
                                    <div class="text-[10px] mt-1 font-semibold {{ ($inq->preferred_reply_channel ?? 'in_house_chat') === 'in_house_chat' ? 'text-[#00563f]' : 'text-emerald-700' }}">
                                        Prefers: {{ ($inq->preferred_reply_channel ?? 'in_house_chat') === 'in_house_chat' ? 'In-House Chat' : 'WhatsApp' }}
                                    </div>
                                </td>
                                <td class="py-3.5">
                                    @if($inq->item)
                                        <div class="font-semibold text-gold-900">{{ $inq->item->name }}</div>
                                        <div class="text-[10px] text-stone-400 font-mono">SKU: {{ $inq->item->sku }}</div>
                                    @endif
                                    @if($inq->desired_weight || $inq->preferred_purity)
                                        <div class="text-[11px] text-stone-600">
                                            @if($inq->desired_weight) Weight: {{ $inq->desired_weight }}g @endif
                                            @if($inq->preferred_purity) ({{ $inq->preferred_purity }}) @endif
                                        </div>
                                    @endif
                                    @if($inq->reference_image_url)
                                        <a href="{{ $inq->reference_image_url }}" target="_blank" class="inline-flex items-center gap-1.5 mt-1.5 text-[10px] font-bold text-[#00563f] hover:underline">
                                            <img src="{{ $inq->reference_image_url }}" alt="Reference" class="w-8 h-8 rounded-lg object-cover border border-stone-200">
                                            <span>View Design Image</span>
                                        </a>
                                    @endif
                                </td>
                                <td class="py-3.5 max-w-xs">
                                    <p class="text-[11px] text-stone-600 line-clamp-2 italic">"{{ $inq->message }}"</p>
                                    @if($inq->admin_notes)
                                        <div class="text-[10px] text-gold-800 font-medium mt-1">Note: {{ $inq->admin_notes }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $inq->status === 'new' ? 'bg-amber-100 text-amber-800' : ($inq->status === 'responded' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800') }}">
                                        {{ ucfirst(str_replace('_', ' ', $inq->status)) }}
                                    </span>
                                </td>
                                <td class="py-3.5 text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.inquiries.chat', $inq->id) }}" class="px-2.5 py-1.5 rounded-lg bg-[#003829] hover:bg-[#00563f] text-white text-[10px] font-bold inline-flex items-center gap-1 transition-colors" title="Reply via In-House Chat">
                                            <i class="fa-solid fa-comments"></i>
                                            <span>In-House Chat ({{ $inq->messages_count ?? 0 }})</span>
                                        </a>
                                        @php
                                            $cleanInqPhone = preg_replace('/[^0-9]/', '', (string) $inq->phone);
                                            $waInqPhone = strlen($cleanInqPhone) === 10 ? '91' . $cleanInqPhone : $cleanInqPhone;
                                        @endphp
                                        <a href="https://wa.me/{{ $waInqPhone }}?text={{ rawurlencode("Hello {$inq->name}, regarding your inquiry (#{$inq->id}): ") }}" target="_blank" rel="noopener" class="px-2.5 py-1.5 rounded-lg bg-[#25D366] hover:bg-[#1ebe5d] text-white text-[10px] font-bold inline-flex items-center gap-1 transition-colors" title="Reply via WhatsApp">
                                            <i class="fa-brands fa-whatsapp"></i>
                                            <span>WhatsApp</span>
                                        </a>
                                        <form action="{{ route('admin.inquiries.update', $inq->id) }}" method="POST" class="inline-flex items-center gap-1">
                                            @csrf
                                            <select name="status" class="text-[11px] px-2 py-1 border border-stone-300 rounded-lg bg-white">
                                                <option value="new" {{ $inq->status === 'new' ? 'selected' : '' }}>New</option>
                                                <option value="in_progress" {{ $inq->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                <option value="responded" {{ $inq->status === 'responded' ? 'selected' : '' }}>Responded</option>
                                                <option value="closed" {{ $inq->status === 'closed' ? 'selected' : '' }}>Closed</option>
                                            </select>
                                            <button type="submit" class="p-1 px-2 bg-stone-900 text-white rounded-lg text-[10px] font-bold hover:bg-gold-600 hover:text-stone-950 transition-colors">
                                                Save
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $inquiries->links() }}
            </div>
        @else
            <div class="p-12 text-center text-xs text-stone-500">
                No inquiries received yet. When customers click "Request Custom Size / Design" or submit a quote request, they will appear here.
            </div>
        @endif
    </div>
</div>
@endsection
