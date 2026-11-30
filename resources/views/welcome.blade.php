<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EDUfisika - Bimbel Fisika Interaktif Online & Offline</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#173F70">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="EDUfisika">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
    </script>

    <!-- Google Fonts: Silkscreen (Voxel/Pixel Headline), Outfit (Modern Display), Plus Jakarta Sans (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-voxel {
            font-family: 'Silkscreen', cursive, sans-serif;
            letter-spacing: 0.05em;
        }
        .font-display {
            font-family: 'Outfit', sans-serif;
        }

        /* 3D Voxel Banner Ribbons with Depth & Shadows */
        .voxel-banner-navy {
            background-color: #173F70;
            color: #ffffff;
            border: 3.5px solid #0D2545;
            box-shadow: 6px 8px 0px #0D2545;
            transform: rotate(-1.2deg);
        }
        .voxel-banner-gold {
            background-color: #E9B65F;
            color: #173F70;
            border: 3.5px solid #0D2545;
            box-shadow: 6px 8px 0px #0D2545;
            transform: rotate(0.8deg);
        }

        /* Blueprint Isometric Grid */
        .iso-blueprint {
            background-size: 56px 56px;
            background-image: 
                linear-gradient(to right, rgba(120, 169, 223, 0.22) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(120, 169, 223, 0.22) 1px, transparent 1px);
        }

        /* Ambient Animations */
        @keyframes float-cloud {
            0%, 100% { transform: translateX(0px); }
            50% { transform: translateX(25px); }
        }
        @keyframes laser-glow {
            0%, 100% { opacity: 0.35; }
            50% { opacity: 0.9; }
        }
        @keyframes gentle-bob {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        .animate-cloud-slow { animation: float-cloud 10s ease-in-out infinite; }
        .animate-laser { animation: laser-glow 2.5s ease-in-out infinite; }
        .animate-bob { animation: gentle-bob 4s ease-in-out infinite; }
    </style>
</head>
<body class="bg-[#F5EFE4]/35 text-slate-800 antialiased overflow-x-hidden" x-data="{ animationOn: true, playingAudio: false }">

    <!-- ========================================================================= -->
    <!-- 1. TOP NAVBAR (Rapi, Ringkas, Proporsional & Elegan)                      -->
    <!-- ========================================================================= -->
    <header class="w-full bg-white/95 backdrop-blur-md border-b-2 border-brand-navy sticky top-0 z-50 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-18 flex items-center justify-between">
            
            <!-- Left: Logo EDUfisika -->
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 group shrink-0">
                <img 
                    src="{{ asset('images/logo-icon.png') }}" 
                    alt="Logo EDUfisika" 
                    class="w-9 h-9 sm:w-10 sm:h-10 object-contain group-hover:scale-105 transition-transform drop-shadow-xs"
                >
                <div>
                    <span class="font-display font-black text-xl text-brand-navy tracking-tight">EDU<span class="text-brand-sky">fisika</span></span>
                    <p class="text-[8px] sm:text-[8.5px] font-black text-brand-sage tracking-wider uppercase -mt-1">Explorasi • Dalami • Uji</p>
                </div>
            </a>

            <!-- Center: Navigation Menu (Hanya: Tentang Kami, Program Bimbel, Fisika Camp) -->
            <nav class="hidden md:flex items-center gap-6 lg:gap-8 text-sm font-bold text-brand-navy">
                <a href="#tentang" class="hover:text-brand-navy transition-colors py-1.5 px-3 rounded-lg hover:bg-brand-cream/80">Tentang Kami</a>
                <a href="#program" class="hover:text-brand-navy transition-colors py-1.5 px-3 rounded-lg hover:bg-brand-cream/80">Program Bimbel</a>
                <a href="#kurikulum" class="hover:text-brand-navy transition-colors py-1.5 px-3 rounded-lg hover:bg-brand-cream/80">Fisika Camp</a>
            </nav>

            <!-- Right: Masuk & Daftar -->
            <div class="flex items-center gap-3 shrink-0">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 bg-brand-navy hover:bg-brand-darkest text-white px-4 py-2 rounded-xl text-sm font-bold shadow-sm hover:shadow-md transition-all">
                            <span class="w-5 h-5 rounded-full bg-brand-gold text-brand-navy flex items-center justify-center font-black text-xs">R</span>
                            <span>Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-brand-navy hover:text-brand-navy/80 px-3.5 py-2 rounded-xl hover:bg-brand-cream/60 transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center bg-brand-gold hover:bg-[#dfaa52] text-brand-navy border-2 border-brand-navy px-5 py-2 rounded-full text-sm font-black shadow-[2px_2px_0px_#0D2545] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all">
                            Daftar
                        </a>
                    @endauth
                @endif
            </div>

        </div>
    </header>

    <!-- ========================================================================= -->
    <!-- 2. HERO SECTION (Gambar Kampus Baru Utuh + Grid Kotak-Kotak Blueprint)   -->
    <!-- ========================================================================= -->
    <section class="relative min-h-[calc(100vh-5.5rem)] flex flex-col justify-between overflow-hidden border-b-4 border-brand-navy">
        
        <!-- Full Pixel Campus Background (Utuh, Tidak Terpotong) + Grid Kotak-Kotak Overlay -->
        <div class="absolute inset-0 z-0">
            <!-- Gambar Kampus Pixel Art Baru yang Lengkap & Proporsional -->
            <img 
                src="{{ asset('images/campus-pixel-new.jpg') }}" 
                alt="Kampus Pusat EduFisika Pixel Art" 
                class="w-full h-full object-cover object-bottom select-none"
            >

            <!-- Grid Kotak-Kotak Blueprint di Atas Gambar (Transparan Sky Blue & Rapi) -->
            <div class="absolute inset-0 iso-blueprint opacity-70 pointer-events-none"></div>

            <!-- Soft Readability Warm Cream Gradient di sisi kiri agar teks & ribbon sangat nyaman dibaca -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#F5EFE4]/95 via-[#F5EFE4]/80 to-transparent lg:w-3/5 pointer-events-none"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-brand-navy/30 via-transparent to-white/20 pointer-events-none"></div>
        </div>

        <!-- MAIN HERO CONTENT (Sitting On Top of Grid & Campus) -->
        <div class="w-full max-w-[1500px] mx-auto px-6 sm:px-10 lg:px-16 pt-16 sm:pt-20 pb-16 lg:pb-20 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center relative z-20">
            
            <!-- Left Column: Banners, Subtitle & CTAs (Spacious 7 columns) -->
            <div class="lg:col-span-7 space-y-7 text-left">
                
                <!-- Tagline Badge -->
                <div>
                    <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-xl bg-white/95 backdrop-blur-md border-2 border-brand-navy shadow-[3px_3px_0px_#0D2545] text-xs font-bold text-brand-navy">
                        <span class="w-2.5 h-2.5 rounded-sm bg-brand-sage animate-ping"></span>
                        <span class="font-voxel text-xs tracking-wider uppercase">BIMBEL FISIKA INTERAKTIF</span>
                    </div>
                </div>

                <!-- 3D TILTED VOXEL BANNERS: Navy & Soft Gold Contrast! -->
                <div class="space-y-4 pt-1">
                    <!-- Ribbon 1: Navy Blue -->
                    <div>
                        <div class="inline-block voxel-banner-navy px-7 sm:px-10 py-4 sm:py-4.5 rounded-2xl">
                            <h1 class="font-voxel text-2xl sm:text-4xl lg:text-[40px] leading-tight text-white tracking-wide uppercase drop-shadow-md">
                                BELAJAR FISIKA
                            </h1>
                        </div>
                    </div>
                    <!-- Ribbon 2: Soft Gold -->
                    <div>
                        <div class="inline-block voxel-banner-gold px-7 sm:px-10 py-4 sm:py-4.5 rounded-2xl">
                            <span class="font-voxel text-2xl sm:text-4xl lg:text-[40px] leading-tight text-brand-navy tracking-wide uppercase drop-shadow-sm flex items-center gap-3">
                                <span>BARENG EDUFISIKA</span>
                                <svg class="w-8 h-8 text-brand-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="2.5" fill="currentColor"/><ellipse cx="12" cy="12" rx="10" ry="4"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(60 12 12)"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(120 12 12)"/></svg>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Subtitle -->
                <p class="text-slate-800 text-base sm:text-lg leading-relaxed font-semibold bg-white/95 backdrop-blur-md p-6 rounded-2xl border-2 border-brand-navy shadow-[4px_4px_0px_#0D2545] max-w-xl">
                    Platform bimbingan belajar Fisika online dan offline interaktif. Konsep materi tersusun runtut dan sistematis dari dasar logika sains, eksperimen visual, hingga bedah rumus kilat tembus <strong class="text-brand-navy font-black">PTN Impian (ITB, UI, UGM)</strong> &amp; Olimpiade OSN.
                </p>

                <!-- Action CTA Buttons -->
                <div class="flex flex-wrap items-center gap-5 pt-2">
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-3 bg-brand-gold hover:bg-[#dfaa52] text-brand-navy px-8 py-4.5 rounded-2xl font-black text-base border-3 border-brand-navy shadow-[5px_5px_0px_#0D2545] hover:shadow-[1px_1px_0px_#0D2545] hover:translate-x-1 hover:translate-y-1 transition-all">
                        <span>Gabung Kelas Fisika</span>
                        <span class="font-mono text-xl">→</span>
                    </a>

                    <a href="#program" class="inline-flex items-center gap-2.5 bg-brand-cream hover:bg-white text-brand-navy px-7 py-4.5 rounded-2xl font-extrabold text-base border-2 border-brand-navy shadow-[3px_3px_0px_#0D2545] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all">
                        <span>Lihat Paket Bimbel</span>
                    </a>
                </div>

                <!-- Keunggulan & Metode Belajar EduFisika -->
                <div class="pt-3 flex flex-wrap items-center gap-4 text-xs font-bold text-brand-navy">
                    <span class="bg-white/95 backdrop-blur-md border-2 border-brand-navy px-3.5 py-2 rounded-xl shadow-[2px_2px_0px_#0D2545] flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md bg-[#789B91]/20 text-brand-sage flex items-center justify-center"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg></span> Kurikulum Terstruktur
                    </span>
                    <span class="bg-white/95 backdrop-blur-md border-2 border-brand-navy px-3.5 py-2 rounded-xl shadow-[2px_2px_0px_#0D2545] flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md bg-[#78A9DF]/25 text-brand-navy flex items-center justify-center"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span> Kelas Intensif (Maks 10 Siswa)
                    </span>
                    <span class="bg-white/95 backdrop-blur-md border-2 border-brand-navy px-3.5 py-2 rounded-xl shadow-[2px_2px_0px_#0D2545] flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md bg-[#E9B65F]/30 text-brand-navy flex items-center justify-center"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 3h15M6 3v16a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V3M6 14h12"/></svg></span> Praktik &amp; Eksperimen Nyata
                    </span>
                </div>

            </div>

            <!-- Right Column: Unobstructed View of Grand Campus Building & Pines with Floating Formula -->
            <div class="lg:col-span-5 relative flex justify-end items-start h-full pt-6">
                <!-- Floating Formula Badge in Sky -->
                <div class="animate-bob">
                    <div class="bg-white/95 backdrop-blur-md px-5 py-3 rounded-2xl border-3 border-brand-navy shadow-[6px_6px_0px_#0D2545] flex items-center gap-3">
                        <div>
                            <p class="text-[10px] font-black text-brand-sage uppercase tracking-wider">HUKUM DINAMIKA</p>
                            <p class="font-voxel text-base text-brand-navy">F = m · a</p>
                        </div>
                        <span class="w-9 h-9 rounded-xl bg-brand-cream flex items-center justify-center text-brand-navy border-2 border-brand-navy shadow-[1px_1px_0px_#0D2545]"><svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg></span>
                    </div>
                </div>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- BOTTOM TOOLBAR (Matching Reference: PLAY, SCROLL, STATUS TIMECODE)        -->
        <!-- ========================================================================= -->
        <div class="w-full bg-[#F5EFE4] border-t-3 border-brand-navy px-6 sm:px-10 lg:px-16 py-4 flex items-center justify-between z-30 relative shadow-sm">
            
            <!-- Left: PLAY Control -->
            <button 
                @click="playingAudio = !playingAudio" 
                type="button" 
                class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-lg border-2 border-brand-navy text-xs font-voxel uppercase text-brand-navy bg-white hover:bg-brand-cream transition shadow-[2px_2px_0px_#0D2545] active:translate-x-0.5 active:translate-y-0.5">
                <span class="text-brand-navy font-black" x-text="playingAudio ? '❚❚' : '▶'">▶</span>
                <span x-text="playingAudio ? 'PAUSE AMBIENCE' : 'PLAY AMBIENCE'">PLAY</span>
            </button>

            <!-- Center: Down Scroll Arrow -->
            <a href="#tentang" class="w-10 h-10 rounded-lg bg-white hover:bg-brand-cream border-2 border-brand-navy shadow-[2px_2px_0px_#0D2545] flex items-center justify-center text-brand-navy font-bold text-base hover:translate-y-0.5 transition-all">
                ↓
            </a>

            <!-- Right: Status Readout -->
            <div class="flex items-center gap-3 font-mono text-xs font-bold text-brand-navy">
                <span class="hidden sm:inline text-slate-500">STATUS:</span>
                <span class="inline-flex items-center gap-1.5 bg-white text-brand-navy px-3 py-1 rounded-lg border border-brand-sage/50 font-voxel text-[11px] shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-brand-sage animate-ping"></span>
                    EDUFISIKA • BATCH AKTIF 2026
                </span>
            </div>

        </div>

    </section>

    <!-- ========================================================================= -->
    <!-- 3. TENTANG KAMI & METODE SISTEMATIS                                       -->
    <!-- ========================================================================= -->
    <section id="tentang" class="py-24 px-6 sm:px-10 lg:px-16 max-w-[1500px] mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            
            <!-- Left: Dual Mode Cards -->
            <div class="lg:col-span-6 space-y-6">
                <!-- Card 1: Offline -->
                <div class="bg-[#F5EFE4] rounded-2xl p-7 border-3 border-brand-navy shadow-[6px_6px_0px_#0D2545]">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-voxel uppercase text-white bg-brand-sage px-3 py-1 rounded-md border border-brand-navy/30 shadow-xs">
                            MODE TATAP MUKA (OFFLINE)
                        </span>
                        <svg class="w-7 h-7 text-brand-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h2v2H9zm4 0h2v2h-2zm-4 4h2v2H9zm4 0h2v2h-2zm-3 8v-4h2v4z"/></svg>
                    </div>
                    <h3 class="font-display font-extrabold text-xl text-brand-navy mb-2">Kelas Eksklusif &amp; Alat Peraga Praktik</h3>
                    <p class="text-sm text-slate-700 leading-relaxed mb-4">
                        Tatap muka intensif di studio bimbel EduFisika. Maksimal 10 siswa per kelas agar tentor dapat membimbing pemahaman fisika setiap siswa secara mendalam. Dilengkapi alat peraga optik, mekanika, dan rangkaian listrik nyata.
                    </p>
                    <div class="flex items-center gap-2 text-xs font-bold text-brand-navy">
                        <span class="w-2 h-2 bg-brand-sage rounded-full"></span>
                        Diskusi 2 arah • Bebas konsultasi PR &amp; soal sulit sekolah
                    </div>
                </div>

                <!-- Card 2: Online -->
                <div class="bg-brand-navy text-white rounded-2xl p-7 border-3 border-brand-darkest shadow-[6px_6px_0px_#0D2545]">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-voxel uppercase text-brand-gold bg-white/10 px-3 py-1 rounded-md border border-white/20">
                            MODE DARING 24/7 (ONLINE)
                        </span>
                        <svg class="w-7 h-7 text-brand-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 20h20"/></svg>
                    </div>
                    <h3 class="font-display font-extrabold text-xl text-white mb-2">LMS Canggih &amp; Tryout Real-Time</h3>
                    <p class="text-sm text-slate-200 leading-relaxed mb-4">
                        Akses modul rangkuman rumus, video pembelajaran resolusi tinggi, kuis adaptif, serta bank soal latihan HOTS kapan saja dan dari mana saja.
                    </p>
                    <div class="flex items-center gap-2 text-xs font-bold text-brand-cream">
                        <span class="w-2 h-2 bg-brand-gold rounded-full animate-ping"></span>
                        Analisis diagnostik skor siswa otomatis per bab
                    </div>
                </div>
            </div>

            <!-- Right: Methodology Points -->
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-block bg-brand-sage px-4 py-1.5 rounded-lg border-2 border-brand-navy shadow-[2px_2px_0px_#0D2545]">
                    <span class="font-voxel text-xs text-white uppercase tracking-wider">
                        FILOSOFI BELAJAR SISTEMATIS
                    </span>
                </div>
                
                <h2 class="font-display font-black text-3xl sm:text-4xl lg:text-5xl text-brand-navy leading-tight">
                    Fisika Itu Logis, Bukan Sekadar Hafal Rumus!
                </h2>

                <p class="text-slate-700 text-base leading-relaxed">
                    Kebanyakan siswa kesulitan belajar fisika karena langsung dihadapkan pada rumus panjang tanpa memahami fenomena alam di baliknya. Di <strong class="text-brand-navy">EduFisika</strong>, kami membongkar konsep fisika dari akarnya:
                </p>

                <div class="space-y-4 pt-2">
                    <div class="flex items-start gap-4 bg-white p-4.5 rounded-xl border-2 border-brand-navy shadow-[2px_2px_0px_#0D2545]">
                        <span class="w-8 h-8 rounded-lg bg-brand-cream text-brand-navy flex items-center justify-center font-black text-base shrink-0 border border-brand-navy font-mono">1</span>
                        <div>
                            <h4 class="font-bold text-brand-navy text-sm">Visualisasi Konsep Nyata</h4>
                            <p class="text-xs text-slate-600 mt-1">Memahami alasan di balik setiap rumus melalui simulasi grafis dan animasi interaktif.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 bg-white p-4.5 rounded-xl border-2 border-brand-navy shadow-[2px_2px_0px_#0D2545]">
                        <span class="w-8 h-8 rounded-lg bg-brand-cream text-brand-navy flex items-center justify-center font-black text-base shrink-0 border border-brand-navy font-mono">2</span>
                        <div>
                            <h4 class="font-bold text-brand-navy text-sm">Latihan Soal Bertingkat (Tiered Problems)</h4>
                            <p class="text-xs text-slate-600 mt-1">Mulai dari level pondasi konsep, variasi soal sekolah, hingga soal penalaran analitik HOTS.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 bg-white p-4.5 rounded-xl border-2 border-brand-navy shadow-[2px_2px_0px_#0D2545]">
                        <span class="w-8 h-8 rounded-lg bg-brand-cream text-brand-navy flex items-center justify-center font-black text-base shrink-0 border border-brand-navy font-mono">3</span>
                        <div>
                            <h4 class="font-bold text-brand-navy text-sm">Trik Kilat &amp; Eliminasi Jawaban Cerdas</h4>
                            <p class="text-xs text-slate-600 mt-1">Strategi menyelesaikan soal UTBK dalam waktu kurang dari 60 detik tanpa kehilangan akurasi.</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 4. PROGRAM BIMBEL UNGGULAN                                                -->
    <!-- ========================================================================= -->
    <section id="program" class="py-24 bg-white border-t-3 border-b-3 border-brand-navy">
        <div class="max-w-[1500px] mx-auto px-6 sm:px-10 lg:px-16">
            
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <div class="inline-block bg-brand-sky px-4 py-1.5 rounded-lg border-2 border-brand-navy shadow-[2px_2px_0px_#0D2545]">
                    <span class="font-voxel text-xs text-brand-navy font-black uppercase tracking-wider">KURIKULUM TERPILIH</span>
                </div>
                <h2 class="font-display font-black text-3xl sm:text-4xl text-brand-navy tracking-tight">
                    Pilihan Program Belajar EduFisika
                </h2>
                <p class="text-slate-600 text-sm sm:text-base">
                    Pilih jenjang dan target belajarmu. Semua kelas didampingi tentor spesialis fisika lulusan universitas top.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Card 1: SMP -->
                <div class="bg-[#F5EFE4] rounded-2xl p-6 border-3 border-brand-navy shadow-[5px_5px_0px_#0D2545] flex flex-col justify-between hover:-translate-y-1 transition-transform">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-white text-brand-navy flex items-center justify-center text-2xl font-bold border-2 border-brand-navy mb-4 shadow-[2px_2px_0px_#0D2545]"><svg class="w-6 h-6 text-brand-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg></div>
                        <span class="text-[10px] font-bold font-mono uppercase bg-brand-sage/20 text-brand-navy px-2 py-0.5 rounded border border-brand-sage/40">Kelas 7 - 9 SMP</span>
                        <h3 class="font-display font-bold text-lg text-brand-navy mt-2 mb-2">Fisika SMP Pondasi Kuat</h3>
                        <p class="text-xs text-slate-700 leading-relaxed">
                            Membangun logika awal sains: gerak lurus, gaya &amp; hukum Newton dasar, tekanan fluida, kalor, dan dasar kelistrikan.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t-2 border-brand-navy/15 flex items-center justify-between text-xs font-bold text-brand-navy">
                        <span>12 Modul • 48 Video</span>
                        <span class="font-mono text-sm">→</span>
                    </div>
                </div>

                <!-- Card 2: SMA -->
                <div class="bg-white rounded-2xl p-6 border-3 border-brand-navy shadow-[5px_5px_0px_#0D2545] flex flex-col justify-between hover:-translate-y-1 transition-transform">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-brand-cream text-brand-navy flex items-center justify-center text-2xl font-bold border-2 border-brand-navy mb-4 shadow-[2px_2px_0px_#0D2545]"><svg class="w-6 h-6 text-brand-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="7"/><ellipse cx="12" cy="12" rx="11" ry="4" transform="rotate(-30 12 12)"/></svg></div>
                        <span class="text-[10px] font-bold font-mono uppercase bg-brand-sky/25 text-brand-navy px-2 py-0.5 rounded border border-brand-sky/50">Kelas 10 - 12 SMA</span>
                        <h3 class="font-display font-bold text-lg text-brand-navy mt-2 mb-2">Fisika Reguler SMA</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Penguasaan lengkap mekanika analitik, termodinamika, teori kinetik gas, gelombang bunyi, optika fisis, dan induksi magnet.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t-2 border-slate-200 flex items-center justify-between text-xs font-bold text-brand-navy">
                        <span>24 Modul • 96 Video</span>
                        <span class="font-mono text-sm">→</span>
                    </div>
                </div>

                <!-- Card 3: UTBK -->
                <div class="bg-brand-navy text-white rounded-2xl p-6 border-3 border-brand-darkest shadow-[6px_6px_0px_#0D2545] flex flex-col justify-between relative hover:-translate-y-1 transition-transform">
                    <span class="absolute -top-3.5 right-4 font-voxel text-[9px] bg-brand-gold text-brand-navy px-2.5 py-1 rounded-md border-2 border-brand-navy shadow-[2px_2px_0px_#0D2545] font-black">
                        FAVORIT UTBK
                    </span>
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-white text-brand-navy flex items-center justify-center text-2xl font-bold border-2 border-brand-darkest mb-4 shadow-[2px_2px_0px_#0D2545]"><svg class="w-6 h-6 text-brand-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg></div>
                        <span class="text-[10px] font-bold font-mono uppercase bg-white/20 text-brand-cream px-2 py-0.5 rounded">Target SNBT &amp; Mandiri</span>
                        <h3 class="font-display font-bold text-lg text-white mt-2 mb-2">Intensif Tembus PTN</h3>
                        <p class="text-xs text-slate-200 leading-relaxed">
                            Latihan soal terarah standar UTBK / TKA Fisika, sistem tryout berkala berbasis IRT, dan trik penalaran analitis.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t-2 border-white/20 flex items-center justify-between text-xs font-bold text-brand-gold">
                        <span>Tryout Real-Time</span>
                        <span class="font-mono text-sm">→</span>
                    </div>
                </div>

                <!-- Card 4: OSN -->
                <div class="bg-[#F5EFE4] rounded-2xl p-6 border-3 border-brand-navy shadow-[5px_5px_0px_#0D2545] flex flex-col justify-between hover:-translate-y-1 transition-transform">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-white text-brand-navy flex items-center justify-center text-2xl font-bold border-2 border-brand-navy mb-4 shadow-[2px_2px_0px_#0D2545]"><svg class="w-6 h-6 text-brand-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18M4 22h16M10 14.66V17c0 .55-.45 1-1 1H8v4h8v-4h-1c-.55 0-1-.45-1-1v-2.34M18 4H6v7a6 6 0 0 0 12 0V4z"/></svg></div>
                        <span class="text-[10px] font-bold font-mono uppercase bg-brand-gold/30 text-brand-navy px-2 py-0.5 rounded border border-brand-gold/50">OSN &amp; Riset Fisika</span>
                        <h3 class="font-display font-bold text-lg text-brand-navy mt-2 mb-2">Olimpiade Fisika (OSN)</h3>
                        <p class="text-xs text-slate-700 leading-relaxed">
                            Pendekatan kalkulus diferensial-integral, mekanika analitik Lagrangian, serta bimbingan langsung mantan medalis olimpiade nasional.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t-2 border-brand-navy/15 flex items-center justify-between text-xs font-bold text-brand-navy">
                        <span>Bimbingan Privat</span>
                        <span class="font-mono text-sm">→</span>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 5. CALL TO ACTION & FOOTER                                                -->
    <!-- ========================================================================= -->
    <section class="py-24 px-6 sm:px-10 lg:px-16 max-w-[1500px] mx-auto">
        <div class="bg-gradient-to-r from-brand-navy via-[#1F4E85] to-brand-sage rounded-3xl p-8 sm:p-14 text-white border-4 border-brand-darkest shadow-[8px_8px_0px_#0D2545] relative overflow-hidden">
            <div class="relative z-10 max-w-2xl space-y-4">
                <span class="font-voxel text-xs bg-white/15 text-brand-cream px-3.5 py-1.5 rounded-lg border border-white/25 uppercase tracking-wider inline-block">
                    PENDAFTARAN ANGKATAN 2026 DIBUKA
                </span>
                <h2 class="font-display font-black text-3xl sm:text-5xl text-white leading-tight">
                    Mulai Belajar Fisika yang Menyenangkan Hari Ini!
                </h2>
                <p class="text-slate-200 text-sm sm:text-base leading-relaxed">
                    Daftar akun gratis sekarang untuk mencoba video modul interaktif perdana dan simulasi kuis berwaktu di EduFisika.
                </p>
                <div class="pt-4 flex flex-wrap gap-4">
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 bg-brand-gold hover:bg-[#dfaa52] text-brand-navy font-black px-7 py-4 rounded-xl text-sm border-3 border-brand-darkest shadow-[4px_4px_0px_#0D2545] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all">
                        <span>Daftar Akun Siswa Baru</span>
                        <span>→</span>
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-transparent hover:bg-white/10 text-white font-bold px-6 py-4 rounded-xl text-sm border-2 border-white/40 transition">
                        <span>Sudah Punya Akun? Masuk</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-[#F5EFE4] border-t-3 border-brand-navy py-10 px-6 sm:px-10 lg:px-16">
        <div class="max-w-[1500px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Logo EDUfisika" class="w-8 h-8 object-contain">
                <div>
                    <span class="font-display font-black text-xl text-brand-navy">EDU<span class="text-brand-sky">fisika</span></span>
                    <p class="text-[8px] font-black text-brand-sage tracking-wider uppercase -mt-1">Explorasi • Dalami • Uji</p>
                </div>
                <span class="text-xs text-brand-navy/40 hidden sm:inline">|</span>
                <span class="text-xs text-brand-navy/80 font-medium hidden sm:inline">Bimbel Fisika Interaktif Terpadu Online &amp; Offline</span>
            </div>
            <p class="text-xs text-brand-navy/70 font-medium">
                © {{ date('Y') }} EDUfisika LMS. Seluruh Hak Cipta Dilindungi.
            </p>
        </div>
    </footer>

</body>
</html>
