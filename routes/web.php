<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('materi.index');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', [App\Http\Controllers\Frontend\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Route untuk materi (public)
Route::get('/materi', [App\Http\Controllers\Frontend\MateriController::class, 'index'])->name('materi.index');
Route::get('/materi/{slug}', [App\Http\Controllers\Frontend\MateriController::class, 'show'])->name('materi.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route untuk progres belajar (hanya Peserta)
    Route::post('/materi/{slug}/selesai', [App\Http\Controllers\Frontend\ProgresBelajarController::class, 'markCompleted'])
        ->name('progres.completed');
    Route::post('/materi/{slug}/batal-selesai', [App\Http\Controllers\Frontend\ProgresBelajarController::class, 'markIncomplete'])
        ->name('progres.incomplete');
});

// Route Admin (hanya Admin) - Frontend Controllers
Route::middleware(['auth', App\Http\Middleware\EnsureUserIsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('materi', [App\Http\Controllers\Frontend\Admin\MateriController::class, 'index'])->name('materi.index');
        Route::get('materi/create', [App\Http\Controllers\Frontend\Admin\MateriController::class, 'create'])->name('materi.create');
        Route::post('materi', [App\Http\Controllers\Frontend\Admin\MateriController::class, 'store'])->name('materi.store');
        Route::get('materi/{id}', [App\Http\Controllers\Frontend\Admin\MateriController::class, 'show'])->name('materi.show');
        Route::get('materi/{id}/edit', [App\Http\Controllers\Frontend\Admin\MateriController::class, 'edit'])->name('materi.edit');
        Route::put('materi/{id}', [App\Http\Controllers\Frontend\Admin\MateriController::class, 'update'])->name('materi.update');
        Route::patch('materi/{id}', [App\Http\Controllers\Frontend\Admin\MateriController::class, 'update'])->name('materi.update');
        Route::post('materi/{id}', [App\Http\Controllers\Frontend\Admin\MateriController::class, 'update'])->name('materi.update');
        Route::delete('materi/{id}', [App\Http\Controllers\Frontend\Admin\MateriController::class, 'destroy'])->name('materi.destroy');
        Route::post('materi/upload-image', [App\Http\Controllers\Frontend\Admin\MateriController::class, 'uploadImage'])->name('materi.upload-image');
        
        Route::get('users', [App\Http\Controllers\Frontend\Admin\UserController::class, 'index'])->name('users.index');
        Route::get('users/{id}/edit', [App\Http\Controllers\Frontend\Admin\UserController::class, 'edit'])->name('users.edit');
        Route::put('users/{id}', [App\Http\Controllers\Frontend\Admin\UserController::class, 'update'])->name('users.update');
        Route::patch('users/{id}', [App\Http\Controllers\Frontend\Admin\UserController::class, 'update'])->name('users.update');
        Route::delete('users/{id}', [App\Http\Controllers\Frontend\Admin\UserController::class, 'destroy'])->name('users.destroy');
    });

require __DIR__.'/auth.php';
