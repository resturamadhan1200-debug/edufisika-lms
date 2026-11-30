<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teacher Studio & Manajemen EduFisika - EDUfisika LMS</title>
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

    <!-- Google Fonts: Plus Jakarta Sans, Outfit & Silkscreen -->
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
        .sidebar-scroll::-webkit-scrollbar, .custom-scroll::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 9999px;
        }
        .custom-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(23, 63, 112, 0.15);
            border-radius: 9999px;
        }
        .bg-grid-millimeter {
            background-color: #F8FAFC;
            background-image: 
                linear-gradient(to right, rgba(13, 37, 69, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(13, 37, 69, 0.04) 1px, transparent 1px);
            background-size: 20px 20px;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .print-only {
                display: block !important;
            }
            body {
                background: white !important;
            }
        }
    </style>
</head>
<script>
function teacherStudioApp() {
    return {
        sidebarVisible: true,
        activeTab: 'materi',
        selectedShelf: null, // null = Tampilan Rak Kategori (sama seperti siswa); 'elektrostatis' = Detail modul di rak
        viewMode: 'shelf', // 'shelf' (Rak & Kartu Visual Siswa) atau 'table' (Tabel Ringkas)
        shelves: [
            {
                id: 'elektrostatis',
                title: 'Elektrostatis & Kelistrikan',
                subtitle: 'Gaya Coulomb, Medan Listrik, Kapasitor & Hukum Ohm',
                icon: '⚡',
                badge: 'Topik Utama',
                badgeColor: 'bg-emerald-100 text-emerald-800 border-emerald-300',
                desc: 'Mempelajari interaksi muatan listrik statis, resultan gaya tarik/tolak Coulomb, kuat medan, energi potensial kapasitor, hingga rangkaian hukum Ohm.',
                topics: ['Gaya Coulomb', 'Medan Listrik', 'Kapasitor & Potensial', 'Hukum Ohm']
            },
            {
                id: 'dinamika',
                title: 'Dinamika Partikel & Gerak',
                subtitle: 'Hukum Newton, Katrol Bertingkat & Usaha-Energi',
                icon: '🎯',
                badge: 'Mekanika Klasik',
                badgeColor: 'bg-slate-100 text-slate-700 border-slate-200',
                desc: 'Analisis diagram benda bebas (FBD), koefisien gesek bidang miring, sistem katrol ganda, teorema usaha-energi, dan hukum kekekalan momentum.',
                topics: ['Hukum Newton', 'Sistem Katrol', 'Usaha-Energi', 'Tumbukan']
            },
            {
                id: 'fluida',
                title: 'Fluida & Termodinamika',
                subtitle: 'Tekanan Hidrostatis, Archimedes & Mesin Carnot',
                icon: '🌊',
                badge: 'Fluida & Kalor',
                badgeColor: 'bg-slate-100 text-slate-700 border-slate-200',
                desc: 'Prinsip bejana berhubungan, gaya apung fluida Archimedes, persamaan kontinuitas Bernoulli, serta 4 proses gas ideal siklus Carnot.',
                topics: ['Tekanan Hidrostatis', 'Gaya Apung', 'Mesin Carnot']
            },
            {
                id: 'gelombang',
                title: 'Gelombang & Optika',
                subtitle: 'Gelombang Mekanik, Efek Doppler, Cermin & Lensa',
                icon: '📡',
                badge: 'Gelombang & Cahaya',
                badgeColor: 'bg-slate-100 text-slate-700 border-slate-200',
                desc: 'Karakteristik gelombang transversal & longitudinal, pergeseran frekuensi bunyi efek Doppler, dan pembiasan lensa pembentukan bayangan.',
                topics: ['Gelombang Bunyi', 'Efek Doppler', 'Cermin & Lensa']
            }
        ],
        modulesList: {!! json_encode($modules) !!},
        activeManageModule: null,
        activeManageStep: 'materi', // 'pretest', 'materi', 'video', 'latihan', 'posttest', 'rangkuman'
        showManageModal: false,
        showCreateModal: false,
        showEditModal: false,
        editingModule: null,
        showRaporModal: false,
        selectedStudent: null,
        showJadwalModal: false,
        studentSearch: '',
        materiSearch: '',
        materiCategoryFilter: 'all',
        previewPdfUrl: null,
        previewVideoUrl: null,

        openManageModule(mod, step = 'materi') {
            this.activeManageModule = mod;
            this.activeManageStep = step;
            this.showManageModal = true;
        },

        getCurrentShelf() {
            if (!this.selectedShelf) return null;
            return this.shelves.find(s => s.id === this.selectedShelf) || null;
        },

        getShelfModules(shelfId) {
            if (!shelfId) return [];
            return this.modulesList.filter(m => {
                const cat = (m.category || '').toLowerCase();
                const title = (m.title || '').toLowerCase();
                if (shelfId === 'elektrostatis') {
                    return cat.includes('listrik') || cat.includes('elektro') || cat.includes('magnet') || title.includes('coulomb') || title.includes('kirchhoff');
                } else if (shelfId === 'dinamika') {
                    return cat.includes('mekanika') || cat.includes('dinamika') || cat.includes('gerak') || title.includes('newton') || title.includes('parabola') || title.includes('kinematika');
                } else if (shelfId === 'fluida') {
                    return cat.includes('fluida') || cat.includes('termo') || cat.includes('kalor') || title.includes('archimedes') || title.includes('carnot');
                } else if (shelfId === 'gelombang') {
                    return cat.includes('gelombang') || cat.includes('optik') || cat.includes('bunyi') || title.includes('doppler') || title.includes('lensa');
                }
                return false;
            });
        },

        getShelfCount(shelfId) {
            return this.getShelfModules(shelfId).length;
        },

        getYouTubeId(url) {
            if (!url) return '';
            const match = url.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/);
            return match ? match[1] : '';
        },

        isVideoYouTube(url) {
            if (!url) return false;
            return url.includes('youtube.com') || url.includes('youtu.be');
        },

        openEditModal(mod) {
            this.editingModule = mod;
            this.showEditModal = true;
        },

        openRapor(student) {
            this.selectedStudent = student;
            this.showRaporModal = true;
        },

        printRapor() {
            window.print();
        }
    };
}
</script>
<body 
    class="bg-grid-millimeter text-slate-800 antialiased h-screen flex flex-col overflow-hidden" 
    x-data="teacherStudioApp()"
