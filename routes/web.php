<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController; // Pastikan ini HomeController, bukan DashbordController
use App\Http\Controllers\LaporanKematianController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. HALAMAN LOGIN (GUEST)
Route::get('/', function () {
    // Pastikan file view login Anda ada di resources/views/user/login.blade.php
    // Atau sesuaikan jika ada di resources/views/auth/login.blade.php
    if (view()->exists('auth.login')) {
        return view('auth.login');
    }
    return view('user.login'); 
})->name('login');

// Proses Login & Logout
Route::post('/login', [UserController::class, 'doLogin'])->name('login.post');
Route::get('/logout', [UserController::class, 'doLogout'])->name('user.logout');


// 2. HALAMAN SETELAH LOGIN (AUTH)
Route::middleware(['auth'])->group(function () {

    // --- DASHBOARD ---
    // Menggunakan HomeController yang sudah diperbaiki logic statistiknya
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/home', [HomeController::class, 'index'])->name('home'); // Alias


    // --- MANAJEMEN USER (CRUD) ---
    // Pastikan Anda punya UserController dengan function index, create, store, dll
    Route::resource('user', UserController::class);


    // --- SISTEM LAPORAN KEMATIAN ---
    
    // 1. Menu Data Kematian (Arsip & History)
    Route::get('/kematian', [LaporanKematianController::class, 'index'])->name('kematian.index');
    
    // TAMBAHKAN BARIS INI UNTUK FITUR PRINT
    Route::get('/kematian/print', [LaporanKematianController::class, 'print'])->name('kematian.print');

    // 2. Menu Input (Khusus Operator Desa)
    Route::get('/kematian/create', [LaporanKematianController::class, 'create'])->name('kematian.create');
    Route::post('/kematian', [LaporanKematianController::class, 'store'])->name('kematian.store');
    Route::delete('/kematian/{id}', [LaporanKematianController::class, 'destroy'])->name('kematian.destroy');
    
    // TAMBAHKAN 2 BARIS INI UNTUK FITUR EDIT
    Route::get('/kematian/{id}/edit', [LaporanKematianController::class, 'edit'])->name('kematian.edit');
    Route::put('/kematian/{id}', [LaporanKematianController::class, 'update'])->name('kematian.update');

    // 3. Menu Verifikasi (Khusus Admin Kecamatan)
    Route::get('/verifikasi', [LaporanKematianController::class, 'verifikasiPage'])->name('kematian.verifikasi_page');
    Route::post('/kematian/{id}/verify', [LaporanKematianController::class, 'verify'])->name('kematian.verify');

    // TAMBAHKAN BARIS INI UNTUK VERIFIKASI SEMUA
    Route::post('/kematian-verify-all', [LaporanKematianController::class, 'verifyAll'])->name('kematian.verify_all');

}); 