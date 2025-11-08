<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\ProgresBelajarController;
use App\Http\Controllers\Api\CertificateController;
use App\Http\Controllers\Api\Admin\KelasController as AdminKelasController;
use App\Http\Controllers\Api\Admin\ProgresBelajarController as AdminProgresBelajarController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth')->get('/user', function (Request $request) {
    return response()->json([
        'success' => true,
        'data' => $request->user(),
    ]);
});

// Authenticated API routes (using web auth)
Route::middleware(['auth'])->group(function () {
    // Enrollment routes
    Route::prefix('enrollment')->group(function () {
        Route::get('/available-classes', [EnrollmentController::class, 'availableClasses']);
        Route::post('/enroll', [EnrollmentController::class, 'enroll']);
        Route::get('/my-enrollments', [EnrollmentController::class, 'myEnrollments']);
        Route::get('/active', [EnrollmentController::class, 'activeEnrollment']);
    });

    // Progress routes
    Route::prefix('progress')->group(function () {
        Route::post('/complete', [ProgresBelajarController::class, 'markCompleted']);
        Route::post('/incomplete', [ProgresBelajarController::class, 'markIncomplete']);
        Route::get('/my-progress', [ProgresBelajarController::class, 'myProgress']);
    });

    // Certificate routes
    Route::prefix('certificates')->group(function () {
        Route::get('/my-certificates', [CertificateController::class, 'myCertificates']);
        Route::get('/{id}', [CertificateController::class, 'show']);
        Route::get('/kelas/{kelasId}', [CertificateController::class, 'getByKelas']);
    });

    // Admin routes
    Route::middleware([\App\Http\Middleware\EnsureAdmin::class])->prefix('admin')->group(function () {
        // Kelas management
        Route::apiResource('kelas', AdminKelasController::class);

        // Progress management
        Route::prefix('progress')->group(function () {
            Route::get('/', [AdminProgresBelajarController::class, 'index']);
            Route::get('/user/{userId}', [AdminProgresBelajarController::class, 'showByUser']);
            Route::get('/kelas/{kelasId}', [AdminProgresBelajarController::class, 'showByKelas']);
        });
    });
});

