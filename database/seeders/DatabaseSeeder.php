<?php

namespace Database\Seeders;

use App\Models\PhysicsModule;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Master Admin / Tentor Utama
        $admin = User::updateOrCreate(
            ['email' => 'admin@edufisika.id'],
            [
                'name' => 'Tentor Utama EDUfisika',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        // 2. Akun Guru Fisika
        User::updateOrCreate(
            ['email' => 'guru@edufisika.id'],
            [
                'name' => 'Guru Fisika EDUfisika',
                'password' => bcrypt('guru123'),
                'role' => 'teacher',
                'phone' => '081298765432',
            ]
        );

        // 3. Akun Siswa Demo
        User::updateOrCreate(
            ['email' => 'siswa@edufisika.id'],
            [
                'name' => 'Restu Ramadhan',
                'password' => bcrypt('siswa123'),
                'role' => 'student',
                'phone' => '082188997766',
            ]
        );

        // 4. Kurikulum Lengkap 14 Modul Fisika (Persis 4 Rak Kategori)
        $modules = [
            // ==========================================
            // RAK 1: ELEKTROSTATIS & KELISTRIKAN (4 BAB)
            // ==========================================
            [
                'title' => '1. Gaya Coulomb & Interaksi Muatan Titik',
                'slug' => 'gaya-coulomb-interaksi-muatan',
                'shelf' => 'elektrostatis',
                'type' => 'coulomb',
                'category' => 'ELEKTROSTATIS',
                'grade_level' => 'SMA',
                'summary' => 'Interaksi gaya elektrostatik muatan titik positif & negatif, resultan vektor gaya Coulomb pada konfigurasi 2 dimensi, serta hukum kekekalan muatan.',
                'formula_highlight' => 'F = k · (|q₁ · q₂|) / r² | k = 9×10⁹ N·m²/C²',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 45,
                'order' => 1,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => '2. Kuat Medan Listrik & Hukum Gauss',
                'slug' => 'kuat-medan-listrik-hukum-gauss',
                'shelf' => 'elektrostatis',
                'type' => 'field',
                'category' => 'ELEKTROSTATIS',
                'grade_level' => 'SMA',
                'summary' => 'Definisi medan listrik per satuan muatan uji, visualisasi garis medan gaya listrik, fluks listrik, dan kerapatan muatan pada konduktor bola berongga.',
                'formula_highlight' => 'E = k · q / r² | E = F / q₀ | Φ = E · A · cos θ',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 50,
                'order' => 2,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => '3. Potensial Listrik & Kapasitor Keping Sejajar',
                'slug' => 'potensial-listrik-kapasitor',
                'shelf' => 'elektrostatis',
                'type' => 'capacitor',
                'category' => 'ELEKTROSTATIS',
                'grade_level' => 'SMA',
                'summary' => 'Potensial skalar V, energi potensial elektrostatik, kapasitas kapasitor keping sejajar dengan dielektrik, serta susunan seri dan paralel kapasitor.',
                'formula_highlight' => 'V = k · q / r | C = ε₀ · A / d | W = ½ · C · V²',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 55,
                'order' => 3,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => '4. Rangkaian Arus Listrik Searah & Hukum Ohm',
                'slug' => 'rangkaian-listrik-dc-hukum-ohm',
                'shelf' => 'elektrostatis',
                'type' => 'ohm',
                'category' => 'KELISTRIKAN & ARUS',
                'grade_level' => 'SMA',
                'summary' => 'Hambatan kawat penghantar, beda potensial baterai, susunan resistor seri-paralel, dan analisis loop ganda hukum Kirchhoff I & II.',
                'formula_highlight' => 'V = I · R | R = ρ · L / A | ΣE + Σ(I·R) = 0',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 60,
                'order' => 4,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],

            // ==========================================
            // RAK 2: DINAMIKA PARTIKEL & GERAK (4 BAB)
            // ==========================================
            [
                'title' => '1. Hukum Gerak Newton & Diagram Gaya (FBD)',
                'slug' => 'hukum-gerak-newton-diagram-fbd',
                'shelf' => 'dinamika',
                'type' => 'newton',
                'category' => 'DINAMIKA PARTIKEL',
                'grade_level' => 'SMA',
                'summary' => 'Kupas tuntas Hukum I, II, dan III Newton. Menguasai pembuatan Diagram Benda Bebas (Free Body Diagram) untuk memecahkan variasi soal gaya tanpa rumus buta.',
                'formula_highlight' => 'ΣF = m · a | F_aksi = -F_reaksi',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 60,
                'order' => 5,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => '2. Gaya Gesek & Sistem Katrol Majemuk',
                'slug' => 'gaya-gesek-sistem-katrol',
                'shelf' => 'dinamika',
                'type' => 'pulley',
                'category' => 'DINAMIKA PARTIKEL',
                'grade_level' => 'SMA',
                'summary' => 'Analisis koefisien gesek statis & kinetis pada bidang miring serta perhitungan percepatan gerak dan tegangan tali pada sistem katrol bertingkat.',
                'formula_highlight' => 'f_ges = μ · N | a = (ΣF_penggerak) / Σm',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 65,
                'order' => 6,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => '3. Usaha, Energi Kinetik & Teorema Usaha-Energi',
                'slug' => 'usaha-energi-teorema-energi',
                'shelf' => 'dinamika',
                'type' => 'energy',
                'category' => 'DINAMIKA PARTIKEL',
                'grade_level' => 'SMA',
                'summary' => 'Konsep usaha sebagai perubahan energi kinetik, gaya konservatif & non-konservatif, serta hukum kekekalan energi mekanik pada lintasan kompleks.',
                'formula_highlight' => 'W = F · s · cos θ | W_total = ΔE_k | E_m1 = E_m2',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 55,
                'order' => 7,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => '4. Momentum, Impuls & Hukum Kekekalan Tumbukan',
                'slug' => 'momentum-impuls-kekekalan-tumbukan',
                'shelf' => 'dinamika',
                'type' => 'collision',
                'category' => 'DINAMIKA PARTIKEL',
                'grade_level' => 'SMA',
                'summary' => 'Prinsip impuls sebagai perubahan momentum, tumbukan lenting sempurna, lenting sebagian, dan tidak lenting sama sekali dengan koefisien restitusi e.',
                'formula_highlight' => 'p = m · v | I = F · Δt = Δp | e = -(v₂\' - v₁\') / (v₂ - v₁)',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 60,
                'order' => 8,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],

            // ==========================================
            // RAK 3: FLUIDA & TERMODINAMIKA (3 BAB)
            // ==========================================
            [
                'title' => '1. Fluida Statis, Tekanan Hidrostatis & Hukum Pascal',
                'slug' => 'fluida-statis-hidrostatis-pascal',
                'shelf' => 'fluida',
                'type' => 'fluid',
                'category' => 'FLUIDA & TERMODINAMIKA',
                'grade_level' => 'SMA',
                'summary' => 'Konsep tekanan hidrostatis zat cair berbanding lurus dengan kedalaman, prinsip bejana berhubungan, serta transmisi tekanan pada dongkrak hidrolik Pascal.',
                'formula_highlight' => 'P_h = ρ · g · h | P_total = P_0 + ρ·g·h | F₁/A₁ = F₂/A₂',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 50,
                'order' => 9,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => '2. Gaya Apung Hukum Archimedes & Benda Terapung',
                'slug' => 'gaya-apung-hukum-archimedes',
                'shelf' => 'fluida',
                'type' => 'archimedes',
                'category' => 'FLUIDA & TERMODINAMIKA',
                'grade_level' => 'SMA',
                'summary' => 'Penurunan gaya angkat ke atas Archimedes senilai berat fluida yang dipindahkan, serta syarat kondisi terapung, melayang, dan tenggelam.',
                'formula_highlight' => 'F_a = ρ_f · V_celup · g | W_semu = W_udara - F_a',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 50,
                'order' => 10,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => '3. Termodinamika Gas Ideal & Efisiensi Mesin Carnot',
                'slug' => 'termodinamika-gas-ideal-siklus-carnot',
                'shelf' => 'fluida',
                'type' => 'carnot',
                'category' => 'FLUIDA & TERMODINAMIKA',
                'grade_level' => 'UTBK',
                'summary' => 'Empat proses gas ideal (isobarik, isotermal, isokhorik, adiabatik), hukum I Termodinamika (Q = ΔU + W), dan siklus mesin reversibel Carnot.',
                'formula_highlight' => 'Q = ΔU + W | W = P · ΔV | η = (1 - T_c / T_h) × 100%',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 70,
                'order' => 11,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],

            // ==========================================
            // RAK 4: GELOMBANG & OPTIKA (3 BAB)
            // ==========================================
            [
                'title' => '1. Gelombang Mekanik & Karakteristik Gelombang Bunyi',
                'slug' => 'gelombang-mekanik-gelombang-bunyi',
                'shelf' => 'gelombang',
                'type' => 'wave',
                'category' => 'GELOMBANG & OPTIKA',
                'grade_level' => 'SMA',
                'summary' => 'Karakteristik gelombang transversal & longitudinal, cepat rambat gelombang pada dawai (hukum Melde), intensitas dan taraf intensitas bunyi decibel.',
                'formula_highlight' => 'v = λ · f | TI = 10 · log(I / I₀) | I₀ = 10⁻¹² W/m²',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 50,
                'order' => 12,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => '2. Efek Doppler & Resonansi Pipa Organa',
                'slug' => 'efek-doppler-pipa-organa',
                'shelf' => 'gelombang',
                'type' => 'doppler',
                'category' => 'GELOMBANG & OPTIKA',
                'grade_level' => 'SMA',
                'summary' => 'Pergeseran frekuensi bunyi teramati akibat gerak relatif sumber dan pendengar, serta pola harmonik nada dasar & nada atas pipa organa terbuka/tertutup.',
                'formula_highlight' => 'f_p = ((v ± v_p) / (v ∓ v_s)) · f_s',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 55,
                'order' => 13,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => '3. Pembentukan Bayangan Cermin Lengkung & Lensa Tipis',
                'slug' => 'pembentukan-bayangan-cermin-lensa',
                'shelf' => 'gelombang',
                'type' => 'lens',
                'category' => 'GELOMBANG & OPTIKA',
                'grade_level' => 'SMA',
                'summary' => 'Sinar-sinar istimewa pemantulan cermin cekung/cembung, pembiasan lensa tipis, persamaan pembuat lensa Gauss, dan perbesaran bayangan optik.',
                'formula_highlight' => '1/f = 1/s + 1/s\' | M = |s\'/s| = |h\'/h|',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 60,
                'order' => 14,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
        ];

        // Hapus modul lama agar tidak tercampur dan seed kurikulum murni yang tepat
        PhysicsModule::query()->delete();

        foreach ($modules as $mod) {
            PhysicsModule::create($mod);
        }
    }
}
