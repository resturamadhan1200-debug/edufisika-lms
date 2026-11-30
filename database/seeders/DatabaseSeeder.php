<?php

namespace Database\Seeders;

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
        // 1. Akun Master Admin / Tentor Utama (Untuk Anda mengelola seluruh materi & siswa)
        User::updateOrCreate(
            ['email' => 'admin@edufisika.id'],
            [
                'name' => 'Tentor Utama EDUfisika',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        // 3. Modul & Materi Fisika Awal (Dapat dikelola/ditambah oleh Admin)
        $admin = User::where('email', 'admin@edufisika.id')->first();

        $modules = [
            [
                'title' => 'Kinematika Gerak Lurus & Gerak Parabola',
                'slug' => 'kinematika-gerak-lurus-parabola',
                'category' => 'Mekanika',
                'grade_level' => 'SMA',
                'summary' => 'Memahami vektor posisi, kecepatan sesaat, percepatan, serta analisis gerak peluru dua dimensi tanpa hafalan rumus buta.',
                'formula_highlight' => 'v_t = v_0 + a·t | x = v_0·t + ½a·t²',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 60,
                'order' => 1,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => 'Hukum Dinamika Newton & Gaya Gesek Analitik',
                'slug' => 'hukum-dinamika-newton',
                'category' => 'Mekanika',
                'grade_level' => 'SMA',
                'summary' => 'Diagram benda bebas (Free Body Diagram), hukum aksi-reaksi, gaya tegangan tali pada katrol bertingkat, dan gesekan kinetis.',
                'formula_highlight' => 'ΣF = m · a | f_ges = μ · N',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 75,
                'order' => 2,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => 'Fluida Statis, Tekanan Hidrostatis & Archimedes',
                'slug' => 'fluida-statis-archimedes',
                'category' => 'Fluida & Kalor',
                'grade_level' => 'SMA',
                'summary' => 'Prinsip bejana berhubungan, hukum Pascal pada dongkrak hidrolik, dan gaya apung benda terapung, melayang, dan tenggelam.',
                'formula_highlight' => 'P_h = ρ · g · h | F_a = ρ_f · V_celup · g',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 50,
                'order' => 3,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => 'Termodinamika Gas Ideal & Efisiensi Mesin Carnot',
                'slug' => 'termodinamika-gas-ideal-carnot',
                'category' => 'Fluida & Kalor',
                'grade_level' => 'UTBK',
                'summary' => 'Proses isobarik, isotermal, isokhorik, adiabatik, hukum I Termodinamika (Q = ΔU + W), dan siklus mesin kalor maksimum Carnot.',
                'formula_highlight' => 'η = (1 - T_c / T_h) × 100%',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 90,
                'order' => 4,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
            [
                'title' => 'Rangkaian Listrik Arus Searah & Hukum Kirchhoff',
                'slug' => 'listrik-dc-hukum-kirchhoff',
                'category' => 'Listrik Magnet',
                'grade_level' => 'SMA',
                'summary' => 'Hukum Ohm, hambatan jembatan Wheatstone, analisis loop ganda hukum Kirchhoff I & II, serta energi dan daya listrik terpakai.',
                'formula_highlight' => 'V = I · R | ΣE + Σ(I·R) = 0',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration_minutes' => 65,
                'order' => 5,
                'is_published' => true,
                'created_by' => $admin?->id,
            ],
        ];

        foreach ($modules as $mod) {
            \App\Models\PhysicsModule::updateOrCreate(
                ['slug' => $mod['slug']],
                $mod
            );
        }
    }
}
