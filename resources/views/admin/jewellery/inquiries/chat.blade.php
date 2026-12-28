@extends('layouts.admin')

@section('title', 'Inquiry Chat #' . $inquiry->id)
@section('page_title', 'In-House Chat & WhatsApp Reply')

@section('content')
@php
    $cleanPhone = preg_replace('/[^0-9]/', '', (string) $inquiry->phone);
    $waPhone = strlen($cleanPhone) === 10 ? '91' . $cleanPhone : $cleanPhone;
    $waReplyText = "Hello {$inquiry->name}, regarding your " . ucfirst(str_replace('_', ' ', $inquiry->inquiry_type)) . " (#{$inquiry->id}): ";
    $waUrl = "https://wa.me/{$waPhone}?text=" . rawurlencode($waReplyText);
@endphp
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-semibold text-stone-500 hover:text-stone-800">
            <i class="fa-solid fa-arrow-left mr-1"></i> Back to Inquiries
        </a>

        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold inline-flex items-center gap-1.5 shadow-sm transition">
                <i class="fa-brands fa-whatsapp"></i>
                <span>Reply via WhatsApp</span>
            </a>
        </div>
    </div>

    <!-- Customer & Design Info -->
    <div class="bg-white rounded-3xl p-6 border border-stone-200 shadow-sm flex flex-col sm:flex-row items-start justify-between gap-4 text-xs">
        <div class="flex items-start gap-4">
            @if($inquiry->reference_image_url)
                <a href="{{ $inquiry->reference_image_url }}" target="_blank" class="flex-shrink-0">
                    <img src="{{ $inquiry->reference_image_url }}" alt="Custom design" class="w-24 h-24 rounded-xl object-cover border border-stone-200">
                </a>
            @endif
            <div class="space-y-1">
                <div class="font-serif font-bold text-lg text-stone-900">{{ $inquiry->name }}</div>
                <div class="text-stone-600">Phone: <strong>{{ $inquiry->phone }}</strong> @if($inquiry->email) • {{ $inquiry->email }} @endif</div>
                <div class="text-stone-600">
                    Type: <strong class="uppercase">{{ str_replace('_', ' ', $inquiry->inquiry_type) }}</strong>
                    • Preferred Channel: <strong class="text-[#00563f] uppercase">{{ str_replace('_', ' ', $inquiry->preferred_reply_channel ?? 'in_house_chat') }}</strong>
                </div>
                @if($inquiry->preferred_purity || $inquiry->desired_weight)
                    <div class="text-stone-600">
                        Specs: @if($inquiry->preferred_purity) {{ $inquiry->preferred_purity }} @endif @if($inquiry->desired_weight) • {{ $inquiry->desired_weight }}g @endif
                    </div>
                @endif
            </div>
        </div>

        <form action="{{ route('admin.inquiries.update', $inquiry->id) }}" method="POST" class="flex items-center gap-2">
            @csrf
            <select name="status" class="text-xs px-3 py-1.5 border border-stone-300 rounded-xl bg-white font-semibold">
                <option value="new" {{ $inquiry->status === 'new' ? 'selected' : '' }}>New</option>
                <option value="in_progress" {{ $inquiry->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="responded" {{ $inquiry->status === 'responded' ? 'selected' : '' }}>Responded</option>
                <option value="closed" {{ $inquiry->status === 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
            <button type="submit" class="px-3.5 py-1.5 bg-stone-900 text-white rounded-xl font-bold">Save</button>
        </form>
    </div>

    <!-- In-House Chat Thread -->
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-[#003829] text-white flex items-center justify-between text-xs">
            <div class="font-bold flex items-center gap-2">
                <i class="fa-solid fa-comments text-[#C8A464]"></i>
                <span>In-House Chat with {{ $inquiry->name }}</span>
            </div>
            <span class="text-[11px] text-emerald-200">{{ $inquiry->messages->count() }} messages</span>
        </div>

        <div class="p-6 space-y-3 max-h-[420px] overflow-y-auto bg-[#FAF7F2] text-xs">
            @forelse($inquiry->messages as $msg)
                <div class="flex {{ $msg->sender_type === 'admin' ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[80%] rounded-2xl px-4 py-2.5 shadow-xs {{ $msg->sender_type === 'admin' ? 'bg-[#003829] text-white rounded-br-none' : 'bg-white border border-stone-200 text-stone-900 rounded-bl-none' }}">
                        <div class="text-[10px] font-bold opacity-80 mb-0.5">
                            {{ $msg->sender_name }} • {{ $msg->created_at->format('d M, h:i A') }}
                        </div>
                        <p class="leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-stone-500">
                    @if($inquiry->message)
                        Initial customer message: "{{ $inquiry->message }}"
                    @else
                        No chat messages yet. Send an in-house reply below or use WhatsApp above.
                    @endif
                </div>
            @endforelse
        </div>

        <form action="{{ route('admin.inquiries.reply', $inquiry->id) }}" method="POST" class="p-4 bg-white border-t border-stone-200 flex flex-col sm:flex-row gap-2.5 text-xs">
            @csrf
            <input type="text" name="message" required placeholder="Write your reply to {{ $inquiry->name }}..." class="flex-1 px-4 py-2.5 rounded-xl border border-stone-300 bg-[#FAF7F2] text-stone-900 focus:bg-white focus:outline-none focus:border-[#00563f]">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold inline-flex items-center justify-center gap-1.5 transition">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Send In-House Reply</span>
            </button>
        </form>
    </div>
</div>
@endsection
