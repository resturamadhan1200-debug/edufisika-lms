<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - EDUfisika</title>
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

        /* Subtle Cosmic Animations */
        @keyframes float-gentle {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(1deg); }
        }
        @keyframes pulse-ring {
            0%, 100% { opacity: 0.25; transform: scale(0.98); }
            50% { opacity: 0.45; transform: scale(1.02); }
        }
        .animate-float {
            animation: float-gentle 5s ease-in-out infinite;
        }
        .animate-pulse-ring {
            animation: pulse-ring 6s ease-in-out infinite;
        }
    </style>
</head>
<body class="min-h-screen bg-[#EBF3FB] text-slate-800 antialiased relative overflow-x-hidden flex items-center justify-center p-4 sm:p-6 lg:p-8" x-data="{ showPass: false }">

    <!-- ========================================================================= -->
    <!-- BACKGROUND ART: COSMIC PHYSICS THEME (Similar Atmosphere, Fresh Layout)    -->
    <!-- ========================================================================= -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <!-- Soft Color Clouds -->
        <div class="absolute -top-40 -left-20 w-[28rem] h-[28rem] bg-[#78A9DF]/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-32 -right-20 w-[30rem] h-[30rem] bg-[#E9B65F]/20 rounded-full blur-3xl"></div>
        <div class="absolute top-1/3 right-1/4 w-80 h-80 bg-[#789B91]/15 rounded-full blur-3xl"></div>

        <!-- Atmospheric Atomic Rings (Top Right) -->
        <svg class="absolute -top-16 -right-16 w-96 h-96 opacity-30 animate-pulse-ring" viewBox="0 0 400 400" fill="none">
            <circle cx="200" cy="200" r="160" stroke="#173F70" stroke-width="1.5" stroke-dasharray="6 6" />
            <ellipse cx="200" cy="200" rx="180" ry="70" stroke="#78A9DF" stroke-width="1.5" transform="rotate(-30 200 200)" />
            <circle cx="340" cy="140" r="8" fill="#E9B65F" />
            <circle cx="90" cy="280" r="7" fill="#173F70" />
        </svg>

        <!-- Wave Swirl (Bottom Left & Right) -->
        <svg class="absolute bottom-0 right-0 w-80 h-48 opacity-60" viewBox="0 0 350 200" fill="none">
            <path d="M0 200C90 180 180 140 260 80C300 50 330 20 350 0V200H0Z" fill="#173F70" />
            <path d="M100 200C180 190 230 160 280 110C320 70 340 30 350 0V200H100Z" fill="#E9B65F" opacity="0.8" />
        </svg>

        <!-- Sparkle Accents -->
        <div class="absolute top-20 right-1/3 text-[#E9B65F] text-xl font-bold">✦</div>
        <div class="absolute bottom-24 left-20 text-[#78A9DF] text-2xl font-bold">✦</div>
    </div>

    <!-- ========================================================================= -->
    <!-- MAIN LOGIN CARD CONTAINER (Simpel, Proporsional, Variasi Elegan)           -->
    <!-- ========================================================================= -->
    <div class="relative z-10 w-full max-w-4xl bg-[#FAF7F2] rounded-3xl sm:rounded-[32px] shadow-[0_20px_60px_-15px_rgba(23,63,112,0.20)] border-2 border-white/90 overflow-hidden">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
            
            <!-- ----------------------------------------------------------------- -->
            <!-- LEFT PANEL (45% Width): ARTWORK + FLOATING MOTIVATION BADGE       -->
            <!-- ----------------------------------------------------------------- -->
            <div class="lg:col-span-5 relative overflow-hidden bg-[#78A9DF]/15 min-h-[220px] lg:min-h-[520px] flex items-center justify-center p-6">
                
                <!-- Pixel Art Campus Background -->
                <img 
                    src="{{ asset('images/auth-illustration.png') }}" 
                    alt="EDUfisika Campus Artwork" 
                    class="absolute inset-0 w-full h-full object-cover object-left select-none"
                >

                <!-- Soft Gradient Overlay on Left Art -->
                <div class="absolute inset-0 bg-gradient-to-t from-[#173F70]/80 via-transparent to-black/10 pointer-events-none"></div>

                <!-- Floating Quote Card (Variasi Khusus Halaman Login!) -->
                <div class="relative z-10 mt-auto w-full bg-white/90 backdrop-blur-md p-4.5 rounded-2xl border-2 border-[#173F70] shadow-[3px_3px_0px_#173F70] space-y-2 hidden sm:block animate-float">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black uppercase tracking-wider bg-[#E9B65F] text-[#173F70] px-2.5 py-0.5 rounded-md font-mono">
                            HUKUM FISIKA
                        </span>
                        <span class="text-xs font-voxel text-[#173F70] font-bold">E = m · c²</span>
                    </div>
                    <p class="text-xs text-slate-700 font-bold leading-relaxed">
                        "Fisika bukan sekadar rumus, melainkan cara kita memahami rahasia alam semesta."
                    </p>
                    <div class="flex items-center gap-1.5 text-[10px] font-extrabold text-[#789B91]">
                        <span>⚛️</span>
                        <span>Akademi Fisika Interaktif</span>
                    </div>
                </div>

            </div>

            <!-- ----------------------------------------------------------------- -->
            <!-- RIGHT PANEL (55% Width): CLEAN & FOCUSED LOGIN FORM               -->
            <!-- ----------------------------------------------------------------- -->
            <div class="lg:col-span-7 p-6 sm:p-10 lg:p-12 flex flex-col justify-between bg-[#FAF7F2]">
                
                <div>
                    <!-- Top Brand Header: Logo + Return to Home -->
                    <div class="flex items-center justify-between mb-6">
                        <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
                            <img 
                                src="{{ asset('images/logo-icon.png') }}" 
                                alt="Logo EDUfisika" 
                                class="w-9 h-9 object-contain group-hover:scale-105 transition-transform drop-shadow-xs"
                            >
                            <div>
                                <div class="font-display font-black text-xl text-brand-navy tracking-tight leading-none">
                                    EDU<span class="text-brand-sky">fisika</span>
                                </div>
                                <p class="text-[8.5px] font-black text-brand-sage tracking-wider uppercase mt-0.5">
                                    Explorasi • Dalami • Uji
                                </p>
                            </div>
                        </a>

                        <!-- Home Link -->
                        <a href="{{ url('/') }}" class="text-xs font-bold text-slate-500 hover:text-brand-navy flex items-center gap-1 transition-colors px-2.5 py-1 rounded-lg hover:bg-slate-200/50">
                            <span>Beranda</span>
                            <span class="text-xs">↗</span>
                        </a>
                    </div>

                    <!-- Welcome Title & Subtitle -->
                    <div class="space-y-1.5 mb-6">
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#E9B65F]/20 text-brand-navy text-[11px] font-black tracking-wide">
                            <span>👋</span>
                            <span>SELAMAT DATANG KEMBALI</span>
                        </div>
                        <h1 class="font-display font-black text-2xl sm:text-3xl text-brand-navy tracking-tight">
                            Masuk ke Akun Anda
                        </h1>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                            Masukkan email dan password untuk melanjutkan sesi belajar fisika.
                        </p>
                    </div>

                    <!-- Flash Success Alert (Tampil setelah registrasi berhasil!) -->
                    @if (session('status'))
                        <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-400 text-emerald-800 text-xs sm:text-sm font-bold flex items-start gap-3 shadow-xs">
                            <span class="w-6 h-6 rounded-lg bg-emerald-500 text-white flex items-center justify-center font-black text-xs shrink-0 mt-0.5">✓</span>
                            <div class="space-y-0.5">
                                <p class="font-black text-emerald-900">Registrasi Berhasil!</p>
                                <p class="text-emerald-700 text-xs font-medium">{{ session('status') }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Validation Error Alert -->
                    @if ($errors->any())
                        <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                            <p class="font-bold mb-1 flex items-center gap-1.5">
                                <span>⚠️</span> Gagal masuk:
                            </p>
                            <ul class="list-disc list-inside space-y-0.5 text-xs">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- LOGIN FORM (Stacked & Clean) -->
                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <!-- 1. Email Address -->
                        <div>
                            <label class="block text-xs font-bold text-brand-navy mb-1.5">Email Address</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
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
                                    autofocus 
                                    placeholder="nama@email.com" 
                                    class="w-full pl-10 pr-3.5 py-3 rounded-xl bg-white/90 border border-slate-200 text-xs sm:text-sm font-semibold text-brand-navy placeholder-slate-400 focus:outline-none focus:border-brand-navy focus:ring-2 focus:ring-brand-sky/20 transition-all shadow-2xs"
                                >
                            </div>
                        </div>

                        <!-- 2. Password with Show/Hide Toggle -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-xs font-bold text-brand-navy">Password</label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-[11px] font-bold text-[#78A9DF] hover:text-brand-navy transition-colors">
                                        Lupa Password?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </span>
                                <input 
                                    id="password" 
                                    :type="showPass ? 'text' : 'password'" 
                                    name="password" 
                                    required 
                                    autocomplete="current-password" 
                                    placeholder="••••••••" 
                                    class="w-full pl-10 pr-10 py-3 rounded-xl bg-white/90 border border-slate-200 text-xs sm:text-sm font-semibold text-brand-navy placeholder-slate-400 focus:outline-none focus:border-brand-navy focus:ring-2 focus:ring-brand-sky/20 transition-all shadow-2xs"
                                >
                                <!-- Toggle Password Eye -->
                                <button 
                                    type="button" 
                                    @click="showPass = !showPass"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-brand-navy transition-colors"
                                    tabindex="-1"
                                >
                                    <span x-show="!showPass" class="text-xs">👁️</span>
                                    <span x-show="showPass" class="text-xs" style="display:none;">🙈</span>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me Checkbox -->
                        <div class="pt-0.5">
                            <label class="flex items-center gap-2 cursor-pointer select-none text-xs text-slate-600">
                                <input 
                                    id="remember_me" 
                                    type="checkbox" 
                                    name="remember" 
                                    class="w-4 h-4 rounded text-brand-navy border-slate-300 focus:ring-brand-sky/30"
                                >
                                <span>Ingat saya di perangkat ini</span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button 
                                type="submit" 
                                class="w-full bg-[#173F70] hover:bg-[#112F54] text-white py-3.5 px-6 rounded-xl font-bold text-sm tracking-wide shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 group active:scale-[0.99]"
                            >
                                <span>Masuk ke Akun</span>
                                <span class="font-mono text-base group-hover:translate-x-1 transition-transform">→</span>
                            </button>
                        </div>

                    </form>

                    <!-- Divider: "atau" -->
                    <div class="relative my-4 text-center">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-slate-200"></div>
                        </div>
                        <span class="relative bg-[#FAF7F2] px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            atau
                        </span>
                    </div>

                    <!-- Google Sign In Button -->
                    <button 
                        type="button" 
                        class="w-full bg-white hover:bg-slate-50 text-slate-700 py-2.5 px-4 rounded-xl border border-slate-200 font-semibold text-xs sm:text-sm shadow-2xs hover:shadow-xs transition-all flex items-center justify-center gap-2.5 active:scale-[0.99]"
                    >
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
                        </svg>
                        <span>Masuk dengan Google</span>
                    </button>
                </div>

                <!-- Bottom Redirect: "Belum punya akun? Daftar" -->
                <div class="mt-6 pt-4 border-t border-slate-200/60 text-center">
                    <p class="text-xs text-slate-500 font-medium">
                        Belum punya akun siswa? 
                        <a href="{{ route('register') }}" class="font-bold text-brand-navy hover:text-brand-sky underline transition-colors">
                            Daftar di sini
                        </a>
                    </p>
                </div>

            </div>

        </div>

    </div>

</body>
</html>
