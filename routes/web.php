<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isTeacher())) {
        return redirect()->route('admin.dashboard');
    }
    
    $modules = \App\Models\PhysicsModule::where('is_published', true)->orderBy('order', 'asc')->get();
    $activeLiveSession = \App\Models\LiveSession::where('is_active', true)->first();
    $myConsultations = \App\Models\StudentConsultation::with('module')
        ->where(function($q) {
            $q->where('user_id', auth()->id())
              ->orWhere('student_name', 'like', '%' . auth()->user()->name . '%');
        })
        ->orderBy('id', 'desc')
        ->get();

    return view('dashboard', compact('modules', 'activeLiveSession', 'myConsultations'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Student Interactive Features
Route::middleware(['auth'])->group(function () {
    Route::post('/student/consultations', [AdminDashboardController::class, 'studentStoreConsultation'])->name('student.consultations.store');
    Route::post('/student/live/check-in', [AdminDashboardController::class, 'studentCheckInLiveSession'])->name('student.live.checkin');
});

// Admin & Teacher Studio Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/materi', [AdminDashboardController::class, 'storeMateri'])->name('materi.store');
    Route::put('/materi/{module}', [AdminDashboardController::class, 'updateMateri'])->name('materi.update');
    Route::delete('/materi/{module}', [AdminDashboardController::class, 'destroyMateri'])->name('materi.destroy');
    Route::post('/modules/{module}/questions', [AdminDashboardController::class, 'saveQuestions'])->name('modules.questions.save');
    Route::get('/modules/{module}/analysis', [AdminDashboardController::class, 'getItemAnalysis'])->name('modules.analysis');
    
    // Live Sessions & Attendance
    Route::post('/live-sessions', [AdminDashboardController::class, 'storeLiveSession'])->name('live.store');
    Route::post('/live-sessions/{session}/toggle', [AdminDashboardController::class, 'toggleLiveSession'])->name('live.toggle');
    
    // Consultation PR Answers
    Route::post('/consultations/{consultation}/answer', [AdminDashboardController::class, 'answerConsultation'])->name('consultations.answer');
    
    // AI Question Generator
    Route::post('/ai/generate-questions', [AdminDashboardController::class, 'aiGenerateQuestions'])->name('ai.questions');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
