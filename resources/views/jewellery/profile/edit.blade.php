@extends('layouts.jewellery')

@section('title', 'My Profile - RC Jewellery')

@section('content')
<div class="py-12 bg-[#FAF7F2] min-h-screen text-[#00281e]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <!-- Header -->
        <div class="bg-gradient-to-br from-[#003a2b] via-[#004734] to-[#00241b] rounded-3xl p-6 sm:p-8 text-white shadow-xl border border-gold-400/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-gold-400/70 shadow-md bg-white">
                <div>
                    <span class="px-2.5 py-0.5 rounded-full bg-gold-400/20 text-gold-300 text-[10px] font-bold uppercase tracking-wider border border-gold-400/30">
                        Customer Account
                    </span>
                    <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white mt-1">{{ $user->name }}</h1>
                    <p class="text-xs text-emerald-200">{{ $user->email }} • {{ $user->phone ?? 'No phone added' }}</p>
                </div>
            </div>
            <a href="{{ route('jewellery.cash_cutting.index') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-gold-300 font-bold text-xs border border-white/20 transition self-start sm:self-auto">
                <i class="fa-solid fa-coins mr-1.5"></i> My 24K Bullion Portal
            </a>
        </div>

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $error }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Profile Details Form -->
        <div class="bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 border border-[#E8DFD1] shadow-sm">
            <div class="pb-4 mb-6 border-b border-[#E8DFD1]">
                <h2 class="font-serif text-xl font-bold text-[#00281e]">Personal, KYC &amp; Delivery Details</h2>
                <p class="text-xs text-stone-500 mt-0.5">Your saved details automatically pre-fill during 24K Cash Cutting and Checkout.</p>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-xs">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">Full Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] focus:bg-white focus:ring-1 focus:ring-[#00563f] text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">Email Address <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] focus:bg-white focus:ring-1 focus:ring-[#00563f] font-mono text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">Mobile / WhatsApp Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+91 98765 43210" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] focus:bg-white focus:ring-1 focus:ring-[#00563f] font-mono text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">PAN Number (for Bullion KYC)</label>
                        <input type="text" name="pan_number" value="{{ old('pan_number', $user->pan_number) }}" maxlength="10" placeholder="ABCDE1234F" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] focus:bg-white focus:ring-1 focus:ring-[#00563f] font-mono uppercase text-xs">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-[#2d473e] mb-1">Delivery Address</label>
                    <textarea name="address" rows="2" placeholder="House/Flat, Street, Landmark" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] focus:bg-white focus:ring-1 focus:ring-[#00563f] text-xs">{{ old('address', $user->address) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">City</label>
                        <input type="text" name="city" value="{{ old('city', $user->city) }}" placeholder="e.g. Kochi" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] focus:bg-white focus:ring-1 focus:ring-[#00563f] text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">State</label>
                        <input type="text" name="state" value="{{ old('state', $user->state) }}" placeholder="e.g. Kerala" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] focus:bg-white focus:ring-1 focus:ring-[#00563f] text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">Pincode</label>
                        <input type="text" name="pincode" value="{{ old('pincode', $user->pincode) }}" placeholder="682001" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] focus:bg-white focus:ring-1 focus:ring-[#00563f] font-mono text-xs">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-[#2d473e] mb-1">Profile Photo (Optional)</label>
                    <input type="file" name="avatar" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] text-xs">
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#00563f] to-[#004734] hover:from-[#004734] hover:to-[#003326] text-white font-bold text-xs shadow-md transition inline-flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk text-gold-300"></i>
                        <span>Save Profile Changes</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Change Password Form -->
        <div class="bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 border border-[#E8DFD1] shadow-sm">
            <div class="pb-4 mb-6 border-b border-[#E8DFD1]">
                <h2 class="font-serif text-xl font-bold text-[#00281e]">Update Password</h2>
                <p class="text-xs text-stone-500 mt-0.5">Keep your account secure with a strong password.</p>
            </div>

            <form action="{{ route('profile.password') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">Current Password <span class="text-rose-500">*</span></label>
                        <input type="password" name="current_password" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] focus:bg-white focus:ring-1 focus:ring-[#00563f] text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">New Password <span class="text-rose-500">*</span></label>
                        <input type="password" name="password" required minlength="6" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] focus:bg-white focus:ring-1 focus:ring-[#00563f] text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2d473e] mb-1">Confirm New Password <span class="text-rose-500">*</span></label>
                        <input type="password" name="password_confirmation" required minlength="6" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-[#FAF7F2] focus:bg-white focus:ring-1 focus:ring-[#00563f] text-xs">
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-bold text-xs shadow transition inline-flex items-center gap-2">
                        <i class="fa-solid fa-key text-gold-300"></i>
                        <span>Change Password</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
