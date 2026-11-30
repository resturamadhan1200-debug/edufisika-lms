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
        liveSessionsList: {!! json_encode($liveSessions ?? []) !!},
        consultationsList: {!! json_encode($consultations ?? []) !!},
        activeManageModule: null,
        activeManageStep: 'materi', // 'pretest', 'materi', 'video', 'phet', 'latihan', 'posttest', 'rangkuman'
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

        // PhET Simulation Preview Modal
        showPhetModal: false,
        activePhetUrl: '',
        activePhetTitle: '',
        openPhetPreview(url, title = 'Simulasi Virtual Lab PhET') {
            this.activePhetUrl = url || 'https://phet.colorado.edu/sims/html/coulombs-law/latest/coulombs-law_all.html';
            this.activePhetTitle = title;
            this.showPhetModal = true;
        },

        // In-App Toast & Notification State
        toast: {
            show: false,
            message: '',
            type: 'info', // 'info', 'success', 'warning', 'error'
            timer: null
        },
        showToast(message, type = 'info', duration = 3500) {
            if (this.toast.timer) clearTimeout(this.toast.timer);
            this.toast.message = message;
            this.toast.type = type;
            this.toast.show = true;
            this.toast.timer = setTimeout(() => {
                this.toast.show = false;
            }, duration);
        },

        // In-App General Notice / Alert Modal (Pengganti alert browser)
        appNotice: {
            show: false,
            title: '',
            message: '',
            type: 'info', // 'info', 'warning', 'error', 'success'
            confirmText: 'Mengerti',
            onConfirm: null
        },
        showNotice(title, message, type = 'info', confirmText = 'Mengerti', onConfirm = null) {
            this.appNotice = {
                show: true,
                title: title || 'Pemberitahuan',
                message: message || '',
                type: type || 'info',
                confirmText: confirmText || 'Mengerti',
                onConfirm: onConfirm || null
            };
        },
        closeNotice() {
            const cb = this.appNotice.onConfirm;
            this.appNotice.show = false;
            if (typeof cb === 'function') cb();
        },

        // In-App General Confirmation Modal (Pengganti confirm browser)
        appConfirm: {
            show: false,
            title: '',
            message: '',
            type: 'warning', // 'warning', 'danger', 'info'
            confirmText: 'Ya, Lanjutkan',
            cancelText: 'Batal',
            onConfirm: null,
            onCancel: null
        },
        showConfirmModal(title, message, options = {}) {
            this.appConfirm = {
                show: true,
                title: title || 'Konfirmasi Tindakan',
                message: message || '',
                type: options.type || 'warning',
                confirmText: options.confirmText || 'Ya, Lanjutkan',
                cancelText: options.cancelText || 'Batal',
                onConfirm: options.onConfirm || null,
                onCancel: options.onCancel || null
            };
        },
        handleConfirm(result) {
            const cb = result ? this.appConfirm.onConfirm : this.appConfirm.onCancel;
            this.appConfirm.show = false;
            if (typeof cb === 'function') cb();
        },

        // In-App Unfilled Questions Popup Dialog (Khusus Kelola Soal)
        unfilledDialog: {
            show: false,
            unfilledCount: 0,
            unfilledNumbers: [],
            filledCount: 0,
            firstUnfilledIndex: 0
        },
        closeUnfilledDialogAndNavigate() {
            this.unfilledDialog.show = false;
            if (this.unfilledDialog.firstUnfilledIndex >= 0) {
                this.questionStudio.currentQuestionIndex = this.unfilledDialog.firstUnfilledIndex;
            }
        },
        confirmSaveFilledOnly() {
            this.unfilledDialog.show = false;
            this.executeSaveQuestions(true);
        },

        // AI Question Co-Pilot Modal
        showAiModal: false,
        aiLoading: false,
        aiTopic: '',
        aiDifficulty: 'C4',
        aiCount: 3,
        aiGeneratedList: [],
        openAiGenerator() {
            if (this.questionStudio.module) {
                this.aiTopic = this.questionStudio.module.title;
            } else {
                this.aiTopic = 'Gaya Coulomb & Elektrostatika';
            }
            this.aiGeneratedList = [];
            this.showAiModal = true;
        },
        async submitAiGenerator() {
            this.aiLoading = true;
            try {
                const res = await fetch('/admin/ai/generate-questions', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        topic: this.aiTopic,
                        difficulty: this.aiDifficulty,
                        count: this.aiCount
                    })
                });
                const data = await res.json();
                this.aiLoading = false;
                if (data.success) {
                    this.aiGeneratedList = data.questions;
                } else {
                    this.showNotice('AI Co-Pilot', 'Gagal menyusun soal AI: ' + data.message, 'error');
                }
            } catch (e) {
                this.aiLoading = false;
                this.showNotice('AI Co-Pilot', 'Terjadi kesalahan saat memanggil AI Co-Pilot.', 'error');
            }
        },
        applyAiQuestionsToStudio() {
            if (!this.aiGeneratedList || this.aiGeneratedList.length === 0) return;
            this.showConfirmModal(
                'Terapkan Soal AI Co-Pilot',
                'Masukkan ' + this.aiGeneratedList.length + ' butir soal dari AI Co-Pilot ke formulir editor soal?',
                {
                    type: 'info',
                    confirmText: '✨ Ya, Masukkan ke Editor',
                    cancelText: 'Batal',
                    onConfirm: () => {
                        this.questionStudio.questions = JSON.parse(JSON.stringify(this.aiGeneratedList));
                        this.questionStudio.targetCount = this.aiGeneratedList.length;
                        this.questionStudio.currentQuestionIndex = 0;
                        this.showAiModal = false;
                        this.showToast('✨ ' + this.aiGeneratedList.length + ' butir soal AI berhasil dimuat ke editor!', 'success');
                    }
                }
            );
        },

        // Item Analysis & N-Gain Modal
        showAnalysisModal: false,
        analysisLoading: false,
        currentAnalysis: null,
        async openItemAnalysis(mod) {
            if (!mod) return;
            this.analysisLoading = true;
            this.showAnalysisModal = true;
            this.currentAnalysis = null;
            try {
                const res = await fetch(`/admin/modules/${mod.id}/analysis`);
                const data = await res.json();
                this.analysisLoading = false;
                if (data.success) {
                    this.currentAnalysis = data;
                }
            } catch (e) {
                this.analysisLoading = false;
            }
        },

        // Live Class Launcher & Attendance
        async toggleLive(session) {
            try {
                const res = await fetch(`/admin/live-sessions/${session.id}/toggle`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    const idx = this.liveSessionsList.findIndex(s => s.id === session.id);
                    if (idx !== -1) {
                        this.liveSessionsList[idx] = data.session;
                    }
                    this.showToast('🎥 ' + data.message, 'success');
                }
            } catch (e) {
                this.showNotice('Live Session', 'Gagal mengubah status sesi live.', 'error');
            }
        },

        // Consultation Q&A Answer
        activeConsultation: null,
        consultationAnswerText: '',
        isAnswering: false,
        consultationFilter: 'all', // 'all', 'pending', 'answered'
        openAnswerConsultation(c) {
            this.activeConsultation = c;
            this.consultationAnswerText = c.teacher_answer || '';
        },
        async submitConsultationAnswer() {
            if (!this.activeConsultation || !this.consultationAnswerText.trim()) {
                this.showNotice('Jawaban Belum Diisi', 'Mohon ketik pembahasan sebelum mengirim ke siswa.', 'warning');
                return;
            }
            this.isAnswering = true;
            try {
                const res = await fetch(`/admin/consultations/${this.activeConsultation.id}/answer`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        teacher_answer: this.consultationAnswerText
                    })
                });
                const data = await res.json();
                this.isAnswering = false;
                if (data.success) {
                    const idx = this.consultationsList.findIndex(c => c.id === this.activeConsultation.id);
                    if (idx !== -1) {
                        this.consultationsList[idx] = data.consultation;
                    }
                    this.activeConsultation = null;
                    this.consultationAnswerText = '';
                    this.showToast('💬 ' + data.message, 'success');
                }
            } catch (e) {
                this.isAnswering = false;
                this.showNotice('Tanya PR', 'Gagal mengirimkan jawaban ke siswa.', 'error');
            }
        },

        openManageModule(mod, step = 'materi') {
            this.activeManageModule = mod;
            this.activeManageStep = step;
            this.showManageModal = true;
        },

        // =========================================================================
        // STUDIO PENYUSUN & KELOLA SOAL ASESMEN (CP, TP & SOAL CAT)
        // =========================================================================
        questionStudio: {
            active: false,
            module: null,
            assessmentType: 'pretest', // 'pretest' | 'posttest' | 'both'
            step: 1, // 1 = Input CP, TP & Jumlah Soal; 2 = Tulis Soal 1 s/d N
            cp: '',
            tp: '',
            targetCount: 5,
            currentQuestionIndex: 0,
            questions: [],
            isSaving: false,
            saveMessage: '',
            saveSuccess: false
        },

        openQuestionStudio(mod, type = 'pretest') {
            this.questionStudio.module = mod;
            this.questionStudio.assessmentType = type;
            this.questionStudio.step = 1;
            this.questionStudio.cp = mod.cp || this.getDefaultCp(mod);
            this.questionStudio.tp = mod.tp || this.getDefaultTp(mod);
            this.questionStudio.saveMessage = '';
            this.questionStudio.saveSuccess = false;
            
            // Cek apakah sudah ada soal sebelumnya untuk tipe ini di database
            const existing = (type === 'posttest' && mod.posttest_questions && mod.posttest_questions.length > 0)
                ? mod.posttest_questions
                : (mod.pretest_questions && mod.pretest_questions.length > 0 ? mod.pretest_questions : null);

            if (existing && existing.length > 0) {
                this.questionStudio.questions = JSON.parse(JSON.stringify(existing));
                this.questionStudio.targetCount = existing.length;
            } else {
                this.questionStudio.targetCount = 5;
                this.questionStudio.questions = this.generateBlankQuestions(5, mod);
            }
            this.questionStudio.currentQuestionIndex = 0;
            this.questionStudio.active = true;
            this.viewMode = 'question_studio';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        closeQuestionStudio() {
            this.questionStudio.active = false;
            this.viewMode = 'shelf';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        generateBlankQuestions(count, mod) {
            const list = [];
            for (let i = 0; i < count; i++) {
                list.push({
                    number: i + 1,
                    text: '',
                    options: [
                        { key: 'A', text: '' },
                        { key: 'B', text: '' },
                        { key: 'C', text: '' },
                        { key: 'D', text: '' },
                        { key: 'E', text: '' }
                    ],
                    correctKey: 'A',
                    explanation: ''
                });
            }
            return list;
        },

        goToQuestionWriting() {
            if (!this.questionStudio.cp.trim() || !this.questionStudio.tp.trim()) {
                this.showNotice('Lengkapi CP & TP Terlebih Dahulu', 'Silakan lengkapi Capaian Pembelajaran (CP) dan Tujuan Pembelajaran (TP) sebelum melanjutkan penulisan soal.', 'warning');
                return;
            }
            const count = Math.max(1, parseInt(this.questionStudio.targetCount) || 5);
            this.questionStudio.targetCount = count;
            
            if (this.questionStudio.questions.length < count) {
                const diff = count - this.questionStudio.questions.length;
                for (let i = 0; i < diff; i++) {
                    const newNum = this.questionStudio.questions.length + 1;
                    this.questionStudio.questions.push({
                        number: newNum,
                        text: '',
                        options: [
                            { key: 'A', text: '' },
                            { key: 'B', text: '' },
                            { key: 'C', text: '' },
                            { key: 'D', text: '' },
                            { key: 'E', text: '' }
                        ],
                        correctKey: 'A',
                        explanation: ''
                    });
                }
            } else if (this.questionStudio.questions.length > count) {
                this.questionStudio.questions = this.questionStudio.questions.slice(0, count);
            }

            this.questionStudio.questions.forEach((q, idx) => {
                q.number = idx + 1;
            });
            this.questionStudio.step = 2;
            this.questionStudio.currentQuestionIndex = 0;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        addSingleQuestion() {
            const newNum = this.questionStudio.questions.length + 1;
            this.questionStudio.questions.push({
                number: newNum,
                text: '',
                options: [
                    { key: 'A', text: '' },
                    { key: 'B', text: '' },
                    { key: 'C', text: '' },
                    { key: 'D', text: '' },
                    { key: 'E', text: '' }
                ],
                correctKey: 'A',
                explanation: ''
            });
            this.questionStudio.targetCount = this.questionStudio.questions.length;
            this.questionStudio.currentQuestionIndex = newNum - 1;
        },

        removeSingleQuestion(idx) {
            if (this.questionStudio.questions.length <= 1) {
                this.showNotice('Batas Minimum Soal', 'Minimal harus terdapat 1 butir pertanyaan soal asesmen.', 'warning');
                return;
            }
            this.showConfirmModal(
                'Hapus Butir Soal #' + (idx + 1),
                'Apakah Anda yakin ingin menghapus butir soal nomor ' + (idx + 1) + '? Urutan nomor soal setelahnya akan otomatis dirapikan.',
                {
                    type: 'danger',
                    confirmText: '🗑️ Ya, Hapus Soal',
                    cancelText: 'Batal',
                    onConfirm: () => {
                        this.questionStudio.questions.splice(idx, 1);
                        this.questionStudio.questions.forEach((q, i) => {
                            q.number = i + 1;
                        });
                        this.questionStudio.targetCount = this.questionStudio.questions.length;
                        if (this.questionStudio.currentQuestionIndex >= this.questionStudio.questions.length) {
                            this.questionStudio.currentQuestionIndex = Math.max(0, this.questionStudio.questions.length - 1);
                        }
                        this.showToast('Soal nomor ' + (idx + 1) + ' berhasil dihapus', 'info');
                    }
                }
            );
        },

        insertSymbol(symbol) {
            const currentQ = this.questionStudio.questions[this.questionStudio.currentQuestionIndex];
            if (currentQ) {
                currentQ.text = (currentQ.text || '') + symbol;
            }
        },

        getQuestionFilledCount() {
            return this.questionStudio.questions.filter(q => q.text && q.text.trim().length > 0 && q.options && q.options.some(opt => opt.text && opt.text.trim().length > 0)).length;
        },

        async saveQuestionsToDb() {
            const qs = this.questionStudio;
            if (!qs.module) return;

            // Cari soal-soal yang sudah diisi pertanyaan teksnya
            const filledQuestions = qs.questions.filter(q => q.text && q.text.trim().length > 0);

            if (filledQuestions.length === 0) {
                this.showNotice('Pertanyaan Masih Kosong', 'Mohon isi minimal 1 butir pertanyaan soal sebelum menyimpan ke database.', 'warning');
                return;
            }

            // Periksa apakah ada nomor soal yang masih kosong
            const unfilledIndexes = [];
            qs.questions.forEach((q, idx) => {
                if (!q.text || !q.text.trim()) {
                    unfilledIndexes.push(idx + 1);
                }
            });

            if (unfilledIndexes.length > 0) {
                // Tampilkan popup modal in-app modern elegan (bukan alert/confirm browser bawaan)
                this.unfilledDialog = {
                    show: true,
                    unfilledCount: unfilledIndexes.length,
                    unfilledNumbers: unfilledIndexes,
                    filledCount: filledQuestions.length,
                    firstUnfilledIndex: unfilledIndexes[0] - 1
                };
                return;
            }

            // Jika semua sudah terisi lengkap, langsung simpan
            await this.executeSaveQuestions(false);
        },

        async executeSaveQuestions(filterFilledOnly = false) {
            const qs = this.questionStudio;
            let questionsToSave = qs.questions;

            if (filterFilledOnly) {
                questionsToSave = qs.questions.filter(q => q.text && q.text.trim().length > 0);
            }

            // Normalisasi dan re-index nomor soal yang terisi
            questionsToSave.forEach((q, idx) => {
                q.number = idx + 1;
            });

            qs.isSaving = true;
            qs.saveMessage = '';

            try {
                const response = await fetch(`/admin/modules/${qs.module.id}/questions`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        assessment_type: qs.assessmentType,
                        cp: qs.cp,
                        tp: qs.tp,
                        questions: questionsToSave
                    })
                });

                const data = await response.json();
                qs.isSaving = false;

                if (data.success) {
                    // Update state di frontend dengan soal yang valid tersimpan
                    qs.questions = questionsToSave;
                    qs.targetCount = questionsToSave.length;
                    qs.currentQuestionIndex = Math.min(qs.currentQuestionIndex, Math.max(0, questionsToSave.length - 1));

                    qs.saveSuccess = true;
                    qs.saveMessage = data.message || 'Soal berhasil disimpan dan tersambung ke panel murid!';
                    this.showToast('✅ ' + (data.message || 'Soal berhasil disimpan!'), 'success');
                    
                    // Update cache lokal di modulesList
                    const idx = this.modulesList.findIndex(m => m.id === qs.module.id);
                    if (idx !== -1) {
                        this.modulesList[idx] = { ...this.modulesList[idx], ...data.module };
                        qs.module = this.modulesList[idx];
                    }
                    setTimeout(() => {
                        qs.saveSuccess = false;
                    }, 6000);
                } else {
                    this.showNotice('Gagal Menyimpan Soal', data.message || 'Terjadi kesalahan sistem saat menyimpan soal.', 'error');
                }
            } catch (err) {
                qs.isSaving = false;
                this.showNotice('Kesalahan Jaringan', 'Terjadi kesalahan jaringan saat menyimpan soal. Silakan coba lagi.', 'error');
            }
        },

        getDefaultCp(mod) {
            const title = (mod.title || '').toLowerCase();
            const cat = (mod.category || '').toLowerCase();
            if (cat.includes('listrik') || cat.includes('elektro') || title.includes('coulomb')) {
                return 'Peserta didik mampu memahami konsep gaya elektrostatik muatan titik, menganalisis resultan vektor interaksi Coulomb, serta menerapkan prinsip medan dan potensial listrik dalam memecahkan masalah kontekstual berstandar UTBK/SNBT.';
            } else if (cat.includes('dinamika') || cat.includes('gerak') || title.includes('newton')) {
                return 'Peserta didik mampu menerapkan Hukum Gerak Newton, menganalisis diagram benda bebas (Free Body Diagram), serta mengaitkan konsep koefisien gesek dan sistem katrol majemuk.';
            } else if (cat.includes('fluida') || cat.includes('termo')) {
                return 'Peserta didik mampu menganalisis tekanan hidrostatis, menerapkan hukum Archimedes dan bejana berhubungan Pascal, serta mengevaluasi efisiensi siklus termodinamika gas ideal Carnot.';
            } else {
                return 'Peserta didik mampu memahami karakteristik gelombang mekanik dan bunyi, menganalisis pergeseran frekuensi Efek Doppler, serta menerapkan hukum pembiasan lensa pembentukan bayangan optik.';
            }
        },

        getDefaultTp(mod) {
            const title = (mod.title || '').toLowerCase();
            if (title.includes('coulomb')) {
                return '1. Mengidentifikasi sifat interaksi tarik-menarik dan tolak-menolak antar dua muatan titik listrik.\n2. Menghitung besar resultan gaya Coulomb pada sistem muatan segaris dan segitiga sama sisi.\n3. Menentukan posisi titik di mana resultan gaya Coulomb pada muatan uji bernilai nol.';
            } else if (title.includes('medan') || title.includes('gauss')) {
                return '1. Menghitung kuat medan listrik muatan titik di suatu titik uji.\n2. Menerapkan hukum Gauss untuk menentukan fluks listrik pada bola konduktor.\n3. Menganalisis medan listrik homogen antara pelat sejajar.';
            } else if (title.includes('kapasitor') || title.includes('potensial')) {
                return '1. Menghitung beda potensial dan energi yang tersimpan pada kapasitor keping sejajar.\n2. Menganalisis pengaruh bahan dielektrik terhadap nilai kapasitas kapasitor.\n3. Menghitung kapasitas pengganti susunan kapasitor seri dan paralel.';
            } else {
                return '1. Mengidentifikasi parameter besaran fisis konsep materi yang dipelajari.\n2. Menyelesaikan soal hitungan dan analisis konsep HOTS secara terstruktur.\n3. Menginterpretasikan visualisasi grafik dan data fenomena fisika terkait.';
            }
        },

        getCurrentShelf() {
            if (!this.selectedShelf) return null;
            return this.shelves.find(s => s.id === this.selectedShelf) || null;
        },

        getShelfModules(shelfId) {
            if (!shelfId) return [];
            return this.modulesList.filter(m => {
                if (m.shelf) return m.shelf === shelfId;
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
            }).sort((a, b) => (a.order || 0) - (b.order || 0));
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

        <!-- Right: Profil Tentor + Logout -->
        <div class="flex items-center gap-3">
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

                    <!-- Item 5: Tanya PR & Konsultasi Siswa -->
                    <button 
                        @click="activeTab = 'konsultasi'"
                        :class="activeTab === 'konsultasi' ? 'text-white font-bold bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer"
                    >
                        <div class="flex items-center gap-3">
                            <span class="text-sm">💬</span>
                            <span>Tanya PR Siswa (Q&amp;A)</span>
                        </div>
                        <span 
                            class="text-[9px] px-1.5 py-0.5 rounded font-black uppercase font-mono"
                            :class="consultationsList.filter(c => c.status === 'pending').length > 0 ? 'bg-amber-400 text-slate-900 animate-pulse' : 'bg-slate-700 text-slate-300'"
                            x-text="consultationsList.filter(c => c.status === 'pending').length + ' Baru'"
                        ></span>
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

                                <!-- Diagram Fisika Vektor Sesuai Topik (Persis Tampilan Siswa) -->
                                <template x-if="mod.type === 'coulomb'">
                                    <div class="w-full h-full relative bg-gradient-to-tr from-indigo-950 via-[#173F70] to-blue-800 flex items-center justify-center p-2 select-none">
                                        <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                            <path d="M60 60 C 80 30, 120 30, 140 60" stroke="#78A9DF" stroke-width="1.5" stroke-dasharray="3 2"/>
                                            <path d="M60 60 C 80 90, 120 90, 140 60" stroke="#78A9DF" stroke-width="1.5" stroke-dasharray="3 2"/>
                                            <line x1="60" y1="60" x2="140" y2="60" stroke="#78A9DF" stroke-width="1.5"/>
                                            <circle cx="60" cy="60" r="16" fill="#EF4444" stroke="#FFFFFF" stroke-width="2"/>
                                            <text x="54" y="65" fill="#FFFFFF" font-size="16" font-weight="bold">+</text>
                                            <text x="50" y="90" fill="#EF4444" font-size="8" font-weight="bold">+q₁</text>
                                            <circle cx="140" cy="60" r="16" fill="#3B82F6" stroke="#FFFFFF" stroke-width="2"/>
                                            <text x="136" y="64" fill="#FFFFFF" font-size="18" font-weight="bold">-</text>
                                            <text x="134" y="90" fill="#60A5FA" font-size="8" font-weight="bold">-q₂</text>
                                            <line x1="80" y1="60" x2="95" y2="60" stroke="#10B981" stroke-width="2.5"/>
                                            <line x1="120" y1="60" x2="105" y2="60" stroke="#10B981" stroke-width="2.5"/>
                                            <text x="96" y="54" fill="#10B981" font-size="9" font-weight="bold">F</text>
                                        </svg>
                                    </div>
                                </template>

                                <template x-if="mod.type === 'field'">
                                    <div class="w-full h-full relative bg-gradient-to-tr from-sky-950 via-[#173F70] to-indigo-900 flex items-center justify-center p-2 select-none">
                                        <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                            <line x1="100" y1="60" x2="30" y2="60" stroke="#78A9DF" stroke-width="1.5" stroke-dasharray="3 2"/>
                                            <line x1="100" y1="60" x2="170" y2="60" stroke="#78A9DF" stroke-width="1.5" stroke-dasharray="3 2"/>
                                            <line x1="100" y1="60" x2="100" y2="15" stroke="#78A9DF" stroke-width="1.5" stroke-dasharray="3 2"/>
                                            <line x1="100" y1="60" x2="100" y2="105" stroke="#78A9DF" stroke-width="1.5" stroke-dasharray="3 2"/>
                                            <line x1="100" y1="60" x2="50" y2="25" stroke="#78A9DF" stroke-width="1" stroke-dasharray="2 2"/>
                                            <line x1="100" y1="60" x2="150" y2="95" stroke="#78A9DF" stroke-width="1" stroke-dasharray="2 2"/>
                                            <line x1="100" y1="60" x2="150" y2="25" stroke="#78A9DF" stroke-width="1" stroke-dasharray="2 2"/>
                                            <line x1="100" y1="60" x2="50" y2="95" stroke="#78A9DF" stroke-width="1" stroke-dasharray="2 2"/>
                                            <circle cx="100" cy="60" r="38" stroke="#38BDF8" stroke-width="1.5" stroke-dasharray="4 3" fill="none"/>
                                            <text x="108" y="28" fill="#38BDF8" font-size="7" font-weight="bold">Gauss</text>
                                            <circle cx="100" cy="60" r="14" fill="#EF4444" stroke="#FFFFFF" stroke-width="2"/>
                                            <text x="96" y="64" fill="#FFFFFF" font-size="14" font-weight="bold">+</text>
                                            <text x="94" y="85" fill="#F87171" font-size="8" font-weight="bold">+Q</text>
                                            <circle cx="145" cy="60" r="3.5" fill="#E9B65F"/>
                                            <line x1="145" y1="60" x2="178" y2="60" stroke="#10B981" stroke-width="2.5"/>
                                            <text x="168" y="53" fill="#10B981" font-size="8" font-weight="bold">E</text>
                                        </svg>
                                    </div>
                                </template>

                                <template x-if="mod.type === 'capacitor'">
                                    <div class="w-full h-full relative bg-gradient-to-tr from-slate-900 via-blue-950 to-[#173F70] flex items-center justify-center p-2 select-none">
                                        <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                            <rect x="65" y="25" width="10" height="70" rx="2" fill="#EF4444" stroke="#FFFFFF" stroke-width="1.5"/>
                                            <text x="68" y="42" fill="#FFFFFF" font-size="10" font-weight="bold">+</text>
                                            <text x="68" y="62" fill="#FFFFFF" font-size="10" font-weight="bold">+</text>
                                            <text x="68" y="82" fill="#FFFFFF" font-size="10" font-weight="bold">+</text>
                                            <rect x="125" y="25" width="10" height="70" rx="2" fill="#3B82F6" stroke="#FFFFFF" stroke-width="1.5"/>
                                            <text x="128" y="42" fill="#FFFFFF" font-size="12" font-weight="bold">-</text>
                                            <text x="128" y="62" fill="#FFFFFF" font-size="12" font-weight="bold">-</text>
                                            <text x="128" y="82" fill="#FFFFFF" font-size="12" font-weight="bold">-</text>
                                            <line x1="77" y1="40" x2="123" y2="40" stroke="#38BDF8" stroke-width="1.5"/>
                                            <line x1="77" y1="60" x2="123" y2="60" stroke="#10B981" stroke-width="2"/>
                                            <line x1="77" y1="80" x2="123" y2="80" stroke="#38BDF8" stroke-width="1.5"/>
                                            <text x="96" y="54" fill="#10B981" font-size="9" font-weight="bold">E</text>
                                            <line x1="75" y1="102" x2="125" y2="102" stroke="#E9B65F" stroke-width="1.5"/>
                                            <text x="97" y="112" fill="#E9B65F" font-size="8" font-weight="bold">d</text>
                                        </svg>
                                    </div>
                                </template>

                                <template x-if="mod.type === 'ohm'">
                                    <div class="w-full h-full relative bg-gradient-to-tr from-slate-900 via-sky-950 to-[#173F70] flex items-center justify-center p-2 select-none">
                                        <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                            <path d="M40 35 L80 35 L85 28 L95 42 L105 28 L115 42 L120 35 L160 35 L160 85 L110 85" stroke="#38BDF8" stroke-width="2"/>
                                            <path d="M40 35 L40 85 L90 85" stroke="#38BDF8" stroke-width="2"/>
                                            <text x="95" y="22" fill="#E9B65F" font-size="8" font-weight="bold">R = 10 Ω</text>
                                            <line x1="90" y1="78" x2="90" y2="92" stroke="#FFFFFF" stroke-width="3"/>
                                            <line x1="100" y1="81" x2="100" y2="89" stroke="#94A3B8" stroke-width="2"/>
                                            <text x="88" y="103" fill="#FFFFFF" font-size="8" font-weight="bold">V = 12V</text>
                                            <path d="M50 35 L65 35" stroke="#10B981" stroke-width="2"/>
                                            <text x="53" y="28" fill="#10B981" font-size="8" font-weight="bold">I →</text>
                                        </svg>
                                    </div>
                                </template>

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
                                    <div class="w-full h-full relative bg-slate-800 flex items-center justify-center p-2 select-none">
                                        <svg class="w-full h-full" viewBox="0 0 200 120" fill="none">
                                            <path d="M20 100 Q 60 20, 100 60 T 180 30" stroke="#78A9DF" stroke-width="2.5" fill="none"/>
                                            <circle cx="100" cy="60" r="6" fill="#E9B65F"/>
                                            <line x1="20" y1="100" x2="180" y2="100" stroke="#64748B" stroke-width="2"/>
                                            <text x="75" y="112" fill="#78A9DF" font-size="8" font-weight="bold">Modul Fisika</text>
                                        </svg>
                                    </div>
                                </template>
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

                                        <!-- 1. Pretest (Studio Kelola Soal CP/TP) -->
                                        <div 
                                            @click="openQuestionStudio(mod, 'pretest')"
                                            class="p-2.5 rounded-xl border flex items-center justify-between text-xs transition cursor-pointer group/step"
                                            :class="(mod.pretest_questions && mod.pretest_questions.length > 0) ? 'bg-blue-50/70 border-blue-200 text-blue-900' : 'bg-slate-50 hover:bg-slate-100 border-slate-200/80 text-slate-700'"
                                            title="Klik untuk membuka Studio Kelola Soal Pre-Test (CP, TP & Soal CAT)"
                                        >
                                            <span class="font-bold flex items-center gap-2">
                                                <span>📝</span>
                                                <span class="group-hover/step:text-[#173F70]">1. PRE-TEST</span>
                                            </span>
                                            <span 
                                                class="px-2 py-0.5 rounded text-[9.5px] font-black uppercase tracking-wider"
                                                :class="(mod.pretest_questions && mod.pretest_questions.length > 0) ? 'bg-blue-200 text-blue-800' : 'bg-blue-50 text-blue-700 border border-blue-200'"
                                                x-text="(mod.pretest_questions && mod.pretest_questions.length > 0) ? (mod.pretest_questions.length + ' Soal Siap ✓') : 'Kelola Soal ✎'"
                                            ></span>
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

                                        <!-- 4. Lab Virtual PhET -->
                                        <div 
                                            @click="openPhetPreview(mod.phet_url, 'Simulasi PhET: ' + mod.title)"
                                            class="p-2.5 rounded-xl border flex items-center justify-between text-xs transition cursor-pointer group/step"
                                            :class="mod.phet_url ? 'bg-indigo-50/70 border-indigo-200 text-indigo-900' : 'bg-slate-50 border-slate-200 text-slate-700'"
                                            title="Klik untuk membuka & mencoba Virtual Lab Simulasi PhET interaktif"
                                        >
                                            <span class="font-bold flex items-center gap-2">
                                                <span>🧪</span>
                                                <span class="group-hover/step:text-[#173F70]">4. LAB VIRTUAL PhET</span>
                                            </span>
                                            <span 
                                                class="px-2 py-0.5 rounded text-[9.5px] font-black uppercase"
                                                :class="mod.phet_url ? 'bg-indigo-200 text-indigo-800' : 'bg-slate-200 text-slate-700'"
                                                x-text="mod.phet_url ? 'Lab Aktif 🧪' : '+ Pasang Lab'"
                                            ></span>
                                        </div>

                                        <!-- 5. Latihan Soal -->
                                        <div 
                                            @click="openManageModule(mod, 'latihan')"
                                            class="p-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 flex items-center justify-between text-xs transition cursor-pointer group/step"
                                            title="Klik untuk memasukkan soal latihan mandiri HOTS"
                                        >
                                            <span class="font-bold text-slate-700 flex items-center gap-2">
                                                <span>✍️</span>
                                                <span class="group-hover/step:text-[#173F70]">5. LATIHAN HOTS</span>
                                            </span>
                                            <span class="px-2 py-0.5 rounded text-[9.5px] font-black bg-slate-200 text-slate-700 uppercase">
                                                Soal Mandiri ✎
                                            </span>
                                        </div>

                                        <!-- 6. Postes (Studio Kelola Soal Evaluasi) -->
                                        <div 
                                            @click="openQuestionStudio(mod, 'posttest')"
                                            class="p-2.5 rounded-xl border flex items-center justify-between text-xs transition cursor-pointer group/step"
                                            :class="(mod.posttest_questions && mod.posttest_questions.length > 0) ? 'bg-purple-50/70 border-purple-200 text-purple-900' : 'bg-slate-50 hover:bg-slate-100 border-slate-200/80 text-slate-700'"
                                            title="Klik untuk membuka Studio Kelola Soal Post-Test (CP, TP & Evaluasi Akhir)"
                                        >
                                            <span class="font-bold flex items-center gap-2">
                                                <span>🎯</span>
                                                <span class="group-hover/step:text-[#173F70]">6. POST-TEST</span>
                                            </span>
                                            <span 
                                                class="px-2 py-0.5 rounded text-[9.5px] font-black uppercase tracking-wider"
                                                :class="(mod.posttest_questions && mod.posttest_questions.length > 0) ? 'bg-purple-200 text-purple-800' : 'bg-slate-200 text-slate-700'"
                                                x-text="(mod.posttest_questions && mod.posttest_questions.length > 0) ? (mod.posttest_questions.length + ' Soal Siap ✓') : 'Evaluasi Akhir ✎'"
                                            ></span>
                                        </div>

                                        <!-- 7. Rangkuman -->
                                        <div 
                                            @click="openManageModule(mod, 'rangkuman')"
                                            class="p-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 flex items-center justify-between text-xs transition cursor-pointer group/step"
                                            title="Klik untuk memasukkan intisari rangkuman rumus"
                                        >
                                            <span class="font-bold text-slate-700 flex items-center gap-2">
                                                <span>📌</span>
                                                <span class="group-hover/step:text-[#173F70]">7. RANGKUMAN</span>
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
                                        <span>Kelola Isi Materi &amp; Tugas (7 Komponen)</span>
                                    </button>

                                    <div class="flex items-center gap-2">
                                        <button 
                                            type="button"
                                            @click="openItemAnalysis(mod)"
                                            class="flex-1 py-1.5 px-2 bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1 shadow-2xs"
                                            title="Lihat Analisis Tingkat Kesukaran & N-Gain Siswa"
                                        >
                                            <span>📊 Analisis Soal</span>
                                        </button>
                                        <button 
                                            type="button"
                                            @click="openEditModal(mod)"
                                            class="py-1.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition text-center"
                                        >
                                            Edit Bab
                                        </button>
                                        <form 
                                            :action="'/admin/materi/' + mod.id" 
                                            method="POST" 
                                            class="inline-block"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button 
                                                type="button" 
                                                @click="showConfirmModal('Hapus Modul', 'Apakah Anda yakin ingin menghapus modul \'' + (mod.title || '') + '\' dari LMS? Seluruh data asesmen modul ini akan terhapus.', { type: 'danger', confirmText: '🗑️ Ya, Hapus Modul', onConfirm: () => $event.target.closest('form').submit() })"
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

            <!-- ================================================================= -->
            <!-- SUB-VIEW 4: STUDIO PENYUSUN & KELOLA SOAL ASESMEN (CP, TP & SOAL CAT) -->
            <!-- ================================================================= -->
            <div x-show="viewMode === 'question_studio'" class="space-y-6">

                <!-- Header & Navigasi Studio -->
                <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
                    <div class="flex items-center gap-3">
                        <button 
                            type="button" 
                            @click="closeQuestionStudio()"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition cursor-pointer"
                        >
                            <span>←</span>
                            <span>Kembali ke Rak Modul</span>
                        </button>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-md text-[9.5px] font-black uppercase bg-[#173F70] text-white" x-text="questionStudio.module?.category || 'FISIKA'"></span>
                                <span class="text-xs font-bold text-slate-400">• Studio Pembuat Soal Guru</span>
                            </div>
                            <h2 class="font-display font-black text-xl text-[#173F70] leading-tight mt-0.5" x-text="questionStudio.module?.title"></h2>
                        </div>
                    </div>

                    <!-- Indikator Tahap (Step 1 CP/TP vs Step 2 Soal) -->
                    <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-2xl border border-slate-200 text-xs font-bold">
                        <button 
                            type="button"
                            @click="questionStudio.step = 1"
                            :class="questionStudio.step === 1 ? 'bg-[#173F70] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                            class="px-4 py-2 rounded-xl transition flex items-center gap-2 cursor-pointer"
                        >
                            <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-black" :class="questionStudio.step === 1 ? 'bg-[#E9B65F] text-[#173F70]' : 'bg-slate-200 text-slate-600'">1</span>
                            <span>1. CP, TP &amp; Jumlah Soal</span>
                        </button>
                        <button 
                            type="button"
                            @click="goToQuestionWriting()"
                            :class="questionStudio.step === 2 ? 'bg-[#173F70] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                            class="px-4 py-2 rounded-xl transition flex items-center gap-2 cursor-pointer"
                        >
                            <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-black" :class="questionStudio.step === 2 ? 'bg-[#E9B65F] text-[#173F70]' : 'bg-slate-200 text-slate-600'">2</span>
                            <span>2. Penulisan Soal (<span x-text="questionStudio.questions.length"></span> Soal)</span>
                        </button>
                    </div>
                </div>

                <!-- NOTIFIKASI SUKSES DISIMPAN KE SISWA -->
                <div x-show="questionStudio.saveSuccess" x-transition class="p-4 rounded-2xl bg-emerald-500 text-white flex items-center justify-between shadow-md">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">🎉</span>
                        <div>
                            <p class="font-black text-sm" x-text="questionStudio.saveMessage"></p>
                            <p class="text-xs text-emerald-100 mt-0.5">Soal telah otomatis disinkronkan dan dapat langsung dikerjakan oleh siswa pada panel ruang ujian CAT murid.</p>
                        </div>
                    </div>
                    <button type="button" @click="questionStudio.saveSuccess = false" class="text-white hover:text-emerald-200 font-bold text-sm">✕</button>
                </div>

                <!-- ============================================================= -->
                <!-- TAHAP 1: INPUT CP, TP DAN PENENTUAN JUMLAH SOAL               -->
                <!-- ============================================================= -->
                <div x-show="questionStudio.step === 1" class="space-y-6">
                    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
                        
                        <!-- Header Banner Tahap 1 -->
                        <div class="border-b border-slate-100 pb-5">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200">
                                <span>TAHAP 1</span> • STANDAR KURIKULUM &amp; KOMPETENSI
                            </span>
                            <h3 class="font-display font-black text-2xl text-[#173F70] mt-2">
                                Tentukan Capaian Pembelajaran (CP), TP &amp; Jumlah Soal
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 max-w-3xl leading-relaxed">
                                Masukkan target kompetensi Capaian Pembelajaran (CP) dan Tujuan Pembelajaran (TP) yang menjadi acuan penyusunan soal. Soal yang Anda terbitkan akan langsung muncul pada Pre-Test dan Post-Test di panel belajar siswa.
                            </p>
                        </div>

                        <!-- 1. Pilihan Tipe Asesmen -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Tipe Asesmen Untuk Soal Ini:
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <label 
                                    class="p-4 rounded-2xl border-2 transition cursor-pointer flex items-start gap-3"
                                    :class="questionStudio.assessmentType === 'pretest' ? 'border-[#173F70] bg-blue-50/50 shadow-xs' : 'border-slate-200 hover:border-slate-300 bg-white'"
                                >
                                    <input type="radio" name="assessment_target" value="pretest" x-model="questionStudio.assessmentType" class="mt-0.5 text-[#173F70] focus:ring-0">
                                    <div>
                                        <p class="font-bold text-xs text-[#173F70]">1. Pre-Test (Diagnostik Awal)</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Dikerjakan murid sebelum membuka materi untuk menguji pemahaman awal.</p>
                                    </div>
                                </label>

                                <label 
                                    class="p-4 rounded-2xl border-2 transition cursor-pointer flex items-start gap-3"
                                    :class="questionStudio.assessmentType === 'posttest' ? 'border-purple-600 bg-purple-50/50 shadow-xs' : 'border-slate-200 hover:border-slate-300 bg-white'"
                                >
                                    <input type="radio" name="assessment_target" value="posttest" x-model="questionStudio.assessmentType" class="mt-0.5 text-purple-600 focus:ring-0">
                                    <div>
                                        <p class="font-bold text-xs text-purple-900">5. Post-Test (Evaluasi Akhir)</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Dikerjakan murid setelah materi &amp; latihan soal untuk kelulusan bab.</p>
                                    </div>
                                </label>

                                <label 
                                    class="p-4 rounded-2xl border-2 transition cursor-pointer flex items-start gap-3"
                                    :class="questionStudio.assessmentType === 'both' ? 'border-emerald-600 bg-emerald-50/50 shadow-xs' : 'border-slate-200 hover:border-slate-300 bg-white'"
                                >
                                    <input type="radio" name="assessment_target" value="both" x-model="questionStudio.assessmentType" class="mt-0.5 text-emerald-600 focus:ring-0">
                                    <div>
                                        <p class="font-bold text-xs text-emerald-900">Terapkan Keduanya</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Gunakan bank soal yang sama untuk Pre-Test maupun Post-Test bab ini.</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- 2. Capaian Pembelajaran (CP) -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                    Capaian Pembelajaran (CP) Kurikulum Merdeka / Fase F:
                                </label>
                                <button 
                                    type="button" 
                                    @click="questionStudio.cp = getDefaultCp(questionStudio.module)"
                                    class="text-[11px] font-bold text-[#173F70] hover:underline cursor-pointer"
                                >
                                    ⚡ Gunakan Rekomendasi Standar CP Fisika
                                </button>
                            </div>
                            <textarea 
                                x-model="questionStudio.cp"
                                rows="3"
                                placeholder="Contoh: Peserta didik mampu menganalisis interaksi gaya elektrostatik muatan titik..."
                                class="w-full p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden leading-relaxed"
                            ></textarea>
                        </div>

                        <!-- 3. Tujuan Pembelajaran (TP) -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                    Tujuan Pembelajaran (TP) &amp; Indikator Ketercapaian:
                                </label>
                                <button 
                                    type="button" 
                                    @click="questionStudio.tp = getDefaultTp(questionStudio.module)"
                                    class="text-[11px] font-bold text-[#173F70] hover:underline cursor-pointer"
                                >
                                    ⚡ Gunakan Rekomendasi Standar TP Fisika
                                </button>
                            </div>
                            <textarea 
                                x-model="questionStudio.tp"
                                rows="3"
                                placeholder="Contoh: 1. Menganalisis besar gaya Coulomb antara dua muatan titik...&#10;2. Menghitung resultan vektor..."
                                class="w-full p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden leading-relaxed"
                            ></textarea>
                        </div>

                        <!-- 4. Penentuan Jumlah Soal -->
                        <div class="space-y-3 pt-2 border-t border-slate-100">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Tentukan Jumlah Soal Asesmen:
                            </label>
                            
                            <div class="flex flex-wrap items-center gap-3">
                                <button 
                                    type="button"
                                    @click="questionStudio.targetCount = 3"
                                    class="px-4 py-2.5 rounded-xl text-xs font-bold transition border cursor-pointer"
                                    :class="questionStudio.targetCount === 3 ? 'bg-[#173F70] text-white border-[#173F70] shadow-xs' : 'bg-white hover:bg-slate-50 text-slate-700 border-slate-200'"
                                >
                                    3 Soal (Diagnostik Kilat)
                                </button>

                                <button 
                                    type="button"
                                    @click="questionStudio.targetCount = 5"
                                    class="px-4 py-2.5 rounded-xl text-xs font-bold transition border cursor-pointer"
                                    :class="questionStudio.targetCount === 5 ? 'bg-[#173F70] text-white border-[#173F70] shadow-xs' : 'bg-white hover:bg-slate-50 text-slate-700 border-slate-200'"
                                >
                                    ★ 5 Soal (Standar Ujian Modul)
                                </button>

                                <button 
                                    type="button"
                                    @click="questionStudio.targetCount = 10"
                                    class="px-4 py-2.5 rounded-xl text-xs font-bold transition border cursor-pointer"
                                    :class="questionStudio.targetCount === 10 ? 'bg-[#173F70] text-white border-[#173F70] shadow-xs' : 'bg-white hover:bg-slate-50 text-slate-700 border-slate-200'"
                                >
                                    10 Soal (Lengkap / Pendalaman)
                                </button>

                                <div class="flex items-center gap-2 pl-2">
                                    <span class="text-xs text-slate-500 font-bold">Atau Jumlah Kustom:</span>
                                    <input 
                                        type="number" 
                                        min="1" 
                                        max="50" 
                                        x-model.number="questionStudio.targetCount"
                                        class="w-20 p-2 rounded-xl border border-slate-200 text-center text-xs font-bold focus:border-[#173F70] outline-hidden"
                                    />
                                    <span class="text-xs text-slate-500 font-bold">Soal</span>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Action Step 1 -->
                        <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-medium">
                                Siap menulis <strong x-text="questionStudio.targetCount"></strong> butir soal pilihan ganda berbobot UTBK.
                            </span>

                            <button 
                                type="button"
                                @click="goToQuestionWriting()"
                                class="px-6 py-3 rounded-2xl bg-[#173F70] hover:bg-[#0D2545] text-white font-black text-xs transition flex items-center gap-2 shadow-md cursor-pointer active:scale-95"
                            >
                                <span>Mulai Tulis Soal &amp; Pilihan Ganda (Langkah 2)</span>
                                <span>→</span>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- ============================================================= -->
                <!-- TAHAP 2: PENULISAN SOAL & PILIHAN GANDA (1 s/d N)             -->
                <!-- ============================================================= -->
                <div x-show="questionStudio.step === 2" class="space-y-6">
                    
                    <!-- PALETTE NOMOR SOAL NAVIGATOR -->
                    <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs space-y-3">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-black text-[#173F70] uppercase tracking-wider">
                                    Daftar Nomor Soal:
                                </span>
                                <span class="text-[11px] text-slate-500 font-medium" x-text="'(Terisi ' + getQuestionFilledCount() + ' dari ' + questionStudio.questions.length + ' soal)'"></span>
                            </div>

                            <div class="flex items-center gap-2">
                                <button 
                                    type="button" 
                                    @click="openAiGenerator()"
                                    class="px-3 py-1.5 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white text-xs font-black transition flex items-center gap-1.5 shadow-xs cursor-pointer active:scale-95"
                                    title="Generate draf soal & pembahasan fisika otomatis berstandar UTBK dengan AI"
                                >
                                    <span>✨ AI Co-Pilot Draf Soal</span>
                                </button>
                                <button 
                                    type="button" 
                                    @click="openItemAnalysis(questionStudio.module)"
                                    class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 text-xs font-bold transition flex items-center gap-1 cursor-pointer"
                                    title="Lihat Analisis Tingkat Kesukaran & N-Gain Siswa"
                                >
                                    <span>📊 Analisis Soal</span>
                                </button>
                                <button 
                                    type="button" 
                                    @click="addSingleQuestion()"
                                    class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1 cursor-pointer"
                                >
                                    <span>+ Tambah Butir Soal</span>
                                </button>
                                <button 
                                    type="button" 
                                    @click="saveQuestionsToDb()"
                                    :disabled="questionStudio.isSaving"
                                    class="px-4 py-2 rounded-xl bg-[#E9B65F] hover:bg-[#dfaa52] text-[#173F70] text-xs font-black transition flex items-center gap-1.5 shadow-xs cursor-pointer"
                                >
                                    <span x-show="!questionStudio.isSaving">💾 Simpan &amp; Terbitkan Soal</span>
                                    <span x-show="questionStudio.isSaving">Sedang Menyimpan...</span>
                                </button>
                            </div>
                        </div>

                        <!-- Tombol-tombol Nomor Soal -->
                        <div class="flex flex-wrap gap-2 pt-1">
                            <template x-for="(q, qidx) in questionStudio.questions" :key="qidx">
                                <button 
                                    type="button"
                                    @click="questionStudio.currentQuestionIndex = qidx"
                                    class="w-10 h-10 rounded-xl font-bold text-xs transition flex flex-col items-center justify-center relative cursor-pointer"
                                    :class="questionStudio.currentQuestionIndex === qidx 
                                        ? 'bg-[#173F70] text-white ring-2 ring-[#78A9DF] shadow-xs' 
                                        : (q.text && q.text.trim().length > 0 ? 'bg-emerald-50 text-emerald-800 border-2 border-emerald-300 hover:bg-emerald-100' : 'bg-slate-100 hover:bg-slate-200 text-slate-600 border border-slate-200')"
                                >
                                    <span x-text="qidx + 1"></span>
                                    <span 
                                        x-show="q.text && q.text.trim().length > 0" 
                                        class="w-1.5 h-1.5 rounded-full absolute bottom-1"
                                        :class="questionStudio.currentQuestionIndex === qidx ? 'bg-amber-400' : 'bg-emerald-500'"
                                    ></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- FORM DETAIL SOAL AKTIF -->
                    <template x-if="questionStudio.questions[questionStudio.currentQuestionIndex]">
                        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
                            
                            <!-- Header Bar Soal Aktif -->
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <div class="flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-2xl bg-[#173F70] text-white font-black text-base flex items-center justify-center shadow-xs">
                                        <span x-text="questionStudio.currentQuestionIndex + 1"></span>
                                    </span>
                                    <div>
                                        <h4 class="font-display font-black text-lg text-[#173F70]" x-text="'Soal Nomor ' + (questionStudio.currentQuestionIndex + 1) + ' dari ' + questionStudio.questions.length"></h4>
                                        <p class="text-xs text-slate-400">Tulis narasi soal fisika dan 5 pilihan ganda (A s/d E) di bawah ini.</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-slate-500 mr-1">Kunci Jawaban Terpilih:</span>
                                    <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 font-black text-xs flex items-center justify-center border border-emerald-300" x-text="questionStudio.questions[questionStudio.currentQuestionIndex].correctKey"></span>
                                    <button 
                                        type="button" 
                                        @click="removeSingleQuestion(questionStudio.currentQuestionIndex)"
                                        class="p-2 rounded-xl text-rose-500 hover:bg-rose-50 border border-rose-200 transition text-xs font-bold ml-2 cursor-pointer"
                                        title="Hapus soal ini"
                                    >
                                        🗑 Hapus Soal
                                    </button>
                                </div>
                            </div>

                            <!-- 1. Narasi Pertanyaan Soal -->
                            <div class="space-y-2">
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                        Teks Pertanyaan / Soal Fisika:
                                    </label>
                                    
                                    <!-- Toolbar Simbol Cepat Fisika -->
                                    <div class="flex items-center gap-1 flex-wrap">
                                        <span class="text-[10px] text-slate-400 font-bold mr-1">Sisipkan Simbol:</span>
                                        <button type="button" @click="insertSymbol('²')" class="px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-mono font-bold cursor-pointer">²</button>
                                        <button type="button" @click="insertSymbol('³')" class="px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-mono font-bold cursor-pointer">³</button>
                                        <button type="button" @click="insertSymbol('√')" class="px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-mono font-bold cursor-pointer">√</button>
                                        <button type="button" @click="insertSymbol('π')" class="px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-mono font-bold cursor-pointer">π</button>
                                        <button type="button" @click="insertSymbol('θ')" class="px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-mono font-bold cursor-pointer">θ</button>
                                        <button type="button" @click="insertSymbol('µ')" class="px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-mono font-bold cursor-pointer">µ</button>
                                        <button type="button" @click="insertSymbol('λ')" class="px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-mono font-bold cursor-pointer">λ</button>
                                        <button type="button" @click="insertSymbol('Ω')" class="px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-mono font-bold cursor-pointer">Ω</button>
                                        <button type="button" @click="insertSymbol('×10⁹')" class="px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-mono font-bold cursor-pointer">×10⁹</button>
                                        <button type="button" @click="insertSymbol('<strong>teks tebal</strong>')" class="px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-mono cursor-pointer">&lt;b&gt;</button>
                                    </div>
                                </div>

                                <textarea 
                                    x-model="questionStudio.questions[questionStudio.currentQuestionIndex].text"
                                    rows="4"
                                    placeholder="Tuliskan narasi pertanyaan soal di sini. Contoh: Dua buah muatan titik q₁ = +4 µC dan q₂ = +9 µC terpisah pada jarak 30 cm di udara. Berapakah besar gaya tolak-menolak Coulomb di antara kedua muatan tersebut? (k = 9×10⁹ N·m²/C²)"
                                    class="w-full p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden leading-relaxed"
                                ></textarea>
                            </div>

                            <!-- 2. Pilihan Ganda (A s/d E) -->
                            <div class="space-y-3 pt-2">
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                        Pilihan Ganda &amp; Kunci Jawaban Benar:
                                    </label>
                                    <span class="text-[11px] text-slate-500 font-medium">
                                        Klik tombol bulat huruf untuk menandai <strong>kunci jawaban yang benar</strong>.
                                    </span>
                                </div>

                                <div class="space-y-2.5">
                                    <template x-for="(opt, optIdx) in questionStudio.questions[questionStudio.currentQuestionIndex].options" :key="opt.key">
                                        <div 
                                            class="flex items-center gap-3 p-3 rounded-2xl border-2 transition"
                                            :class="questionStudio.questions[questionStudio.currentQuestionIndex].correctKey === opt.key ? 'border-emerald-500 bg-emerald-50/50 shadow-xs' : 'border-slate-200 hover:border-slate-300 bg-white'"
                                        >
                                            <!-- Tombol Selector Kunci Benar -->
                                            <button 
                                                type="button"
                                                @click="questionStudio.questions[questionStudio.currentQuestionIndex].correctKey = opt.key"
                                                class="w-8 h-8 rounded-xl font-black text-xs flex items-center justify-center transition shrink-0 cursor-pointer"
                                                :class="questionStudio.questions[questionStudio.currentQuestionIndex].correctKey === opt.key ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'"
                                                :title="'Tandai ' + opt.key + ' sebagai Kunci Jawaban Benar'"
                                            >
                                                <span x-text="opt.key"></span>
                                            </button>

                                            <!-- Input Teks Opsi -->
                                            <input 
                                                type="text" 
                                                x-model="opt.text"
                                                :placeholder="'Tulis pilihan jawaban ' + opt.key + '...'"
                                                class="flex-1 bg-transparent border-none text-xs font-semibold text-slate-800 focus:outline-hidden"
                                            />

                                            <!-- Tag Kunci Jawaban -->
                                            <span 
                                                x-show="questionStudio.questions[questionStudio.currentQuestionIndex].correctKey === opt.key"
                                                class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase tracking-wider shrink-0"
                                            >
                                                KUNCI BENAR ✓
                                            </span>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- 3. Pembahasan & Rumus Cepat (Feedback Siswa) -->
                            <div class="space-y-2 pt-2 border-t border-slate-100">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                    Pembahasan Soal, Langkah Solusi &amp; Rumus Cepat:
                                </label>
                                <textarea 
                                    x-model="questionStudio.questions[questionStudio.currentQuestionIndex].explanation"
                                    rows="3"
                                    placeholder="Tuliskan pembahasan singkat atau rumus cepat. Contoh: Diketahui: q₁ = 4×10⁻⁶ C, q₂ = 9×10⁻⁶ C, r = 0,3 m. Menggunakan F = k·(q₁·q₂)/r² diperoleh F = 3,6 N tolak-menolak."
                                    class="w-full p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-semibold focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden leading-relaxed"
                                ></textarea>
                            </div>

                            <!-- Action Bar Navigasi Antar Soal -->
                            <div class="pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <button 
                                        type="button" 
                                        @click="questionStudio.step = 1"
                                        class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition cursor-pointer"
                                    >
                                        ← Ubah CP &amp; TP
                                    </button>

                                    <button 
                                        type="button" 
                                        @click="questionStudio.currentQuestionIndex = Math.max(0, questionStudio.currentQuestionIndex - 1)"
                                        :disabled="questionStudio.currentQuestionIndex === 0"
                                        class="px-4 py-2.5 rounded-xl border text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"
                                        :class="questionStudio.currentQuestionIndex === 0 ? 'bg-slate-100 text-slate-400 border-slate-200 cursor-not-allowed' : 'bg-white hover:bg-slate-50 text-slate-700 border-slate-200'"
                                    >
                                        <span>← Soal Sebelumnya</span>
                                    </button>
                                </div>

                                <div class="flex items-center gap-2">
                                    <template x-if="questionStudio.currentQuestionIndex < questionStudio.questions.length - 1">
                                        <button 
                                            type="button" 
                                            @click="questionStudio.currentQuestionIndex++"
                                            class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs cursor-pointer"
                                        >
                                            <span>Lanjut ke Soal Nomor <span x-text="questionStudio.currentQuestionIndex + 2"></span></span>
                                            <span>→</span>
                                        </button>
                                    </template>

                                    <button 
                                        type="button" 
                                        @click="saveQuestionsToDb()"
                                        :disabled="questionStudio.isSaving"
                                        class="px-6 py-2.5 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white font-black text-xs transition flex items-center gap-2 shadow-md cursor-pointer active:scale-95"
                                    >
                                        <span x-show="!questionStudio.isSaving">💾 Simpan Seluruh Soal &amp; Terbitkan ke Siswa</span>
                                        <span x-show="questionStudio.isSaving">Menyimpan ke Database...</span>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </template>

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

            <!-- LIVE SESSION LAUNCHER & PRESENSI CONTROL ROOM -->
            <div class="bg-gradient-to-br from-[#173F70] to-[#0D2545] p-6 rounded-3xl text-white shadow-lg space-y-4 border border-[#78A9DF]/30">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-4">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-2xl bg-rose-500/20 text-rose-300 border border-rose-500/30 flex items-center justify-center text-xl">🔴</span>
                        <div>
                            <h4 class="font-black text-base text-white">Live Room Launcher &amp; Generator Presensi Siswa</h4>
                            <p class="text-xs text-slate-300">Aktifkan sesi live agar tautan ruang belajar otomatis muncul di layar murid bersama kode kehadiran 4-digit.</p>
                        </div>
                    </div>
                    <span class="text-xs font-mono text-[#E9B65F] bg-white/10 px-3 py-1 rounded-xl">Otomatis Terhubung ke Siswa</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="session in liveSessionsList" :key="session.id">
                        <div class="bg-white/10 p-5 rounded-2xl border border-white/10 flex flex-col justify-between space-y-3">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full"
                                          :class="session.is_active ? 'bg-rose-500 text-white animate-pulse' : 'bg-white/20 text-slate-300'"
                                          x-text="session.is_active ? '🔴 SEDANG BERLANGSUNG' : 'Belum Dimulai'"></span>
                                    <span class="text-xs font-mono text-[#78A9DF]" x-text="session.session_time"></span>
                                </div>
                                <h5 class="font-black text-sm text-white mt-2" x-text="session.title"></h5>
                                <p class="text-xs text-slate-300 mt-0.5" x-text="'Topik: ' + session.topic"></p>
                            </div>

                            <!-- Kode Presensi & Kehadiran -->
                            <div class="p-3 bg-white/5 rounded-xl border border-white/10 flex items-center justify-between text-xs">
                                <div>
                                    <span class="text-[10px] text-slate-400 block font-bold">KODE PRESENSI SISWA:</span>
                                    <span class="font-mono font-black text-base" :class="session.is_active ? 'text-[#E9B65F] tracking-widest' : 'text-slate-500'" x-text="session.attendance_code || '---'"></span>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] text-slate-400 block font-bold">SISWA HADIR:</span>
                                    <span class="font-black text-emerald-400" x-text="(session.attendees?.length || 0) + ' Siswa Check-in'"></span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                <button 
                                    type="button" 
                                    @click="toggleLive(session)"
                                    class="flex-1 py-2 rounded-xl text-xs font-black transition flex items-center justify-center gap-2 cursor-pointer shadow-xs active:scale-95"
                                    :class="session.is_active ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'bg-[#E9B65F] hover:bg-[#dfaa52] text-[#173F70]'"
                                >
                                    <span x-text="session.is_active ? '⏹️ Tutup Sesi Live' : '🔴 Mulai Sesi Live & Kode Presensi'"></span>
                                </button>
                                <a 
                                    :href="session.meet_url" 
                                    target="_blank"
                                    class="px-3.5 py-2 bg-white/20 hover:bg-white/30 text-white rounded-xl text-xs font-bold transition flex items-center gap-1"
                                    title="Buka Google Meet / Zoom"
                                >
                                    <span>Buka Meet</span>
                                    <span>↗</span>
                                </a>
                            </div>
                        </div>
                    </template>
                </div>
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
                                @click="navigator.clipboard.writeText('{{ $sch['link'] }}'); showToast('📋 Tautan kelas berhasil disalin ke clipboard!', 'success');"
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

        <!-- ===================================================================== -->
        <!-- TAB 5: KOTAK TANYA PR & DISKUSI FISIKA SISWA (Q&A KONSULTASI)         -->
        <!-- ===================================================================== -->
        <div x-show="activeTab === 'konsultasi'" class="space-y-6" style="display: none;">
            
            <!-- Header Tab Konsultasi -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-2xl">💬</span>
                        <h3 class="font-display font-black text-xl text-[#173F70]">Kotak Tanya PR &amp; Konsultasi Soal Sulit Siswa</h3>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Daftar pertanyaan dari siswa bimbel. Berikan pembahasan trik cepat dan rumus praktis agar siswa terbantu.</p>
                </div>
                
                <!-- Filter Status -->
                <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-2xl border border-slate-200 text-xs">
                    <button 
                        type="button"
                        @click="consultationFilter = 'all'"
                        :class="consultationFilter === 'all' ? 'bg-white text-[#173F70] font-black shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3 py-1.5 rounded-xl transition cursor-pointer"
                    >
                        Semua (<span x-text="consultationsList.length"></span>)
                    </button>
                    <button 
                        type="button"
                        @click="consultationFilter = 'pending'"
                        :class="consultationFilter === 'pending' ? 'bg-amber-400 text-slate-900 font-black shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3 py-1.5 rounded-xl transition cursor-pointer flex items-center gap-1.5"
                    >
                        <span>Menunggu</span>
                        <span class="px-1.5 py-0.2 bg-amber-500/30 rounded-full text-[10px]" x-text="consultationsList.filter(c => c.status === 'pending').length"></span>
                    </button>
                    <button 
                        type="button"
                        @click="consultationFilter = 'answered'"
                        :class="consultationFilter === 'answered' ? 'bg-emerald-600 text-white font-black shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3 py-1.5 rounded-xl transition cursor-pointer"
                    >
                        Selesai (<span x-text="consultationsList.filter(c => c.status === 'answered').length"></span>)
                    </button>
                </div>
            </div>

            <!-- List Konsultasi Siswa -->
            <div class="space-y-4">
                <template x-for="(c, cidx) in consultationsList.filter(item => consultationFilter === 'all' ? true : item.status === consultationFilter)" :key="c.id || cidx">
                    <div class="bg-white rounded-3xl p-6 border-2 transition-all space-y-4 shadow-sm"
                         :class="c.status === 'pending' ? 'border-amber-300 bg-amber-50/10' : 'border-slate-200'">
                        
                        <!-- Top Metadata -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-[#173F70] text-white flex items-center justify-center font-bold text-xs shadow-xs">
                                    <span x-text="(c.student_name || 'S').substring(0, 2).toUpperCase()"></span>
                                </div>
                                <div>
                                    <h4 class="font-black text-sm text-slate-900" x-text="c.student_name"></h4>
                                    <p class="text-[11px] text-slate-500" x-text="'Topik: ' + (c.topic || 'Fisika Umum') + ' • ' + (c.created_at ? new Date(c.created_at).toLocaleString('id-ID') : 'Baru saja')"></p>
                                </div>
                            </div>
                            <div>
                                <span 
                                    class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider inline-flex items-center gap-1.5"
                                    :class="c.status === 'pending' ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-emerald-100 text-emerald-800 border border-emerald-300'"
                                >
                                    <span class="w-2 h-2 rounded-full" :class="c.status === 'pending' ? 'bg-amber-500 animate-pulse' : 'bg-emerald-500'"></span>
                                    <span x-text="c.status === 'pending' ? 'Menunggu Pembahasan Guru' : 'Sudah Diberi Jawaban ✓'"></span>
                                </span>
                            </div>
                        </div>

                        <!-- Question Body -->
                        <div class="bg-[#FAF7F2] p-4 rounded-2xl border border-slate-200/80 space-y-2">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wide">Pertanyaan Soal Siswa:</span>
                            <p class="text-xs sm:text-sm text-slate-800 font-medium leading-relaxed whitespace-pre-line" x-text="c.question_text"></p>
                        </div>

                        <!-- Existing Answer -->
                        <template x-if="c.teacher_answer">
                            <div class="bg-emerald-50/70 p-4 rounded-2xl border border-emerald-200 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-black text-emerald-800 uppercase tracking-wide flex items-center gap-1.5">
                                        <span>💡</span>
                                        <span>Pembahasan &amp; Trik Cepat dari Tentor:</span>
                                    </span>
                                    <button 
                                        type="button" 
                                        @click="openAnswerConsultation(c)"
                                        class="text-[11px] font-bold text-emerald-700 hover:text-emerald-900 underline cursor-pointer"
                                    >
                                        Edit Pembahasan
                                    </button>
                                </div>
                                <p class="text-xs sm:text-sm text-emerald-950 font-normal leading-relaxed whitespace-pre-line" x-text="c.teacher_answer"></p>
                            </div>
                        </template>

                        <!-- Answer Input Form (if pending or being answered) -->
                        <div x-show="!c.teacher_answer || (activeConsultation && activeConsultation.id === c.id)" class="pt-2 space-y-3">
                            <label class="block text-xs font-bold text-[#173F70]">
                                Tuliskan Jawaban &amp; Rumus Solusi Cepat:
                            </label>
                            <textarea 
                                x-model="consultationAnswerText"
                                rows="3"
                                placeholder="Tuliskan langkah penyelesaian konsep, trik cepat, dan rumus praktis untuk siswa ini..."
                                class="w-full p-3.5 rounded-2xl border border-slate-200 text-xs text-slate-800 focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden"
                            ></textarea>
                            <div class="flex items-center justify-end gap-2">
                                <button 
                                    type="button" 
                                    @click="activeConsultation = c; submitConsultationAnswer()"
                                    :disabled="isAnswering"
                                    class="px-5 py-2.5 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white font-black text-xs transition flex items-center gap-1.5 shadow-xs cursor-pointer"
                                >
                                    <span x-show="!isAnswering">🚀 Kirim Pembahasan ke Siswa</span>
                                    <span x-show="isAnswering">Mengirim...</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </template>

                <div x-show="consultationsList.length === 0" class="p-12 text-center bg-white rounded-3xl border border-slate-200 text-slate-500 space-y-2">
                    <span class="text-4xl block">🎉</span>
                    <p class="font-bold text-sm text-slate-800">Belum ada pertanyaan PR yang diajukan siswa.</p>
                    <p class="text-xs text-slate-400">Pertanyaan baru dari siswa bimbel akan langsung otomatis muncul di halaman ini.</p>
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

                <!-- 4. Lab PhET -->
                <button 
                    type="button"
                    @click="activeManageStep = 'phet'"
                    :class="activeManageStep === 'phet' ? 'bg-[#173F70] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'"
                    class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 shrink-0 cursor-pointer"
                >
                    <span>🧪</span>
                    <span>4. Lab Virtual PhET</span>
                    <span x-show="activeManageModule?.phet_url" class="w-2 h-2 rounded-full bg-indigo-400"></span>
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

                        <button 
                            type="button" 
                            @click="showManageModal = false; openQuestionStudio(activeManageModule, 'pretest')"
                            class="w-full py-3 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white font-black text-xs transition flex items-center justify-center gap-2 shadow-xs cursor-pointer active:scale-95"
                        >
                            <span>✍️ Buka Studio Pembuat Soal, CP &amp; TP Pre-Test</span>
                            <span>→</span>
                        </button>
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

                <!-- TAB KONTEN 4: LAB VIRTUAL PhET -->
                <div x-show="activeManageStep === 'phet'" class="space-y-4">
                    <div class="bg-indigo-50/70 p-4 rounded-2xl border border-indigo-200 flex items-start gap-3">
                        <span class="text-xl">🧪</span>
                        <div>
                            <h4 class="font-bold text-xs text-indigo-950 uppercase tracking-wide">Tahap 4: Laboratorium Virtual PhET Interactive</h4>
                            <p class="text-xs text-indigo-900 mt-0.5">Siswa dapat langsung mengutak-atik percobaan virtual fisika interaktif (mengubah muatan, jarak, gaya) di dalam aplikasi.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1">Tautan Embed Simulasi PhET (HTML5):</label>
                            <input 
                                type="text" 
                                name="phet_url"
                                id="manage_phet_url"
                                :value="activeManageModule?.phet_url"
                                placeholder="https://phet.colorado.edu/sims/html/.../latest/..._all.html"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs bg-white text-slate-900 focus:border-[#173F70] focus:ring-2 focus:ring-[#78A9DF]/20 outline-hidden font-mono"
                            />
                        </div>

                        <div>
                            <span class="text-[10px] font-bold text-slate-500 uppercase block mb-1.5">Pilih Cepat Simulasi PhET Sesuai Topik:</span>
                            <div class="flex flex-wrap gap-1.5">
                                <button type="button" @click="document.getElementById('manage_phet_url').value = 'https://phet.colorado.edu/sims/html/coulombs-law/latest/coulombs-law_all.html'" class="px-2.5 py-1 bg-white hover:bg-indigo-50 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-bold transition">⚡ Hukum Coulomb</button>
                                <button type="button" @click="document.getElementById('manage_phet_url').value = 'https://phet.colorado.edu/sims/html/charges-and-fields/latest/charges-and-fields_all.html'" class="px-2.5 py-1 bg-white hover:bg-indigo-50 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-bold transition">🧲 Medan &amp; Potensial</button>
                                <button type="button" @click="document.getElementById('manage_phet_url').value = 'https://phet.colorado.edu/sims/html/circuit-construction-kit-dc/latest/circuit-construction-kit-dc_all.html'" class="px-2.5 py-1 bg-white hover:bg-indigo-50 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-bold transition">💡 Rangkaian Listrik DC</button>
                                <button type="button" @click="document.getElementById('manage_phet_url').value = 'https://phet.colorado.edu/sims/html/forces-and-motion-basics/latest/forces-and-motion-basics_all.html'" class="px-2.5 py-1 bg-white hover:bg-indigo-50 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-bold transition">⚖️ Gaya &amp; Gerak Newton</button>
                                <button type="button" @click="document.getElementById('manage_phet_url').value = 'https://phet.colorado.edu/sims/html/under-pressure/latest/under-pressure_all.html'" class="px-2.5 py-1 bg-white hover:bg-indigo-50 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-bold transition">🎈 Tekanan Fluida</button>
                                <button type="button" @click="document.getElementById('manage_phet_url').value = 'https://phet.colorado.edu/sims/html/wave-on-a-string/latest/wave-on-a-string_all.html'" class="px-2.5 py-1 bg-white hover:bg-indigo-50 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-bold transition">🌊 Gelombang Tali</button>
                            </div>
                        </div>

                        <div class="pt-2 flex items-center justify-between">
                            <button 
                                type="button" 
                                @click="openPhetPreview(document.getElementById('manage_phet_url').value || activeManageModule?.phet_url, 'Uji Coba Simulasi: ' + activeManageModule?.title)"
                                class="px-4 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-900 font-bold text-xs rounded-xl transition flex items-center gap-1.5 cursor-pointer"
                            >
                                <span>🧪 Uji Coba Simulasi Langsung</span>
                                <span>↗</span>
                            </button>
                            <span class="text-[11px] text-slate-400">Tekan "Simpan Pembaruan" di bawah untuk menerapkan link ke murid.</span>
                        </div>
                    </div>
                </div>

                <!-- TAB KONTEN 5: LATIHAN SOAL HOTS -->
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

                        <button 
                            type="button" 
                            @click="showManageModal = false; openQuestionStudio(activeManageModule, 'posttest')"
                            class="w-full py-3 rounded-xl bg-purple-700 hover:bg-purple-800 text-white font-black text-xs transition flex items-center justify-center gap-2 shadow-xs cursor-pointer active:scale-95"
                        >
                            <span>🎯 Buka Studio Pembuat Soal, CP &amp; TP Post-Test</span>
                            <span>→</span>
                        </button>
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

                <!-- SECTION: ATTACH LAB VIRTUAL PhET -->
                <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-200/80 space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-indigo-950 font-bold text-xs">
                            <span class="text-base">🧪</span>
                            <span>Simulasi Virtual Lab PhET Interactive (University of Colorado)</span>
                        </div>
                        <span class="text-[10px] font-mono text-indigo-700 bg-indigo-100 px-2 py-0.5 rounded-full font-bold">Laboratorium Digital</span>
                    </div>

                    <div>
                        <label class="block text-[10px] text-indigo-900 uppercase font-bold mb-1">Tautan Embed Simulasi PhET (HTML5)</label>
                        <input 
                            type="text" 
                            name="phet_url" 
                            id="create_phet_url"
                            placeholder="https://phet.colorado.edu/sims/html/.../latest/..._all.html" 
                            class="w-full px-3 py-2 rounded-xl border border-indigo-200 text-xs font-normal text-slate-900 bg-white"
                        />
                    </div>

                    <div>
                        <span class="text-[10px] font-bold text-indigo-900 uppercase block mb-1.5">Pilihan Cepat Simulasi PhET Populer:</span>
                        <div class="flex flex-wrap gap-1.5">
                            <button type="button" onclick="document.getElementById('create_phet_url').value = 'https://phet.colorado.edu/sims/html/coulombs-law/latest/coulombs-law_all.html'" class="px-2.5 py-1 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-bold transition">⚡ Hukum Coulomb</button>
                            <button type="button" onclick="document.getElementById('create_phet_url').value = 'https://phet.colorado.edu/sims/html/charges-and-fields/latest/charges-and-fields_all.html'" class="px-2.5 py-1 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-bold transition">🧲 Medan &amp; Potensial</button>
                            <button type="button" onclick="document.getElementById('create_phet_url').value = 'https://phet.colorado.edu/sims/html/circuit-construction-kit-dc/latest/circuit-construction-kit-dc_all.html'" class="px-2.5 py-1 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-bold transition">💡 Rangkaian Listrik DC</button>
                            <button type="button" onclick="document.getElementById('create_phet_url').value = 'https://phet.colorado.edu/sims/html/forces-and-motion-basics/latest/forces-and-motion-basics_all.html'" class="px-2.5 py-1 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-bold transition">⚖️ Dinamika Gerak Newton</button>
                            <button type="button" onclick="document.getElementById('create_phet_url').value = 'https://phet.colorado.edu/sims/html/under-pressure/latest/under-pressure_all.html'" class="px-2.5 py-1 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-bold transition">🎈 Tekanan Fluida</button>
                            <button type="button" onclick="document.getElementById('create_phet_url').value = 'https://phet.colorado.edu/sims/html/wave-on-a-string/latest/wave-on-a-string_all.html'" class="px-2.5 py-1 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-[10px] font-bold transition">🌊 Gelombang Tali</button>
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

                <!-- Update PhET -->
                <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-200/80 space-y-2">
                    <label class="block text-[11px] font-bold text-indigo-950 uppercase">Ganti / Lampirkan Simulasi PhET</label>
                    <input 
                        type="text" 
                        name="phet_url" 
                        id="edit_phet_url"
                        :value="editingModule?.phet_url"
                        placeholder="https://phet.colorado.edu/sims/html/.../latest/..._all.html" 
                        class="w-full px-3 py-2 rounded-xl border border-indigo-200 text-xs font-normal text-slate-900 bg-white"
                    />
                    <div class="flex flex-wrap gap-1 pt-1">
                        <button type="button" onclick="document.getElementById('edit_phet_url').value = 'https://phet.colorado.edu/sims/html/coulombs-law/latest/coulombs-law_all.html'" class="px-2 py-0.5 bg-white text-indigo-900 border border-indigo-200 rounded text-[9.5px] font-bold">⚡ Coulomb</button>
                        <button type="button" onclick="document.getElementById('edit_phet_url').value = 'https://phet.colorado.edu/sims/html/charges-and-fields/latest/charges-and-fields_all.html'" class="px-2 py-0.5 bg-white text-indigo-900 border border-indigo-200 rounded text-[9.5px] font-bold">🧲 Medan Listrik</button>
                        <button type="button" onclick="document.getElementById('edit_phet_url').value = 'https://phet.colorado.edu/sims/html/circuit-construction-kit-dc/latest/circuit-construction-kit-dc_all.html'" class="px-2 py-0.5 bg-white text-indigo-900 border border-indigo-200 rounded text-[9.5px] font-bold">💡 Rangkaian DC</button>
                        <button type="button" onclick="document.getElementById('edit_phet_url').value = 'https://phet.colorado.edu/sims/html/forces-and-motion-basics/latest/forces-and-motion-basics_all.html'" class="px-2 py-0.5 bg-white text-indigo-900 border border-indigo-200 rounded text-[9.5px] font-bold">⚖️ Newton</button>
                        <button type="button" onclick="document.getElementById('edit_phet_url').value = 'https://phet.colorado.edu/sims/html/under-pressure/latest/under-pressure_all.html'" class="px-2 py-0.5 bg-white text-indigo-900 border border-indigo-200 rounded text-[9.5px] font-bold">🎈 Fluida</button>
                    </div>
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

    <!-- ========================================================================= -->
    

<!-- MODAL 4: VIRTUAL LAB PhET INTERACTIVE SIMULATION PREVIEW                  -->
    <!-- ========================================================================= -->
    <div 
        x-show="showPhetModal" 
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
            @click.away="showPhetModal = false" 
            class="bg-white w-full max-w-5xl rounded-3xl border border-slate-200 shadow-2xl overflow-hidden flex flex-col max-h-[92vh]"
        >
            <!-- Header -->
            <div class="px-6 py-4 bg-[#173F70] text-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center text-lg">🧪</span>
                    <div>
                        <h3 class="font-black text-sm sm:text-base text-white" x-text="activePhetTitle || 'Simulasi Virtual Lab PhET'"></h3>
                        <p class="text-[11px] text-[#78A9DF]">University of Colorado Boulder • Interactive HTML5 Laboratory</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a 
                        :href="activePhetUrl" 
                        target="_blank"
                        class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition flex items-center gap-1"
                        title="Buka Layar Penuh di Tab Baru"
                    >
                        <span>Fullscreen</span>
                        <span>↗</span>
                    </a>
                    <button 
                        type="button" 
                        @click="showPhetModal = false" 
                        class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center font-bold text-sm transition cursor-pointer"
                    >
                        ✕
                    </button>
                </div>
            </div>

            <!-- Frame -->
            <div class="flex-1 bg-slate-900 min-h-[500px]">
                <iframe 
                    :src="activePhetUrl" 
                    class="w-full h-[550px] border-0"
                    allowfullscreen
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                ></iframe>
            </div>

            <!-- Footer -->
            <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
                <span>Siswa dapat bereksperimen langsung di modul ini tanpa instalasi apa pun.</span>
                <button 
                    type="button" 
                    @click="showPhetModal = false"
                    class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-xl font-bold transition cursor-pointer"
                >
                    Tutup Simulasi
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL 5: AI CO-PILOT PEMBUAT DRAF SOAL HOTS & PEMBAHASAN UTBK             -->
    <!-- ========================================================================= -->
    <div 
        x-show="showAiModal" 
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
            @click.away="showAiModal = false" 
            class="bg-white w-full max-w-4xl rounded-3xl border border-slate-200 shadow-2xl overflow-hidden flex flex-col max-h-[92vh]"
        >
            <!-- Header AI -->
            <div class="px-6 py-4 bg-gradient-to-r from-purple-700 via-indigo-700 to-[#173F70] text-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-2xl bg-white/20 flex items-center justify-center text-xl shadow-xs">✨</span>
                    <div>
                        <h3 class="font-black text-sm sm:text-base text-white">AI Co-Pilot: Generator Soal HOTS &amp; Pembahasan UTBK</h3>
                        <p class="text-[11px] text-purple-200">Asisten cerdas perancang draf soal kurikulum fisika standar SNBT</p>
                    </div>
                </div>
                <button 
                    type="button" 
                    @click="showAiModal = false" 
                    class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center font-bold text-sm transition cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <!-- Parameters -->
            <div class="p-6 bg-purple-50/40 border-b border-purple-100 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[10px] font-black uppercase text-purple-900 tracking-wider mb-1">Topik Fisika / Sub-Bab</label>
                    <input 
                        type="text" 
                        x-model="aiTopic"
                        placeholder="Contoh: Hukum Coulomb, Medan Listrik..."
                        class="w-full px-3 py-2 rounded-xl border border-purple-200 bg-white text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-purple-400 outline-hidden"
                    />
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-purple-900 tracking-wider mb-1">Level Kesulitan Kognitif</label>
                    <select 
                        x-model="aiDifficulty"
                        class="w-full px-3 py-2 rounded-xl border border-purple-200 bg-white text-xs font-bold text-slate-800 focus:ring-2 focus:ring-purple-400 outline-hidden"
                    >
                        <option value="C3">C3 - Penerapan Rumus &amp; Konsep</option>
                        <option value="C4" selected>C4 - Analisis HOTS Standar UTBK</option>
                        <option value="C5">C5 - Evaluasi Kritis &amp; Variabel Jamak</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-purple-900 tracking-wider mb-1">Jumlah Butir Soal</label>
                    <div class="flex items-center gap-2">
                        <select 
                            x-model="aiCount"
                            class="flex-1 px-3 py-2 rounded-xl border border-purple-200 bg-white text-xs font-bold text-slate-800 focus:ring-2 focus:ring-purple-400 outline-hidden"
                        >
                            <option value="1">1 Butir Soal</option>
                            <option value="2">2 Butir Soal</option>
                            <option value="3" selected>3 Butir Soal</option>
                            <option value="5">5 Butir Soal</option>
                        </select>
                        <button 
                            type="button"
                            @click="submitAiGenerator()"
                            :disabled="aiLoading"
                            class="px-4 py-2 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-black text-xs transition flex items-center gap-1.5 shadow-xs cursor-pointer active:scale-95"
                        >
                            <span x-show="!aiLoading">⚡ Generate</span>
                            <span x-show="aiLoading">Menyusun...</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Result Body -->
            <div class="p-6 overflow-y-auto space-y-4 flex-1 max-h-[50vh]">
                <div x-show="aiLoading" class="py-12 text-center space-y-3">
                    <div class="w-10 h-10 border-4 border-purple-200 border-t-purple-600 rounded-full animate-spin mx-auto"></div>
                    <p class="text-xs font-bold text-purple-900">AI Co-Pilot sedang merumuskan draf soal dan langkah pembahasannya...</p>
                </div>

                <div x-show="!aiLoading && aiGeneratedList.length === 0" class="py-12 text-center text-slate-400 space-y-2">
                    <span class="text-4xl block">✨</span>
                    <p class="font-bold text-sm text-slate-700">Siap Menyusun Draf Soal Otomatis</p>
                    <p class="text-xs text-slate-500">Klik tombol "Generate" di atas untuk menghasilkan soal berstandar UTBK lengkap dengan opsi A-E dan pembahasannya.</p>
                </div>

                <template x-for="(q, idx) in aiGeneratedList" :key="idx">
                    <div class="p-5 rounded-2xl bg-white border-2 border-purple-200 shadow-xs space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-black text-xs text-purple-900 bg-purple-100 px-3 py-1 rounded-full" x-text="'Soal #' + (idx + 1) + ' (' + aiDifficulty + ' HOTS)'"></span>
                            <span class="text-xs font-mono font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full" x-text="'Kunci: Opsi ' + q.correctKey"></span>
                        </div>
                        <p class="text-xs sm:text-sm font-semibold text-slate-900 leading-relaxed" x-text="q.text"></p>
                        
                        <!-- Pilihan Jawaban -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                            <template x-for="opt in q.options" :key="opt.key">
                                <div class="p-2.5 rounded-xl border text-xs flex items-center gap-2"
                                     :class="opt.key === q.correctKey ? 'border-emerald-300 bg-emerald-50 text-emerald-950 font-bold' : 'border-slate-200 bg-slate-50 text-slate-700'">
                                    <span class="w-5 h-5 rounded-lg flex items-center justify-center text-[10px] font-black"
                                          :class="opt.key === q.correctKey ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700'"
                                          x-text="opt.key"></span>
                                    <span x-text="opt.text"></span>
                                </div>
                            </template>
                        </div>

                        <!-- Pembahasan -->
                        <div class="p-3 bg-purple-50/60 rounded-xl border border-purple-100 text-[11px] text-purple-950 leading-relaxed">
                            <strong class="font-bold block text-purple-900 mb-0.5">Langkah Pembahasan &amp; Trik Cepat:</strong>
                            <span x-text="q.explanation"></span>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Footer AI -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                <span class="text-xs text-slate-500" x-text="aiGeneratedList.length > 0 ? (aiGeneratedList.length + ' butir soal berhasil dirumuskan.') : 'Pilih topik dan klik generate.'"></span>
                <div class="flex items-center gap-2">
                    <button 
                        type="button" 
                        @click="showAiModal = false"
                        class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-xl font-bold text-xs transition cursor-pointer"
                    >
                        Tutup
                    </button>
                    <button 
                        type="button" 
                        x-show="aiGeneratedList.length > 0"
                        @click="applyAiQuestionsToStudio()"
                        class="px-5 py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-black text-xs rounded-xl transition flex items-center gap-1.5 shadow-md cursor-pointer active:scale-95"
                    >
                        <span>📥 Masukkan Seluruh Soal ke Studio</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL 6: ANALISIS BUTIR SOAL, DISTRAKTOR & EFEKTIVITAS N-GAIN             -->
    <!-- ========================================================================= -->
    <div 
        x-show="showAnalysisModal" 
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
            @click.away="showAnalysisModal = false" 
            class="bg-white w-full max-w-4xl rounded-3xl border border-slate-200 shadow-2xl overflow-hidden flex flex-col max-h-[92vh]"
        >
            <!-- Header -->
            <div class="px-6 py-4 bg-[#173F70] text-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-2xl bg-amber-400 text-[#173F70] flex items-center justify-center font-black text-lg shadow-xs">📊</span>
                    <div>
                        <h3 class="font-black text-sm sm:text-base text-white">Analisis Butir Soal &amp; Skor Efektivitas Belajar (N-Gain)</h3>
                        <p class="text-[11px] text-[#78A9DF]" x-text="'Modul: ' + (currentAnalysis?.module_title || 'Evaluasi Asesmen')"></p>
                    </div>
                </div>
                <button 
                    type="button" 
                    @click="showAnalysisModal = false" 
                    class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center font-bold text-sm transition cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <!-- N-Gain Metrics Card -->
            <div class="p-6 bg-slate-50 border-b border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-4 rounded-2xl border border-slate-200 text-center shadow-xs">
                    <span class="text-[10px] font-black text-slate-500 uppercase tracking-wider block">Rata-rata Pre-Test</span>
                    <span class="text-2xl font-black text-blue-800" x-text="(currentAnalysis?.pretest_avg || 45) + ' / 100'"></span>
                    <p class="text-[10px] text-slate-400 mt-0.5">Pemahaman awal sebelum materi</p>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200 text-center shadow-xs">
                    <span class="text-[10px] font-black text-slate-500 uppercase tracking-wider block">Rata-rata Post-Test</span>
                    <span class="text-2xl font-black text-emerald-700" x-text="(currentAnalysis?.posttest_avg || 84.5) + ' / 100'"></span>
                    <p class="text-[10px] text-slate-400 mt-0.5">Evaluasi akhir kelulusan bab</p>
                </div>
                <div class="bg-gradient-to-br from-amber-50 to-amber-100/80 p-4 rounded-2xl border border-amber-200 text-center shadow-xs">
                    <span class="text-[10px] font-black text-amber-900 uppercase tracking-wider block">Indeks Efektivitas N-Gain</span>
                    <div class="flex items-center justify-center gap-2 mt-0.5">
                        <span class="text-2xl font-black text-[#173F70]" x-text="currentAnalysis?.n_gain || '0.72'"></span>
                        <span class="px-2 py-0.5 bg-[#173F70] text-[#E9B65F] rounded-full text-[10px] font-black" x-text="currentAnalysis?.n_gain_category || 'Tinggi'"></span>
                    </div>
                    <p class="text-[10px] text-amber-800 mt-0.5 font-semibold">Metode pembelajaran sangat efektif!</p>
                </div>
            </div>

            <!-- Table of Item Analysis -->
            <div class="p-6 overflow-y-auto space-y-4 flex-1 max-h-[50vh]">
                <div x-show="analysisLoading" class="py-12 text-center">
                    <div class="w-8 h-8 border-4 border-slate-300 border-t-[#173F70] rounded-full animate-spin mx-auto"></div>
                    <p class="text-xs text-slate-500 mt-2">Menghitung daya beda dan tingkat kesukaran soal...</p>
                </div>

                <div x-show="!analysisLoading">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase text-[10px]">
                                <th class="pb-3 w-12">No</th>
                                <th class="pb-3">Teks Pertanyaan</th>
                                <th class="pb-3 text-center w-16">Kunci</th>
                                <th class="pb-3 text-center w-28">Kesukaran</th>
                                <th class="pb-3 w-36">Distribusi Pengecoh</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="item in currentAnalysis?.item_analysis || []" :key="item.number">
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-3 font-bold text-slate-900" x-text="'#' + item.number"></td>
                                    <td class="py-3 pr-4">
                                        <p class="font-medium text-slate-800" x-text="item.text"></p>
                                        <p class="text-[10px] text-amber-700 italic mt-0.5" x-text="'Catatan: ' + item.misconception"></p>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 font-black text-xs inline-flex items-center justify-center" x-text="item.correctKey"></span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                                              :class="item.difficulty_percent >= 70 ? 'bg-blue-100 text-blue-800' : (item.difficulty_percent >= 40 ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800')"
                                              x-text="item.difficulty_percent + '% (' + item.difficulty_label + ')'"></span>
                                    </td>
                                    <td class="py-3">
                                        <div class="flex items-center gap-1 font-mono text-[9px]">
                                            <span :class="item.correctKey === 'A' ? 'font-black text-emerald-600' : 'text-slate-400'" x-text="'A:' + (item.distractors?.A || 0) + '%'"></span>
                                            <span :class="item.correctKey === 'B' ? 'font-black text-emerald-600' : 'text-slate-400'" x-text="'B:' + (item.distractors?.B || 0) + '%'"></span>
                                            <span :class="item.correctKey === 'C' ? 'font-black text-emerald-600' : 'text-slate-400'" x-text="'C:' + (item.distractors?.C || 0) + '%'"></span>
                                            <span :class="item.correctKey === 'D' ? 'font-black text-emerald-600' : 'text-slate-400'" x-text="'D:' + (item.distractors?.D || 0) + '%'"></span>
                                            <span :class="item.correctKey === 'E' ? 'font-black text-emerald-600' : 'text-slate-400'" x-text="'E:' + (item.distractors?.E || 0) + '%'"></span>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
                <span>Dihitung otomatis berdasarkan capaian evaluasi pre-test dan post-test siswa bimbel.</span>
                <button 
                    type="button" 
                    @click="showAnalysisModal = false"
                    class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-xl font-bold transition cursor-pointer"
                >
                    Tutup Analisis
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 8. MODAL POPUP: NOTIFIKASI SOAL BELUM LENGKAP (IN-APP MODAL MODERN)       -->
    <!-- ========================================================================= -->
    <div 
        x-show="unfilledDialog.show" 
        x-cloak
        class="fixed inset-0 z-[100] bg-slate-950/75 backdrop-blur-md flex items-center justify-center p-4"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
    >
        <div 
            @click.away="closeUnfilledDialogAndNavigate()" 
            class="bg-white rounded-3xl shadow-2xl border border-slate-200 max-w-lg w-full overflow-hidden text-left relative animate-in fade-in zoom-in-95 duration-200"
        >
            <!-- Top Banner Header -->
            <div class="bg-gradient-to-r from-amber-500/15 via-amber-100/40 to-amber-500/10 border-b border-amber-200/80 px-6 py-5 flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center font-black text-2xl shadow-md shadow-amber-500/30 shrink-0 ring-4 ring-amber-100">
                    ⚠️
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full bg-amber-500 text-slate-950 font-black text-[10px] uppercase tracking-wider">
                            Pemberitahuan
                        </span>
                        <span class="text-[11px] font-bold text-amber-900" x-text="unfilledDialog.unfilledCount + ' Soal Belum Lengkap'"></span>
                    </div>
                    <h3 class="text-lg font-black text-slate-900 tracking-tight mt-1">
                        Ada Soal Yang Masih Kosong
                    </h3>
                    <p class="text-xs text-slate-600 mt-0.5">
                        Draf butir soal berikut belum memiliki isi pertanyaan.
                    </p>
                </div>
                <button 
                    type="button" 
                    @click="closeUnfilledDialogAndNavigate()" 
                    class="w-8 h-8 rounded-xl bg-slate-200/70 hover:bg-slate-300 text-slate-700 flex items-center justify-center font-bold text-xs transition cursor-pointer"
                    title="Tutup & Lengkapi"
                >
                    ✕
                </button>
            </div>

            <!-- Body Details -->
            <div class="p-6 space-y-4">
                <div>
                    <p class="text-xs font-semibold text-slate-700 mb-2">
                        Nomor soal yang masih belum ditulis pertanyaannya:
                    </p>
                    <div class="flex flex-wrap gap-1.5 p-3.5 bg-slate-50 border border-slate-200/80 rounded-2xl max-h-32 overflow-y-auto custom-scroll">
                        <template x-for="num in unfilledDialog.unfilledNumbers" :key="num">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-100 text-amber-900 border border-amber-300 rounded-xl text-xs font-black shadow-2xs">
                                <span>📝</span>
                                <span x-text="'Soal No. ' + num"></span>
                            </span>
                        </template>
                    </div>
                </div>

                <div class="p-4 bg-blue-50/80 border border-blue-200/80 rounded-2xl flex items-start gap-3">
                    <span class="text-lg shrink-0">💡</span>
                    <div class="text-xs text-blue-900 space-y-1">
                        <p class="font-bold text-[#173F70]">
                            Apakah Anda ingin menyimpan <span class="underline text-blue-700" x-text="unfilledDialog.filledCount + ' butir soal'"></span> yang sudah selesai ditulis saja?
                        </p>
                        <p class="text-slate-600 leading-relaxed text-[11px]">
                            Jika disimpan sekarang, butir soal yang masih kosong akan diabaikan dan urutan nomor soal akan otomatis disesuaikan secara berurutan untuk siswa.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-col-reverse sm:flex-row items-center justify-end gap-2.5">
                <button 
                    type="button" 
                    @click="closeUnfilledDialogAndNavigate()" 
                    class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 font-bold text-xs transition flex items-center justify-center gap-2 cursor-pointer shadow-2xs"
                >
                    <span>← Batal &amp; Lengkapi Soal</span>
                </button>
                <button 
                    type="button" 
                    @click="confirmSaveFilledOnly()" 
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-slate-950 font-black text-xs transition shadow-md shadow-amber-500/25 flex items-center justify-center gap-2 cursor-pointer"
                >
                    <span>💾 Ya, Simpan <span x-text="unfilledDialog.filledCount"></span> Soal Saja</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 9. MODAL POPUP: GENERAL NOTICE / ALERT (PENGGANTI ALERT BROWSER)          -->
    <!-- ========================================================================= -->
    <div 
        x-show="appNotice.show" 
        x-cloak
        class="fixed inset-0 z-[110] bg-slate-950/70 backdrop-blur-md flex items-center justify-center p-4"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
    >
        <div 
            @click.away="closeNotice()" 
            class="bg-white rounded-3xl shadow-2xl border border-slate-200 max-w-md w-full overflow-hidden text-left relative p-6 space-y-4"
        >
            <div class="flex items-start gap-4">
                <div 
                    class="w-12 h-12 rounded-2xl flex items-center justify-center font-black text-2xl shrink-0 ring-4 shadow-sm"
                    :class="{
                        'bg-amber-100 text-amber-700 ring-amber-50': appNotice.type === 'warning',
                        'bg-rose-100 text-rose-700 ring-rose-50': appNotice.type === 'error',
                        'bg-emerald-100 text-emerald-700 ring-emerald-50': appNotice.type === 'success',
                        'bg-blue-100 text-blue-700 ring-blue-50': appNotice.type === 'info'
                    }"
                >
                    <span x-text="appNotice.type === 'warning' ? '⚠️' : (appNotice.type === 'error' ? '❌' : (appNotice.type === 'success' ? '✅' : 'ℹ️'))"></span>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-base font-black text-slate-900 tracking-tight" x-text="appNotice.title"></h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed" x-text="appNotice.message"></p>
                </div>
            </div>

            <div class="flex items-center justify-end pt-2">
                <button 
                    type="button" 
                    @click="closeNotice()" 
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#173F70] hover:bg-[#0D2545] text-white font-black text-xs transition shadow-md shadow-[#173F70]/20 cursor-pointer"
                    x-text="appNotice.confirmText || 'Mengerti'"
                >
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 10. MODAL POPUP: GENERAL CONFIRMATION (PENGGANTI CONFIRM BROWSER)         -->
    <!-- ========================================================================= -->
    <div 
        x-show="appConfirm.show" 
        x-cloak
        class="fixed inset-0 z-[110] bg-slate-950/70 backdrop-blur-md flex items-center justify-center p-4"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
    >
        <div 
            @click.away="handleConfirm(false)" 
            class="bg-white rounded-3xl shadow-2xl border border-slate-200 max-w-md w-full overflow-hidden text-left relative p-6 space-y-4"
        >
            <div class="flex items-start gap-4">
                <div 
                    class="w-12 h-12 rounded-2xl flex items-center justify-center font-black text-2xl shrink-0 ring-4 shadow-sm"
                    :class="{
                        'bg-rose-100 text-rose-700 ring-rose-50': appConfirm.type === 'danger',
                        'bg-amber-100 text-amber-700 ring-amber-50': appConfirm.type === 'warning',
                        'bg-blue-100 text-blue-700 ring-blue-50': appConfirm.type === 'info'
                    }"
                >
                    <span x-text="appConfirm.type === 'danger' ? '🗑️' : (appConfirm.type === 'info' ? '💡' : '⚠️')"></span>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-base font-black text-slate-900 tracking-tight" x-text="appConfirm.title"></h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed" x-text="appConfirm.message"></p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button 
                    type="button" 
                    @click="handleConfirm(false)" 
                    class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 font-bold text-xs transition cursor-pointer"
                    x-text="appConfirm.cancelText || 'Batal'"
                >
                </button>
                <button 
                    type="button" 
                    @click="handleConfirm(true)" 
                    class="px-5 py-2.5 rounded-xl font-black text-xs transition shadow-md cursor-pointer"
                    :class="appConfirm.type === 'danger' ? 'bg-rose-600 hover:bg-rose-700 text-white shadow-rose-600/25' : 'bg-[#173F70] hover:bg-[#0D2545] text-[#E9B65F] shadow-[#173F70]/25'"
                    x-text="appConfirm.confirmText || 'Ya, Lanjutkan'"
                >
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 11. TOAST NOTIFICATION: FLOATING POPUP TOP-RIGHT                          -->
    <!-- ========================================================================= -->
    <div 
        x-show="toast.show" 
        x-cloak
        x-transition:enter="transform ease-out duration-300 transition"
        x-transition:enter-start="translate-y-[-20px] opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed top-5 right-5 z-[130] max-w-sm w-full pointer-events-auto"
    >
        <div 
            class="flex items-center gap-3 p-4 rounded-2xl shadow-xl border backdrop-blur-md"
            :class="{
                'bg-emerald-950/90 text-emerald-100 border-emerald-500/30': toast.type === 'success',
                'bg-rose-950/90 text-rose-100 border-rose-500/30': toast.type === 'error',
                'bg-amber-950/90 text-amber-100 border-amber-500/30': toast.type === 'warning',
                'bg-slate-900/90 text-slate-100 border-slate-700/50': toast.type === 'info'
            }"
        >
            <div class="text-lg shrink-0">
                <span x-show="toast.type === 'success'">✅</span>
                <span x-show="toast.type === 'error'">❌</span>
                <span x-show="toast.type === 'warning'">⚠️</span>
                <span x-show="toast.type === 'info'">💡</span>
            </div>
            <div class="flex-1 text-xs font-semibold" x-text="toast.message"></div>
            <button 
                type="button" 
                @click="toast.show = false" 
                class="w-6 h-6 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs font-bold transition cursor-pointer"
            >
                ✕
            </button>
        </div>
    </div>

</body>
</html>