>

    <!-- ========================================================================= -->
    <!-- 1. TOP HEADER (NAVBAR DENGAN TOGGLE SIDEBAR & PROFIL TENTOR)               -->
    <!-- ========================================================================= -->
    <header class="w-full bg-[#173F70] text-white border-b-2 border-[#0D2545] px-4 sm:px-6 py-2.5 flex items-center justify-between shrink-0 z-30 shadow-md no-print">
        
        <!-- Left: Toggle Sidebar + Brand Logo -->
        <div class="flex items-center gap-3">
            <button 
                @click="sidebarVisible = !sidebarVisible"
                type="button"
                class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition border border-white/10 cursor-pointer shadow-xs active:scale-95"
                title="Buka / Tutup Sidebar Guru"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 group">
                <img 
                    src="{{ asset('images/logo-icon.png') }}" 
                    alt="Logo EDUfisika" 
                    class="w-8 h-8 object-contain brightness-0 invert drop-shadow-sm group-hover:scale-105 transition-transform"
                >
                <div>
                    <div class="font-display font-black text-xl text-white tracking-tight leading-none flex items-center gap-2">
                        <span>EDU<span class="text-[#78A9DF]">fisika</span></span>
                        <span class="bg-[#E9B65F] text-[#173F70] text-[9px] font-black uppercase px-2 py-0.5 rounded-full tracking-wider shadow-xs">
                            TEACHER STUDIO
                        </span>
                    </div>
                    <p class="text-[9px] font-black text-[#78A9DF] tracking-wider uppercase mt-0.5">
                        Panel Manajemen Tentor Fisika
                    </p>
                </div>
            </a>
        </div>

        <!-- Right: Pratinjau Siswa + Profil Tentor + Logout -->
        <div class="flex items-center gap-3">
            <!-- Shortcut to Student Panel -->
            <a 
                href="{{ url('/dashboard') }}" 
                target="_blank"
                class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/20 transition cursor-pointer shadow-2xs"
                title="Buka pratinjau tampilan di Panel Siswa"
            >
                <span>Panel Siswa</span>
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </a>

            <!-- Teacher Profile Chip -->
            <div class="flex items-center gap-2.5 bg-white/10 border border-white/10 px-3 py-1.5 rounded-2xl">
                <div class="w-7 h-7 rounded-full bg-[#E9B65F] text-[#173F70] font-black text-xs flex items-center justify-center shadow-xs">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div class="hidden sm:block text-left">
                    <p class="font-bold text-xs text-white leading-tight flex items-center gap-1">
                        {{ Auth::user()->name }}
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    </p>
                    <p class="text-[9.5px] font-bold text-[#E9B65F]">Tentor Fisika Utama</p>
                </div>
            </div>

            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button 
                    type="submit" 
                    class="p-2 rounded-xl text-slate-300 hover:text-rose-400 hover:bg-rose-950/30 transition border border-transparent hover:border-rose-800/40 cursor-pointer"
                    title="Keluar dari akun"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>
        </div>

    </header>

    <!-- ========================================================================= -->
    <!-- 2. MAIN LAYOUT: FLOATING DARK SIDEBAR + CONTENT AREA                      -->
    <!-- ========================================================================= -->
    <div class="flex-1 flex overflow-hidden p-3 sm:p-5 gap-5 no-print">

        <!-- FLOATING DARK SIDEBAR (Teacher Studio) -->
        <aside 
            x-show="sidebarVisible"
            x-transition:enter="transition-all duration-300 ease-out"
            x-transition:enter-start="-ml-72 opacity-0"
            x-transition:enter-end="ml-0 opacity-100"
            x-transition:leave="transition-all duration-300 ease-in"
            x-transition:leave-start="ml-0 opacity-100"
            x-transition:leave-end="-ml-72 opacity-0"
            class="w-64 sm:w-72 bg-[#0D2545] text-slate-200 rounded-3xl p-4 flex flex-col justify-between shadow-xl shrink-0 select-none overflow-hidden border border-[#173F70]"
        >
            <div class="flex-1 flex flex-col min-h-0 overflow-y-auto sidebar-scroll pr-1 space-y-4">
                
                <!-- Quick Active Pill Button -->
                <button 
                    @click="activeTab = 'materi'"
                    :class="activeTab === 'materi' ? 'bg-[#78A9DF] text-[#0D2545] shadow-md shadow-[#78A9DF]/20' : 'bg-white/5 text-slate-200 hover:bg-white/10'"
                    class="w-full flex items-center justify-between px-4 py-3 rounded-2xl font-bold text-xs transition-all cursor-pointer"
                >
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        <span>Modul &amp; Materi Ajar</span>
                    </div>
                    <span class="text-[10px] px-2 py-0.5 rounded-full font-black font-mono" :class="activeTab === 'materi' ? 'bg-[#0D2545] text-white' : 'bg-white/10 text-slate-300'">
                        {{ $totalModules }}
                    </span>
                </button>

                <!-- Section: MENU TENTOR & AKADEMIK -->
                <div class="space-y-1 pt-1">
                    <p class="px-3 text-[10px] font-black uppercase tracking-wider text-slate-400/80 mb-2 font-mono">
                        MENU UTAMA TENTOR
                    </p>

                    <!-- Item 1: Modul Ajar -->
                    <button 
                        @click="activeTab = 'materi'"
                        :class="activeTab === 'materi' ? 'text-white font-bold bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer"
                    >
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <span>Modul &amp; Materi Ajar</span>
                        </div>
                        <span class="text-[9px] bg-blue-500/20 text-blue-300 border border-blue-400/30 px-1.5 py-0.5 rounded font-bold">PDF/Video</span>
                    </button>

                    <!-- Item 2: Jadwal Kelas -->
                    <button 
                        @click="activeTab = 'jadwal'"
                        :class="activeTab === 'jadwal' ? 'text-white font-bold bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer"
                    >
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <span>Jadwal Kelas &amp; Sesi</span>
                        </div>
                        <span class="text-[9px] font-mono text-slate-400">3 Sesi</span>
                    </button>

                    <!-- Item 3: Rapor Siswa -->
                    <button 
                        @click="activeTab = 'rapor'"
                        :class="activeTab === 'rapor' ? 'text-white font-bold bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer"
                    >
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                            <span>Rapor Pembelajaran</span>
                        </div>
                        <span class="text-[9px] bg-amber-500/20 text-[#E9B65F] border border-amber-400/30 px-1.5 py-0.5 rounded font-bold">Cetak</span>
                    </button>

                    <!-- Item 4: Database Siswa -->
                    <button 
                        @click="activeTab = 'siswa'"
                        :class="activeTab === 'siswa' ? 'text-white font-bold bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer"
                    >
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            <span>Database Siswa</span>
                        </div>
                        <span class="text-[9px] font-mono text-slate-400">{{ $totalStudents }} Murid</span>
                    </button>
                </div>

                <!-- Section: TINDAKAN CEPAT -->
                <div class="space-y-1 pt-2 border-t border-white/10">
                    <p class="px-3 text-[10px] font-black uppercase tracking-wider text-slate-400/80 mb-2 font-mono">
                        AKSI &amp; TAUTAN CEPAT
                    </p>

                    <!-- Upload PDF Baru Button -->
                    <button 
                        @click="showCreateModal = true"
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold text-[#E9B65F] bg-amber-400/10 hover:bg-amber-400/20 border border-amber-400/20 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4 text-[#E9B65F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        <span>+ Terbitkan Modul Baru</span>
                    </button>

                    <!-- Kunjungi Panel Siswa -->
                    <a 
                        href="{{ url('/dashboard') }}" 
                        target="_blank"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-300 hover:text-white hover:bg-white/5 transition"
                    >
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                            <span>Buka Panel Siswa</span>
                        </div>
                        <span class="text-[9px] text-slate-500 font-mono">↗</span>
                    </a>
                </div>

            </div>

            <!-- Bottom Teacher Badge Card -->
            <div class="pt-3 border-t border-white/10 mt-2 space-y-2">
                <div class="bg-white/5 p-3 rounded-2xl border border-white/10 flex items-center justify-between">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#78A9DF] to-[#173F70] text-white flex items-center justify-center font-black text-xs shrink-0 shadow-xs">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-xs text-white truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] font-bold text-[#E9B65F] uppercase flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                TENTOR AKTIF
                            </p>
                        </div>
                    </div>
                </div>

                <div class="px-1 text-[9px] text-slate-400 flex items-center justify-between font-bold">
                    <span>STATUS LMS</span>
                    <span class="text-emerald-400 font-mono">TERHUBUNG OTOMATIS</span>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA (Scrollable) -->
        <main class="flex-1 h-full overflow-y-auto space-y-6 pr-1 custom-scroll">
        
        <!-- Flash Success Notification -->
        @if (session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-400 text-emerald-800 text-sm font-bold flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg bg-emerald-500 text-white flex items-center justify-center font-black">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
                <span class="text-xs text-emerald-600 font-mono">Tersinkronisasi Otomatis</span>
            </div>
        @endif

        <!-- WELCOME HERO BANNER (Teacher Studio) -->
        <div class="relative overflow-hidden bg-gradient-to-r from-[#173F70] via-[#1C4E8A] to-[#789B91] rounded-3xl p-6 sm:p-8 text-white border-3 border-[#0D2545] shadow-[6px_6px_0px_#0D2545]">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <div class="inline-flex items-center gap-2 bg-[#E9B65F] text-[#173F70] px-3 py-1 rounded-lg text-xs font-voxel uppercase">
                        <span>PANEL KENDALI TENTOR FISIKA</span>
                    </div>
                    <h1 class="font-display font-black text-2xl sm:text-4xl text-white">
                        Halo, {{ Auth::user()->name }}!
                    </h1>
                    <p class="text-slate-200 text-xs sm:text-sm leading-relaxed">
                        Kelola modul ajar PDF, unggah link/video pembelajaran yang langsung terhubung ke panel siswa, pantau rapor perkembangan kompetensi, dan kelola database seluruh murid bimbel EDUfisika.
                    </p>
                </div>

                <!-- Primary CTA: Tambah Modul Baru -->
                <button 
                    @click="showCreateModal = true" 
                    type="button" 
                    class="inline-flex items-center justify-center gap-2.5 bg-[#E9B65F] hover:bg-[#dfaa52] text-[#173F70] px-6 py-4 rounded-2xl font-black text-sm border-3 border-[#0D2545] shadow-[4px_4px_0px_#0D2545] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all shrink-0 active:scale-95 cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>Terbitkan Modul &amp; PDF Baru</span>
                </button>
            </div>
        </div>

        <!-- STATS COUNTER CARDS -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <!-- Card 1: Total Modul -->
            <div class="bg-white p-5 sm:p-6 rounded-2xl border-2 border-slate-200 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-[#173F70]/10 text-[#173F70] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Modul Ajar Aktif</p>
                    <p class="font-display font-black text-2xl text-[#173F70]">{{ $totalModules }} Bab</p>
                </div>
            </div>

            <!-- Card 2: Total Siswa -->
            <div class="bg-white p-5 sm:p-6 rounded-2xl border-2 border-slate-200 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-[#78A9DF]/20 text-[#173F70] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Siswa Terdaftar</p>
                    <p class="font-display font-black text-2xl text-[#173F70]">{{ $totalStudents }} Murid</p>
                </div>
            </div>

            <!-- Card 3: Rata-Rata UTBK -->
            <div class="bg-white p-5 sm:p-6 rounded-2xl border-2 border-slate-200 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-[#E9B65F]/20 text-[#173F70] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Rata-rata Skor UTBK</p>
                    <p class="font-display font-black text-2xl text-[#173F70]">764 / 1000</p>
                </div>
            </div>

            <!-- Card 4: Sesi Kelas -->
            <div class="bg-white p-5 sm:p-6 rounded-2xl border-2 border-slate-200 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-[#789B91]/20 text-[#173F70] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Sesi Terjadwal</p>
                    <p class="font-display font-black text-xl text-[#173F70]">3 Sesi Aktif</p>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- TAB 1: KELOLA MODUL AJAR (FORMAT RAK & KARTU SISWA DENGAN 6 TAHAP INPUT)-->
        <!-- ===================================================================== -->
        <div x-show="activeTab === 'materi'" class="space-y-6">
            
            <!-- TOP BAR KONTROL: SWITCH MODE TAMPILAN RAK / TABEL -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-xs font-black text-[#173F70] uppercase tracking-wider flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-[#78A9DF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        <span>Tampilan Modul Guru:</span>
                    </span>
                    <div class="inline-flex bg-slate-100 p-1 rounded-xl border border-slate-200 text-xs font-bold">
                        <button 
                            type="button"
                            @click="viewMode = 'shelf'"
                            :class="viewMode === 'shelf' ? 'bg-[#173F70] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                            class="px-3 py-1.5 rounded-lg transition-all flex items-center gap-1.5 cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            <span>Rak &amp; Kartu Siswa (Visual)</span>
                        </button>
                        <button 
                            type="button"
                            @click="viewMode = 'table'"
                            :class="viewMode === 'table' ? 'bg-[#173F70] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                            class="px-3 py-1.5 rounded-lg transition-all flex items-center gap-1.5 cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                            <span>Tabel Ringkas (Admin)</span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                    <span class="text-xs text-slate-500 font-mono hidden md:inline">
                        Total {{ $totalModules }} Modul Tersedia
                    </span>
                    <button 
                        @click="showCreateModal = true"
                        type="button"
                        class="px-4 py-2 bg-[#E9B65F] hover:bg-[#dfaa52] text-[#173F70] rounded-xl text-xs font-black transition flex items-center gap-1.5 shadow-xs cursor-pointer active:scale-95"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        <span>+ Terbitkan Modul Baru</span>
                    </button>
                </div>
            </div>

            <!-- ================================================================= -->
            <!-- SUB-VIEW 1: TAMPILAN RAK KATEGORI (Ketika selectedShelf === null)  -->
            <!-- ================================================================= -->
            <div x-show="viewMode === 'shelf' && !selectedShelf" class="space-y-6">
                
                <!-- HERO BANNER RAK UNTUK GURU -->
                <div class="relative overflow-hidden bg-[#0D2545] rounded-3xl p-6 sm:p-8 text-white border border-[#173F70] shadow-md flex items-center justify-between">
                    <div class="space-y-3 z-10 max-w-3xl">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#173F70]/80 text-emerald-400 border border-emerald-500/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            STUDIO KURIKULUM &amp; KELOLA MATERI GURU
                        </span>

                        <h2 class="font-display font-black text-2xl sm:text-3xl text-white tracking-tight">
                            Pilih Rak Materi <span class="text-[#78A9DF]">Untuk Mengisi Tugas &amp; Modul</span>
                        </h2>

                        <p class="text-xs text-slate-300 leading-relaxed">
                            Bentuk dan urutan materi di sini disamakan persis dengan tampilan di panel murid. Guru bertindak sebagai pengelola isi materi (memasukkan tugas pre-test, modul PDF, link video YouTube/upload video, latihan HOTS, post-test, dan rangkuman) sehingga Anda tidak bingung menempatkan materi.
                        </p>
                    </div>
                </div>

                <!-- GRID 4 RAK KATEGORI FISIKA (Persis Tampilan Siswa) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <template x-for="shelf in shelves" :key="shelf.id">
                        <div 
                            @click="selectedShelf = shelf.id"
                            class="bg-white rounded-3xl p-6 border-2 transition-all duration-300 cursor-pointer flex flex-col justify-between group hover:-translate-y-1"
                            :class="shelf.id === 'elektrostatis' ? 'border-[#173F70] shadow-md hover:shadow-xl ring-2 ring-[#78A9DF]/20' : 'border-slate-200/90 shadow-xs hover:border-slate-300 hover:shadow-md'"
                        >
                            <div class="space-y-4">
                                <!-- Header Rak: Icon & Badge Status -->
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3.5">
                                        <div 
                                            class="w-13 h-13 rounded-2xl flex items-center justify-center text-2xl shadow-xs transition-transform group-hover:scale-110"
                                            :class="shelf.id === 'elektrostatis' ? 'bg-[#0D2545] text-amber-400' : 'bg-slate-100 text-slate-700'"
                                            x-text="shelf.icon"
                                        ></div>
                                        <div>
                                            <h3 class="font-display font-black text-lg text-[#173F70] group-hover:text-blue-700 transition-colors" x-text="shelf.title"></h3>
                                            <p class="text-xs text-slate-500 font-medium" x-text="shelf.subtitle"></p>
                                        </div>
                                    </div>

                                    <span 
                                        class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border shrink-0"
                                        :class="shelf.badgeColor"
                                        x-text="getShelfCount(shelf.id) + ' Modul Aktif'"
                                    ></span>
                                </div>

                                <!-- Deskripsi Rak -->
                                <p class="text-xs text-slate-600 leading-relaxed line-clamp-2" x-text="shelf.desc"></p>

                                <!-- Topik-Topik Fisika di Rak Ini -->
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    <template x-for="(tp, tidx) in shelf.topics" :key="tidx">
                                        <span 
                                            class="px-2.5 py-1 rounded-lg text-[10.5px] font-bold"
                                            :class="shelf.id === 'elektrostatis' ? 'bg-sky-50 text-blue-800 border border-sky-100' : 'bg-slate-50 text-slate-600 border border-slate-100'"
                                            x-text="tp"
                                        ></span>
                                    </template>
                                </div>
                            </div>

                            <!-- Action Button Rak -->
                            <div class="pt-5 border-t border-slate-100 mt-4 flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-500 font-mono">
                                    <span x-text="getShelfCount(shelf.id)"></span> Bab Terdaftar
                                </span>
                                <button 
                                    type="button"
                                    class="px-4 py-2 rounded-xl text-xs font-black flex items-center gap-1.5 transition-all shadow-xs bg-[#173F70] hover:bg-[#0D2545] text-white group-hover:translate-x-0.5 cursor-pointer"
                                >
                                    <span>Buka &amp; Kelola Modul di Rak Ini</span>
                                    <span>→</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

            </div>

            <!-- ================================================================= -->
            <!-- SUB-VIEW 2: DETAIL RAK & KARTU MODUL (Saat selectedShelf dipilih) -->
            <!-- ================================================================= -->
            <div x-show="viewMode === 'shelf' && selectedShelf" class="space-y-6">
                
                <!-- Navigasi Balik & Breadcrumb -->
                <div class="flex flex-wrap items-center justify-between gap-3 pb-1">
                    <button 
                        type="button" 
                        @click="selectedShelf = null"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-black text-[#173F70] shadow-2xs hover:shadow-xs transition active:scale-[0.98] cursor-pointer"
                    >
                        <span>←</span>
                        <span>Kembali ke Semua Rak Kategori</span>
                    </button>

                    <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                        <span>Pusat Modul Guru</span>
                        <span>/</span>
                        <span class="text-[#173F70] font-black uppercase tracking-wider" x-text="getCurrentShelf()?.title"></span>
                    </div>
                </div>

                <!-- Banner Header Rak Terpilih -->
                <div class="relative overflow-hidden bg-[#0D2545] rounded-3xl p-6 sm:p-8 text-white border border-[#173F70] shadow-md flex items-center justify-between">
                    <div class="space-y-3 z-10 max-w-3xl">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#173F70]/80 text-[#E9B65F] border border-amber-400/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                            MANAJEMEN KONTEN &amp; TUGAS BERURUTAN
                        </span>

                        <h2 class="font-display font-black text-2xl sm:text-3xl text-white tracking-tight flex items-center gap-3">
                            <span x-text="getCurrentShelf()?.icon"></span>
                            <span x-text="getCurrentShelf()?.title"></span>
                        </h2>

                        <p class="text-xs text-slate-300 leading-relaxed">
                            Di bawah ini adalah kartu-kartu materi yang dilihat murid. Sebagai guru, Anda dapat mengklik kotak <strong>Pre-Test, Materi &amp; PDF, Video, Latihan Soal, Post-Test, atau Rangkuman</strong> di setiap kartu untuk memasukkan isi materi &amp; tugas dengan mudah!
                        </p>
                    </div>

                    <div class="hidden lg:block shrink-0">
                        <button 
                            @click="showCreateModal = true"
                            type="button"
                            class="px-5 py-3 bg-[#E9B65F] hover:bg-[#dfaa52] text-[#173F70] rounded-2xl font-black text-xs shadow-md transition active:scale-95 cursor-pointer"
                        >
                            + Tambah Modul di Rak Ini
                        </button>
                    </div>
                </div>

                <!-- Search Bar Dalam Rak -->
                <div class="flex items-center justify-between gap-4">
                    <div class="relative w-full sm:w-96">
                        <input 
                            type="text" 
                            x-model="materiSearch" 
                            placeholder="Cari modul dalam rak ini..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-white border border-slate-200 text-xs font-semibold focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden shadow-2xs"
                        />
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </div>
                    <span class="text-xs text-slate-500 font-bold hidden sm:inline" x-text="getShelfModules(selectedShelf).length + ' Modul Terbit'"></span>
                </div>

                <!-- GRID KARTU MODUL PERSIS BENTUK MURID (TETAPI MODE GURU MEMASUKKAN MATERI) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-6">
                    <template x-for="(mod, mIdx) in getShelfModules(selectedShelf)" :key="mod.id">
                        <div 
                            x-show="!materiSearch || mod.title.toLowerCase().includes(materiSearch.toLowerCase()) || (mod.summary && mod.summary.toLowerCase().includes(materiSearch.toLowerCase()))"
                            class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden flex flex-col justify-between transition-all hover:shadow-lg group"
                        >
                            
                            <!-- Cover Bagian Atas: Header Gambar Ilmiah Fisika Sesuai Topik -->
                            <div class="h-44 relative overflow-hidden flex items-center justify-center bg-slate-900">
                                
                                <!-- Kategori Badge Kiri Atas -->
                                <span 
                                    class="absolute top-3 left-3 z-20 px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider bg-[#0D2545]/85 text-white backdrop-blur-xs border border-white/10"
                                    x-text="mod.category"
                                ></span>

                                <!-- Status Badge Kanan Atas -->
                                <span 
                                    class="absolute top-3 right-3 z-20 px-2.5 py-1 rounded-md text-[9.5px] font-black bg-[#E9B65F] text-[#0D2545] shadow-xs"
                                    x-text="'★ Bab ' + (mIdx + 1) + ' • ' + (mod.duration_minutes || 45) + ' Menit'"
                                ></span>

                                <!-- Diagram Fisika Vektor Sesuai Topik -->
                                <div class="w-full h-full relative bg-gradient-to-tr from-slate-900 via-[#173F70] to-blue-900 flex items-center justify-center p-3 select-none">
                                    <svg class="w-full h-full opacity-90" viewBox="0 0 200 120" fill="none">
                                        <!-- Medan / Gelombang / Garis Gaya Fisika -->
                                        <path d="M30 60 Q 65 20, 100 60 T 170 60" stroke="#78A9DF" stroke-width="2" stroke-dasharray="4 2"/>
                                        <circle cx="65" cy="60" r="14" fill="#EF4444" stroke="#FFFFFF" stroke-width="2"/>
                                        <text x="60" y="65" fill="#FFFFFF" font-size="14" font-weight="bold">+</text>
                                        <circle cx="135" cy="60" r="14" fill="#3B82F6" stroke="#FFFFFF" stroke-width="2"/>
                                        <text x="131" y="64" fill="#FFFFFF" font-size="16" font-weight="bold">-</text>
                                        <line x1="82" y1="60" x2="118" y2="60" stroke="#10B981" stroke-width="2.5"/>
                                        <text x="96" y="53" fill="#10B981" font-size="9" font-weight="bold">F</text>
                                    </svg>
                                </div>
                            </div>

                            <!-- Body Section Kartu Modul -->
                            <div class="p-5 space-y-4 flex-1 flex flex-col justify-between">
                                
                                <div class="space-y-3">
                                    <div>
                                        <h3 
                                            class="font-display font-black text-base text-[#173F70] leading-snug line-clamp-2"
                                            x-text="mod.title"
                                        ></h3>
                                        <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed" x-text="mod.summary"></p>
                                    </div>

                                    <!-- 6 KOTAK TAHAP MATERI (TEMPAT GURU MEMASUKKAN & MENGELOLA ISI TUGAS) -->
                                    <div class="space-y-1.5 pt-1">
                                        <p class="text-[10px] font-black uppercase text-slate-400 tracking-wider font-mono">
                                            TEMPAT GURU MEMASUKKAN MATERI:
                                        </p>

                                        <!-- 1. Pretest -->
                                        <div 
                                            @click="openManageModule(mod, 'pretest')"
                                            class="p-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 flex items-center justify-between text-xs transition cursor-pointer group/step"
                                            title="Klik untuk memasukkan / mengedit soal Pre-Test"
                                        >
                                            <span class="font-bold text-slate-700 flex items-center gap-2">
                                                <span>📝</span>
                                                <span class="group-hover/step:text-[#173F70]">1. PRE-TEST</span>
                                            </span>
                                            <span class="px-2 py-0.5 rounded text-[9.5px] font-black bg-blue-50 text-blue-700 border border-blue-200 uppercase">
                                                Kelola Soal ✎
                                            </span>
                                        </div>

                                        <!-- 2. Materi & PDF -->
                                        <div 
                                            @click="openManageModule(mod, 'materi')"
                                            class="p-2.5 rounded-xl border flex items-center justify-between text-xs transition cursor-pointer group/step"
                                            :class="mod.file_path ? 'bg-emerald-50/70 border-emerald-200 text-emerald-900' : 'bg-amber-50/60 border-amber-200 text-amber-900'"
                                            title="Klik untuk memasukkan / mengunggah file PDF Modul Ajar"
                                        >
                                            <span class="font-bold flex items-center gap-2">
                                                <span>📖</span>
                                                <span class="group-hover/step:text-[#173F70]">2. MATERI &amp; PDF</span>
                                            </span>
                                            <span 
                                                class="px-2 py-0.5 rounded text-[9.5px] font-black uppercase"
                                                :class="mod.file_path ? 'bg-emerald-200 text-emerald-800' : 'bg-amber-200 text-amber-800'"
                                                x-text="mod.file_path ? 'PDF Terpasang ✓' : '+ Upload PDF'"
                                            ></span>
                                        </div>

                                        <!-- 3. Video -->
                                        <div 
                                            @click="openManageModule(mod, 'video')"
                                            class="p-2.5 rounded-xl border flex items-center justify-between text-xs transition cursor-pointer group/step"
                                            :class="mod.video_url ? 'bg-blue-50/70 border-blue-200 text-blue-900' : 'bg-slate-50 border-slate-200 text-slate-700'"
                                            title="Klik untuk memasukkan link YouTube atau upload video"
                                        >
                                            <span class="font-bold flex items-center gap-2">
                                                <span>🎬</span>
                                                <span class="group-hover/step:text-[#173F70]">3. VIDEO TENTOR</span>
                                            </span>
                                            <span 
                                                class="px-2 py-0.5 rounded text-[9.5px] font-black uppercase"
                                                :class="mod.video_url ? 'bg-blue-200 text-blue-800' : 'bg-slate-200 text-slate-700'"
                                                x-text="mod.video_url ? 'Video Siap ✓' : '+ Pasang Video'"
                                            ></span>
                                        </div>

                                        <!-- 4. Latihan Soal -->
                                        <div 
                                            @click="openManageModule(mod, 'latihan')"
                                            class="p-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 flex items-center justify-between text-xs transition cursor-pointer group/step"
                                            title="Klik untuk memasukkan soal latihan mandiri HOTS"
                                        >
                                            <span class="font-bold text-slate-700 flex items-center gap-2">
                                                <span>✍️</span>
                                                <span class="group-hover/step:text-[#173F70]">4. LATIHAN HOTS</span>
                                            </span>
                                            <span class="px-2 py-0.5 rounded text-[9.5px] font-black bg-slate-200 text-slate-700 uppercase">
                                                Soal Mandiri ✎
                                            </span>
                                        </div>

                                        <!-- 5. Postes -->
                                        <div 
                                            @click="openManageModule(mod, 'posttest')"
                                            class="p-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 flex items-center justify-between text-xs transition cursor-pointer group/step"
                                            title="Klik untuk memasukkan evaluasi post-test kelulusan"
                                        >
                                            <span class="font-bold text-slate-700 flex items-center gap-2">
                                                <span>🎯</span>
                                                <span class="group-hover/step:text-[#173F70]">5. POST-TEST</span>
                                            </span>
                                            <span class="px-2 py-0.5 rounded text-[9.5px] font-black bg-slate-200 text-slate-700 uppercase">
                                                Evaluasi Akhir ✎
                                            </span>
                                        </div>

                                        <!-- 6. Rangkuman -->
                                        <div 
                                            @click="openManageModule(mod, 'rangkuman')"
                                            class="p-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 flex items-center justify-between text-xs transition cursor-pointer group/step"
                                            title="Klik untuk memasukkan intisari rangkuman rumus"
                                        >
                                            <span class="font-bold text-slate-700 flex items-center gap-2">
                                                <span>📌</span>
                                                <span class="group-hover/step:text-[#173F70]">6. RANGKUMAN</span>
                                            </span>
                                            <span class="px-2 py-0.5 rounded text-[9.5px] font-black bg-slate-200 text-slate-700 uppercase">
                                                Rumus &amp; Intisari ✎
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Button Guru Bawah Kartu -->
                                <div class="pt-3 border-t border-slate-100 space-y-2">
                                    <button 
                                        type="button"
                                        @click="openManageModule(mod, 'materi')"
                                        class="w-full bg-[#173F70] hover:bg-[#0D2545] text-white py-2.5 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition shadow-xs cursor-pointer active:scale-95"
                                    >
                                        <svg class="w-4 h-4 text-[#E9B65F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                        <span>Kelola Isi Materi &amp; Tugas (6 Tahap)</span>
                                    </button>

                                    <div class="flex items-center gap-2">
                                        <button 
                                            type="button"
                                            @click="openEditModal(mod)"
                                            class="flex-1 py-1.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition text-center"
                                        >
                                            Edit Data Bab
                                        </button>
                                        <form 
                                            :action="'/admin/materi/' + mod.id" 
                                            method="POST" 
                                            class="inline-block"
                                            onsubmit="return confirm('Hapus modul ini dari LMS? Tindakan ini tidak dapat dibatalkan.');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button 
                                                type="submit" 
                                                class="py-1.5 px-3 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl text-xs font-semibold transition cursor-pointer"
                                                title="Hapus Modul"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </template>
                </div>

            </div>

            <!-- ================================================================= -->
            <!-- SUB-VIEW 3: TABEL RINGKAS (Jika Guru Ingin Tampilan Tabel Admin)   -->
            <!-- ================================================================= -->
            <div x-show="viewMode === 'table'" class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-display font-black text-lg text-[#173F70]">Tabel Ringkasan Modul Ajar Seluruh Topik</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Tampilan data ringkas untuk monitoring cepat seluruh bab fisika.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80">
                            <tr>
                                <th class="px-6 py-4">No &amp; Judul Modul</th>
                                <th class="px-6 py-4">Kategori &amp; Jenjang</th>
                                <th class="px-6 py-4">Modul Ajar PDF</th>
                                <th class="px-6 py-4">Media Video</th>
                                <th class="px-6 py-4">Rumus Highlight</th>
                                <th class="px-6 py-4 text-center">Aksi Guru</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse ($modules as $index => $mod)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="w-7 h-7 rounded-lg bg-[#173F70] text-white font-black text-xs flex items-center justify-center shrink-0">
                                                {{ $index + 1 }}
                                            </span>
                                            <div>
                                                <p class="font-bold text-slate-900 text-sm leading-snug">{{ $mod->title }}</p>
                                                <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-1 max-w-sm">{{ $mod->summary }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase bg-[#78A9DF]/20 text-[#173F70]">
                                            {{ $mod->category }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($mod->file_path)
                                            <a href="{{ asset($mod->file_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold text-[11px] hover:bg-emerald-100 transition">
                                                <span>PDF Siap</span> ↗
                                            </a>
                                        @else
                                            <span class="text-slate-400 italic text-[11px]">Belum ada</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($mod->video_url)
                                            <a href="{{ $mod->video_url }}" target="_blank" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 text-blue-800 border border-blue-200 font-bold text-[11px] hover:bg-blue-100 transition">
                                                <span>Video Aktif</span> ↗
                                            </a>
                                        @else
                                            <span class="text-slate-400 italic text-[11px]">Belum ada</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 font-mono text-[#173F70]">
                                        {{ $mod->formula_highlight ?: '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <button 
                                            type="button" 
                                            @click="openManageModule(@json($mod), 'materi')"
                                            class="px-3 py-1 bg-[#173F70] text-white rounded-lg text-xs font-bold hover:bg-[#0D2545] transition cursor-pointer"
                                        >
                                            Kelola Isi
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-400">Belum ada modul ajar yang diterbitkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- ===================================================================== -->
        <!-- TAB 2: JADWAL KELAS & SESI LIVE (TERKONEKSI LANGSUNG KE SISWA)        -->
        <!-- ===================================================================== -->
        <div x-show="activeTab === 'jadwal'" class="space-y-6" style="display: none;">
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <h3 class="font-display font-black text-xl text-[#173F70]">Jadwal Kelas Online &amp; Praktik Studio</h3>
                    <p class="text-xs text-slate-500 mt-1">Sesi kelas yang diatur di sini akan otomatis tampil pada menu Jadwal Kelas siswa.</p>
                </div>
                <button 
                    type="button" 
                    @click="showJadwalModal = true"
                    class="px-5 py-3 rounded-2xl bg-[#173F70] hover:bg-[#0D2545] text-white font-bold text-xs flex items-center gap-2 shadow-xs transition cursor-pointer"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>+ Buat Jadwal Sesi Baru</span>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($schedules as $sch)
                    <div class="bg-white rounded-3xl p-6 border-2 border-slate-200/90 shadow-sm flex flex-col justify-between space-y-5 relative overflow-hidden group hover:border-[#173F70] transition-all">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $sch['type'] === 'online' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    ● {{ strtoupper($sch['type']) }} ({{ $sch['platform'] }})
                                </span>
                                <span class="text-[11px] font-bold text-slate-400">Aktif</span>
                            </div>

                            <h4 class="font-bold text-base text-slate-900 group-hover:text-[#173F70] transition-colors leading-snug">
                                {{ $sch['title'] }}
                            </h4>

                            <div class="space-y-2 text-xs text-slate-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    <span class="font-semibold text-slate-800">{{ $sch['datetime'] }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span class="truncate">{{ $sch['link'] }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    <span class="font-bold text-[#E9B65F]">{{ $sch['quota'] }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                            <a 
                                href="{{ Str::startsWith($sch['link'], 'http') ? $sch['link'] : '#' }}" 
                                target="_blank"
                                class="flex-1 py-2.5 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white font-bold text-xs text-center transition shadow-2xs"
                            >
                                Buka Sesi Kelas
                            </a>
                            <button 
                                type="button" 
                                onclick="navigator.clipboard.writeText('{{ $sch['link'] }}'); alert('Tautan kelas berhasil disalin!');"
                                class="p-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition cursor-pointer"
                                title="Salin Link Kelas"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- TAB 3: RAPOR PEMBELAJARAN SISWA (LENGKAP DENGAN FITUR CETAK RAPOR)   -->
        <!-- ===================================================================== -->
        <div x-show="activeTab === 'rapor'" class="space-y-6" style="display: none;">
            
            <!-- Rapor Header & Summary -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <h3 class="font-display font-black text-xl text-[#173F70]">Rapor Kemajuan Belajar &amp; Evaluasi Siswa</h3>
                    <p class="text-xs text-slate-500 mt-1">Pantau perkembangan HOTS, perolehan XP, skor tryout UTBK, dan terbitkan rapor hasil evaluasi.</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs font-bold text-slate-600 bg-slate-100 px-3 py-1.5 rounded-xl">
                        Standar UTBK-SNBT 2026
                    </span>
                </div>
            </div>

            <!-- Tabel Rapor Siswa -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4">Nama Siswa &amp; Sekolah</th>
                                <th class="px-6 py-4">Skor UTBK</th>
                                <th class="px-6 py-4">Level HOTS &amp; XP</th>
                                <th class="px-6 py-4">Modul Tuntas</th>
                                <th class="px-6 py-4">Predikat Kompetensi</th>
                                <th class="px-6 py-4 text-center">Aksi Rapor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @foreach ($students as $student)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <!-- Siswa -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#173F70] to-[#78A9DF] text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-2xs">
                                                {{ strtoupper(substr($student->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-900 text-sm leading-tight">{{ $student->name }}</p>
                                                <p class="text-[11px] text-slate-400 font-mono mt-0.5">{{ $student->school }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Skor UTBK -->
                                    <td class="px-6 py-4">
                                        <div>
                                            <div class="flex items-center justify-between text-xs font-black mb-1">
                                                <span class="text-slate-900 font-display">{{ $student->utbk_score }}</span>
                                                <span class="text-[10px] text-slate-400">/ 1000</span>
                                            </div>
                                            <div class="w-28 h-2 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="h-full bg-gradient-to-r from-[#173F70] to-[#78A9DF] rounded-full" style="width: {{ ($student->utbk_score / 1000) * 100 }}%"></div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- HOTS Level & XP -->
                                    <td class="px-6 py-4">
                                        <div class="space-y-1">
                                            <span class="inline-flex items-center gap-1 font-black text-amber-600 bg-amber-50 px-2.5 py-0.5 rounded-lg border border-amber-200/60">
                                                <span>Level {{ $student->hots_level }}</span>
                                                <span class="text-[10px] text-slate-400">/ 1000</span>
                                            </span>
                                            <p class="text-[10px] font-bold text-emerald-600 font-mono">+{{ number_format($student->total_xp) }} XP</p>
                                        </div>
                                    </td>

                                    <!-- Modul Selesai -->
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-800">
                                            <span>{{ $student->completed_modules }}</span>
                                            <span class="text-slate-400">/ {{ $totalModules }} Modul</span>
                                        </div>
                                    </td>

                                    <!-- Predikat -->
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $student->predicate_color === 'emerald' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($student->predicate_color === 'blue' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                            {{ $student->predicate }}
                                        </span>
                                    </td>

                                    <!-- Aksi Rapor -->
                                    <td class="px-6 py-4 text-center">
                                        <button 
                                            type="button" 
                                            @click="openRapor({{ json_encode($student) }})"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white text-xs font-bold transition shadow-2xs cursor-pointer"
                                        >
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                            <span>Buka &amp; Cetak Rapor</span>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- TAB 4: DATABASE SISWA (INFO KONTAK, STATUS & AKSI CEPAT)              -->
        <!-- ===================================================================== -->
        <div x-show="activeTab === 'siswa'" class="space-y-6" style="display: none;">
            
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="relative w-full sm:w-96">
                    <input 
                        type="text" 
                        x-model="studentSearch" 
                        placeholder="Cari nama siswa, email, atau asal sekolah..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden"
                    />
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>

                <div class="text-xs font-bold text-slate-500">
                    Total Siswa Terdaftar: <strong class="text-[#173F70]">{{ $totalStudents }} Orang</strong>
                </div>
            </div>

            <!-- Tabel Database Siswa -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4">Profil Siswa</th>
                                <th class="px-6 py-4">Kontak WhatsApp / HP</th>
                                <th class="px-6 py-4">Asal Sekolah</th>
                                <th class="px-6 py-4">Tanggal Bergabung</th>
                                <th class="px-6 py-4">Status Akun</th>
                                <th class="px-6 py-4 text-center">Hubungi / Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @foreach ($students as $st)
                                <tr 
                                    x-show="!studentSearch || '{{ strtolower($st->name) }}'.includes(studentSearch.toLowerCase()) || '{{ strtolower($st->email) }}'.includes(studentSearch.toLowerCase()) || '{{ strtolower($st->school) }}'.includes(studentSearch.toLowerCase())"
                                    class="hover:bg-slate-50/80 transition"
                                >
                                    <!-- Profil -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#173F70] to-[#78A9DF] text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-2xs">
                                                {{ strtoupper(substr($st->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-900 text-sm leading-tight">{{ $st->name }}</p>
                                                <p class="text-[11px] text-slate-400 font-mono mt-0.5">{{ $st->email }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Kontak -->
                                    <td class="px-6 py-4 font-mono font-bold text-slate-800">
                                        {{ $st->phone }}
                                    </td>

                                    <!-- Sekolah -->
                                    <td class="px-6 py-4 font-semibold text-slate-800">
                                        {{ $st->school }}
                                    </td>

                                    <!-- Tanggal Gabung -->
                                    <td class="px-6 py-4 text-slate-500 font-mono text-[11px]">
                                        {{ $st->created_at->format('d M Y') }}
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif Belajar
                                        </span>
                                    </td>

                                    <!-- Aksi WhatsApp & Rapor -->
                                    <td class="px-6 py-4 text-center">
                                        <div class="inline-flex items-center gap-2">
                                            <a 
                                                href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $st->phone)) }}?text=Halo%20{{ urlencode($st->name) }},%20ini%20dari%20Tentor%20EDUfisika..." 
                                                target="_blank"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition shadow-2xs"
                                                title="Kirim pesan WhatsApp"
                                            >
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                                                <span>WhatsApp</span>
                                            </a>

                                            <button 
                                                type="button" 
                                                @click="openRapor({{ json_encode($st) }})"
                                                class="p-2 rounded-xl text-slate-500 hover:text-[#173F70] hover:bg-slate-100 border border-slate-200 transition cursor-pointer"
                                                title="Buka Rapor Siswa"
                                            >
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        </main>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL 0: STUDIO EDITOR MODUL 6 TAHAP (Tempat Guru Memasukkan Materi & Tugas)-->
    <!-- ========================================================================= -->
    <div 
        x-show="showManageModal" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4"
        style="display: none;"
    >
        <div 
            @click.away="showManageModal = false"
            class="bg-white w-full max-w-4xl rounded-3xl shadow-2xl border-2 border-[#173F70] overflow-hidden my-8"
        >
            <!-- Modal Header -->
            <div class="bg-[#173F70] text-white p-6 flex items-center justify-between border-b-2 border-[#0D2545]">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-[#E9B65F] text-[#173F70] flex items-center justify-center font-black text-sm shrink-0 shadow-xs">
                        6T
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded text-[9.5px] font-black uppercase bg-[#78A9DF]/30 text-sky-200 border border-sky-400/30" x-text="activeManageModule?.category"></span>
                            <span class="text-xs text-slate-300 font-mono">• Studio Konten Guru</span>
                        </div>
                        <h3 class="font-display font-black text-lg text-white mt-0.5" x-text="activeManageModule?.title"></h3>
                    </div>
                </div>

                <button 
                    @click="showManageModal = false" 
                    type="button" 
                    class="w-9 h-9 rounded-xl bg-white/10 hover:bg-rose-600 text-white flex items-center justify-center transition border border-white/20 cursor-pointer text-sm font-bold"
                >
                    ✕
                </button>
            </div>

            <!-- 6 TABS NAVIGASI EDITOR MATERI GURU (Persis 6 Tahap Belajar Murid) -->
            <div class="bg-slate-100 border-b border-slate-200 px-6 py-2 flex items-center gap-1.5 overflow-x-auto text-xs font-bold">
                <!-- 1. Pretest -->
                <button 
                    type="button"
                    @click="activeManageStep = 'pretest'"
                    :class="activeManageStep === 'pretest' ? 'bg-[#173F70] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'"
                    class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 shrink-0 cursor-pointer"
                >
                    <span>📝</span>
                    <span>1. Pre-Test</span>
                </button>

                <!-- 2. Materi & PDF -->
                <button 
                    type="button"
                    @click="activeManageStep = 'materi'"
                    :class="activeManageStep === 'materi' ? 'bg-[#173F70] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'"
                    class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 shrink-0 cursor-pointer"
                >
                    <span>📖</span>
                    <span>2. Materi &amp; PDF</span>
                    <span x-show="activeManageModule?.file_path" class="w-2 h-2 rounded-full bg-emerald-400"></span>
                </button>

                <!-- 3. Video -->
                <button 
                    type="button"
                    @click="activeManageStep = 'video'"
                    :class="activeManageStep === 'video' ? 'bg-[#173F70] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'"
                    class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 shrink-0 cursor-pointer"
                >
                    <span>🎬</span>
                    <span>3. Video Pembahasan</span>
                    <span x-show="activeManageModule?.video_url" class="w-2 h-2 rounded-full bg-blue-400"></span>
                </button>

                <!-- 4. Latihan -->
                <button 
                    type="button"
                    @click="activeManageStep = 'latihan'"
                    :class="activeManageStep === 'latihan' ? 'bg-[#173F70] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'"
                    class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 shrink-0 cursor-pointer"
                >
                    <span>✍️</span>
                    <span>4. Latihan Soal HOTS</span>
                </button>

                <!-- 5. Postest -->
                <button 
                    type="button"
                    @click="activeManageStep = 'posttest'"
                    :class="activeManageStep === 'posttest' ? 'bg-[#173F70] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'"
                    class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 shrink-0 cursor-pointer"
                >
                    <span>🎯</span>
                    <span>5. Post-Test Evaluasi</span>
                </button>

                <!-- 6. Rangkuman -->
                <button 
                    type="button"
                    @click="activeManageStep = 'rangkuman'"
                    :class="activeManageStep === 'rangkuman' ? 'bg-[#173F70] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'"
                    class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 shrink-0 cursor-pointer"
                >
                    <span>📌</span>
                    <span>6. Rangkuman &amp; Rumus</span>
                </button>
            </div>

            <!-- Form Body with Action Updating to Backend -->
            <form 
                :action="'/admin/materi/' + (activeManageModule ? activeManageModule.id : '')" 
                method="POST" 
                enctype="multipart/form-data" 
                class="p-6 sm:p-8 space-y-6"
            >
                @csrf
                @method('PUT')

                <!-- Hidden inputs to retain required module fields -->
                <input type="hidden" name="title" :value="activeManageModule?.title">
                <input type="hidden" name="category" :value="activeManageModule?.category">
                <input type="hidden" name="grade_level" :value="activeManageModule?.grade_level || 'SMA'">
                <input type="hidden" name="duration_minutes" :value="activeManageModule?.duration_minutes || 45">

                <!-- TAB KONTEN 1: PRE-TEST -->
                <div x-show="activeManageStep === 'pretest'" class="space-y-4">
                    <div class="bg-blue-50/70 p-4 rounded-2xl border border-blue-200 flex items-start gap-3">
                        <span class="text-xl">📝</span>
                        <div>
                            <h4 class="font-bold text-xs text-[#173F70] uppercase tracking-wide">Tahap 1: Soal Pre-Test Siswa</h4>
                            <p class="text-xs text-slate-600 mt-0.5">Soal ini dikerjakan murid saat pertama kali membuka modul sebelum bisa membaca teori, untuk mengukur pemahaman awal konsep fisika.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3 text-xs">
                        <div class="flex items-center justify-between font-bold text-slate-700">
                            <span>Daftar Bank Soal Pre-Test Aktif:</span>
                            <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 font-mono">Standar HOTS</span>
                        </div>
                        <div class="space-y-2">
                            <div class="p-3 bg-white rounded-xl border border-slate-200">
                                <p class="font-bold text-slate-900">Soal 1 (Identifikasi Gejala):</p>
                                <p class="text-slate-600 mt-1">Bagaimanakah arah resultan gaya elektrostatik muatan titik positif ketika berada di antara dua muatan uji sejenis?</p>
                                <span class="text-[10px] text-emerald-600 font-bold mt-2 block">✓ Kunci Jawaban: Saling Menolak Menuju Titik Nol</span>
                            </div>
                            <div class="p-3 bg-white rounded-xl border border-slate-200">
                                <p class="font-bold text-slate-900">Soal 2 (Persamaan Matematis):</p>
                                <p class="text-slate-600 mt-1">Jika jarak kedua muatan diperbesar menjadi 2 kali semula, berapakah perbandingan gaya interaksinya?</p>
                                <span class="text-[10px] text-emerald-600 font-bold mt-2 block">✓ Kunci Jawaban: Berkurang menjadi 1/4 F semula</span>
                            </div>
                        </div>
                        <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-900 text-[11px] leading-relaxed">
                            💡 Soal Pre-Test telah otomatis tersinkronisasi ke ruang ujian murid (maksimal 3-5 pertanyaan per bab untuk evaluasi awal yang ringkas dan efektif).
                        </div>
                    </div>
                </div>

                <!-- TAB KONTEN 2: MATERI & DOKUMEN PDF -->
                <div x-show="activeManageStep === 'materi'" class="space-y-5">
                    <div class="bg-emerald-50/70 p-4 rounded-2xl border border-emerald-200 flex items-start gap-3">
                        <span class="text-xl">📖</span>
                        <div>
                            <h4 class="font-bold text-xs text-emerald-950 uppercase tracking-wide">Tahap 2: Dokumen PDF Modul Ajar &amp; Teori Inti</h4>
                            <p class="text-xs text-emerald-800 mt-0.5">Unggah berkas modul ajar PDF guru. Berkas ini langsung otomatis terhubung ke tombol <strong>"Buka Reader PDF"</strong> dan tombol download di panel murid.</p>
                        </div>
                    </div>

                    <!-- Input Upload File PDF -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Unggah Berkas PDF Modul Ajar (Max 30 MB):</label>
                        <input 
                            type="file" 
                            name="pdf_file" 
                            accept=".pdf,.doc,.docx"
                            class="w-full p-2.5 rounded-xl border border-slate-300 text-xs font-semibold file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#173F70] file:text-white hover:file:bg-[#0D2545] cursor-pointer"
                        />
                        <template x-if="activeManageModule?.file_path">
                            <div class="flex items-center gap-2 mt-1.5 text-xs text-emerald-700 font-bold">
                                <span>✓ Berkas PDF Aktif:</span>
                                <a :href="'/' + activeManageModule?.file_path" target="_blank" class="underline hover:text-emerald-900 font-mono" x-text="activeManageModule?.file_path"></a>
                            </div>
                        </template>
                    </div>

                    <!-- Input URL PDF Eksternal -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Atau Tautan URL Dokumen PDF Eksternal:</label>
                        <input 
                            type="url" 
                            name="pdf_url" 
                            :value="activeManageModule?.file_path && activeManageModule?.file_path.startsWith('http') ? activeManageModule?.file_path : ''"
                            placeholder="https://drive.google.com/... atau https://server.com/modul.pdf"
                            class="w-full p-3 rounded-xl border border-slate-200 text-xs font-semibold focus:border-[#173F70] outline-hidden"
                        />
                    </div>

                    <!-- Ringkasan Konseptual -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Ringkasan Konseptual Teori Fisika:</label>
                        <textarea 
                            name="summary" 
                            rows="3" 
                            required
                            class="w-full p-3 rounded-xl border border-slate-200 text-xs font-semibold focus:border-[#173F70] outline-hidden leading-relaxed"
                            x-text="activeManageModule?.summary"
                        ></textarea>
                    </div>

                    <!-- Rumus Highlight -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Rumus Highlight Kunci (Tampil di Kotak Rumus Murid):</label>
                        <input 
                            type="text" 
                            name="formula_highlight" 
                            :value="activeManageModule?.formula_highlight"
                            placeholder="Contoh: F = k · (|q₁ · q₂|) / r² | k = 9×10⁹ N·m²/C²"
                            class="w-full p-3 rounded-xl border border-slate-200 text-xs font-mono font-bold text-[#173F70] focus:border-[#173F70] outline-hidden"
                        />
                    </div>
                </div>

                <!-- TAB KONTEN 3: VIDEO PEMBAHASAN -->
                <div x-show="activeManageStep === 'video'" class="space-y-5">
                    <div class="bg-blue-50/70 p-4 rounded-2xl border border-blue-200 flex items-start gap-3">
                        <span class="text-xl">🎬</span>
                        <div>
                            <h4 class="font-bold text-xs text-blue-950 uppercase tracking-wide">Tahap 3: Media Video Pembelajaran Fisika</h4>
                            <p class="text-xs text-blue-800 mt-0.5">Unggah rekaman video penjelasan konsep (MP4) atau tautkan video YouTube. Video ini langsung dapat diputar murid di Ruang Cinema Player Edufisika.</p>
                        </div>
                    </div>

                    <!-- Input Upload File Video -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Unggah File Video Pembahasan (MP4/WebM, Max 100 MB):</label>
                        <input 
                            type="file" 
                            name="video_file" 
                            accept="video/mp4,video/webm,video/mov"
                            class="w-full p-2.5 rounded-xl border border-slate-300 text-xs font-semibold file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#173F70] file:text-white hover:file:bg-[#0D2545] cursor-pointer"
                        />
                        <template x-if="activeManageModule?.video_url && !activeManageModule?.video_url.startsWith('http')">
                            <div class="text-xs text-blue-700 font-bold mt-1.5">
                                <span>✓ Video Unggahan Aktif:</span>
                                <span class="font-mono text-slate-800" x-text="activeManageModule?.video_url"></span>
                            </div>
                        </template>
                    </div>

                    <!-- Input Link YouTube -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700">Atau Tautan Video YouTube Pembahasan:</label>
                        <input 
                            type="url" 
                            name="video_url" 
                            :value="activeManageModule?.video_url"
                            placeholder="Contoh: https://www.youtube.com/watch?v=dQw4w9WgXcQ"
                            class="w-full p-3 rounded-xl border border-slate-200 text-xs font-semibold focus:border-[#173F70] outline-hidden font-mono"
                        />
                    </div>

                    <!-- Pratinjau Video Jika Tersedia -->
                    <template x-if="activeManageModule?.video_url">
                        <div class="p-4 bg-slate-900 rounded-2xl text-white space-y-2">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Pratinjau Video Murid:</span>
                            <template x-if="isVideoYouTube(activeManageModule?.video_url)">
                                <div class="w-full aspect-video rounded-xl overflow-hidden bg-black">
                                    <iframe 
                                        class="w-full h-full" 
                                        :src="'https://www.youtube.com/embed/' + getYouTubeId(activeManageModule?.video_url)"
                                        title="Pratinjau Video"
                                        frameborder="0"
                                        allowfullscreen
                                    ></iframe>
                                </div>
                            </template>
                            <template x-if="!isVideoYouTube(activeManageModule?.video_url)">
                                <div class="w-full aspect-video rounded-xl overflow-hidden bg-black">
                                    <video controls class="w-full h-full object-contain" :src="'/' + activeManageModule?.video_url"></video>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                <!-- TAB KONTEN 4: LATIHAN SOAL HOTS -->
                <div x-show="activeManageStep === 'latihan'" class="space-y-4">
                    <div class="bg-amber-50/70 p-4 rounded-2xl border border-amber-200 flex items-start gap-3">
                        <span class="text-xl">✍️</span>
                        <div>
                            <h4 class="font-bold text-xs text-amber-950 uppercase tracking-wide">Tahap 4: Latihan Soal Mandiri Standar UTBK (HOTS)</h4>
                            <p class="text-xs text-amber-800 mt-0.5">Latihan mandiri dikerjakan siswa setelah menyimak materi &amp; video untuk mengasah nalar tingkat tinggi (C4-C6).</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-white border border-slate-200 space-y-3 text-xs">
                        <div class="space-y-2">
                            <label class="block font-bold text-slate-800">Teks Soal Latihan Mandiri:</label>
                            <div class="p-3 bg-amber-50/50 rounded-xl border border-amber-200/60 font-serif text-slate-800 leading-relaxed">
                                Dua muatan titik q₁ = +4 μC dan q₂ = +9 μC terpisah sejauh 30 cm di udara. Tentukan titik koordinat di antara kedua muatan yang kuat medan listrik totalnya sama dengan nol!
                            </div>
                        </div>

                        <div class="space-y-2 pt-2">
                            <label class="block font-bold text-slate-800">Petunjuk Pengerjaan (Hint Siswa):</label>
                            <div class="p-2.5 bg-slate-100 rounded-xl font-mono text-[11px] text-slate-700">
                                Gunakan syarat kesetimbangan medan listrik E₁ = E₂, lalu substitusikan persamaan kuat medan E = k·q/r².
                            </div>
                        </div>

                        <div class="space-y-2 pt-2">
                            <label class="block font-bold text-slate-800">Kunci Jawaban Matematis:</label>
                            <div class="p-2.5 bg-emerald-50 rounded-xl font-bold text-emerald-800 text-[11px]">
                                r₁ = 12 cm dari muatan q₁ (atau 18 cm dari muatan q₂)
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB KONTEN 5: POST-TEST -->
                <div x-show="activeManageStep === 'posttest'" class="space-y-4">
                    <div class="bg-rose-50/70 p-4 rounded-2xl border border-rose-200 flex items-start gap-3">
                        <span class="text-xl">🎯</span>
                        <div>
                            <h4 class="font-bold text-xs text-rose-950 uppercase tracking-wide">Tahap 5: Kuis Evaluasi Kelulusan (Post-Test)</h4>
                            <p class="text-xs text-rose-800 mt-0.5">Siswa wajib lulus kuis evaluasi ini dengan skor minimal 75% untuk menyelesaikan bab dan membuka gembok modul berikutnya.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-800">Konfigurasi Ujian Post-Test:</span>
                            <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-800 font-black">KKM: 75 Poin</span>
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-slate-200 space-y-2">
                            <p class="font-bold text-slate-800">• Format: 5 Butir Soal Pilihan Ganda Bertingkat HOTS</p>
                            <p class="font-bold text-slate-800">• Durasi Waktu: 15 Menit</p>
                            <p class="font-bold text-slate-800">• Reward Selesai: +50 XP &amp; Tercatat di Rapor Belajar</p>
                        </div>
                    </div>
                </div>

                <!-- TAB KONTEN 6: RANGKUMAN -->
                <div x-show="activeManageStep === 'rangkuman'" class="space-y-4">
                    <div class="bg-slate-900 text-white p-4 rounded-2xl border border-slate-700 flex items-start gap-3">
                        <span class="text-xl">📌</span>
                        <div>
                            <h4 class="font-bold text-xs text-[#E9B65F] uppercase tracking-wide">Tahap 6: Rangkuman Konseptual &amp; Catatan Penting</h4>
                            <p class="text-xs text-slate-300 mt-0.5">Rangkuman inti yang dibaca murid pada akhir pembelajaran untuk memantapkan pemahaman dan persiapan UTBK.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-white border border-slate-200 space-y-3 text-xs">
                        <label class="block font-bold text-slate-800">Catatan Evaluasi / Tips Penting dari Tentor:</label>
                        <textarea 
                            rows="3" 
                            class="w-full p-3 rounded-xl border border-slate-200 text-xs font-semibold focus:border-[#173F70] outline-hidden leading-relaxed"
                            placeholder="Tuliskan tips pengerjaan soal cepat atau trik fisika untuk bab ini..."
                        >Fokuslah pada arah vektor gaya dan medan listrik. Jangan lupa kuadratkan nilai jarak r pada rumus gaya Coulomb!</textarea>
                    </div>
                </div>

                <!-- Footer Modal Action -->
                <div class="pt-5 border-t border-slate-100 flex items-center justify-between gap-3">
                    <button 
                        type="button" 
                        @click="showManageModal = false"
                        class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer"
                    >
                        Tutup
                    </button>

                    <button 
                        type="submit" 
                        class="px-6 py-2.5 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white text-xs font-bold shadow-xs transition cursor-pointer flex items-center gap-2"
                    >
                        <svg class="w-4 h-4 text-[#E9B65F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Simpan Pembaruan Materi &amp; Tugas</span>
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL 1: FORM TAMBAH MODUL AJAR (DENGAN UPLOAD PDF & VIDEO)               -->
    <!-- ========================================================================= -->
    <div 
        x-show="showCreateModal" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6"
        style="display: none;"
    >
        <div 
            @click.away="showCreateModal = false" 
            class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 border-2 border-slate-200 shadow-2xl space-y-6 max-h-[90vh] overflow-y-auto"
        >
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="font-display font-black text-xl text-[#173F70]">Terbitkan Modul &amp; PDF Pembelajaran</h3>
                    <p class="text-xs text-slate-500">File PDF dan Video yang diunggah akan otomatis terkoneksi ke akun murid.</p>
                </div>
                <button 
                    @click="showCreateModal = false" 
                    type="button" 
                    class="text-slate-400 hover:text-slate-700 text-lg p-2 rounded-xl hover:bg-slate-100 transition cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <form action="{{ route('admin.materi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-xs font-semibold">
                @csrf
                
                <!-- Judul & Kategori -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-slate-700 font-bold uppercase tracking-wider text-[11px]">Judul Modul Fisika *</label>
                        <input 
                            type="text" 
                            name="title" 
                            required 
                            placeholder="Contoh: Gravitasi Semesta &amp; Hukum Kepler" 
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden font-normal text-slate-900"
                        />
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-slate-700 font-bold uppercase tracking-wider text-[11px]">Kategori Materi *</label>
                        <select 
                            name="category" 
                            required 
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden font-normal text-slate-900"
                        >
                            <option value="Mekanika">Mekanika</option>
                            <option value="Fluida &amp; Kalor">Fluida &amp; Termodinamika</option>
                            <option value="Listrik Magnet">Listrik &amp; Kemagnetan</option>
                            <option value="Gelombang &amp; Optika">Gelombang &amp; Optika</option>
                            <option value="Fisika Modern">Fisika Modern &amp; Relativitas</option>
                        </select>
                    </div>
                </div>

                <!-- Jenjang & Durasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-slate-700 font-bold uppercase tracking-wider text-[11px]">Tingkat / Standar *</label>
                        <select 
                            name="grade_level" 
                            required 
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden font-normal text-slate-900"
                        >
                            <option value="SMA">SMA (Kelas 10-12)</option>
                            <option value="UTBK">Persiapan UTBK-SNBT</option>
                            <option value="OSN">Olimpiade Sains (OSN)</option>
                            <option value="SMP">SMP Pengayaan</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-slate-700 font-bold uppercase tracking-wider text-[11px]">Estimasi Durasi (Menit)</label>
                        <input 
                            type="number" 
                            name="duration_minutes" 
                            value="60" 
                            min="5" 
                            max="300"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden font-normal text-slate-900"
                        />
                    </div>
                </div>

                <!-- Ringkasan Konsep -->
                <div class="space-y-1.5">
                    <label class="text-slate-700 font-bold uppercase tracking-wider text-[11px]">Ringkasan Konseptual *</label>
                    <textarea 
                        name="summary" 
                        rows="3" 
                        required 
                        placeholder="Tuliskan rangkuman esensi konsep dasar yang harus dikuasai murid..." 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden font-normal text-slate-900 leading-relaxed"
                    ></textarea>
                </div>

                <!-- Rumus Highlight -->
                <div class="space-y-1.5">
                    <label class="text-slate-700 font-bold uppercase tracking-wider text-[11px]">Rumus Kunci Fisika</label>
                    <input 
                        type="text" 
                        name="formula_highlight" 
                        placeholder="Contoh: F = G · (m₁ · m₂) / r² | v_orbit = √(G·M/r)" 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden font-mono text-slate-900 text-xs"
                    />
                </div>

                <!-- SECTION: ATTACH PDF MODUL AJAR (KONEK LANGSUNG KE SISWA) -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="flex items-center gap-2 text-slate-900 font-bold text-xs">
                        <svg class="w-4 h-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <span>Lampiran File PDF Modul Ajar</span>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] text-slate-500 uppercase font-bold mb-1">Unggah Dokumen PDF (Maks 30MB)</label>
                            <input 
                                type="file" 
                                name="pdf_file" 
                                accept=".pdf,.doc,.docx"
                                class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#173F70] file:text-white hover:file:bg-[#0D2545] cursor-pointer"
                            />
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-500 uppercase font-bold mb-1">Atau Tautan PDF (Google Drive / URL)</label>
                            <input 
                                type="text" 
                                name="pdf_url" 
                                placeholder="https://drive.google.com/... atau tautan file" 
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-normal text-slate-900"
                            />
                        </div>
                    </div>
                </div>

                <!-- SECTION: ATTACH VIDEO PEMBELAJARAN (KONEK LANGSUNG KE SISWA) -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="flex items-center gap-2 text-slate-900 font-bold text-xs">
                        <svg class="w-4 h-4 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                        <span>Lampiran Media Video Pembelajaran</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] text-slate-500 uppercase font-bold mb-1">Tautan Video (YouTube / Web)</label>
                            <input 
                                type="text" 
                                name="video_url" 
                                placeholder="https://www.youtube.com/watch?v=..." 
                                class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-normal text-slate-900"
                            />
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-500 uppercase font-bold mb-1">Atau Unggah File Video MP4 (Maks 100MB)</label>
                            <input 
                                type="file" 
                                name="video_file" 
                                accept="video/*"
                                class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#173F70] file:text-white hover:file:bg-[#0D2545] cursor-pointer"
                            />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button 
                        @click="showCreateModal = false" 
                        type="button" 
                        class="px-5 py-3 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-600 font-bold text-xs transition cursor-pointer"
                    >
                        Batal
                    </button>
                    <button 
                        type="submit" 
                        class="px-6 py-3 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white font-bold text-xs shadow-md transition cursor-pointer"
                    >
                        Terbitkan Modul Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL 2: FORM EDIT MODUL AJAR                                             -->
    <!-- ========================================================================= -->
    <div 
        x-show="showEditModal" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6"
        style="display: none;"
    >
        <div 
            @click.away="showEditModal = false" 
            class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 border-2 border-slate-200 shadow-2xl space-y-6 max-h-[90vh] overflow-y-auto"
        >
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="font-display font-black text-xl text-[#173F70]">Edit Modul Ajar</h3>
                    <p class="text-xs text-slate-500" x-text="'Memperbarui: ' + (editingModule?.title || '')"></p>
                </div>
                <button 
                    @click="showEditModal = false" 
                    type="button" 
                    class="text-slate-400 hover:text-slate-700 text-lg p-2 rounded-xl hover:bg-slate-100 transition cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <form 
                :action="'/admin/materi/' + (editingModule?.id || '')" 
                method="POST" 
                enctype="multipart/form-data" 
                class="space-y-5 text-xs font-semibold"
            >
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-slate-700 font-bold uppercase tracking-wider text-[11px]">Judul Modul Fisika *</label>
                        <input 
                            type="text" 
                            name="title" 
                            required 
                            :value="editingModule?.title"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#173F70] outline-hidden font-normal text-slate-900"
                        />
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-slate-700 font-bold uppercase tracking-wider text-[11px]">Kategori Materi *</label>
                        <select 
                            name="category" 
                            required 
                            :value="editingModule?.category"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#173F70] outline-hidden font-normal text-slate-900"
                        >
                            <option value="Mekanika">Mekanika</option>
                            <option value="Fluida &amp; Kalor">Fluida &amp; Termodinamika</option>
                            <option value="Listrik Magnet">Listrik &amp; Kemagnetan</option>
                            <option value="Gelombang &amp; Optika">Gelombang &amp; Optika</option>
                            <option value="Fisika Modern">Fisika Modern &amp; Relativitas</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-slate-700 font-bold uppercase tracking-wider text-[11px]">Tingkat / Standar *</label>
                        <select 
                            name="grade_level" 
                            required 
                            :value="editingModule?.grade_level"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#173F70] outline-hidden font-normal text-slate-900"
                        >
                            <option value="SMA">SMA (Kelas 10-12)</option>
                            <option value="UTBK">Persiapan UTBK-SNBT</option>
                            <option value="OSN">Olimpiade Sains (OSN)</option>
                            <option value="SMP">SMP Pengayaan</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-slate-700 font-bold uppercase tracking-wider text-[11px]">Estimasi Durasi (Menit)</label>
                        <input 
                            type="number" 
                            name="duration_minutes" 
                            :value="editingModule?.duration_minutes" 
                            min="5" 
                            max="300"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#173F70] outline-hidden font-normal text-slate-900"
                        />
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-slate-700 font-bold uppercase tracking-wider text-[11px]">Ringkasan Konseptual *</label>
                    <textarea 
                        name="summary" 
                        rows="3" 
                        required 
                        :value="editingModule?.summary"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#173F70] outline-hidden font-normal text-slate-900 leading-relaxed"
                    ></textarea>
                </div>

                <div class="space-y-1.5">
                    <label class="text-slate-700 font-bold uppercase tracking-wider text-[11px]">Rumus Kunci Fisika</label>
                    <input 
                        type="text" 
                        name="formula_highlight" 
                        :value="editingModule?.formula_highlight"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#173F70] outline-hidden font-mono text-slate-900 text-xs"
                    />
                </div>

                <!-- Update PDF -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                    <label class="block text-[11px] font-bold text-slate-700 uppercase">Ganti / Lampirkan PDF Modul</label>
                    <input 
                        type="file" 
                        name="pdf_file" 
                        accept=".pdf,.doc,.docx"
                        class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#173F70] file:text-white"
                    />
                    <input 
                        type="text" 
                        name="pdf_url" 
                        :value="editingModule?.file_path"
                        placeholder="Atau masukkan tautan PDF..." 
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-normal text-slate-900"
                    />
                </div>

                <!-- Update Video -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                    <label class="block text-[11px] font-bold text-slate-700 uppercase">Ganti / Lampirkan Video</label>
                    <input 
                        type="text" 
                        name="video_url" 
                        :value="editingModule?.video_url"
                        placeholder="Tautan Video YouTube atau web..." 
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-normal text-slate-900"
                    />
                    <input 
                        type="file" 
                        name="video_file" 
                        accept="video/*"
                        class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#173F70] file:text-white"
                    />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button 
                        @click="showEditModal = false" 
                        type="button" 
                        class="px-5 py-3 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-600 font-bold text-xs cursor-pointer"
                    >
                        Batal
                    </button>
                    <button 
                        type="submit" 
                        class="px-6 py-3 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white font-bold text-xs shadow-md cursor-pointer"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL 3: RAPOR RESMI EDUFISIKA & SIAP CETAK                               -->
    <!-- ========================================================================= -->
    <div 
        x-show="showRaporModal" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6"
        style="display: none;"
    >
        <div 
            @click.away="showRaporModal = false" 
            class="bg-white rounded-3xl max-w-3xl w-full p-6 sm:p-10 border-2 border-slate-200 shadow-2xl space-y-6 max-h-[92vh] overflow-y-auto"
        >
            <!-- Top Controls (Batal & Cetak) -->
            <div class="flex items-center justify-between no-print border-b border-slate-100 pb-4">
                <span class="text-xs font-bold text-slate-500">Pratinjau Rapor Pembelajaran Fisika</span>
                <div class="flex items-center gap-2">
                    <button 
                        type="button" 
                        @click="printRapor()" 
                        class="px-4 py-2 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white font-bold text-xs flex items-center gap-1.5 shadow-sm cursor-pointer"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                        <span>Cetak / Simpan PDF</span>
                    </button>
                    <button 
                        @click="showRaporModal = false" 
                        type="button" 
                        class="text-slate-400 hover:text-slate-700 text-lg p-2 rounded-xl hover:bg-slate-100 transition cursor-pointer"
                    >
                        ✕
                    </button>
                </div>
            </div>

            <!-- KOP RESMI RAPOR EDUFISIKA -->
            <div class="text-center border-b-2 border-slate-900 pb-6 space-y-1">
                <div class="flex items-center justify-center gap-3">
                    <img src="{{ asset('images/logo-icon.png') }}" class="w-10 h-10 object-contain" alt="Logo">
                    <h2 class="font-display font-black text-2xl text-[#173F70] tracking-tight">
                        EDUFISIKA LEARNING MANAGEMENT SYSTEM
                    </h2>
                </div>
                <p class="text-xs font-bold text-slate-600 uppercase tracking-widest">
                    Laporan Hasil Belajar, Asesmen HOTS &amp; Kesiapan UTBK-SNBT Fisika
                </p>
                <p class="text-[10px] text-slate-400 font-mono">
                    Studio Bimbel EduFisika • www.edufisika.id • Kontak Tentor: +62 812-3456-7890
                </p>
            </div>

            <!-- IDENTITAS SISWA -->
            <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-200 text-xs">
                <div class="space-y-1">
                    <p><span class="text-slate-400 font-medium">Nama Siswa:</span> <strong class="text-slate-900 text-sm" x-text="selectedStudent?.name"></strong></p>
                    <p><span class="text-slate-400 font-medium">Email Terdaftar:</span> <span class="font-mono" x-text="selectedStudent?.email"></span></p>
                    <p><span class="text-slate-400 font-medium">No. Telepon / WA:</span> <span class="font-mono font-bold" x-text="selectedStudent?.phone"></span></p>
                </div>
                <div class="space-y-1 text-right">
                    <p><span class="text-slate-400 font-medium">Asal Sekolah:</span> <strong class="text-slate-800" x-text="selectedStudent?.school"></strong></p>
                    <p><span class="text-slate-400 font-medium">Status Pembelajaran:</span> <span class="text-emerald-700 font-bold font-mono">Siswa Aktif Terdaftar</span></p>
                    <p><span class="text-slate-400 font-medium">Tanggal Penerbitan:</span> <span class="font-mono">{{ date('d F Y') }}</span></p>
                </div>
            </div>

            <!-- TABEL CAPAIAN KOMPETENSI -->
            <div class="space-y-3">
                <h4 class="font-display font-bold text-sm text-[#173F70] uppercase tracking-wider">I. Ringkasan Capaian Nilai &amp; Aktivitas</h4>
                <div class="border border-slate-200 rounded-2xl overflow-hidden">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-100 text-slate-600 font-bold uppercase border-b border-slate-200">
                            <tr>
                                <th class="p-3">Indikator Penilaian</th>
                                <th class="p-3 text-center">Skor Capaian</th>
                                <th class="p-3 text-center">Target Standar</th>
                                <th class="p-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="p-3 font-semibold">Simulasi Ujian Tryout UTBK (TKA Fisika)</td>
                                <td class="p-3 text-center font-bold text-sm text-[#173F70]" x-text="selectedStudent?.utbk_score + ' / 1000'"></td>
                                <td class="p-3 text-center font-mono text-slate-500">700 / 1000</td>
                                <td class="p-3 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Tercapai</span></td>
                            </tr>
                            <tr>
                                <td class="p-3 font-semibold">Tantangan Pendakian 1000 Level HOTS</td>
                                <td class="p-3 text-center font-bold text-amber-600" x-text="'Level ' + selectedStudent?.hots_level + ' / 1000'"></td>
                                <td class="p-3 text-center font-mono text-slate-500">Level 25+</td>
                                <td class="p-3 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Aktif Panjat</span></td>
                            </tr>
                            <tr>
                                <td class="p-3 font-semibold">Total Pengumpulan Poin XP Belajar</td>
                                <td class="p-3 text-center font-bold text-emerald-600" x-text="(selectedStudent?.total_xp || 0) + ' XP'"></td>
                                <td class="p-3 text-center font-mono text-slate-500">1,000 XP</td>
                                <td class="p-3 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Master XP</span></td>
                            </tr>
                            <tr>
                                <td class="p-3 font-semibold">Ketuntasan Modul Ajar Fisika</td>
                                <td class="p-3 text-center font-bold" x-text="selectedStudent?.completed_modules + ' Modul Selesai'"></td>
                                <td class="p-3 text-center font-mono text-slate-500">{{ $totalModules }} Modul</td>
                                <td class="p-3 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">Berjalan</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- CATATAN & EVALUASI TENTOR -->
            <div class="space-y-2">
                <h4 class="font-display font-bold text-sm text-[#173F70] uppercase tracking-wider">II. Catatan Evaluasi &amp; Rekomendasi Tentor</h4>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-700 leading-relaxed italic">
                    "<span x-text="selectedStudent?.eval_note"></span>"
                </div>
            </div>

            <!-- TANDA TANGAN RESMI -->
            <div class="pt-8 grid grid-cols-2 text-center text-xs">
                <div>
                    <p class="text-slate-400">Mengetahui Orang Tua / Wali,</p>
                    <div class="h-16"></div>
                    <p class="font-bold text-slate-800 underline">( ........................................ )</p>
                </div>
                <div>
                    <p class="text-slate-400">Kota Yogyakarta, {{ date('d F Y') }}</p>
                    <p class="text-slate-400">Tentor Utama Fisika,</p>
                    <div class="h-16 flex items-center justify-center font-display font-black text-base text-[#173F70]/40 tracking-wider">
                        [ TTD RESMI EDUFISIKA ]
                    </div>
                    <p class="font-bold text-slate-900 underline">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-slate-500">NIP / ID Tentor: T-EDUFISIKA-01</p>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
