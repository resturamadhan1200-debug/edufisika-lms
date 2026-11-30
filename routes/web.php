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
    return view('dashboard', compact('modules'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin & Teacher Studio Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/materi', [AdminDashboardController::class, 'storeMateri'])->name('materi.store');
    Route::put('/materi/{module}', [AdminDashboardController::class, 'updateMateri'])->name('materi.update');
    Route::delete('/materi/{module}', [AdminDashboardController::class, 'destroyMateri'])->name('materi.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
