@extends('layouts.admin')

@section('title', 'Store Settings & GST')
@section('page_title', 'Jewellery Store Settings & Taxes')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-8 shadow-sm">
        <div class="pb-4 mb-6 border-b border-stone-100 flex items-center justify-between">
            <div>
                <h2 class="font-serif font-bold text-xl text-stone-900">Store Profile, Taxes & Contact</h2>
                <p class="text-xs text-stone-500">Configure business information, GST rates, address, and WhatsApp concierge</p>
            </div>
            <span class="px-3 py-1 bg-gold-100 text-gold-900 text-xs font-bold rounded-full border border-gold-300">
                <i class="fa-solid fa-gem mr-1 text-gold-600"></i> RC Jewellery Store
            </span>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
            @csrf

            <!-- Basic Info -->
            <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200 space-y-4">
                <h3 class="font-bold text-xs uppercase tracking-wider text-stone-700 flex items-center gap-1.5">
                    <i class="fa-solid fa-store text-gold-600"></i>
                    <span>Brand & Store Profile</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Store / Brand Name *</label>
                        <input type="text" name="site_name" required value="{{ old('site_name', $settings['site_name']) }}" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 font-bold">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Tagline</label>
                        <input type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline']) }}" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Gold GST / Tax Rate (%) *</label>
                        <div class="relative">
                            <input type="number" step="0.1" min="0" max="100" name="gst_rate" required value="{{ old('gst_rate', $settings['gst_rate']) }}" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 font-bold">
                            <span class="absolute right-4 top-2.5 text-stone-400 font-bold">%</span>
                        </div>
                        <span class="text-[10px] text-stone-400">Govt. standard is 3.0% GST on gold jewellery</span>
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Currency Symbol</label>
                        <input type="text" name="currency_symbol" value="{{ old('currency_symbol', $settings['currency_symbol']) }}" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 font-bold">
                    </div>
                </div>
            </div>

            <!-- Contact & Social -->
            <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200 space-y-4">
                <h3 class="font-bold text-xs uppercase tracking-wider text-stone-700 flex items-center gap-1.5">
                    <i class="fa-solid fa-address-book text-gold-600"></i>
                    <span>Contact & Concierge</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Customer Support Phone *</label>
                        <input type="text" name="site_phone" value="{{ old('site_phone', $settings['site_phone']) }}" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">WhatsApp Concierge Number (with Country Code) *</label>
                        <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" placeholder="919876543210" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 font-mono">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">Store Email</label>
                        <input type="email" name="site_email" value="{{ old('site_email', $settings['site_email']) }}" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-800 mb-1">UPI ID for Payments</label>
                        <input type="text" name="upi_id" value="{{ old('upi_id', $settings['upi_id']) }}" placeholder="store@upi" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 font-mono">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-stone-800 mb-1">Upload UPI Payment QR Code (Optional)</label>
                        <div class="flex flex-wrap items-center gap-4">
                            <input type="file" name="upi_qr" accept="image/*" class="px-3 py-2 border border-stone-300 rounded-xl bg-white text-xs">
                            @if(!empty($settings['upi_qr']) && file_exists(public_path($settings['upi_qr'])))
                                <img src="{{ asset($settings['upi_qr']) }}" alt="UPI QR" class="w-16 h-16 rounded-xl object-contain border border-stone-200 bg-white p-1">
                            @endif
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-stone-800 mb-1">Physical Store Address</label>
                        <textarea name="store_address" rows="2" class="w-full px-3.5 py-2 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500">{{ old('store_address', $settings['store_address']) }}</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-stone-800 mb-1">Official Bank Account Details (for NEFT / RTGS)</label>
                        <textarea name="bank_details" rows="3" class="w-full px-3.5 py-2 border border-stone-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-gold-500 font-mono text-[11px]">{{ old('bank_details', $settings['bank_details']) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-stone-950 font-bold rounded-xl text-xs uppercase tracking-wider transition-all shadow-md">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Save Store Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
