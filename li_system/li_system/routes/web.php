<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\PlacementController;
use App\Http\Controllers\StudentController;
use App\Http\Middleware\AdminOnly;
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

    // Syarikat
    Route::resource('companies', CompanyController::class);

    // Penempatan LI (eksport mesti sebelum resource supaya tidak dianggap {placement})
    Route::get('placements/export/pdf', [PlacementController::class, 'exportList'])->name('placements.export');
    Route::get('placements/{placement}/pdf', [PlacementController::class, 'exportOne'])->name('placements.pdf');
    Route::resource('placements', PlacementController::class);

    // Logbook (nested untuk index/create/store, shallow untuk edit/update/destroy)
    Route::resource('placements.logbooks', LogbookController::class)->shallow()->except(['show']);

    // Khas koordinator
    Route::middleware(AdminOnly::class)->group(function () {
        Route::patch('placements/{placement}/review', [PlacementController::class, 'review'])->name('placements.review');
        Route::patch('logbooks/{logbook}/verify', [LogbookController::class, 'verify'])->name('logbooks.verify');
        Route::resource('students', StudentController::class)->only(['index', 'show', 'destroy']);
    });
});
