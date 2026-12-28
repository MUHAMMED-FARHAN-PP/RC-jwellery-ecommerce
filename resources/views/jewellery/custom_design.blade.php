@extends('layouts.jewellery')

@section('title', 'Custom Jewellery Design - RC Jewellery')

@section('content')
<div class="py-10 sm:py-14 bg-[#FAF7F2] min-h-screen text-[#003829]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <!-- Header -->
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-[11px] font-bold text-[#A68246] tracking-[0.22em] uppercase">
                Bespoke Master Atelier
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#003829] mt-1">
                Customize Your Jewellery With Your Preferred Image
            </h1>
            <p class="text-[#4a5f54] text-xs sm:text-sm mt-2">
                Upload a photo or reference sketch of any necklace, ring, bangle, or bridal set. Your request goes directly to our Super Admin master craftsmen for custom crafting and pricing.
            </p>
        </div>

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-[#EBE4D8] shadow-sm"
             x-data="{
                 previewUrl: null,
                 onFileChange(e) {
                     const file = e.target.files[0];
                     if (!file) { this.previewUrl = null; return; }
                     this.previewUrl = URL.createObjectURL(file);
                 }
             }">
            <form action="{{ route('jewellery.inquiry.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-xs">
                @csrf
                <input type="hidden" name="inquiry_type" value="custom_design">

                <!-- Reference Image Upload & Live Preview -->
                <div class="p-5 rounded-2xl bg-[#FAF7F2] border border-dashed border-[#C8A464] space-y-3">
                    <label class="block font-bold text-[#003829] uppercase tracking-wider text-[11px]">
                        1. Upload Preferred Design Image / Reference Photo *
                    </label>
                    <input type="file" name="reference_image" accept="image/*" required @change="onFileChange($event)"
                           class="w-full px-3 py-2.5 rounded-xl border border-[#EBE4D8] bg-white text-xs text-[#003829]">
                    <p class="text-[11px] text-[#5e7368]">Upload JPG, PNG, or WEBP (max 5 MB).</p>

                    <div x-show="previewUrl" x-cloak class="pt-2">
                        <div class="text-[10px] font-bold uppercase text-[#A68246] mb-1.5">Selected Design Preview</div>
                        <img :src="previewUrl" alt="Custom design preview" class="h-48 w-48 object-cover rounded-xl border border-[#EBE4D8] shadow-sm">
                    </div>
                </div>

                <!-- Customer Contact -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-semibold text-[#003829] mb-1.5">Your Name *</label>
                        <input type="text" name="name" required value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="Full Name" class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829]">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#003829] mb-1.5">Mobile Number *</label>
                        <input type="tel" name="phone" required value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="10-digit number" class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829]">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#003829] mb-1.5">Email (Optional)</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="you@example.com" class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829]">
                    </div>
                </div>

                <!-- Purity & Weight -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-[#003829] mb-1.5">Preferred Gold Purity</label>
                        <select name="preferred_purity" class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829] font-semibold">
                            <option value="22K">22K Gold (BIS 916)</option>
                            <option value="24K">24K Pure Gold</option>
                            <option value="18K">18K Gold (Diamond Setting)</option>
                            <option value="14K">14K Everyday Gold</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-[#003829] mb-1.5">Target Weight (Grams)</label>
                        <input type="number" step="0.1" min="0.5" name="desired_weight" value="{{ old('desired_weight') }}" placeholder="e.g. 16.0" class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829] font-bold">
                    </div>
                </div>

                <!-- Weight Variation Note -->
                <div class="p-3.5 rounded-xl bg-[#FAF7F2] border border-[#C8A464]/40 flex items-start gap-2.5 text-[11px] text-[#003829]">
                    <i class="fa-solid fa-scale-balanced text-[#A68246] mt-0.5"></i>
                    <p class="leading-relaxed">
                        <strong>Note on Custom Weight:</strong> Because custom jewellery is handcrafted to match your design, there may be slight weight variations in the final piece — sometimes it may come out with <strong>slightly more weight</strong> or <strong>slightly less weight</strong> than your target weight. Final billing will be calculated on the actual finished gold weight.
                    </p>
                </div>

                <!-- Customization Notes -->
                <div>
                    <label class="block font-semibold text-[#003829] mb-1.5">Design &amp; Customization Instructions</label>
                    <textarea name="message" rows="3" placeholder="Describe ring size, chain length, stone colour, engraving, or modifications to your uploaded photo..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829]">{{ old('message') }}</textarea>
                </div>

                <!-- Preferred Reply Option: In-House Chat vs WhatsApp -->
                <div class="space-y-2" x-data="{ replyChannel: '{{ old('preferred_reply_channel', 'in_house_chat') }}' }">
                    <label class="block font-bold text-[#003829] uppercase tracking-wider text-[11px]">
                        Choose How You Want to Chat &amp; Receive Replies
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="p-3.5 rounded-xl border cursor-pointer flex items-start gap-2.5 transition"
                               :class="replyChannel === 'in_house_chat' ? 'border-[#00563f] bg-[#E8F3EE] ring-2 ring-[#00563f]' : 'border-[#EBE4D8] bg-[#FAF7F2]'">
                            <input type="radio" name="preferred_reply_channel" value="in_house_chat" x-model="replyChannel" class="mt-0.5 accent-[#00563f]">
                            <div>
                                <div class="font-bold text-[#003829] flex items-center gap-1.5">
                                    <i class="fa-solid fa-comments text-[#00563f]"></i>
                                    <span>In-House Chat</span>
                                </div>
                                <div class="text-[11px] text-[#5e7368] mt-0.5">Chat directly inside this website with our Master Atelier.</div>
                            </div>
                        </label>
                        <label class="p-3.5 rounded-xl border cursor-pointer flex items-start gap-2.5 transition"
                               :class="replyChannel === 'whatsapp' ? 'border-[#00563f] bg-[#E8F3EE] ring-2 ring-[#00563f]' : 'border-[#EBE4D8] bg-[#FAF7F2]'">
                            <input type="radio" name="preferred_reply_channel" value="whatsapp" x-model="replyChannel" class="mt-0.5 accent-[#00563f]">
                            <div>
                                <div class="font-bold text-[#003829] flex items-center gap-1.5">
                                    <i class="fa-brands fa-whatsapp text-[#25D366]"></i>
                                    <span>WhatsApp</span>
                                </div>
                                <div class="text-[11px] text-[#5e7368] mt-0.5">Send your custom design details &amp; receive replies on WhatsApp.</div>
                            </div>
                        </label>
                    </div>
                </div>

                @if(session('inquiry_whatsapp_url'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex flex-wrap items-center justify-between gap-3">
                        <span class="text-[#003829] font-semibold">Your custom design request is saved! You can open WhatsApp or In-House Chat below:</span>
                        <div class="flex flex-wrap gap-2">
                            @if(session('chat_url'))
                                <a href="{{ session('chat_url') }}" class="px-3.5 py-2 rounded-xl bg-[#003829] text-white font-bold inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-comments"></i> Open In-House Chat
                                </a>
                            @endif
                            <a href="{{ session('inquiry_whatsapp_url') }}" target="_blank" rel="noopener" class="px-3.5 py-2 rounded-xl bg-[#25D366] text-white font-bold inline-flex items-center gap-1.5">
                                <i class="fa-brands fa-whatsapp"></i> Open WhatsApp
                            </a>
                        </div>
                    </div>
                @endif

                <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold text-xs uppercase tracking-[0.14em] shadow-sm transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-wand-magic-sparkles text-[#C8A464]"></i>
                    <span>Submit Custom Design Enquiry to Super Admin</span>
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
