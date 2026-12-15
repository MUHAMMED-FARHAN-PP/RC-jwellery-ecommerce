<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - {{ \App\Models\Setting::get('site_name', 'RC JEWELLERY') }}</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
    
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
                        emerald_theme: {
                            50: '#edf7f4',
                            100: '#d5eee5',
                            200: '#aedccf',
                            500: '#007556',
                            600: '#00563f', // USER PRIMARY COLOR
                            700: '#004734',
                            800: '#00392a',
                            900: '#00291e',
                            950: '#001912',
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
                            900: '#4a320b',
                            950: '#2b1c05',
                        },
                        onyx: {
                            900: '#111916',
                            950: '#09110e',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .admin-card {
            background-color: #FFFDF9;
            border-color: #E8DFD1;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#FAF7F2] text-[#00281e] antialiased font-sans flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }">

    @php
        $siteName = \App\Models\Setting::get('site_name', 'RC JEWELLERY');
        $rate22k = \App\Models\MetalRate::getRate('gold', '22K');
        $rate24k = \App\Models\MetalRate::getRate('gold', '24K');
        $cashCut24k = \App\Models\MetalRate::getCashCuttingRate24k();
    @endphp

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm lg:hidden"></div>

    <!-- SIDEBAR WITH #00563f ROYAL EMERALD THEME -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed lg:static inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-[#002b20] via-[#001f17] to-[#00140f] text-stone-300 flex flex-col transition-transform duration-300 ease-in-out lg:translate-x-0 border-r border-gold-500/20 shadow-2xl">
        <!-- Brand Header -->
        <div class="h-20 flex items-center justify-between px-6 border-b border-gold-500/20 bg-[#001811]/60">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-gold-400 to-gold-600 text-[#001f17] flex items-center justify-center shadow-md">
                    <i class="fa-solid fa-crown text-sm"></i>
                </span>
                <div class="flex flex-col">
                    <span class="font-serif text-xl font-bold tracking-widest text-gold-300 uppercase leading-none">
                        {{ $siteName }}
                    </span>
                    <span class="text-[9px] tracking-[0.22em] text-emerald-300 font-bold uppercase mt-1">
                        ADMIN DESK • EMERALD
                    </span>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-stone-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Live Rate Mini Box in Sidebar -->
        <div class="p-3.5 mx-3 my-3 bg-emerald_theme-900/90 rounded-2xl border border-emerald_theme-700 text-xs">
            <div class="flex items-center justify-between text-[11px] mb-1">
                <span class="text-emerald-200 font-semibold">24K Cash Cut:</span>
                <span class="text-white font-bold">₹{{ number_format($cashCut24k) }}/g</span>
            </div>
            <div class="flex items-center justify-between text-[11px]">
                <span class="text-stone-300">22K Today:</span>
                <span class="text-gold-400 font-bold">₹{{ number_format($rate22k) }}/g</span>
            </div>
            @if(auth()->user()?->isSuperAdmin())
            <a href="{{ route('admin.metal-rates.index') }}" class="block text-center mt-2 text-[10px] bg-emerald_theme-800 hover:bg-emerald_theme-700 text-gold-300 py-1 rounded-lg font-bold">
                Update Daily Rates &rarr;
            </a>
            @endif
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-3 py-1 space-y-1 overflow-y-auto text-xs">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-emerald_theme-600 text-white font-bold shadow' : 'hover:bg-emerald_theme-900 text-stone-300' }}">
                <i class="fa-solid fa-chart-pie w-4 text-center text-gold-400"></i>
                <span>Dashboard Overview</span>
            </a>

            @if(auth()->user()?->isSuperAdmin())
                <!-- 1. Metal & Gram Rates -->
                <a href="{{ route('admin.metal-rates.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors {{ request()->routeIs('admin.metal-rates.*') ? 'bg-emerald_theme-600 text-white font-bold shadow' : 'hover:bg-emerald_theme-900 text-stone-300' }}">
                    <i class="fa-solid fa-coins w-4 text-center text-amber-400"></i>
                    <span>Metal & Gram Rates</span>
                </a>

                <!-- 2. Touch Categories & Making Charges (Super Admin Only) -->
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-emerald_theme-600 text-white font-bold shadow' : 'hover:bg-emerald_theme-900 text-stone-300' }}">
                    <i class="fa-solid fa-stamp w-4 text-center text-gold-400"></i>
                    <span>Touch 92—105 & Making</span>
                </a>
            @endif

            <!-- 3. Jewellery Products Inventory -->
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-emerald_theme-600 text-white font-bold shadow' : 'hover:bg-emerald_theme-900 text-stone-300' }}">
                <i class="fa-solid fa-gem w-4 text-center text-emerald-400"></i>
                <span>{{ auth()->user()?->isCollaborator() ? 'My Touch-Base Jewellery' : 'Jewellery Inventory' }}</span>
            </a>

            @if(auth()->user()?->isSuperAdmin())
                <!-- 5. 24K Cash Cutting Scheme -->
                <a href="{{ route('admin.cash_cutting.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors {{ request()->routeIs('admin.cash_cutting.*') ? 'bg-emerald_theme-600 text-white font-bold shadow' : 'hover:bg-emerald_theme-900 text-stone-300' }}">
                    <i class="fa-solid fa-vault w-4 text-center text-yellow-400"></i>
                    <span>24K Cash Cutting Orders</span>
                </a>
            @endif

            <!-- 6. Old Gold Rate & Exchange -->
            <a href="{{ route('admin.old_gold.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors {{ request()->routeIs('admin.old_gold.*') ? 'bg-emerald_theme-600 text-white font-bold shadow' : 'hover:bg-emerald_theme-900 text-stone-300' }}">
                <i class="fa-solid fa-scale-balanced w-4 text-center text-blue-400"></i>
                <span>Old Gold Rate & Exchange</span>
            </a>

            <!-- 7. Customer Orders -->
            <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-emerald_theme-600 text-white font-bold shadow' : 'hover:bg-emerald_theme-900 text-stone-300' }}">
                <i class="fa-solid fa-bag-shopping w-4 text-center text-indigo-400"></i>
                <span>Customer Orders</span>
            </a>

            <!-- 8. Customer Inquiries -->
            <a href="{{ route('admin.inquiries.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors {{ request()->routeIs('admin.inquiries.*') ? 'bg-emerald_theme-600 text-white font-bold shadow' : 'hover:bg-emerald_theme-900 text-stone-300' }}">
                <i class="fa-solid fa-comments w-4 text-center text-teal-400"></i>
                <span>Inquiries & Quotes</span>
            </a>

            @if(auth()->user()?->isSuperAdmin())
                <!-- Area Collaborators (1 per Kerala Area) -->
                <a href="{{ route('admin.collaborators.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors {{ request()->routeIs('admin.collaborators.*') ? 'bg-emerald_theme-600 text-white font-bold shadow' : 'hover:bg-emerald_theme-900 text-stone-300' }}">
                    <i class="fa-solid fa-store w-4 text-center text-gold-400"></i>
                    <span>Area Collaborators</span>
                </a>

                <!-- Super Admin Commissions -->
                <a href="{{ route('admin.commissions.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors {{ request()->routeIs('admin.commissions.*') ? 'bg-emerald_theme-600 text-white font-bold shadow' : 'hover:bg-emerald_theme-900 text-stone-300' }}">
                    <i class="fa-solid fa-hand-holding-dollar w-4 text-center text-emerald-400"></i>
                    <span>Commissions & Payouts</span>
                </a>

                <!-- 9. Store Settings -->
                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-emerald_theme-600 text-white font-bold shadow' : 'hover:bg-emerald_theme-900 text-stone-300' }}">
                    <i class="fa-solid fa-sliders w-4 text-center text-stone-400"></i>
                    <span>Store Settings & GST</span>
                </a>
            @endif

            <!-- 10. Admin Profile -->
            <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition-colors {{ request()->routeIs('admin.profile.*') ? 'bg-emerald_theme-600 text-white font-bold shadow' : 'hover:bg-emerald_theme-900 text-stone-300' }}">
                <i class="fa-solid fa-user-pen w-4 text-center text-gold-400"></i>
                <span>{{ auth()->user()?->isCollaborator() ? 'Shop Profile' : 'Admin Profile' }}</span>
            </a>
        </nav>

        <!-- Footer -->
        <div class="p-4 border-t border-emerald_theme-800/80 text-xs space-y-2">
            <a href="{{ route('jewellery.home') }}" target="_blank" class="w-full flex items-center justify-center gap-2 py-2 px-3 rounded-xl bg-emerald_theme-900 hover:bg-emerald_theme-600 text-gold-300 hover:text-white transition-colors font-bold">
                <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                <span>View Storefront</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-1 text-stone-400 hover:text-rose-400 text-[11px] transition-colors">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN BODY -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Navbar -->
        <header class="h-20 bg-[#FFFDF9]/95 backdrop-blur-md border-b border-[#E8DFD1] px-4 sm:px-8 flex items-center justify-between flex-shrink-0 shadow-[0_2px_12px_-4px_rgba(0,40,30,0.06)]">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden text-[#004734] hover:text-emerald_theme-600 p-2">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <div>
                    <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#00281e]">
                        @yield('page_title', 'Dashboard')
                    </h2>
                    <div class="text-[11px] text-gold-700 font-medium hidden sm:block">
                        RC Jewellery Administration • Royal Emerald &amp; Gold Atelier
                    </div>
                </div>
            </div>

            <!-- Top Actions -->
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald_theme-50 border border-emerald_theme-200 text-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald_theme-600 animate-pulse"></span>
                    <span class="text-emerald_theme-800 font-semibold">24K Cash Cut:</span>
                    <strong class="text-emerald_theme-950 font-bold">₹{{ number_format($cashCut24k) }}/g</strong>
                </div>

                <a href="{{ route('admin.metal-rates.index') }}" class="px-3 py-1.5 bg-emerald_theme-600 hover:bg-emerald_theme-700 text-white font-bold rounded-xl text-xs flex items-center gap-1.5 transition-colors shadow">
                    <i class="fa-solid fa-coins text-gold-300"></i>
                    <span>Edit Rates</span>
                </a>

                <!-- User Avatar -->
                <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2 pl-2 border-l border-[#E8DFD1] text-xs group" title="Edit Admin Profile">
                    <img src="{{ auth()->user()?->avatarUrl() }}" alt="Admin" class="w-8 h-8 rounded-full object-cover border border-gold-400/60 shadow-sm bg-emerald_theme-600">
                    <div class="hidden md:block">
                        <div class="font-bold text-[#00281e] group-hover:text-emerald_theme-700 leading-tight">{{ auth()->user()->name ?? 'Administrator' }}</div>
                        <div class="text-[10px] text-gold-700 font-medium">Edit Profile</div>
                    </div>
                </a>
            </div>
        </header>

        <!-- Flash alerts -->
        <div class="px-4 sm:px-8 pt-4">
            @if(session('success'))
                <div class="p-3.5 bg-emerald-50 border border-emerald_theme-600 text-emerald_theme-900 rounded-2xl text-xs flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald_theme-600 text-sm"></i>
                    <span class="font-bold">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-3.5 bg-rose-50 border border-rose-300 text-rose-800 rounded-2xl text-xs flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-sm"></i>
                    <span class="font-bold">{{ session('error') }}</span>
                </div>
            @endif
        </div>

        <!-- Scrollable Content -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-8">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
