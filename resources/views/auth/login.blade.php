<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — {{ \App\Models\Setting::get('site_name', 'RC JEWELLERY') }}</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Cormorant Garamond"', 'serif'],
                    },
                    colors: {
                        gold: {
                            300: '#ebd27e',
                            400: '#d4af37',
                            500: '#c59b27',
                            600: '#b0841d',
                            700: '#8e6417',
                        },
                        emeraldDeep: {
                            800: '#004734',
                            900: '#00291e',
                            950: '#001711',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#001a13] via-[#00291e] to-[#0a1411] flex items-center justify-center p-4 sm:p-6 antialiased relative overflow-x-hidden">

    <!-- Subtle Ambient Glow -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-gold-500/10 blur-3xl"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-emerald-500/10 blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-4xl w-full bg-[#FFFDF9] rounded-3xl shadow-2xl border border-gold-400/30 overflow-hidden grid grid-cols-1 md:grid-cols-12">

        <!-- Left Luxury Showcase Panel -->
        <div class="md:col-span-5 bg-gradient-to-b from-[#003628] via-[#00241a] to-[#00140e] text-white p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden border-b md:border-b-0 md:border-r border-gold-400/20">
            <div class="absolute -right-12 -top-12 w-44 h-44 rounded-full border border-gold-400/15"></div>
            <div class="absolute -left-10 -bottom-10 w-36 h-36 rounded-full border border-gold-400/10"></div>

            <div class="relative z-10 space-y-5">
                <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-white/5 border border-gold-400/30 text-[10px] font-bold tracking-[0.2em] uppercase text-gold-300">
                    <i class="fa-solid fa-gem text-gold-400"></i>
                    <span>Fine Jewellery &amp; Bullion</span>
                </div>

                <div>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold tracking-wider text-gold-400 uppercase leading-tight">
                        {{ \App\Models\Setting::get('site_name', 'RC JEWELLERY') }}
                    </h1>
                    <p class="text-xs text-emerald-100/80 mt-2 leading-relaxed">
                        Timeless Kerala craftsmanship, transparent live bullion pricing, and BIS 916 hallmarked purity.
                    </p>
                </div>
            </div>

            <div class="relative z-10 mt-8 pt-6 border-t border-white/10 space-y-3 text-xs">
                <div class="flex items-center gap-3 text-emerald-100/90">
                    <span class="w-7 h-7 rounded-lg bg-gold-500/15 border border-gold-400/30 flex items-center justify-center text-gold-400 flex-shrink-0">
                        <i class="fa-solid fa-certificate text-[11px]"></i>
                    </span>
                    <span>100% BIS 916 HUID Hallmarked</span>
                </div>
                <div class="flex items-center gap-3 text-emerald-100/90">
                    <span class="w-7 h-7 rounded-lg bg-gold-500/15 border border-gold-400/30 flex items-center justify-center text-gold-400 flex-shrink-0">
                        <i class="fa-solid fa-chart-line text-[11px]"></i>
                    </span>
                    <span>Transparent Daily Metal Rates</span>
                </div>
                <div class="flex items-center gap-3 text-emerald-100/90">
                    <span class="w-7 h-7 rounded-lg bg-gold-500/15 border border-gold-400/30 flex items-center justify-center text-gold-400 flex-shrink-0">
                        <i class="fa-solid fa-shield-halved text-[11px]"></i>
                    </span>
                    <span>Secure Orders &amp; Insured Delivery</span>
                </div>
            </div>
        </div>

        <!-- Right Sign In Form Panel -->
        <div class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-center">
            <div class="mb-7">
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#00563f]">Member &amp; Admin Portal</span>
                <h2 class="font-serif text-3xl font-bold text-stone-900 mt-1">Welcome Back</h2>
                <p class="text-xs text-stone-500 mt-1">Sign in with your email and password to continue.</p>
            </div>

            @if(session('success'))
                <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl space-y-1">
                    @foreach($errors->all() as $error)
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5 text-xs">
                @csrf

                <div>
                    <label for="emailInput" class="block font-bold text-stone-700 mb-1.5">Email Address</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                        <input type="email" id="emailInput" name="email" required autocomplete="email" autofocus value="{{ old('email') }}" placeholder="you@example.com" class="w-full pl-10 pr-4 py-3 bg-white border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00563f]/30 focus:border-[#00563f] text-stone-900 text-xs transition shadow-sm">
                    </div>
                    @error('email') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="passwordInput" class="block font-bold text-stone-700 mb-1.5">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                            <i class="fa-solid fa-lock text-[11px]"></i>
                        </span>
                        <input type="password" id="passwordInput" name="password" required autocomplete="current-password" placeholder="Enter your password" class="w-full pl-10 pr-10 py-3 bg-white border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00563f]/30 focus:border-[#00563f] text-stone-900 text-xs transition shadow-sm">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-stone-700 transition" title="Show/Hide Password">
                            <i id="passwordEyeIcon" class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @error('password') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-3.5 h-3.5 accent-[#00563f] rounded" checked>
                        <span class="text-stone-600 font-medium">Keep me signed in</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-[#00563f] via-[#004734] to-[#003628] hover:from-[#004734] hover:to-[#00291e] text-gold-300 font-bold rounded-xl uppercase tracking-[0.15em] text-xs transition-all shadow-lg shadow-emerald-950/20 flex items-center justify-center gap-2">
                    <span>Sign In</span>
                    <i class="fa-solid fa-arrow-right text-[11px]"></i>
                </button>
            </form>

            <div class="mt-7 pt-5 border-t border-stone-200/80 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-stone-500">
                <p>
                    New here?
                    <a href="{{ route('register') }}" class="text-[#00563f] hover:underline font-bold">Create an Account</a>
                </p>
                <a href="{{ route('jewellery.home') }}" class="text-gold-700 hover:text-gold-600 font-semibold inline-flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>Back to Storefront</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('passwordEyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

</body>
</html>
