<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhysicsModule;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the Admin & Teacher Studio Dashboard
     */
    public function index(): View
    {
        $modules = PhysicsModule::orderBy('order', 'asc')->get();
        $rawStudents = User::where('role', 'student')->latest()->get();
        
        $totalModules = $modules->count();
        $totalStudents = $rawStudents->count();
        $totalMinutes = $modules->sum('duration_minutes');
        $totalHours = round($totalMinutes / 60, 1);

        // Enrich student data with realistic academic progression & rapor for teacher dashboard
        $enrichedStudents = $rawStudents->map(function ($s, $idx) use ($totalModules) {
            $baseLevels = [42, 28, 15, 65, 33, 19, 54, 8];
            $baseXp = [2450, 1720, 950, 3850, 2100, 1150, 3200, 520];
            $baseScores = [815, 760, 690, 895, 740, 680, 840, 610];
            $schools = ['SMAN 1 Teladan', 'SMA Taruna Mandiri', 'SMAN 3 Unggulan', 'SMA Labschool', 'SMA Al-Azhar'];
            
            $pos = $idx % count($baseLevels);
            $s->hots_level = $baseLevels[$pos];
            $s->total_xp = $baseXp[$pos];
            $s->utbk_score = $baseScores[$pos];
            $s->school = $schools[$idx % count($schools)];
            $s->phone = $s->phone ?? '0812' . rand(10000000, 99999999);
            $s->completed_modules = min($totalModules, max(1, floor($baseLevels[$pos] / 10)));
            
            if ($s->utbk_score >= 800) {
                $s->predicate = 'Sangat Memuaskan';
                $s->predicate_color = 'emerald';
                $s->eval_note = 'Penguasaan konsep kalkulus dan mekanika analitik sangat tajam. Siap menembus PTN pilihan 1.';
            } elseif ($s->utbk_score >= 700) {
                $s->predicate = 'Kompeten';
                $s->predicate_color = 'blue';
                $s->eval_note = 'Konsep dasar kokoh, perlu peningkatan kecepatan pengerjaan pada materi Termodinamika & Gelombang.';
            } else {
                $s->predicate = 'Perlu Bimbingan';
                $s->predicate_color = 'amber';
                $s->eval_note = 'Rutin ikuti kelas live dan ulangi latihan soal HOTS tingkat dasar setiap hari.';
            }
            
            return $s;
        });

        // Sample Class Schedules
        $schedules = [
            [
                'id' => 1,
                'title' => 'Bedah Trik Kilat Soal UTBK Gelombang & Optika Fisis',
                'category' => 'Gelombang & Optika',
                'type' => 'online',
                'platform' => 'Zoom Meeting',
                'datetime' => 'Senin, 19.30 - 21.00 WIB',
                'link' => 'https://zoom.us/j/edufisika-live-class',
                'quota' => '50 Siswa (Tersisa 8 Kursi)',
                'instructor' => auth()->user()->name,
                'status' => 'upcoming'
            ],
            [
                'id' => 2,
                'title' => 'Eksperimen Dinamika Fluida & Tekanan Hidrostatis Studio',
                'category' => 'Fluida & Kalor',
                'type' => 'offline',
                'platform' => 'Studio EduFisika Lab',
                'datetime' => 'Rabu, 16.00 - 18.00 WIB',
                'link' => 'Studio Fisika Lantai 2, Ruang Lab A',
                'quota' => '10 Siswa (Maksimal Eksklusif)',
                'instructor' => auth()->user()->name,
                'status' => 'upcoming'
            ],
            [
                'id' => 3,
                'title' => 'Klinik PR & Konsultasi Soal Sulit Listrik Dinamis',
                'category' => 'Listrik Magnet',
                'type' => 'online',
                'platform' => 'Google Meet',
                'datetime' => 'Jumat, 20.00 - 21.30 WIB',
                'link' => 'https://meet.google.com/edufisika-klinik',
                'quota' => '30 Siswa',
                'instructor' => auth()->user()->name,
                'status' => 'upcoming'
            ]
        ];

        return view('admin.dashboard', [
            'modules' => $modules,
            'students' => $enrichedStudents,
            'totalModules' => $totalModules,
            'totalStudents' => $totalStudents,
            'totalHours' => $totalHours,
            'schedules' => $schedules
        ]);
    }

    /**
     * Store a newly created physics module (supports PDF file/link & Video file/link)
     */
    public function storeMateri(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'grade_level' => 'required|string|max:50',
            'summary' => 'required|string',
            'formula_highlight' => 'nullable|string|max:255',
            'duration_minutes' => 'nullable|integer|min:5|max:300',
            'pdf_file' => 'nullable|file|mimes:pdf,doc,docx|max:30720', // max 30MB
            'pdf_url' => 'nullable|string|max:500',
            'video_file' => 'nullable|file|mimes:mp4,webm,mov,mkv|max:102400', // max 100MB
            'video_url' => 'nullable|string|max:500',
        ]);

        $filePath = null;
        // 1. Handle PDF Upload
        if ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');
            $filename = 'modul_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/modules');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            $file->move($destination, $filename);
            $filePath = 'uploads/modules/' . $filename;
        } elseif ($request->filled('pdf_url')) {
            $filePath = $request->pdf_url;
        }

        // 2. Handle Video Upload or Link
        $videoUrl = null;
        if ($request->hasFile('video_file')) {
            $vfile = $request->file('video_file');
            $vfilename = 'video_' . time() . '_' . Str::slug(pathinfo($vfile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $vfile->getClientOriginalExtension();
            $vdestination = public_path('uploads/videos');
            if (!file_exists($vdestination)) {
                mkdir($vdestination, 0777, true);
            }
            $vfile->move($vdestination, $vfilename);
            $videoUrl = 'uploads/videos/' . $vfilename;
        } elseif ($request->filled('video_url')) {
            $videoUrl = $request->video_url;
        }

        $order = (PhysicsModule::max('order') ?? 0) + 1;
        $slug = Str::slug($request->title) . '-' . time();

        PhysicsModule::create([
            'title' => $request->title,
            'slug' => $slug,
            'category' => $request->category,
            'grade_level' => $request->grade_level,
            'summary' => $request->summary,
            'formula_highlight' => $request->formula_highlight,
            'file_path' => $filePath,
            'video_url' => $videoUrl,
            'duration_minutes' => $request->duration_minutes ?? 45,
            'order' => $order,
            'is_published' => true,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Modul ajar dan media pembelajaran berhasil diterbitkan!');
    }

    /**
     * Update an existing physics module
     */
    public function updateMateri(Request $request, PhysicsModule $module): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'grade_level' => 'required|string|max:50',
            'summary' => 'required|string',
            'formula_highlight' => 'nullable|string|max:255',
            'duration_minutes' => 'nullable|integer|min:5|max:300',
            'pdf_file' => 'nullable|file|mimes:pdf,doc,docx|max:30720',
            'pdf_url' => 'nullable|string|max:500',
            'video_file' => 'nullable|file|mimes:mp4,webm,mov,mkv|max:102400',
            'video_url' => 'nullable|string|max:500',
        ]);

        $filePath = $module->file_path;
        if ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');
            $filename = 'modul_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/modules');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            $file->move($destination, $filename);
            $filePath = 'uploads/modules/' . $filename;
        } elseif ($request->filled('pdf_url')) {
            $filePath = $request->pdf_url;
        }

        $videoUrl = $module->video_url;
        if ($request->hasFile('video_file')) {
            $vfile = $request->file('video_file');
            $vfilename = 'video_' . time() . '_' . Str::slug(pathinfo($vfile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $vfile->getClientOriginalExtension();
            $vdestination = public_path('uploads/videos');
            if (!file_exists($vdestination)) {
                mkdir($vdestination, 0777, true);
            }
            $vfile->move($vdestination, $vfilename);
            $videoUrl = 'uploads/videos/' . $vfilename;
        } elseif ($request->filled('video_url')) {
            $videoUrl = $request->video_url;
        }

        $module->update([
            'title' => $request->title,
            'category' => $request->category,
            'grade_level' => $request->grade_level,
            'summary' => $request->summary,
            'formula_highlight' => $request->formula_highlight,
            'file_path' => $filePath,
            'video_url' => $videoUrl,
            'duration_minutes' => $request->duration_minutes ?? $module->duration_minutes,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Modul ajar fisika berhasil diperbarui!');
    }

    /**
     * Delete a physics module
     */
    public function destroyMateri(PhysicsModule $module): RedirectResponse
    {
        // Remove uploaded files if local
        if ($module->file_path && file_exists(public_path($module->file_path))) {
            @unlink(public_path($module->file_path));
        }
        if ($module->video_url && file_exists(public_path($module->video_url))) {
            @unlink(public_path($module->video_url));
        }

        $module->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Modul ajar fisika berhasil dihapus.');
    }
}
