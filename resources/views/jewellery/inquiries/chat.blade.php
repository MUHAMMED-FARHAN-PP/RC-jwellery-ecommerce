@extends('layouts.jewellery')

@section('title', 'In-House Chat #' . $inquiry->id . ' - RC Jewellery')

@section('content')
@php
    $waUrl = $inquiry->inquiry_type === 'custom_design'
        ? 'https://wa.me/' . \App\Services\WhatsAppNotificationService::adminNumber() . '?text=' . rawurlencode("✨ Custom Jewellery Design Inquiry #{$inquiry->id}\nCustomer: {$inquiry->name}\nPurity: " . ($inquiry->preferred_purity ?? '22K') . "\nWeight: " . ($inquiry->desired_weight ? $inquiry->desired_weight . 'g' : 'Flexible'))
        : \App\Services\WhatsAppNotificationService::adminInquiryAlertUrl($inquiry);
@endphp
<div class="py-10 sm:py-14 bg-[#FAF7F2] min-h-screen text-[#003829]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold text-[#A68246] tracking-[0.22em] uppercase">In-House Messaging</span>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#003829]">
                    {{ ucfirst(str_replace('_', ' ', $inquiry->inquiry_type)) }} #{{ $inquiry->id }}
                </h1>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold inline-flex items-center gap-1.5 shadow-sm transition">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>Continue on WhatsApp</span>
                </a>
                @auth
                    <a href="{{ route('jewellery.inquiries.index') }}" class="px-3.5 py-2 rounded-xl bg-white border border-[#EBE4D8] text-[#003829] font-semibold hover:bg-[#F5EFEB]">
                        All Inquiries
                    </a>
                @endauth
            </div>
        </div>

        <!-- Specs & Design Image Card -->
        <div class="bg-white rounded-2xl p-5 border border-[#EBE4D8] shadow-sm flex flex-col sm:flex-row items-start gap-4 text-xs">
            @if($inquiry->reference_image_url)
                <a href="{{ $inquiry->reference_image_url }}" target="_blank" class="flex-shrink-0">
                    <img src="{{ $inquiry->reference_image_url }}" alt="Custom Design" class="w-24 h-24 rounded-xl object-cover border border-[#EBE4D8]">
                </a>
            @endif
            <div class="space-y-1 flex-1">
                <div class="font-bold text-[#003829]">
                    Assigned To: {{ $inquiry->collaborator?->shop_name ?? 'Super Admin (Master Atelier)' }}
                </div>
                <div class="text-[#5e7368]">
                    Status: <strong class="uppercase text-[#00563f]">{{ str_replace('_', ' ', $inquiry->status) }}</strong>
                    @if($inquiry->preferred_purity) • Purity: <strong>{{ $inquiry->preferred_purity }}</strong> @endif
                    @if($inquiry->desired_weight) • Target Weight: <strong>{{ $inquiry->desired_weight }}g</strong> @endif
                </div>
                @if($inquiry->item)
                    <div class="text-[#5e7368]">Item: <strong>{{ $inquiry->item->name }}</strong></div>
                @endif
            </div>
        </div>

        <!-- In-House Chat Thread -->
        <div class="bg-white rounded-2xl border border-[#EBE4D8] shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 bg-[#003829] text-white flex items-center justify-between text-xs">
                <div class="font-bold flex items-center gap-2">
                    <i class="fa-solid fa-comments text-[#C8A464]"></i>
                    <span>In-House Chat Thread</span>
                </div>
                <span class="text-[11px] text-emerald-200">{{ $inquiry->messages->count() }} messages</span>
            </div>

            <div class="p-5 space-y-3 max-h-[420px] overflow-y-auto bg-[#FAF7F2]/60 text-xs">
                @forelse($inquiry->messages as $msg)
                    <div class="flex {{ $msg->sender_type === 'customer' ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[80%] rounded-2xl px-4 py-2.5 shadow-xs {{ $msg->sender_type === 'customer' ? 'bg-[#003829] text-white rounded-br-none' : 'bg-white border border-[#EBE4D8] text-[#003829] rounded-bl-none' }}">
                            <div class="text-[10px] font-bold opacity-80 mb-0.5">
                                {{ $msg->sender_name }} • {{ $msg->created_at->format('d M, h:i A') }}
                            </div>
                            <p class="leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-[#5e7368]">
                        No messages yet. Send a message below to start chatting!
                    </div>
                @endforelse
            </div>

            <form action="{{ route('jewellery.inquiries.reply', $inquiry->id) }}" method="POST" class="p-4 bg-white border-t border-[#EBE4D8] flex flex-col sm:flex-row gap-2.5 text-xs">
                @csrf
                <input type="text" name="message" required placeholder="Type your message to the team..." class="flex-1 px-4 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829] focus:bg-white focus:outline-none focus:border-[#00563f]">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold inline-flex items-center justify-center gap-1.5 transition">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Send Reply</span>
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
