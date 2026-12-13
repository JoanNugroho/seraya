<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Buyer;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Provider;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store']);
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // Penyedia material
    Route::middleware('role:provider')->prefix('penyedia')->name('provider.')->group(function () {
        Route::get('/', Provider\DashboardController::class)->name('dashboard');
    });

    // Pengrajin / UMKM pembeli
    Route::middleware('role:buyer')->prefix('pengrajin')->name('buyer.')->group(function () {
        Route::get('/', Buyer\DashboardController::class)->name('dashboard');
    });

    // Administrator
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
    });
});
