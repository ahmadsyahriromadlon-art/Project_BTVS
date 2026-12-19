<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\KeluhanController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\PublicController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [PublicController::class, 'index'])->name('home');

// Fitur 1: Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pemilik kos (admin)
    Route::middleware(RoleMiddleware::class . ':admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('kamar', KamarController::class)->except('show');
        Route::resource('penghuni', PenghuniController::class)->except('show');
        Route::resource('pengumuman', PengumumanController::class)->except('show');
        Route::get('keluhan', [KeluhanController::class, 'adminIndex'])->name('keluhan.index');
        Route::patch('keluhan/{keluhan}', [KeluhanController::class, 'adminUpdate'])->name('keluhan.update');
    });

    // Penghuni
    Route::middleware(RoleMiddleware::class . ':penghuni')->group(function () {
        Route::get('/keluhan', [KeluhanController::class, 'index'])->name('keluhan.index');
        Route::get('/keluhan/buat', [KeluhanController::class, 'create'])->name('keluhan.create');
        Route::post('/keluhan', [KeluhanController::class, 'store'])->name('keluhan.store');
    });
});
