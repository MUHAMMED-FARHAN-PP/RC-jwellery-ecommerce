<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>@yield('title', 'RC Jewellery - Touch-Based Pricing, Gold Investment & Cash Cutting')</title>
    <meta name="description" content="@yield('meta_description', 'Discover handcrafted Touch 92 to Touch 105 gold jewellery with transparent making charges, 24K Cash Cutting, and 11+1 month Swarna Nidhi investment scheme.')">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <!-- Google Fonts: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        serif: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                    },
                    colors: {
                        // User Primary Theme: #00563f | rgb(0,86,63) - Royal Emerald
                        emerald_theme: {
                            50: '#edf7f4',
                            100: '#d5eee5',
                            200: '#aedccf',
                            300: '#7ec3b2',
                            400: '#4da390',
                            500: '#007556',
                            600: '#00563f', // USER REQUIRED PRIMARY COLOR
                            700: '#004734',
                            800: '#00392a',
                            900: '#00291e',
                            950: '#001912',
                            dark: '#00241b',
                            card: '#003326',
                            surface: '#004231',
                            border: '#005a42',
                        },
                        cream: {
                            50: '#FFFDF9',
                            100: '#FAF7F2', // Primary rich Italian silk cream
                            200: '#F5EFEB',
                            300: '#EFE7DA',
                            400: '#E2D5C3',
                            500: '#CFC0A8',
                            surface: '#FAF7F2',
                            card: '#FFFDF9',
                            muted: '#F4EFE6',
                            border: '#E8DFD1',
                        },
                        gold: {
                            50: '#fdfbf7',
                            100: '#f9f4ea',
                            200: '#f1e6cd',
                            300: '#e6d3a8',
                            400: '#d9be7e',
                            500: '#c59b27',
                            600: '#b0841d',
                            700: '#8e6417',
                            800: '#734e12',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
        .bg-cream-canvas {
            background-color: #FAF7F2;
        }
        .bg-cream-card {
            background-color: #FFFDF9;
            border-color: #E8DFD1;
        }
        .bg-emerald-deep {
            background-color: #003326;
        }
        .gold-text-gradient {
            background: linear-gradient(135deg, #c59b27 0%, #f1d78a 45%, #b0841d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .gold-emerald-gradient {
            background: linear-gradient(135deg, #00563f 0%, #004734 60%, #c59b27 100%);
        }
        .hairline-gold {
            background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.55), transparent);
        }
        .atelier-grid {
            background-image: radial-gradient(rgba(217, 190, 126, 0.14) 1px, transparent 1px);
            background-size: 26px 26px;
        }
        .luxury-card {
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.35s ease;
        }
        .luxury-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 38px -12px rgba(0, 56, 41, 0.2), 0 8px 18px -6px rgba(197, 155, 39, 0.18);
        }
        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#FAF7F2] text-[#003829] antialiased font-sans flex flex-col min-h-screen selection:bg-[#003829] selection:text-white"
      x-data="{ sideMenu: false, catSearch: '', openExplore: true, openCategories: true }"
      x-effect="document.body.classList.toggle('overflow-hidden', sideMenu)">

    @php
        $siteName = \App\Models\Setting::get('site_name', 'RC JEWELLERY');
        $siteTagline = \App\Models\Setting::get('site_tagline', 'Exquisite Craftsmanship • Touch-Based Pricing • Gold Investment & Cash Cutting');
        $phone = \App\Models\Setting::get('support_phone', '+91 98765 43210');
        $whatsapp = \App\Services\WhatsAppNotificationService::resolveTargetNumber();
        
        $rate24k = \App\Models\MetalRate::getRate('gold', '24K');
        $rate22k = \App\Models\MetalRate::getRate('gold', '22K');
        $rate18k = \App\Models\MetalRate::getRate('gold', '18K');
        $rateSilver = \App\Models\MetalRate::getRate('silver', '999');
        $cashCutRate24k = \App\Models\MetalRate::getCashCuttingRate24k();
        $oldGoldBuyingRate24k = \App\Models\MetalRate::getOldGoldBuyingRate24k();

        $cartCount = count(session('jewellery_cart', []));
        $allNavCategories = \App\Models\JewelleryCategory::itemCategories()->where('is_active', true)->orderBy('sort_order')->get();
    @endphp

    <!-- 1. MAIN HEADER: CHAMPAGNE IVORY CANVAS WITH EDITORIAL CHARCOAL & GOLD BRANDING -->
    <header class="bg-[#FCFBF9]/95 backdrop-blur-md sticky top-0 z-40 border-b border-[#EBE4D8]">
        <div class="w-full px-3 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Three-Line Menu Button Starting at Far Left Side (All Screens) -->
                <div class="flex items-center gap-3">
                    <button type="button" @click="sideMenu = true" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-[#F5F0E8] hover:bg-[#EBE4D8] text-[#003829] border border-[#E5DDD0] transition-colors" title="Open Side Menu" aria-label="Open Side Menu">
                        <i class="fa-solid fa-bars text-base"></i>
                    </button>

                    <!-- Brand Logo: Editorial Serif Wordmark -->
                    <a href="{{ route('jewellery.home') }}" class="flex items-center gap-3 group">
                        <span class="hidden sm:flex w-9 h-9 rounded-full bg-[#003829] text-[#D4AF37] items-center justify-center border border-[#A68246]/50 shadow-sm group-hover:scale-105 transition-transform">
                            <i class="fa-regular fa-gem text-xs"></i>
                        </span>
                        <div class="flex flex-col items-start">
                            <span class="font-serif text-xl sm:text-2xl font-bold tracking-[0.18em] text-[#003829] group-hover:text-[#A68246] transition-colors uppercase leading-none">
                                {{ $siteName }}
                            </span>
                            <span class="text-[8px] sm:text-[9px] tracking-[0.28em] text-[#8C7355] font-semibold uppercase mt-1">
                                FINE JEWELLERY
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-7 text-xs font-semibold tracking-wide uppercase whitespace-nowrap">
                    <a href="{{ route('jewellery.home') }}" class="text-[#003829] hover:text-[#A68246] transition-colors {{ request()->routeIs('jewellery.home') || request()->is('/') ? 'text-[#003829] font-bold border-b-2 border-[#003829] pb-1' : 'text-[#5C544B]' }}">
                        Home
                    </a>

                    <!-- Jewellery Item Categories Dropdown -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="flex items-center gap-1.5 text-[#5C544B] hover:text-[#003829] py-2 transition-colors uppercase">
                            <span>Categories</span>
                            <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-2"
                             class="absolute top-full left-0 w-80 bg-white rounded-2xl shadow-2xl border border-[#EBE4D8] py-3 px-3 z-50 max-h-[480px] overflow-y-auto normal-case">
                            <div class="text-[11px] font-bold tracking-wider text-[#003829] uppercase px-2 py-1 mb-1 border-b border-[#EBE4D8] flex items-center justify-between">
                                <span>Shop By Category</span>
                                <span class="text-[10px] text-[#8C7355]">View All</span>
                            </div>
                            <div class="grid grid-cols-1 gap-1">
                                @foreach($allNavCategories as $cat)
                                    <a href="{{ route('jewellery.products.index', ['category' => $cat->slug]) }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-[#FAF7F2] group transition-colors">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-8 h-8 rounded-lg bg-[#F5F0E8] text-[#003829] flex items-center justify-center border border-[#E5DDD0] group-hover:bg-[#003829] group-hover:text-white transition-colors">
                                                <i class="fa-solid {{ $cat->icon ?? 'fa-gem' }} text-xs"></i>
                                            </span>
                                            <div>
                                                <div class="text-[#003829] font-bold text-xs group-hover:text-[#A68246]">{{ $cat->name }}</div>
                                                <div class="text-[10px] text-[#7A7167] line-clamp-1">{{ $cat->description }}</div>
                                            </div>
                                        </div>
                                        <i class="fa-solid fa-chevron-right text-[10px] text-stone-400 group-hover:text-[#003829] group-hover:translate-x-0.5 transition-all"></i>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- 24K Cash Cutting Scheme -->
                    <a href="{{ route('jewellery.cash_cutting.index') }}" class="text-[#5C544B] hover:text-[#003829] transition-colors {{ request()->routeIs('jewellery.cash_cutting.*') ? 'text-[#003829] font-bold border-b-2 border-[#003829] pb-1' : '' }}">
                        Cash Cutting (24K)
                    </a>

                    <!-- Old Gold Calculator -->
                    <a href="{{ route('jewellery.old_gold.index') }}" class="text-[#5C544B] hover:text-[#003829] transition-colors {{ request()->routeIs('jewellery.old_gold.*') ? 'text-[#003829] font-bold border-b-2 border-[#003829] pb-1' : '' }}">
                        Old Gold Rate
                    </a>

                    <!-- Calculator -->
                    <a href="{{ route('jewellery.calculator') }}" class="text-[#5C544B] hover:text-[#003829] transition-colors {{ request()->routeIs('jewellery.calculator') ? 'text-[#003829] font-bold border-b-2 border-[#003829] pb-1' : '' }}">
                        Calculator
                    </a>

                    <!-- Nearest Jewellers -->
                    <a href="{{ route('jewellery.nearest_shops.index') }}" class="text-[#5C544B] hover:text-[#003829] transition-colors {{ request()->routeIs('jewellery.nearest_shops.*') ? 'text-[#003829] font-bold border-b-2 border-[#003829] pb-1' : '' }}">
                        Nearest Shops
                    </a>

                    <!-- Custom Design -->
                    <a href="{{ route('jewellery.custom_design') }}" class="text-[#5C544B] hover:text-[#003829] transition-colors {{ request()->routeIs('jewellery.custom_design') ? 'text-[#003829] font-bold border-b-2 border-[#003829] pb-1' : '' }}">
                        Custom Design
                    </a>
                </nav>

                <!-- Header Actions -->
                <div class="flex items-center space-x-3 sm:space-x-4">
                    <!-- Shop Search Shortcut -->
                    <a href="{{ route('jewellery.products.index') }}" class="hidden sm:inline-flex p-2 text-[#003829] hover:text-[#A68246] transition-colors" title="Browse Jewellery">
                        <i class="fa-solid fa-magnifying-glass text-base"></i>
                    </a>

                    <!-- Cart -->
                    <a href="{{ route('jewellery.cart') }}" class="relative p-2 text-[#003829] hover:text-[#A68246] transition-colors" title="Shopping Bag">
                        <i class="fa-solid fa-bag-shopping text-lg"></i>
                        @if($cartCount > 0)
                            <span class="absolute top-0 right-0 bg-[#003829] text-white font-bold text-[10px] w-4 h-4 rounded-full flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <div class="relative" x-data="{ userMenu: false }">
                            <button @click="userMenu = !userMenu" class="flex items-center gap-2 text-xs font-semibold text-[#003829] hover:text-[#A68246] bg-[#F5F0E8] hover:bg-[#EBE4D8] px-3 py-1.5 rounded-full border border-[#E5DDD0] transition">
                                <i class="fa-regular fa-user text-xs"></i>
                                <span class="max-w-[90px] truncate">{{ auth()->user()->name }}</span>
                            </button>
                            <div x-show="userMenu" @click.away="userMenu = false" x-cloak class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-[#EBE4D8] py-1.5 z-50 text-xs text-[#003829]">
                                <div class="px-3 py-2 border-b border-[#EBE4D8] font-semibold">
                                    {{ auth()->user()->name }}
                                    <div class="text-[10px] text-[#7A7167] font-normal">{{ auth()->user()->email }}</div>
                                </div>
                                <a href="{{ auth()->user()->isAdmin() ? route('admin.profile.edit') : route('profile.edit') }}" class="block px-3 py-2 text-[#003829] hover:bg-[#FAF7F2] font-semibold">
                                    <i class="fa-solid fa-user-pen mr-1.5 text-[#A68246]"></i>My Profile (Edit)
                                </a>
                                <a href="{{ route('jewellery.my_orders') }}" class="block px-3 py-2 text-[#003829] hover:bg-[#FAF7F2] font-semibold">
                                    <i class="fa-solid fa-box-open mr-1.5 text-[#A68246]"></i>My Orders
                                </a>
                                <a href="{{ route('jewellery.inquiries.index') }}" class="block px-3 py-2 text-[#003829] hover:bg-[#FAF7F2] font-semibold">
                                    <i class="fa-solid fa-comments mr-1.5 text-[#A68246]"></i>My Inquiries &amp; Chat
                                </a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-[#003829] hover:bg-[#FAF7F2] font-bold">
                                        <i class="fa-solid fa-gauge mr-1.5 text-[#A68246]"></i>Admin Control Desk
                                    </a>
                                    <a href="{{ route('admin.cash_cutting.index') }}" class="block px-3 py-2 text-[#5C544B] hover:bg-[#FAF7F2]">
                                        <i class="fa-solid fa-coins mr-1.5 text-[#A68246]"></i>24K Cash Cutting Orders
                                    </a>
                                @endif
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 text-rose-600 hover:bg-[#FAF7F2]">
                                        <i class="fa-solid fa-right-from-bracket mr-1.5"></i>Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}" class="text-xs font-semibold text-[#003829] hover:text-[#A68246] bg-[#F5F0E8] border border-[#E5DDD0] py-1.5 px-3.5 rounded-full transition">
                                Sign In
                            </a>
                            <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center gap-1 text-xs font-semibold text-white bg-[#003829] hover:bg-[#00563f] py-1.5 px-4 rounded-full transition shadow-sm">
                                Sign Up
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Side Menu Bar (Direct Child of Body so fixed positioning covers full viewport) -->
    <div x-show="sideMenu" x-cloak class="fixed inset-0 z-50 flex" @keydown.escape.window="sideMenu = false">
        <!-- Backdrop -->
        <div x-show="sideMenu"
             x-transition:enter="transition-opacity ease-out duration-250"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sideMenu = false"
             class="fixed inset-0 bg-[#00140e]/60 backdrop-blur-sm"></div>

        <!-- Sidebar Drawer -->
        <aside x-show="sideMenu"
               x-transition:enter="transition ease-out duration-300 transform"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in duration-200 transform"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full"
               class="relative w-80 sm:w-96 max-w-[88vw] bg-[#FFFDF9] h-full shadow-2xl border-r border-gold-400/30 flex flex-col z-10 overflow-hidden">

            <!-- Luxury Sidebar Header -->
            <div class="p-5 bg-gradient-to-br from-[#003628] via-[#00241a] to-[#00140e] text-white border-b border-gold-400/30 space-y-3 relative overflow-hidden flex-shrink-0">
                <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full border border-gold-400/15 pointer-events-none"></div>
                <div class="flex items-center justify-between relative z-10">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-gold-400/25 to-gold-600/10 border border-gold-400/40 flex items-center justify-center text-gold-300 shadow-inner">
                            <i class="fa-solid fa-crown text-sm"></i>
                        </span>
                        <div>
                            <div class="font-serif text-xl font-bold tracking-wider text-gold-300 uppercase leading-none">{{ $siteName }}</div>
                            <div class="text-[9px] tracking-[0.22em] text-emerald-200/80 uppercase mt-1">Haute Joaillerie</div>
                        </div>
                    </div>
                    <button type="button" @click="sideMenu = false" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition" aria-label="Close Side Menu">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Live 22K Gold Rate Pill -->
                <div class="relative z-10 flex items-center justify-between px-3 py-1.5 rounded-xl bg-white/5 border border-gold-400/25 text-[11px]">
                    <span class="flex items-center gap-1.5 text-emerald-100/90">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>22K Gold Today</span>
                    </span>
                    <span class="font-mono font-bold text-gold-300">₹{{ number_format($rate22k, 2) }}/g</span>
                </div>
            </div>

            <!-- Scrollable Sidebar Body -->
            <div class="flex-1 overflow-y-auto p-4 space-y-5 text-[#00281e]">
                <!-- User Account Card -->
                @auth
                    <div class="p-3.5 rounded-2xl bg-gradient-to-br from-[#FAF7F2] to-[#F5EFE4] border border-gold-400/30 shadow-sm space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#00563f] to-[#00291e] text-gold-300 flex items-center justify-center font-serif font-bold text-base border border-gold-400/40 shadow-sm flex-shrink-0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-1.5">
                                    <span class="font-bold text-xs text-[#00281e] truncate">{{ auth()->user()->name }}</span>
                                    <span class="px-1.5 py-0.5 rounded bg-emerald-100 text-[#00563f] text-[9px] font-bold uppercase flex-shrink-0">
                                        {{ auth()->user()->isAdmin() ? 'Admin' : 'Member' }}
                                    </span>
                                </div>
                                <div class="text-[10px] text-stone-500 truncate">{{ auth()->user()->email }}</div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.profile.edit') : route('profile.edit') }}" class="text-center text-[11px] font-bold text-[#004734] bg-white hover:bg-emerald-50 border border-[#E8DFD1] py-1.5 rounded-xl transition shadow-sm">
                                <i class="fa-solid fa-user-pen mr-1 text-emerald_theme-600"></i>My Profile
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-[11px] font-bold text-rose-600 bg-white hover:bg-rose-50 border border-rose-200 py-1.5 rounded-xl transition shadow-sm">
                                    <i class="fa-solid fa-right-from-bracket mr-1"></i>Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="p-3.5 rounded-2xl bg-[#FAF7F2] border border-[#E8DFD1] space-y-2.5">
                        <div class="text-[11px] font-bold text-[#00281e]">Welcome to {{ $siteName }}</div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('login') }}" class="text-center text-xs font-bold text-emerald_theme-700 bg-white hover:bg-emerald-50 border border-emerald_theme-300 py-2 rounded-xl transition">
                                Sign In
                            </a>
                            <a href="{{ route('register') }}" class="text-center text-xs font-bold text-gold-300 bg-[#00563f] hover:bg-[#004734] py-2 rounded-xl transition shadow-sm">
                                Sign Up
                            </a>
                        </div>
                    </div>
                @endauth

                <!-- Collapsible Section 1: Explore Store -->
                <div class="space-y-1.5">
                    <button type="button" @click="openExplore = !openExplore" class="w-full flex items-center justify-between px-2 py-1 text-[10px] font-bold text-stone-500 hover:text-[#00563f] uppercase tracking-[0.16em] transition">
                        <span>Explore Store</span>
                        <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200" :class="{ 'rotate-180': openExplore }"></i>
                    </button>

                    <div x-show="openExplore" x-transition class="space-y-1 text-xs font-semibold">
                        <a href="{{ route('jewellery.home') }}" class="group flex items-center gap-3 px-2.5 py-2 rounded-xl transition-all {{ request()->routeIs('jewellery.home') || request()->is('/') ? 'bg-[#00563f] text-white font-bold shadow-sm' : 'text-[#004734] hover:bg-[#FAF7F2] hover:translate-x-0.5' }}">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('jewellery.home') || request()->is('/') ? 'bg-white/15 text-gold-300' : 'bg-[#FAF7F2] text-gold-600 border border-[#E8DFD1]' }}">
                                <i class="fa-solid fa-house text-[11px]"></i>
                            </span>
                            <span>Home</span>
                        </a>

                        <a href="{{ route('jewellery.products.index') }}" class="group flex items-center gap-3 px-2.5 py-2 rounded-xl transition-all {{ request()->routeIs('jewellery.products.*') ? 'bg-[#00563f] text-white font-bold shadow-sm' : 'text-[#004734] hover:bg-[#FAF7F2] hover:translate-x-0.5' }}">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('jewellery.products.*') ? 'bg-white/15 text-gold-300' : 'bg-[#FAF7F2] text-gold-600 border border-[#E8DFD1]' }}">
                                <i class="fa-solid fa-gem text-[11px]"></i>
                            </span>
                            <span>All Jewellery</span>
                        </a>

                        <a href="{{ route('jewellery.cash_cutting.index') }}" class="group flex items-center gap-3 px-2.5 py-2 rounded-xl transition-all {{ request()->routeIs('jewellery.cash_cutting.*') ? 'bg-[#00563f] text-white font-bold shadow-sm' : 'text-[#004734] hover:bg-[#FAF7F2] hover:translate-x-0.5' }}">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('jewellery.cash_cutting.*') ? 'bg-white/15 text-gold-300' : 'bg-[#FAF7F2] text-gold-600 border border-[#E8DFD1]' }}">
                                <i class="fa-solid fa-coins text-[11px]"></i>
                            </span>
                            <span>24K Cash Cutting Scheme</span>
                        </a>

                        <a href="{{ route('jewellery.old_gold.index') }}" class="group flex items-center gap-3 px-2.5 py-2 rounded-xl transition-all {{ request()->routeIs('jewellery.old_gold.*') ? 'bg-[#00563f] text-white font-bold shadow-sm' : 'text-[#004734] hover:bg-[#FAF7F2] hover:translate-x-0.5' }}">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('jewellery.old_gold.*') ? 'bg-white/15 text-gold-300' : 'bg-[#FAF7F2] text-gold-600 border border-[#E8DFD1]' }}">
                                <i class="fa-solid fa-scale-balanced text-[11px]"></i>
                            </span>
                            <span>Old Gold Rate Calculator</span>
                        </a>

                        <a href="{{ route('jewellery.calculator') }}" class="group flex items-center gap-3 px-2.5 py-2 rounded-xl transition-all {{ request()->routeIs('jewellery.calculator') ? 'bg-[#00563f] text-white font-bold shadow-sm' : 'text-[#004734] hover:bg-[#FAF7F2] hover:translate-x-0.5' }}">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('jewellery.calculator') ? 'bg-white/15 text-gold-300' : 'bg-[#FAF7F2] text-gold-600 border border-[#E8DFD1]' }}">
                                <i class="fa-solid fa-calculator text-[11px]"></i>
                            </span>
                            <span>Touch Price Calculator</span>
                        </a>

                        <a href="{{ route('jewellery.nearest_shops.index') }}" class="group flex items-center gap-3 px-2.5 py-2 rounded-xl transition-all {{ request()->routeIs('jewellery.nearest_shops.*') ? 'bg-[#00563f] text-white font-bold shadow-sm' : 'text-[#004734] hover:bg-[#FAF7F2] hover:translate-x-0.5' }}">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('jewellery.nearest_shops.*') ? 'bg-white/15 text-gold-300' : 'bg-[#FAF7F2] text-gold-600 border border-[#E8DFD1]' }}">
                                <i class="fa-solid fa-location-dot text-[11px]"></i>
                            </span>
                            <span>Nearest Partner Shops</span>
                        </a>

                        <a href="{{ route('jewellery.custom_design') }}" class="group flex items-center gap-3 px-2.5 py-2 rounded-xl transition-all {{ request()->routeIs('jewellery.custom_design') ? 'bg-[#00563f] text-white font-bold shadow-sm' : 'text-[#004734] hover:bg-[#FAF7F2] hover:translate-x-0.5' }}">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('jewellery.custom_design') ? 'bg-white/15 text-gold-300' : 'bg-[#FAF7F2] text-gold-600 border border-[#E8DFD1]' }}">
                                <i class="fa-solid fa-wand-magic-sparkles text-[11px]"></i>
                            </span>
                            <span>Custom Design</span>
                        </a>

                        <a href="{{ route('jewellery.cart') }}" class="group flex items-center justify-between px-2.5 py-2 rounded-xl transition-all {{ request()->routeIs('jewellery.cart') ? 'bg-[#00563f] text-white font-bold shadow-sm' : 'text-[#004734] hover:bg-[#FAF7F2] hover:translate-x-0.5' }}">
                            <span class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('jewellery.cart') ? 'bg-white/15 text-gold-300' : 'bg-[#FAF7F2] text-gold-600 border border-[#E8DFD1]' }}">
                                    <i class="fa-solid fa-bag-shopping text-[11px]"></i>
                                </span>
                                <span>Shopping Bag</span>
                            </span>
                            @if($cartCount > 0)
                                <span class="px-2 py-0.5 rounded-full bg-gold-500 text-stone-950 font-bold text-[10px]">{{ $cartCount }}</span>
                            @endif
                        </a>

                        @auth
                            <a href="{{ route('jewellery.my_orders') }}" class="group flex items-center gap-3 px-2.5 py-2 rounded-xl transition-all {{ request()->routeIs('jewellery.my_orders') ? 'bg-[#00563f] text-white font-bold shadow-sm' : 'text-[#004734] hover:bg-[#FAF7F2] hover:translate-x-0.5' }}">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('jewellery.my_orders') ? 'bg-white/15 text-gold-300' : 'bg-[#FAF7F2] text-gold-600 border border-[#E8DFD1]' }}">
                                    <i class="fa-solid fa-box-open text-[11px]"></i>
                                </span>
                                <span>My Orders</span>
                            </a>
                            <a href="{{ route('jewellery.inquiries.index') }}" class="group flex items-center gap-3 px-2.5 py-2 rounded-xl transition-all {{ request()->routeIs('jewellery.inquiries.*') ? 'bg-[#00563f] text-white font-bold shadow-sm' : 'text-[#004734] hover:bg-[#FAF7F2] hover:translate-x-0.5' }}">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('jewellery.inquiries.*') ? 'bg-white/15 text-gold-300' : 'bg-[#FAF7F2] text-gold-600 border border-[#E8DFD1]' }}">
                                    <i class="fa-solid fa-comments text-[11px]"></i>
                                </span>
                                <span>My Inquiries &amp; Chat</span>
                            </a>
                        @endauth

                        @if(auth()->check() && auth()->user()->isAdminOrCollaborator())
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-2.5 py-2 rounded-xl text-gold-900 bg-gold-50 hover:bg-gold-100 border border-gold-300 font-bold transition mt-1">
                                <span class="w-7 h-7 rounded-lg bg-gold-200/70 text-gold-800 flex items-center justify-center">
                                    <i class="fa-solid fa-gauge text-[11px]"></i>
                                </span>
                                <span>Admin Control Desk</span>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Collapsible & Searchable Section 2: Jewellery Categories -->
                <div class="pt-3 border-t border-[#E8DFD1] space-y-2.5">
                    <button type="button" @click="openCategories = !openCategories" class="w-full flex items-center justify-between px-2 py-1 text-[10px] font-bold text-stone-500 hover:text-[#00563f] uppercase tracking-[0.16em] transition">
                        <span>Categories ({{ $allNavCategories->count() }})</span>
                        <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200" :class="{ 'rotate-180': openCategories }"></i>
                    </button>

                    <div x-show="openCategories" x-transition class="space-y-2.5">
                        <!-- Live Category Search -->
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-stone-400 pointer-events-none">
                                <i class="fa-solid fa-magnifying-glass text-[10px]"></i>
                            </span>
                            <input type="text" x-model="catSearch" placeholder="Filter categories..." class="w-full pl-8 pr-3 py-1.5 bg-white border border-[#E8DFD1] rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-[#00563f] text-[#00281e]">
                        </div>

                        <div class="space-y-1 max-h-64 overflow-y-auto pr-1">
                            @foreach($allNavCategories as $cat)
                                <a x-show="catSearch === '' || '{{ strtolower(addslashes($cat->name)) }}'.includes(catSearch.toLowerCase())"
                                   href="{{ route('jewellery.products.index', ['category' => $cat->slug]) }}"
                                   class="group flex items-center justify-between px-2.5 py-2 rounded-xl bg-[#FAF7F2]/70 hover:bg-emerald_theme-50 text-[#003326] text-xs font-semibold border border-[#E8DFD1]/70 hover:border-emerald_theme-300 transition">
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-7 h-7 rounded-lg bg-white border border-[#E8DFD1] flex items-center justify-center text-gold-600 group-hover:bg-[#00563f] group-hover:text-gold-300 transition flex-shrink-0">
                                            <i class="fa-solid {{ $cat->icon ?? 'fa-gem' }} text-[11px]"></i>
                                        </span>
                                        <span class="truncate">{{ $cat->name }}</span>
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-[9px] text-stone-400 group-hover:text-[#00563f] group-hover:translate-x-0.5 transition-all"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Footer: WhatsApp Concierge -->
            <div class="p-4 border-t border-[#E8DFD1] bg-[#FAF7F2] flex-shrink-0">
                <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Hello RC Jewellery, I would like assistance with your collection.') }}" target="_blank" class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-[#00563f] to-[#003628] hover:from-[#004734] hover:to-[#00291e] text-white font-bold text-xs flex items-center justify-center gap-2 shadow-md transition">
                    <i class="fa-brands fa-whatsapp text-sm text-gold-300"></i>
                    <span>WhatsApp Concierge</span>
                </a>
            </div>
        </aside>
    </div>

    <!-- 3. FLASH MESSAGES -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald_theme-600 text-emerald_theme-900 rounded-2xl text-sm shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check text-emerald_theme-600 text-lg"></i>
                <div class="flex-1 font-semibold">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-center gap-3 p-4 bg-rose-50 border border-rose-300 text-rose-800 rounded-2xl text-sm shadow-sm" role="alert">
                <i class="fa-solid fa-circle-exclamation text-rose-600 text-lg"></i>
                <div class="flex-1 font-semibold">{{ session('error') }}</div>
            </div>
        @endif

        @php
            $isStoreCustomerView = !auth()->check() || !auth()->user()->isAdminOrCollaborator();
            $nearestSessionCollab = ($isStoreCustomerView && session('selected_collaborator_id'))
                ? \App\Models\Collaborator::with('area')->find(session('selected_collaborator_id'))
                : null;
        @endphp
        @if($nearestSessionCollab && !request()->routeIs('jewellery.custom_design'))
            <div id="nearest-shop-banner" class="mt-2 px-4 py-2.5 rounded-xl bg-white border border-[#EBE4D8] flex flex-wrap items-center justify-between gap-2 text-xs shadow-xs">
                <div class="flex items-center gap-2 text-[#003829]">
                    <i class="fa-solid fa-location-dot text-[#A68246]"></i>
                    <span>Nearest Partner Shop: <strong>{{ $nearestSessionCollab->shop_name }}</strong> ({{ $nearestSessionCollab->area?->name }}, {{ $nearestSessionCollab->area?->district }})</span>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('jewellery.products.index') }}" class="font-bold text-[#00563f] hover:underline">Browse Shop</a>
                    <a href="{{ route('jewellery.nearest_shops.index') }}" class="text-[#5e7368] hover:text-[#003829]">Change</a>
                </div>
            </div>
        @endif
    </div>

    <!-- 4. MAIN CONTENT -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- 5. ROYAL EMERALD & SILK CREAM FOOTER -->
    <!-- Editorial Trust Strip & Champagne Ivory Footer (Lumière Theme) -->
    <section class="mt-20 border-t border-b border-[#EBE4D8] bg-[#FCFBF9]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full border border-[#EBE4D8] bg-[#FAF7F2] flex items-center justify-center text-[#A68246] shrink-0">
                        <i class="fa-solid fa-rotate-left text-xs"></i>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-[#003829]">Old Gold Exchange</div>
                        <div class="text-[11px] text-[#4a5f54]">Instant live spot valuation</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full border border-[#EBE4D8] bg-[#FAF7F2] flex items-center justify-center text-[#A68246] shrink-0">
                        <i class="fa-solid fa-shield-halved text-xs"></i>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-[#003829]">Secure Payment</div>
                        <div class="text-[11px] text-[#4a5f54]">100% secure checkout</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full border border-[#EBE4D8] bg-[#FAF7F2] flex items-center justify-center text-[#A68246] shrink-0">
                        <i class="fa-regular fa-gem text-xs"></i>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-[#003829]">Exceptional Quality</div>
                        <div class="text-[11px] text-[#4a5f54]">BIS 916 HUID certified</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full border border-[#EBE4D8] bg-[#FAF7F2] flex items-center justify-center text-[#A68246] shrink-0">
                        <i class="fa-solid fa-headset text-xs"></i>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-[#003829]">Dedicated Support</div>
                        <div class="text-[11px] text-[#4a5f54]">{{ $phone }} • Concierge</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-[#F5F0E8] text-[#003829]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10">
                <!-- Brand Info -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-2">
                        <i class="fa-regular fa-gem text-[#A68246] text-base"></i>
                        <span class="font-serif text-2xl font-bold tracking-[0.14em] text-[#003829] uppercase">
                            {{ $siteName }}
                        </span>
                    </div>
                    <p class="text-[#4a5f54] text-xs sm:text-sm leading-relaxed max-w-sm">
                        {{ $siteTagline }}
                    </p>
                    <div class="p-3.5 bg-[#FCFBF9] border border-[#EBE4D8] rounded-xl text-xs space-y-1 max-w-sm">
                        <div class="text-[#A68246] font-semibold flex items-center gap-1.5">
                            <i class="fa-solid fa-certificate"></i> Touch 92 to Touch 105 Benchmarks
                        </div>
                        <p class="text-[#4a5f54] text-[11px] leading-relaxed">
                            Accredited Touch-based purity with transparent craftsmanship making charges. 100% BIS Hallmarked with HUID authentication.
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-1 text-[#4a5f54] text-sm">
                        <a href="tel:{{ $phone }}" aria-label="Call Store" class="w-8 h-8 rounded-full border border-[#EBE4D8] bg-[#FCFBF9] flex items-center justify-center hover:border-[#A68246] hover:text-[#003829] transition-colors">
                            <i class="fa-solid fa-phone text-xs"></i>
                        </a>
                        <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp Concierge" class="w-8 h-8 rounded-full border border-[#EBE4D8] bg-[#FCFBF9] flex items-center justify-center hover:border-[#A68246] hover:text-[#003829] transition-colors">
                            <i class="fa-brands fa-whatsapp text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Jewellery Categories -->
                <div>
                    <h3 class="text-[11px] font-bold text-[#003829] uppercase tracking-[0.18em] mb-4">Shop</h3>
                    <ul class="space-y-2.5 text-xs text-[#4a5f54]">
                        <li><a href="{{ route('jewellery.products.index') }}" class="text-[#003829] font-medium hover:text-[#A68246] transition-colors">All Jewellery</a></li>
                        @foreach($allNavCategories->take(6) as $c)
                            <li>
                                <a href="{{ route('jewellery.products.index', ['category' => $c->slug]) }}" class="hover:text-[#003829] transition-colors flex items-center justify-between">
                                    <span>{{ $c->name }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Special Schemes -->
                <div>
                    <h3 class="text-[11px] font-bold text-[#003829] uppercase tracking-[0.18em] mb-4">Services</h3>
                    <ul class="space-y-2.5 text-xs text-[#4a5f54]">
                        <li>
                            <a href="{{ route('jewellery.cash_cutting.index') }}" class="hover:text-[#003829] font-medium transition-colors flex items-center gap-1.5">
                                <i class="fa-solid fa-coins text-[#A68246] text-[10px]"></i>
                                <span>24K Cash Cutting (Spot Bhav)</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('jewellery.old_gold.index') }}" class="hover:text-[#003829] font-medium transition-colors flex items-center gap-1.5">
                                <i class="fa-solid fa-scale-balanced text-[#A68246] text-[10px]"></i>
                                <span>Old Gold Rate &amp; Exchange</span>
                            </a>
                        </li>
                        <li><a href="{{ route('jewellery.calculator') }}" class="hover:text-[#003829] transition-colors">Live Touch Calculator</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-[#003829] transition-colors">Account Sign In</a></li>
                    </ul>
                </div>

                <!-- Store & Concierge -->
                <div>
                    <h3 class="text-[11px] font-bold text-[#003829] uppercase tracking-[0.18em] mb-4">Visit Us</h3>
                    <p class="text-xs text-[#4a5f54] leading-relaxed">
                        {{ \App\Models\Setting::get('store_address', '402, Gold Souk Plaza, Zaveri Bazaar, Mumbai, Maharashtra 400002') }}
                    </p>
                    <div class="mt-4 space-y-2 text-xs text-[#003829]">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-phone text-[#A68246] text-[11px]"></i>
                            <span>{{ $phone }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-brands fa-whatsapp text-[#A68246] text-xs"></i>
                            <span>+{{ $whatsapp }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-[#E4DDD0] text-xs text-[#5e7368] flex flex-col sm:flex-row items-center justify-between gap-4">
                <p>&copy; {{ date('Y') }} {{ $siteName }}. Fine Jewellery &amp; Live Bullion.</p>
                <div class="flex items-center space-x-4">
                    <span>100% BIS Hallmarked Purity</span>
                    <span>•</span>
                    <a href="{{ route('jewellery.products.index') }}" class="hover:text-[#003829] transition-colors">Collections</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Client-Side Real-Time ponn.in Kerala Gold Rate API Sync -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isAutomation = @json(\App\Models\Setting::get('gold_rate_mode', 'automation') === 'automation');
            if (isAutomation && typeof fetch === 'function') {
                // Fetch directly from ponn.in API in client browser (falls back to local API if blocked)
                fetch('https://ponn.in/kerala_gold_rate_today.json')
                    .then(res => res.ok ? res.json() : null)
                    .catch(() => {
                        return fetch('{{ url("/api/kerala-gold-rate/today.json") }}').then(r => r.ok ? r.json() : null);
                    })
                    .then(data => {
                        if (data && data.rates && data.rates.k22 && data.rates.k22.per_gram) {
                            const k22 = Number(data.rates.k22.per_gram);
                            const pavan = Number(data.rates.k22.per_pavan || (k22 * 8));
                            const k24 = Number(data.rates.k24 ? data.rates.k24.per_gram : Math.round(k22 * (24 / 22)));
                            
                            const el22 = document.getElementById('ticker-rate-22k');
                            const elPavan = document.getElementById('ticker-rate-pavan');
                            const el24 = document.getElementById('ticker-rate-24k');
                            
                            if (el22) el22.textContent = '₹' + k22.toLocaleString('en-IN') + '/g';
                            if (elPavan) elPavan.textContent = '₹' + pavan.toLocaleString('en-IN');
                            if (el24) el24.textContent = '₹' + k24.toLocaleString('en-IN') + '/g';
                        }
                    })
                    .catch(() => {
                        // Gracefully keeps server-rendered rates
                    });
            }

            // Auto-fetch customer location once per session to recommend nearest shop within radius (customers only)
            const isCustomerView = @json(!auth()->check() || !auth()->user()->isAdminOrCollaborator());
            const locationAlreadyChecked = @json((bool) session('location_prompted', false));
            if (isCustomerView && !locationAlreadyChecked && navigator.geolocation && typeof fetch === 'function') {
                navigator.geolocation.getCurrentPosition(function(pos) {
                    fetch('{{ route('jewellery.customer_location.set') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            lat: pos.coords.latitude,
                            lng: pos.coords.longitude
                        })
                    }).catch(() => {});
                }, function() {
                    // User declined or unavailable; manual selector remains available at /nearest-jewellers
                }, { timeout: 6000 });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>