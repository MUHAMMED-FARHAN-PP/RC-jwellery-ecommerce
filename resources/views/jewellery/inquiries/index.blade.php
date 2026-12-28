@extends('layouts.jewellery')

@section('title', 'My Inquiries & Custom Designs - RC Jewellery')

@section('content')
<div class="py-10 sm:py-14 bg-[#FAF7F2] min-h-screen text-[#003829]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold text-[#A68246] tracking-[0.22em] uppercase">Customer Support</span>
                <h1 class="font-serif text-3xl font-bold text-[#003829] mt-0.5">My Inquiries &amp; Custom Designs</h1>
                <p class="text-xs text-[#4a5f54] mt-1">Chat in-house with our team or continue directly on WhatsApp.</p>
            </div>
            <a href="{{ route('jewellery.custom_design') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold text-xs transition shadow-sm">
                <i class="fa-solid fa-wand-magic-sparkles text-[#C8A464]"></i>
                <span>New Custom Design</span>
            </a>
        </div>

        @if($inquiries->count() > 0)
            <div class="space-y-4">
                @foreach($inquiries as $inq)
                    @php
                        $waUrl = $inq->inquiry_type === 'custom_design'
                            ? 'https://wa.me/' . \App\Services\WhatsAppNotificationService::adminNumber() . '?text=' . rawurlencode("Hi, following up on my Custom Design Inquiry #{$inq->id}.")
                            : \App\Services\WhatsAppNotificationService::adminInquiryAlertUrl($inq);
                    @endphp
                    <div class="bg-white rounded-2xl p-5 border border-[#EBE4D8] shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs">
                        <div class="flex items-start gap-3.5">
                            @if($inq->reference_image_url)
                                <img src="{{ $inq->reference_image_url }}" alt="Custom design" class="w-16 h-16 rounded-xl object-cover border border-[#EBE4D8] flex-shrink-0">
                            @else
                                <div class="w-14 h-14 rounded-xl bg-[#FAF7F2] border border-[#EBE4D8] flex items-center justify-center text-[#A68246] text-lg flex-shrink-0">
                                    <i class="fa-solid fa-comments"></i>
                                </div>
                            @endif
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-sm text-[#003829]">{{ ucfirst(str_replace('_', ' ', $inq->inquiry_type)) }} #{{ $inq->id }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#FAF7F2] border border-[#EBE4D8] text-[#003829]">
                                        {{ ucfirst(str_replace('_', ' ', $inq->status)) }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        {{ $inq->messages_count }} Messages
                                    </span>
                                </div>
                                <div class="text-[11px] text-[#5e7368]">
                                    {{ $inq->created_at->format('d M Y, h:i A') }}
                                    @if($inq->preferred_purity) • {{ $inq->preferred_purity }} @endif
                                    @if($inq->desired_weight) • {{ $inq->desired_weight }}g @endif
                                </div>
                                @if($inq->message)
                                    <p class="text-[#4a5f54] italic line-clamp-2">"{{ $inq->message }}"</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                            <a href="{{ route('jewellery.inquiries.chat', $inq->id) }}" class="px-4 py-2 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold inline-flex items-center gap-1.5 transition">
                                <i class="fa-solid fa-comments"></i>
                                <span>In-House Chat</span>
                            </a>
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold inline-flex items-center gap-1.5 transition">
                                <i class="fa-brands fa-whatsapp"></i>
                                <span>WhatsApp</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="pt-2">{{ $inquiries->links() }}</div>
        @else
            <div class="bg-white rounded-2xl p-12 border border-[#EBE4D8] text-center text-xs text-[#5e7368]">
                No inquiries yet. Submit a custom design or product inquiry to chat with our team!
            </div>
        @endif
    </div>
</div>
@endsection
