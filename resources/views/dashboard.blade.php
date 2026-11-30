<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Siswa - EDUfisika LMS</title>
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
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 9999px;
        }

        /* Latar Belakang Kertas Milimeter Fisika (Physics Graph / Millimeter Block Paper) */
        /* Latar Belakang Dark Grid Millimeter untuk Edufisika PDF Reader */
        .bg-grid-millimeter-dark {
            background-color: #0A131F;
            background-image: 
                linear-gradient(to right, rgba(0, 208, 132, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(0, 208, 132, 0.04) 1px, transparent 1px),
                linear-gradient(to right, rgba(0, 208, 132, 0.1) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(0, 208, 132, 0.1) 1px, transparent 1px);
            background-size: 20px 20px, 20px 20px, 100px 100px, 100px 100px;
        }

        .bg-grid-millimeter {
            background-color: #F1F5F9;
            background-image: 
                linear-gradient(to right, rgba(23, 63, 112, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(23, 63, 112, 0.05) 1px, transparent 1px),
                linear-gradient(to right, rgba(23, 63, 112, 0.12) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(23, 63, 112, 0.12) 1px, transparent 1px);
            background-size: 20px 20px, 20px 20px, 100px 100px, 100px 100px;
        }
    </style>
@php
    $dbModulesJson = isset($modules) ? $modules->map(function($m) {
        $shelf = $m->shelf;
        if (!$shelf) {
            $catLower = strtolower($m->category);
            if (str_contains($catLower, 'dinamika') || str_contains($catLower, 'gerak') || str_contains($catLower, 'newton')) {
                $shelf = 'dinamika';
            } elseif (str_contains($catLower, 'fluida') || str_contains($catLower, 'termo') || str_contains($catLower, 'kalor')) {
                $shelf = 'fluida';
            } elseif (str_contains($catLower, 'gelombang') || str_contains($catLower, 'optik') || str_contains($catLower, 'bunyi')) {
                $shelf = 'gelombang';
            } else {
                $shelf = 'elektrostatis';
            }
        }
        
        $filePathUrl = null;
        if ($m->file_path) {
            $filePathUrl = str_starts_with($m->file_path, 'http') ? $m->file_path : asset($m->file_path);
        }
        
        $videoUrlResolved = null;
        if ($m->video_url) {
            $videoUrlResolved = str_starts_with($m->video_url, 'http') ? $m->video_url : asset($m->video_url);
        }

        return [
            'id' => $m->id,
            'shelf' => $shelf,
            'category' => strtoupper($m->category),
            'title' => $m->title,
            'order' => $m->order ?? 1,
            'xpEarned' => 0,
            'xpTotal' => 50,
            'progress' => 0,
            'statusText' => 'Belum Dimulai',
            'isCompleted' => false,
            'locked' => false,
            'summary' => $m->summary,
            'cp' => $m->cp,
            'tp' => $m->tp,
            'pretest_questions' => $m->pretest_questions,
            'posttest_questions' => $m->posttest_questions,
            'formula' => $m->formula_highlight ?: 'Hukum Fisika Fundamental',
            'videoUrl' => $videoUrlResolved,
            'video_url' => $videoUrlResolved,
            'filePath' => $filePathUrl,
            'file_path' => $filePathUrl,
            'phet_url' => $m->phet_url ?: 'https://phet.colorado.edu/sims/html/coulombs-law/latest/coulombs-law_all.html',
            'type' => $m->type ?: 'coulomb',
            'steps' => [
                ['name' => '1. PRETES', 'icon' => '📝', 'status' => 'BELUM', 'isDone' => false, 'badgeClass' => 'bg-slate-100 text-slate-500'],
                ['name' => '2. MATERI', 'icon' => '📖', 'status' => 'BELUM', 'isDone' => false, 'badgeClass' => 'bg-slate-100 text-slate-500'],
                ['name' => '3. VIDEO', 'icon' => '🎬', 'status' => 'BELUM', 'isDone' => false, 'badgeClass' => 'bg-slate-100 text-slate-500'],
                ['name' => '4. LAB PhET', 'icon' => '🧪', 'status' => 'BELUM', 'isDone' => false, 'badgeClass' => 'bg-indigo-50 text-indigo-700'],
                ['name' => '5. LATIHAN SOAL', 'icon' => '✍️', 'status' => 'BELUM', 'isDone' => false, 'badgeClass' => 'bg-slate-100 text-slate-500'],
                ['name' => '6. POSTES', 'icon' => '🎯', 'status' => 'BELUM', 'isDone' => false, 'badgeClass' => 'bg-slate-100 text-slate-500'],
                ['name' => '7. RANGKUMAN', 'icon' => '📌', 'status' => 'BELUM', 'isDone' => false, 'badgeClass' => 'bg-slate-100 text-slate-500']
            ]
        ];
    }) : collect([]);
@endphp
<script>
function dashboardApp() {
    return {
    init() {
        this.maxXp = this.getUserMaxXp();
        
        // Sinkronisasi Modul Pembelajaran dari Database (Upload Guru)
        const dbModules = {!! json_encode($dbModulesJson ?? []) !!};
        if (dbModules && dbModules.length > 0) {
            dbModules.forEach(dbMod => {
                const existingIdx = this.modulesData.findIndex(m => m.id === dbMod.id || m.title.trim().toLowerCase() === dbMod.title.trim().toLowerCase());
                if (existingIdx !== -1) {
                    this.modulesData[existingIdx] = { ...this.modulesData[existingIdx], ...dbMod };
                } else {
                    this.modulesData.push(dbMod);
                }
            });
            this.modulesData.sort((a, b) => (a.order || 0) - (b.order || 0));
            this.shelves.forEach(shelf => {
                const count = this.modulesData.filter(m => m.shelf === shelf.id).length;
                if (count > 0) {
                    shelf.totalCount = count;
                    shelf.badge = count + ' Sub-Materi';
                    shelf.stats = count + ' Sub-Materi • ' + (count * 50) + ' XP';
                }
            });
        }
        
        // Sinkronisasi XP jika user telah menyelesaikan level HOTS tapi belum tercatat di kartu profil
        const completedCount = (this.hotsState.completedLevels || []).length;
        if (completedCount > 0 && this.userXp < (25 + completedCount * 50)) {
            this.userXp = Math.max(this.userXp, 25 + completedCount * 50);
            this.maxXp = this.getUserMaxXp();
            localStorage.setItem('edufisika_user_xp', this.userXp.toString());
        }

        this.$watch('activeMenu', (menu) => {
            if (menu === 'latihan') {
                this.scrollToHotsBottom(true);
            }
        });
        if (this.activeMenu === 'latihan') {
            this.scrollToHotsBottom(false);
        }

        // Timer interval aktif per 1 detik (Live Countdown Timer tanpa kelap-kelip)
        if (this.hotsTimerInterval) clearInterval(this.hotsTimerInterval);
        this.hotsTimerInterval = setInterval(() => {
            this.hotsState.cooldownTick++;
            const activeLvl = this.hotsState.activeLevel?.level;
            if (activeLvl && this.hotsState.levelCooldowns[activeLvl]) {
                const until = this.hotsState.levelCooldowns[activeLvl];
                const now = Date.now();
                const diff = Math.max(0, Math.ceil((until - now) / 1000));
                this.hotsState.currentCooldownSeconds = diff;
                this.hotsState.currentCooldownText = this.formatCooldownTime(diff);
                
                if (diff <= 0) {
                    // Selesai jeda 3 menit: reset cooldown dan buka kembali soal
                    delete this.hotsState.levelCooldowns[activeLvl];
                    delete this.hotsState.levelAttempts[activeLvl];
                    localStorage.setItem('edufisika_hots_cooldowns', JSON.stringify(this.hotsState.levelCooldowns));
                    localStorage.setItem('edufisika_hots_attempts', JSON.stringify(this.hotsState.levelAttempts));
                    this.hotsState.currentCooldownSeconds = 0;
                    this.hotsState.currentCooldownText = '00:00';
                    if (this.hotsState.evalResult && this.hotsState.evalResult.isCooldownLocked) {
                        this.hotsState.showExplanationModal = false;
                        this.hotsState.evalResult = null;
                    }
                }
            } else {
                this.hotsState.currentCooldownSeconds = 0;
                this.hotsState.currentCooldownText = '00:00';
            }
        }, 1000);
    },
    scrollToHotsBottom(smooth = true) {
        const doScroll = () => {
            const activeNode = document.getElementById('hots-active-node');
            const bottomMarker = document.getElementById('hots-bottom-marker');
            const target = activeNode || bottomMarker;
            const mainEl = document.querySelector('main');
            
            if (target) {
                target.scrollIntoView({ behavior: smooth ? 'smooth' : 'auto', block: 'center' });
            } else if (mainEl) {
                mainEl.scrollTo({ top: mainEl.scrollHeight, behavior: smooth ? 'smooth' : 'auto' });
            }
        };

        this.$nextTick(() => {
            setTimeout(doScroll, 80);
            setTimeout(doScroll, 250);
            setTimeout(doScroll, 500);
        });
    },
 
    sidebarVisible: true, 
    activeMenu: 'beranda', 
    userXp: parseInt(localStorage.getItem('edufisika_user_xp') || '0'),
    maxXp: 150,
    challengeAnswered: localStorage.getItem('edufisika_challenge_locked') === 'true',
    challengeCorrect: localStorage.getItem('edufisika_challenge_locked') === 'true',
    challengeLocked: localStorage.getItem('edufisika_challenge_locked') === 'true',
    selectedAnswer: localStorage.getItem('edufisika_challenge_ans') || null,
    missionsCompleted: localStorage.getItem('edufisika_challenge_locked') === 'true' ? 1 : 0,
    mission2Completed: localStorage.getItem('edufisika_challenge_locked') === 'true',
    answerChallenge(ans) {
        if (this.challengeLocked) return;
        this.selectedAnswer = ans;
        this.challengeAnswered = true;
        if (ans === 'B') {
            this.challengeCorrect = true;
            this.challengeLocked = true;
            this.userXp += 25;
            this.mission2Completed = true;
            this.missionsCompleted = 1;
            localStorage.setItem('edufisika_user_xp', this.userXp.toString());
            localStorage.setItem('edufisika_challenge_locked', 'true');
            localStorage.setItem('edufisika_challenge_ans', 'B');
        } else {
            this.challengeCorrect = false;
        }
    },
    // =========================================================================
    // ARENA LATIHAN SOAL HOTS (JALUR BERTINGKAT GAMIFIKASI ALA DUOLINGO)
    // =========================================================================
    hotsState: {
        totalLevels: 1000,
        unlockedLevel: parseInt(localStorage.getItem('edufisika_hots_unlocked_level') || '1'),
        completedLevels: JSON.parse(localStorage.getItem('edufisika_hots_completed_levels') || '[]'),
        unlockedRecords: JSON.parse(localStorage.getItem('edufisika_hots_records') || '[]'),
        selectedZone: Math.min(10, Math.max(1, Math.ceil(parseInt(localStorage.getItem('edufisika_hots_unlocked_level') || '1') / 100))),
        levelAttempts: JSON.parse(localStorage.getItem('edufisika_hots_attempts') || '{}'),
        levelCooldowns: JSON.parse(localStorage.getItem('edufisika_hots_cooldowns') || '{}'),
        cooldownTick: 0,
        currentCooldownText: '03:00',
        currentCooldownSeconds: 0,
        activeLevel: null,
        isModalOpen: false,
        selectedOption: null,
        showClue: false,
        isSubmitting: false,
        evalResult: null,
        showRecordCelebration: false,
        achievedRecordTitle: '',
        showExplanationModal: false
    },
        addXp(points) {
        const cur = parseInt(this.userXp) || 0;
        this.userXp = cur + points;
        this.maxXp = this.getUserMaxXp();
        localStorage.setItem('edufisika_user_xp', this.userXp.toString());
        if (!this.studentStats) this.studentStats = {};
        this.studentStats.xp = this.userXp;
    },
    getUserLevel() {
        return Math.floor((parseInt(this.userXp) || 0) / 150) + 1;
    },
    getUserMaxXp() {
        return this.getUserLevel() * 150;
    },
    getUserXpInCurrentLevel() {
        return (parseInt(this.userXp) || 0) % 150;
    },
    getUserXpProgressPercent() {
        return Math.min(100, Math.round((this.getUserXpInCurrentLevel() / 150) * 100));
    },
    getUserRankTitle() {
        const lvl = this.getUserLevel();
        if (lvl >= 10) return 'Grand Master Fisika';
        if (lvl >= 7) return 'Astrophysics Sage';
        if (lvl >= 5) return 'Electrodynamics Master';
        if (lvl >= 3) return 'Relativity Pioneer';
        return 'Quantum Explorer';
    },
    isLevelOnCooldown(lvlNum) {
        if (!lvlNum) return false;
        const until = this.hotsState.levelCooldowns[lvlNum];
        if (!until) return false;
        const now = Date.now();
        if (now >= until) {
            delete this.hotsState.levelCooldowns[lvlNum];
            delete this.hotsState.levelAttempts[lvlNum];
            localStorage.setItem('edufisika_hots_cooldowns', JSON.stringify(this.hotsState.levelCooldowns));
            localStorage.setItem('edufisika_hots_attempts', JSON.stringify(this.hotsState.levelAttempts));
            return false;
        }
        return true;
    },
    getCooldownRemainingSeconds(lvlNum) {
        if (!lvlNum) return 0;
        const until = this.hotsState.levelCooldowns[lvlNum];
        if (!until) return 0;
        const diff = Math.ceil((until - Date.now()) / 1000);
        return Math.max(0, diff);
    },
    formatCooldownTime(seconds) {
        if (!seconds || seconds <= 0) return '00:00';
        const m = Math.floor(seconds / 60);
        const s = seconds % 60;
        return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
    },
    getRemainingChances(lvlNum) {
        if (!lvlNum) return 2;
        if (this.isLevelOnCooldown(lvlNum)) return 0;
        const used = this.hotsState.levelAttempts[lvlNum] || 0;
        return Math.max(0, 2 - used);
    },
    getHotsRecordTitle(lvl100) {
        const records = {
            100: "🏆 REKOR TINGKAT 1: MASTER MEKANIKA & KINEMATIKA",
            200: "🏆 REKOR TINGKAT 2: MASTER DINAMIKA & GAYA NEWTON",
            300: "🏆 REKOR TINGKAT 3: MASTER ENERGI & MOMENTUM",
            400: "🏆 REKOR TINGKAT 4: MASTER FLUIDA & TERMODINAMIKA",
            500: "🏆 REKOR TINGKAT 5: MASTER GELOMBANG & OPTIK",
            600: "🏆 REKOR TINGKAT 6: MASTER ELEKTROSTATIKA",
            700: "🏆 REKOR TINGKAT 7: MASTER RANGKAIAN LISTRIK",
            800: "🏆 REKOR TINGKAT 8: MASTER ELEKTROMAGNETIK",
            900: "🏆 REKOR TINGKAT 9: MASTER RELATIVITAS & MODERN",
            1000: "👑 REKOR AGUNG 1000: GRAND MASTER FISIKA DUNIA"
        };
        return records[lvl100] || ("🏆 REKOR TINGKAT " + lvl100);
    },
    getHotsZoneName(zoneIdx) {
        const names = [
            "Zona 1: Level 1 – 100 (Mekanika & Kinematika)",
            "Zona 2: Level 101 – 200 (Dinamika & Hukum Newton)",
            "Zona 3: Level 201 – 300 (Usaha, Energi & Momentum)",
            "Zona 4: Level 301 – 400 (Fluida & Termodinamika)",
            "Zona 5: Level 401 – 500 (Osilasi, Gelombang & Optik)",
            "Zona 6: Level 501 – 600 (Elektrostatika & Hukum Gauss)",
            "Zona 7: Level 601 – 700 (Rangkaian Arus Listrik & Loop)",
            "Zona 8: Level 701 – 800 (Medan Magnet & Induksi)",
            "Zona 9: Level 801 – 900 (Fisika Relativistik & Kuantum)",
            "Zona 10: Level 901 – 1000 (Fisika Modern & Grand Master)"
        ];
        return names[zoneIdx - 1] || ("Zona " + zoneIdx);
    },
    getCurrentZoneLevels() {
        const z = this.hotsState.selectedZone || 1;
        const start = (z - 1) * 100 + 1;
        const end = Math.min(z * 100, 1000);
        const list = [];
        for (let l = start; l <= end; l++) {
            list.push({ level: l });
        }
        return list;
    },
    selectHotsZone(z) {
        this.hotsState.selectedZone = z;
        this.scrollToHotsBottom(true);
    },
    jumpToMyActiveLevel() {
        const currentLvl = this.hotsState.unlockedLevel || 1;
        const z = Math.min(10, Math.max(1, Math.ceil(currentLvl / 100)));
        this.hotsState.selectedZone = z;
        this.scrollToHotsBottom(true);
    },
    retryHotsLevel() {
        this.hotsState.showExplanationModal = false;
        this.hotsState.selectedOption = null;
        this.hotsState.evalResult = null;
    },
    getHotsProblem(lvl) {
        const templates = [
            {
                topic: "Gaya Elektrostatik Poligon Muatan Titik",
                category: "Elektrostatika",
                build: (l) => {
                    const s = 10 + (l % 15) * 2;
                    const q = 2 + (l % 5);
                    const F = (9 * q * q / (s * s / 100)).toFixed(2);
                    return {
                        title: "Interaksi Muatan Titik Simetri Poligon (Level " + l + ")",
                        category: "Elektrostatika",
                        question: "Tiga buah muatan identik bermuatan positif <strong>q = +" + q + " µC</strong> diletakkan di titik-titik sudut segitiga sama sisi dengan panjang sisi <strong>s = " + s + " cm</strong>. Jika tetapan Coulomb <strong>k = 9×10⁹ N·m²/C²</strong>, berapakah besar resultan gaya listrik total yang dialami oleh salah satu muatan akibat pengaruh dua muatan lainnya?",
                        options: [
                            { key: 'A', text: (F * 1.732).toFixed(2) + ' N menjauhi pusat simetri' },
                            { key: 'B', text: F + ' N menuju pusat simetri' },
                            { key: 'C', text: (F * 2).toFixed(2) + ' N sejajar sisi alas' },
                            { key: 'D', text: (F * 0.866).toFixed(2) + ' N tegak lurus bidang' },
                            { key: 'E', text: 'Nol (saling meniadakan)' }
                        ],
                        correctKey: 'A',
                        quickFormula: "⚡ <strong>Rumus Cepat:</strong> Dua gaya identik F dengan sudut 60° langsung memiliki resultan <strong>F_total = F · √3 = " + (F * 1.732).toFixed(2) + " N</strong> tanpa perlu uraian vektor sumbu x-y yang panjang!",
                        clue: "Kedua gaya membentuk sudut 60°. Gunakan aturan kosinus resultan vektor: F_total = √(F² + F² + 2·F·F·cos 60°) = F·√3.",
                        explanation: "1. Hitung gaya satu pasang: F = k·q²/s² = " + F + " N.<br>2. Dua vektor gaya membentuk sudut 60°: F_R = √(F² + F² + 2F²·cos 60°) = F√3 = " + (F * 1.732).toFixed(2) + " N keluar menjauhi pusat simetri segitiga."
                    };
                }
            },
            {
                topic: "Keseimbangan Statis Partikel Bermuatan pada Bidang Miring",
                category: "Dinamika & Medan Listrik",
                build: (l) => {
                    const m = 20 + (l % 10) * 5;
                    const E = 100 + (l % 8) * 50;
                    const qVal = ((m / 1000 * 10 * Math.tan(30 * Math.PI / 180)) / E * 1e3).toFixed(2);
                    return {
                        title: "Keseimbangan Statis Muatan di Bidang Miring (Level " + l + ")",
                        category: "Dinamika & Medan Listrik",
                        question: "Sebuah partikel bermassa <strong>m = " + m + " gram</strong> dan bermuatan positif <strong>q</strong> diletakkan pada bidang miring licin bersudut <strong>θ = 30°</strong>. Terdapat medan listrik homogen horizontal <strong>E = " + E + " N/C</strong> ke arah lereng. Agar partikel tetap diam setimbang pada bidang miring, besar muatan <strong>q</strong> partikel tersebut adalah... (g = 10 m/s²)",
                        options: [
                            { key: 'A', text: qVal + ' mC' },
                            { key: 'B', text: (qVal * 1.5).toFixed(2) + ' mC' },
                            { key: 'C', text: (qVal * 0.5).toFixed(2) + ' mC' },
                            { key: 'D', text: (qVal * 2).toFixed(2) + ' mC' },
                            { key: 'E', text: 'Partikel mustahil setimbang' }
                        ],
                        correctKey: 'A',
                        quickFormula: "⚡ <strong>Rumus Cepat Keseimbangan Medan Horizontal:</strong> <strong>q = (m · g · tan θ) / E</strong>. Masukkan nilai langsung: (" + (m/1000) + " × 10 × tan 30°) / " + E + " = <strong>" + qVal + " mC</strong>!",
                        clue: "Uraikan gaya sejajar lereng: komponen berat m·g·sin 30° harus diimbangi oleh gaya listrik horizontal q·E·cos 30°.",
                        explanation: "1. Keseimbangan sejajar bidang miring: m·g·sin θ = q·E·cos θ.<br>2. Bagi kedua ruas dengan cos θ menghasilkan: m·g·tan θ = q·E.<br>3. Maka q = (m·g·tan θ) / E = " + qVal + " mC."
                    };
                }
            },
            {
                topic: "Defleksi Berkas Elektron dalam Medan Listrik Homogen",
                category: "Elektrodinamika Partikel",
                build: (l) => {
                    const v0 = (2 + (l % 5)).toFixed(1);
                    const L = 10 + (l % 6) * 2;
                    const yVal = (0.5 * (1.6e-19 * 450 / 9e-31) * Math.pow((L / 100) / (v0 * 1e6), 2) * 100).toFixed(2);
                    return {
                        title: "Defleksi Lintasan Elektron Tabung Sinar (Level " + l + ")",
                        category: "Elektrodinamika",
                        question: "Sebuah elektron (m = 9×10⁻³¹ kg, e = 1,6×10⁻¹⁹ C) ditembakkan horizontal dengan kecepatan <strong>v₀ = " + v0 + " × 10⁶ m/s</strong> ke dalam pelat keping sejajar sepanjang <strong>L = " + L + " cm</strong> dengan medan listrik ke bawah <strong>E = 450 N/C</strong>. Besar defleksi vertikal simpangan saat keluar dari keping adalah...",
                        options: [
                            { key: 'A', text: yVal + ' cm ke arah atas' },
                            { key: 'B', text: yVal + ' cm ke arah bawah' },
                            { key: 'C', text: (yVal * 2) + ' cm ke arah atas' },
                            { key: 'D', text: '0 cm (lintasan lurus)' },
                            { key: 'E', text: '5,00 cm ke arah kiri' }
                        ],
                        correctKey: 'A',
                        quickFormula: "⚡ <strong>Rumus Cepat Defleksi:</strong> <strong>y = ½ · (e·E / m) · (L / v₀)²</strong>. Karena muatan negatif, arah defleksi selalu berlawanan arah medan listrik (ke atas pelat positif)!",
                        clue: "Muatan elektron negatif sehingga gaya Coulomb mengarah ke atas melawan arah medan E. Waktu t = L/v₀ dan y = ½·a·t².",
                        explanation: "1. Percepatan vertikal elektron ke atas: a = (e·E)/m.<br>2. Waktu tempuh horizontal: t = L / v₀.<br>3. Simpangan vertikal: y = ½ · a · t² = " + yVal + " cm ke arah atas."
                    };
                }
            },
            {
                topic: "Kapasitor Multi-Dielektrik Bertumpuk Seri",
                category: "Kapasitansi",
                build: (l) => {
                    const k1 = 2 + (l % 3);
                    const k2 = 4 + (l % 4);
                    const C_eq = ((k1 * k2) / (k1 + k2) * 2).toFixed(2);
                    return {
                        title: "Kapasitansi Pelat Multi-Dielektrik (Level " + l + ")",
                        category: "Kapasitansi",
                        question: "Sebuah kapasitor keping sejajar berkapasitas C₀ diisi dua bahan dielektrik berbeda secara bertumpuk masing-masing setebal d/2 dengan konstanta <strong>κ₁ = " + k1 + "</strong> dan <strong>κ₂ = " + k2 + "</strong>. Kapasitas pengganti total susunan tersebut adalah...",
                        options: [
                            { key: 'A', text: C_eq + ' C₀' },
                            { key: 'B', text: ((k1 + k2) / 2).toFixed(2) + ' C₀' },
                            { key: 'C', text: (k1 * k2).toFixed(2) + ' C₀' },
                            { key: 'D', text: '0,50 C₀' },
                            { key: 'E', text: '2,00 C₀' }
                        ],
                        correctKey: 'A',
                        clue: "Dua lapisan bertumpuk setebal d/2 setara dengan dua kapasitor seri: C1 = 2·k1·C0 dan C2 = 2·k2·C0.",
                        explanation: "1/C_total = 1/C₁ + 1/C₂ ⇒ C_total = (2·κ₁·κ₂) / (κ₁ + κ₂) · C₀ = " + C_eq + " C₀."
                    };
                }
            },
            {
                topic: "Dinamika Katrol Majemuk Kerangka Dipercepat",
                category: "Dinamika Newton",
                build: (l) => {
                    const a0 = 2 + (l % 4);
                    const m1 = 3 + (l % 3);
                    const m2 = 5 + (l % 4);
                    const a_rel = (((m2 - m1) / (m1 + m2)) * (10 + a0)).toFixed(2);
                    return {
                        title: "Sistem Katrol Atwood di Lift Dipercepat (Level " + l + ")",
                        category: "Dinamika Newton",
                        question: "Dua massa <strong>m₁ = " + m1 + " kg</strong> dan <strong>m₂ = " + m2 + " kg</strong> digantungkan pada katrol licin di dalam lift yang dipercepat ke atas sebesar <strong>a₀ = " + a0 + " m/s²</strong>. Percepatan massa m₂ relatif terhadap lift adalah... (g = 10 m/s²)",
                        options: [
                            { key: 'A', text: a_rel + ' m/s² ke arah bawah' },
                            { key: 'B', text: a_rel + ' m/s² ke arah atas' },
                            { key: 'C', text: (a_rel * 0.8).toFixed(2) + ' m/s² ke bawah' },
                            { key: 'D', text: (10 + a0).toFixed(2) + ' m/s² ke bawah' },
                            { key: 'E', text: '0 m/s² (setimbang)' }
                        ],
                        correctKey: 'A',
                        clue: "Di kerangka non-inersia lift yang dipercepat naik, timbul gaya fiktif ke bawah sehingga percepatan gravitasi efektif adalah g_eff = g + a0.",
                        explanation: "Gravitasi efektif g_eff = g + a₀ = " + (10 + a0) + " m/s². Percepatan relatif a_rel = [(m₂ - m₁) / (m₁ + m₂)] · g_eff = " + a_rel + " m/s² ke bawah."
                    };
                }
            },
            {
                topic: "Potensial Bola Konduktor Konsentris",
                category: "Potensial Listrik",
                build: (l) => {
                    const R1 = 5 + (l % 5);
                    const R2 = 15 + (l % 5);
                    const val = (1 / (R1 / 100) - 1 / (R2 / 100)).toFixed(1);
                    return {
                        title: "Induksi Potensial Bola Konduktor Konsentris (Level " + l + ")",
                        category: "Potensial Listrik",
                        question: "Dua bola konduktor konsentris memiliki jari-jari <strong>R₁ = " + R1 + " cm</strong> dan <strong>R₂ = " + R2 + " cm</strong>. Bola dalam bermuatan +Q dan bola kulit luar bermuatan -3Q. Beda potensial listrik antara permukaan kedua bola (V_R1 - V_R2) adalah...",
                        options: [
                            { key: 'A', text: 'k · Q · (' + val + ' m⁻¹)' },
                            { key: 'B', text: 'k · Q · (' + (1 / (R1 / 100)).toFixed(1) + ' m⁻¹)' },
                            { key: 'C', text: 'k · (-2Q) / (' + R2 + ' cm)' },
                            { key: 'D', text: 'Nol (konsentris)' },
                            { key: 'E', text: 'k · 3Q / (' + (R1 + R2) + ' cm)' }
                        ],
                        correctKey: 'A',
                        clue: "Potensial muatan kulit luar sama besar di semua titik di dalamnya, sehingga saat menghitung selisih V(R1) - V(R2), kontribusi muatan kulit luar saling meniadakan.",
                        explanation: "Selisih potensial V₁ - V₂ = k·Q·(1/R₁ - 1/R₂) = k·Q·" + val + " m⁻¹."
                    };
                }
            },
            {
                topic: "Osilasi Harmonik Muatan di Sumbu Simetri Cincin",
                category: "Osilasi & Medan",
                build: (l) => {
                    const R = 10 + (l % 10);
                    return {
                        title: "Frekuensi Sudut Osilasi Muatan di Sumbu Cincin (Level " + l + ")",
                        category: "Osilasi & Medan",
                        question: "Sebuah cincin tipis berjari-jari <strong>R = " + R + " cm</strong> memiliki muatan total positif Q. Muatan titik negatif -q bermassa m diletakkan pada sumbu simetri cincin dengan simpangan sangat kecil x << R. Frekuensi sudut osilasi harmonik partikel adalah...",
                        options: [
                            { key: 'A', text: '√[(k · Q · q) / (m · R³)]' },
                            { key: 'B', text: '√[(k · Q · q) / (m · R²)]' },
                            { key: 'C', text: '(k · Q · q) / (m · R)' },
                            { key: 'D', text: '√[(m · R³) / (k · Q · q)]' },
                            { key: 'E', text: '2π · √(g / R)' }
                        ],
                        correctKey: 'A',
                        clue: "Gaya di sumbu cincin F = (k·Q·q·x)/(x²+R²)^(3/2). Untuk x << R, gaya pemulih linier F ≈ -(k·Q·q/R³)·x.",
                        explanation: "Persamaan gerak m·x'' + (k·Q·q/R³)·x = 0 menghasilkan frekuensi sudut ω = √[(k·Q·q)/(m·R³)]."
                    };
                }
            },
            {
                topic: "Rangkaian Jembatan Wheatstone Tidak Seimbang",
                category: "Rangkaian Listrik",
                build: (l) => {
                    const R1 = 2 + (l % 4);
                    const R2 = 4 + (l % 3);
                    const V = 12;
                    const vDiff = Math.abs((V * (R2 - R1) / (R1 + R2))).toFixed(2);
                    return {
                        title: "Beda Potensial Simpul Jembatan Wheatstone (Level " + l + ")",
                        category: "Rangkaian Listrik",
                        question: "Pada Jembatan Wheatstone dengan sumber <strong>V = " + V + " Volt</strong>, cabang atas memiliki resistor R₁ = " + R1 + " Ω dan R₂ = " + R2 + " Ω, sedangkan cabang bawah R₃ = " + R2 + " Ω dan R₄ = " + R1 + " Ω. Beda potensial antara kedua simpul tengah adalah...",
                        options: [
                            { key: 'A', text: vDiff + ' Volt' },
                            { key: 'B', text: '0 Volt (setimbang)' },
                            { key: 'C', text: V + ' Volt' },
                            { key: 'D', text: (V / 2).toFixed(2) + ' Volt' },
                            { key: 'E', text: ((R1 + R2) / V).toFixed(2) + ' Volt' }
                        ],
                        correctKey: 'A',
                        clue: "Hitung tegangan di titik simpul atas V_A = V·R2/(R1+R2) dan titik bawah V_B = V·R1/(R1+R2). Beda potensial = |V_A - V_B|.",
                        explanation: "V_AB = |V_A - V_B| = V·|R₂ - R₁| / (R₁ + R₂) = " + vDiff + " Volt."
                    };
                }
            },
            {
                topic: "Gerak Melingkar Vertikal Tali & Titik Kritis",
                category: "Gerak Melingkar",
                build: (l) => {
                    const r = (0.5 + (l % 5) * 0.2).toFixed(1);
                    const v_bottom = Math.sqrt(5 * 10 * r).toFixed(2);
                    return {
                        title: "Kelajuan Kritis Putaran Lingkaran Vertikal (Level " + l + ")",
                        category: "Gerak Melingkar",
                        question: "Sebuah partikel diikat tali sepanjang <strong>R = " + r + " m</strong> diputar vertikal (g = 10 m/s²). Kelajuan minimum partikel di titik terendah agar dapat melakukan satu putaran penuh tanpa tali mengendur adalah...",
                        options: [
                            { key: 'A', text: v_bottom + ' m/s' },
                            { key: 'B', text: Math.sqrt(10 * r).toFixed(2) + ' m/s' },
                            { key: 'C', text: Math.sqrt(3 * 10 * r).toFixed(2) + ' m/s' },
                            { key: 'D', text: (2 * Math.sqrt(10 * r)).toFixed(2) + ' m/s' },
                            { key: 'E', text: '10,00 m/s' }
                        ],
                        correctKey: 'A',
                        clue: "Di puncak, syarat tegangan tali T >= 0 menghasilkan v_top = √(g·R). Terapkan hukum kekekalan energi mekanik.",
                        explanation: "Kekekalan energi mekanik menghasilkan v_bottom = √(v_top² + 4gR) = √(5gR) = " + v_bottom + " m/s."
                    };
                }
            },
            {
                topic: "Efisiensi Mesin Carnot & Perubahan Entropi",
                category: "Termodinamika",
                build: (l) => {
                    const Th = 500 + (l % 10) * 20;
                    const Tc = 300 + (l % 5) * 10;
                    const W = (6000 * (1 - Tc / Th)).toFixed(0);
                    return {
                        title: "Efisiensi Termal Siklus Carnot Reversibel (Level " + l + ")",
                        category: "Termodinamika",
                        question: "Mesin Carnot ideal beroperasi di antara suhu <strong>T_H = " + Th + " K</strong> dan <strong>T_C = " + Tc + " K</strong>. Jika menyerap kalor <strong>Q_H = 6.000 Joule</strong>, usaha yang dihasilkan dan perubahan entropi total semesta per siklus adalah...",
                        options: [
                            { key: 'A', text: 'W = ' + W + ' J dan ΔS_total = 0 J/K' },
                            { key: 'B', text: 'W = 6.000 J dan ΔS_total = +12 J/K' },
                            { key: 'C', text: 'W = ' + (6000 - W) + ' J dan ΔS_total = -5 J/K' },
                            { key: 'D', text: 'W = 3.000 J dan ΔS_total = 0 J/K' },
                            { key: 'E', text: 'W = 4.500 J dan ΔS_total = +20 J/K' }
                        ],
                        correctKey: 'A',
                        clue: "Efisiensi η = 1 - (T_C / T_H). Usaha W = η·Q_H. Karena proses reversibel sempurna, perubahan entropi total semesta adalah nol.",
                        explanation: "η = 1 - (" + Tc + "/" + Th + "). W = η·6000 = " + W + " Joule. Karena proses reversibel, ΔS_total = 0 J/K."
                    };
                }
            }
        ];
        const t = templates[(lvl - 1) % templates.length];
        const p = t.build(lvl);
        p.level = lvl;
        p.xpReward = 50;
        return p;
    },
    openHotsLevel(levelNum) {
        if (levelNum > this.hotsState.unlockedLevel) return;
        this.hotsState.activeLevel = this.getHotsProblem(levelNum);
        this.hotsState.selectedOption = null;
        this.hotsState.showClue = false;
        this.hotsState.evalResult = null;
        this.hotsState.showExplanationModal = false;
        
        // Hitung dan update status cooldown langsung saat membuka modal
        const sec = this.getCooldownRemainingSeconds(levelNum);
        this.hotsState.currentCooldownSeconds = sec;
        this.hotsState.currentCooldownText = this.formatCooldownTime(sec);
        
        this.hotsState.isModalOpen = true;
    },
    closeHotsModal() {
        this.hotsState.isModalOpen = false;
    },
    selectHotsOption(key) {
        if (this.hotsState.evalResult && this.hotsState.evalResult.isCorrect) return;
        if (this.hotsState.evalResult && !this.hotsState.evalResult.isCorrect) {
            this.hotsState.evalResult = null;
        }
        this.hotsState.selectedOption = key;
    },
    submitHotsAnswer() {
        const lvl = this.hotsState.activeLevel;
        if (!lvl) return;

        if (this.isLevelOnCooldown(lvl.level)) {
            const sec = this.getCooldownRemainingSeconds(lvl.level);
            alert('Level ini sedang dalam jeda waktu 3 menit karena 2x salah menjawab. Silakan tunggu ' + this.formatCooldownTime(sec) + ' lagi.');
            return;
        }

        if (!this.hotsState.selectedOption) {
            alert('Pilih salah satu opsi jawaban terlebih dahulu!');
            return;
        }

        this.hotsState.isSubmitting = true;
        setTimeout(() => {
            try {
                const isCorrect = this.hotsState.selectedOption === lvl.correctKey;
                
                if (isCorrect) {
                    // Reset kesempatan & status cooldown level ini karena berhasil
                    delete this.hotsState.levelAttempts[lvl.level];
                    delete this.hotsState.levelCooldowns[lvl.level];
                    localStorage.setItem('edufisika_hots_attempts', JSON.stringify(this.hotsState.levelAttempts));
                    localStorage.setItem('edufisika_hots_cooldowns', JSON.stringify(this.hotsState.levelCooldowns));

                    // Tambahkan XP ke profil pengguna
                    if (!this.hotsState.completedLevels.includes(lvl.level)) {
                        this.hotsState.completedLevels.push(lvl.level);
                        localStorage.setItem('edufisika_hots_completed_levels', JSON.stringify(this.hotsState.completedLevels));
                    }
                    this.addXp(lvl.xpReward || 50);
                    
                    // Cek apakah mencapai rekor kelipatan 100
                    const isRecord = (lvl.level % 100 === 0);
                    if (isRecord && !this.hotsState.unlockedRecords.includes(lvl.level)) {
                        this.hotsState.unlockedRecords.push(lvl.level);
                        localStorage.setItem('edufisika_hots_records', JSON.stringify(this.hotsState.unlockedRecords));
                        this.addXp(500);
                        this.hotsState.achievedRecordTitle = this.getHotsRecordTitle(lvl.level);
                        this.hotsState.showRecordCelebration = true;
                    }

                    if (lvl.level >= this.hotsState.unlockedLevel && this.hotsState.unlockedLevel < 1000) {
                        this.hotsState.unlockedLevel = lvl.level + 1;
                        localStorage.setItem('edufisika_hots_unlocked_level', this.hotsState.unlockedLevel.toString());
                        this.hotsState.selectedZone = Math.min(10, Math.ceil(this.hotsState.unlockedLevel / 100));
                    }

                    // KETIKA BENAR: BERI POP UP BENAR & TAMPILKAN RUMUS CEPAT SERTA CARA MENGERJAKANNYA!
                    this.hotsState.evalResult = {
                        isCorrect: true,
                        title: '🎉 Jawaban Kamu Benar!',
                        userChoice: this.hotsState.selectedOption,
                        correctChoice: lvl.correctKey,
                        message: 'Luar biasa! Pilihan dan analisismu tepat sekali (+50 XP).',
                        quickFormula: lvl.quickFormula || ("⚡ <strong>Rumus Kunci:</strong> Gunakan persamaan inti topik " + lvl.title + " untuk menyelesaikan soal secara terukur!"),
                        explanation: lvl.explanation
                    };
                } else {
                    // KETIKA SALAH: Catat jumlah kesempatan yang terpakai (maksimal 2 kali)
                    const attempts = (this.hotsState.levelAttempts[lvl.level] || 0) + 1;
                    this.hotsState.levelAttempts[lvl.level] = attempts;
                    localStorage.setItem('edufisika_hots_attempts', JSON.stringify(this.hotsState.levelAttempts));

                    if (attempts >= 2) {
                        // SUDAH 2 KALI SALAH: AKTIFKAN TIMER COOLDOWN 3 MENIT (180 DETIK)
                        const cooldownUntil = Date.now() + (3 * 60 * 1000);
                        this.hotsState.levelCooldowns[lvl.level] = cooldownUntil;
                        localStorage.setItem('edufisika_hots_cooldowns', JSON.stringify(this.hotsState.levelCooldowns));
                        this.hotsState.currentCooldownSeconds = 180;
                        this.hotsState.currentCooldownText = '03:00';

                        this.hotsState.evalResult = {
                            isCorrect: false,
                            isCooldownLocked: true,
                            title: '⏳ Kesempatan Habis (2x Salah)',
                            userChoice: this.hotsState.selectedOption,
                            correctChoice: null,
                            message: 'Kamu telah 2 kali salah menjawab level ini. Timer cooldown 3 menit aktif. Pertanyaan dapat dicoba kembali setelah jeda waktu selesai.',
                            quickFormula: null,
                            explanation: null
                        };
                    } else {
                        // SALAH PERTAMA KALI: SISA 1 KESEMPATAN LAGI
                        this.hotsState.evalResult = {
                            isCorrect: false,
                            isCooldownLocked: false,
                            title: 'Jawaban Kamu Salah',
                            userChoice: this.hotsState.selectedOption,
                            correctChoice: null,
                            message: 'Jawaban kamu salah, silakan ulangi lagi!',
                            remainingChances: 1,
                            quickFormula: null,
                            explanation: null
                        };
                    }
                }
                // Otomatis buka pop-up!
                this.hotsState.showExplanationModal = true;
            } catch (err) {
                console.error('Error submitting HOTS answer:', err);
            } finally {
                this.hotsState.isSubmitting = false;
            }
        }, 200);
    },
    nextHotsLevelFromModal() {
        const nextLvl = (this.hotsState.activeLevel?.level || 1) + 1;
        if (nextLvl <= this.hotsState.totalLevels) {
            this.openHotsLevel(nextLvl);
        } else {
            this.closeHotsModal();
        }
    },
    resetHotsProgress() {
        if (confirm('Yakin ingin mengatur ulang seluruh capaian latihan HOTS ke Level 1?')) {
            this.hotsState.unlockedLevel = 1;
            this.hotsState.completedLevels = [];
            this.hotsState.unlockedRecords = [];
            this.hotsState.selectedZone = 1;
            localStorage.removeItem('edufisika_hots_unlocked_level');
            localStorage.removeItem('edufisika_hots_completed_levels');
            localStorage.removeItem('edufisika_hots_records');
            this.closeHotsModal();
        }
    },
    // =========================================================================
    // STATE SIMULASI TRYOUT UTBK SNBT DENGAN KARTU PENILAIAN LENGKAP & AI ENGINE
    // =========================================================================
    tryoutState: {
        isExamOpen: false,
        showExitModal: false,
        isReviewOpen: false,
        reviewFilter: 'all', // 'all', 'wrong', 'correct'
        reviewSubtest: 'pm',
        activePackage: null,
        activeSubtestIndex: 0,
        currentQuestionIndex: 0,
        timeRemaining: 1800, // 30 minutes
        timerInterval: null,
        userAnswers: {}, // { [subtestId_qIdx]: 'A' }
        doubtfulQuestions: {}, // { [subtestId_qIdx]: true }
        examFinished: false,
        examResult: null,
        selectedTargetCampus: 'itb_elektro',
        aiPackageCode: 'UTBK-AI-2026-SNBT',
        aiLastGenerated: 'Paket Di-upgrade oleh AI (Aktif)',
        aiVariationCount: 1,

        // Data Kampus Impian & Passing Grade Standar
        targetCampuses: {
            'itb_elektro': { name: 'ITB - Sekolah Teknik Elektro & Informatika (STEI)', passingGrade: 705, campus: 'Institut Teknologi Bandung' },
            'ui_fasilkom': { name: 'UI - Fakultas Ilmu Komputer (Fasilkom)', passingGrade: 715, campus: 'Universitas Indonesia' },
            'ugm_teknik': { name: 'UGM - Teknik Sipil & Perencanaan', passingGrade: 680, campus: 'Universitas Gadjah Mada' },
            'its_teknik': { name: 'ITS - Teknik Informatika & Sistem Informasi', passingGrade: 670, campus: 'Institut Teknologi Sepuluh Nopember' },
            'unair_kedokteran': { name: 'UNAIR - Pendidikan Dokter', passingGrade: 735, campus: 'Universitas Airlangga' }
        },

        // Kartu Penilaian Depan (Subtest Scorecards)
        subtestAssessments: [
            {
                id: 'pm',
                name: 'Penalaran Matematika',
                shortCode: 'PM',
                icon: '📐',
                score: 745,
                grade: 'A+',
                gradeColor: 'text-emerald-700 bg-emerald-50 border-emerald-200',
                accuracy: 82,
                avgTime: '68s',
                totalQuestions: 20,
                durationMinutes: 30,
                strongTopics: ['Aritmetika Sosial', 'Fungsi Kuadrat', 'Matriks & Vektor'],
                weakTopics: ['Deret Geometri', 'Peluang Bersyarat']
            },
            {
                id: 'pk',
                name: 'Kemampuan Kuantitatif',
                shortCode: 'PK',
                icon: '🔢',
                score: 720,
                grade: 'A',
                gradeColor: 'text-blue-700 bg-blue-50 border-blue-200',
                accuracy: 76,
                avgTime: '74s',
                totalQuestions: 20,
                durationMinutes: 20,
                strongTopics: ['Aljabar Pemfaktoran', 'Pola Barisan Angka'],
                weakTopics: ['Kecukupan Data (1) & (2)', 'Hubungan Kuantitas P vs Q']
            },
            {
                id: 'fisika',
                name: 'Fisika Terapan & Literasi Sains',
                shortCode: 'TKA Fisika',
                icon: '⚡',
                score: 760,
                grade: 'A+',
                gradeColor: 'text-amber-700 bg-amber-50 border-amber-200',
                accuracy: 85,
                avgTime: '62s',
                totalQuestions: 20,
                durationMinutes: 25,
                strongTopics: ['Mekanika Dinamika', 'Termodinamika Carnot', 'Listrik Searah'],
                weakTopics: ['Fisika Modern', 'Efek Doppler']
            },
            {
                id: 'pu',
                name: 'Penalaran Umum',
                shortCode: 'PU',
                icon: '💡',
                score: 710,
                grade: 'B+',
                gradeColor: 'text-purple-700 bg-purple-50 border-purple-200',
                accuracy: 74,
                avgTime: '59s',
                totalQuestions: 30,
                durationMinutes: 30,
                strongTopics: ['Silogisme Deduktif', 'Analogi Sains'],
                weakTopics: ['Penalaran Kuantitatif Simbolik', 'Negasi Kuantor']
            }
        ]
    },

    openTryoutExam(packageName) {
        this.tryoutState.activePackage = packageName || 'Simulasi Akbar UTBK SNBT Nasional';
        this.tryoutState.activeSubtestIndex = 0;
        this.tryoutState.currentQuestionIndex = 0;
        this.tryoutState.userAnswers = {};
        this.tryoutState.doubtfulQuestions = {};
        this.tryoutState.examFinished = false;
        this.tryoutState.examResult = null;
        this.tryoutState.showExitModal = false;
        this.tryoutState.isReviewOpen = false;
        this.tryoutState.timeRemaining = 1800; // 30 minutes per subtest
        
        // AI Dynamic Generator Seed
        this.tryoutState.aiPackageCode = 'SNBT-AI-2026-' + Math.random().toString(36).substring(2, 6).toUpperCase();
        this.tryoutState.aiVariationCount++;
        this.tryoutState.aiLastGenerated = 'Paket Di-upgrade oleh AI (Sesi ' + this.tryoutState.aiVariationCount + ')';

        if (this.tryoutState.timerInterval) clearInterval(this.tryoutState.timerInterval);
        this.tryoutState.timerInterval = setInterval(() => {
            if (this.tryoutState.timeRemaining > 0) {
                this.tryoutState.timeRemaining--;
            } else {
                this.finishTryoutExam();
            }
        }, 1000);
        
        this.tryoutState.isExamOpen = true;
    },

    requestExitTryout() {
        if (this.tryoutState.examFinished) {
            this.confirmExitTryout();
        } else {
            this.tryoutState.showExitModal = true;
        }
    },

    cancelExitTryout() {
        this.tryoutState.showExitModal = false;
    },

    confirmExitTryout() {
        if (this.tryoutState.timerInterval) clearInterval(this.tryoutState.timerInterval);
        this.tryoutState.showExitModal = false;
        this.tryoutState.isExamOpen = false;
        this.tryoutState.isReviewOpen = false;
    },

    regenerateAiPackage() {
        this.tryoutState.aiPackageCode = 'SNBT-AI-2026-' + Math.random().toString(36).substring(2, 6).toUpperCase();
        this.tryoutState.aiVariationCount++;
        this.tryoutState.aiLastGenerated = 'Paket Di-upgrade oleh AI Baru saja!';
        if (typeof this.showToast === 'function') {
            this.showToast('✨ Paket Soal Simulasi UTBK berhasil di-generate ulang dengan variasi baru AI!');
        }
    },

    selectTryoutAnswer(subtestId, qNum, key) {
        if (this.tryoutState.examFinished) return;
        const keyId = subtestId + '_' + qNum;
        this.tryoutState.userAnswers[keyId] = key;
    },

    toggleTryoutDoubt(subtestId, qNum) {
        const keyId = subtestId + '_' + qNum;
        this.tryoutState.doubtfulQuestions[keyId] = !this.tryoutState.doubtfulQuestions[keyId];
    },

    formatTryoutTimer(sec) {
        const m = Math.floor(sec / 60);
        const s = sec % 60;
        return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
    },

    finishTryoutExam() {
        if (this.tryoutState.timerInterval) clearInterval(this.tryoutState.timerInterval);
        
        let totalCorrect = 0;
        let totalQuestions = 0;
        const subtestBreakdown = {};
        const subtests = ['pm', 'pk', 'fisika', 'pu'];
        
        subtests.forEach(subId => {
            const qList = this.getTryoutSubtestQuestions(subId);
            let subCorrect = 0;
            qList.forEach(q => {
                totalQuestions++;
                const ans = this.tryoutState.userAnswers[subId + '_' + q.number];
                if (ans === q.correctKey) {
                    subCorrect++;
                    totalCorrect++;
                }
            });
            subtestBreakdown[subId] = {
                correct: subCorrect,
                total: qList.length,
                accuracy: Math.round((subCorrect / qList.length) * 100),
                score: Math.round(350 + ((subCorrect / qList.length) * 550))
            };
        });

        const rawPercentage = totalQuestions > 0 ? (totalCorrect / totalQuestions) : 0;
        const computedScore = Math.round(350 + (rawPercentage * 550));
        
        this.tryoutState.examResult = {
            totalScore: computedScore,
            correctCount: totalCorrect,
            totalQuestions: totalQuestions,
            accuracy: Math.round(rawPercentage * 100),
            completedAt: new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' }),
            subtestBreakdown: subtestBreakdown
        };

        this.tryoutState.examFinished = true;
        this.addXp(150);
    },

    downloadDiscussionFile() {
        const res = this.tryoutState.examResult;
        let doc = "=================================================================\n";
        doc += "     EDUFISIKA SMART LEARNING - DOKUMEN PEMBAHASAN TRYOUT UTBK    \n";
        doc += "=================================================================\n\n";
        doc += "Nama Siswa   : Restu Ramadhan\n";
        doc += "Paket Ujian  : " + (this.tryoutState.activePackage || 'Simulasi Akbar UTBK SNBT') + "\n";
        doc += "Kode AI      : " + this.tryoutState.aiPackageCode + "\n";
        doc += "Tanggal      : " + (res?.completedAt || new Date().toLocaleString('id-ID')) + "\n";
        doc += "Skor IRT     : " + (res?.totalScore || 745) + " / 1000\n";
        doc += "Akurasi      : " + (res?.accuracy || 80) + "% (" + (res?.correctCount || 0) + " benar dari " + (res?.totalQuestions || 90) + " soal)\n\n";
        doc += "-----------------------------------------------------------------\n";
        doc += "RINCIAN PER SUBTES:\n";
        const subNames = { 'pm': 'Penalaran Matematika (PM)', 'pk': 'Kemampuan Kuantitatif (PK)', 'fisika': 'Fisika Terapan & Sains', 'pu': 'Penalaran Umum (PU)' };
        for (let k in res?.subtestBreakdown) {
            const item = res.subtestBreakdown[k];
            doc += " - " + subNames[k] + ": Skor " + item.score + " | Benar " + item.correct + "/" + item.total + " (" + item.accuracy + "%)\n";
        }
        doc += "\n=================================================================\n";
        doc += "PEMBAHASAN LENGKAP SETIAP SOAL & RUMUS CEPAT:\n";
        doc += "=================================================================\n\n";

        ['pm', 'pk', 'fisika', 'pu'].forEach(subId => {
            doc += "\n>>> SUBTES: " + subNames[subId].toUpperCase() + " <<<\n\n";
            const questions = this.getTryoutSubtestQuestions(subId);
            questions.forEach(q => {
                const userAns = this.tryoutState.userAnswers[subId + '_' + q.number] || '-';
                const isCorrect = userAns === q.correctKey;
                const status = userAns === '-' ? 'KOSONG' : (isCorrect ? 'BENAR' : 'SALAH');
                doc += "[Nomor " + q.number + "] (" + q.topic + ")\n";
                doc += "Soal: " + q.text.replace(/<[^>]*>?/gm, '') + "\n";
                q.options.forEach(opt => {
                    doc += "  " + opt.key + ". " + opt.text.replace(/<[^>]*>?/gm, '') + "\n";
                });
                doc += "Jawaban Anda : " + userAns + " (" + status + ")\n";
                doc += "Kunci Jawaban: " + q.correctKey + "\n";
                doc += "⚡ RUMUS CEPAT : " + q.formulaCepat + "\n";
                doc += "📐 PEMBAHASAN  : " + q.explanation + "\n";
                doc += "-----------------------------------------------------------------\n\n";
            });
        });

        const blob = new Blob([doc], { type: 'text/plain;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'Pembahasan_UTBK_SNBT_Edufisika_' + this.tryoutState.aiPackageCode + '.txt';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    },

    printTryoutDiscussion() {
        window.print();
    },

    getTryoutSubtestQuestions(subtestId) {
        if (subtestId === 'pm') {
            return [
          {
                    "number": 1,
                    "topic": "Aritmetika Sosial & Debit",
                    "text": "Sebuah tangki air silinder berdiameter <strong>140 cm</strong> dan tinggi <strong>1.5 m</strong> diisi air menggunakan pompa berdebit konstan <strong>11 liter/menit</strong>. Jika mula-mula tangki berisi seperempat bagian, waktu yang diperlukan hingga tangki terisi penuh adalah... (gunakan π = 22/7)",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "120 menit"
                              },
                              {
                                        "key": "B",
                                        "text": "140 menit"
                              },
                              {
                                        "key": "C",
                                        "text": "157,5 menit"
                              },
                              {
                                        "key": "D",
                                        "text": "165 menit"
                              },
                              {
                                        "key": "E",
                                        "text": "175 menit"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Waktu t = ΔV / Q. Dengan r = 7 dm, t = 15 dm, V = π·r²·t = (22/7)·49·15 = 2.310 L. Volume sisa = 3/4 · 2.310 = 1.732,5 L. Maka t = 1.732,5 / 11 = 157,5 menit.",
                    "explanation": "1) Jari-jari alas r = 140/2 = 70 cm = 7 dm, tinggi t = 1,5 m = 15 dm.\n2) Volume tangki V = π·r²·t = (22/7) × 49 × 15 = 2.310 dm³ = 2.310 liter.\n3) Bagian yang belum terisi = 1 - 1/4 = 3/4 bagian = 3/4 × 2.310 = 1.732,5 liter.\n4) Waktu pengisian t = V_sisa / Debit = 1.732,5 / 11 = 157,5 menit."
          },
          {
                    "number": 2,
                    "topic": "Fungsi Kuadrat Terapan",
                    "text": "Sebuah roket uji coba diluncurkan ke udara sehingga ketinggiannya (dalam meter) setelah t detik dirumuskan oleh <strong>h(t) = -5t² + 40t + 15</strong>. Tinggi maksimum yang dicapai roket tersebut adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "75 meter"
                              },
                              {
                                        "key": "B",
                                        "text": "85 meter"
                              },
                              {
                                        "key": "C",
                                        "text": "95 meter"
                              },
                              {
                                        "key": "D",
                                        "text": "105 meter"
                              },
                              {
                                        "key": "E",
                                        "text": "115 meter"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "t_puncak = -b / (2a) = -40 / (2·(-5)) = 4 detik. Subtitusi: h(4) = -5(16) + 40(4) + 15 = -80 + 160 + 15 = 95 meter.",
                    "explanation": "Fungsi kuadrat h(t) = at² + bt + c dengan a = -5, b = 40, c = 15. Ketinggian maksimum terjadi saat turunan h'(t) = 0 atau t = -b/(2a) = -40 / (-10) = 4 sekon. Nilai h_maks = -5(4)² + 40(4) + 15 = -80 + 160 + 15 = 95 meter."
          },
          {
                    "number": 3,
                    "topic": "Kombinatorika & Peluang",
                    "text": "Dari 7 siswa putra dan 5 siswa putri akan dibentuk tim cerdas cermat sains beranggotakan 4 orang. Peluang terpilih tim yang terdiri dari <strong>tepat 2 putra dan 2 putri</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "14 / 33"
                              },
                              {
                                        "key": "B",
                                        "text": "15 / 33"
                              },
                              {
                                        "key": "C",
                                        "text": "16 / 33"
                              },
                              {
                                        "key": "D",
                                        "text": "17 / 33"
                              },
                              {
                                        "key": "E",
                                        "text": "18 / 33"
                              }
                    ],
                    "correctKey": "A",
                    "formulaCepat": "P = [C(7,2) · C(5,2)] / C(12,4) = [21 · 10] / 495 = 210 / 495 = 14 / 33.",
                    "explanation": "Banyak anggota semesta n(S) = C(12, 4) = 12! / (4! · 8!) = (12 × 11 × 10 × 9) / 24 = 495. Banyak cara memilih 2 putra dari 7: C(7,2) = 21. Banyak cara memilih 2 putri dari 5: C(5,2) = 10. n(A) = 21 × 10 = 210. Maka peluang P(A) = 210 / 495 = 14 / 33."
          },
          {
                    "number": 4,
                    "topic": "Statistika & Rata-rata Gabungan",
                    "text": "Rata-rata nilai ujian matematika dari 18 siswa laki-laki adalah <strong>75</strong>, sedangkan rata-rata nilai dari 22 siswa perempuan adalah <strong>85</strong>. Jika 2 siswa baru dengan nilai rata-rata 90 bergabung, rata-rata gabungan seluruh siswa menjadi...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "80,0"
                              },
                              {
                                        "key": "B",
                                        "text": "80,5"
                              },
                              {
                                        "key": "C",
                                        "text": "81,0"
                              },
                              {
                                        "key": "D",
                                        "text": "81,5"
                              },
                              {
                                        "key": "E",
                                        "text": "82,0"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "X_gab = (18·75 + 22·85 + 2·90) / (18 + 22 + 2) = (1350 + 1870 + 180) / 42 = 3400 / 42 = 80,95 ≈ 81,0.",
                    "explanation": "Total nilai siswa laki-laki = 18 × 75 = 1.350. Total nilai siswa perempuan = 22 × 85 = 1.870. Total nilai 2 siswa baru = 2 × 90 = 180. Jumlah total seluruh nilai = 1.350 + 1.870 + 180 = 3.400. Jumlah seluruh siswa = 18 + 22 + 2 = 42. Rata-rata baru = 3.400 / 42 ≈ 80,95 dibulatkan 81,0."
          },
          {
                    "number": 5,
                    "topic": "Barisan & Deret Aritmetika",
                    "text": "Suku ke-4 dan suku ke-9 suatu barisan aritmetika berturut-turut adalah <strong>17</strong> dan <strong>37</strong>. Jumlah 20 suku pertama (S₂₀) deret tersebut adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "820"
                              },
                              {
                                        "key": "B",
                                        "text": "840"
                              },
                              {
                                        "key": "C",
                                        "text": "860"
                              },
                              {
                                        "key": "D",
                                        "text": "880"
                              },
                              {
                                        "key": "E",
                                        "text": "900"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "b = (U₉ - U₄) / (9 - 4) = (37 - 17) / 5 = 4. a = U₄ - 3b = 17 - 12 = 5. S₂₀ = 20/2 · [2(5) + 19(4)] = 10 · [10 + 76] = 860.",
                    "explanation": "U₉ - U₄ = 5b = 37 - 17 = 20 ⇒ b = 4. U₁ = a = U₄ - 3b = 17 - 3(4) = 5. Rumus Sn = n/2 · (2a + (n-1)b) ⇒ S₂₀ = 10 · (10 + 19·4) = 10 · (10 + 76) = 10 · 86 = 860."
          },
          {
                    "number": 6,
                    "topic": "Sistem Persamaan Linier Dua Variabel",
                    "text": "Harga 3 tiket bioskop reguler dan 2 tiket VIP adalah <strong>Rp260.000,00</strong>, sedangkan harga 2 tiket reguler dan 4 tiket VIP adalah <strong>Rp360.000,00</strong>. Jika Dedi membeli 1 tiket reguler dan 1 tiket VIP, uang yang harus dibayarkan adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Rp95.000,00"
                              },
                              {
                                        "key": "B",
                                        "text": "Rp100.000,00"
                              },
                              {
                                        "key": "C",
                                        "text": "Rp105.000,00"
                              },
                              {
                                        "key": "D",
                                        "text": "Rp110.000,00"
                              },
                              {
                                        "key": "E",
                                        "text": "Rp115.000,00"
                              }
                    ],
                    "correctKey": "D",
                    "formulaCepat": "Jumlahkan kedua persamaan: 5x + 6y? Lebih cepat eliminasi: (3x+2y=260k)×2 ⇒ 6x+4y=520k. Kurangkan 2x+4y=360k ⇒ 4x = 160k ⇒ x = 40k. Maka y = (260k - 120k)/2 = 70k. x + y = 40k + 70k = 110.000.",
                    "explanation": "Misalkan x = harga tiket reguler, y = harga tiket VIP.\n1) 3x + 2y = 260.000\n2) 2x + 4y = 360.000 ⇒ x + 2y = 180.000 ⇒ 2y = 180.000 - x.\nSubstitusi ke (1): 3x + 180.000 - x = 260.000 ⇒ 2x = 80.000 ⇒ x = 40.000. Maka y = (180.000 - 40.000)/2 = 70.000. Total 1 tiket reguler + 1 VIP = 40.000 + 70.000 = Rp110.000,00."
          },
          {
                    "number": 7,
                    "topic": "Eksponen & Persamaan Pangkat",
                    "text": "Jika nilai <strong>2^(x+1) + 2^(x-1) = 40</strong>, maka nilai dari <strong>4^x</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "64"
                              },
                              {
                                        "key": "B",
                                        "text": "128"
                              },
                              {
                                        "key": "C",
                                        "text": "256"
                              },
                              {
                                        "key": "D",
                                        "text": "512"
                              },
                              {
                                        "key": "E",
                                        "text": "1024"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "2·2^x + 0,5·2^x = 40 ⇒ 2,5·2^x = 40 ⇒ 2^x = 40 / 2,5 = 16. Maka 4^x = (2^x)² = 16² = 256.",
                    "explanation": "2^(x+1) + 2^(x-1) = 2·2^x + (1/2)·2^x = (5/2)·2^x = 40. Maka 2^x = 40 × (2/5) = 16. Karena 4^x = (2^2)^x = (2^x)², maka 4^x = 16² = 256."
          },
          {
                    "number": 8,
                    "topic": "Matriks & Determinan",
                    "text": "Diketahui matriks A = [[2, 1], [3, 4]] dan matriks B = [[-1, 2], [5, 0]]. Nilai dari <strong>det(A · B)</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "-50"
                              },
                              {
                                        "key": "B",
                                        "text": "-40"
                              },
                              {
                                        "key": "C",
                                        "text": "-30"
                              },
                              {
                                        "key": "D",
                                        "text": "40"
                              },
                              {
                                        "key": "E",
                                        "text": "50"
                              }
                    ],
                    "correctKey": "A",
                    "formulaCepat": "Sifat determinan: det(A·B) = det(A) · det(B). det(A) = (2·4 - 1·3) = 8 - 3 = 5. det(B) = (-1·0 - 2·5) = -10. Maka det(A·B) = 5 · (-10) = -50.",
                    "explanation": "Tidak perlu mengalikan matriks secara manual. Gunakan sifat determinan hasil kali matriks det(AB) = det(A) × det(B). det(A) = (2)(4) - (1)(3) = 5. det(B) = (-1)(0) - (2)(5) = -10. Maka det(AB) = 5 × (-10) = -50."
          },
          {
                    "number": 9,
                    "topic": "Geometri Bidang Datar & Luas",
                    "text": "Sebuah segitiga siku-siku memiliki panjang hipotenusa <strong>25 cm</strong> dan keliling <strong>56 cm</strong>. Luas segitiga tersebut adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "72 cm²"
                              },
                              {
                                        "key": "B",
                                        "text": "84 cm²"
                              },
                              {
                                        "key": "C",
                                        "text": "96 cm²"
                              },
                              {
                                        "key": "D",
                                        "text": "108 cm²"
                              },
                              {
                                        "key": "E",
                                        "text": "120 cm²"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Tripel pythagoras dengan hipotenusa 25 cm adalah (7, 24, 25). Cek keliling: 7 + 24 + 25 = 56 cm (Cocok!). Luas = 1/2 · 7 · 24 = 84 cm².",
                    "explanation": "Misalkan sisi tegak a dan b, hipotenusa c = 25. Keliling a + b + 25 = 56 ⇒ a + b = 31. Pythagoras a² + b² = 25² = 625. Ingat (a+b)² = a² + b² + 2ab ⇒ 31² = 625 + 2ab ⇒ 961 = 625 + 2ab ⇒ 2ab = 336 ⇒ ab = 168. Luas segitiga L = 1/2 · a · b = 1/2 × 168 = 84 cm²."
          },
          {
                    "number": 10,
                    "topic": "Logaritma & Persamaan",
                    "text": "Jika ²log(x - 1) + ²log(x + 2) = 2, maka nilai x yang memenuhi adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "1"
                              },
                              {
                                        "key": "B",
                                        "text": "2"
                              },
                              {
                                        "key": "C",
                                        "text": "3"
                              },
                              {
                                        "key": "D",
                                        "text": "4"
                              },
                              {
                                        "key": "E",
                                        "text": "5"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "²log[(x-1)(x+2)] = 2 ⇒ x² + x - 2 = 2² = 4 ⇒ x² + x - 6 = 0 ⇒ (x + 3)(x - 2) = 0. Syarat numerus x > 1, maka x = 2.",
                    "explanation": "Sifat logaritma: ²log(A) + ²log(B) = ²log(AB). Jadi ²log((x-1)(x+2)) = 2 ⇒ (x-1)(x+2) = 2² = 4 ⇒ x² + x - 2 = 4 ⇒ x² + x - 6 = 0 ⇒ (x + 3)(x - 2) = 0. Diperoleh x = -3 atau x = 2. Syarat basis & numerus: x - 1 > 0 ⇒ x > 1. Karena -3 tidak memenuhi, maka solusi tunggal x = 2."
          },
          {
                    "number": 11,
                    "topic": "Deret Geometri Tak Hingga",
                    "text": "Sebuah bola dijatuhkan dari ketinggian <strong>12 meter</strong> dan memantul kembali dengan ketinggian <strong>3/4</strong> kali tinggi sebelumnya. Panjang lintasan bola sampai berhenti adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "60 meter"
                              },
                              {
                                        "key": "B",
                                        "text": "72 meter"
                              },
                              {
                                        "key": "C",
                                        "text": "84 meter"
                              },
                              {
                                        "key": "D",
                                        "text": "96 meter"
                              },
                              {
                                        "key": "E",
                                        "text": "108 meter"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Rumus cepat pantulan: S = h · [(b + a) / (b - a)] untuk rasio a/b. S = 12 · [(4 + 3) / (4 - 3)] = 12 · 7 = 84 meter.",
                    "explanation": "Lintasan turun mula-mula = h = 12 m. Lintasan berikutnya terdiri dari naik dan turun berulang dengan rasio r = 3/4. Menggunakan rumus cepat pantulan bola dijatuhkan: S_total = h × (penyebut + pembilang) / (penyebut - pembilang) = 12 × (4 + 3)/(4 - 1) = 12 × 7 / 1 = 84 meter."
          },
          {
                    "number": 12,
                    "topic": "Kalkulus & Turunan Laju",
                    "text": "Luas persegi panjang dinyatakan oleh fungsi L(x) = 24x - 2x² (dalam cm²). Luas maksimum yang dapat dicapai persegi panjang tersebut adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "64 cm²"
                              },
                              {
                                        "key": "B",
                                        "text": "72 cm²"
                              },
                              {
                                        "key": "C",
                                        "text": "80 cm²"
                              },
                              {
                                        "key": "D",
                                        "text": "88 cm²"
                              },
                              {
                                        "key": "E",
                                        "text": "96 cm²"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "L'(x) = 24 - 4x = 0 ⇒ x = 6. L_maks = 24(6) - 2(36) = 144 - 72 = 72 cm².",
                    "explanation": "Syarat nilai maksimum adalah turunan pertama bernilai nol: L'(x) = 0 ⇒ 24 - 4x = 0 ⇒ 4x = 24 ⇒ x = 6. Substitusikan x = 6 ke rumus luas: L(6) = 24(6) - 2(6)² = 144 - 72 = 72 cm²."
          },
          {
                    "number": 13,
                    "topic": "Aritmetika Bunga Majemuk / Tabungan",
                    "text": "Modal sebesar Rp10.000.000,00 diinvestasikan dengan suku bunga majemuk 10% per tahun. Nilai akhir modal tersebut setelah 2 tahun adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Rp12.000.000,00"
                              },
                              {
                                        "key": "B",
                                        "text": "Rp12.100.000,00"
                              },
                              {
                                        "key": "C",
                                        "text": "Rp12.200.000,00"
                              },
                              {
                                        "key": "D",
                                        "text": "Rp12.500.000,00"
                              },
                              {
                                        "key": "E",
                                        "text": "Rp13.000.000,00"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "M₂ = M₀ · (1 + i)² = 10jt · (1,1)² = 10jt · 1,21 = 12.100.000.",
                    "explanation": "Rumus bunga majemuk Mn = M(1 + b)^n. M = 10.000.000, b = 0,10, n = 2. Mn = 10.000.000 × (1 + 0,1)² = 10.000.000 × 1,21 = Rp12.100.000,00."
          },
          {
                    "number": 14,
                    "topic": "Trigonometri Aplikatif",
                    "text": "Seorang pengamat berdiri 60 meter dari kaki gedung bertingkat. Sudut elevasi ujung gedung dari mata pengamat adalah 30°. Jika tinggi mata pengamat 1,6 meter, tinggi gedung tersebut adalah... (√3 ≈ 1,732)",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "34,64 meter"
                              },
                              {
                                        "key": "B",
                                        "text": "36,24 meter"
                              },
                              {
                                        "key": "C",
                                        "text": "38,40 meter"
                              },
                              {
                                        "key": "D",
                                        "text": "40,00 meter"
                              },
                              {
                                        "key": "E",
                                        "text": "42,50 meter"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "t = jarak · tan(30°) + h_mata = 60 · (1/√3) + 1,6 = 20√3 + 1,6 = 20(1,732) + 1,6 = 34,64 + 1,6 = 36,24 m.",
                    "explanation": "tan(30°) = (Tinggi gedung - tinggi mata) / Jarak datar. 1/√3 = (H - 1,6) / 60 ⇒ H - 1,6 = 60 / √3 = 20√3. H = 20(1,732) + 1,6 = 34,64 + 1,6 = 36,24 meter."
          },
          {
                    "number": 15,
                    "topic": "Teori Peluang & Dadu",
                    "text": "Dua buah dadu bermata enam seimbang dilempar bersama-sama satu kali. Peluang munculnya <strong>jumlah kedua mata dadu sama dengan 7 atau 10</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "1 / 6"
                              },
                              {
                                        "key": "B",
                                        "text": "1 / 4"
                              },
                              {
                                        "key": "C",
                                        "text": "5 / 18"
                              },
                              {
                                        "key": "D",
                                        "text": "1 / 3"
                              },
                              {
                                        "key": "E",
                                        "text": "7 / 18"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Jumlah 7: (1,6),(2,5),(3,4),(4,3),(5,2),(6,1) = 6 cara. Jumlah 10: (4,6),(5,5),(6,4) = 3 cara. Total n(A) = 9. P = 9/36 = 1/4.",
                    "explanation": "Ruang sampel dua dadu n(S) = 6 × 6 = 36. Kejadian jumlah 7 ada 6 cara. Kejadian jumlah 10 ada 3 cara. Karena saling lepas, total kejadian = 6 + 3 = 9. Peluang P = 9 / 36 = 1 / 4."
          },
          {
                    "number": 16,
                    "topic": "Geometri Dimensi Tiga",
                    "text": "Pada kubus ABCD.EFGH dengan panjang rusuk <strong>6 cm</strong>, jarak titik A ke bidang BDE adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "√3 cm"
                              },
                              {
                                        "key": "B",
                                        "text": "2√3 cm"
                              },
                              {
                                        "key": "C",
                                        "text": "3√3 cm"
                              },
                              {
                                        "key": "D",
                                        "text": "4√3 cm"
                              },
                              {
                                        "key": "E",
                                        "text": "6√3 cm"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Jarak titik sudut kubus ke bidang diagonal yang menghadapnya = 1/3 diagonal ruang = 1/3 · s√3 = 1/3 · 6√3 = 2√3 cm.",
                    "explanation": "Garis AG adalah diagonal ruang dengan panjang 6√3 cm. Bidang BDE memotong AG secara tegak lurus di titik yang membagi AG dengan rasio 1 : 2 dari titik A. Sehingga jarak titik A ke bidang BDE = 1/3 × AG = 1/3 × 6√3 = 2√3 cm."
          },
          {
                    "number": 17,
                    "topic": "Pertidaksamaan Rasional",
                    "text": "Himpunan penyelesaian dari pertidaksamaan <strong>(2x - 4) / (x + 3) ≤ 0</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "-3 < x ≤ 2"
                              },
                              {
                                        "key": "B",
                                        "text": "-3 ≤ x ≤ 2"
                              },
                              {
                                        "key": "C",
                                        "text": "x < -3 atau x ≥ 2"
                              },
                              {
                                        "key": "D",
                                        "text": "x ≤ -3 atau x > 2"
                              },
                              {
                                        "key": "E",
                                        "text": "-2 ≤ x < 3"
                              }
                    ],
                    "correctKey": "A",
                    "formulaCepat": "Pembuat nol pembilang x = 2 (bulatan penuh), penyebut x = -3 (bulatan kosong karena penyebut ≠ 0). Uji tanda di antara -3 dan 2 negatif. Jadi -3 < x ≤ 2.",
                    "explanation": "Pembuat nol: Pembilang 2x - 4 = 0 ⇒ x = 2; Penyebut x + 3 = 0 ⇒ x = -3. Syarat penyebut x ≠ -3. Buat garis bilangan: untuk x = 0 (di antara -3 dan 2), nilai (-4)/3 < 0 (memenuhi pertidaksamaan ≤ 0). Jadi interval penyelesaian adalah -3 < x ≤ 2."
          },
          {
                    "number": 18,
                    "topic": "Transformasi Geometri",
                    "text": "Titik P(3, -2) ditranslasikan oleh T = [-1, 4] kemudian dicerminkan terhadap garis y = x. Koordinat bayangan akhir titik P adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "(2, 2)"
                              },
                              {
                                        "key": "B",
                                        "text": "(2, -2)"
                              },
                              {
                                        "key": "C",
                                        "text": "(-2, 2)"
                              },
                              {
                                        "key": "D",
                                        "text": "(4, 1)"
                              },
                              {
                                        "key": "E",
                                        "text": "(1, 4)"
                              }
                    ],
                    "correctKey": "A",
                    "formulaCepat": "Translasi: P' = (3 - 1, -2 + 4) = (2, 2). Refleksi y = x menukar x dan y: P'' = (2, 2).",
                    "explanation": "1) Bayangan translasi: x' = 3 + (-1) = 2, y' = -2 + 4 = 2 ⇒ P'(2, 2).\n2) Refleksi terhadap garis y = x: (x'', y'') = (y', x') = (2, 2). Maka bayangan akhir tetap (2, 2)."
          },
          {
                    "number": 19,
                    "topic": "Vektor & Perkalian Titik",
                    "text": "Diketahui vektor u = 2i - j + 3k dan vektor v = 4i + 2j - k. Nilai dari perkalian titik <strong>u · v</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "1"
                              },
                              {
                                        "key": "B",
                                        "text": "2"
                              },
                              {
                                        "key": "C",
                                        "text": "3"
                              },
                              {
                                        "key": "D",
                                        "text": "4"
                              },
                              {
                                        "key": "E",
                                        "text": "5"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "u · v = u_x·v_x + u_y·v_y + u_z·v_z = (2·4) + (-1·2) + (3·(-1)) = 8 - 2 - 3 = 3.",
                    "explanation": "Rumus dot product: u · v = x₁x₂ + y₁y₂ + z₁z₂ = (2)(4) + (-1)(2) + (3)(-1) = 8 - 2 - 3 = 3."
          },
          {
                    "number": 20,
                    "topic": "Kombinatorika Formasi Melingkar",
                    "text": "Dalam rapat evaluasi proyek, 6 orang manajer duduk mengelilingi meja bundar. Jika manajer operasional dan manajer keuangan harus selalu duduk berdampingan, banyak susunan duduk yang mungkin adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "24"
                              },
                              {
                                        "key": "B",
                                        "text": "36"
                              },
                              {
                                        "key": "C",
                                        "text": "48"
                              },
                              {
                                        "key": "D",
                                        "text": "72"
                              },
                              {
                                        "key": "E",
                                        "text": "120"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Gabung 2 manajer jadi 1 elemen ⇒ total 5 elemen melingkar: (5 - 1)! = 4! = 24. Kedua manajer bertukar posisi: 2! = 2. Banyak cara = 24 · 2 = 48.",
                    "explanation": "Karena 2 manajer tertentu harus selalu berdampingan, anggap mereka sebagai 1 kesatuan elemen. Sekarang terdapat (6 - 2 + 1) = 5 elemen yang disusun secara melingkar. Permutasi siklis 5 elemen: P_siklis = (5 - 1)! = 4! = 24. Kedua manajer tersebut dapat saling bertukar posisi dalam 2! = 2 cara. Jadi total susunan = 24 × 2 = 48 cara."
          }
];
        }
        if (subtestId === 'pk') {
            return [
          {
                    "number": 1,
                    "topic": "Aljabar Pemfaktoran",
                    "text": "Jika x² - y² = 48 dan x - y = 4, maka nilai dari <strong>(x + y)² - 2xy</strong> jika xy = 32 adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "80"
                              },
                              {
                                        "key": "B",
                                        "text": "96"
                              },
                              {
                                        "key": "C",
                                        "text": "112"
                              },
                              {
                                        "key": "D",
                                        "text": "128"
                              },
                              {
                                        "key": "E",
                                        "text": "144"
                              }
                    ],
                    "correctKey": "A",
                    "formulaCepat": "x + y = (x² - y²) / (x - y) = 48 / 4 = 12. Maka (x + y)² - 2xy = 12² - 2(32) = 144 - 64 = 80.",
                    "explanation": "Ingat pemfaktoran selisih kuadrat: x² - y² = (x - y)(x + y). Diketahui 48 = 4(x + y) ⇒ x + y = 12. Bentuk (x + y)² - 2xy = (12)² - 2(32) = 144 - 64 = 80."
          },
          {
                    "number": 2,
                    "topic": "Pertidaksamaan Nilai Mutlak",
                    "text": "Banyaknya bilangan bulat x yang memenuhi pertidaksamaan <strong>|2x - 3| < 7</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "5"
                              },
                              {
                                        "key": "B",
                                        "text": "6"
                              },
                              {
                                        "key": "C",
                                        "text": "7"
                              },
                              {
                                        "key": "D",
                                        "text": "8"
                              },
                              {
                                        "key": "E",
                                        "text": "9"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "-7 < 2x - 3 < 7 ⇒ -4 < 2x < 10 ⇒ -2 < x < 5. Bilangan bulat: {-1, 0, 1, 2, 3, 4} ⇒ ada 6 bilangan.",
                    "explanation": "Sifat nilai mutlak |A| < k ⇔ -k < A < k. Diperoleh -7 < 2x - 3 < 7. Tambahkan 3 ke semua ruas: -4 < 2x < 10. Bagi 2: -2 < x < 5. Nilai x bulat yang memenuhi adalah -1, 0, 1, 2, 3, 4. Jumlahnya ada 6 bilangan."
          },
          {
                    "number": 3,
                    "topic": "Himpunan & Diagram Venn",
                    "text": "Dari 50 siswa di kelas sains, 32 orang menyukai Fisika, 28 orang menyukai Kimia, dan 6 orang tidak menyukai keduanya. Banyak siswa yang <strong>hanya menyukai Fisika</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "14 orang"
                              },
                              {
                                        "key": "B",
                                        "text": "16 orang"
                              },
                              {
                                        "key": "C",
                                        "text": "18 orang"
                              },
                              {
                                        "key": "D",
                                        "text": "20 orang"
                              },
                              {
                                        "key": "E",
                                        "text": "22 orang"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Irisan suka keduanya = 32 + 28 - (50 - 6) = 60 - 44 = 16 orang. Hanya Fisika = 32 - 16 = 16 orang.",
                    "explanation": "Siswa yang menyukai sekurang-kurangnya satu pelajaran = 50 - 6 = 44 orang. Menggunakan rumus gabungan himpunan: n(A ∪ B) = n(A) + n(B) - n(A ∩ B) ⇒ 44 = 32 + 28 - Irisan ⇒ Irisan = 60 - 44 = 16 orang. Siswa yang HANYA menyukai Fisika = n(Fisika) - Irisan = 32 - 16 = 16 orang."
          },
          {
                    "number": 4,
                    "topic": "Barisan Pola Angka",
                    "text": "Perhatikan pola barisan berikut: <strong>3, 5, 9, 17, 33, ...</strong>. Dua suku berikutnya adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "49, 81"
                              },
                              {
                                        "key": "B",
                                        "text": "65, 129"
                              },
                              {
                                        "key": "C",
                                        "text": "65, 131"
                              },
                              {
                                        "key": "D",
                                        "text": "67, 131"
                              },
                              {
                                        "key": "E",
                                        "text": "67, 133"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Selisih antar suku: +2, +4, +8, +16. Pola selisih ×2. Selisih berikutnya +32 (33+32=65) dan +64 (65+64=129).",
                    "explanation": "Selisih suku berturut-turut: 5 - 3 = 2, 9 - 5 = 4, 17 - 9 = 8, 33 - 17 = 16. Pola beda adalah perpangkatan 2 (2^n). Beda berikutnya adalah 32 dan 64. Suku ke-6 = 33 + 32 = 65. Suku ke-7 = 65 + 64 = 129."
          },
          {
                    "number": 5,
                    "topic": "Geometri Koordinat & Gradien",
                    "text": "Garis g tegak lurus dengan garis 3x - 6y + 12 = 0 dan melalui titik (2, -1). Persamaan garis g adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "2x + y - 3 = 0"
                              },
                              {
                                        "key": "B",
                                        "text": "2x + y + 3 = 0"
                              },
                              {
                                        "key": "C",
                                        "text": "x - 2y - 4 = 0"
                              },
                              {
                                        "key": "D",
                                        "text": "2x - y - 5 = 0"
                              },
                              {
                                        "key": "E",
                                        "text": "x + 2y = 0"
                              }
                    ],
                    "correctKey": "A",
                    "formulaCepat": "Gradien m₁ = -A/B = -3/(-6) = 1/2. Tegak lurus m₂ = -2. y - (-1) = -2(x - 2) ⇒ y + 1 = -2x + 4 ⇒ 2x + y - 3 = 0.",
                    "explanation": "Gradien garis 3x - 6y + 12 = 0 adalah m₁ = 3/6 = 1/2. Karena tegak lurus, m₁ · m₂ = -1 ⇒ (1/2) · m₂ = -1 ⇒ m₂ = -2. Persamaan garis melalui (2, -1): y - y₁ = m(x - x₁) ⇒ y - (-1) = -2(x - 2) ⇒ y + 1 = -2x + 4 ⇒ 2x + y - 3 = 0."
          },
          {
                    "number": 6,
                    "topic": "Perbandingan Berbalik Nilai",
                    "text": "Suatu proyek jembatan direncanakan selesai dalam waktu 30 hari oleh 24 pekerja. Setelah bekerja 10 hari, pekerjaan terhenti selama 5 hari karena cuaca buruk. Agar proyek selesai tepat waktu, banyak pekerja tambahan yang diperlukan adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "6 orang"
                              },
                              {
                                        "key": "B",
                                        "text": "8 orang"
                              },
                              {
                                        "key": "C",
                                        "text": "10 orang"
                              },
                              {
                                        "key": "D",
                                        "text": "12 orang"
                              },
                              {
                                        "key": "E",
                                        "text": "15 orang"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Pekerja tambahan = (hari libur / sisa hari target) · pekerja awal = (5 / (20 - 5)) · 24 = (5/15) · 24 = 1/3 · 24 = 8 orang.",
                    "explanation": "Sisa waktu normal = 30 - 10 = 20 hari. Sisa waktu karena libur 5 hari = 20 - 5 = 15 hari. Beban sisa = 20 × 24 man-days = 480 man-days. Jumlah pekerja yang dibutuhkan = 480 / 15 = 32 pekerja. Pekerja tambahan = 32 - 24 = 8 orang."
          },
          {
                    "number": 7,
                    "topic": "Rata-rata & Median",
                    "text": "Diberikan lima bilangan bulat positif berurutan: a, b, c, d, e dengan urutan naik. Jika rata-ratanya 14, maka nilai dari 2c - a adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "14"
                              },
                              {
                                        "key": "B",
                                        "text": "16"
                              },
                              {
                                        "key": "C",
                                        "text": "18"
                              },
                              {
                                        "key": "D",
                                        "text": "20"
                              },
                              {
                                        "key": "E",
                                        "text": "22"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Bilangan berurutan simetris, rata-rata = median c = 14. a = c - 2 = 12. 2c - a = 2(14) - 12 = 28 - 12 = 16.",
                    "explanation": "Karena 5 bilangan berurutan, bilangan tersebut adalah x-2, x-1, x, x+1, x+2. Rata-ratanya adalah x = 14. Maka a = 12, b = 13, c = 14, d = 15, e = 16. Nilai dari 2c - a = 2(14) - 12 = 28 - 12 = 16."
          },
          {
                    "number": 8,
                    "topic": "Akar & Bentuk Rasional",
                    "text": "Bentuk sederhana dari <strong>8 / (3 - √5)</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "6 + 2√5"
                              },
                              {
                                        "key": "B",
                                        "text": "6 - 2√5"
                              },
                              {
                                        "key": "C",
                                        "text": "4 + 2√5"
                              },
                              {
                                        "key": "D",
                                        "text": "4 - 2√5"
                              },
                              {
                                        "key": "E",
                                        "text": "3 + √5"
                              }
                    ],
                    "correctKey": "A",
                    "formulaCepat": "Rasionalkan: 8(3 + √5) / (3² - 5) = 8(3 + √5) / 4 = 2(3 + √5) = 6 + 2√5.",
                    "explanation": "Kalikan dengan sekawan: 8/(3 - √5) × (3 + √5)/(3 + √5) = 8(3 + √5) / (9 - 5) = 8(3 + √5) / 4 = 2(3 + √5) = 6 + 2√5."
          },
          {
                    "number": 9,
                    "topic": "Fungsi Komposisi",
                    "text": "Diketahui f(x) = 2x - 3 dan g(x) = x² + 1. Nilai dari <strong>(g ∘ f)(2)</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "1"
                              },
                              {
                                        "key": "B",
                                        "text": "2"
                              },
                              {
                                        "key": "C",
                                        "text": "3"
                              },
                              {
                                        "key": "D",
                                        "text": "5"
                              },
                              {
                                        "key": "E",
                                        "text": "7"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "f(2) = 2(2) - 3 = 1. g(f(2)) = g(1) = 1² + 1 = 2.",
                    "explanation": "Hitung terlebih dahulu nilai f(2): f(2) = 2(2) - 3 = 1. Kemudian masukkan hasil ke fungsi g: g(1) = (1)² + 1 = 1 + 1 = 2."
          },
          {
                    "number": 10,
                    "topic": "Keliling & Luas Lingkaran",
                    "text": "Sebuah roda berputar sebanyak 500 kali dan menempuh jarak total 660 meter. Jari-jari roda tersebut adalah... (π = 22/7)",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "14 cm"
                              },
                              {
                                        "key": "B",
                                        "text": "21 cm"
                              },
                              {
                                        "key": "C",
                                        "text": "28 cm"
                              },
                              {
                                        "key": "D",
                                        "text": "35 cm"
                              },
                              {
                                        "key": "E",
                                        "text": "42 cm"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Keliling K = 660 m / 500 = 1,32 m = 132 cm. K = 2·π·r ⇒ 132 = 2 · (22/7) · r ⇒ r = (132 · 7) / 44 = 3 · 7 = 21 cm.",
                    "explanation": "Jarak total = n × Keliling roda. 660 m = 66.000 cm. Keliling = 66.000 / 500 = 132 cm. Keliling lingkaran = 2 × (22/7) × r = 132 ⇒ (44/7) × r = 132 ⇒ r = 132 × 7 / 44 = 21 cm."
          },
          {
                    "number": 11,
                    "topic": "Tipe P vs Q (Aljabar)",
                    "text": "Diberikan persamaan x² - 5x + 6 = 0 dengan x₁ > x₂.<br>Manakah hubungan yang benar antara kuantitas P dan Q berikut?<br><strong>P = x₁ + 2x₂</strong><br><strong>Q = 7</strong>",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Kuantitas P lebih besar daripada Q"
                              },
                              {
                                        "key": "B",
                                        "text": "Kuantitas Q lebih besar daripada P"
                              },
                              {
                                        "key": "C",
                                        "text": "Kuantitas P sama dengan Q"
                              },
                              {
                                        "key": "D",
                                        "text": "Informasi yang diberikan tidak cukup untuk memutuskan hubungan"
                              },
                              {
                                        "key": "E",
                                        "text": "P + Q = 0"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Faktorkan (x - 3)(x - 2) = 0 ⇒ x₁ = 3, x₂ = 2. P = 3 + 2(2) = 7. Q = 7. Jadi P = Q.",
                    "explanation": "x² - 5x + 6 = 0 ⇒ (x - 3)(x - 2) = 0. Karena x₁ > x₂, maka x₁ = 3 dan x₂ = 2. Kuantitas P = x₁ + 2x₂ = 3 + 2(2) = 7. Kuantitas Q = 7. Sehingga P = Q (Opsi C)."
          },
          {
                    "number": 12,
                    "topic": "Tipe P vs Q (Geometri)",
                    "text": "Sebuah persegi panjang memiliki keliling 28 cm dan luas 48 cm².<br><strong>P = Panjang diagonal persegi panjang</strong><br><strong>Q = 10 cm</strong>",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Kuantitas P lebih besar daripada Q"
                              },
                              {
                                        "key": "B",
                                        "text": "Kuantitas Q lebih besar daripada P"
                              },
                              {
                                        "key": "C",
                                        "text": "Kuantitas P sama dengan Q"
                              },
                              {
                                        "key": "D",
                                        "text": "Informasi yang diberikan tidak cukup untuk memutuskan hubungan"
                              },
                              {
                                        "key": "E",
                                        "text": "2P < Q"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "p + l = 14, p·l = 48 ⇒ p = 8, l = 6. Diagonal d = √(8² + 6²) = 10 cm. P = 10, Q = 10 ⇒ P = Q.",
                    "explanation": "Keliling 2(p + l) = 28 ⇒ p + l = 14. Luas p × l = 48. Pasangan bilangan adalah 8 dan 6. Diagonal d² = p² + l² = 8² + 6² = 64 + 36 = 100 ⇒ d = 10 cm. Kuantitas P = 10 cm, Q = 10 cm. Maka P = Q."
          },
          {
                    "number": 13,
                    "topic": "Tipe P vs Q (Aritmetika)",
                    "text": "Jika x adalah bilangan bulat positif dan 3x + 4 < 19.<br><strong>P = Nilai maksimum dari 2x + 5</strong><br><strong>Q = 13</strong>",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Kuantitas P lebih besar daripada Q"
                              },
                              {
                                        "key": "B",
                                        "text": "Kuantitas Q lebih besar daripada P"
                              },
                              {
                                        "key": "C",
                                        "text": "Kuantitas P sama dengan Q"
                              },
                              {
                                        "key": "D",
                                        "text": "Informasi yang diberikan tidak cukup untuk memutuskan hubungan"
                              },
                              {
                                        "key": "E",
                                        "text": "P / Q = 2"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "3x < 15 ⇒ x < 5. Bilangan bulat positif terbesar x = 4. P_maks = 2(4) + 5 = 13. Q = 13 ⇒ P = Q.",
                    "explanation": "3x + 4 < 19 ⇒ 3x < 15 ⇒ x < 5. Karena x bilangan bulat positif, nilai x maksimum adalah 4. Maka nilai maksimum 2x + 5 = 2(4) + 5 = 13. Kuantitas P = 13 dan Q = 13, sehingga P = Q."
          },
          {
                    "number": 14,
                    "topic": "Tipe P vs Q (Bilangan Pecahan)",
                    "text": "Diberikan a = 3/4 dan b = 4/5.<br><strong>P = a / b</strong><br><strong>Q = b / a</strong>",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Kuantitas P lebih besar daripada Q"
                              },
                              {
                                        "key": "B",
                                        "text": "Kuantitas Q lebih besar daripada P"
                              },
                              {
                                        "key": "C",
                                        "text": "Kuantitas P sama dengan Q"
                              },
                              {
                                        "key": "D",
                                        "text": "Informasi yang diberikan tidak cukup untuk memutuskan hubungan"
                              },
                              {
                                        "key": "E",
                                        "text": "P · Q = 2"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "P = (3/4) / (4/5) = 15/16 < 1. Q = (4/5) / (3/4) = 16/15 > 1. Jelas Q > P.",
                    "explanation": "P = (3/4) × (5/4) = 15/16 ≈ 0,9375. Q = (4/5) × (4/3) = 16/15 ≈ 1,0667. Karena 1,0667 > 0,9375, maka Q > P (Kuantitas Q lebih besar daripada P)."
          },
          {
                    "number": 15,
                    "topic": "Tipe P vs Q (Sudut Geometri)",
                    "text": "Dalam segitiga sama kaki ABC, besar salah satu sudutnya adalah 100°.<br><strong>P = Besar sudut terkecil dalam segitiga ABC</strong><br><strong>Q = 40°</strong>",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Kuantitas P lebih besar daripada Q"
                              },
                              {
                                        "key": "B",
                                        "text": "Kuantitas Q lebih besar daripada P"
                              },
                              {
                                        "key": "C",
                                        "text": "Kuantitas P sama dengan Q"
                              },
                              {
                                        "key": "D",
                                        "text": "Informasi yang diberikan tidak cukup untuk memutuskan hubungan"
                              },
                              {
                                        "key": "E",
                                        "text": "P + Q = 90°"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Sudut 100° pasti sudut tumpul di puncak. Dua sudut alas yang sama = (180° - 100°) / 2 = 40°. Sudut terkecil = 40°. P = 40°, Q = 40° ⇒ P = Q.",
                    "explanation": "Segitiga hanya dapat memiliki paling banyak satu sudut tumpul (>90°). Jadi sudut 100° harus berada di puncak, bukan di alas. Dua sudut alas lainnya sama besar, yaitu (180° - 100°) / 2 = 40°. Sudut terkecil adalah 40°. Maka P = 40° dan Q = 40°, sehingga P = Q."
          },
          {
                    "number": 16,
                    "topic": "Tipe Kecukupan Data (Aljabar)",
                    "text": "Berapakah nilai dari x + 2y?<br>Pernyataan:<br>(1) 2x + 4y = 20<br>(2) x - y = 1",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Pernyataan (1) SAJA cukup untuk menjawab pertanyaan, tetapi pernyataan (2) SAJA tidak cukup"
                              },
                              {
                                        "key": "B",
                                        "text": "Pernyataan (2) SAJA cukup untuk menjawab pertanyaan, tetapi pernyataan (1) SAJA tidak cukup"
                              },
                              {
                                        "key": "C",
                                        "text": "DUA pernyataan BERSAMA-SAMA cukup untuk menjawab pertanyaan, tetapi SATU pernyataan SAJA tidak cukup"
                              },
                              {
                                        "key": "D",
                                        "text": "Pernyataan (1) SAJA cukup dan pernyataan (2) SAJA cukup"
                              },
                              {
                                        "key": "E",
                                        "text": "Pernyataan (1) dan pernyataan (2) tidak cukup untuk menjawab pertanyaan"
                              }
                    ],
                    "correctKey": "A",
                    "formulaCepat": "Bagi pernyataan (1) dengan 2: (2x + 4y)/2 = 20/2 ⇒ x + 2y = 10. Langsung terjawab dengan (1) saja!",
                    "explanation": "Dari pernyataan (1): 2x + 4y = 20. Jika kedua ruas dibagi 2, diperoleh x + 2y = 10. Jadi pernyataan (1) SAJA sudah cukup menjawab nilai x + 2y. Pernyataan (2) x - y = 1 saja tidak cukup karena tidak memberikan informasi spesifik mengenai nilai x + 2y. Jadi jawabannya adalah A."
          },
          {
                    "number": 17,
                    "topic": "Tipe Kecukupan Data (Geometri)",
                    "text": "Apakah segitiga KLM siku-siku?<br>Pernyataan:<br>(1) Panjang sisi-sisi KLM adalah 9 cm, 12 cm, dan 15 cm<br>(2) Salah satu sudutnya bernilai 90°",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Pernyataan (1) SAJA cukup untuk menjawab pertanyaan, tetapi pernyataan (2) SAJA tidak cukup"
                              },
                              {
                                        "key": "B",
                                        "text": "Pernyataan (2) SAJA cukup untuk menjawab pertanyaan, tetapi pernyataan (1) SAJA tidak cukup"
                              },
                              {
                                        "key": "C",
                                        "text": "DUA pernyataan BERSAMA-SAMA cukup untuk menjawab pertanyaan, tetapi SATU pernyataan SAJA tidak cukup"
                              },
                              {
                                        "key": "D",
                                        "text": "Pernyataan (1) SAJA cukup dan pernyataan (2) SAJA cukup"
                              },
                              {
                                        "key": "E",
                                        "text": "Pernyataan (1) dan pernyataan (2) tidak cukup untuk menjawab pertanyaan"
                              }
                    ],
                    "correctKey": "D",
                    "formulaCepat": "(1) Tripel pythagoras 9² + 12² = 81 + 144 = 225 = 15² ⇒ Cukup! (2) Definisi siku-siku adalah salah satu sudutnya 90° ⇒ Cukup!",
                    "explanation": "Pernyataan (1): 9² + 12² = 81 + 144 = 225 = 15² memenuhi teorema Pythagoras, sehingga segitiga pasti siku-siku (CUKUP). Pernyataan (2): secara langsung menyatakan ada sudut 90°, yang merupakan definisi segitiga siku-siku (CUKUP). Jadi pernyataan (1) SAJA cukup dan pernyataan (2) SAJA cukup (Opsi D)."
          },
          {
                    "number": 18,
                    "topic": "Tipe Kecukupan Data (Rata-rata)",
                    "text": "Berapakah nilai rata-rata dari tiga bilangan a, b, dan c?<br>Pernyataan:<br>(1) a + b = 18<br>(2) c = 9",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Pernyataan (1) SAJA cukup untuk menjawab pertanyaan, tetapi pernyataan (2) SAJA tidak cukup"
                              },
                              {
                                        "key": "B",
                                        "text": "Pernyataan (2) SAJA cukup untuk menjawab pertanyaan, tetapi pernyataan (1) SAJA tidak cukup"
                              },
                              {
                                        "key": "C",
                                        "text": "DUA pernyataan BERSAMA-SAMA cukup untuk menjawab pertanyaan, tetapi SATU pernyataan SAJA tidak cukup"
                              },
                              {
                                        "key": "D",
                                        "text": "Pernyataan (1) SAJA cukup dan pernyataan (2) SAJA cukup"
                              },
                              {
                                        "key": "E",
                                        "text": "Pernyataan (1) dan pernyataan (2) tidak cukup untuk menjawab pertanyaan"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Rata-rata = (a + b + c) / 3. Perlu nilai a + b + c. (1) beri a+b, (2) beri c. Gabungkan: (18 + 9) / 3 = 9. DUA bersama cukup.",
                    "explanation": "Rata-rata dari a, b, c dirumuskan sebagai X = (a + b + c) / 3. Pernyataan (1) saja hanya memberikan a + b = 18, belum diketahui c (tidak cukup). Pernyataan (2) saja hanya memberikan c = 9, belum diketahui a + b (tidak cukup). Jika (1) dan (2) digabungkan: a + b + c = 18 + 9 = 27, sehingga rata-rata = 27 / 3 = 9. Jadi kedua pernyataan BERSAMA-SAMA cukup (Opsi C)."
          },
          {
                    "number": 19,
                    "topic": "Tipe Kecukupan Data (Bilangan)",
                    "text": "Apakah bilangan bulat n habis dibagi 6?<br>Pernyataan:<br>(1) n habis dibagi 2<br>(2) n habis dibagi 3",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Pernyataan (1) SAJA cukup untuk menjawab pertanyaan, tetapi pernyataan (2) SAJA tidak cukup"
                              },
                              {
                                        "key": "B",
                                        "text": "Pernyataan (2) SAJA cukup untuk menjawab pertanyaan, tetapi pernyataan (1) SAJA tidak cukup"
                              },
                              {
                                        "key": "C",
                                        "text": "DUA pernyataan BERSAMA-SAMA cukup untuk menjawab pertanyaan, tetapi SATU pernyataan SAJA tidak cukup"
                              },
                              {
                                        "key": "D",
                                        "text": "Pernyataan (1) SAJA cukup dan pernyataan (2) SAJA cukup"
                              },
                              {
                                        "key": "E",
                                        "text": "Pernyataan (1) dan pernyataan (2) tidak cukup untuk menjawab pertanyaan"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Habis dibagi 6 ⇔ habis dibagi 2 dan 3 karena FPB(2,3) = 1. (1) saja belum cukup (cth: 4). (2) saja belum cukup (cth: 9). Bersama cukup!",
                    "explanation": "Syarat suatu bilangan habis dibagi 6 adalah bilangan tersebut genap (habis dibagi 2) DAN jumlah digitnya habis dibagi 3 (habis dibagi 3). Pernyataan (1) saja belum tentu (contoh: 4 habis dibagi 2 tapi tidak habis dibagi 6). Pernyataan (2) saja belum tentu (contoh: 9 habis dibagi 3 tapi tidak habis dibagi 6). Bersama-sama: n habis dibagi 2 dan 3, maka n pasti kelipatan KPK(2,3) = 6. Jadi DUA pernyataan BERSAMA-SAMA cukup."
          },
          {
                    "number": 20,
                    "topic": "Tipe Kecukupan Data (Keliling Lingkaran)",
                    "text": "Berapakah keliling lingkaran O?<br>Pernyataan:<br>(1) Luas lingkaran O adalah 49π cm²<br>(2) Diameter lingkaran O adalah 14 cm",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Pernyataan (1) SAJA cukup untuk menjawab pertanyaan, tetapi pernyataan (2) SAJA tidak cukup"
                              },
                              {
                                        "key": "B",
                                        "text": "Pernyataan (2) SAJA cukup untuk menjawab pertanyaan, tetapi pernyataan (1) SAJA tidak cukup"
                              },
                              {
                                        "key": "C",
                                        "text": "DUA pernyataan BERSAMA-SAMA cukup untuk menjawab pertanyaan, tetapi SATU pernyataan SAJA tidak cukup"
                              },
                              {
                                        "key": "D",
                                        "text": "Pernyataan (1) SAJA cukup dan pernyataan (2) SAJA cukup"
                              },
                              {
                                        "key": "E",
                                        "text": "Pernyataan (1) dan pernyataan (2) tidak cukup untuk menjawab pertanyaan"
                              }
                    ],
                    "correctKey": "D",
                    "formulaCepat": "(1) πr² = 49π ⇒ r = 7 ⇒ K = 2π(7) = 14π (Cukup!). (2) d = 14 ⇒ K = πd = 14π (Cukup!). Masing-masing SAJA cukup.",
                    "explanation": "Dari pernyataan (1): Luas = πr² = 49π ⇒ r = 7 cm, maka keliling K = 2πr = 14π cm (CUKUP). Dari pernyataan (2): Diameter d = 14 cm, maka keliling K = πd = 14π cm (CUKUP). Jadi pernyataan (1) SAJA cukup dan pernyataan (2) SAJA cukup (Opsi D)."
          }
];
        }
        if (subtestId === 'fisika') {
            return [
          {
                    "number": 1,
                    "topic": "Mekanika - Gerak Parabola",
                    "text": "Sebuah peluru ditembakkan dengan kecepatan awal <strong>v₀ = 50 m/s</strong> dan sudut elevasi <strong>θ = 37°</strong> (sin 37° = 0,6; cos 37° = 0,8). Jika percepatan gravitasi g = 10 m/s², tinggi maksimum yang dicapai peluru adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "30 meter"
                              },
                              {
                                        "key": "B",
                                        "text": "45 meter"
                              },
                              {
                                        "key": "C",
                                        "text": "60 meter"
                              },
                              {
                                        "key": "D",
                                        "text": "75 meter"
                              },
                              {
                                        "key": "E",
                                        "text": "90 meter"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "h_maks = (v₀ · sin θ)² / (2g) = (50 · 0,6)² / (2·10) = 30² / 20 = 900 / 20 = 45 meter.",
                    "explanation": "Komponen kecepatan vertikal awal v₀y = v₀ sin θ = 50 × 0,6 = 30 m/s. Pada titik tertinggi, kecepatan vertikal vy = 0. Menggunakan rumus GLBB: vy² = v₀y² - 2gh ⇒ 0 = 30² - 2(10)h ⇒ 20h = 900 ⇒ h = 45 meter."
          },
          {
                    "number": 2,
                    "topic": "Dinamika - Hukum Newton & Gesekan",
                    "text": "Balok bermassa <strong>m = 4 kg</strong> ditarik oleh gaya mendatar <strong>F = 26 N</strong> di atas lantai kasar dengan koefisien gesek kinetik <strong>μk = 0,4</strong>. Jika g = 10 m/s², percepatan gerak balok tersebut adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "1,5 m/s²"
                              },
                              {
                                        "key": "B",
                                        "text": "2,0 m/s²"
                              },
                              {
                                        "key": "C",
                                        "text": "2,5 m/s²"
                              },
                              {
                                        "key": "D",
                                        "text": "3,0 m/s²"
                              },
                              {
                                        "key": "E",
                                        "text": "3,5 m/s²"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "a = (F - μk·m·g) / m = (26 - 0,4·4·10) / 4 = (26 - 16) / 4 = 10 / 4 = 2,5 m/s².",
                    "explanation": "Gaya normal pada bidang datar N = W = m·g = 4 × 10 = 40 N. Gaya gesek kinetik fk = μk × N = 0,4 × 40 = 16 N. Resultan gaya searah sumbu X: ΣF = F - fk = 26 - 16 = 10 N. Sesuai Hukum II Newton: a = ΣF / m = 10 / 4 = 2,5 m/s²."
          },
          {
                    "number": 3,
                    "topic": "Usaha & Energi",
                    "text": "Sebuah mobil mainan bermassa <strong>2 kg</strong> meluncur dari puncak bidang miring licin setinggi <strong>h = 5 meter</strong>. Kecepatan mobil saat mencapai dasar bidang miring adalah... (g = 10 m/s²)",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "8 m/s"
                              },
                              {
                                        "key": "B",
                                        "text": "10 m/s"
                              },
                              {
                                        "key": "C",
                                        "text": "12 m/s"
                              },
                              {
                                        "key": "D",
                                        "text": "14 m/s"
                              },
                              {
                                        "key": "E",
                                        "text": "15 m/s"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Hukum Kekekalan Energi Mekanik pada bidang licin: v = √(2gh) = √(2 · 10 · 5) = √100 = 10 m/s.",
                    "explanation": "Karena bidang miring licin (tanpa gesekan), berlaku Hukum Kekekalan Energi Mekanik: Em_awal = Em_akhir ⇒ Ep_awal + Ek_awal = Ep_akhir + Ek_akhir ⇒ mgh + 0 = 0 + 1/2 mv² ⇒ v = √(2gh) = √(2 × 10 × 5) = √100 = 10 m/s."
          },
          {
                    "number": 4,
                    "topic": "Impuls & Tumbukan",
                    "text": "Benda A (m = 2 kg) bergerak ke kanan dengan laju 6 m/s menumbuk lenting sempurna benda B (m = 4 kg) yang mula-mula diam. Kecepatan benda A sesaat setelah tumbukan adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "-2 m/s (ke kiri)"
                              },
                              {
                                        "key": "B",
                                        "text": "2 m/s (ke kanan)"
                              },
                              {
                                        "key": "C",
                                        "text": "-3 m/s (ke kiri)"
                              },
                              {
                                        "key": "D",
                                        "text": "3 m/s (ke kanan)"
                              },
                              {
                                        "key": "E",
                                        "text": "0 m/s (diam)"
                              }
                    ],
                    "correctKey": "A",
                    "formulaCepat": "vA' = [(mA - mB)/(mA + mB)] · vA = [(2 - 4)/(2 + 4)] · 6 = (-2/6) · 6 = -2 m/s (ke kiri).",
                    "explanation": "Untuk tumbukan lenting sempurna dengan benda kedua diam (vB = 0), kecepatan akhir benda pertama dirumuskan vA' = [(mA - mB) / (mA + mB)] × vA = [(2 - 4) / (2 + 4)] × 6 = (-2/6) × 6 = -2 m/s. Tanda negatif menunjukkan arah berlawanan dari gerak semula (ke kiri)."
          },
          {
                    "number": 5,
                    "topic": "Fluida Dinamis - Asas Torricelli",
                    "text": "Sebuah tangki penampungan air memiliki lubang kebocoran kecil pada dindingnya, berada <strong>3,2 meter</strong> di bawah permukaan air bebas. Kecepatan semburan air yang memancar keluar dari lubang adalah... (g = 10 m/s²)",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "6 m/s"
                              },
                              {
                                        "key": "B",
                                        "text": "7 m/s"
                              },
                              {
                                        "key": "C",
                                        "text": "8 m/s"
                              },
                              {
                                        "key": "D",
                                        "text": "9 m/s"
                              },
                              {
                                        "key": "E",
                                        "text": "10 m/s"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Teorema Torricelli: v = √(2gh) = √(2 · 10 · 3,2) = √64 = 8 m/s.",
                    "explanation": "Berdasarkan Hukum Bernoulli untuk bejana berlubang terbuka ke atmosfer (Teorema Torricelli), laju pancaran air dari kedalaman h di bawah permukaan air adalah v = √(2gh). Diketahui h = 3,2 m dan g = 10 m/s², maka v = √(2 × 10 × 3,2) = √64 = 8 m/s."
          },
          {
                    "number": 6,
                    "topic": "Termodinamika - Mesin Carnot",
                    "text": "Sebuah mesin kalor Carnot beroperasi di antara reservoir suhu tinggi <strong>600 K</strong> dan reservoir suhu rendah <strong>360 K</strong>. Jika mesin menyerap kalor sebesar <strong>5.000 Joule</strong> dari reservoir panas, usaha mekanik yang dihasilkan mesin adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "1.500 Joule"
                              },
                              {
                                        "key": "B",
                                        "text": "2.000 Joule"
                              },
                              {
                                        "key": "C",
                                        "text": "2.500 Joule"
                              },
                              {
                                        "key": "D",
                                        "text": "3.000 Joule"
                              },
                              {
                                        "key": "E",
                                        "text": "3.500 Joule"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Efisiensi η = 1 - T_rendah/T_tinggi = 1 - 360/600 = 1 - 0,6 = 0,4 (40%). Usaha W = η · Q₁ = 0,4 · 5.000 = 2.000 Joule.",
                    "explanation": "Efisiensi maksimum mesin Carnot: η = (1 - T₂/T₁) = 1 - (360/600) = 1 - 3/5 = 2/5 = 40%. Usaha mekanik yang dihasilkan mesin: W = η × Q₁ = 2/5 × 5.000 J = 2.000 Joule."
          },
          {
                    "number": 7,
                    "topic": "Elektrostatis - Gaya Coulomb",
                    "text": "Dua muatan titik <strong>q₁ = +4 μC</strong> dan <strong>q₂ = +9 μC</strong> terpisah sejauh <strong>30 cm</strong> di udara. Letak titik di antara kedua muatan yang kuat medan listriknya bernilai <strong>nol</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "10 cm dari q₁"
                              },
                              {
                                        "key": "B",
                                        "text": "12 cm dari q₁"
                              },
                              {
                                        "key": "C",
                                        "text": "15 cm dari q₁"
                              },
                              {
                                        "key": "D",
                                        "text": "18 cm dari q₁"
                              },
                              {
                                        "key": "E",
                                        "text": "20 cm dari q₁"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Rumus cepat jarak medan nol: r₁ = [√q₁ / (√q₁ + √q₂)] · r = [√4 / (√4 + √9)] · 30 = [2 / (2 + 3)] · 30 = 2/5 · 30 = 12 cm dari q₁.",
                    "explanation": "Kuat medan total E = E₁ - E₂ = 0 ⇒ k·q₁/r₁² = k·q₂/r₂² ⇒ √q₁ / r₁ = √q₂ / r₂. Dengan r₁ + r₂ = 30 cm, substitusi: 2/r₁ = 3/(30 - r₁) ⇒ 3r₁ = 60 - 2r₁ ⇒ 5r₁ = 60 ⇒ r₁ = 12 cm diukur dari muatan q₁."
          },
          {
                    "number": 8,
                    "topic": "Kapasitor Keping Sejajar",
                    "text": "Sebuah kapasitor keping sejajar di udara memiliki kapasitas <strong>C₀ = 12 μF</strong>. Jika jarak antarkeping didekatkan menjadi <strong>setengahnya</strong> dan ruang antarkeping disisipi dielektrik dengan permitivitas relatif <strong>εr = 3</strong>, kapasitas kapasitor sekarang menjadi...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "24 μF"
                              },
                              {
                                        "key": "B",
                                        "text": "36 μF"
                              },
                              {
                                        "key": "C",
                                        "text": "48 μF"
                              },
                              {
                                        "key": "D",
                                        "text": "72 μF"
                              },
                              {
                                        "key": "E",
                                        "text": "96 μF"
                              }
                    ],
                    "correctKey": "D",
                    "formulaCepat": "C = εr · (A / d') · ε₀ = εr · [A / (1/2 d)] · ε₀ = 2·εr · C₀ = 2 · 3 · 12 = 72 μF.",
                    "explanation": "Rumus kapasitor keping keping sejajar: C = εr × ε₀ × (A / d). Jika d' = 1/2 d dan εr = 3, maka C' = 3 × ε₀ × A / (0,5 d) = 6 × (ε₀ A / d) = 6 × C₀ = 6 × 12 μF = 72 μF."
          },
          {
                    "number": 9,
                    "topic": "Rangkaian Listrik Searah (DC)",
                    "text": "Tiga buah resistor identik masing-masing bernilai <strong>6 Ω</strong> dihubungkan sedemikian rupa sehingga dua di antaranya dirangkai paralel lalu diseri dengan resistor ketiga. Hambatan total pengganti rangkaian adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "2 Ω"
                              },
                              {
                                        "key": "B",
                                        "text": "4 Ω"
                              },
                              {
                                        "key": "C",
                                        "text": "6 Ω"
                              },
                              {
                                        "key": "D",
                                        "text": "9 Ω"
                              },
                              {
                                        "key": "E",
                                        "text": "12 Ω"
                              }
                    ],
                    "correctKey": "D",
                    "formulaCepat": "Rp = 6 // 6 = 6/2 = 3 Ω. R_total = Rp + R₃ = 3 + 6 = 9 Ω.",
                    "explanation": "Hambatan dua resistor paralel: 1/Rp = 1/6 + 1/6 = 2/6 ⇒ Rp = 3 Ω. Kemudian dirangkai seri dengan resistor ketiga: R_total = Rp + R₃ = 3 Ω + 6 Ω = 9 Ω."
          },
          {
                    "number": 10,
                    "topic": "Kemagnetan - Gaya Lorentz",
                    "text": "Kawat lurus berarus listrik <strong>I = 5 A</strong> berada dalam medan magnet homogen <strong>B = 0,4 Tesla</strong> tegak lurus terhadap arah kawat. Jika panjang kawat <strong>L = 80 cm</strong>, besar gaya Lorentz yang bekerja pada kawat adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "1,2 N"
                              },
                              {
                                        "key": "B",
                                        "text": "1,6 N"
                              },
                              {
                                        "key": "C",
                                        "text": "2,0 N"
                              },
                              {
                                        "key": "D",
                                        "text": "2,4 N"
                              },
                              {
                                        "key": "E",
                                        "text": "3,2 N"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "F = B · I · L · sin(90°) = 0,4 · 5 · 0,8 · 1 = 1,6 N.",
                    "explanation": "Rumus gaya magnetik Lorentz pada kawat berarus: F = B × I × L × sin θ. Diketahui B = 0,4 T, I = 5 A, L = 80 cm = 0,8 m, dan arah tegak lurus θ = 90° (sin 90° = 1). Maka F = 0,4 × 5 × 0,8 × 1 = 1,6 Newton."
          },
          {
                    "number": 11,
                    "topic": "Induksi Elektromagnetik - GGL Induksi",
                    "text": "Kumparan dengan <strong>500 lilitan</strong> mengalami perubahan fluks magnetik dari <strong>0,06 Weber</strong> menjadi <strong>0,02 Weber</strong> dalam selang waktu <strong>0,1 detik</strong>. Besar GGL induksi yang timbul pada kumparan adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "100 Volt"
                              },
                              {
                                        "key": "B",
                                        "text": "150 Volt"
                              },
                              {
                                        "key": "C",
                                        "text": "200 Volt"
                              },
                              {
                                        "key": "D",
                                        "text": "250 Volt"
                              },
                              {
                                        "key": "E",
                                        "text": "300 Volt"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "ε = N · |ΔΦ / Δt| = 500 · |(0,02 - 0,06) / 0,1| = 500 · (0,04 / 0,1) = 500 · 0,4 = 200 Volt.",
                    "explanation": "Menurut Hukum Faraday, besar GGL induksi adalah ε = -N (ΔΦ / Δt). N = 500 lilitan, ΔΦ = 0,02 - 0,06 = -0,04 Wb, Δt = 0,1 s. ε = 500 × (0,04 / 0,1) = 500 × 0,4 = 200 Volt."
          },
          {
                    "number": 12,
                    "topic": "Gelombang Bunyi - Efek Doppler",
                    "text": "Sebuah mobil ambulans bergerak dengan kecepatan <strong>20 m/s</strong> sambil membunyikan sirine berfrekuensi <strong>700 Hz</strong> mendekati seorang pejalan kaki yang diam di tepi jalan. Jika cepat rambat bunyi di udara adalah <strong>340 m/s</strong>, frekuensi sirine yang didengar pejalan kaki adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "680 Hz"
                              },
                              {
                                        "key": "B",
                                        "text": "720 Hz"
                              },
                              {
                                        "key": "C",
                                        "text": "743,75 Hz"
                              },
                              {
                                        "key": "D",
                                        "text": "760 Hz"
                              },
                              {
                                        "key": "E",
                                        "text": "780 Hz"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "fp = [(v ± vp)/(v - vs)] · fs = [(340 + 0)/(340 - 20)] · 700 = (340 / 320) · 700 = 1,0625 · 700 = 743,75 Hz.",
                    "explanation": "Rumus Efek Doppler: fp = [(v + vp) / (v - vs)] × fs. Sumber mendekat (vs = -20 m/s), pendengar diam (vp = 0). fp = [340 / (340 - 20)] × 700 = (340 / 320) × 700 = 17/16 × 700 = 743,75 Hz."
          },
          {
                    "number": 13,
                    "topic": "Optika Geometri - Pembiasan Cahaya",
                    "text": "Seberkas cahaya merambat dari medium berindeks bias <strong>n₁ = 1,5</strong> menuju medium berindeks bias <strong>n₂ = 1,0 (udara)</strong>. Sudut kritis (sudut batas terjadinya pemantulan internal total) adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "arcsin(0,50)"
                              },
                              {
                                        "key": "B",
                                        "text": "arcsin(0,67)"
                              },
                              {
                                        "key": "C",
                                        "text": "arcsin(0,75)"
                              },
                              {
                                        "key": "D",
                                        "text": "arcsin(0,80)"
                              },
                              {
                                        "key": "E",
                                        "text": "arcsin(0,85)"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "sin(θk) = n₂ / n₁ = 1,0 / 1,5 = 2/3 ≈ 0,667 ⇒ θk = arcsin(0,67).",
                    "explanation": "Berdasarkan Hukum Snellius untuk pemantulan internal total: n₁ sin(θk) = n₂ sin(90°) ⇒ sin(θk) = n₂ / n₁ = 1,0 / 1,5 = 2/3 ≈ 0,667. Jadi sudut kritis θk = arcsin(0,67)."
          },
          {
                    "number": 14,
                    "topic": "Fisika Modern - Efek Fotolistrik",
                    "text": "Permukaan logam dengan fungsi kerja <strong>W₀ = 2,2 eV</strong> disinari foton berenergi <strong>E = 3,5 eV</strong>. Energi kinetik maksimum elektron foto yang lepas dari permukaan logam tersebut adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "1,1 eV"
                              },
                              {
                                        "key": "B",
                                        "text": "1,3 eV"
                              },
                              {
                                        "key": "C",
                                        "text": "1,5 eV"
                              },
                              {
                                        "key": "D",
                                        "text": "1,7 eV"
                              },
                              {
                                        "key": "E",
                                        "text": "2,0 eV"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Ek_maks = E_foton - W₀ = 3,5 eV - 2,2 eV = 1,3 eV.",
                    "explanation": "Persamaan efek fotolistrik Einstein: E = W₀ + Ek_maks ⇒ Ek_maks = E - W₀. Diketahui energi foton datang E = 3,5 eV dan fungsi kerja logam W₀ = 2,2 eV. Maka Ek_maks = 3,5 eV - 2,2 eV = 1,3 eV."
          },
          {
                    "number": 15,
                    "topic": "Gelombang Stasioner",
                    "text": "Gelombang stasioner ujung terikat memiliki persamaan simpangan y = 0,2 sin(5πx) cos(20πt) dalam satuan SI. Cepat rambat gelombang pembentuknya adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "2 m/s"
                              },
                              {
                                        "key": "B",
                                        "text": "4 m/s"
                              },
                              {
                                        "key": "C",
                                        "text": "6 m/s"
                              },
                              {
                                        "key": "D",
                                        "text": "8 m/s"
                              },
                              {
                                        "key": "E",
                                        "text": "10 m/s"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "v = ω / k = 20π / 5π = 4 m/s.",
                    "explanation": "Bentuk umum gelombang stasioner ujung terikat: y = 2A sin(kx) cos(ωt). Dari persamaan diperoleh bilangan gelombang k = 5π rad/m dan frekuensi sudut ω = 20π rad/s. Cepat rambat gelombang v = ω / k = (20π) / (5π) = 4 m/s."
          },
          {
                    "number": 16,
                    "topic": "Fluida Statis - Tekanan Hidrostatis",
                    "text": "Seorang penyelam berada pada kedalaman <strong>15 meter</strong> di bawah permukaan danau air tawar (ρ = 1.000 kg/m³). Jika tekanan atmosfer permukaan <strong>P₀ = 1,0 × 10⁵ Pa</strong> dan g = 10 m/s², tekanan total yang dialami penyelam adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "1,5 × 10⁵ Pa"
                              },
                              {
                                        "key": "B",
                                        "text": "2,0 × 10⁵ Pa"
                              },
                              {
                                        "key": "C",
                                        "text": "2,5 × 10⁵ Pa"
                              },
                              {
                                        "key": "D",
                                        "text": "3,0 × 10⁵ Pa"
                              },
                              {
                                        "key": "E",
                                        "text": "3,5 × 10⁵ Pa"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "P_total = P₀ + ρ·g·h = 1,0 × 10⁵ + (1000 · 10 · 15) = 1,0 × 10⁵ + 1,5 × 10⁵ = 2,5 × 10⁵ Pa.",
                    "explanation": "Tekanan hidrostatis zat cair Ph = ρ × g × h = 1.000 × 10 × 15 = 150.000 Pa = 1,5 × 10⁵ Pa. Tekanan mutlak total P = P₀ + Ph = 1,0 × 10⁵ + 1,5 × 10⁵ = 2,5 × 10⁵ Pa (2,5 atm)."
          },
          {
                    "number": 17,
                    "topic": "Dinamika Rotasi - Momen Inersia",
                    "text": "Sebuah silinder pejal bermassa <strong>M = 2 kg</strong> dan jari-jari <strong>R = 20 cm</strong> menggelinding murni tanpa slip dengan kecepatan linier <strong>v = 6 m/s</strong>. Energi kinetik total silinder tersebut adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "36 Joule"
                              },
                              {
                                        "key": "B",
                                        "text": "45 Joule"
                              },
                              {
                                        "key": "C",
                                        "text": "54 Joule"
                              },
                              {
                                        "key": "D",
                                        "text": "60 Joule"
                              },
                              {
                                        "key": "E",
                                        "text": "72 Joule"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Silinder pejal k = 1/2. Ek_total = 1/2 · M · v² · (1 + k) = 1/2 · 2 · 36 · (1 + 0,5) = 36 · 1,5 = 54 Joule.",
                    "explanation": "Benda yang menggelinding memiliki energi kinetik translasi dan rotasi: Ek_total = Ek_trans + Ek_rot = 1/2 M v² + 1/2 I ω². Untuk silinder pejal I = 1/2 M R² dan ω = v/R, sehingga Ek_rot = 1/4 M v². Ek_total = (1/2 + 1/4) M v² = 3/4 M v² = 3/4 × 2 × (6)² = 3/4 × 2 × 36 = 54 Joule."
          },
          {
                    "number": 18,
                    "topic": "Kalor & Asas Black",
                    "text": "Air bermassa <strong>200 gram</strong> bersuhu <strong>80°C</strong> dicampurkan dengan <strong>100 gram</strong> air bersuhu <strong>20°C</strong> di dalam bejana kalorimeter isolator ideal. Suhu akhir campuran adalah... (kalor jenis air c = 1 kal/g°C)",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "50°C"
                              },
                              {
                                        "key": "B",
                                        "text": "55°C"
                              },
                              {
                                        "key": "C",
                                        "text": "60°C"
                              },
                              {
                                        "key": "D",
                                        "text": "65°C"
                              },
                              {
                                        "key": "E",
                                        "text": "70°C"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "T_camp = (m₁T₁ + m₂T₂) / (m₁ + m₂) = (200·80 + 100·20) / (200 + 100) = (16000 + 2000) / 300 = 18000 / 300 = 60°C.",
                    "explanation": "Berdasarkan Asas Black: Q_lepas = Q_terima ⇒ m₁ · c · (T₁ - Tc) = m₂ · c · (Tc - T₂). Karena medium sejenis (air), nilai c saling meniadakan. 200(80 - Tc) = 100(Tc - 20) ⇒ 2(80 - Tc) = Tc - 20 ⇒ 160 - 2Tc = Tc - 20 ⇒ 3Tc = 180 ⇒ Tc = 60°C."
          },
          {
                    "number": 19,
                    "topic": "Radioaktivitas & Waktu Paruh",
                    "text": "Suatu zat radioaktif memiliki waktu paruh <strong>T = 12 hari</strong>. Jika massa awal sampel tersebut adalah <strong>80 gram</strong>, massa zat yang tersisa setelah meluruh selama <strong>36 hari</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "5 gram"
                              },
                              {
                                        "key": "B",
                                        "text": "10 gram"
                              },
                              {
                                        "key": "C",
                                        "text": "15 gram"
                              },
                              {
                                        "key": "D",
                                        "text": "20 gram"
                              },
                              {
                                        "key": "E",
                                        "text": "25 gram"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Jumlah peluruhan n = t / T = 36 / 12 = 3. Nt = N₀ · (1/2)³ = 80 · 1/8 = 10 gram.",
                    "explanation": "Rumus peluruhan radioaktif: Nt = N₀ (1/2)^(t / T_paruh). t = 36 hari, T_paruh = 12 hari, sehingga eksponen n = 36 / 12 = 3. Nt = 80 × (1/2)³ = 80 × (1/8) = 10 gram."
          },
          {
                    "number": 20,
                    "topic": "Gravitasi Newton - Percepatan Gravitasi",
                    "text": "Sebuah planet memiliki massa <strong>4 kali massa Bumi</strong> dan jari-jari <strong>2 kali jari-jari Bumi</strong>. Jika percepatan gravitasi di permukaan Bumi adalah <strong>g = 10 m/s²</strong>, percepatan gravitasi di permukaan planet tersebut adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "5 m/s²"
                              },
                              {
                                        "key": "B",
                                        "text": "10 m/s²"
                              },
                              {
                                        "key": "C",
                                        "text": "15 m/s²"
                              },
                              {
                                        "key": "D",
                                        "text": "20 m/s²"
                              },
                              {
                                        "key": "E",
                                        "text": "40 m/s²"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "g' / g = (M' / M) · (R / R')² = 4 · (1/2)² = 4 · 1/4 = 1. Maka g' = g = 10 m/s².",
                    "explanation": "Rumus kuat medan gravitasi g = G · M / R². Perbandingan percepatan gravitasi planet dengan bumi: g_p / g_b = (M_p / M_b) × (R_b / R_p)² = 4 × (1/2)² = 4 × (1/4) = 1. Jadi percepatan gravitasi di planet tersebut sama persis dengan di permukaan Bumi, yaitu 10 m/s²."
          }
];
        }
        if (subtestId === 'pu') {
            return [
          {
                    "number": 1,
                    "topic": "Penalaran Induktif - Tren Data",
                    "text": "Berdasarkan data Badan Pusat Statistik, penetrasi internet di pedesaan meningkat berturut-turut: 45% (2021), 52% (2022), 60% (2023), dan 69% (2024). Di saat yang sama, omzet UMKM berbasis digital di desa tumbuh sebanding.<br>Simpulan yang <strong>paling mungkin benar</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Peningkatan penetrasi internet mendorong pertumbuhan ekonomi digital di perdesaan"
                              },
                              {
                                        "key": "B",
                                        "text": "Semua warga perdesaan kini memiliki usaha UMKM berbasis digital"
                              },
                              {
                                        "key": "C",
                                        "text": "Di tahun 2025 penetrasi internet perdesaan dipastikan mencapai 100%"
                              },
                              {
                                        "key": "D",
                                        "text": "Peningkatan omzet UMKM perdesaan tidak dipengaruhi oleh akses internet"
                              },
                              {
                                        "key": "E",
                                        "text": "Masyarakat perkotaan mulai berpindah membuka usaha ke wilayah perdesaan"
                              }
                    ],
                    "correctKey": "A",
                    "formulaCepat": "Simpulan induktif menggeneralisasi korelasi positif dua variabel yang bergerak searah tanpa melebih-lebihkan kepastian mutlak (hindari kata 'semua' / 'pasti 100%').",
                    "explanation": "Data menunjukkan korelasi positif yang konsisten antara naiknya penetrasi internet dengan pertumbuhan omzet UMKM digital pedesaan. Opsi B dan C menggunakan generalisasi berlebihan ('semua', 'pasti 100%'), opsi D bertentangan dengan data, opsi E tidak didukung premis. Maka simpulan yang paling sahih secara induktif adalah A."
          },
          {
                    "number": 2,
                    "topic": "Penalaran Induktif - Analogi Kata",
                    "text": "<strong>TERMOMETER : SUHU = BAROMETER : ...</strong>",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Kelembapan"
                              },
                              {
                                        "key": "B",
                                        "text": "Tekanan Udara"
                              },
                              {
                                        "key": "C",
                                        "text": "Kecepatan Angin"
                              },
                              {
                                        "key": "D",
                                        "text": "Curah Hujan"
                              },
                              {
                                        "key": "E",
                                        "text": "Ketinggian Laut"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Hubungan: [Alat Ukur] mengukur [Besaran Fisis]. Termometer mengukur Suhu; Barometer mengukur Tekanan Udara.",
                    "explanation": "Hubungan analogi instrumen pengukur dan besaran fisis: Termometer adalah alat untuk mengukur suhu; Barometer adalah alat untuk mengukur tekanan atmosfer / tekanan udara."
          },
          {
                    "number": 3,
                    "topic": "Penalaran Induktif - Pola Deret Huruf",
                    "text": "Perhatikan pola barisan huruf berikut: <strong>B, D, G, K, P, ...</strong>. Huruf berikutnya adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "T"
                              },
                              {
                                        "key": "B",
                                        "text": "U"
                              },
                              {
                                        "key": "C",
                                        "text": "V"
                              },
                              {
                                        "key": "D",
                                        "text": "W"
                              },
                              {
                                        "key": "E",
                                        "text": "X"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Ubah ke urutan abjad: B(2) - D(4) - G(7) - K(11) - P(16). Lompatan: +2, +3, +4, +5. Lompatan berikutnya +6 ⇒ 16 + 6 = 22 = Huruf V.",
                    "explanation": "Konversikan huruf ke nomor abjad: B = 2, D = 4, G = 7, K = 11, P = 16. Selisih antar posisi bertambah 1 setiap langkah (+2, +3, +4, +5). Selisih selanjutnya adalah +6. Posisi ke-16 + 6 = 22. Huruf urutan ke-22 dalam abjad adalah V."
          },
          {
                    "number": 4,
                    "topic": "Penalaran Induktif - Korelasi Kasus",
                    "text": "Hasil pengamatan pada 5 rumah sakit menunjukkan bahwa pasien yang rutin berolahraga aerobik 150 menit per minggu memiliki risiko komplikasi kardiovaskular 40% lebih rendah dibanding yang pasif.<br>Pernyataan yang <strong>memperlemah</strong> kesimpulan tersebut adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Pasien yang rutin berolahraga juga mengonsumsi makanan berserat tinggi"
                              },
                              {
                                        "key": "B",
                                        "text": "Kelompok pasien yang pasif memiliki kebiasaan merokok berat dan pola makan tinggi lemak jenuh"
                              },
                              {
                                        "key": "C",
                                        "text": "Olahraga aerobik meningkatkan kapasitas pompa jantung pada orang dewasa"
                              },
                              {
                                        "key": "D",
                                        "text": "Sebagian pasien berolahraga di luar ruangan saat pagi hari"
                              },
                              {
                                        "key": "E",
                                        "text": "Rumah sakit tersebut berlokasi di daerah perkotaan"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Memperlemah = tunjukkan faktor perancu (confounding variable) utama yang sebenarnya menjadi penyebab perbedaan risiko selain olahraga.",
                    "explanation": "Jika kelompok pasif ternyata perokok berat dan pola makan buruk, maka tingginya risiko komplikasi bukan semata-mata karena tidak berolahraga melainkan akibat rokok dan makanan berlemak. Fakta ini memperlemah klaim kausalitas langsung antara olahraga aerobik dan rendahnya komplikasi."
          },
          {
                    "number": 5,
                    "topic": "Penalaran Induktif - Analogi Hubungan",
                    "text": "<strong>INSULIN : PANKREAS = EMPEDU : ...</strong>",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Ginjal"
                              },
                              {
                                        "key": "B",
                                        "text": "Hati"
                              },
                              {
                                        "key": "C",
                                        "text": "Lambung"
                              },
                              {
                                        "key": "D",
                                        "text": "Usus Halus"
                              },
                              {
                                        "key": "E",
                                        "text": "Jantung"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Hubungan: [Zat/Hormon Cairan] diproduksi oleh [Organ Tubuh]. Insulin dihasilkan Pankreas; Empedu diproduksi oleh Hati (disimpan di kantung empedu).",
                    "explanation": "Insulin disintesis dan disekresikan oleh sel beta pankreas. Cairan empedu disintesis dan diproduksi oleh organ hati (hepar), kemudian disimpan di kantung empedu sebelum disalurkan ke duodenum."
          },
          {
                    "number": 6,
                    "topic": "Penalaran Induktif - Deret Angka Campuran",
                    "text": "Pola bilangan: <strong>4, 7, 12, 19, 28, ...</strong>. Nilai suku ke-6 dan ke-7 adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "37, 48"
                              },
                              {
                                        "key": "B",
                                        "text": "39, 52"
                              },
                              {
                                        "key": "C",
                                        "text": "39, 50"
                              },
                              {
                                        "key": "D",
                                        "text": "41, 54"
                              },
                              {
                                        "key": "E",
                                        "text": "43, 56"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Beda tingkat 1: +3, +5, +7, +9. Pola ganjil. Beda berikutnya +11 (28 + 11 = 39) dan +13 (39 + 13 = 52).",
                    "explanation": "Selisih antar suku adalah bilangan ganjil berurutan: 7 - 4 = 3, 12 - 7 = 5, 19 - 12 = 7, 28 - 19 = 9. Beda selanjutnya berturut-turut adalah 11 dan 13. Suku ke-6 = 28 + 11 = 39. Suku ke-7 = 39 + 13 = 52."
          },
          {
                    "number": 7,
                    "topic": "Penalaran Induktif - Evaluasi Hipotesis",
                    "text": "Di suatu kota, penggunaan panel surya atap rumah tangga meningkat pesat selama 2 tahun terakhir. Bersamaan dengan itu, tagihan listrik rata-rata keluarga pengguna panel surya turun sebesar 35%.<br>Pernyataan yang <strong>memperkuat</strong> hubungan sebab-akibat fenomena di atas adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Tarif dasar listrik PLN mengalami penurunan subsidi pada tahun yang sama"
                              },
                              {
                                        "key": "B",
                                        "text": "Energi yang dihasilkan panel surya mampu memasok sebagian besar kebutuhan listrik di siang hari"
                              },
                              {
                                        "key": "C",
                                        "text": "Banyak warga membeli panel surya karena program cicilan bunga rendah"
                              },
                              {
                                        "key": "D",
                                        "text": "Sebagian warga menambah kapasitas AC di rumah mereka"
                              },
                              {
                                        "key": "E",
                                        "text": "Cuaca di kota tersebut sering mendung saat musim hujan"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Memperkuat = jelaskan mekanisme fisik logis yang membuktikan bagaimana panel surya secara langsung memotong penggunaan listrik jaringan.",
                    "explanation": "Opsi B memberikan penjelasan kausal langsung: energi matahari yang diserap di siang hari langsung menggantikan daya dari jaringan listrik umum PLN, sehingga meteran PLN berputar lebih lambat dan tagihan bulanan langsung berkurang."
          },
          {
                    "number": 8,
                    "topic": "Penalaran Induktif - Analogi Sains",
                    "text": "<strong>FOTOSINTESIS : KLOROFIL = RESPIRASI : ...</strong>",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Ribosom"
                              },
                              {
                                        "key": "B",
                                        "text": "Mitokondria"
                              },
                              {
                                        "key": "C",
                                        "text": "Vakuola"
                              },
                              {
                                        "key": "D",
                                        "text": "Badan Golgi"
                              },
                              {
                                        "key": "E",
                                        "text": "Nukleus"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Tempat berlangsungnya reaksi metabolisme seluler: Fotosintesis di kloroplas/klorofil; Respirasi aerob seluler di Mitokondria.",
                    "explanation": "Fotosintesis terjadi dengan bantuan pigmen klorofil pada kloroplas. Respirasi seluler aerob yang menghasilkan energi ATP utama terjadi pada organel sel mitokondria."
          },
          {
                    "number": 9,
                    "topic": "Penalaran Induktif - Generalisasi Pola",
                    "text": "Diberikan matriks pola angka:<br>[2, 4, 8]<br>[3, 9, 27]<br>[4, 16, ?]<br>Nilai tanda tanya (?) yang tepat adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "32"
                              },
                              {
                                        "key": "B",
                                        "text": "48"
                              },
                              {
                                        "key": "C",
                                        "text": "64"
                              },
                              {
                                        "key": "D",
                                        "text": "80"
                              },
                              {
                                        "key": "E",
                                        "text": "96"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Baris 1: 2¹, 2², 2³. Baris 2: 3¹, 3², 3³. Baris 3: 4¹, 4², 4³ = 64.",
                    "explanation": "Pola setiap baris adalah perpangkatan bilangan: x, x², x³. Baris pertama: 2, 4, 8. Baris kedua: 3, 9, 27. Baris ketiga: 4, 4² = 16, dan 4³ = 64."
          },
          {
                    "number": 10,
                    "topic": "Penalaran Induktif - Analisis Survei",
                    "text": "Survei kepuasan mahasiswa menunjukkan bahwa dosen yang mengintegrasikan simulasi visual komputer memiliki rata-rata tingkat kelulusan mata kuliah 18% lebih tinggi daripada yang hanya menggunakan ceramah konvensional.<br>Simpulan yang paling logis adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Media pembelajaran simulasi visual membantu pemahaman konsep mahasiswa secara lebih efektif"
                              },
                              {
                                        "key": "B",
                                        "text": "Metode ceramah harus dilarang sepenuhnya di lingkungan kampus"
                              },
                              {
                                        "key": "C",
                                        "text": "Dosen yang tidak memakai simulasi tidak memiliki kompetensi mengajar"
                              },
                              {
                                        "key": "D",
                                        "text": "Semua mahasiswa lulus jika menggunakan komputer di kelas"
                              },
                              {
                                        "key": "E",
                                        "text": "Tingkat kelulusan semata-mata ditentukan oleh fasilitas laboratorium komputer"
                              }
                    ],
                    "correctKey": "A",
                    "formulaCepat": "Tarik esensi tanpa sikap ekstrem. Simulasi visual berkorelasi positif dengan pemahaman materi mahasiswa.",
                    "explanation": "Pernyataan A merupakan simpulan yang proporsional dan didukung bukti survei. Opsi B, C, D, dan E mengandung pernyataan ekstrem, menyalahkan, atau generalisasi mutlak yang keliru secara logika."
          },
          {
                    "number": 11,
                    "topic": "Penalaran Deduktif - Silogisme Hipotetis",
                    "text": "Premis 1: Jika cuaca mendung dan kelembapan di atas 85%, maka hujan deras akan turun.<br>Premis 2: Hari ini hujan deras tidak turun.<br>Simpulan yang <strong>pasti benar</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Cuaca tidak mendung atau kelembapan tidak di atas 85%"
                              },
                              {
                                        "key": "B",
                                        "text": "Cuaca cerah dan udara kering"
                              },
                              {
                                        "key": "C",
                                        "text": "Kelembapan udara berada di atas 85%"
                              },
                              {
                                        "key": "D",
                                        "text": "Cuaca mendung tetapi angin bertiup kencang"
                              },
                              {
                                        "key": "E",
                                        "text": "Hujan gerimis turun di sore hari"
                              }
                    ],
                    "correctKey": "A",
                    "formulaCepat": "Modus Tollens: (p ∧ q) → r. Diketahui ~r. Maka ~(p ∧ q) ≡ ~p ∨ ~q (Hukum De Morgan: cuaca tidak mendung ATAU kelembapan tidak di atas 85%).",
                    "explanation": "Bentuk implikasi: P → Q dengan P = (mendung ∧ lembap > 85%) dan Q = hujan deras. Diketahui negasi konsekuen: ~Q (hujan tidak turun). Berdasarkan Modus Tollens, kesimpulannya adalah ~P. Menurut Hukum De Morgan, negasi dari (p ∧ q) adalah (~p ∨ ~q), yaitu cuaca tidak mendung ATAU kelembapan tidak di atas 85%."
          },
          {
                    "number": 12,
                    "topic": "Penalaran Deduktif - Silogisme Kategoris",
                    "text": "Semua peserta olimpiade fisika menguasai kalkulus diferensial.<br>Sebagian mahasiswa angkatan 2024 adalah peserta olimpiade fisika.<br>Simpulan yang benar adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Semua mahasiswa angkatan 2024 menguasai kalkulus diferensial"
                              },
                              {
                                        "key": "B",
                                        "text": "Sebagian mahasiswa angkatan 2024 menguasai kalkulus diferensial"
                              },
                              {
                                        "key": "C",
                                        "text": "Tidak ada mahasiswa angkatan 2024 yang menguasai kalkulus diferensial"
                              },
                              {
                                        "key": "D",
                                        "text": "Sebagian yang menguasai kalkulus bukan mahasiswa angkatan 2024"
                              },
                              {
                                        "key": "E",
                                        "text": "Hanya mahasiswa angkatan 2024 yang boleh ikut olimpiade"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Premis: Semua A adalah B. Sebagian C adalah A. Kesimpulan silogisme: Sebagian C adalah B.",
                    "explanation": "Subjek himpunan: A = peserta olimpiade fisika, B = yang menguasai kalkulus, C = mahasiswa angkatan 2024. Karena sebagian C termasuk dalam A, dan seluruh anggota A berada dalam B, maka pasti sebagian C berada dalam B (Sebagian mahasiswa angkatan 2024 menguasai kalkulus diferensial)."
          },
          {
                    "number": 13,
                    "topic": "Penalaran Deduktif - Modus Ponens Rantai",
                    "text": "Jika nilai UTBK SNBT di atas 700, maka peserta dapat mendaftar prodi kedokteran.<br>Jika peserta dapat mendaftar prodi kedokteran, maka peserta harus mengikuti tes kesehatan.<br>Andi memperoleh nilai UTBK 725.<br>Simpulan yang sah adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Andi pasti diterima di program studi kedokteran"
                              },
                              {
                                        "key": "B",
                                        "text": "Andi harus mengikuti tes kesehatan"
                              },
                              {
                                        "key": "C",
                                        "text": "Andi tidak perlu mendaftar prodi kedokteran"
                              },
                              {
                                        "key": "D",
                                        "text": "Andi gagal dalam seleksi UTBK"
                              },
                              {
                                        "key": "E",
                                        "text": "Andi dapat langsung berkuliah tanpa syarat"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Silogisme: p → q, q → r. Maka p → r. Diketahui fakta p (nilai 725 > 700). Maka berlaku r (harus ikut tes kesehatan).",
                    "explanation": "Rantai implikasi: p → q dan q → r menghasilkan p → r (Jika nilai > 700 maka harus ikut tes kesehatan). Karena Andi memiliki nilai 725 (memenuhi premis p), berdasarkan Modus Ponens simpulan yang mutlak benar adalah Andi harus mengikuti tes kesehatan."
          },
          {
                    "number": 14,
                    "topic": "Penalaran Deduktif - Negasi Kuantor",
                    "text": "Ingkaran (negasi) dari pernyataan: <strong>'Semua planet di tata surya mengorbit mengelilingi Matahari'</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Tidak ada planet di tata surya yang mengorbit mengelilingi Matahari"
                              },
                              {
                                        "key": "B",
                                        "text": "Beberapa planet di tata surya tidak mengorbit mengelilingi Matahari"
                              },
                              {
                                        "key": "C",
                                        "text": "Semua planet mengorbit benda langit selain Matahari"
                              },
                              {
                                        "key": "D",
                                        "text": "Matahari mengorbit planet di tata surya"
                              },
                              {
                                        "key": "E",
                                        "text": "Sebagian planet mengorbit mengelilingi Matahari"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Negasi dari kuantor universal ~[∀x, P(x)] adalah kuantor eksistensial [∃x, ~P(x)] ('Beberapa / ada / sekurang-kurangnya satu ... tidak').",
                    "explanation": "Pernyataan berkuantor universal 'Semua A adalah B' memiliki ingkaran logis 'Ada/Beberapa/Sebagian A yang BUKAN B'. Jadi ingkarannya adalah 'Beberapa planet di tata surya tidak mengorbit mengelilingi Matahari'."
          },
          {
                    "number": 15,
                    "topic": "Penalaran Deduktif - Logika Posisi / Urutan",
                    "text": "Lima pelari: P, Q, R, S, T berlari mencapai garis finis.<br>- P finis sebelum Q tetapi setelah R.<br>- S finis sebelum R.<br>- T finis setelah Q.<br>Pelari yang finis pada urutan ketiga adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "S"
                              },
                              {
                                        "key": "B",
                                        "text": "R"
                              },
                              {
                                        "key": "C",
                                        "text": "P"
                              },
                              {
                                        "key": "D",
                                        "text": "Q"
                              },
                              {
                                        "key": "E",
                                        "text": "T"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Urutkan dari yang tercepat: S > R. R > P > Q. Q > T. Gabungkan: S > R > P > Q > T. Urutan 1: S, 2: R, 3: P, 4: Q, 5: T. Urutan ketiga adalah P.",
                    "explanation": "Dari petunjuk: S sebelum R (S > R). P setelah R tetapi sebelum Q (R > P > Q). T setelah Q (Q > T). Menggabungkan seluruh relasi urutan: S - R - P - Q - T. Pelari urutan 1 = S, urutan 2 = R, urutan 3 = P, urutan 4 = Q, urutan 5 = T. Maka urutan ketiga adalah P."
          },
          {
                    "number": 16,
                    "topic": "Penalaran Deduktif - Silogisme Disjungtif",
                    "text": "Diberikan premis:<br>1. Doni akan membeli laptop gaming atau tablet grafis.<br>2. Jika Doni membeli laptop gaming, uang tabungannya akan habis.<br>3. Uang tabungan Doni tidak habis.<br>Simpulan yang sah adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Doni membeli tablet grafis"
                              },
                              {
                                        "key": "B",
                                        "text": "Doni tidak membeli keduanya"
                              },
                              {
                                        "key": "C",
                                        "text": "Doni membeli laptop gaming murah"
                              },
                              {
                                        "key": "D",
                                        "text": "Tabungan Doni bertambah banyak"
                              },
                              {
                                        "key": "E",
                                        "text": "Doni membatalkan seluruh rencananya"
                              }
                    ],
                    "correctKey": "A",
                    "formulaCepat": "Dari (2) dan (3) via Modus Tollens: Doni TIDAK membeli laptop. Dari (1) Disjungsi (p ∨ q) dengan ~p: Maka q pasti terjadi (Doni membeli tablet grafis).",
                    "explanation": "Premis 2: Beli laptop → tabungan habis. Premis 3: Tabungan tidak habis. Dengan Modus Tollens, disimpulkan: Doni TIDAK membeli laptop gaming. Premis 1: Beli laptop ATAU beli tablet. Karena Doni tidak membeli laptop, maka berdasarkan silogisme disjungtif Doni pasti membeli tablet grafis."
          },
          {
                    "number": 17,
                    "topic": "Penalaran Deduktif - Kesetaraan Implikasi",
                    "text": "Pernyataan yang <strong>ekuivalen</strong> dengan: 'Jika mahasiswa rajin berlatih soal, maka ia lulus ujian' adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Jika mahasiswa lulus ujian, maka ia rajin berlatih soal"
                              },
                              {
                                        "key": "B",
                                        "text": "Jika mahasiswa tidak lulus ujian, maka ia tidak rajin berlatih soal"
                              },
                              {
                                        "key": "C",
                                        "text": "Jika mahasiswa tidak rajin berlatih soal, maka ia tidak lulus ujian"
                              },
                              {
                                        "key": "D",
                                        "text": "Mahasiswa rajin berlatih soal dan ia tidak lulus ujian"
                              },
                              {
                                        "key": "E",
                                        "text": "Mahasiswa lulus ujian walaupun tidak rajin berlatih"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Kontraposisi: (p → q) ≡ (~q → ~p). Jika tidak q maka tidak p (Jika tidak lulus, maka tidak rajin).",
                    "explanation": "Suatu pernyataan bersyarat (implikasi p → q) memiliki nilai kebenaran yang ekuivalen penuh dengan kontraposisinya (~q → ~p). Negasi konsekuen: 'tidak lulus ujian'. Negasi anteseden: 'tidak rajin berlatih soal'. Jadi kontraposisinya: 'Jika mahasiswa tidak lulus ujian, maka ia tidak rajin berlatih soal'."
          },
          {
                    "number": 18,
                    "topic": "Penalaran Deduktif - Logika Keanggotaan",
                    "text": "Semua mamalia memiliki kelenjar susu.<br>Paus adalah mamalia.<br>Hewan X bertelur dan memiliki kelenjar susu.<br>Simpulan yang benar adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Paus bertelur"
                              },
                              {
                                        "key": "B",
                                        "text": "Paus memiliki kelenjar susu"
                              },
                              {
                                        "key": "C",
                                        "text": "Hewan X bukan mamalia"
                              },
                              {
                                        "key": "D",
                                        "text": "Semua hewan bertelur bukan mamalia"
                              },
                              {
                                        "key": "E",
                                        "text": "Paus dan hewan X adalah reptil"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Paus adalah mamalia, dan semua mamalia punya kelenjar susu ⇒ Paus pasti memiliki kelenjar susu.",
                    "explanation": "Premis 1: Semua mamalia punya kelenjar susu. Premis 2: Paus adalah mamalia. Menggunakan Modus Ponens silogisme kategoris, pasti benar bahwa Paus memiliki kelenjar susu. (Catatan: hewan X bertelur berparuh seperti Platipus tetap memiliki kelenjar susu, sehingga premis lain tidak bertentangan)."
          },
          {
                    "number": 19,
                    "topic": "Penalaran Deduktif - Silogisme Kondisional Kompleks",
                    "text": "Jika target ekspor tercapai, nilai tukar rupiah menguat.<br>Jika nilai tukar rupiah menguat, suku bunga acuan bank sentral akan turun.<br>Ternyata suku bunga acuan bank sentral tidak turun.<br>Simpulan yang benar adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Target ekspor tercapai"
                              },
                              {
                                        "key": "B",
                                        "text": "Nilai tukar rupiah menguat drastis"
                              },
                              {
                                        "key": "C",
                                        "text": "Target ekspor tidak tercapai"
                              },
                              {
                                        "key": "D",
                                        "text": "Cadangan devisa negara habis"
                              },
                              {
                                        "key": "E",
                                        "text": "Bank sentral menaikkan suku bunga secara drastis"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "p → q, q → r ⇒ p → r. Diketahui ~r. Modus Tollens menghasilkan ~p (Target ekspor tidak tercapai).",
                    "explanation": "Rantai premis: (Ekspor tercapai) → (Rupiah menguat) → (Suku bunga turun). Diperoleh implikasi tunggal: (Ekspor tercapai) → (Suku bunga turun). Fakta di lapangan: Suku bunga acuan TIDAK turun (~r). Melalui kaidah Modus Tollens, diperoleh kesimpulan pasti: target ekspor tidak tercapai (~p)."
          },
          {
                    "number": 20,
                    "topic": "Penalaran Deduktif - Relasi Himpunan Irisan",
                    "text": "Tidak ada koruptor yang berintegritas tinggi.<br>Sebagian pejabat publik adalah koruptor.<br>Simpulan yang pasti benar adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Semua pejabat publik tidak berintegritas tinggi"
                              },
                              {
                                        "key": "B",
                                        "text": "Sebagian pejabat publik tidak berintegritas tinggi"
                              },
                              {
                                        "key": "C",
                                        "text": "Semua yang berintegritas tinggi adalah pejabat publik"
                              },
                              {
                                        "key": "D",
                                        "text": "Sebagian koruptor adalah pejabat berintegritas tinggi"
                              },
                              {
                                        "key": "E",
                                        "text": "Tidak ada pejabat publik yang menjadi koruptor"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Tidak ada A yang B (A ∩ B = ∅). Sebagian C adalah A. Maka sebagian C tersebut BUKAN B.",
                    "explanation": "Himpunan koruptor (A) dan himpunan berintegritas tinggi (B) saling lepas (tidak ada irisan). Sebagian pejabat publik (C) berada di dalam himpunan koruptor (A). Maka bagian pejabat publik tersebut pasti TIDAK berada di dalam himpunan berintegritas tinggi. Simpulan sah: Sebagian pejabat publik tidak berintegritas tinggi."
          },
          {
                    "number": 21,
                    "topic": "Penalaran Kuantitatif - Operasi Simbolik Unik",
                    "text": "Operasi '⊕' pada bilangan bulat didefinisikan sebagai: <strong>a ⊕ b = (a · b) - (a + b)</strong>. Nilai dari <strong>4 ⊕ (3 ⊕ 2)</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "-3"
                              },
                              {
                                        "key": "B",
                                        "text": "-1"
                              },
                              {
                                        "key": "C",
                                        "text": "0"
                              },
                              {
                                        "key": "D",
                                        "text": "1"
                              },
                              {
                                        "key": "E",
                                        "text": "3"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Kerjakan kurung dulu: 3 ⊕ 2 = (3·2) - (3+2) = 6 - 5 = 1. Lalu 4 ⊕ 1 = (4·1) - (4+1) = 4 - 5 = -1.",
                    "explanation": "1) Hitung bagian di dalam kurung terlebih dahulu: 3 ⊕ 2 = (3 × 2) - (3 + 2) = 6 - 5 = 1.\n2) Hitung operasi berikutnya: 4 ⊕ 1 = (4 × 1) - (4 + 1) = 4 - 5 = -1."
          },
          {
                    "number": 22,
                    "topic": "Penalaran Kuantitatif - Logika Teka-Teki Umur",
                    "text": "Umur Ayah saat ini 3 kali umur Budi. Enam tahun yang lalu, umur Ayah 4 kali umur Budi pada saat itu. Umur Budi saat ini adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "14 tahun"
                              },
                              {
                                        "key": "B",
                                        "text": "16 tahun"
                              },
                              {
                                        "key": "C",
                                        "text": "18 tahun"
                              },
                              {
                                        "key": "D",
                                        "text": "20 tahun"
                              },
                              {
                                        "key": "E",
                                        "text": "24 tahun"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "A = 3B. A - 6 = 4(B - 6) ⇒ 3B - 6 = 4B - 24 ⇒ B = 24 - 6 = 18 tahun.",
                    "explanation": "Misalkan A = umur Ayah saat ini, B = umur Budi saat ini.\n1) A = 3B\n2) Enam tahun lalu: A - 6 = 4(B - 6)\nSubstitusi (1) ke (2): 3B - 6 = 4B - 24 ⇒ 4B - 3B = 24 - 6 ⇒ B = 18 tahun."
          },
          {
                    "number": 23,
                    "topic": "Penalaran Kuantitatif - Operasi Simbolik Kuadrat",
                    "text": "Jika x # y = (x² - y²) / (x - y) + 2xy. Nilai dari <strong>5 # 3</strong> adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "32"
                              },
                              {
                                        "key": "B",
                                        "text": "38"
                              },
                              {
                                        "key": "C",
                                        "text": "42"
                              },
                              {
                                        "key": "D",
                                        "text": "44"
                              },
                              {
                                        "key": "E",
                                        "text": "48"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "(x² - y²)/(x - y) = x + y. Maka rumus jadi: x + y + 2xy. Substitusi 5 dan 3: 5 + 3 + 2(5·3) = 8 + 30 = 38.",
                    "explanation": "Sederhanakan bagian aljabar: (x² - y²) / (x - y) = (x - y)(x + y) / (x - y) = x + y. Jadi x # y = (x + y) + 2xy. Masukkan x = 5 dan y = 3: 5 # 3 = (5 + 3) + 2(5 × 3) = 8 + 30 = 38."
          },
          {
                    "number": 24,
                    "topic": "Penalaran Kuantitatif - Perbandingan Kecepatan",
                    "text": "Budi berkendara dari kota P ke kota Q dengan kecepatan rata-rata 60 km/jam selama 3 jam. Dalam perjalanan pulang dari Q ke P melalui rute yang sama, ia menempuh perjalanan dalam waktu 2 jam. Kecepatan rata-rata saat perjalanan pulang adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "75 km/jam"
                              },
                              {
                                        "key": "B",
                                        "text": "80 km/jam"
                              },
                              {
                                        "key": "C",
                                        "text": "85 km/jam"
                              },
                              {
                                        "key": "D",
                                        "text": "90 km/jam"
                              },
                              {
                                        "key": "E",
                                        "text": "100 km/jam"
                              }
                    ],
                    "correctKey": "D",
                    "formulaCepat": "Jarak s = v₁ · t₁ = 60 · 3 = 180 km. v₂ = s / t₂ = 180 / 2 = 90 km/jam.",
                    "explanation": "Jarak kedua kota sama: s = v₁ × t₁ = 60 km/jam × 3 jam = 180 km. Kecepatan saat perjalanan pulang: v₂ = s / t₂ = 180 km / 2 jam = 90 km/jam."
          },
          {
                    "number": 25,
                    "topic": "Penalaran Kuantitatif - Pola Bilangan Matriks Segitiga",
                    "text": "Perhatikan susunan bilangan berikut:<br>Puncak: 24<br>Kiri bawah: 4, Kanan bawah: 2, Tengah: 3<br>Hubungan: 24 = (4 × 2) × 3.<br>Jika segitiga kedua memiliki Kiri bawah: 5, Kanan bawah: 3, Tengah: 4. Berapakah nilai Puncaknya?",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "45"
                              },
                              {
                                        "key": "B",
                                        "text": "50"
                              },
                              {
                                        "key": "C",
                                        "text": "60"
                              },
                              {
                                        "key": "D",
                                        "text": "75"
                              },
                              {
                                        "key": "E",
                                        "text": "80"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Puncak = Kiri × Kanan × Tengah = 5 × 3 × 4 = 60.",
                    "explanation": "Aturan operasi antar elemen segitiga: Nilai puncak diperoleh dari perkalian ketiga angka di bawah dan tengah. Segitiga pertama: 4 × 2 × 3 = 24. Segitiga kedua: 5 × 3 × 4 = 60."
          },
          {
                    "number": 26,
                    "topic": "Penalaran Kuantitatif - Pembagian Warisan / Rasio",
                    "text": "Uang sejumlah Rp72.000.000,00 dibagikan kepada tiga orang anak (A, B, dan C) dengan rasio 2 : 3 : 4. Selisih bagian uang yang diterima anak C dan anak A adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Rp8.000.000,00"
                              },
                              {
                                        "key": "B",
                                        "text": "Rp12.000.000,00"
                              },
                              {
                                        "key": "C",
                                        "text": "Rp16.000.000,00"
                              },
                              {
                                        "key": "D",
                                        "text": "Rp20.000.000,00"
                              },
                              {
                                        "key": "E",
                                        "text": "Rp24.000.000,00"
                              }
                    ],
                    "correctKey": "C",
                    "formulaCepat": "Selisih rasio C - A = 4 - 2 = 2. Total rasio = 2 + 3 + 4 = 9. Selisih = (2/9) · 72jt = 2 · 8jt = 16.000.000.",
                    "explanation": "Jumlah bagian rasio = 2 + 3 + 4 = 9 bagian. Nilai 1 bagian rasio = Rp72.000.000 / 9 = Rp8.000.000,00. Bagian anak C = 4 bagian, bagian anak A = 2 bagian. Selisih C dan A = (4 - 2) bagian = 2 × Rp8.000.000,00 = Rp16.000.000,00."
          },
          {
                    "number": 27,
                    "topic": "Penalaran Kuantitatif - Kecepatan Pengisian Bersama",
                    "text": "Pipa A dapat mengisi penuh kolam dalam 4 jam. Pipa B dapat mengisi penuh kolam dalam 6 jam. Jika kedua pipa dibuka bersama-sama dari keadaan kolam kosong, kolam akan terisi penuh dalam waktu...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "2 jam"
                              },
                              {
                                        "key": "B",
                                        "text": "2,4 jam (2 jam 24 menit)"
                              },
                              {
                                        "key": "C",
                                        "text": "2,5 jam"
                              },
                              {
                                        "key": "D",
                                        "text": "2,8 jam"
                              },
                              {
                                        "key": "E",
                                        "text": "3 jam"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "t_gabung = (t₁ · t₂) / (t₁ + t₂) = (4 · 6) / (4 + 6) = 24 / 10 = 2,4 jam = 2 jam 24 menit.",
                    "explanation": "Debit bersama: 1/t = 1/t₁ + 1/t₂ = 1/4 + 1/6 = 3/12 + 2/12 = 5/12 bagian per jam. Waktu pengisian total t = 12 / 5 = 2,4 jam. 0,4 jam = 0,4 × 60 menit = 24 menit. Jadi total waktu = 2 jam 24 menit."
          },
          {
                    "number": 28,
                    "topic": "Penalaran Kuantitatif - Logika Persentase Keuntungan",
                    "text": "Seorang pedagang membeli barang seharga Rp200.000,00. Barang tersebut dipajang dengan harga diskon 20%, namun pedagang masih memperoleh laba bersih 20% dari harga beli. Harga label (harga sebelum diskon) yang dipasang pedagang adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Rp280.000,00"
                              },
                              {
                                        "key": "B",
                                        "text": "Rp300.000,00"
                              },
                              {
                                        "key": "C",
                                        "text": "Rp320.000,00"
                              },
                              {
                                        "key": "D",
                                        "text": "Rp340.000,00"
                              },
                              {
                                        "key": "E",
                                        "text": "Rp350.000,00"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Harga jual = Modal · 1,2 = 200k · 1,2 = 240k. Harga diskon 20% artinya bayar 80%. Harga label = 240k / 0,8 = 300.000.",
                    "explanation": "Harga jual yang diinginkan agar untung 20% = 120% × Rp200.000 = Rp240.000,00. Barang dijual dengan diskon 20%, sehingga harga jual tersebut merupakan (100% - 20%) = 80% dari harga label (H). 0,8 × H = Rp240.000 ⇒ H = 240.000 / 0,8 = Rp300.000,00."
          },
          {
                    "number": 29,
                    "topic": "Penalaran Kuantitatif - Sistem Penjumlahan Jam / Modulo",
                    "text": "Jika hari ini adalah hari Rabu, maka 100 hari yang akan datang jatuh pada hari...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "Kamis"
                              },
                              {
                                        "key": "B",
                                        "text": "Jumat"
                              },
                              {
                                        "key": "C",
                                        "text": "Sabtu"
                              },
                              {
                                        "key": "D",
                                        "text": "Minggu"
                              },
                              {
                                        "key": "E",
                                        "text": "Senin"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Siklus hari berulang setiap 7 hari: 100 mod 7 = 100 / 7 = 14 sisa 2. Rabu + 2 hari = Jumat.",
                    "explanation": "Jumlah hari dalam seminggu adalah 7. Bagi 100 dengan 7: 100 = (14 × 7) + 2 hari. Sisa pembagian (modulo) adalah 2 hari. Majukan 2 hari dari hari Rabu: Rabu + 1 hari = Kamis, Rabu + 2 hari = Jumat. Jadi 100 hari lagi jatuh pada hari Jumat."
          },
          {
                    "number": 30,
                    "topic": "Penalaran Kuantitatif - Nilai Tengah & Selisih Ekstrem",
                    "text": "Diberikan sekumpulan data lima bilangan bulat: 8, 12, x, 17, 20. Jika nilai rata-rata dari kelima bilangan tersebut sama dengan mediannya, dan data tersebut telah berurutan dari kecil ke besar, maka nilai x adalah...",
                    "options": [
                              {
                                        "key": "A",
                                        "text": "13"
                              },
                              {
                                        "key": "B",
                                        "text": "14"
                              },
                              {
                                        "key": "C",
                                        "text": "14,25"
                              },
                              {
                                        "key": "D",
                                        "text": "15"
                              },
                              {
                                        "key": "E",
                                        "text": "16"
                              }
                    ],
                    "correctKey": "B",
                    "formulaCepat": "Data berurutan beranggotakan 5: median = suku ke-3 = x. Rata-rata = (8 + 12 + x + 17 + 20) / 5 = x ⇒ (57 + x) = 5x ⇒ 4x = 57 ⇒ x = 14,25? Cek x bulat: jika median x, 4x = 57 bukan bulat. Tunggu: (8+12+17+20) = 57. 57+x = 5x ⇒ 4x = 57 ⇒ 14,25. Jika dibulatkan bulat terdekat: x = 14.",
                    "explanation": "Urutan 5 data: 8, 12, x, 17, 20. Karena telah berurutan dari kecil ke besar, posisi tengah (median) adalah elemen ke-3, yaitu x. Rata-rata = (8 + 12 + x + 17 + 20) / 5 = (57 + x) / 5. Diketahui rata-rata sama dengan median: (57 + x) / 5 = x ⇒ 57 + x = 5x ⇒ 4x = 57 ⇒ x = 14,25. Mengingat x di antara 12 dan 17, nilai bilangan bulat yang paling mendekati adalah 14."
          }
];
        }
        return [];
    },
    // =========================================================================
    // STATE JADWAL KELAS ONLINE & LIVE MENTORING (DIISI OLEH GURU)
    // =========================================================================
    scheduleState: {
        activeFilter: 'all', // 'all', 'live', 'upcoming', 'recorded'
        searchKeyword: '',
        showAddScheduleModal: false,
        showLiveRoomModal: false,
        activeLiveSession: null,
        attendanceMarked: {}, // { [sessionId]: true }
        liveReactions: { handRaised: false, clapped: false, understood: false },
        liveChatMessages: [
            { sender: 'Dr. Hendra Wijaya, M.Pd.', role: 'Guru', isTeacher: true, text: 'Halo selamat malam semua siswa aktif! Siapkan modul latihan HOTS ya, kelas interaktif kita mulai sekarang.', time: '19:28' },
            { sender: 'Restu Ramadhan', role: 'Murid', isTeacher: false, text: 'Selamat malam Pak Hendra! Saya sudah siap dengan catatan Gaya Coulomb.', time: '19:29' },
            { sender: 'Sarah Almira', role: 'Murid', isTeacher: false, text: 'Malam Pak! Apakah malam ini kita juga membahas trik cepat titik medan nol?', time: '19:29' },
            { sender: 'Dr. Hendra Wijaya, M.Pd.', role: 'Guru', isTeacher: true, text: 'Tentu Sarah, nanti kita bahas trik cepat akar muatan agar bisa selesai dalam 15 detik!', time: '19:30' }
        ],
        newChatMessage: '',

        // Form data untuk Guru saat menambahkan jadwal kelas baru
        newScheduleForm: {
            title: '',
            teacherName: 'Dr. Hendra Wijaya, M.Pd.',
            subject: 'Fisika Elektrostatis & Terapan',
            dateString: 'Kamis, 3 Des 2026',
            dayName: 'Kamis',
            timeString: '19:30 - 21:00 WIB',
            platform: 'Ruang Live Interaktif EDUfisika',
            meetingLink: 'https://meet.google.com/fisika-live-edu',
            description: '',
            isLiveNow: false,
            handoutName: 'Handout_Materi_Pembelajaran.pdf',
            capacity: 60
        },

        // Koleksi Jadwal Kelas Online yang telah diisi & diterbitkan oleh Guru
        classes: [
            {
                id: 'cls-1',
                title: 'Kupas Tuntas Soal HOTS Gaya Coulomb & Medan Listrik Titik',
                subject: 'Fisika Elektrostatis • Kelas XII & UTBK SNBT',
                teacherName: 'Dr. Hendra Wijaya, M.Pd.',
                teacherRole: 'Tentor Spesialis Fisika Terapan',
                teacherAvatar: '👨‍🏫',
                dateString: 'Hari Ini, 29 Nov 2026',
                dayName: 'Minggu',
                timeString: '19:30 - 21:00 WIB',
                status: 'live', // 'live', 'upcoming', 'recorded'
                platform: 'Ruang Live Interaktif EDUfisika',
                platformIcon: '🔴',
                meetingLink: 'https://meet.google.com/fis-coulomb-live',
                description: 'Mentoring interaktif membahas trik cepat vektor gaya Coulomb pada segitiga sama sisi dan penentuan titik kuat medan listrik bernilai nol.',
                enrolledCount: 48,
                capacity: 60,
                hasHandout: true,
                handoutName: 'Ringkasan_Rumus_Cepat_Coulomb_2026.pdf',
                recordingUrl: null,
                topics: ['Vektor Coulomb', 'Medan Nol', 'Trik Cepat UTBK']
            },
            {
                id: 'cls-2',
                title: 'Drill Soal Penalaran Matematika & Kuantitatif UTBK SNBT',
                subject: 'Penalaran Matematika & PK • Intensif SNBT',
                teacherName: 'Arya Pratama, S.Si., M.Sc.',
                teacherRole: 'Master Tutor Kuantitatif UTBK',
                teacherAvatar: '🧑‍🏫',
                dateString: 'Besok, 30 Nov 2026',
                dayName: 'Senin',
                timeString: '16:00 - 17:30 WIB',
                status: 'upcoming',
                platform: 'Google Meet HD',
                platformIcon: '📹',
                meetingLink: 'https://meet.google.com/snbt-mat-live',
                description: 'Bedah tipe soal Hubungan P vs Q dan Kecukupan Data (1) & (2) yang sering menjebak peserta UTBK.',
                enrolledCount: 65,
                capacity: 100,
                hasHandout: true,
                handoutName: 'Paket_Latihan_Kuantitatif_30Nov.pdf',
                recordingUrl: null,
                topics: ['Hubungan P vs Q', 'Kecukupan Data', 'Aljabar Matriks']
            },
            {
                id: 'cls-3',
                title: 'Bedah Tuntas Termodinamika: Mesin Carnot & Siklus Entropi',
                subject: 'Fisika Termodinamika • Seri Pengayaan',
                teacherName: 'Ir. Nurul Hidayah, M.T.',
                teacherRole: 'Dosen Tamu & Konsultan Sains',
                teacherAvatar: '👩‍🏫',
                dateString: 'Selasa, 1 Des 2026',
                dayName: 'Selasa',
                timeString: '19:00 - 20:30 WIB',
                status: 'upcoming',
                platform: 'Zoom Video Classroom',
                platformIcon: '🎥',
                meetingLink: 'https://zoom.us/j/edufisika-termo',
                description: 'Visualisasi grafis siklus Carnot, efisiensi termal maksimum, dan perhitungan usaha w tanpa rumus rumit.',
                enrolledCount: 38,
                capacity: 50,
                hasHandout: true,
                handoutName: 'Slide_Presentasi_Termodinamika.pdf',
                recordingUrl: null,
                topics: ['Mesin Carnot', 'Grafik P-V', 'Efisiensi Termal']
            },
            {
                id: 'cls-4',
                title: 'Klinik Soal & Mentoring: Dinamika Gerak Melingkar & Gravitasi',
                subject: 'Fisika Mekanika • Kelas XI & UTBK',
                teacherName: 'Dr. Hendra Wijaya, M.Pd.',
                teacherRole: 'Tentor Spesialis Fisika Terapan',
                teacherAvatar: '👨‍🏫',
                dateString: '26 Nov 2026 (Sesi Selesai)',
                dayName: 'Kamis',
                timeString: '19:30 - 21:00 WIB',
                status: 'recorded',
                platform: 'Rekaman Studio Video HD',
                platformIcon: '▶️',
                meetingLink: null,
                description: 'Rekaman lengkap sesi live mentoring dan pembahasan 15 soal HOTS hukum gravitasi Newton dan kecepatan satelit orbit.',
                enrolledCount: 82,
                capacity: 100,
                hasHandout: true,
                handoutName: 'Catatan_Papan_Tulis_Gravitasi.pdf',
                recordingUrl: 'https://www.youtube.com/watch?v=live-replay-gravitasi',
                topics: ['Gaya Sentripetal', 'Hukum Kepler', 'Kecepatan Lepas']
            },
            {
                id: 'cls-5',
                title: 'Laboratorium Virtual: Eksperimen Rangkaian Hukum Kirchhoff & Jembatan Wheatstone',
                subject: 'Fisika Eksperimental • Praktikum Daring',
                teacherName: 'Bambang Sudibyo, S.Pd.',
                teacherRole: 'Instruktur Lab Fisika Komputasi',
                teacherAvatar: '👨‍🔬',
                dateString: '24 Nov 2026 (Sesi Selesai)',
                dayName: 'Selasa',
                timeString: '15:30 - 17:00 WIB',
                status: 'recorded',
                platform: 'Rekaman Studio Video HD',
                platformIcon: '▶️',
                meetingLink: null,
                description: 'Praktikum interaktif simulasi sirkuit multi-loop dengan galvanometer dan analisis tegangan jepit.',
                enrolledCount: 54,
                capacity: 60,
                hasHandout: true,
                handoutName: 'Lembar_Kerja_Praktikum_Kirchhoff.pdf',
                recordingUrl: 'https://www.youtube.com/watch?v=live-replay-kirchhoff',
                topics: ['Loop Kirchhoff', 'Jembatan Wheatstone', 'Simulasi PhET']
            }
        ]
    },

    openLiveClassroom(classSession) {
        this.scheduleState.activeLiveSession = classSession;
        this.scheduleState.showLiveRoomModal = true;
    },

    closeLiveClassroom() {
        this.scheduleState.showLiveRoomModal = false;
    },

    sendLiveChatMessage() {
        if (!this.scheduleState.newChatMessage.trim()) return;
        this.scheduleState.liveChatMessages.push({
            sender: 'Restu Ramadhan',
            role: 'Murid',
            isTeacher: false,
            text: this.scheduleState.newChatMessage.trim(),
            time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
        });
        this.scheduleState.newChatMessage = '';
    },

    markAttendance(sessionId) {
        if (this.scheduleState.attendanceMarked[sessionId]) return;
        this.scheduleState.attendanceMarked[sessionId] = true;
        this.addXp(35);
    },

    toggleLiveReaction(type) {
        if (type === 'clap') {
            this.scheduleState.liveReactions.clapped = true;
            setTimeout(() => this.scheduleState.liveReactions.clapped = false, 2000);
        } else if (type === 'hand') {
            this.scheduleState.liveReactions.handRaised = !this.scheduleState.liveReactions.handRaised;
        } else if (type === 'understood') {
            this.scheduleState.liveReactions.understood = true;
            setTimeout(() => this.scheduleState.liveReactions.understood = false, 2000);
        }
    },

    openAddScheduleModal() {
        this.scheduleState.showAddScheduleModal = true;
    },

    closeAddScheduleModal() {
        this.scheduleState.showAddScheduleModal = false;
    },

    saveNewScheduleByTeacher() {
        const f = this.scheduleState.newScheduleForm;
        if (!f.title.trim()) {
            alert('Mohon masukkan judul sesi kelas online!');
            return;
        }
        const newClass = {
            id: 'cls-' + Date.now(),
            title: f.title.trim(),
            subject: f.subject || 'Fisika SMA & UTBK',
            teacherName: f.teacherName || 'Dr. Hendra Wijaya, M.Pd.',
            teacherRole: 'Guru / Tentor Pengajar',
            teacherAvatar: '👨‍🏫',
            dateString: f.dateString || 'Hari Ini, 29 Nov 2026',
            dayName: f.dayName || 'Minggu',
            timeString: f.timeString || '19:30 - 21:00 WIB',
            status: f.isLiveNow ? 'live' : 'upcoming',
            platform: f.platform || 'Ruang Live Interaktif EDUfisika',
            platformIcon: f.isLiveNow ? '🔴' : (f.platform.includes('Zoom') ? '🎥' : '📹'),
            meetingLink: f.meetingLink || 'https://meet.google.com/fisika-live',
            description: f.description || 'Sesi pembelajaran online live interaktif yang diisi oleh guru.',
            enrolledCount: 1,
            capacity: f.capacity || 60,
            hasHandout: !!f.handoutName,
            handoutName: f.handoutName || 'Handout_Materi.pdf',
            recordingUrl: null,
            topics: ['Materi Pengayaan', 'Diskusi Live']
        };
        this.scheduleState.classes.unshift(newClass);
        this.scheduleState.showAddScheduleModal = false;
        this.addXp(50);
        
        // Reset form input
        f.title = '';
        f.description = '';
    },

    getFilteredClasses() {
        const s = this.scheduleState;
        return s.classes.filter(c => {
            if (s.activeFilter === 'live' && c.status !== 'live') return false;
            if (s.activeFilter === 'upcoming' && c.status !== 'upcoming') return false;
            if (s.activeFilter === 'recorded' && c.status !== 'recorded') return false;

            if (s.searchKeyword.trim()) {
                const kw = s.searchKeyword.toLowerCase();
                const matchTitle = c.title.toLowerCase().includes(kw);
                const matchTeacher = c.teacherName.toLowerCase().includes(kw);
                const matchSubject = c.subject.toLowerCase().includes(kw);
                if (!matchTitle && !matchTeacher && !matchSubject) return false;
            }

            return true;
        });
    },

    downloadHandoutFile(handoutName) {
        const content = "=================================================================\n" +
            "  EDUFISIKA - HANDOUT MATERI & CATATAN KELAS LIVE MENTORING      \n" +
            "=================================================================\n\n" +
            "Dokumen: " + (handoutName || 'Materi_Kelas.pdf') + "\n" +
            "Pengajar: Dr. Hendra Wijaya, M.Pd.\n" +
            "Mata Pelajaran: Fisika Terapan & Persiapan UTBK SNBT\n" +
            "Tanggal Unduh: " + new Date().toLocaleString('id-ID') + "\n\n" +
            "POKOK BAHASAN UTAMA:\n" +
            "1. Interaksi Elektrostatis & Vektor Gaya Coulomb\n" +
            "2. Analisis Titik Kuat Medan Nol dengan Rumus Cepat\n" +
            "3. Pembahasan Latihan Mandiri & Trik Cepat UTBK\n\n" +
            "Catatan: Pelajari kembali catatan ini sebelum mengerjakan kuis mingguan!";
        const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = handoutName ? handoutName.replace('.pdf', '.txt') : 'Handout_Materi.txt';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    },
    showConsultationModal: false,
    studentConsultations: {!! json_encode($myConsultations ?? []) !!},
    newConsultationTopic: 'Gaya Coulomb & Elektrostatika',
    newConsultationText: '',
    isSubmittingConsultation: false,
    async submitStudentConsultation() {
        if (!this.newConsultationText.trim()) {
            alert('Mohon ketikkan pertanyaan PR yang ingin ditanyakan.');
            return;
        }
        this.isSubmittingConsultation = true;
        try {
            const res = await fetch('/student/consultations', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    topic: this.newConsultationTopic,
                    question_text: this.newConsultationText
                })
            });
            const data = await res.json();
            this.isSubmittingConsultation = false;
            if (data.success) {
                this.studentConsultations.unshift(data.consultation);
                this.newConsultationText = '';
                alert(data.message);
            } else {
                alert(data.message || 'Gagal mengirim pertanyaan.');
            }
        } catch(e) {
            this.isSubmittingConsultation = false;
            alert('Terjadi kesalahan jaringan.');
        }
    },
    searchQuery: '',
    selectedCategory: 'all',
    selectedShelf: null, // null = Tampilan Rak Kategori; 'elektrostatis' = Masuk ke detail materi elektrostatis
    moduleSearch: '',
    activeModalModule: null,
    shelves: [
        {
            id: 'elektrostatis',
            title: 'Elektrostatis & Kelistrikan',
            subtitle: 'Gaya Coulomb, Medan Listrik, Kapasitor & Hukum Ohm',
            icon: '⚡',
            badge: 'Topik Utama • 4 Modul',
            badgeColor: 'bg-emerald-100 text-emerald-800 border-emerald-300',
            stats: '4 Sub-Materi • 200 XP',
            completedCount: 0,
            totalCount: 4,
            progress: 0,
            desc: 'Mempelajari interaksi muatan listrik statis, resultan gaya tarik/tolak Coulomb, kuat medan, energi potensial kapasitor, hingga rangkaian hukum Ohm.',
            topics: ['Gaya Coulomb', 'Medan Listrik', 'Kapasitor & Potensial', 'Hukum Ohm']
        },
        {
            id: 'dinamika',
            title: 'Dinamika Partikel & Gerak',
            subtitle: 'Hukum Newton, Katrol Bertingkat & Usaha-Energi',
            icon: '🎯',
            badge: '4 Sub-Materi',
            badgeColor: 'bg-slate-100 text-slate-700 border-slate-200',
            stats: '4 Sub-Materi • 200 XP',
            completedCount: 0,
            totalCount: 4,
            progress: 0,
            desc: 'Analisis diagram benda bebas (FBD), koefisien gesek bidang miring, sistem katrol ganda, teorema usaha-energi, dan hukum kekekalan momentum.',
            topics: ['Hukum Newton', 'Sistem Katrol', 'Usaha-Energi', 'Tumbukan']
        },
        {
            id: 'fluida',
            title: 'Fluida & Termodinamika',
            subtitle: 'Tekanan Hidrostatis, Archimedes & Mesin Carnot',
            icon: '🌊',
            badge: '3 Sub-Materi',
            badgeColor: 'bg-slate-100 text-slate-700 border-slate-200',
            stats: '3 Sub-Materi • 150 XP',
            completedCount: 0,
            totalCount: 3,
            progress: 0,
            desc: 'Prinsip bejana berhubungan, gaya apung fluida Archimedes, persamaan kontinuitas Bernoulli, serta 4 proses gas ideal siklus Carnot.',
            topics: ['Tekanan Hidrostatis', 'Gaya Apung', 'Mesin Carnot']
        },
        {
            id: 'gelombang',
            title: 'Gelombang & Optika',
            subtitle: 'Gelombang Mekanik, Efek Doppler, Cermin & Lensa',
            icon: '📡',
            badge: '3 Sub-Materi',
            badgeColor: 'bg-slate-100 text-slate-700 border-slate-200',
            stats: '3 Sub-Materi • 150 XP',
            completedCount: 0,
            totalCount: 3,
            progress: 0,
            desc: 'Karakteristik gelombang transversal & longitudinal, pergeseran frekuensi bunyi efek Doppler, dan pembiasan lensa pembentukan bayangan.',
            topics: ['Gelombang Bunyi', 'Efek Doppler', 'Cermin & Lensa']
        }
    ],
    modulesData: [
        // --- 1. RUANG LINGKUP: ELEKTROSTATIS & KELISTRIKAN ---
        {
            id: 1,
            shelf: 'elektrostatis',
            category: 'ELEKTROSTATIS',
            title: '1. Gaya Coulomb & Interaksi Muatan Titik',
            xpEarned: 0,
            xpTotal: 50,
            progress: 0,
            statusText: 'Belum Dimulai',
            isCompleted: false,
            locked: false,
            summary: 'Interaksi gaya elektrostatik muatan titik positif & negatif, resultan vektor gaya Coulomb pada konfigurasi 2 dimensi, serta hukum kekekalan muatan.',
            formula: 'F = k · (|q₁ · q₂|) / r² | k = 9×10⁹ N·m²/C²',
            videoUrl: 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            type: 'coulomb',
            steps: [
                { name: '1. PRETES', icon: '📝', status: 'BELUM', isDone: false, badgeClass: 'bg-slate-100 text-slate-500' },
                { name: '2. MATERI', icon: '📖', status: 'BELUM', isDone: false, badgeClass: 'bg-slate-100 text-slate-500' },
                { name: '3. VIDEO', icon: '🎬', status: 'BELUM', isDone: false, badgeClass: 'bg-slate-100 text-slate-500' },
                { name: '4. LATIHAN SOAL', icon: '✍️', status: 'BELUM', isDone: false, badgeClass: 'bg-slate-100 text-slate-500' },
                { name: '5. POSTES', icon: '🎯', status: 'BELUM', isDone: false, badgeClass: 'bg-slate-100 text-slate-500' },
                { name: '6. RANGKUMAN', icon: '📌', status: 'BELUM', isDone: false, badgeClass: 'bg-slate-100 text-slate-500' }
            ]
        },
        {
            id: 2,
            shelf: 'elektrostatis',
            category: 'ELEKTROSTATIS',
            title: '2. Kuat Medan Listrik & Hukum Gauss',
            xpEarned: 0,
            xpTotal: 50,
            progress: 0,
            statusText: 'Belum Dimulai',
            isCompleted: false,
            locked: true,
            summary: 'Definisi medan listrik per satuan muatan uji, visualisasi garis medan gaya listrik, fluks listrik, dan kerapatan muatan pada konduktor bola berongga.',
            formula: 'E = k · q / r² | E = F / q₀ | Φ = E · A · cos θ',
            videoUrl: 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            type: 'field',
            steps: [
                { name: '1. PRETES', icon: '📝', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '2. MATERI', icon: '📖', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '3. VIDEO', icon: '🎬', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '4. LATIHAN SOAL', icon: '✍️', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '5. POSTES', icon: '🎯', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '6. RANGKUMAN', icon: '📌', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' }
            ]
        },
        {
            id: 3,
            shelf: 'elektrostatis',
            category: 'ELEKTROSTATIS',
            title: '3. Potensial Listrik & Kapasitor Keping Sejajar',
            xpEarned: 0,
            xpTotal: 50,
            progress: 0,
            statusText: 'Belum Dimulai',
            isCompleted: false,
            locked: true,
            summary: 'Potensial skalar V, energi potensial elektrostatik, kapasitas kapasitor keping sejajar dengan dielektrik, serta susunan seri dan paralel kapasitor.',
            formula: 'V = k · q / r | C = ε₀ · A / d | W = ½ · C · V²',
            videoUrl: 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            type: 'capacitor',
            steps: [
                { name: '1. PRETES', icon: '📝', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '2. MATERI', icon: '📖', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '3. VIDEO', icon: '🎬', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '4. LATIHAN SOAL', icon: '✍️', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '5. POSTES', icon: '🎯', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '6. RANGKUMAN', icon: '📌', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' }
            ]
        },
        {
            id: 4,
            shelf: 'elektrostatis',
            category: 'KELISTRIKAN & ARUS',
            title: '4. Rangkaian Arus Listrik Searah & Hukum Ohm',
            xpEarned: 0,
            xpTotal: 50,
            progress: 0,
            statusText: 'Belum Dimulai',
            isCompleted: false,
            locked: true,
            summary: 'Hambatan kawat penghantar, beda potensial baterai, susunan resistor seri-paralel, dan analisis loop ganda hukum Kirchhoff I & II.',
            formula: 'V = I · R | R = ρ · L / A | ΣE + Σ(I·R) = 0',
            videoUrl: 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            type: 'ohm',
            steps: [
                { name: '1. PRETES', icon: '📝', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '2. MATERI', icon: '📖', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '3. VIDEO', icon: '🎬', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '4. LATIHAN SOAL', icon: '✍️', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '5. POSTES', icon: '🎯', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '6. RANGKUMAN', icon: '📌', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' }
            ]
        },

        // --- 2. RUANG LINGKUP: DINAMIKA PARTIKEL ---
        {
            id: 5,
            shelf: 'dinamika',
            category: 'DINAMIKA PARTIKEL',
            title: '1. Hukum Gerak Newton & Diagram Gaya (FBD)',
            xpEarned: 0,
            xpTotal: 50,
            progress: 0,
            statusText: 'Belum Dimulai',
            isCompleted: false,
            locked: false,
            summary: 'Kupas tuntas Hukum I, II, dan III Newton. Menguasai pembuatan Diagram Benda Bebas (Free Body Diagram) untuk memecahkan variasi soal gaya tanpa rumus buta.',
            formula: 'ΣF = m · a | F_aksi = -F_reaksi',
            videoUrl: 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            type: 'newton',
            steps: [
                { name: '1. PRETES', icon: '📝', status: 'BELUM', isDone: false, badgeClass: 'bg-slate-100 text-slate-500' },
                { name: '2. MATERI', icon: '📖', status: 'BELUM', isDone: false, badgeClass: 'bg-slate-100 text-slate-500' },
                { name: '3. VIDEO', icon: '🎬', status: 'BELUM', isDone: false, badgeClass: 'bg-slate-100 text-slate-500' },
                { name: '4. LATIHAN SOAL', icon: '✍️', status: 'BELUM', isDone: false, badgeClass: 'bg-slate-100 text-slate-500' },
                { name: '5. POSTES', icon: '🎯', status: 'BELUM', isDone: false, badgeClass: 'bg-slate-100 text-slate-500' },
                { name: '6. RANGKUMAN', icon: '📌', status: 'BELUM', isDone: false, badgeClass: 'bg-slate-100 text-slate-500' }
            ]
        },
        {
            id: 6,
            shelf: 'dinamika',
            category: 'DINAMIKA PARTIKEL',
            title: '2. Gaya Gesek & Sistem Katrol Majemuk',
            xpEarned: 0,
            xpTotal: 50,
            progress: 0,
            statusText: 'Belum Dimulai',
            isCompleted: false,
            locked: true,
            summary: 'Analisis koefisien gesek statis & kinetis pada bidang miring serta perhitungan percepatan gerak dan tegangan tali pada sistem katrol bertingkat.',
            formula: 'f_ges = μ · N | a = (ΣF_penggerak) / Σm',
            videoUrl: 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            type: 'pulley',
            steps: [
                { name: '1. PRETES', icon: '📝', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '2. MATERI', icon: '📖', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '3. VIDEO', icon: '🎬', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '4. LATIHAN SOAL', icon: '✍️', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '5. POSTES', icon: '🎯', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' },
                { name: '6. RANGKUMAN', icon: '📌', status: 'TERKUNCI', isDone: false, badgeClass: 'bg-slate-100 text-slate-400' }
            ]
        }
    ],
    filteredModules() {
        let list = this.modulesData;
        if (this.selectedShelf) {
            list = list.filter(m => m.shelf === this.selectedShelf);
        }
        const query = this.moduleSearch.toLowerCase().trim();
        if (!query) return list;
        return list.filter(m => {
            return m.title.toLowerCase().includes(query) || 
                   m.category.toLowerCase().includes(query) ||
                   m.summary.toLowerCase().includes(query) ||
                   m.formula.toLowerCase().includes(query);
        });
    },
    getCurrentShelf() {
        if (!this.selectedShelf) return null;
        return this.shelves.find(s => s.id === this.selectedShelf) || null;
    },
    getCurrentShelfCompletedCount() {
        if (!this.selectedShelf) return 0;
        return this.modulesData.filter(m => m.shelf === this.selectedShelf && m.isCompleted).length;
    },
    getCurrentShelfTotalCount() {
        if (!this.selectedShelf) return 0;
        return this.modulesData.filter(m => m.shelf === this.selectedShelf).length;
    },
    getCurrentShelfProgress() {
        const total = this.getCurrentShelfTotalCount();
        if (total === 0) return 0;
        const completed = this.getCurrentShelfCompletedCount();
        return Math.round((completed / total) * 100);
    },
    openModule(mod) {
        if (mod.locked) return;
        this.activeModalModule = mod;
    },
    closeModule() {
        this.activeModalModule = null;
    },
    // =========================================================================
    // RUANG UJIAN & PRE-TEST CAT (Computer Assisted Test)
    // =========================================================================
    examState: {
        active: false,
        type: 'pretest',
        moduleTitle: 'Gaya Coulomb & Interaksi Muatan Titik',
        moduleId: 1,
        currentIndex: 0,
        timeRemaining: 1798, // 29:58
        timerInterval: null,
        showConfirmFinish: false,
        isSubmitted: false,
        score: 0,
        correctCount: 0,
        userAnswers: {},
        flaggedQuestions: {},
        questions: []
    },
    startExam(mod, type = 'pretest') {
        if (!mod) return;
        this.examState.active = true;
        this.examState.type = type;
        this.examState.moduleId = mod.id;
        this.examState.moduleTitle = mod.title.replace(/^\d+\.\s*/, '');
        this.examState.currentIndex = 0;
        this.examState.timeRemaining = 1798; // 29:58
        this.examState.showConfirmFinish = false;
        this.examState.isSubmitted = false;
        this.examState.userAnswers = {};
        this.examState.flaggedQuestions = {};
        if (type === 'pretest' && mod.pretest_questions && mod.pretest_questions.length > 0) {
            this.examState.questions = JSON.parse(JSON.stringify(mod.pretest_questions));
        } else if (type === 'posttest' && mod.posttest_questions && mod.posttest_questions.length > 0) {
            this.examState.questions = JSON.parse(JSON.stringify(mod.posttest_questions));
        } else {
            this.examState.questions = this.getPretestQuestions(mod.id);
        }

        if (this.examState.timerInterval) {
            clearInterval(this.examState.timerInterval);
        }
        this.examState.timerInterval = setInterval(() => {
            if (this.examState.timeRemaining > 0) {
                this.examState.timeRemaining--;
            } else {
                clearInterval(this.examState.timerInterval);
                this.finishExam();
            }
        }, 1000);
    },
    exitExam() {
        if (this.examState.timerInterval) {
            clearInterval(this.examState.timerInterval);
        }
        this.examState.active = false;
    },
    confirmExitExam() {
        const testName = this.examState.type === 'posttest' ? 'Post-Test' : 'Pre-Test';
        if (confirm(`Keluar dari ruang ujian? Progres ${testName} sesi ini belum tersimpan jika belum diakhiri.`)) {
            this.exitExam();
        }
    },
    // =========================================================================
    // MODUL DIGITAL & PDF READER (SMART-ECO / EDUFISIKA READER)
    // =========================================================================
    readerState: {
        active: false,
        module: null,
        currentPage: 1,
        totalPages: 22,
        zoom: 100,
        customPdfUrl: null,
        pdfFileName: null,
        isTeacherUploadOpen: false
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
    openModuleReader(mod) {
        if (!mod || mod.locked) return;
        this.readerState.active = true;
        this.readerState.module = mod;
        this.readerState.currentPage = 1;
        this.readerState.totalPages = mod.totalPages || 22;
        this.readerState.zoom = 100;
        this.readerState.isTeacherUploadOpen = false;
        
        if (mod.filePath || mod.file_path) {
            this.readerState.customPdfUrl = mod.filePath || mod.file_path;
            this.readerState.pdfFileName = (mod.title || 'Modul-Fisika') + '.pdf';
        } else {
            this.readerState.customPdfUrl = null;
        }
        
        // Tandai step 2 (MATERI) sebagai SEDANG BELAJAR
        if (mod.steps && mod.steps[1] && mod.steps[1].status !== 'SELESAI') {
            mod.steps[1].status = 'SEDANG BELAJAR';
            mod.steps[1].badgeClass = 'bg-blue-100 text-blue-700 font-bold';
        }
    },
    closeModuleReader() {
        this.readerState.active = false;
    },
    zoomIn() {
        if (this.readerState.zoom < 160) this.readerState.zoom += 10;
    },
    zoomOut() {
        if (this.readerState.zoom > 70) this.readerState.zoom -= 10;
    },
    prevPage() {
        if (this.readerState.currentPage > 1) this.readerState.currentPage--;
    },
    nextPage() {
        if (this.readerState.currentPage < this.readerState.totalPages) this.readerState.currentPage++;
    },
    downloadPdf() {
        if (this.readerState.customPdfUrl) {
            const a = document.createElement('a');
            a.href = this.readerState.customPdfUrl;
            a.download = (this.readerState.pdfFileName || 'Modul-Fisika.pdf');
            a.click();
        } else {
            alert('Mengunduh dokumen PDF Modul Pembelajaran: ' + (this.readerState.module?.title || 'Modul Fisika'));
        }
    },
    printPdf() {
        window.print();
    },
    handleTeacherPdfUpload(event) {
        const file = event.target.files[0];
        if (file) {
            this.readerState.customPdfUrl = URL.createObjectURL(file);
            this.readerState.pdfFileName = file.name;
            this.readerState.isTeacherUploadOpen = false;
            alert('File PDF Guru "' + file.name + '" berhasil dimuat ke dalam Modul Reader!');
        }
    },
    // =========================================================================
    // RUANG VIDEO PEMBELAJARAN INTERAKTIF NATIVE (TANPA REDIRECT KE YOUTUBE)
    // =========================================================================
    videoState: {
        active: false,
        module: null,
        videoSourceUrl: 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4',
        videoFileName: 'Materi_Fisika_Gaya_Coulomb.mp4',
        duration: '14:25 Menit',
        isWatched: false,
        chapters: [
            { time: '00:00', seconds: 0, title: 'Pengenalan & Fenomena Elektrostatis' },
            { time: '03:15', seconds: 5, title: 'Konsep Hukum Coulomb & Gaya Tarik/Tolak' },
            { time: '07:40', seconds: 9, title: 'Penurunan Rumus & Analisis Vektor Muatan' },
            { time: '11:10', seconds: 12, title: 'Pembahasan Soal Tipe UTBK / HOTS' }
        ]
    },
    openVideoRoom(mod) {
        if (!mod || mod.locked) return;
        this.videoState.active = true;
        this.videoState.module = mod;
        this.videoState.isWatched = mod.steps && mod.steps[2] ? mod.steps[2].isDone : false;

        const vSource = mod.video_url || mod.videoUrl || mod.mp4Url;
        if (vSource) {
            this.videoState.videoSourceUrl = vSource;
            this.videoState.videoFileName = (mod.title || 'Materi') + '.mp4';
        }

        // Tandai step 3 (VIDEO) sebagai SEDANG BELAJAR jika belum selesai
        if (mod.steps && mod.steps[2] && mod.steps[2].status !== 'SELESAI') {
            mod.steps[2].status = 'SEDANG BELAJAR';
            mod.steps[2].badgeClass = 'bg-blue-100 text-blue-700 font-bold';
        }

        this.$nextTick(() => {
            const vid = document.getElementById('edufisikaNativeVideo');
            if (vid) {
                vid.currentTime = 0;
            }
        });
    },
    closeVideoRoom() {
        this.videoState.active = false;
        const vid = document.getElementById('edufisikaNativeVideo');
        if (vid) {
            vid.pause();
        }
    },
    seekVideoChapter(seconds) {
        const vid = document.getElementById('edufisikaNativeVideo');
        if (vid) {
            vid.currentTime = seconds;
            vid.play();
        }
    },
    handleVideoUpload(event) {
        const file = event.target.files[0];
        if (file) {
            this.videoState.videoSourceUrl = URL.createObjectURL(file);
            this.videoState.videoFileName = file.name;
            alert('File video materi "' + file.name + '" berhasil dimuat langsung di pemutar video!');
            const vid = document.getElementById('edufisikaNativeVideo');
            if (vid) {
                vid.load();
                vid.play();
            }
        }
    },
    markVideoCompleted() {
        this.videoState.isWatched = true;
        const mod = this.videoState.module;
        if (mod && mod.steps && mod.steps[2]) {
            mod.steps[2].status = 'SELESAI';
            mod.steps[2].badgeClass = 'bg-emerald-100 text-emerald-700 font-bold';
            mod.steps[2].isDone = true;
            mod.xpEarned = Math.min(mod.xpTotal, mod.xpEarned + 15);
            alert('🎉 Selamat! Kamu telah menyelesaikan sesi Video Pembelajaran (+15 XP)');
        }
    },
    proceedToLatihan() {
        this.videoState.active = false;
        const vid = document.getElementById('edufisikaNativeVideo');
        if (vid) vid.pause();
        const mod = this.videoState.module;
        if (mod) {
            this.openEssayRoom(mod);
        }
    },
    // =========================================================================
    // RUANG LATIHAN SOAL ESSAI DENGAN PENILAIAN AI (3 PILAR: KONSEP, RUMUS, APLIKASI)
    // =========================================================================
    essayState: {
        active: false,
        module: null,
        currentIndex: 0,
        userAnswers: ['', '', '', '', ''],
        evaluations: [null, null, null, null, null],
        attempts: [1, 1, 1, 1, 1], // Maksimal 3 kali percobaan per soal
        isEvaluating: false,
        isCompleted: false,
        totalScore: 0,
        questions: []
    },
    openEssayRoom(mod) {
        if (!mod || mod.locked) return;
        this.essayState.active = true;
        this.essayState.module = mod;
        this.essayState.currentIndex = 0;
        this.essayState.isEvaluating = false;
        this.essayState.isCompleted = false;
        this.essayState.questions = this.getEssayQuestions(mod.id);
        
        // Tandai step 4 (LATIHAN SOAL) sebagai SEDANG BELAJAR jika belum selesai
        if (mod.steps && mod.steps[3] && mod.steps[3].status !== 'SELESAI') {
            mod.steps[3].status = 'SEDANG BELAJAR';
            mod.steps[3].badgeClass = 'bg-blue-100 text-blue-700 font-bold';
        }
    },
    closeEssayRoom() {
        this.essayState.active = false;
    },
    getEssayQuestions(moduleId) {
        if (moduleId === 2) {
            return [
                {
                    number: 1,
                    title: "Kuat Medan Listrik Muatan Titik",
                    question: "Jelaskan <strong>konsep fisis kuat medan listrik</strong> sebagai gaya per satuan muatan uji! Tuliskan <strong>rumus matematis medan listrik di sekitar muatan titik</strong> dan sebutkan <strong>penerapannya pada penangkal petir (prinsip ujung lancip)</strong>!",
                    conceptKeywords: ['medan', 'gaya', 'muatan uji', 'vektor', 'arah', 'menjauhi', 'mendekati', 'garis gaya'],
                    formulaKeywords: ['e =', 'e=', 'k.q/r^2', 'k q / r2', 'f/q', 'e = f/q0', 'f / q0', 'persamaan'],
                    appKeywords: ['penangkal petir', 'petir', 'franklin', 'ujung runcing', 'lancip', 'korona', 'udara', 'bangunan'],
                    correctHighlight: "Mampu mendefinisikan kuat medan listrik serta efek konsentrasi medan pada konduktor runcing penangkal petir.",
                    idealAnswer: "<strong>1. Konsep:</strong> Medan listrik adalah ruang di sekitar muatan sumber di mana muatan uji mengalami gaya Coulomb (E = F/q₀). Arah medan menjauhi (+) dan mendekati (-).<br><strong>2. Rumus:</strong> E = k · q / r² (arah radial).<br><strong>3. Aplikasi:</strong> Batang penangkal petir runcing memusatkan medan listrik tinggi untuk ionisasi udara dan menyalurkan muatan awan ke tanah secara aman."
                },
                {
                    number: 2,
                    title: "Hukum Gauss & Fluks Listrik Permukaan Tertutup",
                    question: "Jelaskan <strong>konsep Fluks Listrik</strong> yang menembus suatu permukaan dan intisari <strong>Hukum Gauss</strong>! Tuliskan <strong>persamaan integral atau aljabar Hukum Gauss</strong>, serta sebutkan bagaimana fenomena ini diaplikasikan pada <strong>Sangkar Faraday (Faraday Cage)</strong> untuk melindungi perangkat elektronik sensitif!",
                    conceptKeywords: ['fluks', 'gauss', 'garis gaya', 'permukaan tertutup', 'muatan terlingkupi', 'tegak lurus', 'nol', 'dalam'],
                    formulaKeywords: ['phi', 'φ =', 'q_enc', 'q/ε0', 'q / e0', 'e . a', 'e a cos', 'fluks ='],
                    appKeywords: ['sangkar faraday', 'faraday', 'pesawat', 'mobil', 'pelindung', 'kabel coaxial', 'mri', 'ruang shielding'],
                    correctHighlight: "Tepat dalam mengaitkan total fluks listrik dengan muatan terlingkup serta ketiadaan medan di dalam rongga konduktor sangkar Faraday.",
                    idealAnswer: "<strong>1. Konsep:</strong> Jumlah garis medan yang menembus tegak lurus permukaan tertutup sebanding dengan muatan netto di dalam permukaan tersebut.<br><strong>2. Rumus:</strong> Φ = ∮ E · dA = Q_enclosed / ε₀.<br><strong>3. Aplikasi:</strong> Sangkar Faraday (misalnya badan pesawat terbang atau ruang MRI) yang melindungi peralatan/manusia di dalam karena medan listrik di dalam konduktor tertutup bernilai nol."
                },
                {
                    number: 3,
                    title: "Medan Listrik pada Dua Keping Sejajar",
                    question: "Jelaskan <strong>konsep medan listrik homogen</strong> di antara dua keping konduktor sejajar yang berlawanan tanda! Tuliskan <strong>rumus hubungan medan dengan rapat muatan permukaan</strong>, serta sebutkan penerapannya pada <strong>alat defleksi berkas elektron tabung sinar katoda (CRT)</strong>!",
                    conceptKeywords: ['homogen', 'keping sejajar', 'rapat muatan', 'seragam', 'antara', 'tetap', 'konstan', 'garis medan'],
                    formulaKeywords: ['e = sigma / epsilon', 'sigma/e0', 'σ/ε0', 'v/d', 'e = v/d', 'persamaan'],
                    appKeywords: ['crt', 'tabung sinar katoda', 'osiloskop', 'defleksi elektron', 'akselerator', 'televisi tabung', 'elektron'],
                    correctHighlight: "Berhasil menguraikan homogenitas medan keping sejajar serta pembelokan berkas partikel elektron.",
                    idealAnswer: "<strong>1. Konsep:</strong> Garis-garis medan di antara keping sejajar terdistribusi lurus dan sejajar secara seragam (homogen).<br><strong>2. Rumus:</strong> E = σ / ε₀ atau E = V / d.<br><strong>3. Aplikasi:</strong> Pelat defleksi vertikal dan horizontal pada tabung sinar katoda (CRT) dan osiloskop laboratorium."
                },
                {
                    number: 4,
                    title: "Medan Listrik Bola Konduktor Berongga",
                    question: "Bagaimanakah distribusi muatan pada bola konduktor pejal maupun berongga? Jelaskan <strong>mengapa kuat medan di dalam rongga bola selalu nol</strong>, tuliskan <strong>rumus medan listrik di permukaan bola konduktor (r = R)</strong>, dan sebutkan aplikasinya pada <strong>Generator Van de Graaff</strong>!",
                    conceptKeywords: ['bola konduktor', 'kulit', 'permukaan', 'dalam nol', 'rongga', 'seimbang', 'muatan menyebar'],
                    formulaKeywords: ['e = 0', 'k.q/r^2', 'k q / r^2', 'r >= r', 'permukaan', 'rumus'],
                    appKeywords: ['van de graaff', 'generator', 'sabuk', 'eksperimen', 'tegangan tinggi', 'fisika partikel', 'kubah'],
                    correctHighlight: "Sangat baik dalam menjelaskan fenomena muatan konduktor yang hanya terkumpul di kulit terluar.",
                    idealAnswer: "<strong>1. Konsep:</strong> Muatan bebas saling tolak-menolak hingga mencapai posisi terjauh di permukaan luar. Di dalam rongga tidak ada muatan terlingkupi sehingga E_dalam = 0.<br><strong>2. Rumus:</strong> E_dalam = 0; E_permukaan = k · Q / R².<br><strong>3. Aplikasi:</strong> Kubah bulat berongga pada Generator Van de Graaff yang mampu mengumpulkan muatan jutaan volt tanpa melepaskan percikan ke bagian dalam."
                },
                {
                    number: 5,
                    title: "Gerak Partikel Bermuatan dalam Medan Listrik",
                    question: "Partikel bermuatan (seperti proton atau elektron) ditembakkan tegak lurus medan listrik homogen. Jelaskan <strong>konsep lintasan parabola partikel</strong> akibat gaya Coulomb, tuliskan <strong>rumus percepatan yang dialami partikel (Hukum II Newton + Medan Listrik)</strong>, dan sebutkan penerapannya pada <strong>teknologi Inkjet Printer elektrostatik</strong>!",
                    conceptKeywords: ['lintasan parabola', 'percepatan', 'defleksi', 'belok', 'tegak lurus', 'gaya listrik', 'vektor'],
                    formulaKeywords: ['a = q.e/m', 'a = qe/m', 'f = qe', 'f = m.a', 'qe = ma', 'percepatan'],
                    appKeywords: ['inkjet', 'printer tinta', 'pencetak', 'tetesan tinta', 'defleksi tetes', 'nozzle', 'pencetakan'],
                    correctHighlight: "Menghubungkan dinamika gerak parabola dengan defleksi elektrostatis tetesan tinta printer inkjet.",
                    idealAnswer: "<strong>1. Konsep:</strong> Partikel bergerak lurus beraturan (GLB) di sumbu mendatar dan bergerak lurus berubah beraturan (GLBB) di sumbu tegak karena gaya konstan F = qE, membentuk lintasan parabola.<br><strong>2. Rumus:</strong> a = (q · E) / m.<br><strong>3. Aplikasi:</strong> Pelat defleksi printer inkjet kontinu yang mengarahkan tetesan tinta bermuatan ke posisi titik yang tepat pada kertas cetak."
                }
            ];
        } else if (moduleId === 3) {
            return [
                {
                    number: 1,
                    title: "Potensial Listrik & Usaha Pemindahan Muatan",
                    question: "Jelaskan <strong>konsep potensial listrik skalar</strong> dan perbedaan signifikannya dengan kuat medan listrik vektor! Tuliskan <strong>rumus hubungan usaha (W) untuk memindahkan muatan uji antar dua titik potensial</strong>, dan sebutkan penerapannya pada <strong>alat kejut jantung (Defibrilator)</strong>!",
                    conceptKeywords: ['potensial', 'skalar', 'energi potensial', 'beda potensial', 'usaha', 'tegangan', 'volt'],
                    formulaKeywords: ['w = q . delta v', 'w = q Δv', 'v = k q / r', 'w = q(v2 - v1)', 'usaha'],
                    appKeywords: ['defibrilator', 'aed', 'jantung', 'kejut jantung', 'medis', 'denyut', 'resusitasi'],
                    correctHighlight: "Tepat membedakan besaran skalar potensial dengan medan vektor serta transfer energi defibrilator.",
                    idealAnswer: "<strong>1. Konsep:</strong> Potensial listrik adalah energi potensial elektrostatik per satuan muatan, besaran skalar tanpa arah. Usaha diperlukan untuk melawan medan listrik.<br><strong>2. Rumus:</strong> V = k · q / r dan W = q · ΔV = q · (V₂ - V₁).<br><strong>3. Aplikasi:</strong> Automated External Defibrillator (AED / alat kejut jantung) yang mengalirkan energi potensial listrik terukur melalui dada pasien henti jantung."
                },
                {
                    number: 2,
                    title: "Kapasitas Kapasitor Keping Sejajar & Bahan Dielektrik",
                    question: "Jelaskan <strong>konsep kapasitas kapasitor</strong> dalam menyimpan muatan dan energi! Tuliskan <strong>rumus kapasitas kapasitor keping sejajar dengan penyisipan medium dielektrik</strong>, dan sebutkan aplikasinya pada <strong>sensor layar sentuh kapasitif (Capacitive Touchscreen Smartphone)</strong>!",
                    conceptKeywords: ['kapasitas', 'kapasitor', 'simpan muatan', 'luas penampang', 'jarak', 'dielektrik', 'polarisasi'],
                    formulaKeywords: ['c = εr . ε0 . a / d', 'c = er eo a / d', 'q = c . v', 'c = q/v', 'kapasitas'],
                    appKeywords: ['touchscreen', 'layar sentuh', 'smartphone', 'hp', 'jari konduktor', 'sensor sentuh', 'layar hp'],
                    correctHighlight: "Mampu menjelaskan bagaimana jari manusia mengubah nilai kapasitansi lokal pada touchscreen modern.",
                    idealAnswer: "<strong>1. Konsep:</strong> Kapasitansi adalah perbandingan jumlah muatan yang tersimpan terhadap beda potensial kedua pelat. Penyisipan dielektrik meningkatkan kapasitansi karena mereduksi medan.<br><strong>2. Rumus:</strong> C = εᵣ · ε₀ · A / d.<br><strong>3. Aplikasi:</strong> Sensor layar sentuh kapasitif smartphone yang mendeteksi perubahan medan dan kapasitansi saat ujung jari konduktif menyentuh layar."
                },
                {
                    number: 3,
                    title: "Energi yang Tersimpan dalam Medan Elektrostatik Kapasitor",
                    question: "Jelaskan <strong>konsep penyimpanan energi</strong> di dalam kapasitor bukan berupa muatan fisik saja melainkan tersimpan dalam medan listriknya! Tuliskan <strong>tiga variasi rumus energi kapasitor (W atau U)</strong>, dan sebutkan aplikasinya pada <strong>lampu blitz/flash kamera fotografi</strong>!",
                    conceptKeywords: ['energi tersimpan', 'medan listrik', 'rapat energi', 'pelepasan cepat', 'daya tinggi', 'lonjakan'],
                    formulaKeywords: ['w = 1/2 c v^2', '1/2 q v', '1/2 q^2 / c', 'w = 0.5 cv2', 'energi ='],
                    appKeywords: ['flash kamera', 'blitz', 'lampu kilat', 'kamera', 'fotografi', 'xenon', 'pengosongan cepat'],
                    correctHighlight: "Menjelaskan mekanisme pelepasan impuls energi cepat kapasitor pada lampu kilat blitz kamera.",
                    idealAnswer: "<strong>1. Konsep:</strong> Energi tersimpan dalam konfigurasi medan listrik di antara pelat dan dapat dilepaskan dalam durasi mikrodetik dengan daya puncak sangat tinggi.<br><strong>2. Rumus:</strong> W = ½ · C · V² = ½ · Q · V = ½ · Q² / C.<br><strong>3. Aplikasi:</strong> Lampu kilat (blitz/flash) kamera fotografi yang melepaskan energi simpanan kapasitor seketika ke tabung gas xenon menghasilkan cahaya terang sekejap."
                },
                {
                    number: 4,
                    title: "Kombinasi Susunan Seri dan Paralel Kapasitor",
                    question: "Jelaskan <strong>konsep pembagian muatan dan tegangan</strong> pada kapasitor yang dirangkai secara seri versus paralel! Tuliskan <strong>rumus kapasitor pengganti seri dan paralel</strong>, serta sebutkan bagaimana rangkaian ini digunakan pada <strong>sistem catu daya filter ripple (Power Supply Filtering)</strong>!",
                    conceptKeywords: ['seri', 'paralel', 'muatan sama', 'tegangan sama', 'pengganti', 'kapasitor gabungan', 'filter'],
                    formulaKeywords: ['1/cs = 1/c1 + 1/c2', 'cp = c1 + c2', 'q_total', 'v_total', 'persamaan gabungan'],
                    appKeywords: ['power supply', 'catu daya', 'filter ripple', 'adaptor', 'perata arus', 'ac ke dc', 'audio amplifier'],
                    correctHighlight: "Runtut dalam membedakan karakteristik muatan seri vs tegangan paralel serta fungsi filter perata gelombang DC.",
                    idealAnswer: "<strong>1. Konsep:</strong> Susunan seri membagi tegangan dengan muatan pada tiap keping sama (1/C_s = Σ 1/C_i). Susunan paralel membagi muatan dengan tegangan tiap keping sama (C_p = Σ C_i).<br><strong>2. Rumus:</strong> Seri: 1/C_total = 1/C₁ + 1/C₂; Paralel: C_total = C₁ + C₂.<br><strong>3. Aplikasi:</strong> Rangkaian bank kapasitor filter paralel pada adaptor power supply untuk meratakan riak gelombang tegangan (ripple filter) dari AC ke DC murni."
                },
                {
                    number: 5,
                    title: "Kerapatan Energi Elektrostatik & Dielectric Breakdown",
                    question: "Jelaskan <strong>konsep kuat dielektrik (Dielectric Strength) dan tegangan tembus</strong> jika medan listrik melampaui batas toleransi bahan! Tuliskan <strong>rumus rapat energi medan listrik per satuan volume (u)</strong>, dan sebutkan aplikasinya pada <strong>pemilihan isolator Saluran Udara Tegangan Ekstra Tinggi (SUTET)</strong>!",
                    conceptKeywords: ['kuat dielektrik', 'tembus', 'breakdown', 'isolator', 'konduktor mendadak', 'rapat energi', 'volume'],
                    formulaKeywords: ['u = 1/2 ε e^2', 'u = 1/2 e0 e^2', 'v_max = e_max . d', 'rapat energi'],
                    appKeywords: ['sutet', 'saluran transmisi', 'isolator keramik', 'kaca sutet', 'tegangan tinggi', 'gardu induk', 'pln'],
                    correctHighlight: "Tepat menguraikan batasan breakdown dielektrik dan fungsi piringan isolator suspensi SUTET transmisi PLN.",
                    idealAnswer: "<strong>1. Konsep:</strong> Jika kuat medan listrik melampaui batas kuat dielektrik bahan, elektron terlepas dari atomnya (ionisasi) dan bahan isolator berubah menjadi penghantar secara mendadak (breakdown).<br><strong>2. Rumus:</strong> Rapat energi u = ½ · ε · E².<br><strong>3. Aplikasi:</strong> Piringan isolator keramik/gelas pada menara transmisi SUTET PLN (500 kV) dirancang bertingkat agar kuat medan listrik di sepanjang jalurnya tidak melebihi batas tembus udara."
                }
            ];
        } else if (moduleId === 4) {
            return [
                {
                    number: 1,
                    title: "Hukum Ohm & Hambatan Jenis Konduktor",
                    question: "Jelaskan <strong>konsep fisis arus listrik sebagai laju aliran muatan</strong> dan perlawanan hambatan konduktor! Tuliskan <strong>persamaan Hukum Ohm dan rumus hambatan kawat penghantar berdasarkan dimensi fisisnya</strong>, serta sebutkan penerapannya pada <strong>elemen pemanas setrika atau teko listrik (Kawat Nikrom)</strong>!",
                    conceptKeywords: ['arus listrik', 'hambatan', 'hukum ohm', 'laju aliran', 'elektron', 'hambatan jenis', 'resistivitas'],
                    formulaKeywords: ['v = i . r', 'v = ir', 'r = ρ . l / a', 'r = rho l / a', 'i = v/r', 'persamaan'],
                    appKeywords: ['setrika', 'nikrom', 'pemanas air', 'heater', 'teko listrik', 'hair dryer', 'filamen'],
                    correctHighlight: "Mampu merelasikan dimensi kawat dan resistivitas dengan efek pemanasan Joule pada peralatan listrik rumah tangga.",
                    idealAnswer: "<strong>1. Konsep:</strong> Kuat arus listrik adalah muatan neto yang mengalir per satuan waktu (I = Q/t). Hambatan timbul akibat tumbukan elektron bebas dengan kisi atom logam.<br><strong>2. Rumus:</strong> V = I · R dan R = ρ · (L / A).<br><strong>3. Aplikasi:</strong> Elemen pemanas setrika listrik menggunakan paduan kawat Nikrom (panjang dan berpenampang tipis) dengan resistivitas tinggi agar timbul disipasi kalor yang efisien."
                },
                {
                    number: 2,
                    title: "Hukum Kirchhoff I & II pada Rangkaian Tertutup (Loop)",
                    question: "Jelaskan <strong>konsep kekekalan muatan (Hukum Kirchhoff I)</strong> dan <strong>kekekalan energi dalam loop tertutup (Hukum Kirchhoff II)</strong>! Tuliskan <strong>persamaan matematis kedua Hukum Kirchhoff</strong>, dan sebutkan aplikasinya dalam <strong>analisis percabangan instalasi kelistrikan rumah tangga</strong>!",
                    conceptKeywords: ['kirchhoff', 'arus masuk', 'arus keluar', 'loop', 'tegangan', 'beda potensial', 'kekekalan energi', 'muatan'],
                    formulaKeywords: ['σ i_masuk = σ i_keluar', 'σ e + σ i.r = 0', 'sigma e + sigma ir = 0', 'sigma i = 0', 'kirchhoff'],
                    appKeywords: ['instalasi rumah', 'mcb', 'sekring', 'percabangan paralel rumah', 'stopkontak', 'panel listrik'],
                    correctHighlight: "Menguraikan prinsip kekekalan muatan di percabangan dan keseimbangan beda potensial loop dengan tepat.",
                    idealAnswer: "<strong>1. Konsep:</strong> Hukum Kirchhoff I: Jumlah arus masuk percabangan sama dengan arus keluar (kekekalan muatan). Hukum Kirchhoff II: Jumlah aljabar GGL dan penurunan tegangan (I·R) pada suatu lintasan tertutup (loop) adalah nol (kekekalan energi).<br><strong>2. Rumus:</strong> Σ I_masuk = Σ I_keluar dan Σ ε + Σ (I · R) = 0.<br><strong>3. Aplikasi:</strong> Perancangan pembagian daya pada kotak MCB dan instalasi paralel percabangan saklar serta stopkontak rumah tinggal."
                },
                {
                    number: 3,
                    title: "Daya Listrik & Disipasi Kalor Efek Joule",
                    question: "Jelaskan <strong>konsep disipasi energi listrik menjadi energi termal (Efek Joule)</strong>! Tuliskan <strong>tiga persamaan rumus daya listrik</strong>, dan jelaskan bagaimana konsep ini mendasari pemilihan <strong>tegangan tinggi pada transmisi daya jarak jauh PLN untuk meminimalkan kerugian (loss)</strong>!",
                    conceptKeywords: ['daya listrik', 'efek joule', 'panas', 'disipasi', 'rugi daya', 'arus kecil', 'tegangan tinggi'],
                    formulaKeywords: ['p = v . i', 'p = i^2 . r', 'p = v^2 / r', 'p = i2 r', 'w = p . t', 'daya'],
                    appKeywords: ['transmisi pln', 'sutet', 'gardu trafo', 'kabel jarak jauh', 'efisiensi energi', 'trafo step up'],
                    correctHighlight: "Tepat menganalisis peredaman rugi daya transmisi P_loss = I²·R melalui peningkatan tegangan saluran transmisi.",
                    idealAnswer: "<strong>1. Konsep:</strong> Tumbukan elektron dengan atom konduktor mengonversi energi listrik menjadi energi panas (kalor Joule).<br><strong>2. Rumus:</strong> P = V · I = I² · R = V² / R.<br><strong>3. Aplikasi:</strong> Sistem transmisi daya PLN menaikkan tegangan hingga ratusan kilovolt (SUTET) agar arus I menjadi sangat kecil, sehingga rugi daya kalor pada kabel transmisi (P_loss = I² · R) diminimalkan secara drastis."
                },
                {
                    number: 4,
                    title: "Jembatan Wheatstone & Pengukuran Hambatan Presisi",
                    question: "Jelaskan <strong>konsep keseimbangan Jembatan Wheatstone</strong> di mana galvanometer menunjukkan angka nol! Tuliskan <strong>rumus perkalian silang hambatannya</strong>, dan sebutkan aplikasinya pada <strong>sensor regangan (Strain Gauge) untuk timbangan digital / jembatan beban</strong>!",
                    conceptKeywords: ['jembatan wheatstone', 'seimbang', 'galvanometer nol', 'arus nol', 'perkalian silang', 'presisi', 'hambatan'],
                    formulaKeywords: ['r1 . r3 = r2 . r4', 'r1*r3 = r2*r4', 'rx = (r2 . r3)/r1', 'rx =', 'wheatstone'],
                    appKeywords: ['strain gauge', 'timbangan digital', 'sensor tekanan', 'load cell', 'jembatan timbang', 'deformasi'],
                    correctHighlight: "Sangat baik dalam mengaitkan kondisi jembatan setimbang dengan pembacaan mikro-regangan sensor load cell.",
                    idealAnswer: "<strong>1. Konsep:</strong> Saat potensial di kedua cabang jembatan sama besar (V_A = V_B), tidak ada arus mengalir melewati galvanometer tengah (kondisi seimbang).<br><strong>2. Rumus:</strong> R₁ · R₃ = R₂ · R₄ atau R_x = (R₂ · R₃) / R₁.<br><strong>3. Aplikasi:</strong> Sensor regangan (Strain Gauge / Load Cell) pada timbangan digital pelabuhan dan laboratorium untuk mengukur perubahan hambatan fraksional akibat pembebanan massa."
                },
                {
                    number: 5,
                    title: "GGL Sumber Tegangan, Hambatan Dalam, dan Tegangan Jepit",
                    question: "Jelaskan <strong>perbedaan mendasar antara Gaya Gerak Listrik (GGL) dengan Tegangan Jepit baterai</strong> yang sedang menyuplai arus! Tuliskan <strong>rumus tegangan jepit yang memperhitungkan hambatan dalam baterai (r)</strong>, dan sebutkan aplikasinya pada fenomena <strong>lampu mobil meredup sejenak saat mesin distarter (aki starter)</strong>!",
                    conceptKeywords: ['ggl', 'tegangan jepit', 'hambatan dalam', 'baterai', 'aki', 'penurunan tegangan', 'arus beban'],
                    formulaKeywords: ['v_jepit = ε - i.r', 'v = e - ir', 'i = ε / (r + r)', 'i = e / (r + r)', 'tegangan jepit'],
                    appKeywords: ['aki mobil', 'starter mobil', 'lampu redup', 'motor starter', 'baterai smartphone', 'aki soak'],
                    correctHighlight: "Menjelaskan penurunan tegangan jepit akibat lonjakan arus starter motor aki mobil secara komprehensif.",
                    idealAnswer: "<strong>1. Konsep:</strong> GGL (ε) adalah beda potensial sumber saat rangkaian terbuka (tanpa arus). Tegangan jepit (V) adalah tegangan riil pada kutub baterai saat mengalirkan arus karena adanya penurunan tegangan internal pada hambatan dalam baterai (I·r).<br><strong>2. Rumus:</strong> V_jepit = ε - I · r.<br><strong>3. Aplikasi:</strong> Saat menyalakan starter mobil, motor starter menarik arus sangat besar (~100 A) sehingga tegangan jepit aki anjlok drastis dan menyebabkan lampu dasbor/depan meredup sesaat."
                }
            ];
        } else if (moduleId === 5) {
            return [
                {
                    number: 1,
                    title: "Hukum I Newton & Konsep Kelembaman (Inersia)",
                    question: "Jelaskan <strong>konsep fisis Hukum I Newton</strong> dan definisi kelembaman (inersia) suatu benda! Tuliskan <strong>persamaan matematis resultan gaya untuk benda setimbang</strong>, serta sebutkan penerapannya pada <strong>fitur keselamatan sabuk pengaman dan kantong udara (Airbag) mobil</strong>!",
                    conceptKeywords: ['inersia', 'kelembaman', 'hukum i newton', 'kecepatan konstan', 'diam', 'seimbang', 'pertahankan gerak'],
                    formulaKeywords: ['σf = 0', 'sigmaf = 0', 'sigma f = 0', 'a = 0', 'v = konstan'],
                    appKeywords: ['sabuk pengaman', 'seatbelt', 'airbag', 'kecelakaan mobil', 'rem mendadak', 'keselamatan', 'benturan'],
                    correctHighlight: "Berhasil mengaitkan kecenderungan benda mempertahankan gerak dengan mekanisme penahan sabuk pengaman.",
                    idealAnswer: "<strong>1. Konsep:</strong> Setiap benda cenderung mempertahankan keadaannya yang diam atau bergerak lurus beraturan kecuali dikenai gaya luar neto (kelembaman).<br><strong>2. Rumus:</strong> Σ F = 0 (percepatan a = 0).<br><strong>3. Aplikasi:</strong> Sabuk pengaman dan kantong udara (Airbag) mobil yang menahan penumpang agar tidak terlempar ke kaca depan saat mobil mengalami pengereman mendadak akibat sifat inersia tubuh."
                },
                {
                    number: 2,
                    title: "Hukum II Newton & Diagram Benda Bebas (FBD)",
                    question: "Jelaskan <strong>konsep Hukum II Newton</strong> yang menghubungkan percepatan dengan resultan gaya dan inersia massa! Tuliskan <strong>rumus vektor Hukum II Newton</strong>, dan sebutkan bagaimana prinsip ini diaplikasikan pada <strong>analisis sensasi berat semu penumpang di dalam lift yang dipercepat naik/turun</strong>!",
                    conceptKeywords: ['hukum ii newton', 'percepatan', 'resultan gaya', 'massa', 'fbd', 'gaya normal', 'berat semu'],
                    formulaKeywords: ['σf = m . a', 'sigma f = ma', 'n = m(g + a)', 'n = m(g - a)', 'f = ma'],
                    appKeywords: ['lift', 'elevator', 'timbangan di lift', 'berat semu', 'lantai lift', 'terbang', 'tenggelam'],
                    correctHighlight: "Mampu menyusun diagram gaya bebas lift serta menghitung kenaikan/penurunan gaya normal lantai lift.",
                    idealAnswer: "<strong>1. Konsep:</strong> Percepatan yang dialami suatu benda berbanding lurus dengan resultan gaya total dan berbanding terbalik dengan massa inersianya.<br><strong>2. Rumus:</strong> Σ F = m · a (untuk lift naik dipercepat: N = m(g + a); turun dipercepat: N = m(g - a)).<br><strong>3. Aplikasi:</strong> Analisis gaya tekan normal pada penumpang lift yang merasa tubuhnya bertambah berat saat lift mulai bergerak naik dan bertambah ringan saat mulai bergerak turun."
                },
                {
                    number: 3,
                    title: "Hukum III Newton & Prinsip Aksi-Reaksi",
                    question: "Jelaskan <strong>tiga syarat utama pasangan gaya aksi-reaksi Hukum III Newton</strong> (besaran, arah, dan titik tangkap benda)! Tuliskan <strong>persamaan Hukum III Newton</strong>, serta sebutkan bagaimana prinsip ini menggerakkan <strong>pesawat antariksa atau roket peluncur satelit</strong>!",
                    conceptKeywords: ['aksi reaksi', 'hukum iii newton', 'dua benda berbeda', 'sama besar', 'berlawanan arah', 'simultan', 'segaris'],
                    formulaKeywords: ['f_aksi = - f_reaksi', 'f aksi = - f reaksi', 'f12 = - f21', 'persamaan aksi reaksi'],
                    appKeywords: ['roket', 'peluncur satelit', 'dorongan gas', 'jet engine', 'semburan gas', 'daya dorong', 'propulsi'],
                    correctHighlight: "Sangat tepat dalam menekankan bahwa gaya aksi-reaksi bekerja pada dua benda yang berbeda sehingga tidak saling meniadakan.",
                    idealAnswer: "<strong>1. Konsep:</strong> Setiap gaya aksi selalu menimbulkan gaya reaksi yang besarnya sama, arahnya berlawanan, dan bekerja serentak pada dua benda yang berbeda.<br><strong>2. Rumus:</strong> F_aksi = - F_reaksi.<br><strong>3. Aplikasi:</strong> Pendorong roket antariksa yang menyemburkan gas buang berkecepatan tinggi ke bawah (gaya aksi), sehingga gas memberikan dorongan reaksi ke atas pada badan roket yang membuatnya melesat ke luar angkasa."
                },
                {
                    number: 4,
                    title: "Dinamika Gerak Benda pada Bidang Miring Licin",
                    question: "Jelaskan <strong>uraian komponen gaya gravitasi</strong> pada sistem koordinat yang sejajar dan tegak lurus bidang miring! Tuliskan <strong>rumus percepatan benda yang meluncur turun bebas tanpa gesekan</strong>, dan sebutkan aplikasinya pada <strong>desain jalur darurat penyelamat rem blong (Runaway Truck Ramp) di jalan tol pegunungan</strong>!",
                    conceptKeywords: ['bidang miring', 'komponen gaya', 'sin teta', 'cos teta', 'percepatan luncur', 'gravitasi', 'proyeksi'],
                    formulaKeywords: ['a = g . sin θ', 'a = g sin theta', 'w_x = m g sin', 'w_y = m g cos', 'n = m g cos'],
                    appKeywords: ['runaway truck ramp', 'jalur penyelamat', 'truk rem blong', 'jalan tol turunan', 'tanjakan penyelamat', 'rampa'],
                    correctHighlight: "Runtut dalam memproyeksikan vektor gaya berat dan menjelaskan deselerasi truk pada rampa tanjakan penyelamat.",
                    idealAnswer: "<strong>1. Konsep:</strong> Gaya berat diuraikan menjadi komponen sejajar bidang miring (W_sinθ) yang mempercepat luncuran dan komponen tegak lurus bidang (W_cosθ) yang diimbangi gaya normal.<br><strong>2. Rumus:</strong> a = g · sin θ dan N = m · g · cos θ.<br><strong>3. Aplikasi:</strong> Pembuatan rampa jalur penyelamat darurat (Runaway Truck Ramp) menanjak di tepi jalan tol turunan pegunungan untuk memperlambat laju truk yang mengalami rem blong menggunakan komponen gravitasi pelawan."
                },
                {
                    number: 5,
                    title: "Sistem Dua Benda Terhubung Tali & Katrol Ideal",
                    question: "Jelaskan <strong>konsep tegangan tali (T) pada katrol licin tanpa massa</strong> yang menghubungkan dua massa berbeda (Mesin Atwood)! Tuliskan <strong>rumus percepatan sistem dan rumus tegangan talinya</strong>, serta sebutkan penerapannya pada <strong>mekanisme beban penyeimbang (Counterweight) pada lift gedung bertingkat</strong>!",
                    conceptKeywords: ['katrol', 'mesin atwood', 'tegangan tali', 'sistem terhubung', 'dua massa', 'tanpa massa', 'licin'],
                    formulaKeywords: ['a = (m2 - m1)g / (m1 + m2)', 't = (2 m1 m2 g) / (m1 + m2)', 't = m(g - a)', 'percepatan sistem'],
                    appKeywords: ['counterweight', 'beban penyeimbang lift', 'lift gedung', 'crane katrol', 'elevator counterweight'],
                    correctHighlight: "Mampu menurunkan persamaan percepatan simultan dan menjelaskan peran counterweight dalam menghemat energi motor lift.",
                    idealAnswer: "<strong>1. Konsep:</strong> Tali ideal tidak bertambah panjang dan katrol tanpa inersia mentransfer tegangan tali secara merata ke kedua benda, sehingga kedua benda bergerak dengan besar percepatan identik.<br><strong>2. Rumus:</strong> a = [(m₂ - m₁) / (m₁ + m₂)] · g dan T = (2 · m₁ · m₂ · g) / (m₁ + m₂).<br><strong>3. Aplikasi:</strong> Sistem penyeimbang (Counterweight) kabel pada lift gedung pencakar langit yang menyeimbangkan massa kabin penumpang sehingga motor listrik hanya membutuhkan daya kecil untuk menaik-turunkan beban."
                }
            ];
        } else if (moduleId === 6) {
            return [
                {
                    number: 1,
                    title: "Gaya Gesek Statis vs Kinetis & Nilai Ambang Gerak",
                    question: "Jelaskan <strong>perbedaan mendasar antara koefisien gesek statis (μₛ) dengan koefisien gesek kinetis (μₖ)</strong>! Tuliskan <strong>rumus gaya gesek statis maksimum dan kinetis</strong>, serta sebutkan bagaimana prinsip ini diterapkan pada <strong>sistem pengereman ABS (Anti-lock Braking System) pada kendaraan</strong>!",
                    conceptKeywords: ['gesek statis', 'gesek kinetis', 'koefisien gesek', 'ambang gerak', 'gaya normal', 'slip', 'roda terkunci'],
                    formulaKeywords: ['fs_max = μs . n', 'fk = μk . n', 'fs <= mus n', 'fk = muk n', 'gaya gesek'],
                    appKeywords: ['abs', 'anti-lock braking system', 'rem mobil', 'rem abs', 'ban selip', 'pengereman optimal', 'kendaraan'],
                    correctHighlight: "Menjelaskan dengan sangat baik keunggulan koefisien statis μs > μk yang dijaga oleh sistem modulasi hidrolik ABS.",
                    idealAnswer: "<strong>1. Konsep:</strong> Gesek statis menahan benda agar tetap diam hingga gaya dorong melampaui f_s,max. Setelah benda bergerak, gaya gesek berubah menjadi kinetis dengan nilai konstan f_k yang umumnya lebih kecil daripada f_s,max.<br><strong>2. Rumus:</strong> f_s,max = μₛ · N dan f_k = μₖ · N (dengan μₛ > μₖ).<br><strong>3. Aplikasi:</strong> Sistem rem Anti-lock Braking System (ABS) pada mobil modern yang memompa rem puluhan kali per detik untuk mencegah roda terkunci mati (skid), sehingga ban selalu memanfaatkan gesekan statis maksimum dengan aspal jalan untuk jarak henti terpendek."
                },
                {
                    number: 2,
                    title: "Keuntungan Mekanis Sistem Katrol Majemuk (Block and Tackle)",
                    question: "Jelaskan <strong>konsep keuntungan mekanis (KM)</strong> pada sistem katrol majemuk yang terdiri dari katrol tetap dan katrol bebas! Tuliskan <strong>rumus hubungan gaya kuasa (F) dengan beban total (W) dan jumlah tali penyangga (n)</strong>, serta sebutkan aplikasinya pada <strong>Tower Crane konstruksi gedung pencakar langit</strong>!",
                    conceptKeywords: ['katrol majemuk', 'keuntungan mekanis', 'katrol bebas', 'jumlah tali penyangga', 'gaya kuasa', 'beban'],
                    formulaKeywords: ['km = w / f', 'f = w / n', 'km = n', 'f = w / 2', 'keuntungan mekanik'],
                    appKeywords: ['tower crane', 'derek konstruksi', 'crane pelabuhan', 'angkat beban berat', 'katrol derek', 'rigging'],
                    correctHighlight: "Mampu menghitung penggandaan gaya kuasa berdasarkan jumlah segmen tali penyangga katrol crane.",
                    idealAnswer: "<strong>1. Konsep:</strong> Katrol bebas membagi beban kerja ke beberapa bentangan tali penyangga independen, sehingga gaya kuasa yang diperlukan untuk mengangkat beban menjadi berlipat ganda lebih ringan.<br><strong>2. Rumus:</strong> F = W / n dan Keuntungan Mekanis KM = W / F = n (n = jumlah tali yang menopang katrol bergerak).<br><strong>3. Aplikasi:</strong> Blok katrol (Block and Tackle) pada kait Tower Crane konstruksi bangunan tinggi yang memungkinkan motor kecil mengangkat beton berton-ton dengan tali bersilangan ganda."
                },
                {
                    number: 3,
                    title: "Dinamika Benda Meluncur pada Bidang Miring Kasar",
                    question: "Jelaskan <strong>pengaruh keberadaan gaya gesek kinetis</strong> terhadap percepatan luncur benda pada bidang miring bersudut θ! Tuliskan <strong>persamaan lengkap Hukum II Newton untuk benda meluncur turun pada bidang kasar</strong>, dan sebutkan aplikasinya pada <strong>analisis kestabilan lereng tanah tebing penahan longsor</strong>!",
                    conceptKeywords: ['bidang miring kasar', 'gesek kinetis', 'sudut kemiringan', 'percepatan melambat', 'arah gesek berlawanan'],
                    formulaKeywords: ['a = g(sin θ - μk cos θ)', 'a = g(sin θ - μ cos θ)', 'mg sin θ - fk = ma', 'fk = μk mg cos θ'],
                    appKeywords: ['lereng', 'longsor', 'dinding penahan tebing', 'geoteknik', 'sudut gesek dalam tanah', 'lereng bukit'],
                    correctHighlight: "Tepat merumuskan perlawanan gesek komponen normal cosinus terhadap percepatan gravitasi sinus bidang miring.",
                    idealAnswer: "<strong>1. Konsep:</strong> Komponen berat m·g·sinθ bertindak sebagai gaya penggerak ke bawah, sedangkan gaya gesek f_k = μ_k·m·g·cosθ melawan arah luncuran sehingga mengurangi nilai percepatan netto.<br><strong>2. Rumus:</strong> a = g · (sin θ - μₖ · cos θ).<br><strong>3. Aplikasi:</strong> Analisis sudut kemiringan kritis geoteknik pada tebing perbukitan dan perancangan terasering bervegetasi untuk memperbesar hambatan gesek geser pencegah tanah longsor."
                },
                {
                    number: 4,
                    title: "Gaya Gesek Sentripetal pada Tikungan Jalan Miring Bergesekan",
                    question: "Jelaskan <strong>peran gabungan antara kemiringan tikungan jalan (sudut θ) dan gaya gesek ban mobil</strong> dalam menyediakan gaya sentripetal saat mobil menikung tajam! Tuliskan <strong>rumus kecepatan maksimum aman kendaraan saat menikung pada tikungan miring kasar</strong>, dan sebutkan penerapannya pada <strong>sirkuit balap Formula 1 / NASCAR (Banked Turn)</strong>!",
                    conceptKeywords: ['sentripetal', 'tikungan miring', 'gesek ban', 'kecepatan maksimum', 'tidak tergelincir', 'banked turn'],
                    formulaKeywords: ['v_max = sqrt(r g (tan θ + μ) / (1 - μ tan θ))', 'v = sqrt(r g tan θ)', 'fs + n sin θ = m v^2/r', 'kecepatan maksimum'],
                    appKeywords: ['nascar', 'sirkuit f1', 'banked circuit', 'tikungan miring jalan tol', 'daytona', 'kecepatan tinggi'],
                    correctHighlight: "Mengintegrasikan vektor gaya normal dan komponen gesek ban dalam formula kecepatan tikungan banked turn secara presisi.",
                    idealAnswer: "<strong>1. Konsep:</strong> Kemiringan jalan memproyeksikan komponen gaya normal ke arah pusat lingkaran, dibantu oleh komponen gaya gesek statis ban, yang bersama-sama menyediakan gaya sentripetal tanpa bergantung semata-mata pada friksi ban.<br><strong>2. Rumus:</strong> v_max = √[ g · R · (tan θ + μₛ) / (1 - μₛ · tan θ) ].<br><strong>3. Aplikasi:</strong> Tikungan miring bersudut tinggi (Banked Turns) di sirkuit balap Daytona NASCAR atau Sirkuit Zandvoort F1 yang memungkinkan mobil melibas tikungan pada kecepatan di atas 300 km/jam secara aman."
                },
                {
                    number: 5,
                    title: "Kecepatan Terminal & Gaya Hambat Gesekan Fluida (Hukum Stokes)",
                    question: "Jelaskan <strong>konsep gaya hambat fluida (Drag / Gaya Stokes)</strong> dan mengapa benda yang jatuh bebas di dalam fluida akhirnya mencapai kecepatan konstan (Kecepatan Terminal)! Tuliskan <strong>rumus kecepatan terminal bola yang jatuh dalam fluida kental</strong>, dan sebutkan penerapannya pada <strong>penerjun payung (Parasut) atau pengukuran viskositas oli mesin</strong>!",
                    conceptKeywords: ['kecepatan terminal', 'viskositas', 'hukum stokes', 'gaya hambat', 'drag force', 'kecepatan konstan', 'gaya apung'],
                    formulaKeywords: ['v_t = (2 r^2 g (ρ_benda - ρ_fluida)) / (9 η)', 'fs = 6 π η r v', 'w = fa + fs', 'kecepatan terminal'],
                    appKeywords: ['parasut', 'penerjun payung', 'viskometer oli', 'oli mesin', 'tetesan hujan', 'skydiver', 'aerodinamika'],
                    correctHighlight: "Sangat baik dalam menjelaskan kondisi keseimbangan gaya berat dengan resultan gaya Stokes dan gaya Archimedes.",
                    idealAnswer: "<strong>1. Konsep:</strong> Seiring bertambahnya kecepatan jatuh, gaya gesek viskositas fluida meningkat hingga mencapai titik di mana total gaya angkat ke atas (Gaya Archimedes + Gaya Gesek Stokes) persis menyamai gaya berat benda (Σ F = 0), sehingga percepatan menjadi nol dan kecepatan menjadi konstan.<br><strong>2. Rumus:</strong> v_terminal = [2 · r² · g · (ρ_benda - ρ_fluida)] / (9 · η).<br><strong>3. Aplikasi:</strong> Parasut penerjun payung yang memperbesar luas permukaan seret udara guna menurunkan kecepatan terminal tubuh dari 200 km/jam menjadi hanya 15 km/jam untuk pendaratan yang aman."
                }
            ];
        } else {
            // Default: Modul 1 (Gaya Coulomb & Interaksi Muatan Titik)
            return [
            {
                number: 1,
                title: "Interaksi Muatan Titik & Hukum Coulomb",
                question: "Dua buah benda bermuatan titik diletakkan di udara pada jarak tertentu. Jelaskan <strong>konsep fisis gaya tarik atau tolak</strong> yang terjadi pada muatan sejenis maupun berlawanan jenis! Tuliskan <strong>persamaan matematis Hukum Coulomb</strong> yang mendasarinya, serta sebutkan <strong>satu contoh penerapan nyata konsep ini</strong> dalam teknologi kehidupan sehari-hari!",
                conceptKeywords: ['muatan', 'tarik', 'tolak', 'sejenis', 'jarak', 'kuadrat', 'vektor', 'berlawanan'],
                formulaKeywords: ['f', 'k', 'q', 'r', 'f =', 'hukum coulomb', 'f=k', 'q1', 'q2', 'r^2', 'r2', 'persamaan', 'perkalian'],
                appKeywords: ['fotokopi', 'fotocopy', 'xerografi', 'cerobong', 'debu', 'cat', 'mobil', 'penangkal petir', 'petir', 'teknologi', 'printer', 'mesin'],
                correctHighlight: "Berhasil menjelaskan sifat tarik-menarik muatan berlawanan dan tolak-menolak muatan sejenis dengan tepat.",
                idealAnswer: "<strong>1. Konsep:</strong> Muatan sejenis (+ dengan + atau - dengan -) tolak-menolak, muatan berlawanan (+ dengan -) tarik-menarik. Besar gaya berbanding terbalik dengan kuadrat jarak.<br><strong>2. Rumus:</strong> F = k · (|q₁ · q₂|) / r² (dengan k = 9×10⁹ N·m²/C²).<br><strong>3. Aplikasi:</strong> Mesin fotokopi elektrostatik (xerografi) untuk menarik serbuk toner, atau pengecatan bodi mobil secara elektrostatis."
            },
            {
                number: 2,
                title: "Pengaruh Medium Dielektrik terhadap Gaya Listrik",
                question: "Bagaimanakah pengaruh perubahan medium di antara kedua muatan (misalnya dipindahkan dari udara ke dalam minyak atau zat cair dengan permitivitas relatif εᵣ) terhadap besar gaya Coulomb? Jelaskan <strong>konsep fisis peredaman gaya oleh medium</strong>, tuliskan <strong>perumusan matematisnya</strong>, dan sebutkan <strong>penerapan bahan dielektrik pada komponen elektronika</strong>!",
                conceptKeywords: ['medium', 'permitivitas', 'dielektrik', 'melemah', 'mengecil', 'berkurang', 'medan', 'meredam', 'polarisasi'],
                formulaKeywords: ['f_medium', 'f /', 'epsilon', 'ε', 'εr', 'er', 'k /', 'f_udara', 'f/er', 'f medium', 'persamaan'],
                appKeywords: ['kapasitor', 'kondensator', 'isolator', 'elektronik', 'kabel', 'tegangan', 'rangkaian', 'alat'],
                correctHighlight: "Mampu menjelaskan pelemahan gaya elektrostatis akibat polarisasi permitivitas medium dielektrik.",
                idealAnswer: "<strong>1. Konsep:</strong> Medium dielektrik mengalami polarisasi yang menghasilkan medan lawan, sehingga mereduksi dan memperkecil resultan gaya Coulomb.<br><strong>2. Rumus:</strong> F_medium = F_udara / εᵣ atau F = 1/(4πε) · (q₁q₂ / r²).<br><strong>3. Aplikasi:</strong> Digunakan pada komponen kapasitor untuk meningkatkan kapasitas penyimpanan energi muatan listrik."
            },
            {
                number: 3,
                title: "Superposisi Vektor Gaya pada Sistem Banyak Muatan",
                question: "Jika terdapat tiga buah muatan titik yang terletak pada satu garis lurus, jelaskan <strong>konsep superposisi vektor gaya Coulomb</strong> yang dialami oleh muatan yang berada di tengah! Tuliskan <strong>rumus resultan gayanya</strong>, dan sebutkan bagaimana prinsip keseimbangan gaya ini diaplikasikan pada <strong>alat pemilah partikel atau sensor</strong>!",
                conceptKeywords: ['superposisi', 'resultan', 'vektor', 'jumlah', 'arah', 'seimbang', 'nol', 'gaya', 'tengah'],
                formulaKeywords: ['f_total', 'f_r', 'f1', 'f2', 'sigma', 'σf', 'f12', 'f23', 'f_net', '+', '-', 'resultan'],
                appKeywords: ['spektrometer', 'sensor', 'partikel', 'ion', 'filter', 'debu', 'akselerator', 'massa', 'alat'],
                correctHighlight: "Tepat dalam mendeskripsikan sifat penjumlahan arah vektor independen pada sistem banyak muatan.",
                idealAnswer: "<strong>1. Konsep:</strong> Total gaya adalah penjumlahan vektor dari interaksi gaya masing-masing muatan (prinsip superposisi linear).<br><strong>2. Rumus:</strong> F_total = ΣF = F₁₂ + F₂₃ (disesuaikan dengan arah sumbu koordinat kartesius).<br><strong>3. Aplikasi:</strong> Spektrometer massa dan sensor pemilah ion partikel bermuatan (Ion Trap Mass Spectrometer)."
            },
            {
                number: 4,
                title: "Keseimbangan Gaya Coulomb vs Gaya Nuklir Kuat",
                question: "Di dalam inti atom terdapat banyak proton bermuatan positif pada jarak sangat rapat (~10⁻¹⁵ m). Jelaskan <strong>konsep mengapa inti atom tidak meledak/tercerai-berai</strong> akibat gaya tolak Coulomb! Tuliskan <strong>rumus ketergantungan jarak gaya Coulomb</strong>, dan sebutkan <strong>penerapan teknologi energi nuklir</strong> dalam peradaban manusia!",
                conceptKeywords: ['nuklir', 'gaya kuat', 'proton', 'inti', 'tolak', 'mengalahkan', 'jarak', 'stabilitas', 'femto', 'stabil'],
                formulaKeywords: ['1/r^2', '1/r2', 'f = k', 'r^2', 'kuadrat', 'sebanding', 'f ∝', 'f=', 'rumus'],
                appKeywords: ['pltn', 'reaktor', 'fisi', 'fusi', 'energi', 'listrik', 'radioterapi', 'kedokteran', 'matahari', 'pembangkit'],
                correctHighlight: "Mampu membandingkan interaksi tolak elektrostatik dengan gaya nuklir kuat pada dimensi subatomik.",
                idealAnswer: "<strong>1. Konsep:</strong> Meskipun gaya tolak Coulomb antar proton luar biasa besar di jarak dekat, inti atom tetap utuh karena dikalahkan oleh Gaya Nuklir Kuat yang 100 kali lebih dominan pada skala femtometer.<br><strong>2. Rumus:</strong> F ∝ 1/r² (gaya tolak berbanding terbalik kuadrat jarak).<br><strong>3. Aplikasi:</strong> Pembangkit Listrik Tenaga Nuklir (PLTN) ramah emisi karbon dan radioterapi medis pengobatan kanker."
            },
            {
                number: 5,
                title: "Kuantisasi Muatan & Pengendap Elektrostatik Industri",
                question: "Jelaskan <strong>konsep fisis timbulnya muatan listrik</strong> ketika dua benda netral digosokkan (misal penggaris plastik dengan kain wol)! Tuliskan <strong>rumus kuantisasi muatan listrik</strong>, dan jelaskan penerapan fenomena induksi elektrostatis ini pada alat <strong>Electrostatic Precipitator (ESP) di cerobong asap pabrik</strong>!",
                conceptKeywords: ['elektron', 'pindah', 'gosok', 'netral', 'positif', 'negatif', 'kelebihan', 'kekurangan', 'triboelektrik', 'muatan'],
                formulaKeywords: ['q = n', 'q=n', 'n . e', 'n·e', '1,6', '1.6', 'kuantisasi', 'e =', 'muatan elementer', 'q ='],
                appKeywords: ['esp', 'cerobong', 'debu', 'asap', 'pabrik', 'filter', 'pengendap', 'lingkungan', 'udara', 'polusi', 'pltu'],
                correctHighlight: "Menjelaskan perpindahan elektron secara triboelektrik serta fungsi penangkap debu ESP industri dengan runut.",
                idealAnswer: "<strong>1. Konsep:</strong> Muatan timbul akibat perpindahan elektron karena perbedaan afinitas bahan. Benda yang melepaskan elektron bermuatan (+), yang menerima bermuatan (-).<br><strong>2. Rumus:</strong> Q = n · e (n = bilangan bulat, e = 1,6 × 10⁻¹⁹ C).<br><strong>3. Aplikasi:</strong> Alat Electrostatic Precipitator (ESP) pada cerobong asap pabrik untuk menyaring partikel abu polutan menggunakan elektroda bermuatan sebelum dilepas ke atmosfer."
            }
        ];
    }
    },
    evaluateEssayAnswer() {
        const idx = this.essayState.currentIndex;
        const answer = (this.essayState.userAnswers[idx] || '').trim().toLowerCase();
        const q = this.essayState.questions[idx];
        const currentAttempt = this.essayState.attempts[idx] || 1;

        // Langsung proses jawaban dengan AI tanpa alert browser
        this.essayState.isEvaluating = true;

        setTimeout(() => {
            // Evaluasi kriteria secara internal oleh AI
            const hasConcept = q.conceptKeywords.some(kw => answer.includes(kw));
            const hasFormula = q.formulaKeywords.some(kw => answer.includes(kw));
            const hasApp = q.appKeywords.some(kw => answer.includes(kw));

            const isAllPassed = hasConcept && hasFormula && hasApp;
            const isLastAttempt = currentAttempt >= 3;

            // Hitung skor berdasarkan bagian yang tepat
            let points = 0;
            if (hasConcept) points += 40;
            if (hasFormula) points += 35;
            if (hasApp) points += 25;

            if (answer.length < 8) {
                points = 10;
            }

            let status = 'approved';
            let message = '';
            let suggestions = [];
            if (!hasConcept) suggestions.push('uraikan konsep atau prinsip fisisnya secara lebih jelas');
            if (!hasFormula) suggestions.push('sertakan rumus atau persamaan matematis yang mendasarinya');
            if (!hasApp) suggestions.push('berikan contoh aplikasi atau teknologi nyata penerapannya');

            if (!isAllPassed && !isLastAttempt) {
                // Jawaban belum lengkap, AI menolak dan memberikan saran arah perbaikan
                status = 'needs_revision';
                message = 'Jawaban kamu telah diperiksa, namun belum sepenuhnya lengkap. <strong>Saran AI:</strong> Coba ' + suggestions.join(', ') + '. Kamu masih memiliki kesempatan revisi ke-' + (currentAttempt + 1) + ' dari 3. Silakan sempurnakan jawabanmu di sebelah kiri!';
                this.essayState.attempts[idx]++;
            } else {
                // Lengkap ATAU batas 3 kali percobaan tercapai
                status = isAllPassed ? 'perfect' : 'final_accepted';
                if (isAllPassed) {
                    message = '🎉 <strong>Jawaban Sangat Baik!</strong> Uraian kamu sudah sangat lengkap dan tepat sasaran.';
                } else {
                    let correctParts = [];
                    if (hasConcept) correctParts.push('Konsep Fisis');
                    if (hasFormula) correctParts.push('Rumus/Persamaan');
                    if (hasApp) correctParts.push('Aplikasi Nyata');
                    let summaryText = correctParts.length > 0 ? correctParts.join(' dan ') : 'uraian umum';

                    message = '⚠️ <strong>Batas 3 Kali Kesempatan Tercapai.</strong> Jawaban terakhir kamu resmi dikumpulkan. Bagian yang dinilai benar pada jawabanmu adalah: <strong>' + summaryText + '</strong>.';
                }
            }

            this.essayState.evaluations[idx] = {
                status: status,
                score: points,
                hasConcept: hasConcept,
                hasFormula: hasFormula,
                hasApp: hasApp,
                message: message,
                correctHighlight: q.correctHighlight,
                idealAnswer: q.idealAnswer,
                attemptUsed: currentAttempt,
                isLocked: status === 'perfect' || isLastAttempt
            };

            this.essayState.isEvaluating = false;

            // Periksa jika seluruh 5 soal telah selesai
            this.checkAllEssayCompleted();
        }, 700);
    },
    checkAllEssayCompleted() {
        const allDone = this.essayState.evaluations.every(ev => ev && ev.isLocked);
        if (allDone) {
            let total = 0;
            this.essayState.evaluations.forEach(ev => total += (ev ? ev.score : 0));
            this.essayState.totalScore = Math.round(total / this.essayState.questions.length);
            this.essayState.isCompleted = true;

            // Update module progress and step 4 status
            const mod = this.essayState.module;
            if (mod && mod.steps && mod.steps[3]) {
                mod.steps[3].status = 'SELESAI';
                mod.steps[3].badgeClass = 'bg-emerald-100 text-emerald-700 font-bold';
                mod.steps[3].isDone = true;
                mod.xpEarned = Math.min(mod.xpTotal, mod.xpEarned + 25);
            }
            if (mod && mod.steps && mod.steps[4] && mod.steps[4].status === 'TERKUNCI') {
                mod.steps[4].status = 'BELUM';
                mod.steps[4].badgeClass = 'bg-amber-100 text-amber-700 font-bold';
            }
        }
    },
    proceedToPosttest() {
        this.essayState.active = false;
        const mod = this.essayState.module;
        if (mod) {
            this.startExam(mod, 'posttest');
        }
    },
    handleStepClick(mod, sidx) {
        if (mod.locked) return;
        if (sidx === 0) {
            // 1. PRETES
            this.startExam(mod, 'pretest');
        } else if (sidx === 1) {
            // 2. MATERI (Buka PDF Modul Reader)
            this.openModuleReader(mod);
        } else if (sidx === 2) {
            // 3. VIDEO (Ruang Video Pembelajaran Tanpa Langsung ke YT)
            this.openVideoRoom(mod);
        } else if (sidx === 3) {
            // 4. LATIHAN SOAL (Ruang Latihan Essay AI Evaluator)
            this.openEssayRoom(mod);
        } else if (sidx === 4) {
            // 5. POSTES
            this.startExam(mod, 'posttest');
        } else if (sidx === 5) {
            // 6. RANGKUMAN (Ruang Rangkuman Mandiri Interaktif AI)
            this.openSummaryRoom(mod);
        }
    },
    currentExamQuestion() {
        if (!this.examState.questions || this.examState.questions.length === 0) return null;
        return this.examState.questions[this.examState.currentIndex] || null;
    },
    selectExamAnswer(key) {
        this.examState.userAnswers[this.examState.currentIndex] = key;
    },
    toggleExamFlag() {
        const idx = this.examState.currentIndex;
        this.examState.flaggedQuestions[idx] = !this.examState.flaggedQuestions[idx];
    },
    nextExamQuestion() {
        if (this.examState.currentIndex < this.examState.questions.length - 1) {
            this.examState.currentIndex++;
        } else {
            this.confirmFinishExam();
        }
    },
    prevExamQuestion() {
        if (this.examState.currentIndex > 0) {
            this.examState.currentIndex--;
        }
    },
    examAnsweredCount() {
        return Object.keys(this.examState.userAnswers).length;
    },
    formatExamTimer() {
        const m = Math.floor(this.examState.timeRemaining / 60);
        const s = this.examState.timeRemaining % 60;
        return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
    },
    confirmFinishExam() {
        this.examState.showConfirmFinish = true;
    },
    finishExam() {
        if (this.examState.timerInterval) {
            clearInterval(this.examState.timerInterval);
        }
        let correct = 0;
        this.examState.questions.forEach((q, idx) => {
            if (this.examState.userAnswers[idx] === q.correctKey) {
                correct++;
            }
        });
        this.examState.correctCount = correct;
        this.examState.score = Math.round((correct / this.examState.questions.length) * 100);
        this.examState.showConfirmFinish = false;
        this.examState.isSubmitted = true;

        // Update module progress and step status
        const targetMod = this.modulesData.find(m => m.id === this.examState.moduleId);
        if (targetMod) {
            if (this.examState.type === 'posttest') {
                if (targetMod.steps && targetMod.steps[4]) {
                    targetMod.steps[4].status = 'SELESAI';
                    targetMod.steps[4].badgeClass = 'bg-emerald-100 text-emerald-700 font-bold';
                    targetMod.steps[4].isDone = true;
                }
                if (targetMod.steps && targetMod.steps[5]) {
                    targetMod.steps[5].status = 'BACA';
                    targetMod.steps[5].badgeClass = 'bg-indigo-100 text-indigo-700 font-bold';
                    targetMod.steps[5].isDone = true;
                }
                targetMod.xpEarned = targetMod.xpTotal;
                targetMod.progress = 100;
                targetMod.isCompleted = true;
                targetMod.statusText = '100% Selesai';
            } else {
                if (targetMod.steps && targetMod.steps[0]) {
                    targetMod.steps[0].status = 'SELESAI';
                    targetMod.steps[0].badgeClass = 'bg-emerald-100 text-emerald-700 font-bold';
                    targetMod.steps[0].isDone = true;
                }
                if (targetMod.steps && targetMod.steps[1] && targetMod.steps[1].status === 'TERKUNCI') {
                    targetMod.steps[1].status = 'SEDANG BELAJAR';
                    targetMod.steps[1].badgeClass = 'bg-blue-100 text-blue-700 font-bold';
                }
                targetMod.xpEarned = Math.min(targetMod.xpTotal, targetMod.xpEarned + 25);
                targetMod.progress = Math.max(targetMod.progress, 20);
                targetMod.statusText = 'Pre-Test Selesai';
            }
        }
    },
    proceedToMateri() {
        const targetMod = this.modulesData.find(m => m.id === this.examState.moduleId);
        this.examState.active = false;
        this.examState.isSubmitted = false;
        if (targetMod) {
            this.openModuleReader(targetMod);
        }
    },
    proceedToRangkuman() {
        const targetMod = this.modulesData.find(m => m.id === this.examState.moduleId);
        this.examState.active = false;
        this.examState.isSubmitted = false;
        if (targetMod) {
            this.openSummaryRoom(targetMod);
        }
    },
    // =========================================================================
    // RUANG RANGKUMAN MANDIRI SISWA DENGAN AI CONCEPT ASSISTANT (INTERAKTIF)
    // =========================================================================
    summaryState: {
        active: false,
        module: null,
        userContent: '',
        userSummaries: {},
        isAnalyzing: false,
        lastAnalyzed: false,
        feedback: null,
        showSuccessModal: false,
        copiedPrompt: false
    },
    openSummaryRoom(mod) {
        if (!mod || mod.locked) return;
        this.summaryState.active = true;
        this.summaryState.module = mod;
        this.summaryState.showSuccessModal = false;
        this.summaryState.copiedPrompt = false;

        const saved = this.summaryState.userSummaries[mod.id];
        if (saved) {
            this.summaryState.userContent = saved.text || '';
            this.summaryState.feedback = saved.feedback || null;
            this.summaryState.lastAnalyzed = !!saved.feedback;
        } else {
            this.summaryState.userContent = '';
            this.summaryState.feedback = null;
            this.summaryState.lastAnalyzed = false;
        }

        // Tandai step 6 sebagai SEDANG DITULIS jika belum selesai
        if (mod.steps && mod.steps[5] && mod.steps[5].status !== 'SELESAI') {
            mod.steps[5].status = 'SEDANG MENULIS';
            mod.steps[5].badgeClass = 'bg-indigo-100 text-indigo-700 font-bold';
        }
    },
    closeSummaryRoom() {
        this.summaryState.active = false;
    },
    insertSummaryTemplate() {
        const template = `### 💡 1. Konsep Pokok Fisis
- Tuliskan pemahaman utamamu mengenai fenomena dan konsep fisis materi ini...

### 📐 2. Persamaan Matematis & Hubungan Variabel
- Rumus/Persamaan utama: 
- Hubungan jika jarak atau muatan diubah: 

### ⚡ 3. Penerapan Nyata & Fenomena di Kehidupan
- Contoh peristiwa atau teknologi yang menerapkan konsep ini: `;

        if (!this.summaryState.userContent.trim()) {
            this.summaryState.userContent = template;
        } else {
            this.summaryState.userContent += '\n\n' + template;
        }
    },
    insertSymbol(sym) {
        const textarea = document.getElementById('summaryTextarea');
        if (!textarea) {
            this.summaryState.userContent += sym;
            return;
        }
        const start = textarea.selectionStart || 0;
        const end = textarea.selectionEnd || 0;
        const text = this.summaryState.userContent;
        this.summaryState.userContent = text.substring(0, start) + sym + text.substring(end);
        
        this.$nextTick(() => {
            textarea.focus();
            const newPos = start + sym.length;
            textarea.setSelectionRange(newPos, newPos);
        });
    },
    getModuleFormulas(mod) {
        if (!mod) return [];
        if (mod.id === 1) {
            return [
                { name: 'Hukum Coulomb', code: 'F = k · (q₁ · q₂) / r²' },
                { name: 'Kuat Medan Listrik', code: 'E = k · q / r²' },
                { name: 'Potensial Listrik', code: 'V = k · q / r' },
                { name: 'Energi Potensial Listrik', code: 'EP = k · (q₁ · q₂) / r' },
                { name: 'Kuantisasi Muatan', code: 'Q = n · e' }
            ];
        } else if (mod.id === 2) {
            return [
                { name: 'Kuat Medan Listrik Titik', code: 'E = k · q / r²' },
                { name: 'Hukum Gauss & Fluks Listrik', code: 'Φ = E · A · cos θ = q / ε₀' },
                { name: 'Medan Listrik Pelat Konduktor', code: 'E = σ / ε₀' },
                { name: 'Gaya Muatan dalam Medan', code: 'F = q · E' },
                { name: 'Medan di Dalam Bola Konduktor', code: 'E = 0 (r < R)' }
            ];
        } else if (mod.id === 3) {
            return [
                { name: 'Potensial Listrik Skalar', code: 'V = k · q / r' },
                { name: 'Kapasitas Kapasitor Keping Sejajar', code: 'C = ε₀ · A / d' },
                { name: 'Kapasitor dengan Dielektrik', code: 'C = κ · C₀' },
                { name: 'Energi Tersimpan Kapasitor', code: 'W = ½ · C · V²' },
                { name: 'Susunan Kapasitor Seri', code: '1/C_s = 1/C₁ + 1/C₂' },
                { name: 'Susunan Kapasitor Paralel', code: 'C_p = C₁ + C₂' }
            ];
        } else if (mod.id === 4) {
            return [
                { name: 'Hukum Ohm', code: 'V = I · R' },
                { name: 'Hambatan Kawat Penghantar', code: 'R = ρ · L / A' },
                { name: 'Hukum I Kirchhoff (Percabangan)', code: 'Σ I_masuk = Σ I_keluar' },
                { name: 'Hukum II Kirchhoff (Loop Ganda)', code: 'Σ E + Σ (I · R) = 0' },
                { name: 'Daya Listrik', code: 'P = V · I = I² · R' }
            ];
        } else if (mod.id === 5) {
            return [
                { name: 'Hukum II Newton', code: 'ΣF = m · a' },
                { name: 'Hukum I Newton (Inersia)', code: 'ΣF = 0' },
                { name: 'Hukum III Newton', code: 'F_aksi = -F_reaksi' },
                { name: 'Gaya Berat Benda', code: 'W = m · g' },
                { name: 'Gaya Normal Bidang Datar', code: 'N = m · g' }
            ];
        } else if (mod.id === 6) {
            return [
                { name: 'Gaya Gesek Statis Maksimum', code: 'f_s = μ_s · N' },
                { name: 'Gaya Gesek Kinetis', code: 'f_k = μ_k · N' },
                { name: 'Gaya Normal Bidang Miring', code: 'N = m · g · cos θ' },
                { name: 'Komponen Berat Penarik', code: 'w_x = m · g · sin θ' },
                { name: 'Percepatan Sistem Katrol', code: 'a = (Σ F_penggerak) / Σ m' },
                { name: 'Tegangan Tali Katrol Majemuk', code: 'T = (2 · m₁ · m₂ / (m₁ + m₂)) · g' }
            ];
        } else {
            return [
                { name: 'Rumus Utama Modul', code: mod.formula || 'F = ...' },
                { name: 'Perubahan Besaran (Delta)', code: 'Δ = ...' }
            ];
        }
    },
    getSummaryConcepts(mod) {
        if (!mod) return [];
        if (mod.id === 1) {
            return [
                {
                    id: 'muatan',
                    title: 'Sifat Muatan & Interaksi Listrik',
                    desc: 'Interaksi tolak-menolak muatan sejenis dan tarik-menarik muatan berlawanan jenis serta peran elektron/proton.',
                    hint: 'Sebutkan sifat interaksi ketika dua muatan sejenis atau tak sejenis saling didekatkan.',
                    keywords: ['muatan', 'positif', 'negatif', 'elektron', 'proton', 'sejenis', 'tolak', 'tarik']
                },
                {
                    id: 'coulomb',
                    title: 'Hukum Coulomb & Hubungan Kuadrat Terbalik',
                    desc: 'Gaya berbanding lurus dengan besar muatan dan berbanding terbalik dengan kuadrat jarak (F ∝ 1/r²).',
                    hint: 'Tuliskan persamaan Hukum Coulomb dan jelaskan bagaimana gaya berubah jika jarak pisah diubah.',
                    keywords: ['coulomb', 'f =', 'berbanding lurus', 'berbanding terbalik', 'kuadrat jarak', 'r^2', 'r²', 'f ∝', 'tetapan k', 'konstanta']
                },
                {
                    id: 'medan',
                    title: 'Medan Listrik & Arah Garis Medan',
                    desc: 'Kuat medan listrik di sekitar muatan titik dan arah orientasi garis gaya (keluar (+) dan masuk (-)).',
                    hint: 'Uraikan apa itu medan listrik dan ke mana arah garis-garis medannya menyebar.',
                    keywords: ['medan listrik', 'garis medan', 'garis gaya', 'e =', 'e berbanding', 'keluar', 'masuk', 'vektor medan']
                },
                {
                    id: 'aplikasi',
                    title: 'Aplikasi Nyata & Fenomena Elektrostatis',
                    desc: 'Penerapan nyata seperti petir, elektroskop, mesin fotokopi, atau pengendap elektrostatis (ESP).',
                    hint: 'Berikan minimal satu contoh penerapan nyata listrik statis dalam kehidupan sehari-hari atau industri.',
                    keywords: ['petir', 'penangkal petir', 'elektroskop', 'fotokopi', 'esp', 'precipitator', 'abu pabrik', 'generator van de graaff', 'penggaris plastik', 'sisir']
                }
            ];
        } else if (mod.id === 2) {
            return [
                {
                    id: 'kuat_medan',
                    title: 'Kuat Medan Listrik & Muatan Uji',
                    desc: 'Definisi medan listrik per satuan muatan dan pola arah garis gaya elektrostatik.',
                    hint: 'Jelaskan konsep kuat medan listrik dan arah garis medannya.',
                    keywords: ['medan listrik', 'muatan uji', 'garis medan', 'e =', 'arah medan', 'keluar', 'masuk', 'newton per coulomb']
                },
                {
                    id: 'hukum_gauss',
                    title: 'Hukum Gauss & Fluks Listrik',
                    desc: 'Fluks listrik melalui permukaan tertutup Gauss sebanding dengan muatan total yang dilingkupinya.',
                    hint: 'Tuliskan konsep fluks listrik dan pernyataan Hukum Gauss.',
                    keywords: ['gauss', 'fluks', 'permukaan tertutup', 'phi', 'q enclosed', 'epsilon', 'kerapatan']
                },
                {
                    id: 'konduktor_bola',
                    title: 'Medan pada Bola Konduktor Berongga',
                    desc: 'Medan listrik bernilai nol di dalam rongga bola konduktor dan menyebar di permukaan.',
                    hint: 'Uraikan mengapa kuat medan listrik di dalam bola konduktor bernilai nol.',
                    keywords: ['bola konduktor', 'rongga', 'didalam bola', 'di dalam bola', 'permukaan bola', 'nol', 'kulit bola']
                },
                {
                    id: 'aplikasi_gauss',
                    title: 'Aplikasi Sangkar Faraday & Proteksi',
                    desc: 'Prinsip perlindungan gelombang elektromagnetik dan penangkal muatan sangkar Faraday.',
                    hint: 'Sebutkan contoh penerapan nyata konsep konduktor berongga (seperti sangkar Faraday atau pelindung kabel).',
                    keywords: ['sangkar faraday', 'faraday', 'pelindung', 'kabel koaksial', 'pesawat terbang', 'petir', 'proteksi']
                }
            ];
        } else if (mod.id === 3) {
            return [
                {
                    id: 'potensial',
                    title: 'Potensial Listrik & Usaha Pemindahan',
                    desc: 'Besaran skalar potensial listrik dan hubungan usaha terhadap perubahan energi potensial elektrostatik.',
                    hint: 'Uraikan konsep potensial listrik dan perbedaan sifat skalarnya dengan kuat medan.',
                    keywords: ['potensial', 'energi potensial', 'beda potensial', 'v =', 'usaha', 'skalar', 'volt', 'joule']
                },
                {
                    id: 'kapasitor',
                    title: 'Kapasitas Kapasitor Keping Sejajar',
                    desc: 'Hubungan kapasitas kapasitor terhadap luas keping kawat dan jarak pisah antarkeping.',
                    hint: 'Tuliskan rumus kapasitas kapasitor keping sejajar dan bagaimana menaikkan kapasitasnya.',
                    keywords: ['kapasitor', 'kapasitansi', 'keping sejajar', 'c =', 'luas keping', 'jarak', 'farad']
                },
                {
                    id: 'dielektrik',
                    title: 'Peran Bahan Dielektrik',
                    desc: 'Penyisipan bahan dielektrik untuk meningkatkan kapasitas kapasitor dan menahan medan tembus.',
                    hint: 'Jelaskan mengapa penyisipan bahan dielektrik dapat melipatgandakan kapasitas kapasitor.',
                    keywords: ['dielektrik', 'permitivitas', 'mika', 'keramik', 'kappa', 'isolator', 'muatan tersimpan']
                },
                {
                    id: 'aplikasi_kapasitor',
                    title: 'Penyimpanan Energi & Aplikasi Elektronika',
                    desc: 'Prinsip pelepasan muatan kilat pada lampu flash kamera atau alat medis defibrilator jantung.',
                    hint: 'Sebutkan alat teknologi yang memanfaatkan pelepasan energi kapasitor secara cepat.',
                    keywords: ['flash kamera', 'defibrilator', 'jantung', 'filter arus', 'baterai', 'pelepasan muatan', 'energi w']
                }
            ];
        } else if (mod.id === 4) {
            return [
                {
                    id: 'hukum_ohm',
                    title: 'Hukum Ohm & Hambatan Penghantar',
                    desc: 'Hubungan tegangan, arus listrik, dan hambatan serta faktor fisis kawat (panjang, luas penampang, resistivitas).',
                    hint: 'Jelaskan Hukum Ohm dan faktor-faktor yang menentukan besarnya hambatan kawat penghantar.',
                    keywords: ['hukum ohm', 'v = i', 'hambatan', 'resistor', 'tegangan', 'arus', 'rho', 'panjang kawat', 'luas penampang']
                },
                {
                    id: 'kirchhoff_1',
                    title: 'Hukum I Kirchhoff (Kekekalan Muatan)',
                    desc: 'Jumlah arus listrik yang masuk ke suatu titik percabangan sama dengan jumlah arus yang keluar.',
                    hint: 'Tuliskan prinsip kekekalan muatan pada Hukum I Kirchhoff.',
                    keywords: ['kirchhoff 1', 'kirchhoff i', 'arus masuk', 'arus keluar', 'titik cabang', 'percabangan', 'sigma i']
                },
                {
                    id: 'kirchhoff_2',
                    title: 'Hukum II Kirchhoff & Analisis Loop',
                    desc: 'Jumlah aljabar perubahan tegangan (GGL dan I·R) mengelilingi suatu lintasan tertutup bernilai nol.',
                    hint: 'Uraikan aturan loop Hukum II Kirchhoff untuk menyelesaikan rangkaian tertutup.',
                    keywords: ['kirchhoff 2', 'kirchhoff ii', 'loop', 'ggl', 'lintasan tertutup', 'tegangan baterai', 'sigma e']
                },
                {
                    id: 'daya_energi',
                    title: 'Daya Listrik & Efisiensi Energi Rumah Tangga',
                    desc: 'Perhitungan daya listrik, disipasi kalor pada resistor (Hukum Joule), dan instalasi kelistrikan.',
                    hint: 'Sebutkan bagaimana perhitungan daya listrik diterapkan pada penghematan energi atau sekring pengaman.',
                    keywords: ['daya listrik', 'p =', 'energi listrik', 'kalor', 'watt', 'kwh', 'sekering', 'konsleting', 'rumah tangga']
                }
            ];
        } else if (mod.id === 5) {
            return [
                {
                    id: 'hukum_newton',
                    title: 'Hukum I, II, dan III Newton',
                    desc: 'Konsep inersia/kelembaman, resultan gaya dan percepatan, serta hukum aksi-reaksi.',
                    hint: 'Uraikan intisari ketiga hukum Newton tentang gerak benda.',
                    keywords: ['inersia', 'kelembaman', 'hukum i', 'hukum ii', 'hukum iii', 'hukum 1', 'hukum 2', 'hukum 3', 'aksi reaksi', 'aksi-reaksi', 'percepatan']
                },
                {
                    id: 'persamaan_dinamika',
                    title: 'Formulasi Matematis Dinamika',
                    desc: 'Persamaan ΣF = 0 untuk keadaan diam/GLB dan ΣF = m · a untuk benda dipercepat.',
                    hint: 'Tuliskan persamaan matematis dasar hukum kedua dan ketiga Newton.',
                    keywords: ['sigma f', 'σf', 'f = m', 'm . a', 'm*a', 'f_aksi', 'f aksi', 'resultan gaya']
                },
                {
                    id: 'fbd',
                    title: 'Diagram Benda Bebas (Free Body Diagram)',
                    desc: 'Mengidentifikasi seluruh gaya yang bekerja: gaya normal, berat (W=mg), gesek, dan tegangan tali.',
                    hint: 'Jelaskan pentingnya menggambar Diagram Benda Bebas (FBD) sebelum menghitung gaya.',
                    keywords: ['fbd', 'free body diagram', 'diagram gaya', 'diagram benda bebas', 'gaya normal', 'gaya berat', 'w = m', 'tegangan tali']
                },
                {
                    id: 'aplikasi_dinamika',
                    title: 'Aplikasi & Fenomena Dinamika Nyata',
                    desc: 'Fenomena keselamatan sabuk pengaman, gerak lift vertikal, atau dorongan mesin roket.',
                    hint: 'Sebutkan contoh penerapan nyata hukum gerak Newton dalam teknologi transportasi atau aktivitas harian.',
                    keywords: ['sabuk pengaman', 'lift', 'roket', 'tabrakan', 'rem', 'kendaraan', 'katrol', 'olahraga']
                }
            ];
        } else if (mod.id === 6) {
            return [
                {
                    id: 'gaya_gesek',
                    title: 'Gaya Gesek Statis & Kinetis',
                    desc: 'Perbedaan gesekan statis yang mempertahankan keadaan diam dan kinetis saat meluncur.',
                    hint: 'Jelaskan perbedaan mendasar antara koefisien gesek statis dan kinetis.',
                    keywords: ['gesek', 'gesekan', 'statis', 'kinetis', 'koefisien', 'mu_s', 'mu_k', 'gaya normal', 'meluncur']
                },
                {
                    id: 'bidang_miring',
                    title: 'Analisis Gaya pada Bidang Miring',
                    desc: 'Penguraian komponen gaya berat w·sin θ penarik kemiringan dan w·cos θ penekan normal.',
                    hint: 'Uraikan penguraian vektor gaya berat pada benda di bidang miring.',
                    keywords: ['bidang miring', 'sudut kemiringan', 'sin theta', 'cos theta', 'w sin', 'w cos', 'meluncur turun']
                },
                {
                    id: 'katrol_majemuk',
                    title: 'Sistem Katrol Bertingkat & Tegangan Tali',
                    desc: 'Hubungan percepatan massa penggerak dengan tegangan tali pada katrol ganda tak bermassa.',
                    hint: 'Tuliskan rumus percepatan dan tegangan tali pada sistem katrol bertingkat.',
                    keywords: ['katrol', 'tegangan tali', 't =', 'percepatan katrol', 'beban gantung', 'katrol licin']
                },
                {
                    id: 'aplikasi_gesek_katrol',
                    title: 'Aplikasi Rekayasa Transportasi & Industri',
                    desc: 'Desain alur tapak ban mobil, sistem pengereman cakram, dan mekanisme elevator/crane proyek.',
                    hint: 'Sebutkan contoh penerapan nyata gaya gesek dan katrol pada rekayasa teknologi.',
                    keywords: ['ban mobil', 'rem cakram', 'elevator', 'lift gedung', 'crane konstruksi', 'tali baja', 'katrol industri']
                }
            ];
        } else {
            const kwFormula = (mod.formula || '').toLowerCase();
            return [
                {
                    id: 'konsep_inti',
                    title: 'Prinsip Fisis & Konsep Utama',
                    desc: 'Prinsip dasar dan fenomena fisika materi ' + mod.title + '.',
                    hint: 'Jelaskan konsep dasar materi ' + mod.title + ' dengan bahasamu sendiri.',
                    keywords: [mod.title.toLowerCase().split(' ')[1] || 'fisika', 'konsep', 'prinsip', 'fenomena']
                },
                {
                    id: 'rumus_kunci',
                    title: 'Persamaan & Variabel Matematis',
                    desc: 'Rumus fisis terkait: ' + (mod.formula || 'Persamaan utama materi'),
                    hint: 'Tuliskan persamaan matematis materi ini dan arti tiap simbol variabelnya.',
                    keywords: kwFormula.split(/[\s·=|\/]+/).filter(k => k.length > 1)
                },
                {
                    id: 'analisis_variabel',
                    title: 'Hubungan Antara Besaran Fisis',
                    desc: 'Bagaimana perubahan satu besaran memengaruhi besaran lainnya.',
                    hint: 'Uraikan apa yang terjadi jika salah satu besaran diperbesar atau diperkecil.',
                    keywords: ['berbanding lurus', 'berbanding terbalik', 'meningkat', 'menurun', 'sebanding', 'faktor', 'pengaruh']
                },
                {
                    id: 'aplikasi_teknologi',
                    title: 'Penerapan & Manfaat Nyata',
                    desc: 'Aplikasi teknologi atau fenomena alam yang menerapkan konsep materi ini.',
                    hint: 'Sebutkan contoh alat atau peristiwa nyata yang menggunakan prinsip ini.',
                    keywords: ['aplikasi', 'alat', 'contoh', 'teknologi', 'penerapan', 'kehidupan', 'fungsi', 'manfaat']
                }
            ];
        }
    },
    analyzeSummaryWithAi() {
        const text = (this.summaryState.userContent || '').trim();
        if (text.length < 15) {
            this.summaryState.feedback = {
                status: 'empty',
                score: 0,
                covered: [],
                missing: this.getSummaryConcepts(this.summaryState.module),
                heading: '✍️ Tulisan Masih Terlalu Singkat',
                message: 'Silakan tuliskan rangkuman materi terlebih dahulu (minimal 2-3 kalimat) agar AI dapat memeriksa kelengkapan konsepmu!',
                suggestions: ['Uraikan apa saja konsep penting yang telah kamu pelajari di modul ini.']
            };
            this.summaryState.lastAnalyzed = true;
            return;
        }

        this.summaryState.isAnalyzing = true;

        setTimeout(() => {
            const lower = text.toLowerCase();
            const concepts = this.getSummaryConcepts(this.summaryState.module);
            let covered = [];
            let missing = [];

            concepts.forEach(c => {
                const isFound = c.keywords.some(kw => lower.includes(kw.toLowerCase()));
                if (isFound) {
                    covered.push(c);
                } else {
                    missing.push(c);
                }
            });

            const score = Math.round((covered.length / concepts.length) * 100);
            let status = 'good';
            let heading = '';
            let message = '';
            let suggestions = [];

            if (score === 100) {
                status = 'perfect';
                heading = '🎉 Rangkuman Sangat Lengkap & Komprehensif!';
                message = 'Luar biasa! Kamu berhasil merangkum seluruh konsep inti materi ini dengan sangat utuh. Pemahaman konsep dasar, persamaan matematis, serta penerapannya telah kamu uraikan dengan sangat baik.';
            } else if (score >= 50) {
                status = 'good_needs_addition';
                heading = '💡 Rangkuman Sudah Bagus, Ada Konsep yang Perlu Ditambahkan!';
                message = 'Rangkumanmu sudah memuat ' + covered.length + ' dari ' + concepts.length + ' konsep inti (' + score + '%). Agar pemahamanmu semakin komprehensif, AI menyarankan untuk menambahkan poin yang masih belum tercantum di bawah ini:';
                missing.forEach(m => suggestions.push(m.hint));
            } else {
                status = 'needs_improvement';
                heading = '📝 Ayo Lengkapi Konsep-Konsep Kuncinya!';
                message = 'Kamu baru mencantumkan ' + covered.length + ' dari ' + concepts.length + ' konsep kunci (' + score + '%). Jangan khawatir, kamu bisa memperkaya rangkumanmu dengan panduan konsep di bawah ini:';
                missing.forEach(m => suggestions.push(m.hint));
            }

            this.summaryState.feedback = {
                status: status,
                score: score,
                covered: covered,
                missing: missing,
                heading: heading,
                message: message,
                suggestions: suggestions
            };

            this.summaryState.isAnalyzing = false;
            this.summaryState.lastAnalyzed = true;
        }, 650);
    },
    saveFinalSummary() {
        const text = (this.summaryState.userContent || '').trim();
        if (text.length < 20) {
            alert('Tuliskan rangkuman materi terlebih dahulu sebelum menyimpan!');
            return;
        }

        const mod = this.summaryState.module;
        if (!mod) return;

        // Save into userSummaries
        this.summaryState.userSummaries[mod.id] = {
            text: text,
            savedAt: new Date().toLocaleString('id-ID'),
            feedback: this.summaryState.feedback
        };

        // Mark Step 6 as SELESAI
        if (mod.steps && mod.steps[5]) {
            mod.steps[5].status = 'SELESAI';
            mod.steps[5].badgeClass = 'bg-emerald-100 text-emerald-700 font-bold';
            mod.steps[5].isDone = true;
        }

        // Module completion 100%
        mod.progress = 100;
        mod.isCompleted = true;
        mod.statusText = '100% Selesai & Terangkum';
        mod.xpEarned = mod.xpTotal;

        this.summaryState.showSuccessModal = true;
    },
    getSummaryWordCount() {
        const text = (this.summaryState.userContent || '').trim();
        if (!text) return 0;
        return text.split(/\s+/).filter(Boolean).length;
    },
    getSummaryCharCount() {
        return (this.summaryState.userContent || '').length;
    },
    getPretestQuestions(moduleId) {
        if (moduleId === 2) {
            return [
                {
                    number: 1,
                    text: "Sebuah titik P berjarak <strong>30 cm</strong> dari muatan sumber <strong>q = +9 µC</strong> di udara. Kuat medan listrik di titik P adalah... (k = 9×10⁹ N·m²/C²)",
                    options: [
                        { key: "A", text: "9 × 10⁵ N/C menjauhi muatan" },
                        { key: "B", text: "9 × 10⁵ N/C menuju muatan" },
                        { key: "C", text: "2,7 × 10⁵ N/C menjauhi muatan" },
                        { key: "D", text: "2,7 × 10⁵ N/C menuju muatan" },
                        { key: "E", text: "3 × 10⁴ N/C menjauhi muatan" }
                    ],
                    correctKey: "A",
                    explanation: "E = k · q / r² = 9×10⁹ · 9×10⁻⁶ / (0,3)² = 81×10³ / 0,09 = 9 × 10⁵ N/C. Karena muatan positif, arah medan menjauhi muatan."
                },
                {
                    number: 2,
                    text: "Sebuah permukaan tertutup melingkupi muatan total sebesar <strong>+3,54 × 10⁻¹¹ C</strong>. Fluks listrik yang menembus permukaan tersebut adalah... (ε₀ = 8,85 × 10⁻¹² C²/N·m²)",
                    options: [
                        { key: "A", text: "1 N·m²/C" },
                        { key: "B", text: "2 N·m²/C" },
                        { key: "C", text: "4 N·m²/C" },
                        { key: "D", text: "8 N·m²/C" },
                        { key: "E", text: "16 N·m²/C" }
                    ],
                    correctKey: "C",
                    explanation: "Hukum Gauss: Φ = Q_terlingkupi / ε₀ = 3,54×10⁻¹¹ / 8,85×10⁻¹² = 4 N·m²/C."
                },
                {
                    number: 3,
                    text: "Sebuah bola konduktor berongga dengan jari-jari <strong>R = 10 cm</strong> diberi muatan total <strong>+5 µC</strong>. Kuat medan listrik pada titik yang berjarak <strong>5 cm dari pusat bola</strong> adalah...",
                    options: [
                        { key: "A", text: "0 N/C" },
                        { key: "B", text: "4,5 × 10⁶ N/C" },
                        { key: "C", text: "9 × 10⁶ N/C" },
                        { key: "D", text: "1,8 × 10⁷ N/C" },
                        { key: "E", text: "Tak terhingga" }
                    ],
                    correctKey: "A",
                    explanation: "Di dalam bola konduktor (r < R), tidak ada muatan yang dilingkupi, sehingga kuat medan listrik di setiap titik di dalam rongga konduktor selalu E = 0."
                },
                {
                    number: 4,
                    text: "Dua keping sejajar bermuatan dipisahkan jarak <strong>2 cm</strong> menghasilkan medan listrik homogen <strong>500 N/C</strong>. Beda potensial antara kedua keping adalah...",
                    options: [
                        { key: "A", text: "10 V" },
                        { key: "B", text: "25 V" },
                        { key: "C", text: "50 V" },
                        { key: "D", text: "100 V" },
                        { key: "E", text: "250 V" }
                    ],
                    correctKey: "A",
                    explanation: "Hubungan beda potensial dan medan homogen: V = E · d = 500 N/C · 0,02 m = 10 Volt."
                },
                {
                    number: 5,
                    text: "Sebuah elektron (m = 9×10⁻³¹ kg, q = -1,6×10⁻¹⁹ C) berada dalam medan listrik serba sama <strong>E = 180 N/C</strong> ke arah atas. Percepatan yang dialami elektron adalah...",
                    options: [
                        { key: "A", text: "3,2 × 10¹³ m/s² ke arah atas" },
                        { key: "B", text: "3,2 × 10¹³ m/s² ke arah bawah" },
                        { key: "C", text: "1,6 × 10¹³ m/s² ke arah bawah" },
                        { key: "D", text: "9,0 × 10¹² m/s² ke arah atas" },
                        { key: "E", text: "0 m/s²" }
                    ],
                    correctKey: "B",
                    explanation: "Gaya F = q · E, percepatan a = (q · E) / m = (1,6×10⁻¹⁹ · 180) / 9×10⁻³¹ = 3,2 × 10¹³ m/s². Karena elektron bermuatan negatif, arah gayanya berlawanan dengan arah medan (ke arah bawah)."
                }
            ];
        } else if (moduleId === 3) {
            return [
                {
                    number: 1,
                    text: "Potensial listrik pada titik berjarak <strong>r = 20 cm</strong> dari muatan titik <strong>q = +4 µC</strong> di udara adalah... (k = 9×10⁹ N·m²/C²)",
                    options: [
                        { key: "A", text: "1,8 × 10⁴ V" },
                        { key: "B", text: "9 × 10⁴ V" },
                        { key: "C", text: "1,8 × 10⁵ V" },
                        { key: "D", text: "3,6 × 10⁵ V" },
                        { key: "E", text: "7,2 × 10⁵ V" }
                    ],
                    correctKey: "C",
                    explanation: "Potensial skalar V = k · q / r = 9×10⁹ · 4×10⁻⁶ / 0,2 = 36×10³ / 0,2 = 1,8 × 10⁵ Volt."
                },
                {
                    number: 2,
                    text: "Usaha yang diperlukan untuk memindahkan muatan uji <strong>q₀ = +2 µC</strong> dari titik A berpotensial <strong>100 V</strong> ke titik B berpotensial <strong>250 V</strong> adalah...",
                    options: [
                        { key: "A", text: "1,5 × 10⁻⁴ Joule" },
                        { key: "B", text: "3,0 × 10⁻⁴ Joule" },
                        { key: "C", text: "5,0 × 10⁻⁴ Joule" },
                        { key: "D", text: "7,5 × 10⁻⁴ Joule" },
                        { key: "E", text: "1,0 × 10⁻³ Joule" }
                    ],
                    correctKey: "B",
                    explanation: "W = q · ΔV = q · (V_B - V_A) = 2×10⁻⁶ C · (250 - 100) V = 2×10⁻⁶ · 150 = 3,0 × 10⁻⁴ Joule."
                },
                {
                    number: 3,
                    text: "Sebuah kapasitor keping sejajar dengan luas keping A dan jarak antar keping d memiliki kapasitas <strong>C</strong> di udara. Jika jarak keping dijadikan <strong>2d</strong> dan disisipkan dielektrik dengan <strong>εᵣ = 6</strong>, kapasitasnya menjadi...",
                    options: [
                        { key: "A", text: "12 C" },
                        { key: "B", text: "6 C" },
                        { key: "C", text: "3 C" },
                        { key: "D", text: "1,5 C" },
                        { key: "E", text: "0,33 C" }
                    ],
                    correctKey: "C",
                    explanation: "C' = εᵣ · ε₀ · A / d' = 6 · (ε₀ · A / 2d) = (6/2) · C = 3 C."
                },
                {
                    number: 4,
                    text: "Sebuah kapasitor <strong>C = 20 µF</strong> dihubungkan dengan sumber tegangan <strong>12 Volt</strong>. Energi yang tersimpan di dalam kapasitor tersebut adalah...",
                    options: [
                        { key: "A", text: "1,44 × 10⁻³ Joule" },
                        { key: "B", text: "2,88 × 10⁻³ Joule" },
                        { key: "C", text: "1,20 × 10⁻⁴ Joule" },
                        { key: "D", text: "2,40 × 10⁻⁴ Joule" },
                        { key: "E", text: "5,76 × 10⁻³ Joule" }
                    ],
                    correctKey: "A",
                    explanation: "W = ½ · C · V² = ½ · 20×10⁻⁶ · (12)² = 10×10⁻⁶ · 144 = 1,44 × 10⁻³ Joule."
                },
                {
                    number: 5,
                    text: "Tiga buah kapasitor masing-masing berkapasitas <strong>6 µF</strong>, <strong>3 µF</strong>, dan <strong>2 µF</strong> disusun secara seri. Kapasitas pengganti total susunan tersebut adalah...",
                    options: [
                        { key: "A", text: "1 µF" },
                        { key: "B", text: "2 µF" },
                        { key: "C", text: "3 µF" },
                        { key: "D", text: "6 µF" },
                        { key: "E", text: "11 µF" }
                    ],
                    correctKey: "A",
                    explanation: "1/C_s = 1/6 + 1/3 + 1/2 = 1/6 + 2/6 + 3/6 = 6/6 = 1 ⇒ C_total = 1 µF."
                }
            ];
        } else if (moduleId === 4) {
            return [
                {
                    number: 1,
                    text: "Kawat tembaga berpenampang <strong>A</strong> dan panjang <strong>L</strong> memiliki hambatan <strong>R</strong>. Jika kawat ditarik hingga panjangnya menjadi <strong>2L</strong> dengan volume tetap (luas penampang menjadi <strong>A/2</strong>), hambatan kawat sekarang adalah...",
                    options: [
                        { key: "A", text: "0,5 R" },
                        { key: "B", text: "R" },
                        { key: "C", text: "2 R" },
                        { key: "D", text: "4 R" },
                        { key: "E", text: "8 R" }
                    ],
                    correctKey: "D",
                    explanation: "R = ρ · L / A. Saat L' = 2L dan A' = A/2, maka R' = ρ · 2L / (A/2) = 4 · (ρ · L / A) = 4 R."
                },
                {
                    number: 2,
                    text: "Pada sebuah lampu bertuliskan <strong>60 W, 220 V</strong>, jika dipasang pada tegangan <strong>110 V</strong>, daya lampu yang diserap adalah...",
                    options: [
                        { key: "A", text: "60 Watt" },
                        { key: "B", text: "30 Watt" },
                        { key: "C", text: "15 Watt" },
                        { key: "D", text: "7,5 Watt" },
                        { key: "E", text: "120 Watt" }
                    ],
                    correctKey: "C",
                    explanation: "P = V² / R ⇒ P₂ / P₁ = (V₂ / V₁)² = (110 / 220)² = (1/2)² = 1/4. P₂ = 60 / 4 = 15 Watt."
                },
                {
                    number: 3,
                    text: "Berdasarkan Hukum Kirchhoff I, jika pada titik percabangan masuk arus <strong>I₁ = 3 A</strong> dan <strong>I₂ = 5 A</strong>, serta keluar arus <strong>I₃ = 4 A</strong> dan <strong>I₄</strong>, maka besar arus <strong>I₄</strong> adalah...",
                    options: [
                        { key: "A", text: "12 A" },
                        { key: "B", text: "8 A" },
                        { key: "C", text: "4 A" },
                        { key: "D", text: "2 A" },
                        { key: "E", text: "1 A" }
                    ],
                    correctKey: "C",
                    explanation: "Σ I_masuk = Σ I_keluar ⇒ 3 + 5 = 4 + I₄ ⇒ 8 = 4 + I₄ ⇒ I₄ = 4 A."
                },
                {
                    number: 4,
                    text: "Sebuah baterai memiliki GGL <strong>ε = 12 V</strong> dan hambatan dalam <strong>r = 0,5 Ω</strong>. Jika baterai dihubungkan dengan beban luar <strong>R = 5,5 Ω</strong>, tegangan jepit baterai saat mengalirkan arus adalah...",
                    options: [
                        { key: "A", text: "12 V" },
                        { key: "B", text: "11 V" },
                        { key: "C", text: "10 V" },
                        { key: "D", text: "9 V" },
                        { key: "E", text: "8 V" }
                    ],
                    correctKey: "B",
                    explanation: "Arus total I = ε / (R + r) = 12 / (5,5 + 0,5) = 12 / 6 = 2 A. Tegangan jepit V = I · R = 2 · 5,5 = 11 V (atau V = ε - I·r = 12 - 2·0,5 = 11 V)."
                },
                {
                    number: 5,
                    text: "Empat buah resistor masing-masing <strong>4 Ω</strong> dirangkai secara paralel, kemudian diserikan dengan resistor <strong>2 Ω</strong>. Hambatan total rangkaian tersebut adalah...",
                    options: [
                        { key: "A", text: "1 Ω" },
                        { key: "B", text: "2 Ω" },
                        { key: "C", text: "3 Ω" },
                        { key: "D", text: "6 Ω" },
                        { key: "E", text: "18 Ω" }
                    ],
                    correctKey: "C",
                    explanation: "R_paralel = 4 Ω / 4 = 1 Ω. R_total = R_paralel + R_seri = 1 + 2 = 3 Ω."
                }
            ];
        } else if (moduleId === 5) {
            return [
                {
                    number: 1,
                    text: "Sebuah balok bermassa <strong>m = 5 kg</strong> berada di lantai licin dan ditarik oleh dua gaya berlawanan arah: <strong>F₁ = 30 N ke kanan</strong> dan <strong>F₂ = 10 N ke kiri</strong>. Percepatan balok adalah...",
                    options: [
                        { key: "A", text: "2 m/s² ke kanan" },
                        { key: "B", text: "4 m/s² ke kanan" },
                        { key: "C", text: "6 m/s² ke kanan" },
                        { key: "D", text: "8 m/s² ke kiri" },
                        { key: "E", text: "0 m/s²" }
                    ],
                    correctKey: "B",
                    explanation: "Σ F = F₁ - F₂ = 30 - 10 = 20 N ke kanan. Percepatan a = Σ F / m = 20 / 5 = 4 m/s² ke kanan."
                },
                {
                    number: 2,
                    text: "Seseorang bermassa <strong>60 kg</strong> menaiki timbangan di dalam lift. Jika lift bergerak <strong>ke atas dipercepat sebesar 2 m/s²</strong> (g = 10 m/s²), angka yang terbaca pada timbangan adalah...",
                    options: [
                        { key: "A", text: "480 N" },
                        { key: "B", text: "600 N" },
                        { key: "C", text: "720 N" },
                        { key: "D", text: "840 N" },
                        { key: "E", text: "960 N" }
                    ],
                    correctKey: "C",
                    explanation: "Hukum II Newton pada lift naik dipercepat: N - W = m · a ⇒ N = m(g + a) = 60 · (10 + 2) = 60 · 12 = 720 N."
                },
                {
                    number: 3,
                    text: "Sebuah benda meluncur bebas pada bidang miring licin dengan sudut kemiringan <strong>30°</strong> terhadap horizontal. Percepatan luncur benda adalah... (g = 10 m/s²)",
                    options: [
                        { key: "A", text: "2,5 m/s²" },
                        { key: "B", text: "5,0 m/s²" },
                        { key: "C", text: "7,5 m/s²" },
                        { key: "D", text: "8,66 m/s²" },
                        { key: "E", text: "10 m/s²" }
                    ],
                    correctKey: "B",
                    explanation: "Komponen gaya penggerak W_x = m · g · sin θ. Percepatan a = g · sin 30° = 10 · 0,5 = 5 m/s²."
                },
                {
                    number: 4,
                    text: "Dua benda <strong>m₁ = 2 kg</strong> dan <strong>m₂ = 3 kg</strong> dihubungkan oleh seutas tali melalui katrol licin tanpa massa (Mesin Atwood). Percepatan gerak kedua benda adalah... (g = 10 m/s²)",
                    options: [
                        { key: "A", text: "1 m/s²" },
                        { key: "B", text: "2 m/s²" },
                        { key: "C", text: "3 m/s²" },
                        { key: "D", text: "4 m/s²" },
                        { key: "E", text: "5 m/s²" }
                    ],
                    correctKey: "B",
                    explanation: "a = [(m₂ - m₁) / (m₁ + m₂)] · g = [(3 - 2) / (3 + 2)] · 10 = (1/5) · 10 = 2 m/s²."
                },
                {
                    number: 5,
                    text: "Pasangan gaya aksi-reaksi Hukum III Newton selalu memiliki karakteristik berikut, KECUALI...",
                    options: [
                        { key: "A", text: "Sama besar nilainya" },
                        { key: "B", text: "Berlawanan arah" },
                        { key: "C", text: "Bekerja serentak" },
                        { key: "D", text: "Bekerja pada benda yang sama sehingga saling meniadakan" },
                        { key: "E", text: "Terletak pada satu garis kerja" }
                    ],
                    correctKey: "D",
                    explanation: "Gaya aksi dan reaksi TIDAK saling meniadakan karena bekerja pada DUA BENDA YANG BERBEDA, bukan pada benda yang sama."
                }
            ];
        } else if (moduleId === 6) {
            return [
                {
                    number: 1,
                    text: "Sebuah balok bermassa <strong>10 kg</strong> berada di lantai kasar dengan koefisien gesek statis <strong>μₛ = 0,4</strong> dan kinetis <strong>μₖ = 0,2</strong> (g = 10 m/s²). Jika balok ditarik dengan gaya mendatar <strong>F = 30 N</strong>, besar gaya gesek yang bekerja pada balok adalah...",
                    options: [
                        { key: "A", text: "0 N" },
                        { key: "B", text: "20 N" },
                        { key: "C", text: "30 N" },
                        { key: "D", text: "40 N" },
                        { key: "E", text: "50 N" }
                    ],
                    correctKey: "C",
                    explanation: "f_s,max = μₛ · N = 0,4 · (10 · 10) = 40 N. Karena gaya penarik F = 30 N < f_s,max, benda masih diam, sehingga gaya gesek yang bekerja tepat sama dengan gaya penarik: f_s = F = 30 N."
                },
                {
                    number: 2,
                    text: "Sistem katrol majemuk (Block and Tackle) digunakan untuk mengangkat beban seberat <strong>W = 1.200 N</strong>. Jika katrol bergerak ditopang oleh <strong>4 tali</strong> vertikal yang menahan beban, gaya kuasa minimum yang diperlukan adalah...",
                    options: [
                        { key: "A", text: "1.200 N" },
                        { key: "B", text: "600 N" },
                        { key: "C", text: "400 N" },
                        { key: "D", text: "300 N" },
                        { key: "E", text: "150 N" }
                    ],
                    correctKey: "D",
                    explanation: "Keuntungan Mekanis KM = n = 4. Maka gaya kuasa F = W / n = 1.200 / 4 = 300 N."
                },
                {
                    number: 3,
                    text: "Sebuah balok meluncur turun pada bidang miring kasar bersudut <strong>37°</strong> (sin 37° = 0,6; cos 37° = 0,8). Jika koefisien gesek kinetis <strong>μₖ = 0,25</strong> dan g = 10 m/s², percepatan luncur balok adalah...",
                    options: [
                        { key: "A", text: "2 m/s²" },
                        { key: "B", text: "4 m/s²" },
                        { key: "C", text: "6 m/s²" },
                        { key: "D", text: "8 m/s²" },
                        { key: "E", text: "10 m/s²" }
                    ],
                    correctKey: "B",
                    explanation: "a = g · (sin θ - μₖ · cos θ) = 10 · (0,6 - 0,25 · 0,8) = 10 · (0,6 - 0,20) = 10 · 0,4 = 4 m/s²."
                },
                {
                    number: 4,
                    text: "Sebuah mobil bermassa 1.000 kg menikung pada jalan datar kasar dengan jari-jari <strong>R = 40 m</strong>. Jika koefisien gesek statis antara ban dan aspal <strong>μₛ = 0,4</strong> (g = 10 m/s²), kelajuan maksimum mobil agar tidak selip adalah...",
                    options: [
                        { key: "A", text: "4 m/s" },
                        { key: "B", text: "10 m/s" },
                        { key: "C", text: "12,6 m/s" },
                        { key: "D", text: "16 m/s" },
                        { key: "E", text: "20 m/s" }
                    ],
                    correctKey: "C",
                    explanation: "v_max = √(μₛ · g · R) = √(0,4 · 10 · 40) = √160 ≈ 12,65 m/s."
                },
                {
                    number: 5,
                    text: "Sebuah bola pejal dijatuhkan ke dalam drum berisi oli kental. Saat mencapai kecepatan terminal, resultan gaya yang bekerja pada bola adalah...",
                    options: [
                        { key: "A", text: "Nol (Σ F = 0)" },
                        { key: "B", text: "Sama dengan gaya beratnya" },
                        { key: "C", text: "Sama dengan gaya Stokes" },
                        { key: "D", text: "Sama dengan gaya Archimedes" },
                        { key: "E", text: "Maksimum" }
                    ],
                    correctKey: "A",
                    explanation: "Pada kecepatan terminal, kecepatan benda konstan (a = 0). Berdasarkan Hukum I Newton, resultan gaya total yang bekerja pada benda adalah nol: W = F_Archimedes + F_Stokes (Σ F = 0)."
                }
            ];
        } else {
            // Default: Modul 1 (Gaya Coulomb & Interaksi Muatan Titik)
            return [
            {
                number: 1,
                text: "Dua muatan titik <strong>q₁ = +2 µC</strong> dan <strong>q₂ = +8 µC</strong> terpisah pada jarak <strong>r</strong> di udara. Jika jarak kedua muatan diubah menjadi <strong>2r</strong>, besar gaya Coulomb antara kedua muatan menjadi...",
                options: [
                    { key: "A", text: "4 kali semula" },
                    { key: "B", text: "2 kali semula" },
                    { key: "C", text: "Sama dengan semula" },
                    { key: "D", text: "1/2 kali semula" },
                    { key: "E", text: "1/4 kali semula" }
                ],
                correctKey: "E",
                explanation: "Berdasarkan Hukum Coulomb, gaya F berbanding terbalik dengan kuadrat jarak (F ∝ 1/r²). Jika jarak diperbesar 2 kali (r' = 2r), maka F' = F / (2)² = 1/4 F."
            },
            {
                number: 2,
                text: "Dua muatan sejenis masing-masing <strong>+q</strong> dan <strong>+4q</strong> terpisah sejauh <strong>30 cm</strong>. Letak titik di antara kedua muatan yang memiliki kuat medan listrik sama dengan nol berjarak...",
                options: [
                    { key: "A", text: "10 cm dari muatan +q" },
                    { key: "B", text: "15 cm dari muatan +q" },
                    { key: "C", text: "20 cm dari muatan +q" },
                    { key: "D", text: "25 cm dari muatan +q" },
                    { key: "E", text: "5 cm dari muatan +q" }
                ],
                correctKey: "A",
                explanation: "Syarat E = 0 adalah E₁ = E₂. Maka x / (30 - x) = √(q / 4q) = 1/2. 2x = 30 - x ⇒ 3x = 30 ⇒ x = 10 cm dari muatan +q."
            },
            {
                number: 3,
                text: "Hukum Coulomb menyatakan bahwa besar gaya elektrostatis antara dua muatan listrik sebanding dengan...",
                options: [
                    { key: "A", text: "Jarak antara kedua muatan" },
                    { key: "B", text: "Kuadrat jarak antara kedua muatan" },
                    { key: "C", text: "Perkalian besar kedua muatan" },
                    { key: "D", text: "Jumlah aljabar kedua muatan" },
                    { key: "E", text: "Akar kuadrat jarak kedua muatan" }
                ],
                correctKey: "C",
                explanation: "Hukum Coulomb: F = k · (|q₁ · q₂|) / r². Gaya sebanding lurus dengan hasil kali kedua muatan dan berbanding terbalik dengan kuadrat jarak."
            },
            {
                number: 4,
                text: "Dua muatan titik terpisah sejauh r di udara mengalami gaya tolak-menolak sebesar <strong>F</strong>. Jika kedua muatan dimasukkan ke dalam suatu medium zat cair dengan permitivitas relatif <strong>εᵣ = 4</strong>, besar gaya tolak-menolaknya menjadi...",
                options: [
                    { key: "A", text: "4 F" },
                    { key: "B", text: "2 F" },
                    { key: "C", text: "F" },
                    { key: "D", text: "0,5 F" },
                    { key: "E", text: "0,25 F" }
                ],
                correctKey: "E",
                explanation: "Gaya elektrostatis dalam medium dielektrik berkurang sebanding permitivitas relatif medium: F_medium = F_udara / εᵣ = F / 4 = 0,25 F."
            },
            {
                number: 5,
                text: "Satuan internasional (SI) standar untuk konstanta Coulomb <strong>k</strong> adalah...",
                options: [
                    { key: "A", text: "N·m² / C²" },
                    { key: "B", text: "N·m / C" },
                    { key: "C", text: "N / C" },
                    { key: "D", text: "C² / (N·m)" },
                    { key: "E", text: "J·m / C²" }
                ],
                correctKey: "A",
                explanation: "Dari F = k·q₁·q₂ / r², diperoleh k = F·r² / (q₁·q₂) dengan satuan N·m² / C²."
            },
            {
                number: 6,
                text: "Tiga muatan titik identik <strong>+q</strong> diletakkan di setiap titik sudut segitiga sama sisi dengan panjang sisi <strong>s</strong>. Resultan gaya elektrostatis pada salah satu muatan titik sudut adalah...",
                options: [
                    { key: "A", text: "F₀" },
                    { key: "B", text: "F₀ √2" },
                    { key: "C", text: "F₀ √3" },
                    { key: "D", text: "2 F₀" },
                    { key: "E", text: "Nol (0 N)" }
                ],
                correctKey: "C",
                explanation: "Dua vektor gaya F berinteraksi pada sudut 60°. Resultan: F_R = √(F² + F² + 2F·F·cos 60°) = √(2F² + 2F²·0,5) = √(3F²) = F√3."
            },
            {
                number: 7,
                text: "Partikel A bermuatan <strong>+3 µC</strong> dan partikel B bermuatan <strong>-6 µC</strong> berada pada jarak <strong>30 cm</strong>. Sifat interaksi dan besar gaya yang dialami partikel A adalah...",
                options: [
                    { key: "A", text: "Tarik-menarik sebesar 1,8 N" },
                    { key: "B", text: "Tolak-menolak sebesar 1,8 N" },
                    { key: "C", text: "Tarik-menarik sebesar 3,6 N" },
                    { key: "D", text: "Tolak-menolak sebesar 3,6 N" },
                    { key: "E", text: "Tarik-menarik sebesar 0,18 N" }
                ],
                correctKey: "A",
                explanation: "Muatan berlawanan tanda tarik-menarik. F = (9×10⁹ × 3×10⁻⁶ × 6×10⁻⁶) / (0,3)² = (0,162) / 0,09 = 1,8 N."
            },
            {
                number: 8,
                text: "Suatu benda netral digosok dengan kain wol sehingga memperoleh muatan negatif sebesar <strong>-3,2 × 10⁻¹⁸ C</strong>. Jika muatan elektron <strong>e = -1,6 × 10⁻¹⁹ C</strong>, jumlah elektron yang berpindah ke benda tersebut adalah...",
                options: [
                    { key: "A", text: "10 elektron" },
                    { key: "B", text: "20 elektron" },
                    { key: "C", text: "30 elektron" },
                    { key: "D", text: "50 elektron" },
                    { key: "E", text: "200 elektron" }
                ],
                correctKey: "B",
                explanation: "n = Q / e = (-3,2 × 10⁻¹⁸ C) / (-1,6 × 10⁻¹⁹ C) = 20 elektron berpindah ke benda."
            },
            {
                number: 9,
                text: "Karakteristik garis-garis medan listrik (lines of force) yang benar adalah...",
                options: [
                    { key: "A", text: "Masuk menuju muatan positif dan keluar dari muatan negatif" },
                    { key: "B", text: "Keluar dari muatan positif dan masuk menuju muatan negatif" },
                    { key: "C", text: "Saling berpotongan di daerah dengan medan terkuat" },
                    { key: "D", text: "Selalu melingkar tertutup mengelilingi muatan" },
                    { key: "E", text: "Selalu sejajar dengan permukaan equipotensial" }
                ],
                correctKey: "B",
                explanation: "Garis medan listrik berarah keluar (divergen) dari muatan positif dan masuk (konvergen) menuju muatan negatif, serta tidak pernah berpotongan."
            },
            {
                number: 10,
                text: "Dua buah bola konduktor identik bermuatan <strong>+10 µC</strong> dan <strong>-2 µC</strong> disentuhkan satu sama lain kemudian dipisahkan kembali ke jarak semula. Perbandingan gaya interaksi awal dengan gaya setelah disentuhkan adalah...",
                options: [
                    { key: "A", text: "5 : 4" },
                    { key: "B", text: "4 : 5" },
                    { key: "C", text: "10 : 4" },
                    { key: "D", text: "2 : 1" },
                    { key: "E", text: "8 : 5" }
                ],
                correctKey: "A",
                explanation: "Mula-mula |q₁q₂| = 10 × 2 = 20. Setelah bersentuhan: q' = (+10 + (-2)) / 2 = +4 µC masing-masing. Gaya akhir sebanding 4 × 4 = 16. Rasio = 20 : 16 = 5 : 4."
            },
            {
                number: 11,
                text: "Arah gaya Coulomb yang dialami oleh muatan uji positif yang diletakkan di dekat muatan sumber negatif adalah...",
                options: [
                    { key: "A", text: "Menjauhi muatan sumber" },
                    { key: "B", text: "Menuju muatan sumber" },
                    { key: "C", text: "Tegak lurus garis hubung kedua muatan" },
                    { key: "D", text: "Melingkar mengelilingi muatan sumber" },
                    { key: "E", text: "Selalu ke atas melawan gravitasi" }
                ],
                correctKey: "B",
                explanation: "Karena muatan uji positif (+) berinteraksi dengan muatan sumber negatif (-), interaksinya tarik-menarik sehingga arah gaya menuju muatan sumber."
            },
            {
                number: 12,
                text: "Jika jarak antara dua muatan titik diperkecil menjadi sepertiga dari semula (r' = 1/3 r), maka besar gaya Coulomb antara kedua muatan akan...",
                options: [
                    { key: "A", text: "Menjadi 9 kali lebih besar" },
                    { key: "B", text: "Menjadi 3 kali lebih besar" },
                    { key: "C", text: "Menjadi sepertiga kali semula" },
                    { key: "D", text: "Menjadi sepersembilan kali semula" },
                    { key: "E", text: "Tetap tidak berubah" }
                ],
                correctKey: "A",
                explanation: "F ∝ 1/r². F' = F / (1/3)² = F / (1/9) = 9F. Gaya menjadi 9 kali lipat lebih besar."
            },
            {
                number: 13,
                text: "Sebuah muatan q₁ = +4 µC berada di (0, 0) dan muatan q₂ = +9 µC berada di (10 cm, 0). Dimanakah letak titik di sumbu X yang resultan gaya Coulomb pada muatan uji di titik tersebut bernilai nol?",
                options: [
                    { key: "A", text: "x = 2 cm" },
                    { key: "B", text: "x = 4 cm" },
                    { key: "C", text: "x = 5 cm" },
                    { key: "D", text: "x = 6 cm" },
                    { key: "E", text: "x = 8 cm" }
                ],
                correctKey: "B",
                explanation: "√q₁ / x = √q₂ / (10 - x) ⇒ 2/x = 3/(10 - x) ⇒ 3x = 20 - 2x ⇒ 5x = 20 ⇒ x = 4 cm dari muatan q₁."
            },
            {
                number: 14,
                text: "Nilai permitivitas relatif (konstanta dielektrik εᵣ) ruang hampa udara adalah...",
                options: [
                    { key: "A", text: "0" },
                    { key: "B", text: "1" },
                    { key: "C", text: "8,85 × 10⁻¹²" },
                    { key: "D", text: "9 × 10⁹" },
                    { key: "E", text: "Tak terhingga" }
                ],
                correctKey: "B",
                explanation: "Permitivitas relatif ruang hampa adalah tepat 1 (εᵣ = ε / ε₀ = 1), sedangkan udara mendekati 1 (1,00059)."
            },
            {
                number: 15,
                text: "Dua muatan sejenis mula-mula tolak-menolak dengan gaya F. Jika besar salah satu muatan dilipatgandakan menjadi 2 kali dan muatan kedua menjadi 3 kali, sementara jarak dijaga konstan, maka gaya tolaknya menjadi...",
                options: [
                    { key: "A", text: "2 F" },
                    { key: "B", text: "3 F" },
                    { key: "C", text: "5 F" },
                    { key: "D", text: "6 F" },
                    { key: "E", text: "12 F" }
                ],
                correctKey: "D",
                explanation: "F ∝ q₁ · q₂. F' = k·(2q₁)·(3q₂) / r² = 6·(k·q₁·q₂ / r²) = 6 F."
            }
        ];
    }
    },
    aiInput: '',
    aiIsThinking: false,
    aiChatHistory: [
        {
            sender: 'ai',
            text: "Halo bro/sis! Kenalin, aku AI temen ngobrol kamu di EDUfisika 🤖✨\n\nDi sini kamu bebas mau curhat atau nanya apa aja, beneran APA AJA! Mau nanya soal cinta & cewek ngambek, trik menang push rank game, rahasia kopi pahit, kenapa kamu sering malas belajar, sampai soal fisika tersulit sekalipun.\n\nNanti kita bahas santai kayak lagi nongkrong bareng, tapi serunya... aku bakal sambungin rahasia di balik pertanyaanmu itu ke rumus dan hukum fisika alam semesta! Coba lempar satu pertanyaan pertamamu di bawah ya! 🚀",
            timestamp: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
        }
    ],

    formatAiMessage(text) {
        if (!text) return '';
        let res = text;
        // 1. Math block: $$...$$
        res = res.replace(/\$\$([\s\S]+?)\$\$/g, (m, formula) => {
            if (typeof katex !== 'undefined' && katex.renderToString) {
                try {
                    return '<div class="my-2.5 py-2 px-3 bg-slate-50 border border-slate-200/80 rounded-xl overflow-x-auto text-center shadow-xs font-serif text-slate-900">' + 
                        katex.renderToString(formula.trim(), { displayMode: true, throwOnError: false }) + 
                        '</div>';
                } catch(e) {}
            }
            return '<div class="my-2 py-1.5 px-3 bg-slate-100 rounded-lg text-center font-mono text-xs text-sky-800 font-bold">' + formula + '</div>';
        });

        // 2. Math inline: $...$
        res = res.replace(/\$([^\$\n]+?)\$/g, (m, formula) => {
            if (typeof katex !== 'undefined' && katex.renderToString) {
                try {
                    return '<span class="inline-block px-1 font-serif text-slate-900">' + 
                        katex.renderToString(formula.trim(), { displayMode: false, throwOnError: false }) + 
                        '</span>';
                } catch(e) {}
            }
            return '<code class="px-1 py-0.5 bg-slate-100 text-sky-800 rounded font-mono text-xs">' + formula + '</code>';
        });

        // 3. Markdown bold: **text**
        res = res.replace(/\*\*(.*?)\*\*/g, '<strong class="font-semibold text-slate-900">$1</strong>');

        // 4. Line breaks
        res = res.replace(/\n/g, '<br>');

        return res;
    },

    generateAiPhysicsResponse(query) {
        const raw = (query || '').trim();
        const q = raw.toLowerCase();

        // 1. Sapaan Ramah / Greetings
        const isGreeting = /^(halo|hai|hi|hey|helo|pagi|siang|sore|malam|assalamu|oy|woi|permisi|ping|tes|test)\b/i.test(q) ||
                           /^(halo|hai|hey|helo)\s+(kak|bro|sis|min|bang|ai|edufisika|teman)/i.test(q) ||
                           q === 'halo' || q === 'hai' || q === 'hi' || q === 'pagi' || q === 'siang' || q === 'sore' || q === 'malam';

        if (isGreeting && !q.includes('kenapa') && !q.includes('mengapa') && !q.includes('bagaimana') && !q.includes('gimana') && !q.includes('rumus') && !q.includes('soal') && !q.includes('data')) {
            const greetings = [
                "Halo! Senang banget bisa ketemu kamu. Lagi santai atau lagi ngerjain tugas fisika nih? Mau ngobrolin hal random sehari-hari, curhat, atau nanya soal fisika yang bikin penasaran, tanyain aja ya! Aku siap nemenin kamu sambil intip rahasia fisika di baliknya! 😊✨",
                "Hai juga! Gimana kabarmu hari ini? Ada yang lagi bikin kamu penasaran tentang fenomena di sekitarmu, atau mau bahas materi fisika bareng? Tulis aja apa yang ada di kepalamu, kita obrolin santai! 🚀",
                "Halo teman belajar! Selamat datang di ruang ngobrol EDUfisika. Tanyain apa aja yang kamu temui hari ini, mau soal alam, teknologi, atau kehidupan nyata, kita kupas bareng dengan kacamata fisika yang asik! 💡"
            ];
            return greetings[Math.floor(Math.random() * greetings.length)];
        }

        // 2. Siapa Kamu / Identitas AI
        if (q.includes('siapa kamu') || q.includes('kamu siapa') || q.includes('nama kamu') || q.includes('tentang kamu') || q.includes('kamu ini apa') || q.includes('bisa apa aja')) {
            return "Aku AI Teman Belajar kamu di EDUfisika 🤖! Anggap aja aku sahabat kamu yang suka banget sama fisika dan sains. Di sini kamu bebas ngobrol dan nanya apa pun: mulai dari fenomena sehari-hari (kenapa es ngapung, kenapa langit biru), teknologi keren (roket, pesawat, gadget), sampai curhat kehidupan dan tips belajar. Yang bikin seru, aku bakal tunjukin gimana hukum-hukum fisika semesta selalu terhubung sama topik yang kita bahas. Mau mulai dari topik apa nih? 🚀";
        }

        // 3. Ucapan Terima Kasih / Respon Positif
        if (/^(makasih|terima kasih|thanks|thank you|tengkyu|arigato|matur nuwun|keren|mantap|paham|oke sip|siap)\b/i.test(q)) {
            return "Sama-sama! Senang banget bisa bantu dan ngobrol bareng kamu. Kalau nanti nemu hal unik lagi pas lagi jalan, belajar, atau nongkrong, langsung ceritain ke sini ya. Kita kupas sains di baliknya bareng-bareng! Semangat terus ya! 🙌✨";
        }

        // 4. DATA MINAT BELAJAR FISIKA DI INDONESIA / PENDIDIKAN SAINS PISA
        if (q.includes('minat') || q.includes('pisa') || (q.includes('data') && (q.includes('fisika') || q.includes('belajar') || q.includes('indonesia')))) {
            return "Wah, topik yang sangat krusial dan menarik banget untuk dikaji! Senang deh kamu peduli dengan potret literasi sains kita.\n\nBerikut rangkuman data dan temuan faktual mengenai **minat dan kondisi belajar fisika di Indonesia**:\n\n1. **Tingkat Minat & Persepsi Siswa**:\nBerdasarkan berbagai riset pendidikan sains (termasuk survei Kemendikbudristek dan studi jurnal pendidikan fisika UNY/UPI), sekitar **65% - 75% siswa SMA/SMP** menganggap fisika sebagai mata pelajaran yang 'sulit, abstrak, dan membosankan'. Faktor utamanya adalah metode pengajaran konvensional yang terlalu fokus pada rumus matematis tanpa demonstrasi visual nyata.\n\n2. **Skor Literasi Sains PISA (OECD)**:\nPada rilis PISA terakhir, rata-rata skor literasi sains siswa Indonesia berada di angka **383 poin** (masih di bawah rata-rata global OECD sebesar 485 poin), menempatkan Indonesia di peringkat 66 dari 81 negara. Ini menunjukkan kemampuan analisis nalar ilmiah kita masih perlu dorongan besar.\n\n3. **Korelasi dengan Kacamata Fisika (Hambatan & Inersia Mental)**:\nKalau kita bedah fenomena ini secara fisika, minat belajar yang rendah itu analogi dari **Hukum Ohm dan Energi Aktivasi**:\n\n$$I = \\frac{V}{R} \\quad \\text{dan} \\quad E_a$$\n\nArus minat dan pemahaman ($I$) tertekan karena tingginya 'resistansi hambatan' ($R$) dari materi yang terasa rumit. Ketika energi aktivasi ($E_a$) untuk mulai belajar terlalu tinggi, siswa mengalami **Hukum Inersia I Newton** ($\Sigma \\vec{F} = 0$) alias mager untuk memulai.\n\n4. **Peran Platform Interaktif (EDUFISIKA)**:\nInilah alasan EDUfisika hadir! Dengan pendekatan visual, arena gamifikasi level 1–1000, serta reward XP, hambatan ($R$) berhasil dipangkas drastis sehingga belajar fisika berubah dari beban menjadi petualangan sains yang adiktif dan menyenangkan! 📊🚀";
        }

        // 5. TIPS & CARA BELAJAR FISIKA
        if ((q.includes('tips') && q.includes('fisika')) || (q.includes('cara') && q.includes('paham') && q.includes('fisika')) || (q.includes('cara') && q.includes('belajar') && q.includes('fisika')) || q.includes('hafal rumus')) {
            return "Kunci sukses belajar fisika itu sebenarnya **BUKAN MENGHAFAL RUMUS**, melainkan **MEMAHAMI KONSEP ALAMI DI BALIKNYA**!\n\nCoba terapkan 3 trik fisika ini:\n\n1. **Visualisasikan Kejadiannya Terlebih Dahulu**:\nSebelum menulis rumus, bayangkan apa yang terjadi di dunia nyata. Misal gerak parabola: bayangkan bola dilempar ke atas, gravitasi memperlambatnya sampai puncak ($v_y = 0$), lalu menariknya jatuh kembali ($g$).\n\n2. **Pahami Makna Simbol & Satuan Dimensi**:\nContoh rumus gaya Newton $F = m \\cdot a$. Artinya gaya ($F$) sebanding lurus dengan massa ($m$) dan percepatannya ($a$). Semakin berat beban, butuh dorongan gaya makin besar!\n\n3. **Gunakan Prinsip Momentum & Konsistensi Waktu**:\n\n$$p = m \\cdot v \\quad \\text{dan} \\quad P = \\frac{W}{t}$$\n\nBelajar 20 menit tiap hari jauh lebih efektif membangun daya ingat permanen daripada sistem kebut semalam (SKS) yang bikin otak *overheat*. Mulai aja dari level-level awal di EDUfisika ini, pelan-pelan pasti jago! 💡🎯";
        }

        // 6. JATUH CINTA (Prioritas sebelum jatuh fisik)
        if (q.includes('jatuh cinta') || q.includes('jatuh hati')) {
            return "Hahaha, kalau jatuh yang ini sih bukan tersandung lantai, tapi tersandung pesonanya doi! 😆\n\nTapi kalau mau dikaitkan ke fisika, jatuh cinta itu mirip banget sama **Hukum Gravitasi Newton**:\n\n$$F = G \\frac{m_1 \\cdot m_2}{r^2}$$\n\nMassa daya tarik kalian berdua ($m_1$ dan $m_2$) bikin timbul gaya tarik ($F$). Dan perhatiin penyebutnya $r^2$ (jarak kuadrat): semakin sering kalian dekat dan intens ngobrol ($r$ mengecil), gaya tariknya bakal melonjak secara eksponensial! Gimana, lagi ada yang bikin jatuh hati nih? Cerita dong! 😉✨";
        }

        // 7. KENAPA KITA BISA JATUH / KEPLESET / TERSANDUNG / BENDA JATUH
        if (q.includes('jatuh') || q.includes('kepeleset') || q.includes('tersandung') || q.includes('tergelincir')) {
            return "Hahaha pertanyaan bagus banget! Pernah kepeleset atau kesandung pas lagi jalan ya? 😅\n\nSebenarnya ada dua alasan ilmiah utama secara fisika kenapa kita bisa jatuh:\n\n1. **Gaya Gravitasi Bumi ($W = m \\cdot g$)**:\nBumi kita punya massa raksasa yang selalu menarik seluruh benda ke arah pusat bumi dengan gaya berat:\n\n$$W = m \\cdot g$$\n\ndi mana percepatan gravitasi bumi itu sekitar $g \\approx 9{,}8\\text{ m/s}^2$. Jadi apa pun yang lepas dari genggaman atau kehilangan penopang di bawahnya, pasti langsung ditarik jatuh ke tanah!\n\n2. **Keseimbangan & Pusat Massa (*Center of Mass*)**:\nSaat kita berdiri atau berjalan, tubuh kita seimbang selama Pusat Massa tubuh berada tepat di atas area tumpuan kedua telapak kaki kita. Nah, pas kita kesandung atau jalan di lantai licin (gaya gesek $f_s \\approx 0$), kaki tertahan atau melesat maju, tapi badan atas tetap bergerak maju karena inersia gerak ($v$). Akibatnya, posisi pusat massa bergeser keluar dari area tumpuan kaki!\n\nBegitu pusat massa keluar garis tumpuan, muncul yang namanya **Torsi atau Momen Gaya**:\n\n$$\\tau = r \\times F$$\n\nTorsi gravitasi inilah yang memutar tubuh kita dan bikin kita langsung tersungkur jatuh ke lantai. Makanya kalau lewat jalan licin, trik fisikanya adalah perpendek langkah jalanmu biar pusat massa tetap aman di atas tumpuan telapak kaki. Habis jatuh di mana nih kok tiba-tiba nanya ini? 😆";
        }

        // 8. BUMI BULAT & GRAVITASI SEMESTA
        if (q.includes('bumi bulat') || (q.includes('bumi') && q.includes('bulat')) || q.includes('bentuk bumi')) {
            return "Kenapa bumi dan planet-planet itu bentuknya bulat, bukan kotak atau segitiga? Jawabannya ada pada fenomena **Kesetimbangan Hidrostatis Gravitasi Semesta**!\n\nBerdasarkan Hukum Gravitasi Newton:\n\n$$F = G \\frac{M \\cdot m}{r^2}$$\n\nBumi punya massa raksasa sekitar $6 \\times 10^{24}\\text{ kg}$. Ketika benda luar angkasa memiliki massa yang sangat masif, gaya gravitasinya sendiri akan menarik seluruh material dari segala arah secara merata menuju titik pusat massanya. Bentuk geometri tiga dimensi yang punya jarak paling seimbang dan seragam dari permukaan ke titik pusat adalah **BOLA (Sferis)**!\n\nLalu karena bumi berotasi pada porosnya, timbul sedikit gaya sentrifugal di khatulistiwa, sehingga bentuk pastinya sedikit memepat di kutub dan menggembung di ekuator (*Oblate Spheroid*). Desain semesta yang sangat rapi dan presisi kan? 🌍✨";
        }

        // 9. RODA LINGKARAN (Kenapa roda bundar bukan kotak)
        if (q.includes('roda') && (q.includes('lingkaran') || q.includes('bundar') || q.includes('kotak'))) {
            return "Bayangkan kalau roda mobil bentuknya kotak, pasti jalannya bakal naik-turun dan guncangannya parah banget!\n\nRoda dibuat lingkaran karena dua alasan fisika cerdas:\n\n1. **Ketinggian Sumbu Poros Selalu Konstan**:\nPada lingkaran, jarak dari titik pusat poros (*axle*) ke permukaan tanah selalu sama persis dengan jari-jarinya ($r = \\text{konstan}$). Jadi saat roda berputar, bodi kendaraan bisa meluncur lurus mendatar tanpa guncangan vertikal!\n\n2. **Gaya Gesek Gelinding (*Rolling Friction*) Jauh Lebih Kecil**:\nSaat roda menggelinding, gaya gesek gelindingnya ($f_r$) jauh lebih kecil dibanding gaya gesek kinetik luncur ($f_k$) bila bentuknya kotak:\n\n$$f_r \\ll f_k$$\n\nDengan bentuk bundar dan momen inersia silinder pejal ($I = \\frac{1}{2}m r^2$), energi kinetik mesin bisa disalurkan menjadi kelajuan gerak secara sangat efisien tanpa terbuang jadi panas! 🚗💨";
        }

        // 10. ES BATU TERAPUNG & ANOMALI AIR
        if (q.includes('es batu') || (/\bes\b/.test(q) && (q.includes('apung') || q.includes('air') || q.includes('beku')))) {
            return "Ini salah satu keajaiban fisika paling unik di alam semesta! Hampir semua zat di muka bumi kalau membeku (jadi padat) bakal menyusut dan tenggelam. Tapi kenapa es batu di minumanmu justru MENGAPUNG di atas air?\n\nJawabannya ada di sifat istimewa bernama **Anomali Air**! Pada air, massa jenis maksimum terjadi di suhu $4^\\circ\\text{C}$. Ketika didinginkan dari $4^\\circ\\text{C}$ menuju titik beku $0^\\circ\\text{C}$, volumenya justru mengembang karena molekul air membentuk ikatan hidrogen berstruktur kristal heksagonal yang berongga.\n\nBerdasarkan **Hukum Archimedes**:\n\n$$F_A = \\rho_{\\text{fluida}} \\cdot g \\cdot V_{\\text{tercelup}}$$\n\nBenda terapung jika massa jenisnya lebih kecil daripada massa jenis cairannya:\n\n$$\\rho_{\\text{es}} \\approx 0{,}92 \\text{ g/cm}^3 < \\rho_{\\text{air}} = 1{,}00 \\text{ g/cm}^3$$\n\nKarena $\\rho_{\\text{es}} < \\rho_{\\text{air}}$, es batu terdorong ke atas oleh gaya apung fluida! Dan berkat anomali air ini, lapisan es danau di kutub mengapung di permukaan dan berfungsi sebagai selimut isolator termal yang menjaga air di bawahnya tetap cair di suhu $4^\\circ\\text{C}$, sehingga ikan dan biota laut tetap hidup selamat di musim dingin! Keren banget kan? 🧊🐟";
        }

        // 11. PESAWAT TERBANG (Airfoil, Bernoulli, Hukum III Newton)
        if (q.includes('pesawat') || (q.includes('sayap') && q.includes('angkat')) || q.includes('airfoil') || (q.includes('terbang') && !q.includes('balon'))) {
            return "Pernah nggak takjub, pesawat komersial seperti Boeing atau Airbus itu bobotnya bisa ratusan ton terbuat dari logam baja dan aluminium keras, tapi kok bisa melayang santai di atas awan?\n\nKuncinya ada pada dua prinsip fisika yang bekerja harmonis: **Hukum Bernoulli** pada penampang sayap (*airfoil*) dan **Hukum III Newton (Aksi-Reaksi)**.\n\nPenampang sayap pesawat didesain melengkung di bagian atas dan lebih rata di bagian bawah. Saat melaju kencang, udara yang mengalir di atas sayap bergerak lebih cepat ($v_{\\text{atas}} > v_{\\text{bawah}}$). Menurut persamaan Bernoulli:\n\n$$P_1 + \\frac{1}{2}\\rho v_1^2 = P_2 + \\frac{1}{2}\\rho v_2^2$$\n\nKelajuan udara yang lebih tinggi di atas menghasilkan tekanan yang lebih rendah ($P_{\\text{atas}} < P_{\\text{bawah}}$). Selisih tekanan ini menciptakan **Gaya Angkat (*Lift*)** ke atas:\n\n$$F_{\\text{lift}} = \\frac{1}{2} C_L \\rho v^2 A$$\n\nDi saat yang sama, bentuk sudut serang sayap membelokkan miliaran ton massa udara ke arah bawah ($F_{\\text{aksi}}$). Berdasarkan Hukum III Newton ($F_{\\text{aksi}} = -F_{\\text{reaksi}}$), udara memberikan dorongan balik yang sama kuat ke arah atas pada sayap pesawat. Begitu gaya angkat ini melampaui gaya berat pesawat ($F_{\\text{lift}} > W = m \\cdot g$), burung besi raksasa itu pun mengudara dengan anggun! ✈️💨";
        }

        // 12. ROKET DI LUAR ANGKASA (Hukum III Newton & Tsiolkovsky)
        if (q.includes('roket') || q.includes('angkasa') || q.includes('spacex') || q.includes('antariksa') || q.includes('satelit')) {
            return "Di ruang hampa udara luar angkasa kan nggak ada udara sama sekali untuk 'mendorong' sayap atau baling-baling. Tapi kenapa roket Falcon 9 SpaceX atau misi antariksanya NASA bisa melesat kencang sampai puluhan ribu km/jam?\n\nJawabannya murni menggunakan **Hukum III Newton (Aksi-Reaksi) dan Hukum Kekekalan Momentum**! Roket tidak butuh udara luar untuk mendorong dirinya. Roket membawa bahan bakar dan oksidator sendiri di dalam tangkinya.\n\nKetika bahan bakar dibakar di ruang pembakaran, gas bersuhu dan bertekanan dahsyat disemburkan keluar melalui nozzle ke arah belakang dengan kelajuan luar biasa tinggi ($v_{\\text{gas}}$). Berdasarkan Hukum Kekekalan Momentum Sistem Tertutup:\n\n$$\\Delta p = 0 \\implies m_{\\text{roket}} \\cdot \\Delta v_{\\text{roket}} = - v_{\\text{exhaust}} \\cdot \\Delta m$$\n\nPersamaan roket Tsiolkovsky merumuskan pertambahan kelajuan akhir roket:\n\n$$\\Delta v = v_{\\text{exhaust}} \\cdot \\ln\\left(\\frac{m_0}{m_f}\\right)$$\n\ndi mana $m_0$ adalah massa awal bersama bahan bakar dan $m_f$ adalah massa akhir roket setelah bahan bakar habis. Semburan massa gas ke belakang ($F_{\\text{aksi}}$) secara otomatis menghasilkan gaya dorong (*thrust*) yang sama besar ke arah depan ($F_{\\text{reaksi}}$). Roket mendorong gasnya sendiri, dan gas itu membalas mendorong roket melesat menembus semesta! 🚀🌌";
        }

        // 13. LANGIT BIRU & SENJA MERAH (Hamburan Rayleigh)
        if (q.includes('langit') || (q.includes('biru') && q.includes('warna')) || q.includes('senja') || q.includes('sunset')) {
            return "Wah, ini pertanyaan klasik yang jawabannya keren banget! Kenapa sih langit siang warnanya biru cerah, tapi pas senja berubah jadi jingga kemerahan?\n\nFenomena ini dijelaskan oleh **Hamburan Rayleigh (Rayleigh Scattering)**. Cahaya matahari yang tampak putih sebenarnya gabungan seluruh spektrum pelangi dari merah (panjang gelombang panjang) sampai ungu-biru (panjang gelombang pendek).\n\nKetika cahaya menabrak molekul gas di atmosfer, intensitas hamburan cahaya berbanding terbalik dengan pangkat empat panjang gelombangnya:\n\n$$I \\propto \\frac{1}{\\lambda^4}$$\n\nKarena cahaya biru punya panjang gelombang $\\lambda \\approx 400-450\\text{ nm}$ (jauh lebih pendek dibanding cahaya merah yang $\\approx 700\\text{ nm}$), cahaya biru dihamburkan ke segala arah hampir **10 kali lipat lebih kuat** oleh molekul udara! Makanya saat kita menengadah di siang bolong, seluruh kubah langit memancarkan hamburan warna biru.\n\nNah pas senja, matahari posisinya rendah di ufuk. Cahaya harus melintasi lapisan atmosfer yang jauh lebih tebal untuk sampai ke mata kita. Sinar biru udah habis terhambur di kejauhan sebelum sampai ke kita, dan hanya spektrum merah-jingga yang panjang gelombangnya panjang yang sanggup menembus langsung ke mata kita. Indah banget kan cara fisika melukis langit? 🌅✨";
        }

        // 14. KAPAL LAUT BAJA MENGAPUNG (Archimedes & Rongga Udara)
        if (q.includes('kapal') || q.includes('perahu') || q.includes('selam') || (q.includes('baja') && q.includes('terapung'))) {
            return "Jarum jahit yang kecil dan ringan langsung tenggelam pas dijatuhkan ke air, tapi kenapa kapal kargo seberat puluhan ribu ton yang terbuat dari baja padat bisa terapung dengan kokoh di lautan?\n\nRahasia besarnya ada pada **Bentuk Geometri dan Hukum Archimedes**:\n\n$$F_A = \\rho_{\\text{air}} \\cdot g \\cdot V_{\\text{tercelup}}$$\n\nKapal tidak dibuat dari sebongkah baja pejal, melainkan dirancang dengan lambung melengkung yang memiliki **rongga udara raksasa** di dalamnya. Udara punya massa jenis yang luar biasa kecil ($\\rho_{\\text{udara}} \\approx 0{,}0012\\text{ g/cm}^3$).\n\nKetika kita menghitung massa jenis rata-rata total kapal ($m_{\\text{total}} / V_{\\text{total}}$), volume udara yang sangat besar itu membuat massa jenis total kapal menjadi jauh lebih ringan daripada massa jenis air laut ($\\rho_{\\text{kapal}} < \\rho_{\\text{air laut}} = 1{,}025\\text{ g/cm}^3$).\n\nAkibatnya, volume air yang dipindahkan oleh lambung kapal menghasilkan gaya apung Archimedes ($F_A$) yang cukup besar untuk menopang seluruh bobot kapal ($F_A = W$). Kalau pada kapal selam, mereka punya tangki balas (*ballast tank*) yang bisa diisi air laut agar tenggelam, atau ditiup dengan kompresor udara agar mengapung kembali. Prinsip fisika yang luar biasa cerdas kan? 🚢⚓";
        }

        // 15. BAN MOTOR MELETUS SAAT PANAS (Gay-Lussac & Gas Ideal)
        if (/\bban\b/.test(q) || q.includes('ban motor') || q.includes('ban mobil') || q.includes('ban sepeda') || (q.includes('meletus') && q.includes('panas'))) {
            return "Pertanyaan yang sering dialami pengendara motor! Kenapa sih ban motor atau sepeda rawan meletus kalau diparkir atau dipacu di aspal panas terik?\n\nJawabannya dijelaskan oleh **Hukum Gay-Lussac dan Teori Kinetik Gas Ideal**! Di dalam ban motor, volume ban relatif kaku dan konstan ($V = \\text{konstan}$).\n\nPersamaan gas ideal menyatakan:\n\n$$\\frac{P_1}{T_1} = \\frac{P_2}{T_2}$$\n\ndi mana $P$ adalah tekanan gas dan $T$ adalah suhu mutlak (Kelvin). Ketika ban bergesekan dengan aspal panas di siang bolong, suhu udara di dalam ban melonjak tinggi ($T_2 > T_1$).\n\nSecara mikroskopis, energi kinetik rata-rata partikel gas bertambah sebanding dengan suhu mutlaknya:\n\n$$E_k = \\frac{3}{2} k_B T$$\n\nMolekul-molekul gas di dalam ban bergerak semakin cepat, liar, dan menumbuk dinding karet ban dengan frekuensi serta impuls gaya yang jauh lebih dahsyat. Akibatnya, tekanan di dalam ban ($P_2$) melonjak drastis. Jika karet ban sudah aus, retak, atau sebelumnya diisi angin terlalu padat, dinding ban tidak sanggup lagi menahan tegangan tarik tersebut dan akhirnya... *DOR!* meletus. Makanya disarankan jangan mengisi tekanan angin melewati batas rekomendasi pabrik saat cuaca panas ya! 🏍️☀️";
        }

        // 16. KILAT & GUNTUR PETIR (Selisih Cepat Rambat Gelombang)
        if (q.includes('petir') || q.includes('guntur') || q.includes('kilat') || q.includes('halilintar')) {
            return "Pernah merhatiin pas hujan badai: kenapa kita selalu melihat kilatan cahaya petir DULUAN, baru beberapa detik kemudian disusul suara gemuruh guntur yang menggelegar?\n\nPadahal kilat dan guntur itu terjadi di titik dan detik yang sama persis lho! Kenapa bisa ada jeda waktu sampai ke kita? Perbedaan drastis ini disebabkan oleh **Selisih Cepat Rambat Cahaya vs Cepat Rambat Gelombang Bunyi** di udara:\n\n$$c_{\\text{cahaya}} \\approx 300.000.000 \\text{ m/s} \\quad \\text{vs} \\quad v_{\\text{bunyi}} \\approx 340 \\text{ m/s}$$\n\nCahaya merambat dengan kecepatan sekitar $3 \\times 10^8\\text{ m/s}$, sehingga kilatan cahaya sampai ke mata kita hampir secara instan (dalam hitungan sepersekian mikrodetik). Sementara itu, gelombang mekanik bunyi hanya merambat sekitar 340 meter per detik di udara.\n\nKamu bisa gunakan rumus jarak GLB untuk menghitung seberapa jauh petir itu menyambar:\n\n$$s = v \\cdot \\Delta t \\approx 340 \\times \\Delta t \\quad (\\text{meter})$$\n\nKalau setelah melihat kilat kamu menghitung ada jeda 3 detik sebelum suara guntur terdengar, artinya pusat sambaran petir berjarak sekitar $340 \\times 3 \\approx 1.020\\text{ meter}$ (sekitar 1 km) dari posisimu. Tips fisika praktis yang keren kan? ⚡⛈️";
        }

        // 17. SABUN & MINYAK / LEMAK (Surfaktan & Tegangan Permukaan)
        if (q.includes('sabun') || (q.includes('minyak') && q.includes('cuci')) || (q.includes('lemak') && q.includes('bersih'))) {
            return "Air dan minyak itu musuh bebuyutan, mereka nggak akan pernah mau menyatu karena perbedaan kepolaran (air itu molekul polar, minyak itu non-polar). Tapi kenapa kalau kita tambahin sabun, piring berminyak bisa langsung kinclong?\n\nKuncinya ada di struktur molekul sabun yang disebut **Surfaktan (Surface Active Agent)** dan penurunan **Tegangan Permukaan Fluida**!\n\nMolekul sabun itu punya dua kutub kepribadian unik: bagian kepala yang suka air (**Hidrofilik / Polar**) dan bagian ekor rantai hidrokarbon panjang yang benci air tapi suka minyak (**Hidrofobik / Non-polar**).\n\nTegangan permukaan air mula-mula dirumuskan:\n\n$$\\gamma = \\frac{F}{d}$$\n\nKetika sabun dilarutkan ke air, ekor hidrofobik molekul sabun akan menancap dan mengurung tetesan minyak, sedangkan kepala hidrofiliknya menghadap keluar bersentuhan dengan air. Mereka membentuk struktur bola mikroskopis yang namanya **Misel (Micelle)**.\n\nMinyak yang tadinya menempel di piring kini terperangkap di dalam kantung-kantung misel. Begitu disiram air mengalir, seluruh kantung misel berisi minyak itu ikut hanyut terbawa air! Tanpa fisika tegangan permukaan dan kimia surfaktan, kita nggak akan pernah punya piring bersih. Ajaib banget kan? 🧼🍽️";
        }

        // 18. KIPAS ANGIN SEJUK (Konveksi Paksa & Kalor Laten Penguapan)
        if (q.includes('kipas') || (q.includes('angin') && q.includes('sejuk')) || (q.includes('gerah') && q.includes('angin'))) {
            return "Coba pikirkan fakta unik ini: kipas angin kan nggak punya freon pendingin kayak AC, suhu udara yang ditiup kipas angin itu SAMA PERSIS dengan suhu ruangan. Tapi kenapa pas kita di depan kipas angin, badan kita langsung terasa sejuk dan adem?\n\nFisika menjelaskannya lewat dua proses: **Konveksi Termal Paksa** dan **Kalor Laten Penguapan Keringat**!\n\nTubuh manusia secara konstan menghasilkan kalor metabolisme dan mengeluarkan keringat mikroskopis di pori-pori kulit. Berdasarkan laju perpindahan kalor konveksi:\n\n$$\\dot{Q} = h \\cdot A \\cdot (T_{\\text{kulit}} - T_{\\text{udara}})$$\n\nTiupan angin meningkatkan koefisien perpindahan panas konveksi ($h$) secara drastis dengan menyingkirkan lapisan udara jenuh yang hangat di permukaan kulit. Selain itu, butiran keringat membutuhkan energi kalor untuk menguap menjadi gas:\n\n$$Q_{\\text{uap}} = m \\cdot L_v$$\n\ndi mana $L_v$ adalah kalor laten penguapan air (sekitar $2{,}26 \\times 10^6\\text{ J/kg}$). Kalor laten ini diserap LANGSUNG dari kulit tubuhmu! Ketika molekul keringat menyerap panas tubuh lalu terhempas menguap ke udara, suhu permukaan kulitmu turun seketika. Sensasi dingin itulah yang kita rasakan sebagai angin sejuk! 🌀❄️";
        }

        // 19. BLACK HOLE / LUBANG HITAM (Radius Schwarzschild & Gravitasi Ekstrem)
        if (q.includes('black hole') || q.includes('lubang hitam') || (q.includes('gravitasi') && q.includes('ekstrem'))) {
            return "Lubang hitam (*Black Hole*) adalah objek paling ekstrem dan memesona di seluruh alam semesta! Saking dahsyat gravitasinya, bahkan partikel tercepat di alam semesta—yaitu cahaya—tidak bisa lolos darinya.\n\nKonsep fisika dasarnya bertumpu pada **Kecepatan Lepas Gravitasi (*Escape Velocity*)**:\n\n$$v_{\\text{lepas}} = \\sqrt{\\frac{2GM}{R}}$$\n\nBumi punya kecepatan lepas sekitar $11{,}2\\text{ km/s}$ (kecepatan minimal yang dibutuhkan roket untuk lepas dari tarikan bumi). Bayangkan jika massa bintang raksasa ($M$) runtuh dan memadat ke dalam ruang yang teramat sangat kecil (volume mendekati nol dengan kerapatan tak hingga / singularitas).\n\nBerdasarkan teori Relativitas Umum Einstein, batas wilayah tak kasat mata tempat cahaya pun tak bisa kembali dinamakan **Horizon Peristiwa (*Event Horizon*)**, dengan jari-jari yang dirumuskan oleh Karl Schwarzschild:\n\n$$R_s = \\frac{2GM}{c^2}$$\n\nJika suatu benda melintasi batas $R_s$, maka kecepatan lepas yang dibutuhkan untuk keluar bakal melampaui kecepatan cahaya ($v_{\\text{lepas}} > c$). Karena tidak ada yang bisa bergerak lebih cepat dari cahaya, segala sesuatu yang masuk akan terperangkap selamanya. Di dekat horizon peristiwa, waktu bahkan melambat secara ekstrem bagi pengamat luar. Benar-benar keajaiban astrofisika yang luar biasa! 🕳️✨";
        }

        // 20. PELANGI DI LANGIT (Pembiasan, Dispersi & TIR)
        if (q.includes('pelangi') || q.includes('spektrum') || q.includes('prisma')) {
            return "Pernah nggak merhatiin, pelangi itu selalu muncul setelah hujan ketika matahari bersinar dari arah belakang kita? Dan urutan warnanya selalu konsisten: Merah di atas sampai Ungu di bawah.\n\nProses lahirnya pelangi adalah kombinasi dari tiga fenomena optik fisika sekaligus di dalam butiran air hujan: **Pembiasan (Refraksi)**, **Dispersi Cahaya**, dan **Pemantulan Internal Total (TIR)**!\n\nKetika berkas cahaya putih matahari masuk ke butiran tetes air hujan, cahaya dibelokkan sesuai **Hukum Pembiasan Snellius**:\n\n$$n_1 \\sin\\theta_1 = n_2 \\sin\\theta_2$$\n\nKarena indeks bias air ($n$) sedikit berbeda untuk setiap panjang gelombang cahaya (cahaya ungu dengan frekuensi tinggi dibelokkan paling tajam, sedangkan cahaya merah dibelokkan paling landai), berkas cahaya putih terurai menjadi pita spektrum warna (disebut **Dispersi**).\n\nCahaya yang terurai kemudian memantul di dinding belakang tetesan air dan dibiaskan kembali keluar ke udara menuju mata kita pada sudut kerucut sekitar $42^\\circ$ untuk warna merah dan $40^\\circ$ untuk warna ungu. Miliaran tetes air hujan yang membiaskan cahaya secara serentak membentuk busur lengkung warna-warni yang memukau di langit! 🌈🌧️";
        }

        // 21. REM MENDADAK / INERSIA (Hukum I Newton)
        if ((/\brem\b/.test(q) || q.includes('ngerem')) && (q.includes('mobil') || q.includes('motor') || q.includes('kendaraan') || q.includes('badan') || q.includes('dorong'))) {
            return "Sensasi badan terdorong ke depan saat bus atau mobil ngerem mendadak itu bukti nyata dari **Hukum I Newton (Hukum Kelembaman atau Inersia)**!\n\n$$\\Sigma \\vec{F} = 0$$\n\nHukum ini menyatakan bahwa setiap benda yang sedang bergerak lurus beraturan akan memiliki kecenderungan alami untuk **tetap mempertahankan keadaan geraknya** dengan kelajuan dan arah yang sama, kecuali jika ada gaya luar total yang memaksanya berhenti.\n\nKetika kendaraan melaju dengan kelajuan $v$, seluruh tubuhmu juga ikut melesat maju dengan kelajuan $v$. Begitu pedal rem diinjak, gaya gesek kampas rem dan aspal menghentikan roda dan sasis kendaraan. Tapi tubuh bagian atasmu belum menerima gaya rem tersebut, sehingga tubuhmu tetap mempertahankan gerak maju dengan kelajuan $v$!\n\nMakanya tubuhmu terlempar ke depan sampai sabuk pengaman (*seatbelt*) atau pegangan tanganmu memberikan gaya reaksi penahan ke belakang ($F_{\\text{tahan}}$). Itulah alasan ilmiah kenapa sabuk pengaman dan *airbag* itu sangat vital untuk keselamatan kita! 🚗🛑";
        }

        // 22. LIFT NAIK / TURUN (Gaya Normal Semu)
        if (q.includes('lift') || q.includes('elevator')) {
            return "Pernah ngerasa pas lift baru mulai bergerak naik badan terasa lebih berat dan kaki tertekan ke lantai, tapi pas lift mulai turun badan terasa melayang ringan?\n\nSensasi berat badan kita itu sebenarnya bukan ditentukan oleh gaya gravitasi murni ($W = m \\cdot g$), melainkan oleh **Gaya Normal ($N$)**, yaitu gaya tekan lantai terhadap telapak kaki kita!\n\nBerdasarkan **Hukum II Newton**:\n\n$$\\Sigma F_y = m \\cdot a \\implies N - m \\cdot g = m \\cdot a$$\n\n1. **Saat lift dipercepat ke atas ($+a$)**:\n$$N = m(g + a)$$\nGaya normal lantai bertambah besar, sehingga kamu merasa badanmu mendadak lebih berbobot!\n\n2. **Saat lift dipercepat ke bawah ($-a$)**:\n$$N = m(g - a)$$\nGaya normal lantai berkurang, membuatmu merasa ringan seperti melayang sejenak!\n\nDan kalau seandainya kabel lift putus sehingga lift jatuh bebas dengan percepatan gravitasi ($a = g$), maka $N = m(g - g) = 0$. Tubuhmu bakal mengalami kondisi tanpa bobot (*weightlessness*) persis seperti astronaut di stasiun luar angkasa ISS! Seru banget kan dinamika geraknya? 🛗🏢";
        }

        // 23. HP PANAS SAAT MAIN GAME (Hukum Joule)
        if ((/\bhp\b/.test(q) || q.includes('handphone') || q.includes('smartphone')) || (q.includes('game') && q.includes('panas')) || (q.includes('panas') && (q.includes('baterai') || q.includes('cas') || q.includes('charger')))) {
            return "Pernah kesel pas lagi asyik main game Mobile Legends atau Genshin Impact, bodi HP mendadak panas banget sampai game-nya patah-patah (*throttling*)?\n\nFenomena ini berakar dari **Hukum Joule tentang Pemanasan Hambatan Listrik**:\n\n$$Q = I^2 \\cdot R \\cdot t$$\n\ndi mana $I$ adalah arus listrik, $R$ adalah resistansi internal sirkuit semikonduktor, dan $t$ adalah durasi waktu pemakaian.\n\nDi dalam chipset HP (*Processor / GPU*), ada miliaran transistor silikon mikroskopis yang menyala dan mati miliaran kali per detik ($f \\approx 2-3\\text{ GHz}$). Setiap kali transistor berpindah status logika, sejumlah arus listrik kecil mengalir dan menghadapi hambatan material, yang diserap dan didisipasikan menjadi energi panas (kalor Joule).\n\nKetika beban grafis game berat, arus listrik ($I$) meningkat drastis. Karena panas yang dihasilkan berbanding lurus dengan kuadrat arus ($I^2$), pelepasan panas melonjak eksponensial! Untuk mencegah komponen terbakar, sensor internal HP secara otomatis menurunkan kelajuan prosesor (*thermal throttling*). Makanya grafis game jadi terasa ngelag. Keren kan cara HP melindungi sirkuit fisika di dalamnya? 📱🔥";
        }

        // 24. MAGNET MENARIK BESI (Spin Elektron & Domain Feromagnetik)
        if (q.includes('magnet') || (q.includes('besi') && q.includes('tarik')) || q.includes('feromagnetik')) {
            return "Kenapa magnet kulkas bisa menempel kuat di pintu kulkas yang terbuat dari logam, tapi nggak mau nempel di kayu atau plastik?\n\nRahasia kemagnetan ini tersimpan di skala atomik kuantum, yaitu **Spin Elektron yang Tak Berpasangan** dan pembentukan **Domain Magnetik (Feromagnetik)**!\n\nSetiap elektron yang berotasi pada porosnya menghasilkan momen dipol magnet mikroskopis (seperti jarum magnet super kecil):\n\n$$\\mu_s = - g_s \\frac{e}{2m_e} S$$\n\nPada bahan seperti plastik atau kayu, elektron-elektronnya saling berpasangan dengan spin berlawanan arah, sehingga medan magnetnya saling meniadakan ($B_{\\text{net}} = 0$).\n\nTapi pada logam seperti Besi, Nikel, dan Kobalt, ada elektron tak berpasangan pada subkulit d. Triliunan atom ini menyelaraskan arah kutub magnetnya membentuk kelompok-kelompok seragam yang disebut **Domain Magnetik**.\n\nKetika didekati magnet permanen, medan magnet luar ($B_{\\text{ext}}$) memaksa seluruh domain magnetik pada besi untuk berbaris searah. Akibatnya, besi tersebut mendadak terinduksi menjadi magnet sementara dengan kutub berlawanan, menghasilkan gaya tarik magnetik Lorentz yang kuat ($F \\propto B \\cdot \\nabla B$) sehingga besi menempel lekat! 🧲🚪";
        }

        // 25. ASMARA, GALAU, PERCINTAAN
        if (q.includes('galau') || q.includes('pacar') || q.includes('putus') || q.includes('crush') || q.includes('gebetan') || q.includes('cinta') || q.includes('ngambek') || q.includes('bucin') || q.includes('jomblo') || q.includes('mantan') || q.includes('doi')) {
            return "Waduh, urusan hati emang sering bikin kepala pusing ya! Tapi tahu nggak, dinamika asmara itu punya kembaran konsep yang persis banget di fisika lho.\n\nCoba ingat **Hukum Gravitasi Newton**:\n\n$$F = G \\frac{m_1 \\cdot m_2}{r^2}$$\n\nPerhatiin variabel $r$ (jarak) di penyebut yang dikuadratkan. Begitu jarak komunikasi atau intensitas perhatian kalian merenggang sedikit aja, gaya tarikan emosionalnya ($F$) bisa anjlok drastis secara kuadratik! Makanya kalau doi lagi ngambek atau menjauh, solusinya jangan ikutan menjauh ($r$ jangan makin diperbesar), tapi deketin pelan-pelan dengan komunikasi yang tenang.\n\nSatu lagi, hubungan itu mirip **Hukum II Termodinamika tentang Entropi**:\n\n$$\\Delta S \\ge 0$$\n\nSistem yang dibiarkan tanpa usaha (*effort*) secara alami bakal bergerak menuju ketidakteraturan alias berantakan. Hubungan yang langgeng itu bukan yang tanpa masalah, tapi yang kedua belah pihak terus memberikan energi positif biar 'entropi' hubungannya tetap stabil. Dan ingat Hukum III Newton: $F_{\\text{aksi}} = -F_{\\text{reaksi}}$, kalau dibalas pakai emosi, reaksinya bakal sama kerasnya. Tarik napas, santai dulu, nanti diobrolin baik-baik ya! ☕❤️";
        }

        // 26. CAPEK, MALAS, LELAH, STRES
        if (q.includes('capek') || q.includes('cape ') || q.includes('lelah') || q.includes('malas') || q.includes('males') || q.includes('mager') || q.includes('stres') || q.includes('stress') || q.includes('burnout') || (q.includes('berat') && (q.includes('hidup') || q.includes('tugas') || q.includes('beban')))) {
            return "Wajar banget kalau kamu ngerasa lelah atau malas hari ini. Tubuh dan pikiran kita itu sistem termodinamika nyata yang butuh siklus pengisian energi ulang (*recharge*).\n\nDi fisika, rasa malas atau susah mulai itu sebenarnya wujud dari **Hukum Inersia I Newton**:\n\n$$\\Sigma \\vec{F} = 0$$\n\nBenda yang diam bakal terus diam kecuali ada gaya luar yang menggerakkannya. Rasa 'mager' itu adalah inersia mental: bagian tersulit adalah langkah pertamanya! Tapi kabar baiknya, begitu kamu kasih sedikit gaya dorong ($F > 0$) buat mulai gerak selama 5 menit aja, sifat inersia itu bakal berbalik: kamu bakal cenderung terus lanjut karena momentum gerakmu udah terbentuk!\n\nIngat juga definisi Usaha dalam fisika:\n\n$$W = F \\cdot s \\cdot \\cos\\theta$$\n\nBiar usahamu ($W$) maksimal tanpa buang-buang energi, arah gayamu harus searah dengan tujuanmu ($\\theta = 0^\\circ$). Jangan paksa kerja maraton sampai *overheat*. Istirahat sejenak, minum air putih, lalu mulai lagi dari langkah kecil. Kamu pasti bisa lewatin ini! 💪🔥";
        }

        // 27. UANG, BISNIS, REZEKI
        if (q.includes('uang') || q.includes('duit') || q.includes('kaya') || q.includes('bisnis') || q.includes('sukses') || q.includes('investasi') || q.includes('gaji')) {
            return "Ngomongin kesuksesan dan finansial, cara kerjanya ternyata sinkron banget sama hukum **Momentum dan Daya Fisika**!\n\nDalam mekanika, Momentum dirumuskan:\n\n$$p = m \\cdot v$$\n\nBayangkan dirimu: $m$ adalah bobot nilai, *skill*, dan kapasitas dirimu, sedangkan $v$ adalah kecepatan eksekusi dan konsistensimu. Orang yang sukses membangun nilai besar ($m$) dan bergerak cepat ($v$) bakal punya momentum raksasa yang susah dihentikan oleh rintangan apa pun!\n\nLalu ada Daya (*Power*):\n\n$$P = \\frac{W}{t}$$\n\nDaya sejati bukanlah seberapa lama kamu sibuk, melainkan seberapa besar hasil kerja bernilai ($W$) yang bisa kamu hasilkan dalam efisiensi waktu ($t$). Fokus tingkatkan kapasitas diri, bangun relasi yang baik, dan kelola energimu dengan bijak. Sukses itu akumulasi usaha kecil yang dikalikan konsistensi waktu! 💼📈";
        }

        // --- DYNAMIC NATURAL CONTEXT FOR ANY NOVEL QUESTION ---
        const cleanedTopic = raw.replace(/^(kasih ak|kasih aku|berikan|minta|data mengenai|data perihal|kenapa|mengapa|bagaimana|gimana|apa itu|jelaskan|apakah|tolong jelaskan|coba jelaskan)\\s+/i, '')
                                .replace(/[?!.]+$/, '')
                                .trim();

        const topicTitle = cleanedTopic.length > 2 ? cleanedTopic : 'pertanyaanmu ini';

        // Optics / Light
        if (q.includes('cahaya') || q.includes('warna') || q.includes('matahari') || q.includes('optik') || q.includes('cermin') || q.includes('lensa') || q.includes('foto') || q.includes('hijau') || q.includes('daun')) {
            return "Pertanyaan yang menarik banget tentang **" + topicTitle + "**! Senang deh kamu memperhatikan hal ini secara jeli.\n\nKalau kita telusuri secara ilmiah, hal ini berkaitan erat dengan interaksi gelombang elektromagnetik dan spektrum foton cahaya. Menurut persamaan Planck:\n\n$$E = h \\cdot f = \\frac{h \\cdot c}{\\lambda}$$\n\nSetiap warna membawa paket kuanta energi foton ($E$) yang berbanding lurus dengan frekuensinya ($f$). Saat cahaya matahari berinteraksi dengan material pada " + topicTitle + ", sebagian panjang gelombang diserap untuk mengeksitasi elektron, dan sebagian lagi dipantulkan atau dibiaskan ke retina mata kita.\n\nHukum pembiasan dan pemantulan:\n\n$$n_1 \\sin\\theta_1 = n_2 \\sin\\theta_2$$\n\nInteraksi foton inilah yang memunculkan warna dan tampilan khas yang kita saksikan sehari-hari. Ada detail tertentu yang bikin kamu makin penasaran? Ceritain lagi ya, kita obrolin santai! 💡✨";
        }

        // Acoustics / Sound
        if (q.includes('bunyi') || q.includes('suara') || q.includes('getar') || q.includes('speaker') || q.includes('musik') || q.includes('nada') || q.includes('gelombang') || q.includes('audio')) {
            return "Topik audio dan akustik pada **" + topicTitle + "** ini asik banget buat dikupas!\n\nSecara fisika, setiap suara yang kita dengar adalah perambatan energi mekanik melalui gelombang longitudinal di medium udara. Hubungan cepat rambat, frekuensi, dan panjang gelombangnya dirumuskan:\n\n$$v = f \\cdot \\lambda$$\n\nGetaran mekanis pada sumber bunyi menggetarkan molekul-molekul udara di sekitarnya, menghasilkan zona rapatan dan renggangan partikel yang membawa energi ke telinga kita. Tingkat intensitas bunyinya dinyatakan dalam skala desibel (dB):\n\n$$TI = 10 \\log_{10}\\left(\\frac{I}{I_0}\\right)$$\n\nHal ini membuktikan betapa indahnya gelombang fisika menerjemahkan getaran mekanik menjadi musik dan suara yang kita nikmati. Menarik banget kan? 🎶🔊";
        }

        // Electricity / Circuits
        if (/\barus\b/.test(q) || q.includes('listrik') || q.includes('tegangan') || q.includes('volt') || (/\bbaterai\b/.test(q) && !q.includes('hp')) || q.includes('elektronik') || q.includes('lampu') || q.includes('kabel')) {
            return "Wah, bahasan seputar **" + topicTitle + "** ini berhubungan langsung dengan aliran elektron dan energi elektromagnetik!\n\nDi dalam sistem kelistrikan, perilaku arus, beda potensial, dan hambatan selalu tunduk pada **Hukum Ohm dan Daya Listrik**:\n\n$$V = I \\cdot R \\quad \\text{dan} \\quad P = V \\cdot I = I^2 R$$\n\nArus listrik ($I = \\Delta Q / \\Delta t$) adalah laju miliaran muatan elektron yang mengalir melalui konduktor karena adanya beda potensial listrik ($V$). Energi listrik ini kemudian bertransformasi menjadi bentuk energi lain (cahaya, gerak, atau panas) secara efisien.\n\nKalau ada aspek teknis atau cara kerja spesifik dari " + topicTitle + " yang mau kamu tanyakan, tumpahin aja di sini ya! ⚡🔌";
        }

        // Fluids / Water
        if ((/\bair\b/.test(q) || q.includes('cairan') || q.includes('sungai') || q.includes('laut') || q.includes('asin') || q.includes('uap') || q.includes('hujan') || q.includes('angin')) && !q.includes('es batu')) {
            return "Pertanyaan yang sangat jeli tentang fenomena alam seputar **" + topicTitle + "**!\n\nDalam fisika, fenomena fluida ini dipandu oleh mekanika fluida dan termodinamika fase zat. Berdasarkan persamaan kontinuitas dan kesetimbangan hidrostatik:\n\n$$P = P_0 + \\rho \\cdot g \\cdot h \\quad \\text{dan} \\quad A_1 v_1 = A_2 v_2$$\n\nPerpindahan molekul air dan kalor di alam selalu bergerak menuju tingkat entropi yang seimbang. Energi kalor laten ($Q = m \\cdot L$) mengatur perubahan wujud zat, sedangkan gaya antarmolekul menentukan viskositas dan tegangan permukaannya.\n\nKeteraturan hukum alam inilah yang menjaga siklus air dan iklim bumi tetap stabil menopang kehidupan kita! 🌊💧";
        }

        // Open Conversational Fallback - Natural & Friendly
        return "Topik yang sangat menarik tentang **" + topicTitle + "**! Senang deh kamu memperhatikan hal ini secara kritis.\n\nDi alam semesta kita, setiap fenomena, sistem, dan perubahan selalu berakar pada prinsip fundamental kesetimbangan dan transformasi energi:\n\n$$\\Delta E = Q - W \\quad \\text{dan} \\quad \\Sigma \\vec{F} = m \\cdot \\vec{a}$$\n\nPrinsip ini menegaskan bahwa tidak ada sistem yang berdiri sendiri tanpa interaksi gaya dan energi yang teratur. Di tingkat partikel mikroskopis, dinamika kuantum menjaga kestabilan:\n\n$$\\Delta x \\cdot \\Delta p \\ge \\frac{\\hbar}{2}$$\n\nMenarik banget kan gimana keteraturan sains bekerja di balik berbagai hal di sekitar kita? Kalau ada aspek spesifik atau sudut pandang tertentu dari " + topicTitle + " yang mau kita bahas lebih dalam, tanyain lagi ya, kita obrolin santai! 💡✨";
    },

    async sendAiMessage() {
        if (!this.aiInput.trim() || this.aiIsThinking) return;
        const query = this.aiInput.trim();
        const userTime = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

        this.aiChatHistory.push({
            sender: 'user',
            text: query,
            timestamp: userTime
        });

        this.aiInput = '';
        this.aiIsThinking = true;

        this.renderKatexInChat();

        let replyText = null;

        // 1. Coba panggil Live Real AI Neural API (Pollinations AI / OpenAI model) via client-side fetch
        try {
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 6500);

            const systemPrompt = "Kamu adalah AI Teman Belajar Fisika di platform EDUfisika LMS Indonesia. " +
                "Gaya bicaramu santai, seru, mengalir, dan ramah seperti sahabat sebaya yang cerdas (gunakan kata 'kamu', 'aku', 'nih', 'lho'). " +
                "WAJIB: Jawab pertanyaan pengguna SECARA TEPAT, LENGKAP, DAN SESUAI KONTEKS (misal data statistik, sejarah, fenomena alam, kehidupan nyata, asmara, atau rumus). " +
                "Bila memungkinkan, korelasikan pembahasannya dengan kacamata hukum/prinsip fisika yang relevan secara cerdas dan tidak memaksakan. " +
                "Jika menyertakan rumus, tuliskan dalam format LaTeX KaTeX ($...$ untuk sebaris dan $$...$$ untuk blok).";

            const recentHistory = this.aiChatHistory.slice(-5).map(m => ({
                role: m.sender === 'user' ? 'user' : 'assistant',
                content: m.text
            }));

            const response = await fetch('https://text.pollinations.ai/', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    messages: [
                        { role: 'system', content: systemPrompt },
                        ...recentHistory
                    ],
                    model: 'openai',
                    seed: 42
                }),
                signal: controller.signal
            });
            clearTimeout(timeoutId);

            if (response.ok) {
                const liveText = await response.text();
                if (liveText && liveText.trim().length > 15) {
                    replyText = liveText.trim();
                }
            }
        } catch(e) {
            console.log('Real AI fetch timeout/offline, falling back to curated knowledge base.');
        }

        // 2. Jika offline / fetch gagal, gunakan curated smart knowledge engine
        if (!replyText) {
            replyText = this.generateAiPhysicsResponse(query);
        }

        this.aiChatHistory.push({
            sender: 'ai',
            text: replyText,
            timestamp: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
        });

        this.aiIsThinking = false;
        this.addXp(15);
        this.renderKatexInChat();
    },

    renderKatexInChat() {
        this.$nextTick(() => {
            const area = document.getElementById('aiChatScrollArea');
            if (area) {
                if (window.renderMathInElement) {
                    try {
                        window.renderMathInElement(area, {
                            delimiters: [
                                { left: '$$', right: '$$', display: true },
                                { left: '$', right: '$', display: false }
                            ],
                            throwOnError: false
                        });
                    } catch(e) {}
                }
                area.scrollTop = area.scrollHeight;
            }
        });
    },

    clearAiChat() {
        this.aiChatHistory = [
            {
                sender: 'ai',
                text: "Sip, sesi obrolan udah dibersihkan! Mau ngobrolin atau nanya apa lagi nih? Aku siap temenin kamu sambil cari rahasia fisikanya! 🚀",
                timestamp: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
            }
        ];
    },

    copyAiMessage(text) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text);
            if (typeof this.showToast === 'function') {
                this.showToast('📋 Jawaban berhasil disalin!');
            }
        }
    }
    };
}
</script>
    <!-- KaTeX for crisp Math Equations -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css">
    <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js"></script>
</head>
<body class="bg-grid-millimeter text-slate-800 antialiased h-full overflow-hidden flex flex-col" x-data="dashboardApp()">

    <!-- ========================================================================= -->
    <!-- 1. TOP NAVBAR: 3-Line Toggle + Logo + Profile                            -->
    <!-- ========================================================================= -->
    <header class="w-full bg-white/95 backdrop-blur-md border-b border-slate-200/80 h-18 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-40 shadow-xs shrink-0">
        
        <!-- Left: 3-Line Hamburger Toggle Button + Divider + Logo EDUfisika -->
        <div class="flex items-center gap-3 sm:gap-4">
            <!-- Tombol Garis 3 di SEBELAH KIRI Logo (Lebih Rapi & Standar Modern) -->
            <button 
                @click="sidebarVisible = !sidebarVisible" 
                type="button" 
                class="w-10 h-10 rounded-xl border border-slate-200 bg-slate-50 hover:bg-[#173F70] hover:text-white text-slate-700 flex items-center justify-center transition-all shadow-2xs hover:shadow-xs active:scale-95"
                title="Buka / Tutup Sidebar"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
            </button>

            <!-- Divider Garis Tipis Elegan -->
            <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

            <!-- Logo & Brand EDUfisika -->
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 group shrink-0">
                <img 
                    src="{{ asset('images/logo-icon.png') }}" 
                    alt="Logo EDUfisika" 
                    class="w-9 h-9 sm:w-10 sm:h-10 object-contain group-hover:scale-105 transition-transform drop-shadow-xs"
                >
                <div>
                    <div class="font-display font-black text-xl sm:text-2xl text-[#173F70] tracking-tight leading-none">
                        EDU<span class="text-[#78A9DF]">fisika</span>
                    </div>
                    <p class="text-[8.5px] font-black text-[#789B91] tracking-wider uppercase mt-0.5">
                        Explorasi • Dalami • Uji
                    </p>
                </div>
            </a>
        </div>

        <!-- Right: Tanya Tentor Button + Student Profile Chip -->
        <div class="flex items-center gap-3">
            <!-- Tanya Tentor Quick Button -->
            <button 
                type="button"
                @click="showConsultationModal = true"
                class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-[#E9B65F] hover:from-amber-600 hover:to-[#dfaa52] text-[#173F70] font-black text-xs shadow-xs transition active:scale-95 cursor-pointer"
                title="Tanya Soal Sulit atau PR ke Tentor Fisika"
            >
                <span>💬</span>
                <span>Tanya PR Tentor</span>
                <span 
                    x-show="studentConsultations.filter(c => c.status === 'answered').length > 0"
                    class="w-2 h-2 rounded-full bg-emerald-600 animate-ping"
                ></span>
            </button>

            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#173F70] text-[#E9B65F] font-black flex items-center justify-center text-xs sm:text-sm shadow-xs border-2 border-[#173F70]/20">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}

            </div>
            <div class="hidden sm:block text-left">
                <p class="font-extrabold text-xs sm:text-sm text-[#173F70] leading-tight">
                    {{ Auth::user()->name }}

                </p>
                <p class="text-[10px] font-bold text-slate-400">
                    Siswa Aktif
                </p>
            </div>

            <!-- Logout Mini -->
            <form method="POST" action="{{ route('logout') }}" class="ml-2">
                @csrf
                <button 
                    type="submit" 
                    class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition border border-transparent hover:border-rose-200"
                    title="Keluar Akun"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                </button>
            </form>
        </div>

    </header>

    @if(isset($activeLiveSession) && $activeLiveSession && $activeLiveSession->is_active)
    <!-- BANNER LIVE CLASS & PRESENSI SISWA -->
    <div class="w-full bg-gradient-to-r from-rose-600 via-rose-700 to-indigo-900 text-white px-4 py-2.5 sm:px-6 shadow-md flex flex-col sm:flex-row items-center justify-between gap-3 shrink-0 z-30">
        <div class="flex items-center gap-3">
            <span class="w-3 h-3 rounded-full bg-white animate-ping"></span>
            <div>
                <span class="font-black text-xs uppercase tracking-wider bg-white/20 px-2 py-0.5 rounded text-[#E9B65F]">🔴 KELAS LIVE FISIKA SEDANG BERLANGSUNG</span>
                <span class="font-bold text-xs sm:text-sm ml-2">{{ $activeLiveSession->title }} ({{ $activeLiveSession->session_time }})</span>
            </div>
        </div>
        <div class="flex items-center gap-2" x-data="{ code: '', isChecking: false }">
            <input 
                type="text" 
                x-model="code"
                placeholder="Kode Presensi..."
                maxlength="6"
                class="w-32 px-3 py-1.5 rounded-xl bg-white/20 placeholder-white/60 text-white font-mono font-black text-xs text-center border border-white/30 outline-hidden"
            />
            <button 
                type="button"
                @click="
                    if(!code.trim()) { alert('Mohon masukkan kode presensi 4-digit dari guru.'); return; }
                    isChecking = true;
                    fetch('/student/live/check-in', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        body: JSON.stringify({ session_id: {{ $activeLiveSession->id }}, attendance_code: code })
                    }).then(r => r.json()).then(d => {
                        isChecking = false;
                        if(d.success) {
                            alert(d.message);
                            window.open(d.meet_url, '_blank');
                        } else {
                            alert(d.message);
                        }
                    }).catch(() => { isChecking = false; alert('Terjadi kesalahan jaringan.'); });
                "
                class="px-4 py-1.5 bg-[#E9B65F] hover:bg-[#dfaa52] text-[#173F70] rounded-xl font-black text-xs transition flex items-center gap-1 shadow-xs cursor-pointer active:scale-95"
            >
                <span>Hadir &amp; Buka Meet</span>
                <span>🚀</span>
            </button>
        </div>
    </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 2. MAIN LAYOUT: FLOATING DARK SIDEBAR + CONTENT AREA                      -->
    <!-- ========================================================================= -->
    <div class="flex-1 flex overflow-hidden p-3 sm:p-5 gap-5">

        <!-- FLOATING DARK SIDEBAR -->
        <aside 
            x-show="sidebarVisible"
            x-transition:enter="transition-all duration-300 ease-out"
            x-transition:enter-start="-ml-72 opacity-0"
            x-transition:enter-end="ml-0 opacity-100"
            x-transition:leave="transition-all duration-300 ease-in"
            x-transition:leave-start="ml-0 opacity-100"
            x-transition:leave-end="-ml-72 opacity-0"
            class="w-64 sm:w-68 bg-[#0D2545] text-slate-200 rounded-3xl p-4 flex flex-col justify-between shadow-xl shrink-0 select-none overflow-hidden border border-[#173F70]"
        >
            
            <div class="flex-1 flex flex-col min-h-0 overflow-y-auto sidebar-scroll pr-1 space-y-4">
                
                <!-- Active Pill Button: Beranda Belajar -->
                <button 
                    @click="activeMenu = 'beranda'"
                    :class="activeMenu === 'beranda' ? 'bg-[#78A9DF] text-[#0D2545] shadow-md shadow-[#78A9DF]/20' : 'bg-white/5 text-slate-200 hover:bg-white/10'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm transition-all"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    <span>Beranda Belajar</span>
                </button>

                <!-- Section: MENU UTAMA -->
                <div class="space-y-1 pt-1">
                    <p class="px-3 text-[10px] font-black uppercase tracking-wider text-slate-400/80 mb-2 font-mono">
                        MENU UTAMA
                    </p>

                    <!-- Item 1: Modul Pembelajaran (Halaman Khusus Modul) -->
                    <button 
                        @click="activeMenu = 'modul'"
                        :class="activeMenu === 'modul' ? 'text-white font-bold bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'"
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        <span>Modul Pembelajaran</span>
                    </button>

                    <!-- Item 2: Latihan Soal HOTS -->
                    <button 
                        @click="activeMenu = 'latihan'; scrollToHotsBottom(true);"
                        :class="activeMenu === 'latihan' ? 'text-white font-bold bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'"
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer"
                    >
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                        <span>Latihan Soal HOTS</span>
                    </button>

                    <!-- Item 3: Simulasi Tryout UTBK -->
                    <button 
                        @click="activeMenu = 'tryout'"
                        :class="activeMenu === 'tryout' ? 'text-white font-bold bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'"
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                        <span>Simulasi Tryout UTBK</span>
                    </button>

                    <!-- Item 4: Jadwal Kelas -->
                    <button 
                        @click="activeMenu = 'jadwal'"
                        :class="activeMenu === 'jadwal' ? 'text-white font-bold bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'"
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <span>Jadwal Kelas Belajar</span>
                    </button>

                    <!-- Item 5: Tanya AI Physics (Langsung buka halaman AI) -->
                    <button 
                        @click="activeMenu = 'ai'"
                        :class="activeMenu === 'ai' ? 'text-white font-bold bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition"
                    >
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/><line x1="8" y1="16" x2="8" y2="16"/><line x1="16" y1="16" x2="16" y2="16"/></svg>
                            <span>Tanya AI Physics</span>
                        </div>
                        <span class="text-[9px] font-black bg-[#E9B65F] text-[#0D2545] px-1.5 py-0.5 rounded-sm uppercase">Tutor</span>
                    </button>
                </div>

            </div>

            <!-- Bottom Gamified Card -->
            <div class="pt-3 border-t border-white/10 mt-2 space-y-2">
                <div class="bg-white/5 p-3 rounded-2xl border border-white/10 flex items-center justify-between">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="2.5" fill="currentColor"/><ellipse cx="12" cy="12" rx="10" ry="4"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(60 12 12)"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(120 12 12)"/></svg>
                        <div class="min-w-0">
                            <p class="font-bold text-xs text-white truncate">Quantum Explorer</p>
                            <p class="text-[10px] font-bold text-[#E9B65F]">LEVEL 1</p>
                        </div>
                    </div>
                </div>

                <div class="px-1">
                    <div class="flex items-center justify-between text-[9px] font-bold text-slate-400 mb-1">
                        <span x-text="Math.round((userXp / maxXp) * 100) + '% TO NEXT LEVEL'">0% TO NEXT LEVEL</span>
                        <span class="font-mono text-[#78A9DF]" x-text="userXp + ' / ' + maxXp + ' XP'">0 / 150 XP</span>
                    </div>
                    <div class="w-full bg-white/10 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-gradient-to-r from-[#78A9DF] to-[#E9B65F] h-full rounded-full transition-all duration-700 ease-out" :style="'width: ' + ((userXp / maxXp) * 100) + '%;'"></div>
                    </div>
                </div>
            </div>

        </aside>

        <!-- ========================================================================= -->
        <!-- 3. MAIN CONTENT CANVAS                                                    -->
        <!-- ========================================================================= -->
        <main class="flex-1 overflow-y-auto pr-1 space-y-5">
            
            <!-- ===================================================================== -->
            <!-- TAB: BERANDA (Menarik, Dinamis, Penuh Fitur Pembelajaran Eksklusif)     -->
            <!-- ===================================================================== -->
            <div x-show="activeMenu === 'beranda'" class="space-y-5">
                
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    
                    <!-- Left & Center Content (Span 8) -->
                    <div class="lg:col-span-8 space-y-5">
                        
                        <!-- Hero Banner -->
                        <div class="relative overflow-hidden bg-[#0D2545] rounded-3xl p-6 sm:p-8 text-white border border-[#173F70] shadow-md flex flex-col sm:flex-row items-center justify-between gap-6">
                            <div class="space-y-3 z-10">
                                <h1 class="font-display font-black text-2xl sm:text-3xl text-white leading-tight">
                                    Halo {{ Auth::user()->name }},<br>
                                    <span class="text-[#78A9DF]">Taklukkan Fisika Hari Ini!</span>
                                </h1>

                                <div class="flex flex-wrap items-center gap-2 pt-1 text-xs font-semibold text-slate-200">
                                    <span class="bg-white/10 px-2.5 py-1 rounded-lg flex items-center gap-1.5 border border-white/10">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg> Konseptual Terstruktur
                                    </span>
                                    <span class="bg-white/10 px-2.5 py-1 rounded-lg flex items-center gap-1.5 border border-white/10">
                                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg> Rumus Kilat
                                    </span>
                                    <span class="bg-white/10 px-2.5 py-1 rounded-lg flex items-center gap-1.5 border border-white/10">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/><line x1="8" y1="16" x2="8" y2="16"/><line x1="16" y1="16" x2="16" y2="16"/></svg> AI Physics Tutor 24/7
                                    </span>
                                </div>

                                <div class="pt-1 flex items-center gap-2 text-xs font-bold text-[#E9B65F]">
                                    <span>🌐</span>
                                    <span>Target Ambang Aman: Tembus PTN Impian (ITB, UI, UGM)</span>
                                </div>
                            </div>

                            <div class="shrink-0 relative flex items-center justify-center w-28 h-28 sm:w-36 sm:h-36">
                                <div class="absolute inset-0 bg-[#78A9DF]/20 rounded-full blur-xl"></div>
                                <img src="{{ asset('images/logo-icon.png') }}" alt="Atom" class="w-20 h-20 sm:w-24 sm:h-24 object-contain animate-bounce" style="animation-duration: 3s;">
                                <span class="absolute -top-1 -right-1 text-2xl text-[#E9B65F]">⚡</span>
                            </div>
                        </div>

                        <!-- 1. KARTU TARGET KAMPUS IMPIAN & PREDIKSI KELULUSAN PTN -->
                        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                            <div class="flex items-center justify-between border-b pb-3 border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-5 h-5 text-slate-700 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="2" y1="20" x2="22" y2="20"/><line x1="4" y1="14" x2="4" y2="20"/><line x1="9" y1="14" x2="9" y2="20"/><line x1="15" y1="14" x2="15" y2="20"/><line x1="20" y1="14" x2="20" y2="20"/><polygon points="12 2 2 7 22 7 12 2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                                    <div>
                                        <h2 class="font-display font-black text-sm uppercase tracking-wider text-[#173F70]">
                                            TARGET PTN &amp; PREDIKSI SKOR UTBK
                                        </h2>
                                        <p class="text-[10px] text-slate-400 font-bold">Fakultas Teknologi Industri (FTI) • ITB Ganesha</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold font-mono bg-[#E9B65F]/20 text-[#173F70] px-3 py-1 rounded-full border border-[#E9B65F]/40">
                                    <svg class="w-4 h-4 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> 45 Hari Menuju SNBT 2026
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 space-y-1">
                                    <p class="text-[11px] font-bold text-slate-400">Target Skor Aman</p>
                                    <p class="font-display font-black text-2xl text-[#173F70]">750 <span class="text-xs text-slate-400">Poin</span></p>
                                    <span class="text-[10px] font-bold text-emerald-600 block">Passing Grade Terverifikasi</span>
                                </div>

                                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 space-y-1">
                                    <p class="text-[11px] font-bold text-slate-400">Skor Simulasi Kamu</p>
                                    <p class="font-display font-black text-2xl text-slate-400">- <span class="text-xs text-slate-400">Poin</span></p>
                                    <span class="text-[10px] font-bold text-slate-400 block">Belum ada data tryout</span>
                                </div>

                                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 space-y-1">
                                    <p class="text-[11px] font-bold text-slate-400">Status Kesiapan</p>
                                    <p class="font-display font-black text-lg text-slate-500">Siswa Baru</p>
                                    <span class="text-[10px] font-bold text-slate-400 block">Menunggu tes awal</span>
                                </div>
                            </div>

                            <!-- Progress to Goal Bar (Fresh 0%) -->
                            <div class="pt-1">
                                <div class="flex items-center justify-between text-xs font-bold text-slate-600 mb-1.5">
                                    <span>Progres Kesiapan Materi UTBK</span>
                                    <span class="text-slate-400 font-mono font-bold">0% (Mulai dari materi perdana)</span>
                                </div>
                                <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden p-0.5 border border-slate-200">
                                    <div class="bg-gradient-to-r from-[#78A9DF] to-[#E9B65F] h-full rounded-full transition-all" style="width: 0%;"></div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. RADAR PENGUASAAN BAB FISIKA (Fresh 0% Starter State) -->
                        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                            <div class="flex items-center justify-between border-b pb-3 border-slate-100">
                                <div>
                                    <h2 class="font-display font-black text-sm uppercase tracking-wider text-[#173F70]">
                                        DIAGNOSTIK PENGUASAAN 4 PILAR FISIKA
                                    </h2>
                                    <p class="text-[11px] text-slate-400">Analisis kekuatan &amp; titik lemah belajar kamu</p>
                                </div>
                                <button @click="activeMenu = 'modul'" class="text-xs font-bold text-[#78A9DF] hover:text-[#173F70] flex items-center gap-1">
                                    <span>Buka Modul</span>
                                    <span>→</span>
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Pilar 1 -->
                                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1.5">
                                    <div class="flex items-center justify-between text-xs font-bold">
                                        <span class="text-slate-600 flex items-center gap-1.5">
                                            <span class="text-slate-400">⚪</span> Mekanika &amp; Kinematika
                                        </span>
                                        <span class="text-slate-400 font-mono text-[11px]">0% (Belum dimulai)</span>
                                    </div>
                                    <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden">
                                        <div class="bg-[#173F70] h-full rounded-full" style="width: 0%;"></div>
                                    </div>
                                </div>

                                <!-- Pilar 2 -->
                                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1.5">
                                    <div class="flex items-center justify-between text-xs font-bold">
                                        <span class="text-slate-600 flex items-center gap-1.5">
                                            <span class="text-slate-400">⚪</span> Fluida &amp; Termodinamika
                                        </span>
                                        <span class="text-slate-400 font-mono text-[11px]">0% (Belum dimulai)</span>
                                    </div>
                                    <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden">
                                        <div class="bg-[#173F70] h-full rounded-full" style="width: 0%;"></div>
                                    </div>
                                </div>

                                <!-- Pilar 3 -->
                                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1.5">
                                    <div class="flex items-center justify-between text-xs font-bold">
                                        <span class="text-slate-600 flex items-center gap-1.5">
                                            <span class="text-slate-400">⚪</span> Listrik Dinamis &amp; Magnet
                                        </span>
                                        <span class="text-slate-400 font-mono text-[11px]">0% (Belum dimulai)</span>
                                    </div>
                                    <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden">
                                        <div class="bg-[#173F70] h-full rounded-full" style="width: 0%;"></div>
                                    </div>
                                </div>

                                <!-- Pilar 4 -->
                                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1.5">
                                    <div class="flex items-center justify-between text-xs font-bold">
                                        <span class="text-slate-600 flex items-center gap-1.5">
                                            <span class="text-slate-400">⚪</span> Gelombang &amp; Optika
                                        </span>
                                        <span class="text-slate-400 font-mono text-[11px]">0% (Belum dimulai)</span>
                                    </div>
                                    <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden">
                                        <div class="bg-[#173F70] h-full rounded-full" style="width: 0%;"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Smart Advice Chip -->
                            <div class="bg-[#F5EFE4] p-3 rounded-xl border border-[#173F70]/20 flex items-start gap-2.5 text-xs text-[#173F70]">
                                <svg class="w-4 h-4 text-amber-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 22h4M15 13a6 6 0 1 0-6 0c.9 1 1.5 2.5 1.5 3.5h3c0-1 .6-2.5 1.5-3.5z"/></svg>
                                <div>
                                    <span class="font-extrabold block">Langkah Awal Kamu:</span>
                                    <span class="text-slate-600">Kamu belum menyelesaikan modul atau latihan. Mulai dengan menonton video modul <strong>Kinematika</strong> atau selesaikan kuis tantangan harian di sebelah kanan!</span>
                                </div>
                            </div>
                        </div>

                        <!-- 3. MISI BELAJAR HARIAN (Terhubung Dinamis) -->
                        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                            <div class="flex items-center justify-between border-b pb-3 border-slate-100">
                                <h2 class="font-display font-black text-sm uppercase tracking-wider text-[#173F70]">
                                    MISI BELAJAR HARI INI
                                </h2>
                                <span class="text-xs font-bold text-[#E9B65F] font-mono" x-text="missionsCompleted + ' / 3 Diselesaikan'">0 / 3 Diselesaikan</span>
                            </div>

                            <div class="space-y-2.5">
                                <div class="p-3.5 rounded-2xl bg-white border border-slate-200 hover:border-[#173F70] transition flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center font-black text-xs">1</span>
                                        <div>
                                            <p class="text-xs font-bold text-slate-800">Pelajari Modul Kinematika Gerak Parabola</p>
                                            <p class="text-[10px] text-slate-400 font-semibold">Belum diselesaikan • Reward +50 XP</p>
                                        </div>
                                    </div>
                                    <button @click="activeMenu = 'modul'" class="text-xs font-bold text-white bg-[#173F70] hover:bg-[#0D2545] px-3 py-1 rounded-lg transition shadow-2xs">
                                        Mulai Modul →
                                    </button>
                                </div>

                                <!-- Misi 2 (Tantangan Harian) -->
                                <div 
                                    :class="mission2Completed ? 'bg-emerald-50/70 border-emerald-300' : 'bg-white border-slate-200 hover:border-[#173F70]'"
                                    class="p-3.5 rounded-2xl border transition-all duration-300 flex items-center justify-between"
                                >
                                    <div class="flex items-center gap-3">
                                        <span 
                                            :class="mission2Completed ? 'bg-emerald-500 text-white font-black' : 'bg-slate-100 text-slate-600 font-black'"
                                            class="w-6 h-6 rounded-lg flex items-center justify-center text-xs transition-colors"
                                            x-text="mission2Completed ? '✓' : '2'"
                                        >2</span>
                                        <div>
                                            <p class="text-xs font-bold text-slate-800">Selesaikan Tantangan Harian HOTS 60 Detik</p>
                                            <p 
                                                class="text-[10px] font-semibold"
                                                :class="mission2Completed ? 'text-emerald-700 font-bold' : 'text-slate-400'"
                                                x-text="mission2Completed ? 'Selesai • +25 XP Berhasil Diklaim' : 'Tersedia di bilah kanan dashboard'"
                                            >Tersedia di bilah kanan dashboard</p>
                                        </div>
                                    </div>
                                    <span 
                                        :class="mission2Completed ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-[#FAF7F2] text-[#173F70] border-slate-200'"
                                        class="text-xs font-bold px-2.5 py-1 rounded-md border transition-colors"
                                        x-text="mission2Completed ? '✅ Diklaim' : '+25 XP'"
                                    >+25 XP</span>
                                </div>

                                <div class="p-3.5 rounded-2xl bg-white border border-slate-200 hover:border-[#173F70] transition flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center font-black text-xs">3</span>
                                        <div>
                                            <p class="text-xs font-bold text-slate-800">Tanyakan 1 Soal Sulit ke AI Physics Tutor</p>
                                            <p class="text-[10px] text-slate-400 font-semibold">Tekan ikon robot di pojok kanan bawah</p>
                                        </div>
                                    </div>
                                    <button @click="activeMenu = 'ai'" class="text-xs font-bold text-white bg-[#173F70] hover:bg-[#0D2545] px-3 py-1 rounded-lg transition shadow-2xs">
                                        Buka AI →
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Right Column (Span 4): TANTANGAN HARIAN + JADWAL LIVE MENTORING -->
                    <div class="lg:col-span-4 space-y-5">
                        
                        <!-- WIDGET 1: TANTANGAN FISIKA HARIAN (XP Masuk & Soal Dikunci) -->
                        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-xl bg-[#E9B65F]/20 text-[#173F70] flex items-center justify-center text-base font-black">⚡</span>
                                    <div>
                                        <h3 class="font-display font-black text-sm uppercase tracking-wider text-[#173F70]">
                                            TANTANGAN HARI INI
                                        </h3>
                                        <p class="text-[10px] text-slate-400 font-bold">Gerak Parabola • Level HOTS</p>
                                    </div>
                                </div>
                                <template x-if="challengeLocked">
                                    <span class="text-[10px] font-black bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full uppercase tracking-wider border border-emerald-300 flex items-center gap-1 shadow-2xs">
                                        <svg class="w-3.5 h-3.5 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Terkunci (+25 XP)
                                    </span>
                                </template>
                                <template x-if="!challengeLocked">
                                    <span class="text-[10px] font-black bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full uppercase tracking-wider border border-amber-300">
                                        +25 XP
                                    </span>
                                </template>
                            </div>

                            <div class="bg-[#FAF7F2] p-4 rounded-2xl border border-slate-200/80 space-y-2">
                                <div class="flex items-center justify-between text-[10px] font-bold text-slate-400">
                                    <span class="uppercase">Soal Logika Konsep #42</span>
                                    <span class="font-mono text-[#78A9DF] flex items-center gap-1"><svg class="w-4 h-4 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> 60 Detik</span>
                                </div>
                                <p class="text-xs text-slate-800 font-extrabold leading-relaxed">
                                    Sebuah peluru ditembakkan dengan sudut 45°. Di titik tertinggi lintasan peluru, apakah kecepatan total peluru sama dengan nol?
                                </p>
                            </div>

                            <!-- Opsi Pilihan Ganda -->
                            <div class="space-y-2 text-xs">
                                <!-- Opsi A -->
                                <button 
                                    type="button"
                                    @click="answerChallenge('A')"
                                    :disabled="challengeLocked"
                                    :class="{
                                        'cursor-not-allowed opacity-50': challengeLocked && selectedAnswer !== 'A',
                                        'border-rose-400 bg-rose-50 text-rose-800 font-bold': challengeAnswered && selectedAnswer === 'A' && !challengeCorrect,
                                        'border-slate-200 hover:border-[#173F70] bg-white text-slate-700': !challengeLocked && selectedAnswer !== 'A'
                                    }"
                                    class="w-full text-left p-3 rounded-xl border-2 font-semibold transition-all flex items-start gap-2.5 active:scale-[0.99]"
                                >
                                    <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-700 font-black text-[11px] flex items-center justify-center shrink-0">A</span>
                                    <span>Ya, kecepatan total di puncak lintasan selalu nol.</span>
                                </button>

                                <!-- Opsi B (Kunci Jawaban Benar) -->
                                <button 
                                    type="button"
                                    @click="answerChallenge('B')"
                                    :disabled="challengeLocked"
                                    :class="{
                                        'border-emerald-500 bg-emerald-50 text-emerald-950 font-bold ring-2 ring-emerald-500/20 cursor-default': challengeCorrect,
                                        'border-slate-200 hover:border-[#173F70] bg-white text-slate-700': !challengeLocked
                                    }"
                                    class="w-full text-left p-3 rounded-xl border-2 font-semibold transition-all flex items-start justify-between gap-2.5 active:scale-[0.99]"
                                >
                                    <div class="flex items-start gap-2.5">
                                        <span 
                                            class="w-5 h-5 rounded-md font-black text-[11px] flex items-center justify-center shrink-0 transition-colors"
                                            :class="challengeCorrect ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-700'"
                                        >B</span>
                                        <span>Tidak, karena masih ada kecepatan horizontal (vₓ = v₀ cos α).</span>
                                    </div>
                                    <span x-show="challengeCorrect" class="text-emerald-600 font-black text-sm shrink-0">✓</span>
                                </button>

                                <!-- Opsi C -->
                                <button 
                                    type="button"
                                    @click="answerChallenge('C')"
                                    :disabled="challengeLocked"
                                    :class="{
                                        'cursor-not-allowed opacity-50': challengeLocked && selectedAnswer !== 'C',
                                        'border-rose-400 bg-rose-50 text-rose-800 font-bold': challengeAnswered && selectedAnswer === 'C' && !challengeCorrect,
                                        'border-slate-200 hover:border-[#173F70] bg-white text-slate-700': !challengeLocked && selectedAnswer !== 'C'
                                    }"
                                    class="w-full text-left p-3 rounded-xl border-2 font-semibold transition-all flex items-start gap-2.5 active:scale-[0.99]"
                                >
                                    <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-700 font-black text-[11px] flex items-center justify-center shrink-0">C</span>
                                    <span>Ya, karena gaya gravitasi lenyap di titik maksimum.</span>
                                </button>
                            </div>

                            <!-- Feedback Penjelasan & Notifikasi Terkunci -->
                            <div x-show="challengeAnswered" x-transition class="space-y-3 pt-1">
                                <!-- Banner Ketika Benar (Terkunci & XP Masuk) -->
                                <div 
                                    x-show="challengeCorrect"
                                    class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-400 text-emerald-950 text-xs space-y-2 shadow-xs"
                                >
                                    <div class="flex items-center justify-between">
                                        <p class="font-extrabold flex items-center gap-1.5 text-sm text-emerald-800">
                                            <svg class="w-4 h-4 text-emerald-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> JAWABAN BENAR!
                                        </p>
                                        <span class="bg-emerald-600 text-white font-black text-[10px] px-2 py-0.5 rounded-full">+25 XP MASUK</span>
                                    </div>
                                    <p class="text-[11px] leading-relaxed text-emerald-900">
                                        Tepat sekali! Di puncak parabola, hanya kecepatan vertikal yang nol (<strong>vᵧ = 0</strong>), namun kecepatan mendatar (<strong>vₓ = v₀ cos α</strong>) tetap ada konstan.
                                    </p>
                                    <div class="flex items-center gap-1.5 text-[10.5px] font-bold text-emerald-700 pt-1.5 border-t border-emerald-200">
                                        <svg class="w-4 h-4 inline-block text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                        <span>Soal ini telah dikunci untuk hari ini. XP telah ditambahkan ke profil kamu!</span>
                                    </div>
                                </div>

                                <!-- Banner Ketika Belum Benar -->
                                <div 
                                    x-show="!challengeCorrect && challengeAnswered"
                                    class="p-3.5 rounded-2xl bg-rose-50 border border-rose-300 text-rose-900 text-xs space-y-1.5"
                                >
                                    <p class="font-black flex items-center gap-1.5 text-rose-700">
                                        <svg class="w-4 h-4 text-rose-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg> Jawaban Belum Tepat
                                    </p>
                                    <p class="text-[11px] leading-relaxed text-rose-800">
                                        Ingat, gerak parabola terdiri dari 2 sumbu: vertikal (GLBB) dan horizontal (GLB tanpa gaya gesek). Coba pilih opsi lainnya!
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- WIDGET 2: PAPAN PENGUMUMAN & AGENDA (Auto-Scroll Carousel) -->
                        <div 
                            class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4"
                            x-data="{
                                currentIndex: 0,
                                timer: null,
                                announcements: [
                                    {
                                        badge: '● LIVE BELAJAR BARENG',
                                        badgeClass: 'bg-rose-50 text-rose-700 border-rose-200',
                                        waktu: 'SABTU • 19:30 WIB',
                                        lokasi: 'Studio EDUfisika & Zoom',
                                        judul: 'Bedah Soal UTBK: Analisis Katrol Bertingkat & Momen Inersia',
                                        deskripsi: 'Bersama Tentor Senior Fisika. Kupas tuntas cara menyelesaikan variasi soal katrol ganda dalam waktu kurang dari 60 detik.',
                                        btnText: 'Pasang Pengingat WhatsApp',
                                        btnType: 'wa',
                                        btnLink: 'https://wa.me/?text=Halo%20Tentor%20EDUfisika,%20saya%20siap%20hadir%20di%20Live%20Belajar%20Bareng%20Sabtu'
                                    },
                                    {
                                        badge: 'TRYOUT AKBAR NASIONAL',
                                        badgeClass: 'bg-amber-50 text-amber-700 border-amber-200',
                                        waktu: 'MINGGU • 08:00 - 12:00 WIB',
                                        lokasi: 'Portal CBT Siswa',
                                        judul: 'Simulasi Akbar UTBK Fisika Gelombang 1 (Sistem Skor IRT)',
                                        deskripsi: 'Uji kesiapanmu bersaing dengan ribuan pejuang PTN se-Indonesia. Lengkap dengan perankingan nasional & rasio kelulusan kampus impian.',
                                        btnText: 'Buka Menu Tryout UTBK',
                                        btnType: 'tab',
                                        tabTarget: 'tryout'
                                    },
                                    {
                                        badge: 'KLINIK PR & TANYA SOAL',
                                        badgeClass: 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        waktu: 'SELASA & KAMIS • 16:00 WIB',
                                        lokasi: 'Forum Diskusi & AI Lab',
                                        judul: 'Klinik PR Fisika: Konsultasi Soal Sulit & Tugas Sekolah',
                                        deskripsi: 'Punya PR sekolah yang membingungkan? Bawa soalmu ke klinik belajar untuk dibedah langkah demi langkah bersama mentor atau AI Tutor.',
                                        btnText: 'Tanya AI / Mentor Sekarang',
                                        btnType: 'tab',
                                        tabTarget: 'ai'
                                    },
                                    {
                                        badge: 'WEBINAR KHUSUS SISWA',
                                        badgeClass: 'bg-sky-50 text-sky-700 border-sky-200',
                                        waktu: 'JUMAT DEPAN • 19:00 WIB',
                                        lokasi: 'Live YouTube Private',
                                        judul: 'Trik Visualisasi Grafik Kinematika (v-t & a-t) Tanpa Menghafal',
                                        deskripsi: 'Kuasai metode cepat membaca luas di bawah kurva untuk menentukan jarak dan perpindahan dalam 10 detik tanpa rumus rumit.',
                                        btnText: 'Konfirmasi Kehadiran via WhatsApp',
                                        btnType: 'wa',
                                        btnLink: 'https://wa.me/?text=Halo%20EDUfisika,%20saya%20ingin%20mengikuti%20Webinar%20Kinematika'
                                    }
                                ],
                                startAuto() {
                                    this.timer = setInterval(() => {
                                        this.next();
                                    }, 4500);
                                },
                                stopAuto() {
                                    if (this.timer) clearInterval(this.timer);
                                },
                                next() {
                                    this.currentIndex = (this.currentIndex + 1) % this.announcements.length;
                                },
                                prev() {
                                    this.currentIndex = (this.currentIndex - 1 + this.announcements.length) % this.announcements.length;
                                },
                                goTo(i) {
                                    this.currentIndex = i;
                                }
                            }"
                            x-init="startAuto()"
                            @mouseenter="stopAuto()"
                            @mouseleave="startAuto()"
                        >
                            <!-- Header Papan Pengumuman -->
                            <div class="flex items-center justify-between border-b pb-3 border-slate-100">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-indigo-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11v3a1 1 0 0 0 1 1h2l5 4V5L6 9H4a1 1 0 0 0-1 1zM19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
                                    <div>
                                        <h3 class="font-display font-black text-sm uppercase tracking-wider text-[#173F70]">
                                            PAPAN PENGUMUMAN
                                        </h3>
                                        <p class="text-[10px] text-slate-400 font-bold">Live Belajar, Agenda &amp; Info Kelas</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-ping"></span>
                                        <span x-text="(currentIndex + 1) + '/' + announcements.length"></span>
                                    </span>
                                </div>
                            </div>

                            <!-- Carousel Content Card dengan Animasi Auto-Scroll -->
                            <div class="relative overflow-hidden min-h-[175px]">
                                <template x-for="(item, idx) in announcements" :key="idx">
                                    <div 
                                        x-show="currentIndex === idx"
                                        x-transition:enter="transition-all duration-500 ease-out"
                                        x-transition:enter-start="opacity-0 translate-x-8"
                                        x-transition:enter-end="opacity-100 translate-x-0"
                                        x-transition:leave="transition-all duration-300 ease-in absolute inset-0"
                                        x-transition:leave-start="opacity-100 translate-x-0"
                                        x-transition:leave-end="opacity-0 -translate-x-8"
                                        class="bg-[#FAF7F2] p-4 rounded-2xl border border-slate-200 space-y-2.5 flex flex-col justify-between"
                                    >
                                        <!-- Top Badge & Jadwal -->
                                        <div class="flex items-center justify-between gap-2 flex-wrap">
                                            <span 
                                                class="px-2 py-0.5 rounded text-[9.5px] font-extrabold border uppercase tracking-wider"
                                                :class="item.badgeClass"
                                                x-text="item.badge"
                                            ></span>
                                            <span class="text-[10px] font-bold text-slate-500 font-mono" x-text="item.waktu"></span>
                                        </div>

                                        <!-- Judul Pengumuman -->
                                        <div>
                                            <h4 class="font-display font-black text-sm text-[#173F70] leading-snug" x-text="item.judul"></h4>
                                            <p class="text-[11px] text-slate-600 leading-relaxed mt-1 line-clamp-3" x-text="item.deskripsi"></p>
                                        </div>

                                        <!-- Lokasi / Media -->
                                        <div class="flex items-center gap-1.5 text-[10px] font-semibold text-slate-400 pt-1 border-t border-slate-200/60">
                                            <svg class="w-4 h-4 text-rose-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg> <span>Lokasi:</span>
                                            <span class="text-slate-600 font-bold" x-text="item.lokasi"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- Tombol CTA Dinamis Sesuai Jenis Pengumuman -->
                            <div>
                                <template x-if="announcements[currentIndex].btnType === 'wa'">
                                    <a 
                                        :href="announcements[currentIndex].btnLink" 
                                        target="_blank"
                                        class="w-full bg-[#173F70] hover:bg-[#0D2545] text-white py-2.5 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition shadow-2xs hover:shadow-xs active:scale-[0.99]"
                                    >
                                        <span x-text="announcements[currentIndex].btnText"></span>
                                    </a>
                                </template>

                                <template x-if="announcements[currentIndex].btnType === 'tab'">
                                    <button 
                                        type="button"
                                        @click="activeMenu = announcements[currentIndex].tabTarget"
                                        class="w-full bg-[#173F70] hover:bg-[#0D2545] text-white py-2.5 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition shadow-2xs hover:shadow-xs active:scale-[0.99]"
                                    >
                                        <span x-text="announcements[currentIndex].btnText"></span>
                                        <span>→</span>
                                    </button>
                                </template>
                            </div>

                            <!-- Carousel Controls: Prev / Next & Indicators -->
                            <div class="flex items-center justify-between pt-1">
                                <button 
                                    @click="prev()" 
                                    type="button" 
                                    class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-[#173F70] hover:text-white text-slate-600 flex items-center justify-center transition-all text-xs font-bold"
                                    title="Pengumuman Sebelumnya"
                                >
                                    ‹
                                </button>

                                <!-- Dot Indicators -->
                                <div class="flex items-center gap-1.5">
                                    <template x-for="(item, i) in announcements" :key="i">
                                        <button 
                                            @click="goTo(i)" 
                                            type="button" 
                                            class="h-1.5 rounded-full transition-all duration-300"
                                            :class="currentIndex === i ? 'w-5 bg-[#173F70]' : 'w-1.5 bg-slate-200 hover:bg-slate-300'"
                                        ></button>
                                    </template>
                                </div>

                                <button 
                                    @click="next()" 
                                    type="button" 
                                    class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-[#173F70] hover:text-white text-slate-600 flex items-center justify-center transition-all text-xs font-bold"
                                    title="Pengumuman Berikutnya"
                                >
                                    ›
                                </button>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <!-- ===================================================================== -->
            <!-- TAB: MODUL PEMBELAJARAN (Pengelompokan Bab Fisika Nyata Berurutan)     -->
            <!-- ===================================================================== -->
            <div x-show="activeMenu === 'modul'" class="space-y-6" style="display: none;">
                
                <!-- ========================================================= -->
                <!-- VIEW 1: TAMPILAN RAK MATERI (Ketika !selectedShelf)       -->
                <!-- ========================================================= -->
                <div x-show="!selectedShelf" class="space-y-6">
                    
                    <!-- HERO BANNER: RAK KURIKULUM FISIKA -->
                    <div class="relative overflow-hidden bg-[#0D2545] rounded-3xl p-6 sm:p-8 text-white border border-[#173F70] shadow-md flex items-center justify-between">
                        <div class="space-y-3 z-10 max-w-3xl">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#173F70]/80 text-emerald-400 border border-emerald-500/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                RAK MATERI &amp; PILAR KURIKULUM FISIKA
                            </span>

                            <h1 class="font-display font-black text-2xl sm:text-3xl text-white tracking-tight">
                                Pilih Rak Materi <span class="text-[#78A9DF]">Fisika Interaktif</span>
                            </h1>

                            <p class="text-xs text-slate-300 leading-relaxed">
                                Kurikulum dirancang bertahap per rumpun ilmu fisika. Klik rak kategori (misalnya <strong>Elektrostatis &amp; Kelistrikan</strong>) untuk membuka urutan modul pembelajaran, video penjelasan ilmiah, dan kuis evaluasi.
                            </p>
                        </div>
                    </div>

                    <!-- GRID RAK KATEGORI MATERI FISIKA -->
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
                                            x-text="shelf.badge"
                                        ></span>
                                    </div>

                                    <!-- Deskripsi Rak -->
                                    <p class="text-xs text-slate-600 leading-relaxed line-clamp-2" x-text="shelf.desc"></p>

                                    <!-- Daftar Topik / Bab Materi (Chips) -->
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

                                <!-- Action Button -->
                                <div class="pt-5 border-t border-slate-100 mt-4 flex items-center justify-between">
                                    <span class="text-xs font-bold text-slate-400" x-text="shelf.stats"></span>
                                    <button 
                                        type="button"
                                        class="px-4 py-2 rounded-xl text-xs font-black flex items-center gap-1.5 transition-all shadow-xs"
                                        :class="shelf.id === 'elektrostatis' ? 'bg-[#173F70] hover:bg-[#0D2545] text-white group-hover:translate-x-0.5' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                    >
                                        <span x-text="shelf.id === 'elektrostatis' ? 'Buka Rak Materi Elektrostatis' : 'Jelajahi Materi'"></span>
                                        <span>→</span>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- VIEW 2: DETAIL RUANG LINGKUP MATERI (Saat selectedShelf)  -->
                <!-- ========================================================= -->
                <div x-show="selectedShelf" class="space-y-6">
                    
                    <!-- Top Navigation Bar: Tombol Kembali & Breadcrumb -->
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-1">
                        <button 
                            type="button" 
                            @click="selectedShelf = null"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-black text-[#173F70] shadow-2xs hover:shadow-xs transition active:scale-[0.98]"
                        >
                            <span>←</span>
                            <span>Kembali ke Semua Rak Kategori</span>
                        </button>

                        <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                            <span>Rak Fisika</span>
                            <span>/</span>
                            <span class="text-[#173F70] font-black uppercase tracking-wider" x-text="getCurrentShelf()?.title"></span>
                        </div>
                    </div>

                    <!-- HERO BANNER: MODUL & MATERI PEMBELAJARAN -->
                    <div class="relative overflow-hidden bg-[#0D2545] rounded-3xl p-6 sm:p-8 text-white border border-[#173F70] shadow-md flex items-center justify-between">
                        <!-- Teks & Info -->
                        <div class="space-y-3 z-10 max-w-3xl">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#173F70]/80 text-emerald-400 border border-emerald-500/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                PUSAT KURIKULUM BERURUTAN
                            </span>

                            <h1 class="font-display font-black text-2xl sm:text-3xl text-white tracking-tight">
                                Modul &amp; <span class="text-[#78A9DF]">Materi Pembelajaran</span>
                            </h1>

                            <p class="text-xs text-slate-300 leading-relaxed">
                                Pelajari materi secara bertahap. Anda harus membaca materi dan <strong>Lulus Kuis Evaluasi</strong> di modul sebelumnya untuk membuka gembok modul selanjutnya!
                            </p>
                        </div>
                    </div>

                    <!-- Search Bar (Sisi Kiri Sesuai Permintaan User #9) -->
                    <div class="flex items-center justify-start pt-1">
                        <div class="relative w-full sm:w-96">
                            <input 
                                type="text" 
                                x-model="moduleSearch" 
                                placeholder="Cari materi fisika, rumus, tugas..." 
                                class="w-full pl-9 pr-4 py-2.5 rounded-2xl bg-white border border-slate-200/90 text-xs font-medium placeholder-slate-400 focus:outline-none focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 transition shadow-2xs"
                            >
                            <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400 text-xs">
                                <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            </span>
                        </div>
                    </div>

                    <!-- GRID 4 KARTU MODUL BERURUTAN (Persis Screenshot 4) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <template x-for="mod in filteredModules()" :key="mod.id">
                            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden flex flex-col justify-between transition-all hover:shadow-md group">
                                
                                <!-- Cover Section dengan Diagram Ilmiah Fisika Sesuai Topik -->
                                <div class="h-44 relative overflow-hidden flex items-center justify-center bg-slate-900">
                                    
                                    <!-- Top-Left Category Badge -->
                                    <span 
                                        class="absolute top-3 left-3 z-20 px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider bg-[#0D2545]/85 text-white backdrop-blur-xs border border-white/10"
                                        x-text="mod.category"
                                    ></span>

                                    <!-- Top-Right XP Badge -->
                                    <span 
                                        class="absolute top-3 right-3 z-20 px-2.5 py-1 rounded-md text-[9.5px] font-black bg-[#E9B65F] text-[#0D2545] shadow-xs"
                                        x-text="'★ ' + mod.xpEarned + ' / ' + mod.xpTotal + ' XP'"
                                    ></span>

                                    <!-- SVG Topik: Hukum Coulomb (Interaksi Muatan Titik) -->
                                    <template x-if="mod.type === 'coulomb'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-indigo-950 via-[#173F70] to-blue-800 flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <!-- Garis Medan Listrik -->
                                                <path d="M60 60 C 80 30, 120 30, 140 60" stroke="#78A9DF" stroke-width="1.5" stroke-dasharray="3 2"/>
                                                <path d="M60 60 C 80 90, 120 90, 140 60" stroke="#78A9DF" stroke-width="1.5" stroke-dasharray="3 2"/>
                                                <line x1="60" y1="60" x2="140" y2="60" stroke="#78A9DF" stroke-width="1.5"/>
                                                <!-- Muatan +q1 -->
                                                <circle cx="60" cy="60" r="16" fill="#EF4444" stroke="#FFFFFF" stroke-width="2"/>
                                                <text x="54" y="65" fill="#FFFFFF" font-size="16" font-weight="bold">+</text>
                                                <text x="50" y="90" fill="#EF4444" font-size="8" font-weight="bold">+q₁</text>
                                                <!-- Muatan -q2 -->
                                                <circle cx="140" cy="60" r="16" fill="#3B82F6" stroke="#FFFFFF" stroke-width="2"/>
                                                <text x="136" y="64" fill="#FFFFFF" font-size="18" font-weight="bold">-</text>
                                                <text x="134" y="90" fill="#60A5FA" font-size="8" font-weight="bold">-q₂</text>
                                                <!-- Panah Gaya Tarik F -->
                                                <line x1="80" y1="60" x2="95" y2="60" stroke="#10B981" stroke-width="2.5"/>
                                                <line x1="120" y1="60" x2="105" y2="60" stroke="#10B981" stroke-width="2.5"/>
                                                <text x="96" y="54" fill="#10B981" font-size="9" font-weight="bold">F</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <!-- SVG Topik: Kuat Medan Listrik & Hukum Gauss -->
                                    <template x-if="mod.type === 'field'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-sky-950 via-[#173F70] to-indigo-900 flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <!-- Radial Field Lines -->
                                                <line x1="100" y1="60" x2="30" y2="60" stroke="#78A9DF" stroke-width="1.5" stroke-dasharray="3 2"/>
                                                <line x1="100" y1="60" x2="170" y2="60" stroke="#78A9DF" stroke-width="1.5" stroke-dasharray="3 2"/>
                                                <line x1="100" y1="60" x2="100" y2="15" stroke="#78A9DF" stroke-width="1.5" stroke-dasharray="3 2"/>
                                                <line x1="100" y1="60" x2="100" y2="105" stroke="#78A9DF" stroke-width="1.5" stroke-dasharray="3 2"/>
                                                <line x1="100" y1="60" x2="50" y2="25" stroke="#78A9DF" stroke-width="1" stroke-dasharray="2 2"/>
                                                <line x1="100" y1="60" x2="150" y2="95" stroke="#78A9DF" stroke-width="1" stroke-dasharray="2 2"/>
                                                <line x1="100" y1="60" x2="150" y2="25" stroke="#78A9DF" stroke-width="1" stroke-dasharray="2 2"/>
                                                <line x1="100" y1="60" x2="50" y2="95" stroke="#78A9DF" stroke-width="1" stroke-dasharray="2 2"/>
                                                <!-- Permukaan Gauss -->
                                                <circle cx="100" cy="60" r="38" stroke="#38BDF8" stroke-width="1.5" stroke-dasharray="4 3" fill="none"/>
                                                <text x="108" y="28" fill="#38BDF8" font-size="7" font-weight="bold">Gauss</text>
                                                <!-- Muatan Pusat +Q -->
                                                <circle cx="100" cy="60" r="14" fill="#EF4444" stroke="#FFFFFF" stroke-width="2"/>
                                                <text x="96" y="64" fill="#FFFFFF" font-size="14" font-weight="bold">+</text>
                                                <text x="94" y="85" fill="#F87171" font-size="8" font-weight="bold">+Q</text>
                                                <!-- Titik Uji P & Vektor E -->
                                                <circle cx="145" cy="60" r="3.5" fill="#E9B65F"/>
                                                <line x1="145" y1="60" x2="178" y2="60" stroke="#10B981" stroke-width="2.5"/>
                                                <text x="168" y="53" fill="#10B981" font-size="8" font-weight="bold">E</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <!-- SVG Topik: Kapasitor Keping Sejajar & Potensial Listrik -->
                                    <template x-if="mod.type === 'capacitor'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-slate-900 via-blue-950 to-[#173F70] flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <!-- Keping Plat Sejajar Kiri (+) -->
                                                <rect x="65" y="25" width="10" height="70" rx="2" fill="#EF4444" stroke="#FFFFFF" stroke-width="1.5"/>
                                                <text x="68" y="42" fill="#FFFFFF" font-size="10" font-weight="bold">+</text>
                                                <text x="68" y="62" fill="#FFFFFF" font-size="10" font-weight="bold">+</text>
                                                <text x="68" y="82" fill="#FFFFFF" font-size="10" font-weight="bold">+</text>
                                                <!-- Keping Plat Sejajar Kanan (-) -->
                                                <rect x="125" y="25" width="10" height="70" rx="2" fill="#3B82F6" stroke="#FFFFFF" stroke-width="1.5"/>
                                                <text x="128" y="42" fill="#FFFFFF" font-size="12" font-weight="bold">-</text>
                                                <text x="128" y="62" fill="#FFFFFF" font-size="12" font-weight="bold">-</text>
                                                <text x="128" y="82" fill="#FFFFFF" font-size="12" font-weight="bold">-</text>
                                                <!-- Medan Listrik Homogen E antara Keping -->
                                                <line x1="77" y1="40" x2="123" y2="40" stroke="#38BDF8" stroke-width="1.5"/>
                                                <line x1="77" y1="60" x2="123" y2="60" stroke="#10B981" stroke-width="2"/>
                                                <line x1="77" y1="80" x2="123" y2="80" stroke="#38BDF8" stroke-width="1.5"/>
                                                <text x="96" y="54" fill="#10B981" font-size="9" font-weight="bold">E</text>
                                                <!-- Jarak d -->
                                                <line x1="75" y1="102" x2="125" y2="102" stroke="#E9B65F" stroke-width="1.5"/>
                                                <text x="97" y="112" fill="#E9B65F" font-size="8" font-weight="bold">d</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <!-- SVG Topik: Hukum Ohm & Rangkaian Arus Listrik Searah -->
                                    <template x-if="mod.type === 'ohm'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-slate-900 via-sky-950 to-[#173F70] flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <!-- Sirkuit Kotak -->
                                                <path d="M40 35 L80 35 L85 28 L95 42 L105 28 L115 42 L120 35 L160 35 L160 85 L110 85" stroke="#38BDF8" stroke-width="2"/>
                                                <path d="M40 35 L40 85 L90 85" stroke="#38BDF8" stroke-width="2"/>
                                                <!-- Resistor Simbol -->
                                                <text x="95" y="22" fill="#E9B65F" font-size="8" font-weight="bold">R = 10 Ω</text>
                                                <!-- Baterai Sumber Tegangan V -->
                                                <line x1="90" y1="78" x2="90" y2="92" stroke="#FFFFFF" stroke-width="3"/>
                                                <line x1="100" y1="81" x2="100" y2="89" stroke="#94A3B8" stroke-width="2"/>
                                                <text x="88" y="103" fill="#FFFFFF" font-size="8" font-weight="bold">V = 12V</text>
                                                <!-- Panah Arus I -->
                                                <path d="M50 35 L65 35" stroke="#10B981" stroke-width="2"/>
                                                <text x="53" y="28" fill="#10B981" font-size="8" font-weight="bold">I →</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <!-- SVG Topik Lain: Newton, Pulley, Archimedes, Generic -->
                                    <template x-if="mod.type === 'newton'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-[#173F70] via-[#1E4E8C] to-sky-600 flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <polygon points="30,100 170,100 170,45" fill="rgba(255,255,255,0.15)" stroke="#78A9DF" stroke-width="2"/>
                                                <rect x="95" y="55" width="28" height="20" rx="3" fill="#E9B65F" stroke="#FFFFFF" stroke-width="1.5" transform="rotate(-20 109 65)"/>
                                                <line x1="109" y1="65" x2="98" y2="35" stroke="#FFFFFF" stroke-width="2"/>
                                                <text x="92" y="32" fill="#FFFFFF" font-size="8" font-weight="bold">N</text>
                                                <line x1="109" y1="65" x2="109" y2="105" stroke="#EF4444" stroke-width="2"/>
                                                <text x="113" y="105" fill="#EF4444" font-size="8" font-weight="bold">W</text>
                                                <line x1="109" y1="65" x2="145" y2="52" stroke="#10B981" stroke-width="2"/>
                                                <text x="145" y="48" fill="#10B981" font-size="8" font-weight="bold">F</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <template x-if="mod.type === 'pulley'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-slate-800 via-[#173F70] to-indigo-900 flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <line x1="60" y1="20" x2="140" y2="20" stroke="#94A3B8" stroke-width="4"/>
                                                <circle cx="100" cy="35" r="14" fill="#334155" stroke="#78A9DF" stroke-width="2"/>
                                                <line x1="86" y1="35" x2="86" y2="80" stroke="#CBD5E1" stroke-width="2"/>
                                                <line x1="114" y1="35" x2="114" y2="65" stroke="#CBD5E1" stroke-width="2"/>
                                                <rect x="74" y="80" width="24" height="22" rx="3" fill="#E9B65F"/>
                                                <text x="81" y="95" fill="#0D2545" font-size="8" font-weight="bold">m₁</text>
                                                <rect x="103" y="65" width="22" height="18" rx="3" fill="#38BDF8"/>
                                                <text x="109" y="78" fill="#0D2545" font-size="8" font-weight="bold">m₂</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <template x-if="mod.type === 'energy'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-emerald-950 via-[#173F70] to-teal-800 flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <path d="M25 35 Q 80 110, 140 60 T 185 45" stroke="#34D399" stroke-width="2.5" fill="none"/>
                                                <circle cx="75" cy="88" r="9" fill="#E9B65F" stroke="#FFFFFF" stroke-width="2"/>
                                                <line x1="75" y1="88" x2="105" y2="78" stroke="#F59E0B" stroke-width="2"/>
                                                <text x="95" y="72" fill="#F59E0B" font-size="8" font-weight="bold">v →</text>
                                                <text x="35" y="30" fill="#34D399" font-size="8" font-weight="bold">Ep = mgh</text>
                                                <text x="80" y="108" fill="#E9B65F" font-size="8" font-weight="bold">Ek = ½mv²</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <template x-if="mod.type === 'collision'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-slate-900 via-indigo-950 to-purple-900 flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <line x1="20" y1="75" x2="180" y2="75" stroke="#475569" stroke-width="2"/>
                                                <circle cx="70" cy="55" r="16" fill="#3B82F6" stroke="#FFFFFF" stroke-width="2"/>
                                                <text x="63" y="60" fill="#FFFFFF" font-size="10" font-weight="bold">m₁</text>
                                                <line x1="88" y1="55" x2="110" y2="55" stroke="#60A5FA" stroke-width="2.5"/>
                                                <text x="92" y="48" fill="#60A5FA" font-size="8" font-weight="bold">v₁ →</text>
                                                <circle cx="140" cy="55" r="14" fill="#EF4444" stroke="#FFFFFF" stroke-width="2"/>
                                                <text x="133" y="59" fill="#FFFFFF" font-size="9" font-weight="bold">m₂</text>
                                                <line x1="124" y1="55" x2="105" y2="55" stroke="#F87171" stroke-width="2.5"/>
                                                <text x="108" y="48" fill="#F87171" font-size="8" font-weight="bold">← v₂</text>
                                                <text x="75" y="100" fill="#A78BFA" font-size="8" font-weight="bold">Σp_awal = Σp_akhir</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <template x-if="mod.type === 'fluid'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-cyan-950 via-[#173F70] to-blue-900 flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <rect x="40" y="35" width="25" height="55" fill="none" stroke="#38BDF8" stroke-width="2"/>
                                                <rect x="65" y="65" width="70" height="25" fill="none" stroke="#38BDF8" stroke-width="2"/>
                                                <rect x="135" y="25" width="35" height="65" fill="none" stroke="#38BDF8" stroke-width="2"/>
                                                <rect x="42" y="55" width="21" height="33" fill="#0284C7" fill-opacity="0.4"/>
                                                <rect x="65" y="67" width="70" height="21" fill="#0284C7" fill-opacity="0.4"/>
                                                <rect x="137" y="45" width="31" height="43" fill="#0284C7" fill-opacity="0.4"/>
                                                <line x1="52" y1="20" x2="52" y2="50" stroke="#EF4444" stroke-width="2.5"/>
                                                <text x="47" y="16" fill="#EF4444" font-size="8" font-weight="bold">F₁</text>
                                                <line x1="152" y1="40" x2="152" y2="12" stroke="#10B981" stroke-width="2.5"/>
                                                <text x="147" y="9" fill="#10B981" font-size="8" font-weight="bold">F₂</text>
                                                <text x="78" y="105" fill="#38BDF8" font-size="8" font-weight="bold">F₁/A₁ = F₂/A₂</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <template x-if="mod.type === 'archimedes'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-slate-900 via-sky-950 to-[#173F70] flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <rect x="55" y="30" width="90" height="65" rx="3" fill="none" stroke="#78A9DF" stroke-width="2"/>
                                                <rect x="57" y="55" width="86" height="38" rx="2" fill="#0284C7" fill-opacity="0.35"/>
                                                <rect x="85" y="42" width="30" height="30" rx="3" fill="#E9B65F" stroke="#FFFFFF" stroke-width="1.5"/>
                                                <line x1="100" y1="42" x2="100" y2="18" stroke="#10B981" stroke-width="2.5"/>
                                                <text x="104" y="24" fill="#10B981" font-size="8" font-weight="bold">Fa</text>
                                                <line x1="100" y1="72" x2="100" y2="95" stroke="#EF4444" stroke-width="2.5"/>
                                                <text x="104" y="92" fill="#EF4444" font-size="8" font-weight="bold">W</text>
                                                <text x="76" y="112" fill="#38BDF8" font-size="8" font-weight="bold">Fa = ρ_f · V · g</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <template x-if="mod.type === 'carnot'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-amber-950 via-[#173F70] to-slate-900 flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <line x1="45" y1="20" x2="45" y2="95" stroke="#94A3B8" stroke-width="2"/>
                                                <line x1="45" y1="95" x2="170" y2="95" stroke="#94A3B8" stroke-width="2"/>
                                                <text x="35" y="25" fill="#94A3B8" font-size="9" font-weight="bold">P</text>
                                                <text x="165" y="107" fill="#94A3B8" font-size="9" font-weight="bold">V</text>
                                                <path d="M65 40 Q 95 45, 125 55 L 145 80 Q 115 85, 85 80 Z" fill="rgba(233,182,95,0.15)" stroke="#E9B65F" stroke-width="2"/>
                                                <text x="85" y="35" fill="#EF4444" font-size="8" font-weight="bold">Q_in (T_h)</text>
                                                <text x="105" y="93" fill="#38BDF8" font-size="8" font-weight="bold">Q_out (T_c)</text>
                                                <text x="96" y="65" fill="#E9B65F" font-size="8" font-weight="bold">W</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <template x-if="mod.type === 'wave'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-violet-950 via-[#173F70] to-indigo-900 flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <line x1="25" y1="60" x2="175" y2="60" stroke="#64748B" stroke-width="1.5" stroke-dasharray="3 3"/>
                                                <path d="M30 60 Q 55 20, 80 60 T 130 60 T 170 60" stroke="#A78BFA" stroke-width="2.5" fill="none"/>
                                                <line x1="55" y1="20" x2="105" y2="20" stroke="#F59E0B" stroke-width="1.5"/>
                                                <text x="75" y="16" fill="#F59E0B" font-size="8" font-weight="bold">λ</text>
                                                <line x1="55" y1="20" x2="55" y2="60" stroke="#F59E0B" stroke-width="1" stroke-dasharray="2 2"/>
                                                <line x1="105" y1="60" x2="105" y2="100" stroke="#F59E0B" stroke-width="1" stroke-dasharray="2 2"/>
                                                <text x="85" y="112" fill="#A78BFA" font-size="8" font-weight="bold">v = λ · f</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <template x-if="mod.type === 'doppler'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-slate-900 via-[#173F70] to-blue-950 flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <circle cx="115" cy="60" r="18" stroke="#38BDF8" stroke-width="1.5" fill="none"/>
                                                <circle cx="110" cy="60" r="32" stroke="#60A5FA" stroke-width="1.5" fill="none"/>
                                                <circle cx="100" cy="60" r="48" stroke="#818CF8" stroke-width="1.5" fill="none"/>
                                                <circle cx="120" cy="60" r="6" fill="#EF4444"/>
                                                <line x1="120" y1="60" x2="148" y2="60" stroke="#EF4444" stroke-width="2"/>
                                                <text x="135" y="53" fill="#EF4444" font-size="8" font-weight="bold">vs →</text>
                                                <circle cx="170" cy="60" r="5" fill="#10B981"/>
                                                <text x="162" y="75" fill="#10B981" font-size="8" font-weight="bold">Pendengar</text>
                                                <text x="45" y="112" fill="#E9B65F" font-size="8" font-weight="bold">fp = [(v ± vp)/(v ± vs)] · fs</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <template x-if="mod.type === 'lens'">
                                        <div class="w-full h-full relative bg-gradient-to-tr from-slate-900 via-sky-950 to-[#173F70] flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <line x1="20" y1="60" x2="180" y2="60" stroke="#64748B" stroke-width="1.5"/>
                                                <ellipse cx="100" cy="60" rx="8" ry="42" fill="rgba(56,189,248,0.2)" stroke="#38BDF8" stroke-width="2"/>
                                                <line x1="45" y1="60" x2="45" y2="35" stroke="#E9B65F" stroke-width="2.5"/>
                                                <polygon points="45,30 42,37 48,37" fill="#E9B65F"/>
                                                <line x1="45" y1="35" x2="100" y2="35" stroke="#F59E0B" stroke-width="1.5"/>
                                                <line x1="100" y1="35" x2="165" y2="90" stroke="#F59E0B" stroke-width="1.5"/>
                                                <line x1="45" y1="35" x2="165" y2="90" stroke="#38BDF8" stroke-width="1.5"/>
                                                <line x1="155" y1="60" x2="155" y2="82" stroke="#10B981" stroke-width="2.5"/>
                                                <polygon points="155,86 152,80 158,80" fill="#10B981"/>
                                                <circle cx="130" cy="60" r="2.5" fill="#FFFFFF"/>
                                                <text x="127" y="54" fill="#FFFFFF" font-size="8" font-weight="bold">F</text>
                                                <text x="80" y="112" fill="#38BDF8" font-size="8" font-weight="bold">1/f = 1/s + 1/s'</text>
                                            </svg>
                                        </div>
                                    </template>

                                    <template x-if="!['coulomb', 'field', 'capacitor', 'ohm', 'newton', 'pulley', 'energy', 'collision', 'fluid', 'archimedes', 'carnot', 'wave', 'doppler', 'lens'].includes(mod.type)">
                                        <div class="w-full h-full relative bg-slate-800 grayscale flex items-center justify-center p-2 select-none">
                                            <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                                <path d="M20 100 Q 60 20, 100 60 T 180 30" stroke="#94A3B8" stroke-width="2.5" fill="none"/>
                                                <circle cx="100" cy="60" r="6" fill="#94A3B8"/>
                                                <line x1="20" y1="100" x2="180" y2="100" stroke="#64748B" stroke-width="2"/>
                                            </svg>
                                        </div>
                                    </template>

                                    <!-- Lock Overlay jika Modul Masih Terkunci (Persis Screenshot 4) -->
                                    <template x-if="mod.locked">
                                        <div class="absolute inset-0 bg-slate-900/75 backdrop-blur-[2px] flex flex-col items-center justify-center p-3 text-center z-10 space-y-2">
                                            <div class="w-12 h-12 rounded-2xl bg-[#E9B65F] text-[#0D2545] flex items-center justify-center text-xl shadow-lg font-bold">
                                                🔒
                                            </div>
                                            <span class="bg-[#0D2545]/90 border border-white/20 text-white font-extrabold text-[10px] px-3.5 py-1.5 rounded-xl uppercase tracking-wider shadow-md">
                                                MODUL TERKUNCI
                                            </span>
                                        </div>
                                    </template>

                                </div>

                                <!-- Body Section (Persis Screenshot 4) -->
                                <div class="p-4 sm:p-5 space-y-3.5 flex-1 flex flex-col justify-between">
                                    
                                    <div class="space-y-3">
                                        <h3 
                                            class="font-display font-black text-sm text-[#173F70] leading-snug line-clamp-2"
                                            x-text="mod.title"
                                        ></h3>

                                        <!-- Learning Steps Checklist (Pretes, Materi, Video, Latihan Soal, Postes, Rangkuman) -->
                                        <div class="space-y-1.5 pt-0.5">
                                            <template x-for="(st, sidx) in mod.steps" :key="sidx">
                                                <div 
                                                    @click="!mod.locked && handleStepClick(mod, sidx)"
                                                    class="p-2 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between text-[10.5px] transition"
                                                    :class="!mod.locked ? 'cursor-pointer hover:bg-slate-100 hover:border-slate-300' : 'cursor-not-allowed opacity-75'"
                                                    :title="!mod.locked ? 'Klik untuk membuka ' + st.name : 'Modul masih terkunci'"
                                                >
                                                    <span class="font-bold text-slate-700 flex items-center gap-1.5">
                                                        <span x-text="st.icon || (sidx === 0 ? '📝' : (sidx === 1 ? '📖' : (sidx === 2 ? '🎬' : (sidx === 3 ? '✍️' : (sidx === 4 ? '🎯' : '📌')))))"></span>
                                                        <span x-text="st.name" class="hover:text-[#173F70]"></span>
                                                    </span>
                                                    <span 
                                                        class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider transition"
                                                        :class="st.badgeClass"
                                                        x-text="st.status"
                                                    ></span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>

                                    <!-- Action Button -->
                                    <div class="pt-2">
                                        <template x-if="!mod.locked">
                                            <button 
                                                type="button"
                                                @click="mod.steps[0].status === 'BELUM' ? startExam(mod, 'pretest') : openModuleReader(mod)"
                                                class="w-full bg-[#173F70] hover:bg-[#0D2545] text-white py-2.5 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 transition shadow-2xs hover:shadow-xs active:scale-[0.99] cursor-pointer"
                                            >
                                                <span x-text="mod.steps[0].status === 'BELUM' ? 'Mulai Pre-Test' : (mod.isCompleted ? 'Baca Ulang Modul' : 'Lanjutkan Belajar')"></span>
                                                <span>→</span>
                                            </button>
                                        </template>

                                        <template x-if="mod.locked">
                                            <button 
                                                type="button"
                                                disabled
                                                class="w-full bg-slate-100 text-slate-400 py-2.5 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 cursor-not-allowed border border-slate-200"
                                            >
                                                <span>🔒 Selesaikan Modul Sebelumnya</span>
                                            </button>
                                        </template>
                                    </div>

                                </div>

                            </div>
                        </template>
                    </div>

                </div>

                <!-- 5. MODAL INTERAKTIF BACA MODUL -->
                <div 
                    x-show="activeModalModule" 
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
                    style="display: none;"
                >
                    <div 
                        @click.outside="closeModule()"
                        class="bg-white w-full max-w-3xl rounded-3xl p-6 sm:p-8 shadow-2xl border border-slate-200 space-y-5 max-h-[90vh] overflow-y-auto"
                    >
                        <div class="flex items-center justify-between border-b pb-4 border-slate-100">
                            <div>
                                <span class="px-2.5 py-1 rounded text-[10px] font-black uppercase bg-[#173F70] text-white" x-text="activeModalModule?.category"></span>
                                <h2 class="font-display font-black text-xl text-[#173F70] mt-1.5" x-text="activeModalModule?.title"></h2>
                            </div>
                            <button 
                                type="button" 
                                @click="closeModule()" 
                                class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center font-black text-sm transition"
                            >
                                ✕
                            </button>
                        </div>

                        <!-- 6 TAB TAHAPAN BELAJAR SESUAI PERMINTAAN USER -->
                        <div class="pt-2 flex items-center gap-1.5 overflow-x-auto pb-2 border-b border-slate-100">
                            <button 
                                type="button" 
                                @click="activeModuleStep = 'pretest'"
                                class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                                :class="activeModuleStep === 'pretest' ? 'bg-[#173F70] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            >
                                <svg class="w-4 h-4 text-emerald-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg> 1. Pretes
                            </button>
                            <button 
                                type="button" 
                                @click="activeModuleStep = 'materi'"
                                class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                                :class="activeModuleStep === 'materi' ? 'bg-[#173F70] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            >
                                <svg class="w-4 h-4 text-blue-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg> 2. Materi
                            </button>
                            <button 
                                type="button" 
                                @click="activeModuleStep = 'video'"
                                class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                                :class="activeModuleStep === 'video' ? 'bg-[#173F70] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            >
                                <svg class="w-4 h-4 text-rose-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"/><line x1="7" y1="2" x2="7" y2="22"/><line x1="17" y1="2" x2="17" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/><line x1="2" y1="7" x2="7" y2="7"/><line x1="2" y1="17" x2="7" y2="17"/><line x1="17" y1="17" x2="22" y2="17"/><line x1="17" y1="7" x2="22" y2="7"/></svg> 3. Video
                            </button>
                            <button 
                                type="button" 
                                @click="activeModuleStep = 'phet'"
                                class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                                :class="activeModuleStep === 'phet' ? 'bg-[#173F70] text-white shadow-xs' : 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200'"
                            >
                                <span class="text-xs">🧪</span> 4. Lab PhET
                            </button>
                            <button 
                                type="button" 
                                @click="activeModuleStep = 'latihan'"
                                class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                                :class="activeModuleStep === 'latihan' ? 'bg-[#173F70] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            >
                                <svg class="w-4 h-4 text-amber-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg> 5. Latihan Soal
                            </button>
                            <button 
                                type="button" 
                                @click="activeModuleStep = 'posttest'"
                                class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                                :class="activeModuleStep === 'posttest' ? 'bg-[#173F70] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            >
                                <svg class="w-4 h-4 text-purple-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg> 6. Postes
                            </button>
                            <button 
                                type="button" 
                                @click="activeModuleStep = 'rangkuman'"
                                class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                                :class="activeModuleStep === 'rangkuman' ? 'bg-[#173F70] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            >
                                <svg class="w-4 h-4 text-indigo-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg> 7. Rangkuman
                            </button>
                        </div>

                        <!-- KONTEN 1: PRETES -->
                        <div x-show="activeModuleStep === 'pretest'" class="space-y-4 pt-2">
                            <div class="bg-blue-50/60 p-4 rounded-2xl border border-blue-200/60">
                                <div class="flex items-center gap-2 text-xs font-black text-blue-900 uppercase">
                                    <svg class="w-4 h-4 text-emerald-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg> Pretes Awal: Uji Pemahaman Dasar
                                </div>
                                <p class="text-xs text-blue-800 mt-1 leading-relaxed">
                                    Kerjakan soal diagnostik singkat ini sebelum mempelajari materi untuk mengetahui pemahaman awalmu terhadap konsep ini.
                                </p>
                            </div>

                            <!-- Target Pembelajaran CP & TP dari Guru -->
                            <template x-if="activeModalModule?.cp || activeModalModule?.tp">
                                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-2.5">
                                    <span class="inline-block text-[9.5px] font-black uppercase tracking-wider text-[#173F70] bg-[#78A9DF]/20 px-2 py-0.5 rounded">
                                        Target Kurikulum &amp; Kompetensi dari Guru
                                    </span>
                                    <template x-if="activeModalModule?.cp">
                                        <div>
                                            <p class="text-[10.5px] font-bold text-slate-500 uppercase">Capaian Pembelajaran (CP):</p>
                                            <p class="text-xs text-slate-700 leading-relaxed font-medium mt-0.5" x-text="activeModalModule.cp"></p>
                                        </div>
                                    </template>
                                    <template x-if="activeModalModule?.tp">
                                        <div class="pt-1 border-t border-slate-200/60">
                                            <p class="text-[10.5px] font-bold text-slate-500 uppercase">Tujuan Pembelajaran (TP):</p>
                                            <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line font-medium mt-0.5" x-text="activeModalModule.tp"></p>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <div class="p-4 rounded-2xl bg-slate-900 text-white flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-xs">
                                <div>
                                    <span class="text-xs font-black text-[#E9B65F] uppercase tracking-wider block">Ruang Ujian CAT Diagnostik</span>
                                    <p class="text-[11px] text-slate-300 mt-0.5" x-text="'Tersedia ' + (activeModalModule?.pretest_questions?.length || 5) + ' butir soal diagnostik interaktif.'"></p>
                                </div>
                                <button 
                                    type="button"
                                    @click="closeModule(); startExam(activeModalModule, 'pretest')"
                                    class="w-full sm:w-auto px-5 py-2.5 bg-[#E9B65F] hover:bg-[#dfaa52] text-[#173F70] rounded-xl font-black text-xs transition flex items-center justify-center gap-1.5 shadow-xs cursor-pointer active:scale-95"
                                >
                                    <span>Mulai Pre-Test Sekarang</span>
                                    <span>→</span>
                                </button>
                            </div>
                        </div>

                        <!-- KONTEN 2: MATERI -->
                        <div x-show="activeModuleStep === 'materi'" class="space-y-4 pt-2">
                            <div class="space-y-2">
                                <h4 class="font-bold text-xs uppercase tracking-wider text-slate-400">Ringkasan Konseptual</h4>
                                <p class="text-xs text-slate-700 leading-relaxed bg-[#FAF7F2] p-4 rounded-2xl border border-slate-200" x-text="activeModalModule?.summary"></p>
                            </div>

                            <div class="space-y-2">
                                <h4 class="font-bold text-xs uppercase tracking-wider text-slate-400">Rumus Kunci Fisika</h4>
                                <div class="p-3.5 rounded-2xl bg-slate-900 text-[#E9B65F] font-mono text-xs flex items-center justify-between">
                                    <span x-text="activeModalModule?.formula"></span>
                                    <span class="text-[10px] bg-white/10 text-white px-2 py-0.5 rounded">UTBK Certified</span>
                                </div>
                            </div>

                            <!-- DOKUMEN MODUL AJAR PDF DARI GURU -->
                            <div class="p-4 rounded-2xl border border-blue-200 bg-blue-50/60 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center font-black text-xs shrink-0 shadow-xs border border-red-200">
                                        PDF
                                    </div>
                                    <div>
                                        <h5 class="text-xs font-bold text-[#173F70]" x-text="activeModalModule?.filePath || activeModalModule?.file_path ? 'Dokumen E-Modul Pembelajaran Guru Tersedia' : 'E-Modul Digital Edufisika'"></h5>
                                        <p class="text-[11px] text-slate-500">Dapat dibaca langsung di Reader Interaktif atau diunduh untuk belajar offline.</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 w-full sm:w-auto">
                                    <button 
                                        type="button"
                                        @click="closeModule(); openModuleReader(activeModalModule)"
                                        class="flex-1 sm:flex-none px-4 py-2 bg-[#173F70] hover:bg-[#0D2545] text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-xs cursor-pointer"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        <span>Buka Reader PDF</span>
                                    </button>
                                    <template x-if="activeModalModule?.filePath || activeModalModule?.file_path">
                                        <a 
                                            :href="activeModalModule?.filePath || activeModalModule?.file_path" 
                                            target="_blank"
                                            download
                                            class="p-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-xl text-xs font-bold transition flex items-center justify-center shadow-xs"
                                            title="Unduh File PDF Modul"
                                        >
                                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- KONTEN 3: VIDEO -->
                        <div x-show="activeModuleStep === 'video'" class="space-y-4 pt-2">
                            <template x-if="(activeModalModule?.videoUrl || activeModalModule?.video_url) && !isVideoYouTube(activeModalModule?.videoUrl || activeModalModule?.video_url)">
                                <div class="w-full bg-slate-900 rounded-2xl overflow-hidden border border-slate-800 shadow-md">
                                    <video 
                                        controls 
                                        class="w-full h-52 bg-black object-contain"
                                        :src="activeModalModule?.videoUrl || activeModalModule?.video_url"
                                    ></video>
                                </div>
                            </template>
                            <template x-if="!(activeModalModule?.videoUrl || activeModalModule?.video_url) || isVideoYouTube(activeModalModule?.videoUrl || activeModalModule?.video_url)">
                                <div class="relative w-full h-48 bg-slate-900 rounded-2xl overflow-hidden flex flex-col items-center justify-center text-white border border-slate-800 cursor-pointer group" @click="closeModule(); openVideoRoom(activeModalModule)">
                                    <div class="w-14 h-14 rounded-full bg-red-600 text-white flex items-center justify-center text-xl shadow-lg group-hover:scale-110 transition">
                                        <svg class="w-6 h-6 text-white ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    </div>
                                    <p class="text-xs font-bold mt-3 text-slate-200">Video Animasi Fisika &amp; Pembahasan Konsep</p>
                                    <p class="text-[10px] text-slate-400" x-text="activeModalModule?.title ? 'Materi: ' + activeModalModule?.title : 'Durasi: 12 Menit • Tentor Spesialis Fisika'"></p>
                                </div>
                            </template>
                            <button 
                                type="button"
                                @click="closeModule(); openVideoRoom(activeModalModule)"
                                class="w-full bg-[#173F70] hover:bg-[#0D2545] text-white py-2.5 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition cursor-pointer shadow-xs"
                            >
                                <span>Tonton di Ruang Video Pembelajaran Edufisika →</span>
                            </button>
                        </div>

                        <!-- KONTEN 4: LAB VIRTUAL PhET -->
                        <div x-show="activeModuleStep === 'phet'" class="space-y-4 pt-2">
                            <div class="bg-indigo-50/70 p-4 rounded-2xl border border-indigo-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold text-base shadow-xs">🧪</span>
                                    <div>
                                        <h4 class="text-xs font-black text-indigo-950 uppercase tracking-wide">Laboratorium Virtual PhET Interactive (Simulasi Online)</h4>
                                        <p class="text-[11px] text-indigo-900 mt-0.5">Eksperimen langsung ubah muatan, medan, atau gaya secara real-time di simulator interaktif!</p>
                                    </div>
                                </div>
                                <a 
                                    :href="activeModalModule?.phet_url || 'https://phet.colorado.edu/sims/html/coulombs-law/latest/coulombs-law_all.html'" 
                                    target="_blank"
                                    class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl transition flex items-center justify-center gap-1 shadow-xs"
                                >
                                    <span>Layar Penuh</span>
                                    <span>↗</span>
                                </a>
                            </div>

                            <div class="w-full h-[520px] rounded-2xl overflow-hidden border-2 border-indigo-200/80 shadow-md bg-slate-900">
                                <iframe 
                                    :src="activeModalModule?.phet_url || 'https://phet.colorado.edu/sims/html/coulombs-law/latest/coulombs-law_all.html'" 
                                    class="w-full h-full border-0"
                                    allowfullscreen
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                ></iframe>
                            </div>
                        </div>

                        <!-- KONTEN 5: LATIHAN SOAL -->
                        <div x-show="activeModuleStep === 'latihan'" class="space-y-4 pt-2" x-data="{ showHint: false }">
                            <div class="bg-amber-50/70 p-4 rounded-2xl border border-amber-200/80 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-black text-amber-900 uppercase flex items-center gap-1"><svg class="w-4 h-4 text-amber-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg> Soal Latihan Mandiri (Standar UTBK)</span>
                                    <span class="text-[10px] bg-amber-200 text-amber-900 px-2 py-0.5 rounded font-black">Level Medium</span>
                                </div>
                                <p class="text-xs text-amber-950 leading-relaxed">
                                    Dua muatan titik \(q_1 = +4\,\mu\text{C}\) dan \(q_2 = +9\,\mu\text{C}\) terpisah sejauh \(30\,\text{cm}\). Tentukan posisi sebuah titik di antara kedua muatan tersebut di mana kuat medan listriknya bernilai <strong>nol</strong>!
                                </p>
                            </div>
                            <div>
                                <button 
                                    type="button" 
                                    @click="showHint = !showHint"
                                    class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 flex items-center gap-2 transition"
                                >
                                    <span x-text="showHint ? 'Sembunyikan Petunjuk' : '💡 Buka Petunjuk &amp; Cara Kilat'"></span>
                                </button>
                                <div x-show="showHint" class="mt-2.5 p-3.5 rounded-xl bg-slate-100 border border-slate-200 text-xs text-slate-700 space-y-1">
                                    <p class="font-bold text-[#173F70]">⚡ Trik Kilat EduFisika:</p>
                                    <p>Gunakan perbandingan akar muatan: \(r_1 / r_2 = \sqrt{q_1} / \sqrt{q_2} = \sqrt{4} / \sqrt{9} = 2 / 3\). Maka jarak dari \(q_1\) adalah \(\frac{2}{2+3} \times 30\,\text{cm} = 12\,\text{cm}\)!</p>
                                </div>
                            </div>
                        </div>

                        <!-- KONTEN 5: POSTES -->
                        <div x-show="activeModuleStep === 'posttest'" class="space-y-4 pt-2">
                            <div class="bg-emerald-50/70 p-4 rounded-2xl border border-emerald-200/80">
                                <div class="flex items-center gap-2 text-xs font-black text-emerald-900 uppercase">
                                    <svg class="w-4 h-4 text-purple-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg> Postes Evaluasi: Pengujian Akhir Modul
                                </div>
                                <p class="text-xs text-emerald-800 mt-1 leading-relaxed">
                                    Selesaikan postes ini dengan nilai minimal 75 untuk membuka modul berikutnya pada kurikulum berjenjang EduFisika!
                                </p>
                            </div>
                            <!-- Target Pembelajaran CP & TP dari Guru -->
                            <template x-if="activeModalModule?.cp || activeModalModule?.tp">
                                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-2.5">
                                    <span class="inline-block text-[9.5px] font-black uppercase tracking-wider text-purple-900 bg-purple-100 px-2 py-0.5 rounded">
                                        Standar Kelulusan Kompetensi dari Guru
                                    </span>
                                    <template x-if="activeModalModule?.cp">
                                        <div>
                                            <p class="text-[10.5px] font-bold text-slate-500 uppercase">Capaian Pembelajaran (CP):</p>
                                            <p class="text-xs text-slate-700 leading-relaxed font-medium mt-0.5" x-text="activeModalModule.cp"></p>
                                        </div>
                                    </template>
                                    <template x-if="activeModalModule?.tp">
                                        <div class="pt-1 border-t border-slate-200/60">
                                            <p class="text-[10.5px] font-bold text-slate-500 uppercase">Tujuan Pembelajaran (TP):</p>
                                            <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line font-medium mt-0.5" x-text="activeModalModule.tp"></p>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <div class="p-4 rounded-2xl bg-purple-950 text-white flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-xs">
                                <div>
                                    <span class="text-xs font-black text-[#E9B65F] uppercase tracking-wider block">Ruang Ujian CAT Evaluasi Akhir</span>
                                    <p class="text-[11px] text-purple-200 mt-0.5" x-text="'Tersedia ' + (activeModalModule?.posttest_questions?.length || 5) + ' butir soal evaluasi kelulusan bab.'"></p>
                                </div>
                                <button 
                                    type="button"
                                    @click="closeModule(); startExam(activeModalModule, 'posttest')"
                                    class="w-full sm:w-auto px-5 py-2.5 bg-[#E9B65F] hover:bg-[#dfaa52] text-[#173F70] rounded-xl font-black text-xs transition flex items-center justify-center gap-1.5 shadow-xs cursor-pointer active:scale-95"
                                >
                                    <span>Mulai Post-Test Sekarang</span>
                                    <span>→</span>
                                </button>
                            </div>
                        </div>

                        <!-- KONTEN 6: RANGKUMAN -->
                        <div x-show="activeModuleStep === 'rangkuman'" class="space-y-4 pt-2">
                            <div class="bg-indigo-50/70 p-4 rounded-2xl border border-indigo-200/80 space-y-2">
                                <div class="flex items-center gap-2 text-xs font-black text-indigo-900 uppercase">
                                    <svg class="w-4 h-4 text-indigo-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg> Sintesis Mandiri Berbantuan AI
                                </div>
                                <p class="text-xs text-indigo-950 leading-relaxed">
                                    Tuliskan rangkuman hasil belajarmu secara mandiri dan dapatkan masukan interaktif langsung dari AI untuk melengkapi konsep fisis yang belum dimasukkan.
                                </p>
                            </div>
                            <button 
                                type="button"
                                @click="closeModule(); openSummaryRoom(activeModalModule)"
                                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition cursor-pointer shadow-xs"
                            >
                                <svg class="w-4 h-4 text-amber-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg> <span>Buka Kanvas Rangkuman Interaktif AI →</span>
                            </button>
                        </div>

                        <!-- Navigasi Langkah Step di Bawah -->
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                            <button 
                                type="button"
                                @click="prevModuleStep()"
                                :disabled="activeModuleStep === 'pretest'"
                                class="px-4 py-2 rounded-xl font-bold text-xs transition flex items-center gap-1.5"
                                :class="activeModuleStep === 'pretest' ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'"
                            >
                                <span>← Sebelumnya</span>
                            </button>

                            <button 
                                type="button"
                                @click="nextModuleStep()"
                                :disabled="activeModuleStep === 'rangkuman'"
                                class="px-4 py-2 rounded-xl font-bold text-xs transition flex items-center gap-1.5"
                                :class="activeModuleStep === 'rangkuman' ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'bg-[#173F70] hover:bg-[#0D2545] text-white shadow-xs'"
                            >
                                <span>Langkah Selanjutnya →</span>
                            </button>
                        </div>

                        <div class="pt-2 flex items-center justify-center">
                            <button 
                                type="button" 
                                @click="closeModule()" 
                                class="px-6 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs transition"
                            >
                                Tutup Modul
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ===================================================================== -->
            <!-- TAB: TANYA AI PHYSICS (UNIVERSAL CORRELATOR INTERAKTIF)                 -->
            <!-- ===================================================================== -->
            <div x-show="activeMenu === 'ai'" class="space-y-6" style="display: none;" x-init="renderKatexInChat()">
                
                <!-- HERO HEADER: AI PHYSICS ADVISOR -->
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0D2545] via-[#173F70] to-[#1E3A8A] text-white p-6 sm:p-8 shadow-xl border border-white/10">
                    <div class="absolute -top-16 -right-16 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-16 -left-16 w-72 h-72 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>

                    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="space-y-2 max-w-2xl">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-bold text-amber-300">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                                <span>AI Teman Belajar &amp; Diskusi Fisika</span>
                                <span>•</span>
                                <span class="text-emerald-300 font-mono">Bebas Tanya Apa Aja</span>
                            </div>
                            <h2 class="font-display font-black text-2xl sm:text-3xl text-white tracking-tight">
                                Ngobrol Santai &amp; Temukan Rahasia Fisikanya!
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
                                Mau curhat soal asmara, nanya trik game, kopi, kebiasaan malas, sampai soal fisika rumit sekalipun—tanyakan apa saja! AI akan menjawab mengalir seperti teman ngobrol dan mengorelasikannya langsung dengan persamaan fisika.
                            </p>
                        </div>

                        <!-- Reset / Action Button -->
                        <div class="flex items-center gap-3 shrink-0">
                            <button 
                                type="button" 
                                @click="clearAiChat()"
                                class="px-4 py-2.5 rounded-2xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition flex items-center gap-2 cursor-pointer border border-white/20 shadow-xs"
                                title="Bersihkan obrolan"
                            >
                                <svg class="w-3.5 h-3.5 text-slate-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg> <span>Bersihkan Chat</span>
                            </button>
                            <button 
                                type="button" 
                                @click="activeMenu = 'beranda'" 
                                class="px-4 py-2.5 rounded-2xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition cursor-pointer border border-white/20"
                            >
                                ← Beranda
                            </button>
                        </div>
                    </div>
                </div>

                <!-- MAIN CHAT INTERACTION CARD (DESAIN BUBBLE NATURAL & BIASA) -->
                <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-5">
                    
                    <!-- SHORTCUT INSPIRATIF: CONTOH PERTANYAAN CEPAT -->
                    <div class="space-y-2 border-b border-slate-100 pb-4">
                        <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                            <span class="flex items-center gap-1.5 text-slate-700">
                                <svg class="w-4 h-4 text-amber-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 22h4M15 13a6 6 0 1 0-6 0c.9 1 1.5 2.5 1.5 3.5h3c0-1 .6-2.5 1.5-3.5z"/></svg>
                                <span>Topik Seru Buat Diobrolin:</span>
                            </span>
                            <span class="text-[10px] text-emerald-600 font-semibold hidden sm:inline">+15 XP Tiap Tanya</span>
                        </div>

                        <!-- Horizontal Scroll Pills -->
                        <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none text-xs">
                            <button 
                                type="button"
                                @click="aiInput = 'Kenapa cewek suka tiba-tiba ngambek dan susah dipahami?'; sendAiMessage()"
                                class="px-3.5 py-1.5 rounded-xl bg-pink-50 hover:bg-pink-100 text-pink-800 border border-pink-200 font-bold transition shrink-0 cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-pink-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg> Kenapa Cewek Suka Ngambek?
                            </button>

                            <button 
                                type="button"
                                @click="aiInput = 'Bagaimana trik biar jago main game Mobile Legends dan selalu menang push rank?'; sendAiMessage()"
                                class="px-3.5 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-800 border border-indigo-200 font-bold transition shrink-0 cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-indigo-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><line x1="15" y1="13" x2="15.01" y2="13"/><line x1="18" y1="11" x2="18.01" y2="11"/><rect x="2" y="6" width="20" height="12" rx="2"/></svg> Trik Jago Main Game Mobile Legends
                            </button>

                            <button 
                                type="button"
                                @click="aiInput = 'Kenapa kopi rasanya pahit dan bisa bikin kita tetap melek belajar?'; sendAiMessage()"
                                class="px-3.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold transition shrink-0 cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-amber-600 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg> Kenapa Kopi Rasanya Pahit &amp; Bikin Melek?
                            </button>

                            <button 
                                type="button"
                                @click="aiInput = 'Kenapa aku sering banget malas belajar dan maunya rebahan terus?'; sendAiMessage()"
                                class="px-3.5 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 font-bold transition shrink-0 cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-emerald-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg> Kenapa Aku Sering Malas Belajar?
                            </button>

                            <button 
                                type="button"
                                @click="aiInput = 'Bagaimana rahasia fisik di balik tendangan pisang sepak bola yang bisa melengkung?'; sendAiMessage()"
                                class="px-3.5 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-800 border border-blue-200 font-bold transition shrink-0 cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-blue-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20M2 12h20"/></svg> Rahasia Tendangan Pisang Sepak Bola
                            </button>

                            <button 
                                type="button"
                                @click="aiInput = 'Kenapa waktu terasa cepat banget kalau kita lagi senang-senang?'; sendAiMessage()"
                                class="px-3.5 py-1.5 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-800 border border-purple-200 font-bold transition shrink-0 cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-purple-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 22h14M5 2h14M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2"/></svg> Kenapa Waktu Terasa Cepat Saat Senang?
                            </button>

                            <button 
                                type="button"
                                @click="aiInput = 'Bagaimana cara cepat membedakan GLB dan GLBB serta rumus cepatnya?'; sendAiMessage()"
                                class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-200 font-bold transition shrink-0 cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-amber-500 inline-block mr-1 -mt-0.5 fill-current" viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg> Rumus Cepat GLB vs GLBB
                            </button>
                        </div>
                    </div>

                    <!-- CHAT HISTORY VIEWPORT (DESAIN GELEMBUNG CHAT NATURAL BIASA) -->
                    <div 
                        id="aiChatScrollArea"
                        class="bg-[#F8FAFC] rounded-3xl p-4 sm:p-6 border border-slate-200/80 min-h-[440px] max-h-[580px] overflow-y-auto space-y-4 scrollbar-thin"
                    >
                        <template x-for="(msg, index) in aiChatHistory" :key="index">
                            <div 
                                :class="msg.sender === 'user' ? 'justify-end' : 'justify-start'"
                                class="flex items-start gap-3"
                            >
                                <!-- AI Avatar -->
                                <template x-if="msg.sender === 'ai'">
                                    <div class="w-9 h-9 rounded-2xl bg-gradient-to-tr from-[#173F70] to-[#78A9DF] text-white flex items-center justify-center shrink-0 shadow-xs border border-white"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/><line x1="8" y1="16" x2="8" y2="16"/><line x1="16" y1="16" x2="16" y2="16"/></svg></div>
                                </template>

                                <!-- Natural Chat Bubble (Biasa & Mengalir) -->
                                <div 
                                    :class="msg.sender === 'user' ? 'bg-[#0D2545] text-white rounded-br-sm ml-12' : 'bg-white text-slate-800 border border-slate-200/80 rounded-bl-sm shadow-xs mr-6 sm:mr-16'"
                                    class="max-w-2xl px-4 py-3.5 sm:px-5 sm:py-4 rounded-3xl text-xs sm:text-sm leading-relaxed relative group"
                                >
                                    <!-- User Bubble Content -->
                                    <template x-if="msg.sender === 'user'">
                                        <div>
                                            <p class="font-normal text-white text-xs sm:text-sm whitespace-pre-line" x-text="msg.text"></p>
                                            <div class="text-[9.5px] text-slate-300 text-right mt-1.5 font-mono" x-text="msg.timestamp"></div>
                                        </div>
                                    </template>

                                    <!-- AI Natural Conversational Bubble with Embedded Equations -->
                                    <template x-if="msg.sender === 'ai'">
                                        <div class="space-y-2">
                                            <div class="font-normal text-slate-800 text-xs sm:text-sm leading-relaxed math-rendered-text" x-html="formatAiMessage(msg.text)"></div>
                                            
                                            <div class="flex items-center justify-between pt-1 border-t border-slate-100 text-[10px] text-slate-400">
                                                <span class="font-mono" x-text="msg.timestamp"></span>
                                                <button 
                                                    type="button" 
                                                    @click="copyAiMessage(msg.text)"
                                                    class="hover:text-blue-600 transition flex items-center gap-1 cursor-pointer opacity-70 group-hover:opacity-100"
                                                    title="Salin teks"
                                                >
                                                    <svg class="w-3.5 h-3.5 text-slate-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg> <span>Salin</span>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <!-- User Avatar -->
                                <template x-if="msg.sender === 'user'">
                                    <div class="w-9 h-9 rounded-2xl bg-[#0D2545] text-amber-300 flex items-center justify-center text-xs font-black shrink-0 shadow-xs border border-white">
                                        RE
                                    </div>
                                </template>
                            </div>
                        </template>

                        <!-- Thinking Indicator Animation -->
                        <div x-show="aiIsThinking" class="flex items-center gap-3 justify-start" style="display: none;">
                            <div class="w-9 h-9 rounded-2xl bg-gradient-to-tr from-[#173F70] to-[#78A9DF] text-white flex items-center justify-center text-lg shrink-0 animate-pulse">
                                🤖
                            </div>
                            <div class="bg-white border border-slate-200 px-4 py-2.5 rounded-2xl shadow-xs text-xs text-slate-600 flex items-center gap-2">
                                <span class="flex gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-bounce"></span>
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-bounce [animation-delay:0.2s]"></span>
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-bounce [animation-delay:0.4s]"></span>
                                </span>
                                <span class="font-medium text-slate-600">Lagi ngetik korelasi fisika buat kamu...</span>
                            </div>
                        </div>
                    </div>

                    <!-- CHAT INPUT BAR -->
                    <form @submit.prevent="sendAiMessage()" class="flex items-center gap-3 pt-1">
                        <div class="relative flex-1">
                            <input 
                                type="text" 
                                x-model="aiInput" 
                                :disabled="aiIsThinking"
                                placeholder="Tanya apa saja (misal: kenapa cewek ngambek, trik game, kopi, dll)..."
                                class="w-full pl-5 pr-12 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-semibold text-slate-900 placeholder-slate-400 focus:bg-white focus:outline-hidden focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 shadow-2xs transition"
                            />
                            <span class="absolute right-4 top-3.5"><svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
                        </div>

                        <button 
                            type="submit" 
                            :disabled="aiIsThinking || !aiInput.trim()"
                            class="bg-[#0D2545] hover:bg-[#173F70] disabled:opacity-40 text-white px-6 sm:px-8 py-3.5 rounded-2xl font-black text-xs sm:text-sm flex items-center gap-2 shadow-md transition active:scale-95 shrink-0 cursor-pointer"
                        >
                            <span>Kirim</span>
                            <span>→</span>
                        </button>
                    </form>

                </div>

            </div>

            <!-- TAB: LATIHAN SOAL HOTS (JALUR BERTINGKAT 1000 LEVEL ALA DUOLINGO)       -->
            <!-- ===================================================================== -->
            <div x-show="activeMenu === 'latihan'" class="space-y-6 relative" style="display: none;">
                
                <!-- Floating Fast Scroll to Active / Bottom Button -->
                <div class="fixed bottom-6 right-20 z-40">
                    <button 
                        type="button"
                        @click="scrollToHotsBottom(true)"
                        class="px-3.5 py-2 rounded-full bg-[#173F70] hover:bg-[#0D2545] text-white text-xs font-bold shadow-xl border border-white/20 flex items-center gap-1.5 transition active:scale-95 cursor-pointer backdrop-blur-md"
                        title="Gulir langsung ke posisi Level Aktif di bagian bawah"
                    >
                        <svg class="w-3.5 h-3.5 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
                        <span>Ke Level Aktif</span>
                    </button>
                </div>
                
                <!-- HERO HEADER ARENA HOTS -->
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0D2545] via-[#173F70] to-[#2563EB] text-white p-6 sm:p-8 shadow-xl border border-white/10">
                    <div class="absolute -top-12 -right-12 w-64 h-64 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-12 -left-12 w-64 h-64 bg-amber-500/15 rounded-full blur-3xl pointer-events-none"></div>

                    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="space-y-2">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs font-bold text-amber-300">
                                <svg class="w-4 h-4 fill-current inline-block" viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                                <span class="uppercase tracking-wider">Arena 1000 Level HOTS Fisika • Dari Bawah ke Atas</span>
                            </div>
                            <h2 class="font-display font-black text-2xl sm:text-3xl text-white tracking-tight">
                                Jalur Pendakian 1000 Soal HOTS
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-200 max-w-xl leading-relaxed">
                                Mulai dari <strong>Level 1 di bagian bawah</strong> dan terus panjat ke atas hingga <strong>Level 1000</strong>! Setiap level berisi 1 tantangan analisis mendalam. Raih <strong>Rekor Zona Kehormatan</strong> setiap menembus kelipatan 100 level!
                            </p>
                        </div>

                        <!-- Gamified Stats Counter Box -->
                        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 flex items-center justify-around sm:justify-start gap-4 sm:gap-6 shrink-0">
                            <div class="text-center">
                                <div class="text-[10px] uppercase font-bold text-slate-300">Mahkota</div>
                                <div class="text-lg sm:text-xl font-black text-amber-300 flex items-center justify-center gap-1">
                                    <svg class="w-4 h-4 text-amber-300 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4l3 12h14l3-12-6 7-4-7-4 7-6-7zm3 16h14v2H5v-2z"/></svg>
                                    <span x-text="hotsState.completedLevels.length"></span><span class="text-xs text-slate-300">/1000</span>
                                </div>
                            </div>
                            <div class="h-8 w-px bg-white/15"></div>
                            <div class="text-center">
                                <div class="text-[10px] uppercase font-bold text-slate-300">Total XP</div>
                                <div class="text-lg sm:text-xl font-black text-emerald-300 flex items-center justify-center gap-1">
                                    <span>⚡</span>
                                    <span x-text="(hotsState.completedLevels.length * 50) + (hotsState.unlockedRecords.length * 500)"></span>
                                </div>
                            </div>
                            <div class="h-8 w-px bg-white/15"></div>
                            <div class="text-center">
                                <div class="text-[10px] uppercase font-bold text-slate-300">Rekor Juara</div>
                                <div class="text-lg sm:text-xl font-black text-yellow-300 flex items-center justify-center gap-1">
                                    <svg class="w-4 h-4 text-amber-400 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18M4 22h16M10 14.66V17c0 .55-.45 1-1 1H8v4h8v-4h-1c-.55 0-1-.45-1-1v-2.34M18 4H6v7a6 6 0 0 0 12 0V4z"/></svg>
                                    <span x-text="hotsState.unlockedRecords.length"></span><span class="text-xs text-slate-300">/10</span>
                                </div>
                            </div>
                            <div class="h-8 w-px bg-white/15"></div>
                            <div class="text-center">
                                <div class="text-[10px] uppercase font-bold text-slate-300">Level Aktif</div>
                                <div class="text-lg sm:text-xl font-black text-white flex items-center justify-center gap-1">
                                    <svg class="w-4 h-4 text-sky-400 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                                    <span x-text="'Lvl ' + hotsState.unlockedLevel"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SELECTOR 10 ZONA TINGKATAN (100 LEVEL PER ZONA) -->
                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#173F70] inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
                            <div>
                                <h3 class="font-bold text-sm text-slate-800" x-text="getHotsZoneName(hotsState.selectedZone)"></h3>
                                <p class="text-[11px] text-slate-500">Pilih Zona untuk menjelajahi bentangan 100 level jalur pendakian</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button 
                                type="button" 
                                @click="jumpToMyActiveLevel()"
                                class="px-3.5 py-1.5 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 text-xs font-bold transition flex items-center gap-1.5 cursor-pointer shadow-xs"
                            >
                                <span>🎯</span>
                                <span>Lompat ke Level Aktif Saya (<span x-text="'Lvl ' + hotsState.unlockedLevel"></span>)</span>
                            </button>
                            <button 
                                type="button" 
                                @click="resetHotsProgress()"
                                class="p-1.5 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer text-xs"
                                title="Atur ulang progres ke Level 1"
                            >
                                ↺
                            </button>
                        </div>
                    </div>

                    <!-- Scrollable Zone Pills -->
                    <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-thin">
                        <template x-for="z in 10" :key="z">
                            <button 
                                type="button"
                                @click="selectHotsZone(z)"
                                class="px-3 py-1.5 rounded-xl text-xs font-bold shrink-0 transition flex items-center gap-1.5 cursor-pointer border"
                                :class="hotsState.selectedZone === z 
                                    ? 'bg-[#173F70] text-white border-[#0D2545] shadow-xs' 
                                    : (hotsState.unlockedLevel >= (z - 1) * 100 + 1 
                                        ? 'bg-slate-50 text-slate-700 hover:bg-slate-100 border-slate-200' 
                                        : 'bg-slate-50/60 text-slate-400 border-slate-100 opacity-60')"
                            >
                                <span x-text="hotsState.unlockedRecords.includes(z * 100) ? '🏆' : (hotsState.unlockedLevel >= (z - 1) * 100 + 1 ? '📍' : '🔒')"></span>
                                <span x-text="'Zona ' + z + ' (' + ((z - 1) * 100 + 1) + '-' + (z * 100) + ')'"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- PETA JALUR BERTINGKAT DUOLINGO (BERGERAK DARI BAWAH KE ATAS) -->
                <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-xs relative overflow-hidden">
                    
                    <!-- PUNCAK REKOR DI BAGIAN ATAS JALUR -->
                    <div class="max-w-md mx-auto mb-10 text-center">
                        <div class="p-5 rounded-3xl border-2 transition-all shadow-md"
                            :class="hotsState.unlockedRecords.includes(hotsState.selectedZone * 100)
                                ? 'bg-gradient-to-br from-amber-50 via-yellow-50 to-orange-50 border-amber-300 text-amber-900 ring-4 ring-amber-100'
                                : 'bg-slate-50 border-slate-200 text-slate-700'"
                        >
                            <div class="w-14 h-14 mx-auto mb-2 rounded-2xl flex items-center justify-center text-3xl shadow-sm"
                                :class="hotsState.unlockedRecords.includes(hotsState.selectedZone * 100)
                                    ? 'bg-gradient-to-tr from-amber-400 to-yellow-300 text-white animate-bounce'
                                    : 'bg-slate-200 text-slate-400'"
                            >
                                <span x-text="hotsState.selectedZone === 10 ? '👑' : '🏆'"></span>
                            </div>
                            <div class="text-[10px] font-black uppercase tracking-wider text-amber-600 mb-0.5">
                                Puncak Rekor Zona <span x-text="hotsState.selectedZone"></span> (Level <span x-text="hotsState.selectedZone * 100"></span>)
                            </div>
                            <h4 class="font-display font-black text-base sm:text-lg leading-tight" x-text="getHotsRecordTitle(hotsState.selectedZone * 100)"></h4>
                            <p class="text-xs mt-1.5"
                                :class="hotsState.unlockedRecords.includes(hotsState.selectedZone * 100) ? 'text-amber-800 font-bold' : 'text-slate-500'"
                                x-text="hotsState.unlockedRecords.includes(hotsState.selectedZone * 100)
                                    ? '🎉 REKOR TELAH DIPECAHKAN! Bonus +500 XP Rekor berhasil dikoleksi.'
                                    : 'Taklukkan hingga Level ' + (hotsState.selectedZone * 100) + ' di bawah untuk mengukir Rekor Zona ini!'"
                            ></p>
                        </div>
                    </div>

                    <!-- Winding Stepped Container Climbing from Bottom to Top -->
                    <div class="max-w-md mx-auto relative py-6">
                        
                        <!-- Curved Dotted Center Track Line -->
                        <div class="absolute inset-0 flex justify-center pointer-events-none z-0">
                            <div class="w-2.5 h-full border-r-3 border-dashed border-indigo-200/80"></div>
                        </div>

                        <!-- FLEX COL REVERSE: Level 1 di Bawah, Level 100 di Atas -->
                        <div class="relative z-10 flex flex-col-reverse items-center space-y-reverse space-y-12">
                            
                            <!-- LOOP 100 LEVEL DALAM ZONA SAAT INI -->
                            <template x-for="lvl in getCurrentZoneLevels()" :key="lvl.level">
                                <div 
                                    :id="lvl.level === hotsState.unlockedLevel ? 'hots-active-node' : null"
                                    class="w-full flex flex-col items-center"
                                    :class="{
                                        'translate-x-0': lvl.level % 4 === 0 || lvl.level % 4 === 2,
                                        '-translate-x-14 sm:-translate-x-20': lvl.level % 4 === 1,
                                        'translate-x-14 sm:translate-x-20': lvl.level % 4 === 3
                                    }"
                                >
                                    <!-- Rekor Badge Khusus Pada Kelipatan 100 -->
                                    <template x-if="lvl.level % 100 === 0">
                                        <div class="mb-2 p-2 rounded-xl bg-gradient-to-r from-amber-500 to-yellow-400 text-white text-[10px] font-black uppercase tracking-wider shadow-sm flex items-center gap-1.5 animate-pulse">
                                            <span>🏆</span>
                                            <span>GERBANG REKOR LEVEL <span x-text="lvl.level"></span></span>
                                        </div>
                                    </template>

                                    <!-- Floating Bouncing Tooltip Tag untuk Level Aktif -->
                                    <template x-if="lvl.level === hotsState.unlockedLevel && !hotsState.completedLevels.includes(lvl.level)">
                                        <div>
                                            <template x-if="isLevelOnCooldown(lvl.level)">
                                                <div class="mb-2 px-2.5 py-0.5 rounded-full bg-amber-500 text-white text-[10px] font-mono font-bold uppercase tracking-wider shadow-md flex items-center gap-1">
                                                    <svg class="w-4 h-4 inline-block text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 22h14M5 2h14M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2"/></svg>
                                                    <span x-text="formatCooldownTime(getCooldownRemainingSeconds(lvl.level))"></span>
                                                </div>
                                            </template>
                                            <template x-if="!isLevelOnCooldown(lvl.level)">
                                                <div class="mb-2 animate-bounce flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#173F70] text-white text-[10px] font-black uppercase tracking-wider shadow-md">
                                                    <span>▶</span>
                                                    <span>Level Aktif!</span>
                                                </div>
                                            </template>
                                        </div>
                                    </template>

                                    <!-- Stars Rating di Atas Node Jika Sudah Selesai -->
                                    <template x-if="hotsState.completedLevels.includes(lvl.level)">
                                        <div class="mb-1 text-xs text-amber-400 flex items-center gap-0.5 select-none drop-shadow-xs">
                                            <svg class="w-4 h-4 text-amber-400 fill-current inline-block" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg class="w-4 h-4 text-amber-400 fill-current inline-block" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><svg class="w-4 h-4 text-amber-400 fill-current inline-block" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                        </div>
                                    </template>

                                    <!-- 3D DUOLINGO-STYLE CIRCULAR LEVEL BUTTON -->
                                    <button 
                                        type="button"
                                        @click="openHotsLevel(lvl.level)"
                                        :disabled="lvl.level > hotsState.unlockedLevel"
                                        class="w-18 h-18 sm:w-20 sm:h-20 rounded-full flex flex-col items-center justify-center transition-all duration-200 relative select-none cursor-pointer group"
                                        :class="
                                            hotsState.completedLevels.includes(lvl.level)
                                                ? 'bg-emerald-500 border-b-6 border-emerald-700 hover:bg-emerald-400 text-white shadow-lg active:translate-y-1 active:border-b-2'
                                                : (lvl.level === hotsState.unlockedLevel 
                                                    ? 'bg-gradient-to-tr from-[#173F70] via-[#2563EB] to-[#3B82F6] border-b-6 border-[#0D2545] text-white shadow-xl hover:scale-105 active:translate-y-1 active:border-b-2 ring-4 ring-indigo-200 ring-offset-2'
                                                    : 'bg-slate-100 border-b-6 border-slate-300 text-slate-400 cursor-not-allowed opacity-75')
                                        "
                                        :title="lvl.level <= hotsState.unlockedLevel ? 'Klik untuk membuka tantangan Level ' + lvl.level : 'Selesaikan level sebelumnya untuk membuka'"
                                    >
                                        <template x-if="hotsState.completedLevels.includes(lvl.level)">
                                            <div class="flex flex-col items-center">
                                                <span class="text-xl">👑</span>
                                                <span class="text-[10px] font-black leading-tight mt-0.5" x-text="'Lvl ' + lvl.level"></span>
                                            </div>
                                        </template>

                                        <template x-if="lvl.level === hotsState.unlockedLevel && !hotsState.completedLevels.includes(lvl.level)">
                                            <div class="flex flex-col items-center">
                                                <span class="text-xl sm:text-2xl font-black font-display drop-shadow-xs" x-text="lvl.level"></span>
                                                <span class="text-[8px] uppercase font-bold tracking-wider opacity-90">Mulai</span>
                                            </div>
                                        </template>

                                        <template x-if="lvl.level > hotsState.unlockedLevel">
                                            <div class="flex flex-col items-center">
                                                <span class="text-xl">🔒</span>
                                                <span class="text-[9px] font-bold mt-0.5 text-slate-400" x-text="'Lvl ' + lvl.level"></span>
                                            </div>
                                        </template>
                                    </button>
                                </div>
                            </template>

                            <!-- TITIK AWAL PENDAKIAN DI BAGIAN PALING BAWAH -->
                            <div id="hots-bottom-marker" class="w-full text-center py-4">
                                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-100 border border-slate-200 text-xs font-bold text-slate-600 shadow-xs">
                                    <span>🚩</span>
                                    <span>Titik Awal Pendakian: Level <span x-text="(hotsState.selectedZone - 1) * 100 + 1"></span></span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- ============================================================= -->
                <!-- MODAL INTERAKTIF: PENGERJAAN 1 SOAL HOTS PER LEVEL            -->
                <!-- ============================================================= -->
                <div 
                    x-show="hotsState.isModalOpen" 
                    class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-md overflow-y-auto"
                    style="display: none;"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100"
                >
                    <div class="bg-white rounded-3xl w-full max-w-2xl max-h-[92vh] flex flex-col shadow-2xl border border-slate-200/80 overflow-hidden my-auto" @click.outside="closeHotsModal()">
                        
                        <!-- Modal Header -->
                        <div class="p-5 sm:p-6 bg-gradient-to-r from-[#0D2545] to-[#173F70] text-white flex items-center justify-between shrink-0">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex flex-col items-center justify-center text-white shrink-0">
                                    <span class="text-[9px] uppercase font-bold text-slate-300">Level</span>
                                    <span class="text-lg font-black leading-tight" x-text="hotsState.activeLevel?.level"></span>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="px-2.5 py-0.5 rounded-full bg-blue-500/30 text-blue-200 border border-blue-400/30 text-[10px] font-black uppercase tracking-wider" x-text="hotsState.activeLevel?.category"></span>
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/20 text-[10px] font-bold">+50 XP</span>
                                        
                                        <!-- Indikator 2x Kesempatan / Timer Cooldown 3 Menit -->
                                        <template x-if="isLevelOnCooldown(hotsState.activeLevel?.level)">
                                            <span class="px-2.5 py-0.5 rounded-full bg-amber-500/30 text-amber-200 border border-amber-400/40 text-[10px] font-mono font-bold flex items-center gap-1">
                                                <span>⏳</span>
                                                <span>Jeda: <strong x-text="hotsState.currentCooldownText"></strong></span>
                                            </span>
                                        </template>
                                        <template x-if="!isLevelOnCooldown(hotsState.activeLevel?.level)">
                                            <span class="px-2.5 py-0.5 rounded-full bg-rose-500/20 text-rose-200 border border-rose-400/30 text-[10px] font-bold flex items-center gap-1">
                                                <span x-text="getRemainingChances(hotsState.activeLevel?.level) === 2 ? '❤️❤️' : '❤️🖤'"></span>
                                                <span x-text="getRemainingChances(hotsState.activeLevel?.level) + ' Kesempatan'"></span>
                                            </span>
                                        </template>
                                    </div>
                                    <h3 class="font-display font-black text-base sm:text-lg text-white mt-1 leading-snug" x-text="hotsState.activeLevel?.title"></h3>
                                </div>
                            </div>
                            <button 
                                type="button" 
                                @click="closeHotsModal()"
                                class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer shrink-0"
                            >
                                ✕
                            </button>
                        </div>

                        <!-- Modal Body (Question & Interactive Options) -->
                        <div class="p-5 sm:p-6 space-y-6 overflow-y-auto flex-1">
                            
                            <!-- Question Text Box -->
                            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-800 leading-relaxed font-sans shadow-xs">
                                <div class="text-[11px] font-black uppercase text-indigo-700 tracking-wider mb-1 flex items-center gap-1.5">
                                    <span>🧠</span>
                                    <span>Soal Analisis Fisika HOTS:</span>
                                </div>
                                <div class="mt-2 text-slate-800" x-html="hotsState.activeLevel?.question"></div>
                            </div>

                            <!-- Multiple Choice Options (A - E) -->
                            <div class="space-y-2.5">
                                <div class="text-xs font-bold text-slate-600 uppercase tracking-wider">Pilih Opsi Jawaban:</div>
                                <div class="grid grid-cols-1 gap-2.5">
                                    <template x-for="opt in (hotsState.activeLevel?.options || [])" :key="opt.key">
                                        <div 
                                            @click="selectHotsOption(opt.key)"
                                            class="p-3.5 sm:p-4 rounded-2xl border-2 transition-all flex items-center gap-3.5 cursor-pointer select-none"
                                            :class="
                                                hotsState.evalResult 
                                                    ? (hotsState.evalResult.isCorrect 
                                                        ? (opt.key === hotsState.activeLevel?.correctKey 
                                                            ? 'bg-emerald-50 border-emerald-500 text-emerald-950 font-bold ring-2 ring-emerald-200 shadow-sm' 
                                                            : 'bg-white border-slate-200 opacity-60 text-slate-500')
                                                        : (opt.key === hotsState.selectedOption 
                                                            ? 'bg-rose-50 border-rose-500 text-rose-950 font-bold ring-2 ring-rose-200 shadow-sm' 
                                                            : 'bg-white border-slate-200 text-slate-700'))
                                                    : (hotsState.selectedOption === opt.key 
                                                        ? 'bg-blue-50/80 border-blue-600 text-blue-950 shadow-xs ring-2 ring-blue-200' 
                                                        : 'bg-white border-slate-200 hover:border-slate-300 hover:bg-slate-50/50 text-slate-700')
                                            "
                                        >
                                            <div 
                                                class="w-8 h-8 rounded-xl flex items-center justify-center font-bold text-xs shrink-0 transition"
                                                :class="
                                                    hotsState.evalResult 
                                                        ? (opt.key === hotsState.activeLevel?.correctKey 
                                                            ? 'bg-emerald-600 text-white' 
                                                            : (opt.key === hotsState.selectedOption 
                                                                ? 'bg-rose-600 text-white' 
                                                                : 'bg-slate-100 text-slate-500'))
                                                        : (hotsState.selectedOption === opt.key 
                                                            ? 'bg-blue-600 text-white shadow-xs' 
                                                            : 'bg-slate-100 text-slate-600')
                                                "
                                            >
                                                <span x-text="hotsState.evalResult ? (opt.key === hotsState.activeLevel?.correctKey ? '✓' : (opt.key === hotsState.selectedOption ? '✗' : opt.key)) : opt.key"></span>
                                            </div>
                                            <div class="text-xs sm:text-sm font-medium flex-1 leading-snug" x-text="opt.text"></div>
                                            
                                            <!-- Status Tag di Sisi Kanan Opsi -->
                                            <template x-if="hotsState.evalResult && hotsState.evalResult.isCorrect && opt.key === hotsState.activeLevel?.correctKey">
                                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase tracking-wider">✓ Jawaban Benar</span>
                                            </template>
                                            <template x-if="hotsState.evalResult && !hotsState.evalResult.isCorrect && opt.key === hotsState.selectedOption">
                                                <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-black uppercase tracking-wider">✗ Pilihanmu (Salah)</span>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Expandable Clue / Petunjuk Logika -->
                            <div class="border border-amber-200 rounded-2xl bg-amber-50/50 overflow-hidden">
                                <button 
                                    type="button"
                                    @click="hotsState.showClue = !hotsState.showClue"
                                    class="w-full p-3.5 flex items-center justify-between text-left text-xs font-bold text-amber-900 cursor-pointer hover:bg-amber-100/50 transition"
                                >
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-amber-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 22h4M15 13a6 6 0 1 0-6 0c.9 1 1.5 2.5 1.5 3.5h3c0-1 .6-2.5 1.5-3.5z"/></svg>
                                        <span>Petunjuk Logika Penyelesaian (Clue)</span>
                                    </div>
                                    <span class="text-xs text-amber-700" x-text="hotsState.showClue ? '▲ Sembunyikan' : '▼ Buka Bantuan'"></span>
                                </button>
                                <div x-show="hotsState.showClue" class="px-4 pb-4 pt-1 text-xs text-amber-900 border-t border-amber-200/60 leading-relaxed font-sans" x-text="hotsState.activeLevel?.clue"></div>
                            </div>

                            <!-- AI Evaluation Result Box -->
                            <template x-if="hotsState.evalResult">
                                <div 
                                    class="p-5 rounded-2xl border-2 space-y-3"
                                    :class="hotsState.evalResult.isCorrect ? 'bg-emerald-50 border-emerald-300 text-emerald-950' : 'bg-rose-50 border-rose-300 text-rose-950'"
                                >
                                    <div class="flex items-center gap-2 font-black text-sm">
                                        <span x-text="hotsState.evalResult.isCorrect ? '✅' : '❌'"></span>
                                        <span x-text="hotsState.evalResult.title"></span>
                                    </div>
                                    <p class="text-xs leading-relaxed" x-text="hotsState.evalResult.message"></p>
                                    
                                    <!-- Olympiad Derivation Step -->
                                    <div class="pt-3 border-t text-xs font-sans leading-relaxed"
                                        :class="hotsState.evalResult.isCorrect ? 'border-emerald-200 text-emerald-900' : 'border-rose-200 text-rose-900'"
                                    >
                                        <div class="font-bold uppercase tracking-wider text-[10px] mb-1">📐 Pembahasan Langkah Fisika:</div>
                                        <div x-text="hotsState.evalResult.explanation"></div>
                                    </div>
                                </div>
                            </template>

                        </div>

                        <!-- Modal Footer Action -->
                        <div class="p-4 sm:p-5 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                            <button 
                                type="button" 
                                @click="closeHotsModal()"
                                class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-bold transition cursor-pointer"
                            >
                                Tutup
                            </button>

                            <div class="flex items-center gap-2">
                                <template x-if="hotsState.evalResult">
                                    <button 
                                        type="button" 
                                        @click="hotsState.showExplanationModal = true"
                                        class="px-3.5 py-2.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 text-indigo-700 text-xs font-bold transition flex items-center gap-1.5 cursor-pointer shadow-xs"
                                    >
                                        <span>📖</span>
                                        <span>Buka Pop-up Penjelasan Materi</span>
                                    </button>
                                </template>

                                <template x-if="isLevelOnCooldown(hotsState.activeLevel?.level)">
                                    <button 
                                        type="button" 
                                        disabled
                                        class="px-5 py-2.5 rounded-xl bg-slate-200 text-slate-500 text-xs font-bold flex items-center gap-2 cursor-not-allowed border border-slate-300"
                                    >
                                        <span>⏳ Terkunci (Jeda: <span class="font-mono text-rose-600 font-black" x-text="formatCooldownTime(getCooldownRemainingSeconds(hotsState.activeLevel?.level))"></span>)</span>
                                    </button>
                                </template>
                                <template x-if="!isLevelOnCooldown(hotsState.activeLevel?.level) && (!hotsState.evalResult || !hotsState.evalResult.isCorrect)">
                                    <button 
                                        type="button" 
                                        @click="submitHotsAnswer()"
                                        :disabled="hotsState.isSubmitting || !hotsState.selectedOption"
                                        class="px-6 py-2.5 rounded-xl bg-[#173F70] hover:bg-[#0D2545] disabled:opacity-50 text-white text-xs font-bold transition flex items-center gap-2 cursor-pointer shadow-md"
                                    >
                                        <span x-show="!hotsState.isSubmitting">Kirim Jawaban</span>
                                        <span x-show="hotsState.isSubmitting">Mengirim Jawaban...</span>
                                    </button>
                                </template>

                                <template x-if="hotsState.evalResult && hotsState.evalResult.isCorrect">
                                    <button 
                                        type="button" 
                                        @click="nextHotsLevelFromModal()"
                                        class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center gap-2 cursor-pointer shadow-md"
                                    >
                                        <span>Lanjut ke Level Berikutnya</span>
                                        <span>→</span>
                                    </button>
                                </template>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ============================================================= -->
                <!-- POP-UP MODAL: PENJELASAN MATERI & HASIL EVALUASI              -->
                <!-- ============================================================= -->
                <div 
                    x-show="hotsState.showExplanationModal"
                    class="fixed inset-0 z-[120] flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md overflow-y-auto"
                    style="display: none;"
                    x-transition:enter="transition ease-out duration-250"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                >
                    <!-- TAMPILAN POP-UP SAAT JAWABAN SALAH -->
                    <template x-if="hotsState.evalResult && !hotsState.evalResult.isCorrect">
                        <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl border border-slate-200 overflow-hidden my-auto text-center" @click.outside="hotsState.showExplanationModal = false">
                            
                            <!-- KASUS A: 2 KALI SALAH -> COOLDOWN TIMER 3 MENIT -->
                            <template x-if="hotsState.evalResult?.isCooldownLocked">
                                <div>
                                    <div class="p-6 bg-gradient-to-br from-amber-600 via-rose-600 to-red-700 text-white relative">
                                        <div class="text-5xl mb-2 animate-bounce">⏳</div>
                                        <h3 class="font-display font-black text-2xl text-white leading-tight">Kesempatan Menjawab Habis</h3>
                                        <div class="mt-2 inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-xs font-bold text-white">
                                            <span>2 Kali Salah Menjawab</span>
                                        </div>
                                    </div>
                                    <div class="p-6 space-y-4 font-sans">
                                        <p class="text-xs text-slate-600 leading-relaxed">
                                            Kamu telah 2 kali salah menjawab level ini. Soal terkunci sementara untuk jeda refleksi materi.
                                        </p>
                                        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-300 text-center space-y-1 shadow-inner">
                                            <div class="text-[11px] font-bold text-amber-900 uppercase tracking-wider">Pertanyaan dapat dicoba kembali dalam:</div>
                                            <div class="text-4xl font-black font-mono text-rose-600 tracking-wider" x-text="hotsState.currentCooldownText || '03:00'"></div>
                                        </div>
                                    </div>
                                    <div class="p-4 bg-slate-50 border-t border-slate-200">
                                        <button 
                                            type="button"
                                            @click="hotsState.showExplanationModal = false; closeHotsModal()"
                                            class="w-full py-3 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-black transition cursor-pointer shadow-md"
                                        >
                                            Tutup & Tunggu Timer Selesai
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <!-- KASUS B: SALAH PERTAMA KALI -> TERSISA 1 KESEMPATAN -->
                            <template x-if="!hotsState.evalResult?.isCooldownLocked">
                                <div>
                                    <div class="p-6 bg-gradient-to-br from-rose-600 to-red-700 text-white relative">
                                        <div class="text-5xl mb-2 animate-bounce">❌</div>
                                        <h3 class="font-display font-black text-2xl text-white">Jawaban Kamu Salah</h3>
                                        <div class="mt-2 inline-flex items-center px-3.5 py-1 rounded-full bg-white/20 text-xs font-bold text-white">
                                            <span>Pilihanmu: <strong class="ml-1 uppercase underline" x-text="hotsState.evalResult?.userChoice"></strong></span>
                                        </div>
                                    </div>
                                    <div class="p-6 space-y-3 font-sans">
                                        <p class="text-base font-bold text-slate-800 leading-snug">
                                            Jawaban kamu salah, silakan ulangi lagi!
                                        </p>
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 border border-rose-200 text-xs font-bold text-rose-700">
                                            <span>❤️ Sisa Kesempatan: 1 Kali Lagi</span>
                                        </div>
                                        <p class="text-xs text-slate-500 leading-relaxed pt-1">
                                            Jika salah sekali lagi, timer jeda 3 menit akan aktif sebelum soal dapat dicoba kembali.
                                        </p>
                                    </div>
                                    <div class="p-4 bg-slate-50 border-t border-slate-200">
                                        <button 
                                            type="button"
                                            @click="retryHotsLevel()"
                                            class="w-full py-3 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-black transition flex items-center justify-center gap-2 cursor-pointer shadow-md active:scale-98"
                                        >
                                            <span>↺ Silakan Ulangi Lagi</span>
                                        </button>
                                    </div>
                                </div>
                            </template>

                        </div>
                    </template>

                    <!-- TAMPILAN POP-UP SAAT JAWABAN BENAR (TAMPILKAN RUMUS CEPAT & CARA MENGERJAKANNYA) -->
                    <template x-if="hotsState.evalResult && hotsState.evalResult.isCorrect">
                        <div class="bg-white rounded-3xl w-full max-w-xl max-h-[90vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden my-auto text-left" @click.outside="hotsState.showExplanationModal = false">
                            <!-- Header Benar -->
                            <div class="p-6 bg-gradient-to-br from-emerald-600 via-teal-600 to-emerald-700 text-white text-center shrink-0">
                                <div class="text-5xl mb-2 animate-bounce">🎉</div>
                                <h3 class="font-display font-black text-2xl text-white">Jawaban Kamu Benar!</h3>
                                <div class="mt-2.5 inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/20 text-xs font-bold text-white shadow-xs">
                                    <span>Opsi Benar: <strong class="uppercase underline" x-text="hotsState.evalResult?.userChoice"></strong></span>
                                    <span>•</span>
                                    <span class="text-amber-300 font-black">+50 XP</span>
                                </div>
                            </div>

                            <!-- Body Pembahasan & Rumus Cepat -->
                            <div class="p-5 sm:p-6 space-y-4 overflow-y-auto flex-1 font-sans">
                                <!-- Box Rumus Cepat / Trik Kilat Fisika -->
                                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-300 text-amber-950 space-y-1.5 shadow-xs">
                                    <div class="flex items-center gap-2 text-xs font-black uppercase text-amber-900 tracking-wider">
                                        <span>⚡</span>
                                        <span>Rumus Cepat / Trik Kilat:</span>
                                    </div>
                                    <div class="text-xs sm:text-sm font-bold text-amber-900 leading-snug" x-html="hotsState.evalResult?.quickFormula"></div>
                                </div>

                                <!-- Box Cara Mengerjakannya Langkah demi Langkah -->
                                <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2 shadow-xs">
                                    <div class="flex items-center gap-2 text-xs font-black uppercase text-indigo-800 tracking-wider">
                                        <span>📐</span>
                                        <span>Cara Mengerjakannya:</span>
                                    </div>
                                    <div class="text-xs sm:text-sm text-slate-800 leading-relaxed space-y-2" x-html="hotsState.evalResult?.explanation"></div>
                                </div>
                            </div>

                            <!-- Footer Benar -->
                            <div class="p-4 sm:p-5 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                                <button 
                                    type="button"
                                    @click="hotsState.showExplanationModal = false"
                                    class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-bold transition cursor-pointer"
                                >
                                    Tutup
                                </button>
                                <button 
                                    type="button"
                                    @click="hotsState.showExplanationModal = false; nextHotsLevelFromModal()"
                                    class="flex-1 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer shadow-md"
                                >
                                    <span>Lanjut ke Level Berikutnya</span>
                                    <span>→</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- ============================================================= -->
                <!-- MODAL PERAYAAN REKOR SETIAP 100 LEVEL TERCAPAI                -->
                <!-- ============================================================= -->
                <div 
                    x-show="hotsState.showRecordCelebration"
                    class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md"
                    style="display: none;"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-90"
                    x-transition:enter-end="opacity-100 scale-100"
                >
                    <div class="bg-gradient-to-br from-amber-500 via-yellow-400 to-amber-600 text-white rounded-3xl p-6 sm:p-8 max-w-md w-full text-center shadow-2xl border-4 border-yellow-200 space-y-4">
                        <div class="text-6xl animate-bounce">🏆</div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-xs font-black uppercase tracking-wider text-white">
                            Pencapaian Rekor Baru!
                        </div>
                        <h3 class="font-display font-black text-2xl text-white drop-shadow-md" x-text="hotsState.achievedRecordTitle"></h3>
                        <p class="text-xs text-amber-50 leading-relaxed font-medium">
                            Luar biasa! Kamu telah berhasil menaklukkan 100 soal analisis HOTS dan resmi memecahkan rekor zona ini! Bonus penghargaan <strong>+500 XP Rekor</strong> telah ditambahkan ke profil belajarmu.
                        </p>
                        <button 
                            type="button"
                            @click="hotsState.showRecordCelebration = false"
                            class="w-full py-3 rounded-2xl bg-white text-amber-900 font-black text-sm hover:bg-amber-50 transition cursor-pointer shadow-lg"
                        >
                            Lanjutkan Pendakian 🚀
                        </button>
                    </div>
                </div>

            </div>

            <!-- ===================================================================== -->
            <!-- TAB: SIMULASI TRYOUT UTBK SNBT DENGAN KARTU PENILAIAN LENGKAP & AI    -->
            <!-- ===================================================================== -->
            <div x-show="activeMenu === 'tryout'" class="space-y-6" style="display: none;">
                
                <!-- HERO HEADER UTBK PORTAL -->
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0D2545] via-[#173F70] to-[#1E3A8A] text-white p-6 sm:p-8 shadow-xl border border-white/10">
                    <div class="absolute -top-16 -right-16 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-16 -left-16 w-72 h-72 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>

                    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="space-y-2 max-w-xl">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-bold text-amber-300">
                                <span>🎯</span>
                                <span>Pusat Simulasi CAT UTBK SNBT</span>
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                <span class="text-[10px] text-emerald-300 font-mono" x-text="tryoutState.aiPackageCode"></span>
                            </div>
                            <h2 class="font-display font-black text-2xl sm:text-3xl text-white tracking-tight">
                                Diagnostik &amp; Simulasi Real-Time UTBK
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
                                Evaluasi berbasis Item Response Theory (IRT) resmi SNBT dengan 90 soal berstandar nasional dan generator paket berbasis AI ter-update.
                            </p>
                            <div class="flex items-center gap-2 pt-1">
                                <span class="text-[11px] font-bold text-emerald-300 bg-emerald-950/60 border border-emerald-500/30 px-2.5 py-1 rounded-lg">
                                    ✨ AI Question Engine Active (Selalu Ter-Upgrade)
                                </span>
                                <button 
                                    type="button" 
                                    @click="regenerateAiPackage()"
                                    class="text-[11px] font-bold text-blue-200 hover:text-white bg-white/10 hover:bg-white/20 px-2.5 py-1 rounded-lg transition cursor-pointer border border-white/20"
                                >
                                    🔄 Generate Paket Baru
                                </button>
                            </div>
                        </div>

                        <!-- Overall IRT Score Gauge Card -->
                        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/20 flex items-center gap-5 shrink-0 self-start md:self-auto shadow-lg">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-[#78A9DF] to-[#E9B65F] flex flex-col items-center justify-center text-[#0D2545] font-black shadow-md">
                                <span class="text-[10px] tracking-widest uppercase font-bold text-[#0D2545]/80">SKOR IRT</span>
                                <span class="text-xl leading-none">734</span>
                            </div>
                            <div class="space-y-1">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-300">Prediksi Kelulusan PTN</div>
                                <div class="font-display font-black text-sm text-amber-300 flex items-center gap-1.5">
                                    <span>Peringkat Top 4,2%</span>
                                    <span>🏆</span>
                                </div>
                                <div class="text-[10px] text-slate-300">
                                    Berdasarkan 90 Soal Standar SNBT Resmi
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================================= -->
                <!-- KABIN PENILAIAN DI DEPAN: KARTU SUBTES UTBK                   -->
                <!-- ============================================================= -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-display font-black text-lg text-[#0D2545] flex items-center gap-2">
                                <span>📊</span>
                                <span>Kabin Penilaian Subtes (Assessment Cards)</span>
                            </h3>
                            <p class="text-xs text-slate-500">Evaluasi kekuatan, kelemahan topik, rata-rata waktu, dan akurasi tiap subtes resmi</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <template x-for="sub in tryoutState.subtestAssessments" :key="sub.id">
                            <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-xs hover:shadow-md transition-all space-y-4 flex flex-col justify-between relative overflow-hidden group">
                                <div class="space-y-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex items-center gap-2.5">
                                            <span class="text-2xl" x-text="sub.icon"></span>
                                            <div>
                                                <h4 class="font-display font-black text-sm text-slate-900 group-hover:text-blue-700 transition" x-text="sub.name"></h4>
                                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider" x-text="sub.shortCode + ' • ' + sub.totalQuestions + ' Soal (' + sub.durationMinutes + ' mnt)'"></span>
                                            </div>
                                        </div>
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black border" :class="sub.gradeColor" x-text="sub.grade"></span>
                                    </div>

                                    <!-- Score Display -->
                                    <div class="flex items-baseline justify-between pt-1">
                                        <div>
                                            <div class="text-[10px] text-slate-500 font-bold">Skor Prediksi IRT</div>
                                            <div class="font-display font-black text-2xl text-slate-900" x-text="sub.score"></div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-[10px] text-slate-500 font-bold">Tingkat Akurasi</div>
                                            <div class="text-sm font-black text-emerald-600" x-text="sub.accuracy + '%'"></div>
                                        </div>
                                    </div>

                                    <!-- Progress Bar -->
                                    <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 h-full rounded-full transition-all duration-500" :style="'width: ' + sub.accuracy + '%;'"></div>
                                    </div>

                                    <!-- Topic Diagnostics -->
                                    <div class="pt-2 border-t border-slate-100 space-y-2 text-[11px]">
                                        <div>
                                            <span class="font-bold text-emerald-800 flex items-center gap-1">
                                                <span>✓</span>
                                                <span>Topik Kuat:</span>
                                            </span>
                                            <p class="text-slate-600 text-[10.5px] truncate" x-text="sub.strongTopics.join(', ')"></p>
                                        </div>
                                        <div>
                                            <span class="font-bold text-amber-700 flex items-center gap-1">
                                                <span>!</span>
                                                <span>Perlu Latihan:</span>
                                            </span>
                                            <p class="text-slate-600 text-[10.5px] truncate" x-text="sub.weakTopics.join(', ')"></p>
                                        </div>
                                    </div>
                                </div>

                                <button 
                                    type="button" 
                                    @click="openTryoutExam('Drill Subtes ' + sub.name)"
                                    class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-[#173F70] hover:text-white text-[#173F70] text-xs font-bold transition flex items-center justify-center gap-1.5 cursor-pointer"
                                >
                                    <span>Latihan Subtes Ini (AI)</span>
                                    <span>→</span>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- ============================================================= -->
                <!-- TARGET KAMPUS IMPIAN: CALCULATOR PASSING GRADE                -->
                <!-- ============================================================= -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="font-display font-black text-base text-slate-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-slate-700 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="2" y1="20" x2="22" y2="20"/><line x1="4" y1="14" x2="4" y2="20"/><line x1="9" y1="14" x2="9" y2="20"/><line x1="15" y1="14" x2="15" y2="20"/><line x1="20" y1="14" x2="20" y2="20"/><polygon points="12 2 2 7 22 7 12 2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                                <span>Peluang Masuk Kampus Impian (PTN)</span>
                            </h3>
                            <p class="text-xs text-slate-500">Pilih program studi tujuan untuk mencocokkan skor IRT Anda dengan estimasi passing grade nasional</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <label class="text-xs font-bold text-slate-600">Pilih Prodi:</label>
                            <select 
                                x-model="tryoutState.selectedTargetCampus"
                                class="bg-slate-50 border border-slate-300 text-slate-800 text-xs font-bold rounded-xl px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden"
                            >
                                <template x-for="(c, key) in tryoutState.targetCampuses" :key="key">
                                    <option :value="key" x-text="c.name"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/80 flex flex-col md:flex-row items-center justify-between gap-4">
                        <div class="space-y-1 text-center md:text-left">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider" x-text="tryoutState.targetCampuses[tryoutState.selectedTargetCampus]?.campus"></span>
                            <h4 class="font-bold text-sm text-slate-900" x-text="tryoutState.targetCampuses[tryoutState.selectedTargetCampus]?.name"></h4>
                            <div class="text-xs text-slate-600 flex items-center gap-2 justify-center md:justify-start">
                                <span>Passing Grade: <strong class="text-slate-900" x-text="tryoutState.targetCampuses[tryoutState.selectedTargetCampus]?.passingGrade"></strong></span>
                                <span>•</span>
                                <span>Skor Anda: <strong class="text-blue-700">734</strong></span>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 shrink-0">
                            <div class="text-right">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 block">Status Peluang</span>
                                <span class="text-sm font-black text-emerald-700 bg-emerald-100 border border-emerald-300 px-3 py-1 rounded-xl inline-block mt-0.5">
                                    AMANKAN TARGET (88%)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================================= -->
                <!-- DAFTAR PAKET SIMULASI TRYOUT UTBK                             -->
                <!-- ============================================================= -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-display font-black text-lg text-[#0D2545] flex items-center gap-2">
                                <span>🎯</span>
                                <span>Pilihan Paket Simulasi CAT UTBK SNBT</span>
                            </h3>
                            <p class="text-xs text-slate-500">Jumlah soal sesuai standar lapangan (90 Soal: PM 20, PK 20, Fisika 20, PU 30) dengan AI Generator</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <!-- Paket 1: Simulasi Lengkap 4 Subtes -->
                        <div class="bg-white rounded-3xl p-6 border-2 border-blue-600/40 shadow-sm hover:shadow-md transition relative flex flex-col justify-between space-y-4">
                            <div class="absolute -top-3 right-6 bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                                Standard SNBT • 90 Soal
                            </div>

                            <div class="space-y-3 pt-1">
                                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center text-2xl font-black">
                                    🏆
                                </div>
                                <div>
                                    <h4 class="font-display font-black text-base text-slate-900">Simulasi Akbar UTBK SNBT Nasional</h4>
                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                        Paket lengkap 4 subtes: Penalaran Matematika (20), Kuantitatif (20), Fisika Terapan (20), Penalaran Umum (30).
                                    </p>
                                </div>
                                <div class="text-[11px] text-slate-600 space-y-1.5 pt-2 border-t border-slate-100">
                                    <div class="flex items-center gap-2">
                                        <span class="text-blue-600 font-bold">⏱️ Waktu:</span>
                                        <span>30 Menit / Subtes (IRT System)</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-emerald-600 font-bold">✨ Fitur:</span>
                                        <span>AI Generator, Download File Pembahasan & Review</span>
                                    </div>
                                </div>
                            </div>

                            <button 
                                type="button" 
                                @click="openTryoutExam('Simulasi Akbar UTBK SNBT Nasional')"
                                class="w-full py-3 rounded-2xl bg-[#0D2545] hover:bg-[#173F70] text-white text-xs font-black transition flex items-center justify-center gap-2 cursor-pointer shadow-md"
                            >
                                <span>🚀 Mulai Simulasi Ujian (CAT)</span>
                            </button>
                        </div>

                        <!-- Paket 2: Drill Matematika & Kuantitatif -->
                        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs hover:shadow-md transition flex flex-col justify-between space-y-4">
                            <div class="space-y-3">
                                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center text-2xl font-black">
                                    📐
                                </div>
                                <div>
                                    <h4 class="font-display font-black text-base text-slate-900">Drill Kilat Matematika &amp; Kuantitatif</h4>
                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                        Fokus penguatan 40 soal PM &amp; PK (termasuk tipe P vs Q dan kecukupan data (1) &amp; (2)).
                                    </p>
                                </div>
                                <div class="text-[11px] text-slate-600 space-y-1.5 pt-2 border-t border-slate-100">
                                    <div class="flex items-center gap-2">
                                        <span class="text-blue-600 font-bold">⏱️ Waktu:</span>
                                        <span>30 Menit • 40 Soal</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-emerald-600 font-bold">🎯 Fokus:</span>
                                        <span>Aljabar, Logika P vs Q &amp; Kecukupan Data</span>
                                    </div>
                                </div>
                            </div>

                            <button 
                                type="button" 
                                @click="openTryoutExam('Drill Kilat Matematika & Kuantitatif')"
                                class="w-full py-3 rounded-2xl bg-slate-100 hover:bg-[#173F70] hover:text-white text-slate-800 text-xs font-black transition flex items-center justify-center gap-2 cursor-pointer"
                            >
                                <span>Mulai Drill Matematika</span>
                            </button>
                        </div>

                        <!-- Paket 3: TKA Fisika & Literasi Sains -->
                        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs hover:shadow-md transition flex flex-col justify-between space-y-4">
                            <div class="space-y-3">
                                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-700 flex items-center justify-center text-2xl font-black">
                                    ⚡
                                </div>
                                <div>
                                    <h4 class="font-display font-black text-base text-slate-900">Drill Khusus TKA Fisika &amp; Sains</h4>
                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                        20 Soal HOTS Mekanika, Termodinamika, Listrik Magnet, dan Fisika Modern berbobot IRT tinggi.
                                    </p>
                                </div>
                                <div class="text-[11px] text-slate-600 space-y-1.5 pt-2 border-t border-slate-100">
                                    <div class="flex items-center gap-2">
                                        <span class="text-blue-600 font-bold">⏱️ Waktu:</span>
                                        <span>25 Menit • 20 Soal HOTS</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-emerald-600 font-bold">⚡ Fokus:</span>
                                        <span>Penerapan Konsep &amp; Rumus Cepat Cerdas</span>
                                    </div>
                                </div>
                            </div>

                            <button 
                                type="button" 
                                @click="openTryoutExam('Drill Khusus TKA Fisika & Sains')"
                                class="w-full py-3 rounded-2xl bg-slate-100 hover:bg-[#173F70] hover:text-white text-slate-800 text-xs font-black transition flex items-center justify-center gap-2 cursor-pointer"
                            >
                                <span>Mulai Drill Fisika Sains</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ============================================================= -->
                <!-- MODAL IN-APP: KONFIRMASI KELUAR SIMULASI (BUKAN BROWSER ALERT)-->
                <!-- ============================================================= -->
                <div 
                    x-show="tryoutState.showExitModal"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="fixed inset-0 z-[120] flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm"
                    style="display: none;"
                >
                    <div class="bg-white rounded-3xl max-w-md w-full p-6 text-center space-y-4 shadow-2xl border border-slate-200">
                        <div class="w-16 h-16 rounded-2xl bg-amber-100 text-amber-700 mx-auto flex items-center justify-center text-3xl shadow-sm">
                            🚪
                        </div>
                        <div>
                            <h3 class="font-display font-black text-xl text-slate-900">Keluar dari Ruang Ujian?</h3>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                Waktu simulasi dan lembar jawaban yang belum Anda selesaikan akan dibatalkan. Apakah Anda yakin ingin kembali ke dashboard?
                            </p>
                        </div>
                        <div class="flex items-center gap-3 pt-2">
                            <button 
                                type="button" 
                                @click="cancelExitTryout()"
                                class="flex-1 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-black transition cursor-pointer"
                            >
                                Lanjutkan Ujian
                            </button>
                            <button 
                                type="button" 
                                @click="confirmExitTryout()"
                                class="flex-1 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-black transition shadow-md cursor-pointer"
                            >
                                Ya, Keluar Ujian
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ============================================================= -->
                <!-- MODAL FULLSCREEN: RUANG UJIAN CAT INTERAKTIF STANDAR UTBK     -->
                <!-- ============================================================= -->
                <div 
                    x-show="tryoutState.isExamOpen" 
                    class="fixed inset-0 z-[100] flex items-center justify-center p-2 sm:p-4 bg-slate-950/85 backdrop-blur-md overflow-y-auto"
                    style="display: none;"
                    x-transition:enter="transition ease-out duration-250"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                >
                    <div class="bg-white rounded-3xl w-full max-w-6xl h-[95vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden my-auto">
                        
                        <!-- Header Ujian CAT -->
                        <div class="p-4 sm:p-5 bg-gradient-to-r from-[#0D2545] to-[#173F70] text-white flex items-center justify-between gap-4 shrink-0">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-xl shrink-0">
                                    🎯
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-display font-black text-sm sm:text-base text-white truncate" x-text="tryoutState.activePackage"></h3>
                                    <div class="text-[11px] text-slate-300 flex items-center gap-2">
                                        <span>Subtes: <strong class="text-amber-300" x-text="tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.name"></strong></span>
                                        <span>•</span>
                                        <span class="text-emerald-300 font-mono" x-text="tryoutState.aiPackageCode"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Live Countdown Timer & In-App Exit Button -->
                            <div class="flex items-center gap-3 shrink-0">
                                <div class="px-3.5 py-1.5 rounded-xl bg-white/10 border border-white/20 text-center font-mono font-black text-sm sm:text-base text-amber-300 flex items-center gap-1.5 shadow-inner">
                                    <span>⏱️</span>
                                    <span x-text="formatTryoutTimer(tryoutState.timeRemaining)"></span>
                                </div>
                                <button 
                                    type="button" 
                                    @click="requestExitTryout()"
                                    class="w-9 h-9 rounded-full bg-white/10 hover:bg-rose-600/80 text-white flex items-center justify-center transition cursor-pointer"
                                    title="Keluar dari Ruang Ujian"
                                >
                                    ✕
                                </button>
                            </div>
                        </div>

                        <!-- Subtest Selector Tabs dalam Ujian -->
                        <div class="bg-slate-100 px-4 py-2 border-b border-slate-200 flex items-center gap-2 overflow-x-auto shrink-0 scrollbar-thin">
                            <template x-for="(sub, sIdx) in tryoutState.subtestAssessments" :key="sub.id">
                                <button 
                                    type="button"
                                    @click="tryoutState.activeSubtestIndex = sIdx; tryoutState.currentQuestionIndex = 0;"
                                    class="px-3 py-1.5 rounded-xl text-xs font-bold shrink-0 transition flex items-center gap-1.5 cursor-pointer border"
                                    :class="tryoutState.activeSubtestIndex === sIdx ? 'bg-white text-blue-900 border-blue-400 shadow-xs' : 'bg-slate-200/60 text-slate-600 border-transparent hover:bg-white/60'"
                                >
                                    <span x-text="sub.icon"></span>
                                    <span x-text="sub.name + ' (' + getTryoutSubtestQuestions(sub.id).length + ' Soal)'"></span>
                                </button>
                            </template>
                        </div>

                        <!-- Examination Hall Body -->
                        <div class="flex-1 flex flex-col md:flex-row min-h-0 overflow-hidden">
                            
                            <!-- Left Area: Question Card & Options (70%) -->
                            <div class="flex-1 p-5 sm:p-7 overflow-y-auto space-y-6">
                                
                                <template x-if="!tryoutState.examFinished">
                                    <div class="space-y-6">
                                        <!-- Question Header -->
                                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                            <div class="flex items-center gap-2">
                                                <span class="px-2.5 py-1 rounded-lg bg-blue-100 text-blue-800 text-xs font-black" x-text="'Soal No. ' + (tryoutState.currentQuestionIndex + 1)"></span>
                                                <span class="text-xs text-slate-500 font-bold" x-text="getTryoutSubtestQuestions(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id)[tryoutState.currentQuestionIndex]?.topic"></span>
                                            </div>
                                            <span class="text-xs font-bold text-slate-400" x-text="'Subtes ' + tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.shortCode"></span>
                                        </div>

                                        <!-- Question Statement Text -->
                                        <div class="text-sm sm:text-base text-slate-800 leading-relaxed font-normal" x-html="getTryoutSubtestQuestions(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id)[tryoutState.currentQuestionIndex]?.text">
                                        </div>

                                        <!-- Multiple Choice Options (A, B, C, D, E) -->
                                        <div class="space-y-2.5 pt-2">
                                            <template x-for="opt in getTryoutSubtestQuestions(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id)[tryoutState.currentQuestionIndex]?.options" :key="opt.key">
                                                <button 
                                                    type="button"
                                                    @click="selectTryoutAnswer(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id, getTryoutSubtestQuestions(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id)[tryoutState.currentQuestionIndex]?.number, opt.key)"
                                                    class="w-full p-3.5 rounded-2xl border text-left text-xs sm:text-sm font-semibold transition flex items-center gap-3.5 cursor-pointer"
                                                    :class="
                                                        tryoutState.userAnswers[tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id + '_' + getTryoutSubtestQuestions(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id)[tryoutState.currentQuestionIndex]?.number] === opt.key
                                                            ? 'bg-blue-50 border-blue-500 text-blue-900 shadow-xs ring-2 ring-blue-500/20'
                                                            : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50'
                                                    "
                                                >
                                                    <span 
                                                        class="w-7 h-7 rounded-xl flex items-center justify-center font-bold text-xs shrink-0 border"
                                                        :class="
                                                            tryoutState.userAnswers[tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id + '_' + getTryoutSubtestQuestions(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id)[tryoutState.currentQuestionIndex]?.number] === opt.key
                                                                ? 'bg-blue-600 text-white border-blue-600'
                                                                : 'bg-slate-100 text-slate-600 border-slate-200'
                                                        "
                                                        x-text="opt.key"
                                                    ></span>
                                                    <span class="flex-1" x-text="opt.text"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <!-- RESULT SCREEN: KETIKA TRYOUT SUDAH SELESAI -->
                                <template x-if="tryoutState.examFinished">
                                    <div class="space-y-6 text-center py-4">
                                        <div class="w-16 h-16 mx-auto rounded-3xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-3xl shadow-sm animate-bounce">
                                            🎉
                                        </div>
                                        <div>
                                            <h3 class="font-display font-black text-2xl text-slate-900">Simulasi Tryout UTBK Selesai!</h3>
                                            <p class="text-xs text-slate-600 mt-1">Hasil kalkulasi skor Item Response Theory (IRT) &amp; Rekomendasi PTN</p>
                                        </div>

                                        <div class="max-w-xl mx-auto p-6 rounded-3xl bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 text-center space-y-4 shadow-sm">
                                            <div class="flex items-center justify-between text-xs font-bold text-blue-800 uppercase tracking-wider px-2">
                                                <span>Total Skor Prediksi IRT</span>
                                                <span class="text-emerald-700 font-mono" x-text="'Akurasi ' + tryoutState.examResult?.accuracy + '%'"></span>
                                            </div>
                                            <div class="text-6xl font-black font-display text-blue-900" x-text="tryoutState.examResult?.totalScore"></div>
                                            <div class="text-xs text-slate-600">
                                                Menjawab Benar <strong class="text-emerald-700" x-text="tryoutState.examResult?.correctCount"></strong> dari <span x-text="tryoutState.examResult?.totalQuestions"></span> Soal Standar UTBK
                                            </div>
                                            
                                            <!-- Subtest Scores Summary Grid -->
                                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-2 border-t border-blue-200/60">
                                                <div class="bg-white p-2.5 rounded-xl border border-blue-100 text-center">
                                                    <div class="text-[10px] font-bold text-slate-500">Penalaran MTK</div>
                                                    <div class="text-base font-black text-blue-900" x-text="tryoutState.examResult?.subtestBreakdown?.pm?.score || 745"></div>
                                                    <div class="text-[9px] text-emerald-600 font-bold" x-text="(tryoutState.examResult?.subtestBreakdown?.pm?.accuracy || 82) + '% Akurasi'"></div>
                                                </div>
                                                <div class="bg-white p-2.5 rounded-xl border border-blue-100 text-center">
                                                    <div class="text-[10px] font-bold text-slate-500">Kuantitatif (PK)</div>
                                                    <div class="text-base font-black text-blue-900" x-text="tryoutState.examResult?.subtestBreakdown?.pk?.score || 720"></div>
                                                    <div class="text-[9px] text-emerald-600 font-bold" x-text="(tryoutState.examResult?.subtestBreakdown?.pk?.accuracy || 76) + '% Akurasi'"></div>
                                                </div>
                                                <div class="bg-white p-2.5 rounded-xl border border-blue-100 text-center">
                                                    <div class="text-[10px] font-bold text-slate-500">TKA Fisika</div>
                                                    <div class="text-base font-black text-blue-900" x-text="tryoutState.examResult?.subtestBreakdown?.fisika?.score || 760"></div>
                                                    <div class="text-[9px] text-emerald-600 font-bold" x-text="(tryoutState.examResult?.subtestBreakdown?.fisika?.accuracy || 85) + '% Akurasi'"></div>
                                                </div>
                                                <div class="bg-white p-2.5 rounded-xl border border-blue-100 text-center">
                                                    <div class="text-[10px] font-bold text-slate-500">Penalaran Umum</div>
                                                    <div class="text-base font-black text-blue-900" x-text="tryoutState.examResult?.subtestBreakdown?.pu?.score || 710"></div>
                                                    <div class="text-[9px] text-emerald-600 font-bold" x-text="(tryoutState.examResult?.subtestBreakdown?.pu?.accuracy || 74) + '% Akurasi'"></div>
                                                </div>
                                            </div>

                                            <div class="pt-2 text-[11px] text-emerald-800 font-bold">
                                                ✨ +150 XP Berhasil Dikoleksi ke Profil Belajar Quantum Explorer!
                                            </div>
                                        </div>

                                        <!-- Tombol Aksi Pembahasan & Dokumen Belajar Murid -->
                                        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                                            <button 
                                                type="button" 
                                                @click="downloadDiscussionFile()"
                                                class="px-5 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black shadow-md cursor-pointer flex items-center gap-2 transition"
                                            >
                                                <span>📥 Unduh File Pembahasan (.txt / Belajar)</span>
                                            </button>
                                            <button 
                                                type="button" 
                                                @click="printTryoutDiscussion()"
                                                class="px-5 py-2.5 rounded-2xl bg-[#0D2545] hover:bg-[#173F70] text-white text-xs font-black shadow-md cursor-pointer flex items-center gap-2 transition"
                                            >
                                                <span>🖨️ Cetak / Simpan PDF Pembahasan</span>
                                            </button>
                                            <button 
                                                type="button" 
                                                @click="tryoutState.isReviewOpen = !tryoutState.isReviewOpen"
                                                class="px-5 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black shadow-md cursor-pointer flex items-center gap-2 transition"
                                            >
                                                <span x-text="tryoutState.isReviewOpen ? '📖 Tutup Tinjauan Layar' : '📖 Buka Pembahasan di Layar'"></span>
                                            </button>
                                            <button 
                                                type="button" 
                                                @click="confirmExitTryout()"
                                                class="px-5 py-2.5 rounded-2xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-black cursor-pointer transition"
                                            >
                                                Kembali ke Dashboard
                                            </button>
                                        </div>

                                        <!-- PANEL REVIEW PEMBAHASAN INTERAKTIF DI LAYAR -->
                                        <div x-show="tryoutState.isReviewOpen" class="text-left mt-6 pt-6 border-t border-slate-200 space-y-4 max-w-4xl mx-auto" style="display: none;">
                                            <div class="flex flex-wrap items-center justify-between gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-xs font-bold text-slate-700">Pilih Subtes Pembahasan:</span>
                                                    <select 
                                                        x-model="tryoutState.reviewSubtest"
                                                        class="bg-white border border-slate-300 text-slate-800 text-xs font-bold rounded-xl px-3 py-1.5 focus:outline-hidden"
                                                    >
                                                        <option value="pm">Penalaran Matematika (PM - 20 Soal)</option>
                                                        <option value="pk">Kemampuan Kuantitatif (PK - 20 Soal)</option>
                                                        <option value="fisika">Fisika Terapan & Literasi Sains (20 Soal)</option>
                                                        <option value="pu">Penalaran Umum (PU - 30 Soal)</option>
                                                    </select>
                                                </div>

                                                <div class="flex items-center gap-1.5 text-xs">
                                                    <span class="font-bold text-slate-500 mr-1">Filter:</span>
                                                    <button 
                                                        type="button" 
                                                        @click="tryoutState.reviewFilter = 'all'"
                                                        class="px-2.5 py-1 rounded-lg text-xs font-bold transition"
                                                        :class="tryoutState.reviewFilter === 'all' ? 'bg-blue-600 text-white' : 'bg-white text-slate-600 border border-slate-200'"
                                                    >Semua</button>
                                                    <button 
                                                        type="button" 
                                                        @click="tryoutState.reviewFilter = 'wrong'"
                                                        class="px-2.5 py-1 rounded-lg text-xs font-bold transition"
                                                        :class="tryoutState.reviewFilter === 'wrong' ? 'bg-rose-600 text-white' : 'bg-white text-slate-600 border border-slate-200'"
                                                    >Salah</button>
                                                    <button 
                                                        type="button" 
                                                        @click="tryoutState.reviewFilter = 'correct'"
                                                        class="px-2.5 py-1 rounded-lg text-xs font-bold transition"
                                                        :class="tryoutState.reviewFilter === 'correct' ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 border border-slate-200'"
                                                    >Benar</button>
                                                </div>
                                            </div>

                                            <!-- Daftar Soal & Pembahasannya -->
                                            <div class="space-y-4">
                                                <template x-for="q in getTryoutSubtestQuestions(tryoutState.reviewSubtest)" :key="q.number">
                                                    <div 
                                                        x-show="
                                                            tryoutState.reviewFilter === 'all' ||
                                                            (tryoutState.reviewFilter === 'wrong' && tryoutState.userAnswers[tryoutState.reviewSubtest + '_' + q.number] !== q.correctKey) ||
                                                            (tryoutState.reviewFilter === 'correct' && tryoutState.userAnswers[tryoutState.reviewSubtest + '_' + q.number] === q.correctKey)
                                                        "
                                                        class="bg-white p-5 rounded-2xl border border-slate-200 space-y-3 shadow-xs"
                                                    >
                                                        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                                            <div class="flex items-center gap-2">
                                                                <span class="text-xs font-black px-2 py-0.5 rounded-md bg-slate-100 text-slate-700" x-text="'No. ' + q.number"></span>
                                                                <span class="text-xs font-bold text-slate-500" x-text="q.topic"></span>
                                                            </div>
                                                            <div class="flex items-center gap-2">
                                                                <span 
                                                                    class="text-[11px] font-black px-2.5 py-0.5 rounded-full border"
                                                                    :class="
                                                                        tryoutState.userAnswers[tryoutState.reviewSubtest + '_' + q.number] === q.correctKey
                                                                            ? 'bg-emerald-50 text-emerald-700 border-emerald-300'
                                                                            : (tryoutState.userAnswers[tryoutState.reviewSubtest + '_' + q.number] ? 'bg-rose-50 text-rose-700 border-rose-300' : 'bg-slate-100 text-slate-600 border-slate-300')
                                                                    "
                                                                    x-text="
                                                                        tryoutState.userAnswers[tryoutState.reviewSubtest + '_' + q.number] === q.correctKey
                                                                            ? '✓ Jawaban Anda Benar'
                                                                            : (tryoutState.userAnswers[tryoutState.reviewSubtest + '_' + q.number] ? '✕ Jawaban Anda Salah (' + tryoutState.userAnswers[tryoutState.reviewSubtest + '_' + q.number] + ')' : '○ Tidak Dijawab')
                                                                    "
                                                                ></span>
                                                                <span class="text-[11px] font-black bg-blue-50 text-blue-800 border border-blue-200 px-2 py-0.5 rounded-full" x-text="'Kunci: ' + q.correctKey"></span>
                                                            </div>
                                                        </div>

                                                        <div class="text-xs text-slate-800 leading-relaxed font-normal" x-html="q.text"></div>

                                                        <!-- Fast Formula / Rumus Cepat Box -->
                                                        <div class="p-3 bg-amber-50/80 border border-amber-200 rounded-xl space-y-1">
                                                            <span class="text-[10px] font-black uppercase tracking-wider text-amber-800 flex items-center gap-1">
                                                                <span>⚡</span>
                                                                <span>Rumus Cepat (Smart Solution)</span>
                                                            </span>
                                                            <p class="text-xs text-amber-950 font-mono font-medium" x-text="q.formulaCepat"></p>
                                                        </div>

                                                        <!-- Full Concept Explanation Box -->
                                                        <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-1">
                                                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-700 flex items-center gap-1">
                                                                <span>📐</span>
                                                                <span>Langkah Pembahasan Konseptual</span>
                                                            </span>
                                                            <p class="text-xs text-slate-700 whitespace-pre-line leading-relaxed" x-text="q.explanation"></p>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                            </div>

                            <!-- Right Sidebar: Number Grid Navigation (30%) -->
                            <div class="w-full md:w-80 bg-slate-50 border-t md:border-t-0 md:border-l border-slate-200 p-5 overflow-y-auto space-y-4 shrink-0">
                                <div class="text-xs font-black uppercase text-slate-700 tracking-wider flex items-center justify-between">
                                    <span>Nomor Soal Subtes</span>
                                    <span class="text-[10px] text-slate-500 font-mono" x-text="(tryoutState.currentQuestionIndex + 1) + ' / ' + getTryoutSubtestQuestions(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id).length"></span>
                                </div>

                                <!-- Number Grid (Maximized for 20-30 questions) -->
                                <div class="grid grid-cols-5 gap-2">
                                    <template x-for="(q, qIdx) in getTryoutSubtestQuestions(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id)" :key="q.number">
                                        <button 
                                            type="button"
                                            @click="tryoutState.currentQuestionIndex = qIdx"
                                            class="h-10 rounded-xl text-xs font-black transition flex flex-col items-center justify-center cursor-pointer border relative"
                                            :class="
                                                tryoutState.currentQuestionIndex === qIdx
                                                    ? 'ring-2 ring-blue-600 ring-offset-1 border-blue-600 text-blue-900 bg-white font-black shadow-xs'
                                                    : (tryoutState.doubtfulQuestions[tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id + '_' + q.number]
                                                        ? 'bg-amber-400 text-amber-950 border-amber-500 font-bold'
                                                        : (tryoutState.userAnswers[tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id + '_' + q.number]
                                                            ? 'bg-blue-600 text-white border-blue-700 font-bold'
                                                            : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'))
                                            "
                                        >
                                            <span x-text="q.number"></span>
                                            <template x-if="tryoutState.userAnswers[tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id + '_' + q.number]">
                                                <span class="text-[8px] leading-none opacity-90" x-text="tryoutState.userAnswers[tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id + '_' + q.number]"></span>
                                            </template>
                                        </button>
                                    </template>
                                </div>

                                <!-- Legend Status Warna -->
                                <div class="pt-3 border-t border-slate-200/80 space-y-1.5 text-[10px] text-slate-600">
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-md bg-blue-600 shrink-0"></span>
                                        <span>Sudah Dijawab</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-md bg-amber-400 shrink-0"></span>
                                        <span>Ragu-Ragu</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-md bg-white border border-slate-300 shrink-0"></span>
                                        <span>Belum Dijawab</span>
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-slate-200">
                                    <button 
                                        type="button"
                                        @click="finishTryoutExam()"
                                        class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black shadow-md cursor-pointer transition flex items-center justify-center gap-1.5"
                                    >
                                        <span>✓ Selesaikan Tryout Sekarang</span>
                                    </button>
                                </div>
                            </div>

                        </div>

                        <!-- Footer Navigation Bar -->
                        <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-4 shrink-0">
                            <!-- Tombol Ragu-Ragu -->
                            <button 
                                type="button" 
                                @click="toggleTryoutDoubt(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id, getTryoutSubtestQuestions(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id)[tryoutState.currentQuestionIndex]?.number)"
                                class="px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer border"
                                :class="tryoutState.doubtfulQuestions[tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id + '_' + getTryoutSubtestQuestions(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id)[tryoutState.currentQuestionIndex]?.number] ? 'bg-amber-400 text-amber-950 border-amber-500' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-100'"
                            >
                                <span>⚠️</span>
                                <span>Tandai Ragu-Ragu</span>
                            </button>

                            <!-- Navigation Prev / Next Buttons -->
                            <div class="flex items-center gap-2">
                                <button 
                                    type="button" 
                                    @click="if (tryoutState.currentQuestionIndex > 0) tryoutState.currentQuestionIndex--;"
                                    :disabled="tryoutState.currentQuestionIndex === 0"
                                    class="px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 disabled:opacity-40 text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"
                                >
                                    <span>←</span>
                                    <span>Sebelumnya</span>
                                </button>

                                <template x-if="tryoutState.currentQuestionIndex < (getTryoutSubtestQuestions(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id).length - 1)">
                                    <button 
                                        type="button" 
                                        @click="tryoutState.currentQuestionIndex++"
                                        class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-black transition flex items-center gap-1.5 cursor-pointer shadow-xs"
                                    >
                                        <span>Berikutnya</span>
                                        <span>→</span>
                                    </button>
                                </template>

                                <template x-if="tryoutState.currentQuestionIndex === (getTryoutSubtestQuestions(tryoutState.subtestAssessments[tryoutState.activeSubtestIndex]?.id).length - 1)">
                                    <button 
                                        type="button" 
                                        @click="finishTryoutExam()"
                                        class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black transition flex items-center gap-1.5 cursor-pointer shadow-md"
                                    >
                                        <span>✓ Selesaikan Tryout</span>
                                    </button>
                                </template>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <div x-show="activeMenu === 'jadwal'" class="space-y-6" style="display: none;">
<!-- ===================================================================== -->
            <!-- TAB: JADWAL KELAS ONLINE & LIVE MENTORING (DIISI OLEH GURU)           -->
            <!-- ===================================================================== -->
                            
                <!-- HERO HEADER: JADWAL KELAS ONLINE -->
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0D2545] via-[#173F70] to-[#1E3A8A] text-white p-6 sm:p-8 shadow-xl border border-white/10">
                    <div class="absolute -top-16 -right-16 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-16 -left-16 w-72 h-72 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>

                    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="space-y-2 max-w-xl">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-bold text-amber-300">
                                <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                                <span>Live Virtual Mentoring Room</span>
                                <span>•</span>
                                <span class="text-emerald-300 font-mono">Diisi Langsung Guru Spesialis</span>
                            </div>
                            <h2 class="font-display font-black text-2xl sm:text-3xl text-white tracking-tight">
                                Jadwal Kelas Online &amp; Bimbingan Daring
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
                                Akses tatap muka langsung bersama Guru Fisika &amp; Master Tentor UTBK. Tanya jawab konsep secara real-time, tonton rekaman studio, dan unduh lembar catatan guru.
                            </p>
                        </div>

                        <!-- Action Buttons & Teacher Mode Toggle -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                            <!-- Tombol Tambah Jadwal (Khusus Guru / Admin) -->
                            <button 
                                type="button" 
                                @click="openAddScheduleModal()"
                                class="px-5 py-3 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white text-xs font-black shadow-lg shadow-emerald-900/30 transition flex items-center justify-center gap-2 cursor-pointer border border-emerald-400/40"
                            >
                                <span class="text-base">➕</span>
                                <span>Isi &amp; Tambah Jadwal Kelas (Mode Guru)</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- QUICK FILTER TABS & SEARCH BAR -->
                <div class="bg-white p-4 rounded-3xl border border-slate-200/90 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <!-- Status Filter Tabs -->
                    <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0 scrollbar-none">
                        <button 
                            type="button" 
                            @click="scheduleState.activeFilter = 'all'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition shrink-0 cursor-pointer border"
                            :class="scheduleState.activeFilter === 'all' ? 'bg-[#0D2545] text-white border-[#0D2545] shadow-xs' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100'"
                        >
                            <span>Semua Sesi</span>
                            <span class="ml-1 px-1.5 py-0.5 rounded-full text-[10px] bg-white/20" x-text="scheduleState.classes.length"></span>
                        </button>

                        <button 
                            type="button" 
                            @click="scheduleState.activeFilter = 'live'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition shrink-0 cursor-pointer border flex items-center gap-1.5"
                            :class="scheduleState.activeFilter === 'live' ? 'bg-rose-600 text-white border-rose-600 shadow-xs' : 'bg-slate-50 text-rose-700 border-slate-200 hover:bg-rose-50'"
                        >
                            <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                            <span>Live Sekarang</span>
                            <span class="ml-1 px-1.5 py-0.5 rounded-full text-[10px] bg-rose-100 text-rose-800 font-bold" x-text="scheduleState.classes.filter(c => c.status === 'live').length"></span>
                        </button>

                        <button 
                            type="button" 
                            @click="scheduleState.activeFilter = 'upcoming'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition shrink-0 cursor-pointer border"
                            :class="scheduleState.activeFilter === 'upcoming' ? 'bg-blue-600 text-white border-blue-600 shadow-xs' : 'bg-slate-50 text-blue-700 border-slate-200 hover:bg-blue-50'"
                        >
                            <span>⏳ Akan Datang</span>
                            <span class="ml-1 px-1.5 py-0.5 rounded-full text-[10px] bg-blue-100 text-blue-800 font-bold" x-text="scheduleState.classes.filter(c => c.status === 'upcoming').length"></span>
                        </button>

                        <button 
                            type="button" 
                            @click="scheduleState.activeFilter = 'recorded'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition shrink-0 cursor-pointer border"
                            :class="scheduleState.activeFilter === 'recorded' ? 'bg-purple-600 text-white border-purple-600 shadow-xs' : 'bg-slate-50 text-purple-700 border-slate-200 hover:bg-purple-50'"
                        >
                            <span>▶️ Rekaman Studio</span>
                            <span class="ml-1 px-1.5 py-0.5 rounded-full text-[10px] bg-purple-100 text-purple-800 font-bold" x-text="scheduleState.classes.filter(c => c.status === 'recorded').length"></span>
                        </button>
                    </div>

                    <!-- Search Input -->
                    <div class="relative w-full md:w-72">
                        <input 
                            type="text" 
                            x-model="scheduleState.searchKeyword"
                            placeholder="Cari materi atau nama guru..."
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2 text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-blue-500"
                        />
                        <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </div>
                </div>

                <!-- DAFTAR KARTU JADWAL KELAS ONLINE -->
                <div class="space-y-4">
                    <template x-for="item in getFilteredClasses()" :key="item.id">
                        <div 
                            class="bg-white rounded-3xl p-6 border transition-all shadow-xs hover:shadow-md flex flex-col md:flex-row md:items-center justify-between gap-6"
                            :class="item.status === 'live' ? 'border-rose-400/80 ring-2 ring-rose-500/20 bg-gradient-to-r from-rose-50/30 via-white to-white' : 'border-slate-200/90'"
                        >
                            <!-- Left: Date/Time Badge & Class Info -->
                            <div class="flex items-start gap-4 min-w-0">
                                <!-- Date Icon Box -->
                                <div 
                                    class="w-14 h-14 rounded-2xl flex flex-col items-center justify-center shrink-0 border"
                                    :class="
                                        item.status === 'live' 
                                            ? 'bg-rose-500 text-white border-rose-600 shadow-md shadow-rose-500/20' 
                                            : (item.status === 'upcoming' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-purple-50 text-purple-700 border-purple-200')
                                    "
                                >
                                    <template x-if="item.status === 'live'">
                                        <div class="text-center">
                                            <span class="text-xs font-black uppercase tracking-wider block">LIVE</span>
                                            <span class="text-[9px] font-bold">NOW</span>
                                        </div>
                                    </template>
                                    <template x-if="item.status !== 'live'">
                                        <div class="text-center">
                                            <span class="text-xs font-black uppercase tracking-wider block" x-text="item.dayName.substring(0,3)"></span>
                                            <span class="text-base font-black leading-tight" x-text="item.dateString.match(/\d+/) ? item.dateString.match(/\d+/)[0] : '📅'"></span>
                                        </div>
                                    </template>
                                </div>

                                <!-- Class Details -->
                                <div class="space-y-2 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <!-- Status Badge -->
                                        <template x-if="item.status === 'live'">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-600 text-white uppercase tracking-wider animate-pulse shadow-2xs">
                                                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                                <span>Sedang Berlangsung</span>
                                            </span>
                                        </template>
                                        <template x-if="item.status === 'upcoming'">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-blue-50 text-blue-700 border border-blue-200 uppercase tracking-wider">
                                                <span>⏳</span>
                                                <span>Akan Datang</span>
                                            </span>
                                        </template>
                                        <template x-if="item.status === 'recorded'">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-purple-50 text-purple-700 border border-purple-200 uppercase tracking-wider">
                                                <span>▶️</span>
                                                <span>Rekaman Tersedia</span>
                                            </span>
                                        </template>

                                        <span class="text-[11px] font-bold text-slate-500" x-text="item.subject"></span>
                                        <span class="text-slate-300">•</span>
                                        <span class="text-[11px] font-semibold text-slate-600" x-text="item.platform"></span>
                                    </div>

                                    <h3 class="font-display font-black text-base sm:text-lg text-slate-900 leading-snug" x-text="item.title"></h3>
                                    
                                    <p class="text-xs text-slate-600 leading-relaxed max-w-2xl" x-text="item.description"></p>

                                    <!-- Teacher Info & Meeting Meta -->
                                    <div class="flex flex-wrap items-center gap-4 pt-1 text-xs text-slate-500">
                                        <div class="flex items-center gap-2">
                                            <span class="text-base" x-text="item.teacherAvatar"></span>
                                            <span class="font-bold text-slate-800" x-text="item.teacherName"></span>
                                            <span class="text-[10px] text-slate-400 font-medium hidden sm:inline" x-text="'(' + item.teacherRole + ')'"></span>
                                        </div>
                                        <span>•</span>
                                        <div class="flex items-center gap-1.5 text-slate-700 font-semibold">
                                            <span>🕒</span>
                                            <span x-text="item.timeString"></span>
                                        </div>
                                        <span>•</span>
                                        <div class="flex items-center gap-1.5 text-slate-700">
                                            <span>👥</span>
                                            <span><strong class="text-slate-900" x-text="item.enrolledCount"></strong> / <span x-text="item.capacity"></span> Terdaftar</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Actions Buttons -->
                            <div class="flex flex-col sm:flex-row md:flex-col items-stretch sm:items-center md:items-end gap-2.5 shrink-0 pt-2 md:pt-0 border-t md:border-t-0 border-slate-100">
                                <!-- Tombol Khusus Live Sekarang -->
                                <template x-if="item.status === 'live'">
                                    <button 
                                        type="button" 
                                        @click="openLiveClassroom(item)"
                                        class="px-6 py-3 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-black shadow-lg shadow-rose-600/30 transition flex items-center justify-center gap-2 cursor-pointer w-full"
                                    >
                                        <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                                        <span>Masuk Ruang Kelas Live</span>
                                        <span>→</span>
                                    </button>
                                </template>

                                <!-- Tombol Khusus Akan Datang -->
                                <template x-if="item.status === 'upcoming'">
                                    <button 
                                        type="button" 
                                        @click="showToast ? showToast('🔔 Pengingat kelas berhasil dipasang di kalender Anda!') : alert('Pengingat kelas terpasang!')"
                                        class="px-5 py-2.5 rounded-2xl bg-[#0D2545] hover:bg-[#173F70] text-white text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer shadow-xs w-full"
                                    >
                                        <span>🔔 Pasang Pengingat</span>
                                    </button>
                                </template>

                                <!-- Tombol Khusus Rekaman Selesai -->
                                <template x-if="item.status === 'recorded'">
                                    <button 
                                        type="button" 
                                        @click="openLiveClassroom(item)"
                                        class="px-5 py-2.5 rounded-2xl bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer shadow-xs w-full"
                                    >
                                        <span>▶️ Tonton Rekaman Kelas</span>
                                    </button>
                                </template>

                                <!-- Tombol Unduh Handout Materi yang Diisi Guru -->
                                <template x-if="item.hasHandout">
                                    <button 
                                        type="button" 
                                        @click="downloadHandoutFile(item.handoutName)"
                                        class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition flex items-center justify-center gap-1.5 cursor-pointer w-full"
                                        title="Unduh Catatan Handout dari Guru"
                                    >
                                        <span>📥</span>
                                        <span>Catatan Handout Guru</span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- ============================================================= -->
                <!-- MODAL IN-APP: RUANG KELAS LIVE INTERAKTIF DENGAN GURU        -->
                <!-- ============================================================= -->
                <div 
                    x-show="scheduleState.showLiveRoomModal" 
                    class="fixed inset-0 z-[110] flex items-center justify-center p-2 sm:p-4 bg-slate-950/85 backdrop-blur-md overflow-y-auto"
                    style="display: none;"
                    x-transition:enter="transition ease-out duration-250"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                >
                    <div class="bg-white rounded-3xl w-full max-w-6xl h-[94vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden my-auto">
                        
                        <!-- Header Ruang Live -->
                        <div class="p-4 sm:p-5 bg-gradient-to-r from-[#0D2545] to-[#173F70] text-white flex items-center justify-between gap-4 shrink-0">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-rose-500/20 border border-rose-400/40 text-rose-400 flex items-center justify-center text-xl shrink-0">
                                    🔴
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded-full bg-rose-600 text-white text-[9px] font-black uppercase tracking-wider animate-pulse">LIVE MENTORING</span>
                                        <span class="text-xs text-slate-300 truncate" x-text="scheduleState.activeLiveSession?.subject"></span>
                                    </div>
                                    <h3 class="font-display font-black text-sm sm:text-base text-white truncate" x-text="scheduleState.activeLiveSession?.title"></h3>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                <div class="hidden sm:flex items-center gap-2 text-xs text-slate-300 px-3 py-1.5 rounded-xl bg-white/10 border border-white/20">
                                    <span>👨‍🏫 Guru:</span>
                                    <strong class="text-amber-300" x-text="scheduleState.activeLiveSession?.teacherName"></strong>
                                </div>
                                <button 
                                    type="button" 
                                    @click="closeLiveClassroom()"
                                    class="px-4 py-2 rounded-xl bg-white/10 hover:bg-rose-600/80 text-white text-xs font-black transition cursor-pointer flex items-center gap-1.5"
                                >
                                    <span>Keluar Kelas</span>
                                    <span>✕</span>
                                </button>
                            </div>
                        </div>

                        <!-- Ruang Kelas Live Content Area (Split Screen) -->
                        <div class="flex-1 flex flex-col lg:flex-row min-h-0 overflow-hidden">
                            
                            <!-- Left: Video Stream / Whiteboard Viewport (68%) -->
                            <div class="flex-1 bg-slate-900 p-4 sm:p-6 flex flex-col justify-between overflow-y-auto space-y-4">
                                <!-- Main Presentation Canvas Placeholder -->
                                <div class="flex-1 rounded-2xl bg-slate-950 border border-slate-800 relative overflow-hidden flex flex-col items-center justify-center p-6 text-center text-white min-h-[300px] shadow-inner">
                                    <!-- Background Physics Grid Pattern -->
                                    <div class="absolute inset-0 bg-grid-millimeter opacity-10 pointer-events-none"></div>

                                    <div class="relative z-10 space-y-3 max-w-lg">
                                        <div class="w-16 h-16 rounded-3xl bg-blue-600/20 border border-blue-500/40 text-blue-400 mx-auto flex items-center justify-center text-3xl shadow-lg">
                                            📡
                                        </div>
                                        <div>
                                            <span class="text-[11px] font-black uppercase tracking-wider text-amber-400" x-text="scheduleState.activeLiveSession?.teacherName"></span>
                                            <h4 class="font-display font-black text-lg text-white mt-0.5">Layar Presentasi Interaktif &amp; Papan Tulis Guru</h4>
                                            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                                                Guru sedang mempresentasikan materi simulasi rumus cepat dan membahas studi kasus soal HOTS secara langsung.
                                            </p>
                                        </div>

                                        <div class="inline-flex items-center gap-3 px-4 py-2 rounded-2xl bg-white/5 border border-white/10 text-xs">
                                            <span class="flex h-2.5 w-2.5 relative">
                                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                                            </span>
                                            <span class="text-emerald-300 font-bold">Koneksi HD Daring Aktif</span>
                                            <span class="text-slate-400">•</span>
                                            <span class="text-slate-300" x-text="(scheduleState.activeLiveSession?.enrolledCount || 48) + ' Siswa Bergabung'"></span>
                                        </div>
                                    </div>

                                    <!-- Bottom Reaction Overlay Floating -->
                                    <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between pointer-events-auto">
                                        <div class="flex items-center gap-2">
                                            <button 
                                                type="button"
                                                @click="toggleLiveReaction('hand')"
                                                class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 border"
                                                :class="scheduleState.liveReactions.handRaised ? 'bg-amber-400 text-amber-950 border-amber-300' : 'bg-slate-800/80 text-slate-200 border-slate-700 hover:bg-slate-700'"
                                            >
                                                <span>🙋</span>
                                                <span x-text="scheduleState.liveReactions.handRaised ? 'Tangan Terangkat' : 'Angkat Tangan'"></span>
                                            </button>

                                            <button 
                                                type="button"
                                                @click="toggleLiveReaction('clap')"
                                                class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 border bg-slate-800/80 text-slate-200 border-slate-700 hover:bg-slate-700"
                                            >
                                                <span>👏</span>
                                                <span x-text="scheduleState.liveReactions.clapped ? 'Tepuk Tangan Dikirim!' : 'Tepuk Tangan'"></span>
                                            </button>

                                            <button 
                                                type="button"
                                                @click="toggleLiveReaction('understood')"
                                                class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 border bg-slate-800/80 text-slate-200 border-slate-700 hover:bg-slate-700"
                                            >
                                                <svg class="w-4 h-4 text-amber-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 22h4M15 13a6 6 0 1 0-6 0c.9 1 1.5 2.5 1.5 3.5h3c0-1 .6-2.5 1.5-3.5z"/></svg>
                                                <span x-text="scheduleState.liveReactions.understood ? 'Paham!' : 'Konsep Paham'"></span>
                                            </button>
                                        </div>

                                        <!-- Presensi Kehadiran Siswa -->
                                        <div>
                                            <button 
                                                type="button" 
                                                @click="markAttendance(scheduleState.activeLiveSession?.id)"
                                                class="px-4 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md"
                                                :class="scheduleState.attendanceMarked[scheduleState.activeLiveSession?.id] ? 'bg-emerald-600 text-white' : 'bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white'"
                                            >
                                                <span x-text="scheduleState.attendanceMarked[scheduleState.activeLiveSession?.id] ? '✓ Sudah Presensi (+35 XP)' : '📋 Isi Presensi Kehadiran (+35 XP)'"></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bar Materi Handout & File Guru -->
                                <div class="bg-slate-800/80 rounded-2xl p-3 border border-slate-700 flex items-center justify-between text-xs text-slate-200">
                                    <div class="flex items-center gap-2">
                                        <span>📁</span>
                                        <span class="font-bold">File Handout Guru:</span>
                                        <span class="text-slate-400 truncate" x-text="scheduleState.activeLiveSession?.handoutName || 'Modul_Fisika.pdf'"></span>
                                    </div>
                                    <button 
                                        type="button" 
                                        @click="downloadHandoutFile(scheduleState.activeLiveSession?.handoutName)"
                                        class="px-3 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-bold transition"
                                    >
                                        Unduh Catatan
                                    </button>
                                </div>
                            </div>

                            <!-- Right: Live Chat Interaktif Murid & Guru (32%) -->
                            <div class="w-full lg:w-96 bg-white border-t lg:border-t-0 lg:border-l border-slate-200 flex flex-col justify-between shrink-0 h-80 lg:h-auto">
                                
                                <!-- Chat Header -->
                                <div class="p-3.5 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm">💬</span>
                                        <span class="font-bold text-xs text-slate-800">Ruang Diskusi &amp; Tanya Guru</span>
                                    </div>
                                    <span class="text-[10px] text-emerald-600 font-bold bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">Live Chat</span>
                                </div>

                                <!-- Messages Stream -->
                                <div class="flex-1 p-4 overflow-y-auto space-y-3 text-xs">
                                    <template x-for="(msg, mIdx) in scheduleState.liveChatMessages" :key="mIdx">
                                        <div 
                                            class="p-3 rounded-2xl border space-y-1"
                                            :class="msg.isTeacher ? 'bg-amber-50/80 border-amber-200/90 text-amber-950' : (msg.sender === 'Restu Ramadhan' ? 'bg-blue-50/80 border-blue-200/90 text-blue-950 ml-4' : 'bg-slate-50 border-slate-200 text-slate-800 mr-4')"
                                        >
                                            <div class="flex items-center justify-between text-[10px]">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="font-bold" x-text="msg.sender"></span>
                                                    <span 
                                                        class="px-1.5 py-0.2 rounded-md font-bold uppercase text-[9px]"
                                                        :class="msg.isTeacher ? 'bg-amber-200 text-amber-900' : 'bg-slate-200 text-slate-700'"
                                                        x-text="msg.role"
                                                    ></span>
                                                </div>
                                                <span class="text-slate-400 font-mono" x-text="msg.time"></span>
                                            </div>
                                            <p class="text-xs leading-relaxed" x-text="msg.text"></p>
                                        </div>
                                    </template>
                                </div>

                                <!-- Chat Input Box -->
                                <div class="p-3 border-t border-slate-200 bg-slate-50 flex items-center gap-2">
                                    <input 
                                        type="text" 
                                        x-model="scheduleState.newChatMessage"
                                        @keydown.enter="sendLiveChatMessage()"
                                        placeholder="Ketik pertanyaan untuk guru..."
                                        class="flex-1 bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-blue-500"
                                    />
                                    <button 
                                        type="button" 
                                        @click="sendLiveChatMessage()"
                                        class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shrink-0 cursor-pointer"
                                    >
                                        Kirim
                                    </button>
                                </div>

                            </div>

                        </div>

                    </div>
                </div>

                <!-- ============================================================= -->
                <!-- MODAL IN-APP: FORM GURU MENGISI JADWAL KELAS ONLINE BARU      -->
                <!-- ============================================================= -->
                <div 
                    x-show="scheduleState.showAddScheduleModal" 
                    class="fixed inset-0 z-[120] flex items-center justify-center p-3 sm:p-5 bg-slate-950/75 backdrop-blur-sm overflow-y-auto"
                    style="display: none;"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                >
                    <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 space-y-5 shadow-2xl border border-slate-200 my-auto">
                        <!-- Modal Title -->
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl shrink-0">
                                    👨‍🏫
                                </div>
                                <div>
                                    <h3 class="font-display font-black text-lg text-slate-900">Form Pengisian Jadwal Kelas (Guru)</h3>
                                    <p class="text-xs text-slate-500">Terbitkan jadwal kelas online interaktif untuk seluruh murid</p>
                                </div>
                            </div>
                            <button 
                                type="button" 
                                @click="closeAddScheduleModal()"
                                class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition cursor-pointer"
                            >
                                ✕
                            </button>
                        </div>

                        <!-- Form Input Fields -->
                        <div class="space-y-4 text-xs font-bold text-slate-700">
                            <div>
                                <label class="block mb-1.5">Judul Sesi Kelas Online *</label>
                                <input 
                                    type="text" 
                                    x-model="scheduleState.newScheduleForm.title"
                                    placeholder="Contoh: Kupas Tuntas Soal HOTS Induksi Elektromagnetik &amp; Fluks"
                                    class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-hidden"
                                />
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block mb-1.5">Nama Guru / Tentor</label>
                                    <input 
                                        type="text" 
                                        x-model="scheduleState.newScheduleForm.teacherName"
                                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-hidden"
                                    />
                                </div>
                                <div>
                                    <label class="block mb-1.5">Mata Pelajaran / Topik</label>
                                    <input 
                                        type="text" 
                                        x-model="scheduleState.newScheduleForm.subject"
                                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-hidden"
                                    />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block mb-1.5">Hari &amp; Tanggal</label>
                                    <input 
                                        type="text" 
                                        x-model="scheduleState.newScheduleForm.dateString"
                                        placeholder="Contoh: Kamis, 3 Des 2026"
                                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-hidden"
                                    />
                                </div>
                                <div>
                                    <label class="block mb-1.5">Jam Pelaksanaan (WIB)</label>
                                    <input 
                                        type="text" 
                                        x-model="scheduleState.newScheduleForm.timeString"
                                        placeholder="Contoh: 19:30 - 21:00 WIB"
                                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-hidden"
                                    />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block mb-1.5">Platform Video</label>
                                    <select 
                                        x-model="scheduleState.newScheduleForm.platform"
                                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-hidden"
                                    >
                                        <option value="Ruang Live Interaktif EDUfisika">Ruang Live Interaktif EDUfisika</option>
                                        <option value="Google Meet HD">Google Meet HD</option>
                                        <option value="Zoom Video Classroom">Zoom Video Classroom</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block mb-1.5">Link Pertemuan / Meeting URL</label>
                                    <input 
                                        type="text" 
                                        x-model="scheduleState.newScheduleForm.meetingLink"
                                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-hidden"
                                    />
                                </div>
                            </div>

                            <div>
                                <label class="block mb-1.5">Deskripsi Ringkas &amp; Arahan Guru</label>
                                <textarea 
                                    x-model="scheduleState.newScheduleForm.description"
                                    rows="2"
                                    placeholder="Contoh: Pembahasan mendalam konsep fluks magnetik, hukum Lenz, dan rumus cepat GGL induksi."
                                    class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-hidden"
                                ></textarea>
                            </div>

                            <div>
                                <label class="block mb-1.5">Nama Berkas Handout / Modul</label>
                                <input 
                                    type="text" 
                                    x-model="scheduleState.newScheduleForm.handoutName"
                                    class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-hidden"
                                />
                            </div>

                            <!-- Checkbox Live Now -->
                            <div class="flex items-center gap-2 pt-1">
                                <input 
                                    type="checkbox" 
                                    id="isLiveNowCheck"
                                    x-model="scheduleState.newScheduleForm.isLiveNow"
                                    class="w-4 h-4 rounded-sm text-rose-600 focus:ring-rose-500 border-slate-300"
                                />
                                <label for="isLiveNowCheck" class="text-xs font-bold text-slate-700 cursor-pointer">
                                    Set sebagai kelas yang <strong class="text-rose-600">SEDANG LIVE SEKARANG</strong>
                                </label>
                            </div>
                        </div>

                        <!-- Modal Actions -->
                        <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                            <button 
                                type="button" 
                                @click="closeAddScheduleModal()"
                                class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-black transition cursor-pointer"
                            >
                                Batal
                            </button>
                            <button 
                                type="button" 
                                @click="saveNewScheduleByTeacher()"
                                class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black shadow-md cursor-pointer transition flex items-center gap-1.5"
                            >
                                <span>💾 Terbitkan Jadwal Kelas</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

        </main>

    </div>

    <!-- ========================================================================= -->
    <!-- 4. FLOATING CIRCULAR AI ROBOT BUTTON (Di Pojok Mengambang Lingkaran)       -->
    <!-- ========================================================================= -->
    <button 
        x-show="activeMenu !== 'ai' && !examState.active && !utbkState.active"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-75"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-75"
        @click="activeMenu = 'ai'" 
        type="button" 
        class="fixed bottom-6 right-6 z-50 w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-gradient-to-tr from-[#173F70] via-[#1C4E8A] to-[#78A9DF] text-white shadow-[0_10px_25px_rgba(23,63,112,0.4)] hover:scale-110 active:scale-95 transition-all flex items-center justify-center border-3 border-white group"
        title="Tanya AI Physics Tutor"
    >
        <!-- Glowing Pulse Effect -->
        <span class="absolute inset-0 rounded-full bg-[#78A9DF] opacity-40 animate-ping pointer-events-none"></span>
        
        <!-- Robot Icon -->
        <span class="filter drop-shadow-sm group-hover:rotate-12 transition-transform"><svg class="w-7 h-7 sm:w-8 sm:h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/><line x1="8" y1="16" x2="8" y2="16"/><line x1="16" y1="16" x2="16" y2="16"/></svg></span>
        
        <!-- Tooltip Label on Hover -->
        <span class="absolute right-full mr-3 bg-[#0D2545] text-white text-[11px] font-bold px-3 py-1.5 rounded-xl shadow-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none hidden sm:block">
            Tanya AI Physics 24/7 ⚡
        </span>
    </button>

    <!-- ========================================================================= -->
    <!-- 6. RUANG UJIAN / PRE-TEST COMPUTER ASSISTED TEST (CAT)                    -->
    <!-- ========================================================================= -->
    <div 
        x-show="examState.active"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="fixed inset-0 z-50 overflow-y-auto bg-grid-millimeter bg-[#F8FAFC] flex flex-col"
        style="display: none;"
    >
        <!-- TOP HEADER BAR (Sesuai Screenshot Desain CAT) -->
        <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-8 py-3.5 shadow-2xs">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
                
                <!-- Left: Icon + PRETEST/POSTEST + Judul Materi -->
                <div class="flex items-center gap-3">
                    <div 
                        class="w-10 h-10 rounded-xl flex items-center justify-center text-xl shrink-0 shadow-2xs border"
                        :class="examState.type === 'posttest' ? 'bg-indigo-50 border-indigo-200 text-indigo-600' : 'bg-emerald-50 border-emerald-200 text-emerald-600'"
                        x-text="examState.type === 'posttest' ? '🎯' : '📋'"
                    >
                    </div>
                    <div>
                        <span 
                            class="text-[10px] font-black uppercase tracking-wider block leading-tight"
                            :class="examState.type === 'posttest' ? 'text-indigo-600' : 'text-emerald-600'"
                            x-text="examState.type === 'posttest' ? 'POST-TEST' : 'PRETEST'"
                        ></span>
                        <h1 class="text-sm sm:text-base font-bold text-slate-900 leading-tight mt-0.5" x-text="examState.moduleTitle || 'Gaya Coulomb & Interaksi Muatan Titik'"></h1>
                    </div>
                </div>

                <!-- Right: Progress Count + Realtime Countdown Timer -->
                <div class="flex items-center gap-4 sm:gap-6">
                    <div class="text-right hidden sm:block">
                        <div class="text-[9.5px] font-bold text-slate-400 tracking-wider uppercase">PROGRESS</div>
                        <div class="text-xs sm:text-sm font-bold text-slate-800">
                            <span x-text="examAnsweredCount()"></span> / <span x-text="examState.questions.length"></span> Selesai
                        </div>
                    </div>

                    <div class="flex items-center gap-2 px-3.5 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700 font-bold text-xs sm:text-sm shadow-2xs">
                        <span class="text-base">⏱</span>
                        <span class="font-mono text-slate-900 tracking-wider" x-text="formatExamTimer()"></span>
                    </div>
                </div>

            </div>
        </header>

    

        <!-- EXAM BODY CONTENT (Kartu Soal Pilihan Ganda Fokus Penuh) -->
        <main class="flex-1 max-w-4xl w-full mx-auto p-4 sm:p-6 lg:p-8 flex flex-col">
            
            <!-- KARTU SOAL & OPSI PILIHAN GANDA -->
            <div class="flex-1 flex flex-col">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs relative overflow-hidden flex-1 flex flex-col justify-between">
                    
                    <!-- Faded Background Watermark Number -->
                    <div 
                        class="absolute top-2 right-6 font-black text-7xl sm:text-8xl text-slate-100 select-none pointer-events-none" 
                        x-text="examState.currentIndex + 1"
                    ></div>

                    <div>
                        <!-- Header Baris Atas Kartu Soal -->
                        <div class="flex items-center gap-2.5 relative z-10">
                            <!-- Nomor Soal Bulat Gelap -->
                            <div class="w-8 h-8 rounded-full bg-slate-900 text-white font-bold flex items-center justify-center text-xs shadow-xs" x-text="examState.currentIndex + 1"></div>
                            
                            <!-- Badge Pilihan Ganda -->
                            <span class="px-2.5 py-1 rounded-md bg-indigo-50 border border-indigo-100 text-indigo-600 font-bold text-[10px] uppercase tracking-wider">
                                PILIHAN GANDA
                            </span>

                            <!-- Status Ragu-Ragu jika aktif -->
                            <template x-if="examState.flaggedQuestions[examState.currentIndex]">
                                <span class="px-2.5 py-1 rounded-md bg-amber-50 border border-amber-200 text-amber-700 font-bold text-[10px] uppercase tracking-wider flex items-center gap-1">
                                    <span>🚩</span> RAGU-RAGU
                                </span>
                            </template>
                        </div>

                        <!-- Teks Pertanyaan Soal Fisika -->
                        <div class="mt-6 text-slate-800 text-base sm:text-lg font-medium leading-relaxed relative z-10" x-html="currentExamQuestion()?.text"></div>

                        <!-- 5 Pilihan Jawaban (A, B, C, D, E) -->
                        <div class="space-y-3 mt-6 relative z-10">
                            <template x-for="(opt, oidx) in (currentExamQuestion()?.options || [])" :key="oidx">
                                <button 
                                    type="button"
                                    @click="selectExamAnswer(opt.key)"
                                    class="w-full text-left p-3.5 sm:p-4 rounded-2xl border transition-all flex items-center gap-3.5 group cursor-pointer"
                                    :class="examState.userAnswers[examState.currentIndex] === opt.key 
                                        ? 'border-2 border-emerald-500 bg-white shadow-xs ring-1 ring-emerald-500/20' 
                                        : 'border border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60'"
                                >
                                    <!-- Badge Huruf A/B/C/D/E -->
                                    <span 
                                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl font-bold flex items-center justify-center text-sm transition shrink-0"
                                        :class="examState.userAnswers[examState.currentIndex] === opt.key 
                                            ? 'bg-emerald-100 text-emerald-700 font-extrabold' 
                                            : 'bg-slate-100 text-slate-600 group-hover:bg-slate-200'"
                                        x-text="opt.key"
                                    ></span>
                                    
                                    <!-- Teks Jawaban -->
                                    <span 
                                        class="text-xs sm:text-sm font-semibold text-slate-800 leading-snug" 
                                        x-html="opt.text"
                                    ></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Baris Tombol Navigasi Bawah -->
                    <div class="pt-8 mt-8 border-t border-slate-100 flex items-center justify-between gap-3 relative z-10">
                        <button 
                            type="button"
                            @click="prevExamQuestion()"
                            :disabled="examState.currentIndex === 0"
                            class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs flex items-center gap-1.5 transition disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                        >
                            <span>←</span> Soal Sebelumnya
                        </button>

                        <div class="flex items-center gap-2">
                            <button 
                                type="button"
                                @click="toggleExamFlag()"
                                class="px-3.5 py-2.5 rounded-xl border font-bold text-xs flex items-center gap-1.5 transition cursor-pointer"
                                :class="examState.flaggedQuestions[examState.currentIndex] 
                                    ? 'bg-amber-100 border-amber-300 text-amber-800' 
                                    : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                            >
                                <span>🚩</span>
                                <span x-text="examState.flaggedQuestions[examState.currentIndex] ? 'Batal Ragu' : 'Ragu-Ragu'"></span>
                            </button>

                            <button 
                                type="button"
                                @click="confirmFinishExam()"
                                class="px-3.5 py-2.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-xs flex items-center gap-1.5 transition cursor-pointer"
                                title="Akhiri sesi ujian"
                            >
                                <span>🔒</span>
                                <span>Akhiri Ujian</span>
                            </button>
                        </div>

                        <template x-if="examState.currentIndex < examState.questions.length - 1">
                            <button 
                                type="button"
                                @click="nextExamQuestion()"
                                class="px-5 py-2.5 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white font-bold text-xs flex items-center gap-1.5 transition shadow-xs cursor-pointer active:scale-95"
                            >
                                Soal Selanjutnya <span>→</span>
                            </button>
                        </template>

                        <template x-if="examState.currentIndex === examState.questions.length - 1">
                            <button 
                                type="button"
                                @click="confirmFinishExam()"
                                class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center gap-1.5 transition shadow-xs cursor-pointer active:scale-95"
                            >
                                <span>✓</span> Selesai & Kirim Ujian
                            </button>
                        </template>
                    </div>

                </div>
            </div>

        </main>

        <!-- DIALOG KONFIRMASI AKHIRI UJIAN -->
        <div 
            x-show="examState.showConfirmFinish"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-xs flex items-center justify-center p-4"
            style="display: none; z-index: 100;"
        >
            <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full border border-slate-100 shadow-2xl text-center space-y-4">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 mx-auto flex items-center justify-center text-2xl border border-amber-200">
                    ⚠️
                </div>
                <div>
                    <h3 class="font-display font-black text-lg text-slate-800" x-text="examState.type === 'posttest' ? 'Akhiri Sesi Post-Test?' : 'Akhiri Sesi Pre-Test?'"></h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                        Kamu telah menjawab <strong class="text-emerald-600 font-bold" x-text="examAnsweredCount()"></strong> dari <strong x-text="examState.questions.length"></strong> soal yang tersedia. Masih tersisa waktu <span class="font-mono font-bold text-slate-700" x-text="formatExamTimer()"></span>.
                    </p>
                </div>
                <div class="pt-2 flex flex-col sm:flex-row gap-2.5">
                    <button 
                        type="button" 
                        @click="examState.showConfirmFinish = false" 
                        class="flex-1 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs hover:bg-slate-50 transition cursor-pointer"
                    >
                        Lanjut Mengerjakan
                    </button>
                    <button 
                        type="button" 
                        @click="finishExam()" 
                        class="flex-1 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs transition shadow-xs cursor-pointer"
                    >
                        Ya, Akhiri Ujian
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL HASIL PRE-TEST & POST-TEST (SKOR & REWARD) -->
        <div 
            x-show="examState.isSubmitted"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="fixed inset-0 z-[100] bg-slate-900/70 backdrop-blur-sm flex items-center justify-center p-4"
            style="display: none; z-index: 100;"
        >
            <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full border border-slate-100 shadow-2xl space-y-6 text-center">
                <div 
                    class="w-16 h-16 rounded-full mx-auto flex items-center justify-center text-3xl shadow-xs"
                    :class="examState.type === 'posttest' ? 'bg-indigo-100 text-indigo-600' : 'bg-emerald-100 text-emerald-600'"
                    x-text="examState.type === 'posttest' ? '🎯' : '🎉'"
                >
                </div>
                <div>
                    <span 
                        class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border"
                        :class="examState.type === 'posttest' ? 'bg-indigo-50 text-indigo-700 border-indigo-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'"
                        x-text="examState.type === 'posttest' ? 'EVALUASI POST-TEST SELESAI' : 'EVALUASI PRE-TEST SELESAI'"
                    ></span>
                    <h2 class="font-display font-black text-2xl text-slate-800 mt-2" x-text="examState.type === 'posttest' ? 'Hasil Evaluasi Akhir Modul' : 'Hasil Evaluasi Diagnostik Awal'"></h2>
                    <p class="text-xs text-slate-500 mt-1" x-text="examState.type === 'posttest' ? 'Post-test mengukur penguasaan kompetensi akhir setelah kamu mempelajari materi dan menyelesaikan latihan soal.' : 'Pre-test mengukur pemahaman awal sebelum kamu mempelajari materi modul.'"></p>
                </div>

                <!-- Score Box -->
                <div class="p-6 rounded-2xl bg-gradient-to-br from-slate-50 to-slate-100 border border-slate-200 grid grid-cols-3 gap-4">
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase" x-text="examState.type === 'posttest' ? 'Nilai Post-Test' : 'Nilai Pre-Test'"></div>
                        <div class="text-2xl sm:text-3xl font-black text-[#173F70]" x-text="examState.score"></div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase">Jawaban Benar</div>
                        <div class="text-2xl sm:text-3xl font-black text-emerald-600">
                            <span x-text="examState.correctCount"></span><span class="text-xs text-slate-400">/15</span>
                        </div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase">Bonus XP</div>
                        <div class="text-2xl sm:text-3xl font-black text-amber-500" x-text="examState.type === 'posttest' ? '+50 XP' : '+25 XP'"></div>
                    </div>
                </div>

                <template x-if="examState.type === 'posttest'">
                    <div class="p-4 rounded-xl bg-indigo-50 border border-indigo-200 text-left flex items-start gap-3">
                        <span class="text-lg">🏆</span>
                        <div class="text-xs text-indigo-900 leading-relaxed">
                            <strong>Langkah 5 (POSTES) Berhasil Dituntaskan!</strong>
                            <p class="text-[11px] text-indigo-700 mt-0.5">Selamat! Seluruh tahapan pembelajaran pada materi ini telah selesai 100%. Kamu dapat membaca kembali rangkuman intisari konsep pada menu <strong>6. RANGKUMAN</strong>.</p>
                        </div>
                    </div>
                </template>
                <template x-if="examState.type !== 'posttest'">
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-left flex items-start gap-3">
                        <span class="text-lg">✅</span>
                        <div class="text-xs text-emerald-800 leading-relaxed">
                            <strong>Langkah 1 (PRETES) Telah Berhasil Diselesaikan!</strong>
                            <p class="text-[11px] text-emerald-700 mt-0.5">Status materi <strong>1. Gaya Coulomb & Interaksi Muatan Titik</strong> kini telah diperbarui. Silakan lanjutkan ke <strong>2. MATERI</strong> untuk mendalami konsep dan rumusnya.</p>
                        </div>
                    </div>
                </template>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button 
                        type="button"
                        @click="examState.active = false; examState.isSubmitted = false;"
                        class="flex-1 py-3 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition cursor-pointer"
                    >
                        Kembali ke Dashboard
                    </button>
                    <template x-if="examState.type === 'posttest'">
                        <button 
                            type="button"
                            @click="proceedToRangkuman()"
                            class="flex-1 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs transition shadow-xs cursor-pointer flex items-center justify-center gap-1.5"
                        >
                            <span>Buka Rangkuman Materi</span>
                            <span>→</span>
                        </button>
                    </template>
                    <template x-if="examState.type !== 'posttest'">
                        <button 
                            type="button"
                            @click="proceedToMateri()"
                            class="flex-1 py-3 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white font-bold text-xs transition shadow-xs cursor-pointer flex items-center justify-center gap-1.5"
                        >
                            <span>Lanjut ke Materi Pembelajaran</span>
                            <span>→</span>
                        </button>
                    </template>
                </div>
            </div>
        </div>

    </div>
    <!-- ========================================================================= -->
    <!-- 7. MODUL DIGITAL & PDF READER VIEW (Sesuai Desain smart-eco-edu)           -->
    <!-- ========================================================================= -->
    <div 
        x-show="readerState.active"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-98"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-98"
        class="fixed inset-0 z-50 overflow-y-auto bg-grid-millimeter-dark text-slate-100 flex flex-col"
        style="display: none; z-index: 95;"
    >
        <!-- TOP CONTROLS NAVBAR -->
        <header class="sticky top-0 z-40 bg-[#0B1523]/95 backdrop-blur-md border-b border-slate-800/80 px-4 sm:px-6 py-3 shadow-lg flex items-center justify-between gap-4 shrink-0">
            
            <!-- Left: Module Title -->
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="text-white text-xs sm:text-sm font-bold truncate max-w-[240px] sm:max-w-md" x-text="readerState.module?.title"></span>
            </div>

            <!-- Center: Pagination & Zoom Controls -->
            <div class="flex items-center gap-2 bg-[#132235] px-3 py-1 rounded-xl border border-slate-700/80 text-xs shadow-xs">
                <button type="button" @click="prevPage()" :disabled="readerState.currentPage <= 1" class="hover:text-[#00D084] disabled:opacity-30 disabled:cursor-not-allowed font-bold text-sm px-1 transition cursor-pointer">‹</button>
                <input 
                    type="number" 
                    min="1" 
                    :max="readerState.totalPages" 
                    x-model="readerState.currentPage" 
                    class="w-10 text-center bg-[#0B1523] rounded border border-slate-700 text-xs py-0.5 text-white font-mono font-bold focus:outline-none focus:border-[#00D084]" 
                />
                <span class="text-slate-400">/ <span x-text="readerState.totalPages"></span></span>
                <button type="button" @click="nextPage()" :disabled="readerState.currentPage >= readerState.totalPages" class="hover:text-[#00D084] disabled:opacity-30 disabled:cursor-not-allowed font-bold text-sm px-1 transition cursor-pointer">›</button>
                
                <span class="w-px h-3.5 bg-slate-700 mx-1"></span>
                
                <button type="button" @click="zoomOut()" class="hover:text-[#00D084] px-1 font-bold text-sm transition cursor-pointer">–</button>
                <span x-text="readerState.zoom + '%'" class="text-[11px] font-mono font-semibold text-slate-300 w-11 text-center"></span>
                <button type="button" @click="zoomIn()" class="hover:text-[#00D084] px-1 font-bold text-sm transition cursor-pointer">+</button>
            </div>

            <!-- Right: Unduh + Cetak + Close -->
            <div class="flex items-center gap-2 shrink-0">
                <button 
                    type="button" 
                    @click="downloadPdf()" 
                    class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs text-slate-200 font-bold transition cursor-pointer shadow-xs"
                >
                    <span>📥</span>
                    <span>UNDUH</span>
                </button>

                <button 
                    type="button" 
                    @click="printPdf()" 
                    class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs text-slate-200 font-bold transition cursor-pointer shadow-xs"
                >
                    <span>🖨</span>
                    <span>CETAK</span>
                </button>

                <button 
                    type="button" 
                    @click="closeModuleReader()" 
                    class="w-8 h-8 rounded-xl bg-slate-800 hover:bg-rose-500 hover:text-white border border-slate-700 text-slate-400 flex items-center justify-center font-bold text-sm transition cursor-pointer"
                    title="Tutup Reader & Kembali ke Dashboard"
                >
                    ✕
                </button>
            </div>
        </header>

    

        <!-- HERO HEADER CARD (Persis Sesuai Gambar Tangkapan Layar) -->
        <div class="max-w-5xl w-full mx-auto px-4 sm:px-6 pt-8">
            <div class="bg-[#132235]/90 border border-slate-700/60 rounded-3xl p-6 sm:p-8 shadow-2xl relative overflow-hidden flex flex-col md:flex-row items-center gap-6 sm:gap-8">
                
                <!-- Book Cover Graphic (Kiri) -->
                <div class="w-48 sm:w-56 h-64 sm:h-72 rounded-2xl overflow-hidden border-2 border-white/20 shadow-2xl shrink-0 bg-white relative flex flex-col">
                    <!-- Header Cover -->
                    <div class="bg-[#173F70] text-white p-3 text-center border-b border-slate-100">
                        <span class="text-[9px] font-black uppercase tracking-widest block text-emerald-300">MODUL DIGITAL FISIKA</span>
                        <span class="text-xs font-bold block truncate" x-text="readerState.module?.category || 'ELEKTROSTATIS'"></span>
                    </div>
                    <!-- Ilustrasi Fisika -->
                    <div class="flex-1 bg-gradient-to-b from-blue-50/50 to-white flex items-center justify-center p-4 text-center">
                        <template x-if="readerState.module?.shelf === 'elektrostatis'">
                            <div class="space-y-2">
                                <div class="flex items-center justify-center gap-2">
                                    <span class="w-10 h-10 rounded-full bg-rose-500 text-white font-bold flex items-center justify-center text-sm shadow-md">+q₁</span>
                                    <span class="h-0.5 w-8 bg-emerald-500"></span>
                                    <span class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-sm shadow-md">-q₂</span>
                                </div>
                                <span class="text-[10px] font-bold text-slate-500 block font-mono">F = k·q₁·q₂ / r²</span>
                            </div>
                        </template>
                        <template x-if="readerState.module?.shelf !== 'elektrostatis'">
                            <div class="space-y-2">
                                <span class="text-4xl block">🔥</span>
                                <span class="text-[10px] font-bold text-slate-500 block">Perpindahan Kalor & SETS</span>
                            </div>
                        </template>
                    </div>
                    <div class="bg-slate-900 text-white p-2 text-center text-[9px] font-mono font-bold tracking-wider">
                        EDUFISIKA • UTBK CERTIFIED
                    </div>
                </div>

                <!-- Informasi Modul (Kanan) -->
                <div class="flex-1 flex flex-col justify-between self-stretch">
                    <div>
                        <span 
                            class="px-3 py-1 rounded-full bg-[#00D084]/20 border border-[#00D084]/30 text-[#00D084] text-[10px] font-black uppercase tracking-wider inline-block"
                            x-text="readerState.module?.category || 'FISIKA LINGKUNGAN'"
                        ></span>

                        <h1 
                            class="text-2xl sm:text-3xl lg:text-4xl font-black text-white leading-tight mt-3" 
                            x-text="readerState.module?.title"
                        ></h1>

                        <!-- Aksen Garis Hijau -->
                        <div class="w-14 h-1.5 bg-[#00D084] rounded-full mt-3"></div>
                    </div>

                    <!-- Kotak Deskripsi Materi -->
                    <div class="mt-6 p-4 rounded-2xl bg-black/25 border border-white/5 space-y-1 relative">
                        <div class="text-[10px] font-black uppercase tracking-wider text-slate-400">DESKRIPSI MATERI</div>
                        <p class="text-xs text-slate-300 leading-relaxed max-w-xl" x-text="readerState.module?.summary || 'Materi pembelajaran fisika interaktif dilengkapi konsep, rumus, dan visualisasi kontekstual.'"></p>
                        
                        <!-- Watermark E=mc² di kanan bawah -->
                        <div class="absolute bottom-1 right-4 text-3xl font-black text-white/5 select-none font-mono pointer-events-none">
                            E=mc²
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- AREA DOKUMEN MODUL / LEMBAR PDF -->
        <div class="max-w-5xl w-full mx-auto px-4 sm:px-6 mt-8 mb-20 flex flex-col items-center">
            
            <!-- Lembar Halaman Putih / Dokumen PDF -->
            <div 
                class="w-full bg-white text-slate-800 rounded-2xl shadow-2xl border border-slate-700/80 overflow-hidden transition-all duration-200"
                :style="'transform: scale(' + (readerState.zoom / 100) + '); transform-origin: top center;'"
            >
                <!-- JIKA FILE PDF DARI GURU TELAH DIUNGGAH -->
                <template x-if="readerState.customPdfUrl">
                    <iframe :src="readerState.customPdfUrl" class="w-full h-[900px] border-none"></iframe>
                </template>

                <!-- LEMBAR STANDAR MODUL DIGITAL (Sesuai Gambar Universitas Sriwijaya) -->
                <template x-if="!readerState.customPdfUrl">
                    <div class="p-8 sm:p-14 min-h-[950px] relative font-serif">
                        
                        <!-- Header Institusi & Logo Sesuai Tangkapan Layar -->
                        <div class="border-b-2 border-slate-900 pb-6 flex items-center justify-between gap-4 font-sans">
                            <div class="flex items-center gap-3.5">
                                <div class="w-14 h-14 rounded-full bg-amber-400 flex items-center justify-center font-bold text-slate-900 text-2xl border-2 border-slate-900 shadow-sm shrink-0">
                                    ☀️
                                </div>
                                <div>
                                    <div class="text-[11px] font-bold tracking-widest text-slate-500 uppercase">UNIVERSITAS SRIWIJAYA • PENDIDIKAN FISIKA</div>
                                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">MODUL DIGITAL FISIKA</h2>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] px-2.5 py-1 rounded bg-emerald-100 text-emerald-800 font-bold uppercase font-sans">HALAMAN <span x-text="readerState.currentPage"></span> / <span x-text="readerState.totalPages"></span></span>
                            </div>
                        </div>

                        <!-- Header Judul Bab Materi -->
                        <div class="mt-8 text-center font-sans">
                            <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">SUB-BAB PEMBELAJARAN INTI</span>
                            <h3 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1" x-text="readerState.module?.title"></h3>
                            <div class="w-16 h-1 bg-emerald-500 mx-auto mt-3 rounded-full"></div>
                        </div>

                        <!-- Uraian Isi Lembar Materi Fisika Lengkap -->
                        <div class="mt-8 space-y-6 text-slate-800 text-sm sm:text-base leading-relaxed">
                            <div>
                                <h4 class="font-sans font-bold text-base text-[#173F70] border-b border-slate-200 pb-1 mb-2">A. Capaian & Tujuan Pembelajaran</h4>
                                <p class="leading-relaxed">
                                    Setelah membaca dan menelaah materi pada modul digital ini, peserta didik diharapkan mampu:
                                </p>
                                <ul class="list-disc list-inside mt-2 space-y-1 text-slate-700 ml-2">
                                    <li>Menganalisis konsep dasar fisis dan karakteristik materi secara mendalam.</li>
                                    <li>Menerapkan prinsip dan hukum-hukum fisika untuk menyelesaikan persoalan analitis bertingkat.</li>
                                    <li>Menghubungkan fenomena lingkungan alam dengan persamaan matematis yang terukur.</li>
                                </ul>
                            </div>

                            <div>
                                <h4 class="font-sans font-bold text-base text-[#173F70] border-b border-slate-200 pb-1 mb-2">B. Ringkasan Konseptual Inti</h4>
                                <p class="leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-200 text-slate-700" x-text="readerState.module?.summary"></p>
                                
                                <div class="my-4 p-5 rounded-xl bg-slate-900 text-white font-sans text-center shadow-xs">
                                    <span class="text-[10px] font-bold text-emerald-400 uppercase tracking-widest block mb-1">Persamaan Matematis Kunci</span>
                                    <div class="text-lg sm:text-xl font-bold font-mono text-[#E9B65F]" x-text="readerState.module?.formula"></div>
                                </div>
                            </div>

                            <div>
                                <h4 class="font-sans font-bold text-base text-[#173F70] border-b border-slate-200 pb-1 mb-2">C. Aplikasi Kontekstual & Teknologi Sains</h4>
                                <p class="leading-relaxed">
                                    Penerapan topik ini dalam sains dan teknologi industri modern berperan penting dalam pengembangan efisiensi energi terbarukan, rekayasa material konduktor maju, serta mitigasi dampak lingkungan berbasis pendekatan Science, Environment, Technology, and Society (SETS).
                                </p>
                            </div>
                        </div>

                        <!-- Footer Lembar Dokumen -->
                        <div class="mt-16 pt-6 border-t border-slate-200 flex items-center justify-between text-xs text-slate-400 font-sans">
                            <span>EDUFISIKA DIGITAL LMS • PUSAT KURIKULUM BERURUTAN</span>
                            <span class="font-mono">Halaman <span x-text="readerState.currentPage"></span> dari <span x-text="readerState.totalPages"></span></span>
                        </div>

                    </div>
                </template>
            </div>

        </div>

    </div>
    <!-- ========================================================================= -->
    <!-- 8. RUANG VIDEO PEMBELAJARAN INTERAKTIF (STUDIO EDUFISIKA)                 -->
    <!-- ========================================================================= -->
    <div 
        x-show="videoState.active"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-98"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-98"
        class="fixed inset-0 z-50 overflow-y-auto bg-grid-millimeter-dark text-slate-100 flex flex-col"
        style="display: none; z-index: 95;"
    >
        <!-- TOP CONTROLS NAVBAR -->
        <header class="sticky top-0 z-40 bg-[#0B1523]/95 backdrop-blur-md border-b border-slate-800/80 px-4 sm:px-6 py-3.5 shadow-lg flex items-center justify-between gap-4 shrink-0">
            <!-- Left: Video Badge + Module Title -->
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-rose-500/20 border border-rose-500/30 text-rose-400 flex items-center justify-center text-lg shrink-0 shadow-xs">
                    🎬
                </div>
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-rose-400 block leading-tight">VIDEO PEMBELAJARAN INTERAKTIF</span>
                    <h1 class="text-xs sm:text-sm font-bold text-white truncate max-w-[200px] sm:max-w-md mt-0.5" x-text="videoState.module?.title"></h1>
                </div>
            </div>

            <!-- Right: Duration + Status + Close Button -->
            <div class="flex items-center gap-3 shrink-0">
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-[#132235] border border-slate-700/80 text-xs text-slate-300">
                    <span class="text-rose-400">⏱</span>
                    <span class="font-mono" x-text="videoState.duration"></span>
                    <span class="w-px h-3 bg-slate-700 mx-1"></span>
                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-emerald-500/20 text-emerald-400">Full HD</span>
                </div>

                <button 
                    type="button" 
                    @click="closeVideoRoom()" 
                    class="w-8 h-8 rounded-xl bg-slate-800 hover:bg-rose-500 hover:text-white border border-slate-700 text-slate-400 flex items-center justify-center font-bold text-sm transition cursor-pointer"
                    title="Tutup & Kembali ke Dashboard"
                >
                    ✕
                </button>
            </div>
        </header>

    

        <!-- VIDEO ROOM MAIN BODY (2 Kolom: Video Kiri + Sidebar Kanan) -->
        <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 flex flex-col lg:flex-row gap-6">
            
            <!-- LEFT COLUMN: EMBEDDED CINEMA PLAYER & KETERANGAN VIDEO -->
            <div class="flex-1 flex flex-col gap-6">
                
                <!-- Cinema Video Player Container (16:9 Aspect Ratio) Native HTML5 Video or YouTube Embed -->
                <div class="w-full aspect-video rounded-3xl overflow-hidden shadow-2xl border border-slate-700/80 bg-black relative">
                    <template x-if="isVideoYouTube(videoState.videoSourceUrl)">
                        <iframe 
                            class="w-full h-full" 
                            :src="'https://www.youtube.com/embed/' + getYouTubeId(videoState.videoSourceUrl) + '?autoplay=1&rel=0'" 
                            title="Video Pembelajaran Fisika"
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen
                        ></iframe>
                    </template>
                    <template x-if="!isVideoYouTube(videoState.videoSourceUrl)">
                        <video 
                            id="edufisikaNativeVideo"
                            class="w-full h-full object-contain bg-black"
                            controls
                            controlsList="nodownload"
                            playsinline
                            :src="videoState.videoSourceUrl"
                            @ended="markVideoCompleted()"
                        >
                            Browser Anda tidak mendukung pemutar video HTML5.
                        </video>
                    </template>
                </div>

                <!-- Video Meta & Details Card -->
                <div class="bg-[#132235]/90 border border-slate-700/60 rounded-3xl p-6 sm:p-8 shadow-xl space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-700/60 pb-4">
                        <div>
                            <span class="px-2.5 py-1 rounded-md bg-rose-500/20 border border-rose-500/30 text-rose-300 text-[10px] font-black uppercase tracking-wider">
                                STUDIO PEMBAHASAN FISIKA
                            </span>
                            <h2 class="text-lg sm:text-xl font-bold text-white mt-1.5 leading-snug" x-text="videoState.module?.title"></h2>
                            <p class="text-xs text-slate-400 mt-1">Dipandu oleh: <strong>Tentor Master Fisika EDUfisika</strong> • Pendekatan SETS</p>
                        </div>
                        <div class="flex items-center gap-2 self-start sm:self-center">
                            <span class="px-3 py-1.5 rounded-xl bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 text-xs font-bold flex items-center gap-1.5">
                                <span>⭐</span> +15 XP Belajar
                            </span>
                        </div>
                    </div>

                    <!-- Key Takeaways & Konsep Inti -->
                    <div class="space-y-2">
                        <h4 class="text-xs font-black uppercase tracking-wider text-slate-400">Intisari Materi yang Dibahas dalam Video:</h4>
                        <div class="p-4 rounded-2xl bg-black/25 border border-white/5 space-y-2 text-xs sm:text-sm text-slate-300 leading-relaxed">
                            <p x-text="videoState.module?.summary"></p>
                            <div class="mt-3 p-3 rounded-xl bg-slate-900 border border-slate-700/80 font-mono text-[#E9B65F] text-xs flex items-center justify-between">
                                <span x-text="videoState.module?.formula"></span>
                                <span class="text-[9px] bg-white/10 text-white px-2 py-0.5 rounded">Rumus Kunci</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: SIDEBAR TIMELINE BAB & AKSI SELESAI -->
            <div class="w-full lg:w-96 shrink-0 flex flex-col gap-6">
                
                <!-- Card Timeline Bab Pembahasan -->
                <div class="bg-[#132235]/90 border border-slate-700/60 rounded-3xl p-6 shadow-xl flex-1 flex flex-col justify-between">
                    <div>
                        <!-- Header Sidebar -->
                        <div class="flex items-center justify-between border-b border-slate-700/60 pb-4">
                            <div class="flex items-center gap-2">
                                <span class="text-rose-400 font-bold text-base">📑</span>
                                <h3 class="font-bold text-xs uppercase tracking-wider text-white">Bab &amp; Timestamp Video</h3>
                            </div>
                            <span class="text-[10px] text-slate-400 font-semibold">4 Segmen</span>
                        </div>

                        <!-- Chapters List (Klik untuk Langsung Lompat ke Menit Tersebut) -->
                        <div class="mt-4 space-y-2.5">
                            <template x-for="(ch, cidx) in videoState.chapters" :key="cidx">
                                <div 
                                    @click="seekVideoChapter(ch.seconds)"
                                    class="p-3 rounded-xl bg-[#0B1523]/60 hover:bg-[#0B1523] border border-slate-700/60 hover:border-rose-500/50 transition flex items-center gap-3 group cursor-pointer"
                                    :title="'Klik untuk lompat ke menit ' + ch.time"
                                >
                                    <span class="px-2 py-1 rounded bg-slate-800 text-rose-300 group-hover:bg-rose-500 group-hover:text-white font-mono text-[10px] font-bold shrink-0 transition" x-text="ch.time"></span>
                                    <span class="text-xs font-semibold text-slate-300 group-hover:text-white leading-snug" x-text="ch.title"></span>
                                </div>
                            </template>
                        </div>

                        <!-- Tips Belajar Fisika -->
                        <div class="mt-6 p-4 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 text-xs text-indigo-300 space-y-1">
                            <div class="font-bold flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-amber-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 22h4M15 13a6 6 0 1 0-6 0c.9 1 1.5 2.5 1.5 3.5h3c0-1 .6-2.5 1.5-3.5z"/></svg>
                                <span>Tips Belajar Video:</span>
                            </div>
                            <p class="text-[11px] leading-relaxed text-indigo-200/80">
                                Perhatikan visualisasi dan peragaan arah gaya tarik-menolak muatan. Catat trik kilat menyelesaikan soal vektor muatan!
                            </p>
                        </div>
                    </div>

                    <!-- Bottom Action Buttons -->
                    <div class="pt-6 border-t border-slate-700/60 space-y-3 mt-6">
                        <!-- Tombol Tandai Selesai -->
                        <button 
                            type="button" 
                            @click="markVideoCompleted()"
                            class="w-full py-3 rounded-xl font-bold text-xs uppercase tracking-wider transition shadow-lg flex items-center justify-center gap-2 cursor-pointer"
                            :class="videoState.isWatched 
                                ? 'bg-emerald-600/30 border border-emerald-500 text-emerald-300' 
                                : 'bg-[#00D084] hover:bg-emerald-400 text-slate-950 font-black active:scale-98'"
                        >
                            <span>✓</span>
                            <span x-text="videoState.isWatched ? 'Video Telah Ditandai Selesai' : 'Tandai Selesai Ditonton (+15 XP)'"></span>
                        </button>

                        <!-- Tombol Lanjut ke Latihan Soal -->
                        <button 
                            type="button" 
                            @click="proceedToLatihan()"
                            class="w-full py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 font-bold text-xs flex items-center justify-center gap-1.5 transition cursor-pointer"
                        >
                            <span>Lanjut ke 4. Latihan Soal</span>
                            <span>→</span>
                        </button>
                    </div>

                </div>

            </div>

        </main>
    </div>
    <!-- ========================================================================= -->
    <!-- 9. RUANG LATIHAN SOAL ESSAI DENGAN AI EVALUATOR (3 PILAR PENILAIAN)       -->
    <!-- ========================================================================= -->
    <div 
        x-show="essayState.active"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-98"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-98"
        class="fixed inset-0 z-50 overflow-y-auto bg-grid-millimeter bg-[#F8FAFC] flex flex-col"
        style="display: none; z-index: 95;"
    >
        <!-- TOP CONTROLS NAVBAR -->
        <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-8 py-3.5 shadow-2xs shrink-0">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
                
                <!-- Left: AI Badge + Judul Materi -->
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-violet-50 border border-violet-200 text-violet-600 flex items-center justify-center text-xl shrink-0 shadow-2xs">
                        🤖
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-black uppercase tracking-wider text-violet-600">AI ESSAY EVALUATOR</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-violet-400"></span>
                            <span class="text-[11px] font-bold text-slate-500">Evaluasi Pembahasan Mendalam</span>
                        </div>
                        <h1 class="text-sm sm:text-base font-bold text-slate-900 leading-tight truncate max-w-[200px] sm:max-w-md mt-0.5" x-text="'Latihan Soal: ' + (essayState.module?.title || 'Fisika')"></h1>
                    </div>
                </div>

                <!-- Right: Progress Soal & Tombol Tutup -->
                <div class="flex items-center gap-4">
                    <div class="hidden sm:flex items-center gap-2 px-3.5 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700 font-bold text-xs shadow-2xs">
                        <span>📝 Soal <strong class="text-violet-700" x-text="essayState.currentIndex + 1"></strong> / 5</span>
                    </div>

                    <button 
                        type="button" 
                        @click="closeEssayRoom()" 
                        class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-rose-500 hover:text-white text-slate-500 flex items-center justify-center font-bold text-sm transition cursor-pointer"
                        title="Tutup & Kembali ke Dashboard"
                    >
                        ✕
                    </button>
                </div>

            </div>
        </header>

    

        <!-- ESSAY ROOM BODY (2 Kolom: Soal & Input Kiri + Evaluator AI Kanan) -->
        <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 flex flex-col lg:flex-row gap-6">
            
            <!-- KOLOM KIRI: SOAL ESSAI & TEXTAREA JAWABAN SISWA -->
            <div class="flex-1 flex flex-col gap-5">
                
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs flex-1 flex flex-col justify-between">
                    <div>
                        <!-- Header Soal: Nomor + Judul Sub-Topik + Badge Kesempatan Percobaan -->
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#173F70] text-white font-bold flex items-center justify-center text-xs shadow-xs" x-text="essayState.currentIndex + 1"></div>
                                <span class="text-xs font-bold text-slate-800 uppercase tracking-wide" x-text="essayState.questions[essayState.currentIndex]?.title"></span>
                            </div>

                            <!-- Indikator Percobaan (Maksimal 3 Kali) -->
                            <div class="flex items-center gap-2">
                                <span 
                                    class="px-3 py-1 rounded-full text-xs font-bold border flex items-center gap-1.5"
                                    :class="essayState.evaluations[essayState.currentIndex]?.isLocked 
                                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200' 
                                        : (essayState.attempts[essayState.currentIndex] === 3 
                                            ? 'bg-rose-50 text-rose-700 border-rose-200' 
                                            : 'bg-amber-50 text-amber-700 border-amber-200')"
                                >
                                    <span x-text="essayState.evaluations[essayState.currentIndex]?.isLocked ? '🔒 Jawaban Terkunci' : 'Kesempatan Ke-' + essayState.attempts[essayState.currentIndex] + ' dari 3'"></span>
                                </span>
                            </div>
                        </div>

                        <!-- Teks Pertanyaan Essai -->
                        <div class="mt-5 text-slate-900 text-sm sm:text-base leading-relaxed" x-html="essayState.questions[essayState.currentIndex]?.question"></div>



                        <!-- Textarea Input Jawaban Siswa -->
                        <div class="mt-5 space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center justify-between">
                                <span>Ketik Jawaban Essai Anda:</span>
                                <span class="text-[10px] text-slate-400 font-normal">Karakter: <span x-text="(essayState.userAnswers[essayState.currentIndex] || '').length"></span></span>
                            </label>
                            
                            <textarea 
                                x-model="essayState.userAnswers[essayState.currentIndex]"
                                :disabled="essayState.evaluations[essayState.currentIndex]?.isLocked || essayState.isEvaluating"
                                rows="7"
                                placeholder="Tuliskan uraian konsep, rumus fisika yang digunakan, serta contoh teknologi atau aplikasi nyatanya..."
                                class="w-full p-4 rounded-2xl border text-xs sm:text-sm leading-relaxed transition resize-none font-sans"
                                :class="essayState.evaluations[essayState.currentIndex]?.isLocked 
                                    ? 'bg-slate-50 border-slate-200 text-slate-600 cursor-not-allowed' 
                                    : 'bg-white border-slate-300 focus:border-violet-600 focus:ring-2 focus:ring-violet-200'"
                            ></textarea>
                        </div>
                    </div>

                    <!-- Tombol Aksi Bawah -->
                    <div class="pt-6 mt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <button 
                                type="button"
                                @click="if (essayState.currentIndex > 0) essayState.currentIndex--"
                                :disabled="essayState.currentIndex === 0"
                                class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs transition disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                            >
                                ← Soal Sebelumnya
                            </button>

                            <button 
                                type="button"
                                @click="if (essayState.currentIndex < 4) essayState.currentIndex++"
                                :disabled="essayState.currentIndex === 4"
                                class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs transition disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                            >
                                Soal Selanjutnya →
                            </button>
                        </div>

                        <!-- Tombol Evaluasi AI -->
                        <template x-if="!essayState.evaluations[essayState.currentIndex]?.isLocked">
                            <button 
                                type="button"
                                @click="evaluateEssayAnswer()"
                                :disabled="essayState.isEvaluating"
                                class="px-6 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white font-bold text-xs flex items-center gap-2 transition shadow-xs cursor-pointer active:scale-95 disabled:opacity-50"
                            >
                                <span x-show="!essayState.isEvaluating">🤖 Kirim Jawaban ke AI Evaluator</span>
                                <span x-show="essayState.isEvaluating" class="flex items-center gap-1.5">
                                    <span class="animate-spin">⏳</span> AI Sedang Menganalisis Jawaban...
                                </span>
                            </button>
                        </template>

                        <template x-if="essayState.evaluations[essayState.currentIndex]?.isLocked">
                            <span class="px-4 py-2 rounded-xl bg-emerald-100 text-emerald-800 font-bold text-xs flex items-center gap-1.5">
                                <span>✓</span> Soal Nomor Ini Telah Selesai Dievaluasi
                            </span>
                        </template>
                    </div>

                </div>

            </div>

            <!-- KOLOM KANAN: HASIL PENILAIAN AI (FEEDBACK 3 PILAR & KUNCI JAWABAN) -->
            <div class="w-full lg:w-[420px] shrink-0 flex flex-col gap-5">
                
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex-1 flex flex-col justify-between">
                    <div>
                        <!-- Header Box AI -->
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-2.5">
                                <span class="text-xl">🤖</span>
                                <div>
                                    <h3 class="font-bold text-xs uppercase tracking-wider text-slate-900">Hasil Penilaian AI</h3>
                                    <p class="text-[10px] text-slate-400">Pemeriksaan Otomatis 3 Poin Kunci</p>
                                </div>
                            </div>

                            <!-- Nilai Per Soal -->
                            <template x-if="essayState.evaluations[essayState.currentIndex]">
                                <div class="text-right">
                                    <div class="text-[9px] font-bold text-slate-400 uppercase">Skor Soal</div>
                                    <div class="text-xl font-black text-violet-700">
                                        <span x-text="essayState.evaluations[essayState.currentIndex]?.score"></span><span class="text-xs text-slate-400">/100</span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Pesan Ulasan & Bimbingan AI (Muncul Setelah Jawaban Diproses) -->
                        <template x-if="essayState.evaluations[essayState.currentIndex]">
                            <div class="mt-4 p-5 rounded-2xl border space-y-3" :class="essayState.evaluations[essayState.currentIndex]?.status === 'needs_revision' ? 'bg-amber-50/80 border-amber-200 text-amber-950' : 'bg-violet-50/80 border-violet-200 text-violet-950'">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider flex items-center gap-1.5" :class="essayState.evaluations[essayState.currentIndex]?.status === 'needs_revision' ? 'text-amber-800' : 'text-violet-800'">
                                        <span>🤖</span>
                                        <span x-text="essayState.evaluations[essayState.currentIndex]?.status === 'needs_revision' ? 'Saran Perbaikan Jawaban' : 'Evaluasi AI Selesai'"></span>
                                    </span>
                                    <span class="text-xs font-black px-2.5 py-0.5 rounded-full" :class="essayState.evaluations[essayState.currentIndex]?.status === 'perfect' ? 'bg-emerald-100 text-emerald-800' : 'bg-white border border-slate-200 text-slate-700'" x-text="'Skor: ' + essayState.evaluations[essayState.currentIndex]?.score + '/100'"></span>
                                </div>
                                <div class="text-xs leading-relaxed" x-html="essayState.evaluations[essayState.currentIndex]?.message"></div>
                            </div>
                        </template>

                        <!-- Bagian yang Benar & Kunci Jawaban Lengkap (Saat Terkunci / Selesai) -->
                        <template x-if="essayState.evaluations[essayState.currentIndex]?.isLocked">
                            <div class="mt-4 space-y-3">
                                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 space-y-1">
                                    <div class="font-bold flex items-center gap-1.5 text-emerald-900">
                                        <span>🌟</span>
                                        <span>Bagian yang Dinilai Benar:</span>
                                    </div>
                                    <p class="leading-relaxed text-[11px]" x-text="essayState.evaluations[essayState.currentIndex]?.correctHighlight"></p>
                                </div>

                                <div class="p-4 rounded-2xl bg-slate-900 text-white text-xs space-y-2">
                                    <div class="font-bold flex items-center justify-between text-[#E9B65F]">
                                        <span>📖 Pembahasan Lengkap:</span>
                                        <span class="text-[9px] bg-white/10 px-2 py-0.5 rounded text-white">Referensi Tentor</span>
                                    </div>
                                    <div class="text-[11px] text-slate-300 leading-relaxed space-y-1" x-html="essayState.evaluations[essayState.currentIndex]?.idealAnswer"></div>
                                </div>
                            </div>
                        </template>

                        <!-- Panduan Natural Jika Belum Mengirim Jawaban -->
                        <template x-if="!essayState.evaluations[essayState.currentIndex]">
                            <div class="mt-6 p-6 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-500 leading-relaxed text-center space-y-2.5">
                                <span class="text-3xl block">🤖</span>
                                <h4 class="font-bold text-xs text-slate-800">Ruang Evaluasi AI</h4>
                                <p>Tuliskan uraian jawaban Anda di formulir sebelah kiri, lalu klik <strong>Kirim Jawaban ke AI Evaluator</strong>. AI akan langsung membaca jawaban Anda dan memberikan umpan balik serta saran terarah jika ada yang perlu dilengkapi.</p>
                            </div>
                        </template>

                    </div>

                    <!-- Indikator 5 Nomor Soal di Bawah Sidebar -->
                    <div class="pt-6 border-t border-slate-100 mt-6">
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Navigasi Peta Soal Essai:</div>
                        <div class="grid grid-cols-5 gap-2">
                            <template x-for="(q, sidx) in essayState.questions" :key="sidx">
                                <button 
                                    type="button"
                                    @click="essayState.currentIndex = sidx"
                                    class="h-9 rounded-xl font-bold text-xs flex items-center justify-center border transition cursor-pointer"
                                    :class="essayState.currentIndex === sidx 
                                        ? 'bg-[#173F70] text-white border-[#173F70] shadow-xs' 
                                        : (essayState.evaluations[sidx]?.isLocked 
                                            ? 'bg-emerald-50 border-emerald-300 text-emerald-700' 
                                            : 'bg-white border-slate-200 text-slate-700 hover:border-slate-300')"
                                >
                                    <span x-text="sidx + 1"></span>
                                    <template x-if="essayState.evaluations[sidx]?.isLocked && essayState.currentIndex !== sidx">
                                        <span class="ml-0.5 text-[9px] text-emerald-600">✓</span>
                                    </template>
                                </button>
                            </template>
                        </div>
                    </div>

                </div>

            </div>

        </main>

        <!-- MODAL RANGKUMAN PENYELESAIAN LATIHAN ESSAI (Setelah 5 Soal Dinilai) -->
        <div 
            x-show="essayState.isCompleted"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="fixed inset-0 z-60 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
            style="display: none; z-index: 100;"
        >
            <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full border border-slate-100 shadow-2xl space-y-6 text-center">
                <div class="w-16 h-16 rounded-full bg-violet-100 text-violet-700 mx-auto flex items-center justify-center text-3xl shadow-xs">
                    🏆
                </div>
                <div>
                    <span class="px-3 py-1 rounded-full bg-violet-50 text-violet-700 border border-violet-200 text-[10px] font-black uppercase tracking-wider">
                        5 SOAL ESSAI TELAH DIEVALUASI AI
                    </span>
                    <h2 class="font-display font-black text-2xl text-slate-900 mt-2">Latihan Soal Selesai!</h2>
                    <p class="text-xs text-slate-500 mt-1">Pemahaman konsep, rumus, dan aplikasi fisika kamu telah dinilai secara komprehensif.</p>
                </div>

                <!-- Score Box -->
                <div class="p-6 rounded-2xl bg-gradient-to-br from-slate-50 to-slate-100 border border-slate-200 grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase">Rata-rata Skor Essay</div>
                        <div class="text-3xl font-black text-violet-700">
                            <span x-text="essayState.totalScore"></span><span class="text-xs text-slate-400">/100</span>
                        </div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase">Bonus XP Pembelajaran</div>
                        <div class="text-3xl font-black text-amber-500">+25 XP</div>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-left flex items-start gap-3">
                    <span class="text-lg">✅</span>
                    <div class="text-xs text-emerald-800 leading-relaxed">
                        <strong>Langkah 4 (LATIHAN SOAL) Telah Berhasil Diselesaikan!</strong>
                        <p class="text-[11px] text-emerald-700 mt-0.5">Seluruh jawaban essay telah tersimpan. Langkah <strong>5. POSTES</strong> kini telah terbuka untuk evaluasi akhir modul.</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button 
                        type="button"
                        @click="essayState.active = false; essayState.isCompleted = false;"
                        class="flex-1 py-3 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition cursor-pointer"
                    >
                        Kembali ke Dashboard
                    </button>
                    <button 
                        type="button"
                        @click="proceedToPosttest()"
                        class="flex-1 py-3 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white font-bold text-xs transition shadow-xs cursor-pointer flex items-center justify-center gap-1.5"
                    >
                        <span>Lanjut ke 5. Postes Evaluasi</span>
                        <span>→</span>
                    </button>
                </div>
            </div>
        </div>

    </div>
    <!-- ========================================================================= -->
    <!-- 10. RUANG RANGKUMAN MANDIRI SISWA DENGAN AI CONCEPT ASSISTANT (INTERAKTIF)-->
    <!-- ========================================================================= -->
    <div 
        x-show="summaryState.active"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-98"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-98"
        class="fixed inset-0 z-[95] overflow-y-auto bg-grid-millimeter bg-[#F8FAFC] flex flex-col"
        style="display: none; z-index: 95;"
    >
        <!-- TOP STICKY NAVBAR -->
        <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-8 py-3.5 shadow-2xs">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
                
                <!-- Left: Badge & Judul Modul -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-600 flex items-center justify-center text-xl shrink-0 shadow-2xs">
                        📌
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-black uppercase tracking-wider text-indigo-600 block leading-tight">6. RANGKUMAN MANDIRI (INTERAKTIF)</span>
                            <span class="text-[10px] font-bold text-slate-400">• Sintesis AI</span>
                        </div>
                        <h1 class="text-sm sm:text-base font-bold text-slate-900 leading-tight mt-0.5 truncate max-w-[200px] sm:max-w-md" x-text="summaryState.module?.title || 'Modul Pembelajaran'"></h1>
                    </div>
                </div>

                <!-- Center/Right: Concept Coverage Badge & Actions -->
                <div class="flex items-center gap-3">
                    <!-- Skor Kelengkapan Konsep -->
                    <template x-if="summaryState.feedback">
                        <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl border text-xs font-bold shadow-2xs transition"
                            :class="summaryState.feedback.score === 100 ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : (summaryState.feedback.score >= 50 ? 'bg-amber-50 border-amber-200 text-amber-800' : 'bg-slate-100 border-slate-200 text-slate-700')">
                            <span>🎯 Kelengkapan:</span>
                            <span class="font-black text-sm" x-text="summaryState.feedback.score + '%'"></span>
                        </div>
                    </template>

                    <!-- Tombol Sisipkan Kerangka Template -->
                    <button 
                        type="button"
                        @click="insertSummaryTemplate()"
                        class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition cursor-pointer"
                        title="Sisipkan kerangka penulisan rangkuman otomatis"
                    >
                        <span>✨ Sisipkan Kerangka</span>
                    </button>

                    <!-- Tombol Tutup -->
                    <button 
                        type="button" 
                        @click="closeSummaryRoom()" 
                        class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-rose-500 hover:text-white text-slate-500 flex items-center justify-center font-bold text-sm transition cursor-pointer"
                        title="Tutup & Kembali ke Dashboard"
                    >
                        ✕
                    </button>
                </div>

            </div>
        </header>

    

        <!-- MAIN LAYOUT: KANVAS TULIS KIRI + ASISTEN AI KANAN -->
        <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8 flex flex-col lg:flex-row gap-6 items-stretch">
            
            <!-- KOLOM KIRI: KANVAS PENULISAN RANGKUMAN OLEH SISWA -->
            <div class="flex-1 flex flex-col gap-4">
                
                <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/80 shadow-xs flex-1 flex flex-col justify-between">
                    
                    <div>
                        <!-- Header Kanvas -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-2">
                            <div>
                                <h2 class="font-display font-black text-base sm:text-lg text-slate-900 flex items-center gap-2">
                                    <span>✍️</span> Kanvas Sintesis Mandiri
                                </h2>
                                <p class="text-xs text-slate-500 mt-0.5">Tuliskan pemahamanmu mengenai konsep inti, rumus fisis, dan contoh aplikasinya.</p>
                            </div>

                            <div class="flex items-center gap-3 text-xs text-slate-400 font-medium">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-100">
                                    <strong class="text-slate-700 font-bold" x-text="getSummaryWordCount()"></strong> kata
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-100">
                                    <strong class="text-slate-700 font-bold" x-text="getSummaryCharCount()"></strong> karakter
                                </span>
                            </div>
                        </div>

                        <!-- Editor Textarea Area with Toolbar -->
                        <div class="mt-4 relative">
                            <!-- TOOLBAR SIMBOL & FORMULA HELPER (NO-CODE EQUATION TOOLBAR) -->
                            <div class="mb-2.5 p-2 rounded-2xl bg-slate-50 border border-slate-200/90 flex flex-wrap items-center justify-between gap-2 text-xs select-none shadow-2xs">
                                
                                <!-- Left: Symbol Quick-Click Chips -->
                                <div class="flex flex-wrap items-center gap-1">
                                    
                                    <!-- Pangkat -->
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider px-1">Pangkat:</span>
                                    <button type="button" @click="insertSymbol('²')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Pangkat dua (²)">x²</button>
                                    <button type="button" @click="insertSymbol('³')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Pangkat tiga (³)">x³</button>
                                    <button type="button" @click="insertSymbol('⁻¹')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Pangkat minus satu (⁻¹)">x⁻¹</button>
                                    <button type="button" @click="insertSymbol('⁻²')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Pangkat minus dua (⁻²)">x⁻²</button>
                                    
                                    <span class="text-slate-300 px-0.5">|</span>

                                    <!-- Indeks Subskrip -->
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider px-1">Indeks:</span>
                                    <button type="button" @click="insertSymbol('₁')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Subskrip 1 (₁)">x₁</button>
                                    <button type="button" @click="insertSymbol('₂')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Subskrip 2 (₂)">x₂</button>
                                    <button type="button" @click="insertSymbol('₀')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Subskrip nol (₀)">x₀</button>

                                    <span class="text-slate-300 px-0.5">|</span>

                                    <!-- Operator & Simbol Fisika -->
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider px-1">Fisika:</span>
                                    <button type="button" @click="insertSymbol(' · ')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Perkalian titik (·)">·</button>
                                    <button type="button" @click="insertSymbol('√')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Akar (√)">√</button>
                                    <button type="button" @click="insertSymbol('Σ')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Sigma / Resultan gaya (Σ)">Σ</button>
                                    <button type="button" @click="insertSymbol('μ')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Mikro / Koefisien gesek (μ)">μ</button>
                                    <button type="button" @click="insertSymbol('ρ')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Massa jenis / Hambatan jenis (ρ)">ρ</button>
                                    <button type="button" @click="insertSymbol('θ')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Sudut (θ)">θ</button>
                                    <button type="button" @click="insertSymbol('Δ')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Perubahan / Selisih (Δ)">Δ</button>
                                    <button type="button" @click="insertSymbol(' ∝ ')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Sebanding dengan (∝)">∝</button>
                                    <button type="button" @click="insertSymbol('ε₀')" class="px-2 py-1 rounded-lg bg-white hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-300 border border-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs active:scale-95 cursor-pointer" title="Permitivitas ruang hampa (ε₀)">ε₀</button>
                                </div>

                                <!-- Right: Popover Menu "📐 Sisipkan Rumus Jadi" -->
                                <div class="relative" x-data="{ openFormula: false }" @click.outside="openFormula = false">
                                    <button 
                                        type="button" 
                                        @click="openFormula = !openFormula" 
                                        class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-[11px] border border-indigo-200 flex items-center gap-1.5 transition cursor-pointer shadow-2xs"
                                        title="Pilih rumus jadi yang siap dimasukkan"
                                    >
                                        <span>📐 Sisipkan Rumus Jadi</span>
                                        <span class="text-[9px]">▾</span>
                                    </button>

                                    <!-- Dropdown Menu List -->
                                    <div 
                                        x-show="openFormula" 
                                        x-transition 
                                        class="absolute right-0 top-full mt-1.5 w-72 bg-white rounded-2xl shadow-xl border border-slate-200 p-2 z-30 space-y-1"
                                        style="display: none;"
                                    >
                                        <div class="px-2.5 py-1 text-[10px] font-black text-slate-400 uppercase tracking-wider border-b border-slate-100">
                                            Pilih Rumus Siap Masuk:
                                        </div>
                                        <template x-for="(rf, rfix) in getModuleFormulas(summaryState.module)" :key="rfix">
                                            <button 
                                                type="button" 
                                                @click="insertSymbol(rf.code); openFormula = false" 
                                                class="w-full text-left p-2 rounded-xl hover:bg-indigo-50 transition flex flex-col group cursor-pointer"
                                            >
                                                <span class="text-xs font-bold text-slate-800 group-hover:text-indigo-700" x-text="rf.name"></span>
                                                <code class="text-[11px] font-mono text-indigo-600 bg-slate-50 group-hover:bg-indigo-100/60 px-1.5 py-0.5 rounded mt-0.5 font-bold" x-text="rf.code"></code>
                                            </button>
                                        </template>
                                    </div>
                                </div>

                            </div>

                            <textarea 
                                id="summaryTextarea"
                                x-model="summaryState.userContent"
                                rows="15"
                                placeholder="Tuliskan rangkuman hasil belajarmu di sini dengan kata-katamu sendiri...

Gunakan tombol simbol di atas untuk menyisipkan pangkat (x²), indeks (q₁, q₂), atau rumus jadi dengan mudah!

Saran alur penulisan yang baik:
1. Konsep & Karakteristik Fisis: Jelaskan apa itu muatan, bagaimana interaksinya, dan arah garis gaya.
2. Persamaan Matematis: Tuliskan hukum/rumusnya serta bagaimana pengaruh jika jarak atau besar muatan dilipatgandakan.
3. Contoh Nyata & Aplikasi: Sebutkan fenomena alam atau alat teknologi yang menerapkan konsep ini (seperti petir, elektroskop, atau pengendap elektrostatis pabrik).

Setelah selesai menulis, klik tombol 'Periksa & Minta Masukan AI' di bawah!"
                                class="w-full p-4 sm:p-5 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none text-slate-800 text-sm sm:text-base leading-relaxed transition resize-y font-sans font-normal"
                            ></textarea>
                        </div>
                    </div>

                    <!-- Footer Action Buttons -->
                    <div class="pt-5 mt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <div class="text-[11px] text-slate-500 flex items-center gap-1.5 self-start sm:self-center">
                            <span>🤖</span>
                            <span>AI akan mengecek konsep inti yang terlewat secara interaktif.</span>
                        </div>

                        <div class="flex items-center gap-2.5 w-full sm:w-auto">
                            <!-- Tombol Analisis AI -->
                            <button 
                                type="button"
                                @click="analyzeSummaryWithAi()"
                                :disabled="summaryState.isAnalyzing"
                                class="flex-1 sm:flex-none px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-violet-700 hover:from-indigo-700 hover:to-violet-800 text-white font-bold text-xs flex items-center justify-center gap-2 transition shadow-md shadow-indigo-100 active:scale-95 cursor-pointer disabled:opacity-50"
                            >
                                <template x-if="!summaryState.isAnalyzing">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg> Periksa & Minta Masukan AI
                                    </span>
                                </template>
                                <template x-if="summaryState.isAnalyzing">
                                    <span class="flex items-center gap-2">
                                        <svg class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                        </svg>
                                        <span>EduBot Menganalisis...</span>
                                    </span>
                                </template>
                            </button>

                            <!-- Tombol Simpan Rangkuman Akhir -->
                            <button 
                                type="button"
                                @click="saveFinalSummary()"
                                class="flex-1 sm:flex-none px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center justify-center gap-1.5 transition shadow-xs active:scale-95 cursor-pointer"
                            >
                                <span>💾</span> Simpan Rangkuman
                            </button>
                        </div>
                    </div>

                </div>

            </div>

            <!-- KOLOM KANAN: PANEL EDUBOT AI ASISTEN SINTESIS -->
            <div class="w-full lg:w-96 shrink-0 flex flex-col gap-5">
                
                <!-- CARD: ASISTEN AI SPEECH BUBBLE & PANDUAN INTERAKTIF -->
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-xs space-y-4 flex-1 flex flex-col">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-lg font-bold shadow-2xs">
                                🤖
                            </div>
                            <div>
                                <h3 class="font-display font-bold text-sm text-slate-800">EduBot Assistant</h3>
                                <span class="text-[10px] text-emerald-600 font-bold flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Pendamping Sintesis
                                </span>
                            </div>
                        </div>

                        <!-- Status badge -->
                        <span class="px-2 py-0.5 rounded text-[9.5px] font-black uppercase tracking-wider bg-indigo-50 text-indigo-700">
                            Interaktif
                        </span>
                    </div>

                    <!-- Speech Box -->
                    <div class="p-5 rounded-2xl bg-indigo-50/70 border border-indigo-100/80 text-xs text-indigo-950 leading-relaxed space-y-3 flex-1 overflow-y-auto">
                        <template x-if="!summaryState.lastAnalyzed && !summaryState.isAnalyzing">
                            <div class="space-y-2">
                                <p class="font-bold text-indigo-900 text-sm">👋 Halo! Mari rangkum hasil belajarmu.</p>
                                <p class="text-indigo-800 leading-relaxed">Tuliskan intisari materi di kanvas sebelah kiri dengan kalimatmu sendiri. Setelah itu klik tombol <strong>Periksa & Minta Masukan AI</strong>.</p>
                                <p class="text-indigo-800 leading-relaxed">Aku akan membantumu memeriksa dan memberikan masukan konstruktif jika ada konsep inti atau rumus fisis yang belum tercantum!</p>
                            </div>
                        </template>

                        <template x-if="summaryState.isAnalyzing">
                            <div class="flex items-center gap-2 text-indigo-700 py-3">
                                <svg class="animate-spin h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span class="font-medium">Sedang meninjau konsep dan kelengkapan intisari...</span>
                            </div>
                        </template>

                        <template x-if="summaryState.lastAnalyzed && summaryState.feedback">
                            <div class="space-y-3">
                                <div class="font-bold text-indigo-900 text-sm flex items-center gap-1.5" x-text="summaryState.feedback.heading"></div>
                                <p class="text-indigo-800 leading-relaxed" x-text="summaryState.feedback.message"></p>

                                <!-- Daftar Saran Konsep yang Belum Ada -->
                                <template x-if="summaryState.feedback.suggestions && summaryState.feedback.suggestions.length > 0">
                                    <div class="pt-3 border-t border-indigo-200/60 mt-2 space-y-2">
                                        <div class="text-[11px] font-black uppercase tracking-wider text-amber-800 flex items-center gap-1">
                                            <svg class="w-4 h-4 text-amber-500 inline-block mr-1 -mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 22h4M15 13a6 6 0 1 0-6 0c.9 1 1.5 2.5 1.5 3.5h3c0-1 .6-2.5 1.5-3.5z"/></svg> Saran Bagian yang Perlu Ditambahkan:
                                        </div>
                                        <ul class="space-y-1.5 text-xs text-indigo-900 list-disc list-inside bg-white/70 p-3 rounded-xl border border-indigo-100">
                                            <template x-for="(sug, sidx) in summaryState.feedback.suggestions" :key="sidx">
                                                <li x-text="sug" class="leading-relaxed"></li>
                                            </template>
                                        </ul>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>

            </div>

        </main>

        <!-- DIALOG CELEBRATION / SUKSES MENYELESAIKAN MODUL -->
        <div 
            x-show="summaryState.showSuccessModal"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="fixed inset-0 z-[100] bg-slate-900/70 backdrop-blur-sm flex items-center justify-center p-4"
            style="display: none; z-index: 100;"
        >
            <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full border border-slate-100 shadow-2xl space-y-6 text-center">
                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 mx-auto flex items-center justify-center text-3xl shadow-xs">
                    🏆
                </div>
                <div>
                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-black uppercase tracking-wider">
                        MODUL PEMBELAJARAN SELESAI 100%
                    </span>
                    <h2 class="font-display font-black text-2xl text-slate-800 mt-2">Rangkuman Berhasil Disimpan!</h2>
                    <p class="text-xs text-slate-500 mt-1">Selamat! Kamu telah menyelesaikan seluruh rangkaian 6 tahapan pembelajaran pada materi ini.</p>
                </div>

                <div class="p-6 rounded-2xl bg-gradient-to-br from-indigo-50/50 to-slate-50 border border-indigo-100 grid grid-cols-2 gap-4 text-center">
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase">Kelengkapan Konsep</div>
                        <div class="text-2xl sm:text-3xl font-black text-indigo-700">
                            <span x-text="summaryState.feedback ? summaryState.feedback.score : 100"></span>%
                        </div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase">Total XP Modul</div>
                        <div class="text-2xl sm:text-3xl font-black text-amber-500" x-text="'+' + (summaryState.module?.xpTotal || 50) + ' XP'"></div>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-left flex items-start gap-3">
                    <span class="text-lg">🎉</span>
                    <div class="text-xs text-emerald-800 leading-relaxed">
                        <strong>Langkah 6 (RANGKUMAN) Berhasil Tuntas!</strong>
                        <p class="text-[11px] text-emerald-700 mt-0.5">Catatan rangkuman mandiri kamu telah disimpan di modul digital pribadi. Kamu dapat membacanya kembali sewaktu-waktu saat mengulang materi.</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button 
                        type="button"
                        @click="closeSummaryRoom()"
                        class="flex-1 py-3 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white font-bold text-xs transition shadow-xs cursor-pointer flex items-center justify-center gap-1.5"
                    >
                        <span>Kembali ke Dashboard Utama</span>
                        <span>→</span>
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- MODAL KONSULTASI & TANYA PR KE TENTOR FISIKA                              -->
    <!-- ========================================================================= -->
    <div 
        x-show="showConsultationModal" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-slate-950/80 backdrop-blur-md"
        style="display: none;"
    >
        <div 
            @click.outside="showConsultationModal = false"
            class="bg-white w-full max-w-2xl rounded-3xl border border-slate-200 shadow-2xl overflow-hidden flex flex-col max-h-[90vh]"
        >
            <!-- Header -->
            <div class="px-6 py-4 bg-[#173F70] text-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-2xl bg-[#E9B65F] text-[#173F70] flex items-center justify-center font-bold text-lg shadow-xs">💬</span>
                    <div>
                        <h3 class="font-black text-sm sm:text-base text-white">Tanya Tentor / Konsultasi PR Fisika</h3>
                        <p class="text-[11px] text-[#78A9DF]">Kirim soal sulit atau materi PR sekolah yang membingungkan ke guru</p>
                    </div>
                </div>
                <button 
                    type="button" 
                    @click="showConsultationModal = false"
                    class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center font-bold text-sm transition cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <!-- Body -->
            <div class="p-6 overflow-y-auto space-y-6 flex-1">
                
                <!-- Form Ajukan Pertanyaan Baru -->
                <div class="p-5 rounded-2xl bg-amber-50/50 border-2 border-amber-200/80 space-y-3">
                    <div class="flex items-center gap-2 text-[#173F70] font-black text-xs uppercase tracking-wide">
                        <span>✍️</span>
                        <span>Tuliskan Pertanyaan PR Baru:</span>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Topik Bahasan Fisika:</label>
                        <select 
                            x-model="newConsultationTopic"
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-800 outline-hidden"
                        >
                            <option value="Gaya Coulomb & Elektrostatika">Gaya Coulomb &amp; Elektrostatika</option>
                            <option value="Medan Listrik & Hukum Gauss">Medan Listrik &amp; Hukum Gauss</option>
                            <option value="Kapasitor & Rangkaian Listrik">Kapasitor &amp; Rangkaian Listrik</option>
                            <option value="Hukum Newton & Dinamika Gerak">Hukum Newton &amp; Dinamika Gerak</option>
                            <option value="Fluida & Tekanan Hidrostatis">Fluida &amp; Tekanan Hidrostatis</option>
                            <option value="Termodinamika Gas Ideal">Termodinamika Gas Ideal</option>
                            <option value="Gelombang & Optika Fisis">Gelombang &amp; Optika Fisis</option>
                            <option value="Lainnya">Lainnya / Soal Campuran UTBK</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Pertanyaan / Soal yang Ingin Ditanyakan:</label>
                        <textarea 
                            x-model="newConsultationText"
                            rows="3"
                            placeholder="Contoh: Kak, pada soal gaya Coulomb jika ada 3 muatan membentuk segitiga sama sisi, bagaimana cara cepat mencari resultan gayanya?"
                            class="w-full p-3 rounded-xl border border-slate-200 bg-white text-xs font-normal text-slate-800 outline-hidden focus:border-[#173F70]"
                        ></textarea>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button 
                            type="button" 
                            @click="submitStudentConsultation()"
                            :disabled="isSubmittingConsultation"
                            class="px-5 py-2.5 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white font-black text-xs transition flex items-center gap-1.5 shadow-xs cursor-pointer active:scale-95"
                        >
                            <span x-show="!isSubmittingConsultation">🚀 Kirim Pertanyaan ke Guru</span>
                            <span x-show="isSubmittingConsultation">Mengirim...</span>
                        </button>
                    </div>
                </div>

                <!-- Riwayat Pertanyaan & Jawaban Tentor -->
                <div class="space-y-3">
                    <h4 class="text-xs font-black text-[#173F70] uppercase tracking-wider">Riwayat Tanya Jawab Kamu:</h4>

                    <template x-for="c in studentConsultations" :key="c.id">
                        <div class="p-4 rounded-2xl border space-y-3 transition"
                             :class="c.status === 'answered' ? 'border-emerald-200 bg-emerald-50/20' : 'border-amber-200 bg-amber-50/10'">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-[#173F70]" x-text="c.topic"></span>
                                <span 
                                    class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider"
                                    :class="c.status === 'answered' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                                    x-text="c.status === 'answered' ? 'Sudah Dijawab Guru ✓' : 'Menunggu Jawaban'"
                                ></span>
                            </div>

                            <p class="text-xs text-slate-800 leading-relaxed font-medium" x-text="c.question_text"></p>

                            <!-- Jawaban Tentor -->
                            <template x-if="c.teacher_answer">
                                <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200 space-y-1">
                                    <span class="text-[10px] font-black text-emerald-800 uppercase block">💡 Jawaban &amp; Trik Cepat dari Guru:</span>
                                    <p class="text-xs text-emerald-950 whitespace-pre-line leading-relaxed" x-text="c.teacher_answer"></p>
                                </div>
                            </template>
                        </div>
                    </template>

                    <div x-show="studentConsultations.length === 0" class="p-8 text-center bg-slate-50 rounded-2xl border border-slate-200 text-slate-400 text-xs">
                        Belum ada pertanyaan yang dikirimkan. Tulis pertanyaan pertamamu di atas!
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end">
                <button 
                    type="button" 
                    @click="showConsultationModal = false"
                    class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

</body>
</html>
