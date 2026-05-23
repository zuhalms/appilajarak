<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
// 1. Tambahkan import MateriController di sini
use App\Http\Controllers\Admin\MateriController;

// 1. Halaman Depan
Route::get('/', function () {
    return view('auth.login');
})->name('login');

// 2. Proses login
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// 3. Halaman Dashboard & Fitur Admin (Diproteksi Middleware Auth)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Tambahkan Rute Manajemen Materi & Kuis di bawah ini
    Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
    Route::get('/materi/tambah', [MateriController::class, 'create'])->name('materi.create');
    Route::post('/materi/simpan', [MateriController::class, 'store'])->name('materi.store');
    
    // Rute untuk Kuis
    Route::get('/kuis/tambah', [MateriController::class, 'createKuis'])->name('kuis.create');
    Route::post('/kuis/simpan', [MateriController::class, 'storeKuis'])->name('kuis.store');

    // Route untuk Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});