<?php

use App\Http\Controllers\Admin\CoordinatorController;
use App\Http\Controllers\Admin\ProgrammeController;
use App\Http\Controllers\Admin\SemesterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\PlacementController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// ---------------------------------------------------------------- Tetamu
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ---------------------------------------------------------------- Pengguna log masuk
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resume pelajar (mengikut templat resume)
    Route::get('resume', [ResumeController::class, 'edit'])->name('resume.edit');
    Route::put('resume', [ResumeController::class, 'update'])->name('resume.update');
    Route::get('resume/preview', [ResumeController::class, 'preview'])->name('resume.preview');
    Route::get('resume/pdf', [ResumeController::class, 'pdf'])->name('resume.pdf');

    // Sijil pelajar (disulitkan; lihat/muat turun hanya melalui route berpolisi)
    Route::post('resume/certificates', [CertificateController::class, 'store'])->name('certificates.store');
    Route::get('certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::delete('certificates/{certificate}', [CertificateController::class, 'destroy'])->name('certificates.destroy');

    // Syarikat
    Route::resource('companies', CompanyController::class);

    // Penempatan LI (eksport mesti sebelum resource supaya tidak dianggap {placement})
    Route::get('placements/export/pdf', [PlacementController::class, 'exportList'])->name('placements.export');
    Route::get('placements/{placement}/pdf', [PlacementController::class, 'exportOne'])->name('placements.pdf');
    Route::resource('placements', PlacementController::class);

    // Logbook (nested untuk index/create/store, shallow untuk edit/update/destroy)
    Route::resource('placements.logbooks', LogbookController::class)->shallow()->except(['show']);

    // Khas kakitangan (admin & koordinator LI)
    Route::middleware('role:admin,coordinator')->group(function () {
        Route::patch('placements/{placement}/review', [PlacementController::class, 'review'])->name('placements.review');
        Route::patch('logbooks/{logbook}/verify', [LogbookController::class, 'verify'])->name('logbooks.verify');
        Route::get('students/{student}/resume', [ResumeController::class, 'showForStudent'])->name('students.resume');
        Route::get('students/{student}/resume/pdf', [ResumeController::class, 'pdfForStudent'])->name('students.resume.pdf');
        Route::resource('students', StudentController::class)->only(['index', 'show', 'destroy']);
    });

    // Khas admin sistem: urus koordinator, semester dan program
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('coordinators', [CoordinatorController::class, 'index'])->name('coordinators.index');
        Route::get('coordinators/create', [CoordinatorController::class, 'create'])->name('coordinators.create');
        Route::post('coordinators', [CoordinatorController::class, 'store'])->name('coordinators.store');

        // Semester LI dan program pengajian
        Route::resource('semesters', SemesterController::class)->except('show');
        Route::resource('programmes', ProgrammeController::class)->except('show');
    });
});
