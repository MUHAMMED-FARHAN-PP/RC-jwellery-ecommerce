@extends('layouts.admin')

@section('title', 'Admin Profile')
@section('page_title', 'Admin Profile & Security')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Admin Banner -->
    <div class="bg-gradient-to-br from-[#003a2b] via-[#00291e] to-[#001711] rounded-3xl p-6 sm:p-8 text-white border border-gold-400/40 shadow-xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-gold-400/70 shadow-md bg-white">
            <div>
                <span class="px-2.5 py-0.5 rounded-full bg-gold-400/20 text-gold-300 text-[10px] font-bold uppercase tracking-wider border border-gold-400/30">
                    Administrator
                </span>
                <h3 class="font-serif text-2xl font-bold text-white mt-1">{{ $user->name }}</h3>
                <p class="text-xs text-emerald-200">{{ $user->email }} • {{ $user->phone ?? 'No phone added' }}</p>
            </div>
        </div>
        <a href="{{ route('admin.settings.index') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-gold-300 font-bold text-xs border border-white/20 transition self-start sm:self-auto">
            <i class="fa-solid fa-sliders mr-1.5"></i> Store Settings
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

    <!-- Edit Admin Profile -->
    <div class="bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 border border-[#E8DFD1] shadow-sm">
        <div class="pb-4 mb-6 border-b border-[#E8DFD1]">
            <h4 class="font-serif text-xl font-bold text-[#00281e]">Edit Administrator Details</h4>
            <p class="text-xs text-stone-500 mt-0.5">Update your admin display name, login email, contact number, and avatar.</p>
        </div>

        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Full Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Admin Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white font-mono focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+91 98765 43210" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white font-mono focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Profile Avatar (Optional)</label>
                    <input type="file" name="avatar" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-[#D8CEBC] bg-white text-xs">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-stone-700 mb-1">Role / Bio Note</label>
                <textarea name="bio" rows="2" placeholder="e.g. Chief Bullion Officer & Store Admin" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white focus:ring-1 focus:ring-emerald_theme-600 text-xs">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald_theme-700 hover:bg-emerald_theme-800 text-white font-bold text-xs shadow transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk text-gold-300"></i>
                    <span>Save Admin Profile</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Change Admin Password -->
    <div class="bg-[#FFFDF9] rounded-3xl p-6 sm:p-8 border border-[#E8DFD1] shadow-sm">
        <div class="pb-4 mb-6 border-b border-[#E8DFD1]">
            <h4 class="font-serif text-xl font-bold text-[#00281e]">Change Admin Password</h4>
            <p class="text-xs text-stone-500 mt-0.5">Update your administrator login password.</p>
        </div>

        <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Current Password <span class="text-rose-500">*</span></label>
                    <input type="password" name="current_password" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">New Password <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" required minlength="6" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Confirm New Password <span class="text-rose-500">*</span></label>
                    <input type="password" name="password_confirmation" required minlength="6" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8CEBC] bg-white focus:ring-1 focus:ring-emerald_theme-600 text-xs">
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-bold text-xs shadow transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-key text-gold-300"></i>
                    <span>Update Password</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
