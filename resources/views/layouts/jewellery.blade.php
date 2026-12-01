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
<body class="bg-[#FAF7F2] text-[#00281e] antialiased font-sans flex flex-col min-h-screen selection:bg-emerald_theme-600 selection:text-white"
      x-data="{ sideMenu: false, catSearch: '', openExplore: true, openCategories: true }"
      x-effect="document.body.classList.toggle('overflow-hidden', sideMenu)">

    @php
        $siteName = \App\Models\Setting::get('site_name', 'RC JEWELLERY');
        $siteTagline = \App\Models\Setting::get('site_tagline', 'Exquisite Craftsmanship • Touch-Based Pricing • Gold Investment & Cash Cutting');
        $phone = \App\Models\Setting::get('support_phone', '+91 98765 43210');
        $whatsapp = \App\Models\Setting::get('whatsapp_number', '919876543210');
        
        $rate24k = \App\Models\MetalRate::getRate('gold', '24K');
        $rate22k = \App\Models\MetalRate::getRate('gold', '22K');
        $rate18k = \App\Models\MetalRate::getRate('gold', '18K');
        $rateSilver = \App\Models\MetalRate::getRate('silver', '999');
        $cashCutRate24k = \App\Models\MetalRate::getCashCuttingRate24k();
        $oldGoldBuyingRate24k = \App\Models\MetalRate::getOldGoldBuyingRate24k();

        $cartCount = count(session('jewellery_cart', []));
        $allNavCategories = \App\Models\JewelleryCategory::itemCategories()->where('is_active', true)->orderBy('sort_order')->get();
    @endphp

    <!-- 1. LIVE GOLD & BULLION TOP TICKER BAR (ponn.in KERALA GOLD RATE API) -->
    <div class="bg-[#00281e] text-gold-300 text-xs py-2 px-4 border-b border-[#001c15]">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 overflow-x-auto whitespace-nowrap py-0.5 scrollbar-none text-[11px] sm:text-xs">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald_theme-700 text-emerald-100 font-semibold border border-emerald_theme-500/50">
                    <span class="w-2 h-2 rounded-full bg-gold-400 animate-ping"></span>
                    @if(\App\Models\Setting::get('gold_rate_mode', 'automation') === 'manual')
                        OFFICIAL BOARD RATES (LIVE)
                    @else
                        KERALA BULLION LIVE (ponn.in)
                    @endif
                </span>
                <span class="text-stone-300">22K: <strong class="text-gold-300 font-bold" id="ticker-rate-22k">₹{{ number_format($rate22k) }}/g</strong></span>
                <span class="text-emerald_theme-700">|</span>
                <span class="text-emerald-300 font-medium">22K 1 Pavan: <strong class="text-gold-300 font-extrabold bg-[#001711] px-1.5 py-0.5 rounded border border-emerald_theme-700" id="ticker-rate-pavan">₹{{ number_format($rate22k * 8) }}</strong></span>
                <span class="text-emerald_theme-700">|</span>
                <span class="text-stone-300">24K Pure: <strong class="text-gold-300 font-bold" id="ticker-rate-24k">₹{{ number_format($rate24k) }}/g</strong></span>
                <span class="text-emerald_theme-700">|</span>
                <span class="text-emerald-300">24K Cash Bhav: <strong class="text-white font-bold bg-emerald_theme-700 px-1.5 py-0.5 rounded">₹{{ number_format($cashCutRate24k) }}/g</strong></span>
                <span class="text-emerald_theme-700">|</span>
                <span class="text-stone-300">Old Gold: <strong class="text-gold-300 font-bold">₹{{ number_format($oldGoldBuyingRate24k) }}/g</strong></span>
            </div>

            <div class="flex items-center gap-4 text-[11px] sm:text-xs">
                <a href="{{ route('jewellery.cash_cutting.index') }}" class="text-gold-300 hover:text-white font-semibold flex items-center gap-1">
                    <i class="fa-solid fa-coins text-gold-400"></i>
                    <span>Cash Cutting</span>
                </a>
                <a href="{{ route('jewellery.old_gold.index') }}" class="text-gold-300 hover:text-white font-semibold flex items-center gap-1">
                    <i class="fa-solid fa-scale-balanced text-gold-400"></i>
                    <span>Old Gold Calc</span>
                </a>
                {{-- PAUSED: Investment Scheme
                <a href="{{ route('jewellery.scheme.index') }}" class="text-emerald-100 hover:text-white font-bold bg-emerald_theme-700/80 px-2 py-0.5 rounded-full border border-emerald_theme-500/50">
                    <i class="fa-solid fa-piggy-bank mr-1 text-gold-400"></i>Investment Scheme
                </a>
                --}}
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="bg-gold-500 hover:bg-gold-400 text-stone-950 px-2.5 py-0.5 rounded font-bold text-[11px]">
                            <i class="fa-solid fa-gauge mr-1"></i>Admin Desk
                        </a>
                    @else
                        <span class="text-gold-300 font-semibold text-[11px]"><i class="fa-solid fa-user-check mr-1 text-gold-400"></i>{{ auth()->user()->name }}</span>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-gold-300 hover:text-white font-semibold text-[11px] transition-colors flex items-center gap-1">
                        <i class="fa-regular fa-user text-[10px]"></i>
                        <span>Sign In</span>
                    </a>
                    <a href="{{ route('register') }}" class="bg-gold-500 hover:bg-gold-400 text-stone-950 px-2.5 py-0.5 rounded font-bold text-[11px] transition-colors">
                        Sign Up
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- 2. MAIN HEADER: SILK CREAM CANVAS WITH ROYAL EMERALD BRANDING -->
    <header class="bg-[#FFFDF9]/95 backdrop-blur-md sticky top-0 z-40 border-b border-[#E8DFD1] shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Side Menu Bar Toggle Button (All Screens) -->
                <div class="flex items-center gap-3">
                    <button type="button" @click="sideMenu = true" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-[#FAF7F2] hover:bg-emerald_theme-50 text-[#004734] border border-[#E8DFD1] transition-colors shadow-sm" title="Open Side Menu" aria-label="Open Side Menu">
                        <i class="fa-solid fa-bars text-base"></i>
                    </button>

                    <!-- Brand Logo: Emerald & Gold on Silk Cream -->
                    <a href="{{ route('jewellery.home') }}" class="flex items-center gap-3 group">
                        <span class="hidden sm:flex w-10 h-10 rounded-xl bg-gradient-to-br from-[#00563f] to-[#00291e] text-gold-300 items-center justify-center border border-gold-400/50 shadow-md group-hover:scale-105 transition-transform">
                            <i class="fa-solid fa-crown text-sm"></i>
                        </span>
                        <div class="flex flex-col items-start">
                            <span class="font-serif text-xl sm:text-3xl font-bold tracking-[0.14em] text-emerald_theme-700 group-hover:text-emerald_theme-900 transition-colors uppercase leading-none">
                                {{ $siteName }}
                            </span>
                            <span class="text-[9px] sm:text-[10px] tracking-[0.26em] text-gold-700 font-bold uppercase mt-1">
                                FINE JEWELLERY &amp; TOUCH BULLION
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-5 lg:space-x-6 text-sm font-semibold whitespace-nowrap">
                    <a href="{{ route('jewellery.home') }}" class="text-[#004734] hover:text-emerald_theme-600 transition-colors {{ request()->routeIs('jewellery.home') || request()->is('/') ? 'text-emerald_theme-600 font-bold border-b-2 border-emerald_theme-600 pb-0.5' : '' }}">
                        Home
                    </a>

                    <!-- Jewellery Item Categories Dropdown -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="flex items-center gap-1.5 text-[#004734] hover:text-emerald_theme-600 py-2 transition-colors">
                            <span class="font-semibold text-emerald_theme-600"><i class="fa-solid fa-gem text-gold-600 mr-1"></i>Categories</span>
                            <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-2"
                             class="absolute top-full left-0 w-80 bg-[#FFFDF9] rounded-2xl shadow-2xl border border-emerald_theme-600/30 py-3 px-3 z-50 max-h-[480px] overflow-y-auto">
                            <div class="text-[11px] font-bold tracking-wider text-emerald_theme-700 uppercase px-2 py-1 mb-1 border-b border-[#E8DFD1] flex items-center justify-between">
                                <span>Shop By Category</span>
                                <span class="text-[10px] text-stone-400">View All</span>
                            </div>
                            <div class="grid grid-cols-1 gap-1">
                                @foreach($allNavCategories as $cat)
                                    <a href="{{ route('jewellery.products.index', ['category' => $cat->slug]) }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-[#FAF7F2] group transition-colors">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-8 h-8 rounded-lg bg-emerald_theme-50 text-emerald_theme-700 flex items-center justify-center border border-emerald_theme-200 group-hover:bg-[#00563f] group-hover:text-white transition-colors">
                                                <i class="fa-solid {{ $cat->icon ?? 'fa-gem' }} text-xs"></i>
                                            </span>
                                            <div>
                                                <div class="text-[#003326] font-bold text-xs group-hover:text-emerald_theme-600">{{ $cat->name }}</div>
                                                <div class="text-[10px] text-stone-500 line-clamp-1">{{ $cat->description }}</div>
                                            </div>
                                        </div>
                                        <i class="fa-solid fa-chevron-right text-[10px] text-stone-400 group-hover:text-emerald_theme-600 group-hover:translate-x-0.5 transition-all"></i>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- PAUSED: Gold Investment Scheme
                    <a href="{{ route('jewellery.scheme.index') }}" class="text-[#004734] hover:text-emerald_theme-600 flex items-center gap-1.5 transition-colors {{ request()->routeIs('jewellery.scheme.*') ? 'text-emerald_theme-600 font-bold border-b-2 border-emerald_theme-600 pb-0.5' : '' }}">
                        <i class="fa-solid fa-piggy-bank text-gold-600"></i>
                        <span>Investment Scheme</span>
                    </a>
                    --}}

                    <!-- 24K Cash Cutting Scheme -->
                    <a href="{{ route('jewellery.cash_cutting.index') }}" class="text-[#004734] hover:text-emerald_theme-600 flex items-center gap-1.5 transition-colors {{ request()->routeIs('jewellery.cash_cutting.*') ? 'text-emerald_theme-600 font-bold border-b-2 border-emerald_theme-600 pb-0.5' : '' }}">
                        <i class="fa-solid fa-coins text-gold-600"></i>
                        <span>Cash Cutting (24K)</span>
                    </a>

                    <!-- Old Gold Calculator -->
                    <a href="{{ route('jewellery.old_gold.index') }}" class="text-[#004734] hover:text-emerald_theme-600 flex items-center gap-1.5 transition-colors {{ request()->routeIs('jewellery.old_gold.*') ? 'text-emerald_theme-600 font-bold border-b-2 border-emerald_theme-600 pb-0.5' : '' }}">
                        <i class="fa-solid fa-scale-balanced text-gold-600"></i>
                        <span>Old Gold Rate</span>
                    </a>
                </nav>

                <!-- Header Actions -->
                <div class="flex items-center space-x-3 sm:space-x-4">
                    <!-- WhatsApp Concierge -->
                    <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Hello RC Jewellery, I am inquiring about jewellery / 24K cash cutting / investment scheme.') }}" target="_blank" class="hidden sm:flex items-center gap-1.5 text-xs font-bold text-white bg-emerald_theme-600 hover:bg-emerald_theme-700 px-3.5 py-1.5 rounded-full transition-colors shadow">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Concierge</span>
                    </a>

                    <!-- Cart -->
                    <a href="{{ route('jewellery.cart') }}" class="relative p-2 text-[#004734] hover:text-emerald_theme-600 transition-colors">
                        <i class="fa-solid fa-bag-shopping text-xl"></i>
                        @if($cartCount > 0)
                            <span class="absolute top-0 right-0 bg-gold-500 text-stone-950 font-bold text-[10px] w-5 h-5 rounded-full flex items-center justify-center border-2 border-white animate-pulse">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <div class="relative" x-data="{ userMenu: false }">
                            <button @click="userMenu = !userMenu" class="flex items-center gap-2 text-xs font-semibold text-[#004734] hover:text-emerald_theme-600 bg-[#FAF7F2] hover:bg-[#F5EFEB] px-3 py-1.5 rounded-full border border-emerald_theme-300">
                                <i class="fa-solid fa-user-circle text-gold-600 text-sm"></i>
                                <span class="max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                            </button>
                            <div x-show="userMenu" @click.away="userMenu = false" x-cloak class="absolute right-0 mt-2 w-52 bg-[#FFFDF9] rounded-2xl shadow-xl border border-emerald_theme-600/30 py-1.5 z-50 text-xs text-[#00281e]">
                                <div class="px-3 py-2 border-b border-[#E8DFD1] font-semibold text-emerald_theme-800">
                                    {{ auth()->user()->name }}
                                    <div class="text-[10px] text-stone-500 font-normal">{{ auth()->user()->email }}</div>
                                </div>
                                <a href="{{ auth()->user()->isAdmin() ? route('admin.profile.edit') : route('profile.edit') }}" class="block px-3 py-2 text-[#004734] hover:bg-[#FAF7F2] font-semibold">
                                    <i class="fa-solid fa-user-pen mr-1.5 text-emerald_theme-600"></i>My Profile (Edit)
                                </a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-gold-800 hover:bg-[#FAF7F2] font-bold">
                                        <i class="fa-solid fa-gauge mr-1.5 text-gold-600"></i>Admin Control Desk
                                    </a>
                                    {{-- PAUSED: Investment Scheme Admin Link
                                    <a href="{{ route('admin.schemes.index') }}" class="block px-3 py-2 text-stone-700 hover:bg-[#FAF7F2]">
                                        <i class="fa-solid fa-id-card mr-1.5 text-emerald_theme-600"></i>Investment Accounts (KYC)
                                    </a>
                                    --}}
                                    <a href="{{ route('admin.cash_cutting.index') }}" class="block px-3 py-2 text-stone-700 hover:bg-[#FAF7F2]">
                                        <i class="fa-solid fa-coins mr-1.5 text-gold-600"></i>24K Cash Cutting Orders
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
                            <a href="{{ route('login') }}" class="text-xs font-bold text-emerald_theme-700 hover:text-emerald_theme-900 bg-[#FAF7F2] border border-emerald_theme-300 py-1.5 px-3 rounded-full transition">
                                Sign In
                            </a>
                            <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center gap-1 text-xs font-bold text-white bg-emerald_theme-700 hover:bg-emerald_theme-800 py-1.5 px-3.5 rounded-full transition shadow-sm">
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

                        @if(auth()->check() && auth()->user()->isAdmin())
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
    </div>

    <!-- 4. MAIN CONTENT -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- 5. ROYAL EMERALD & SILK CREAM FOOTER -->
    <footer class="bg-[#00241b] text-stone-300 mt-20 border-t border-gold-600/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10">
                <!-- Brand Info -->
                <div class="lg:col-span-2 space-y-4">
                    <span class="font-serif text-3xl font-bold tracking-widest text-gold-400 uppercase">
                        {{ $siteName }}
                    </span>
                    <p class="text-stone-300 text-xs sm:text-sm leading-relaxed max-w-sm">
                        {{ $siteTagline }}
                    </p>
                    <div class="p-3.5 bg-[#001f17] border border-emerald_theme-700 rounded-2xl text-xs space-y-1">
                        <div class="text-gold-300 font-bold flex items-center gap-1.5">
                            <i class="fa-solid fa-certificate text-gold-400"></i> Touch 92 to Touch 105 Benchmarks
                        </div>
                        <p class="text-stone-300 text-[11px]">
                            Accredited Touch-based purity with transparent craftsmanship making charges. 100% BIS Hallmarked with HUID authentication.
                        </p>
                    </div>
                </div>

                <!-- Jewellery Categories -->
                <div>
                    <h3 class="font-serif text-base font-bold text-gold-400 uppercase tracking-wider mb-4">Jewellery Categories</h3>
                    <ul class="space-y-2 text-xs">
                        @foreach($allNavCategories->take(6) as $c)
                            <li>
                                <a href="{{ route('jewellery.products.index', ['category' => $c->slug]) }}" class="hover:text-gold-300 transition-colors flex items-center justify-between text-stone-300">
                                    <span>{{ $c->name }}</span>
                                    <i class="fa-solid fa-arrow-right text-[9px] text-gold-500/70"></i>
                                </a>
                            </li>
                        @endforeach
                        <li><a href="{{ route('jewellery.products.index') }}" class="text-gold-400 hover:underline">All Jewellery &rarr;</a></li>
                    </ul>
                </div>

                <!-- Special Schemes -->
                <div>
                    <h3 class="font-serif text-base font-bold text-gold-400 uppercase tracking-wider mb-4">Schemes & Services</h3>
                    <ul class="space-y-2.5 text-xs text-stone-300">
                        {{-- PAUSED: Footer Investment Scheme
                        <li>
                            <a href="{{ route('jewellery.scheme.index') }}" class="text-white hover:text-gold-300 font-semibold flex items-center gap-1.5">
                                <i class="fa-solid fa-piggy-bank text-gold-400"></i>
                                <span>Swarna Nidhi Scheme (11+1)</span>
                            </a>
                        </li>
                        --}}
                        <li>
                            <a href="{{ route('jewellery.cash_cutting.index') }}" class="text-white hover:text-gold-300 font-semibold flex items-center gap-1.5">
                                <i class="fa-solid fa-coins text-gold-400"></i>
                                <span>24K Cash Cutting (Spot Bhav)</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('jewellery.old_gold.index') }}" class="text-white hover:text-gold-300 font-semibold flex items-center gap-1.5">
                                <i class="fa-solid fa-scale-balanced text-gold-400"></i>
                                <span>Old Gold Rate & Exchange</span>
                            </a>
                        </li>
                        <li><a href="{{ route('jewellery.calculator') }}" class="hover:text-gold-300">Live Touch Calculator</a></li>
                    </ul>
                </div>

                <!-- Contact & Store -->
                <div>
                    <h3 class="font-serif text-base font-bold text-gold-400 uppercase tracking-wider mb-4">Store Location</h3>
                    <p class="text-xs text-stone-300 leading-relaxed">
                        {{ \App\Models\Setting::get('store_address', '402, Gold Souk Plaza, Zaveri Bazaar, Mumbai, Maharashtra 400002') }}
                    </p>
                    <div class="mt-4 space-y-2 text-xs">
                        <div class="flex items-center gap-2 text-stone-200">
                            <i class="fa-solid fa-phone text-gold-400"></i>
                            <span>{{ $phone }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-stone-200">
                            <i class="fa-brands fa-whatsapp text-emerald-400"></i>
                            <span>+{{ $whatsapp }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-emerald_theme-800 text-center text-xs text-stone-400 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p>&copy; {{ date('Y') }} {{ $siteName }}. Royal Emerald & Silk Cream Haute Joaillerie.</p>
                <div class="flex items-center space-x-4">
                    <span>100% BIS Hallmarked Purity</span>
                    <span>•</span>
                    <a href="{{ route('login') }}" class="text-gold-400 hover:underline">Account Sign In</a>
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
        });
    </script>

    @stack('scripts')
</body>
</html>