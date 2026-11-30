<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun Baru - EDUfisika</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">

    <!-- Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-display {
            font-family: 'Outfit', sans-serif;
        }
        .font-voxel {
            font-family: 'Silkscreen', cursive, sans-serif;
        }

        /* Cosmic Orbit Animations */
        @keyframes orbit-spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes sparkle-pulse {
            0%, 100% { opacity: 0.4; transform: scale(0.9); }
            50% { opacity: 1; transform: scale(1.1); }
        }
        .animate-orbit {
            animation: orbit-spin 60s linear infinite;
        }
        .animate-sparkle {
            animation: sparkle-pulse 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="min-h-screen bg-[#EBF3FB] text-slate-800 antialiased relative overflow-x-hidden flex items-center justify-center p-4 sm:p-6 lg:p-10">

    <!-- ========================================================================= -->
    <!-- BACKGROUND ART: FLUID COSMIC PHYSICS THEME (Matches Mockup)               -->
    <!-- ========================================================================= -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        
        <!-- Soft Ambient Gradients -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-[#78A9DF]/25 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-32 -right-32 w-[32rem] h-[32rem] bg-[#E9B65F]/20 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/4 w-72 h-72 bg-[#789B91]/15 rounded-full blur-2xl"></div>

        <!-- Top-Right Planetary Atom Orbits (Vector Graphic) -->
        <svg class="absolute -top-12 -right-12 w-[34rem] h-[34rem] opacity-35 animate-orbit" viewBox="0 0 500 500" fill="none">
            <!-- Elliptical Orbit Rings -->
            <ellipse cx="250" cy="250" rx="220" ry="80" stroke="#173F70" stroke-width="1.8" transform="rotate(-25 250 250)" />
            <ellipse cx="250" cy="250" rx="200" ry="75" stroke="#78A9DF" stroke-width="1.5" stroke-dasharray="4 4" transform="rotate(35 250 250)" />
            <ellipse cx="250" cy="250" rx="170" ry="60" stroke="#E9B65F" stroke-width="1.8" transform="rotate(75 250 250)" />
            
            <!-- Planetary Orbit Nodes -->
            <circle cx="450" cy="180" r="10" fill="#E9B65F" />
            <circle cx="80" cy="300" r="8" fill="#173F70" />
            <circle cx="340" cy="390" r="7" fill="#789B91" />
            <circle cx="250" cy="250" r="14" fill="#173F70" opacity="0.9" />
        </svg>

        <!-- Bottom-Right Fluid Organic Swirl (Matches Mockup Waves) -->
        <svg class="absolute bottom-0 right-0 w-[28rem] h-[18rem] opacity-75" viewBox="0 0 450 300" fill="none">
            <path d="M0 300C120 280 200 240 280 180C340 135 390 70 450 0V300H0Z" fill="#173F70" />
            <path d="M120 300C220 290 280 260 340 210C390 170 420 120 450 60V300H120Z" fill="#E9B65F" opacity="0.85" />
        </svg>

        <!-- Top-Left Soft Fluid Waves -->
        <svg class="absolute top-0 left-0 w-[24rem] h-[16rem] opacity-40" viewBox="0 0 400 250" fill="none">
            <path d="M0 0V180C70 160 130 110 210 120C280 130 330 90 400 0H0Z" fill="#78A9DF" />
        </svg>

        <!-- Sparkles / Stars -->
        <div class="absolute top-16 right-1/4 text-[#E9B65F] text-xl font-bold animate-sparkle">✦</div>
        <div class="absolute bottom-28 left-16 text-[#78A9DF] text-2xl font-bold animate-sparkle" style="animation-delay: 1.5s;">✦</div>
        <div class="absolute top-1/3 left-8 text-[#173F70] text-sm font-bold opacity-60">✦</div>
        <div class="absolute bottom-1/4 right-1/3 text-[#E9B65F] text-base font-bold animate-sparkle" style="animation-delay: 0.8s;">★</div>
    </div>

    <!-- ========================================================================= -->
    <!-- MAIN REGISTRATION CARD CONTAINER (Identical to User Mockup)                -->
    <!-- ========================================================================= -->
    <div class="relative z-10 w-full max-w-5xl bg-[#FAF7F2] rounded-3xl sm:rounded-[36px] shadow-[0_25px_70px_-15px_rgba(23,63,112,0.22)] border-2 border-white/80 overflow-hidden">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
            
            <!-- ----------------------------------------------------------------- -->
            <!-- LEFT HALF: ILLUSTRATION (Pixel Campus, Telescope, Atom, Books)   -->
            <!-- ----------------------------------------------------------------- -->
            <div class="lg:col-span-6 relative overflow-hidden bg-[#78A9DF]/10 flex items-center justify-center min-h-[300px] lg:min-h-[580px]">
                
                <!-- Cropped Pixel-Perfect Physics Academy Artwork -->
                <img 
                    src="{{ asset('images/auth-illustration.png') }}" 
                    alt="EDUfisika Academy Illustration" 
                    class="w-full h-full object-cover object-left select-none"
                >

                <!-- Subtle Inner Right Shadow to smoothly blend into form container -->
                <div class="absolute inset-y-0 right-0 w-8 bg-gradient-to-r from-transparent to-[#FAF7F2]/40 pointer-events-none hidden lg:block"></div>
            </div>

            <!-- ----------------------------------------------------------------- -->
            <!-- RIGHT HALF: REGISTRATION FORM (Clean, 2x2 Grid, Identical Layout) -->
            <!-- ----------------------------------------------------------------- -->
            <div class="lg:col-span-6 p-6 sm:p-10 lg:p-12 flex flex-col justify-between bg-[#FAF7F2]">
                
                <div>
                    <!-- Top Brand Header: Logo + Title + Acronym Subtitle -->
                    <div class="flex items-center justify-between mb-6">
                        <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                            <img 
                                src="{{ asset('images/logo-icon.png') }}" 
                                alt="Logo EDUfisika" 
                                class="w-10 h-10 object-contain group-hover:scale-105 transition-transform drop-shadow-xs"
                            >
                            <div>
                                <div class="font-display font-black text-2xl text-brand-navy tracking-tight leading-none">
                                    EDU<span class="text-brand-sky">fisika</span>
                                </div>
                                <p class="text-[9px] font-black text-brand-sage tracking-wider uppercase mt-1">
                                    Explorasi • Dalami • Uji
                                </p>
                            </div>
                        </a>

                        <!-- Return to Home Link -->
                        <a href="{{ url('/') }}" class="text-xs font-bold text-slate-500 hover:text-brand-navy flex items-center gap-1 transition-colors px-2.5 py-1 rounded-lg hover:bg-slate-200/50">
                            <span>Beranda</span>
                            <span class="text-sm">↗</span>
                        </a>
                    </div>

                    <!-- Welcome Title & Subtitle -->
                    <div class="space-y-2 mb-6">
                        <h1 class="font-display font-black text-3xl sm:text-4xl text-brand-navy tracking-tight">
                            Welcome!
                        </h1>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed max-w-md">
                            Mari bergabung dengan <strong class="text-brand-navy">EDUfisika</strong> untuk pengalaman belajar yang lebih seru!
                        </p>
                        <!-- Two-Tone Accent Pill Line (Sky Blue & Soft Gold) -->
                        <div class="pt-1">
                            <div class="w-16 h-1.5 rounded-full bg-gradient-to-r from-brand-sky via-brand-sky to-brand-gold"></div>
                        </div>
                    </div>

                    <!-- Error Alert (If Any) -->
                    @if ($errors->any())
                        <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                            <p class="font-bold mb-1 flex items-center gap-1.5">
                                <span>⚠️</span> Mohon periksa isian formulir:
                            </p>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- FORM -->
                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf

                        <!-- 2x2 INPUT GRID (Matches Mockup) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            
                            <!-- 1. Nama Lengkap -->
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <!-- User Icon -->
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                </span>
                                <input 
                                    id="name" 
                                    type="text" 
                                    name="name" 
                                    value="{{ old('name') }}" 
                                    required 
                                    autofocus 
                                    placeholder="Nama Lengkap" 
                                    class="w-full pl-10 pr-3.5 py-3 rounded-xl bg-white/90 border border-slate-200 text-xs sm:text-sm font-semibold text-brand-navy placeholder-slate-400 focus:outline-none focus:border-brand-navy focus:ring-2 focus:ring-brand-sky/20 transition-all shadow-2xs"
                                >
                            </div>

                            <!-- 2. Email Address -->
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <!-- Mail Icon -->
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                    </svg>
                                </span>
                                <input 
                                    id="email" 
                                    type="email" 
                                    name="email" 
                                    value="{{ old('email') }}" 
                                    required 
                                    placeholder="Email Address" 
                                    class="w-full pl-10 pr-3.5 py-3 rounded-xl bg-white/90 border border-slate-200 text-xs sm:text-sm font-semibold text-brand-navy placeholder-slate-400 focus:outline-none focus:border-brand-navy focus:ring-2 focus:ring-brand-sky/20 transition-all shadow-2xs"
                                >
                            </div>

                            <!-- 3. Password -->
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <!-- Lock Icon -->
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </span>
                                <input 
                                    id="password" 
                                    type="password" 
                                    name="password" 
                                    required 
                                    autocomplete="new-password" 
                                    placeholder="Password" 
                                    class="w-full pl-10 pr-3.5 py-3 rounded-xl bg-white/90 border border-slate-200 text-xs sm:text-sm font-semibold text-brand-navy placeholder-slate-400 focus:outline-none focus:border-brand-navy focus:ring-2 focus:ring-brand-sky/20 transition-all shadow-2xs"
                                >
                            </div>

                            <!-- 4. Konfirmasi Password -->
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <!-- Lock Check Icon -->
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </span>
                                <input 
                                    id="password_confirmation" 
                                    type="password" 
                                    name="password_confirmation" 
                                    required 
                                    autocomplete="new-password" 
                                    placeholder="Konfirmasi Password" 
                                    class="w-full pl-10 pr-3.5 py-3 rounded-xl bg-white/90 border border-slate-200 text-xs sm:text-sm font-semibold text-brand-navy placeholder-slate-400 focus:outline-none focus:border-brand-navy focus:ring-2 focus:ring-brand-sky/20 transition-all shadow-2xs"
                                >
                            </div>

                        </div>

                        <!-- Terms of Service & Privacy Checkbox -->
                        <div class="pt-1">
                            <label class="flex items-center gap-2.5 cursor-pointer select-none text-[11px] sm:text-xs text-slate-600">
                                <input 
                                    type="checkbox" 
                                    name="terms" 
                                    required 
                                    checked 
                                    class="w-4 h-4 rounded text-brand-navy border-slate-300 focus:ring-brand-sky/30 focus:ring-offset-0 transition"
                                >
                                <span>
                                    Saya menyetujui <a href="#" class="underline font-semibold text-brand-navy hover:text-brand-sky">Terms of Service</a> dan <a href="#" class="underline font-semibold text-brand-navy hover:text-brand-sky">Privacy Policy</a>
                                </span>
                            </label>
                        </div>

                        <!-- Submit Button: "Daftar Sekarang →" -->
                        <div class="pt-2">
                            <button 
                                type="submit" 
                                class="w-full bg-[#173F70] hover:bg-[#112F54] text-white py-3.5 px-6 rounded-xl font-bold text-sm tracking-wide shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 group active:scale-[0.99]"
                            >
                                <span>Daftar Sekarang</span>
                                <span class="font-mono text-base group-hover:translate-x-1 transition-transform">→</span>
                            </button>
                        </div>

                    </form>

                    <!-- Divider: "atau" -->
                    <div class="relative my-4 text-center">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-slate-200"></div>
                        </div>
                        <span class="relative bg-[#FAF7F2] px-3 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                            atau
                        </span>
                    </div>

                    <!-- Google Registration Button -->
                    <button 
                        type="button" 
                        class="w-full bg-white hover:bg-slate-50 text-slate-700 py-2.5 px-4 rounded-xl border border-slate-200 font-semibold text-xs sm:text-sm shadow-2xs hover:shadow-xs transition-all flex items-center justify-center gap-2.5 active:scale-[0.99]"
                    >
                        <!-- Official Multi-Colored Google G Icon -->
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
                        </svg>
                        <span>Daftar dengan Google</span>
                    </button>
                </div>

                <!-- Bottom Redirect: "Sudah punya akun? Masuk" -->
                <div class="mt-6 pt-4 border-t border-slate-200/60 text-center">
                    <p class="text-xs text-slate-500 font-medium">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="font-bold text-brand-navy hover:text-brand-sky underline transition-colors">
                            Masuk di sini
                        </a>
                    </p>
                </div>

            </div>

        </div>

    </div>

</body>
</html>
