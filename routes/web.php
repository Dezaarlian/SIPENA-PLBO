<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\KepalaDinasController;
use App\Http\Middleware\IsKepalaDinas;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ====================================================
// 1. HALAMAN DEPAN (LANDING PAGE)
// ====================================================
// Ini adalah halaman pertama saat website dibuka. 
// Bisa diakses oleh siapa saja (Publik).
Route::get('/', function () {
    return view('landing'); // Mengarah ke file resources/views/landing.blade.php
})->name('landing');


// ====================================================
// 2. ROUTE TAMU (GUEST)
// ====================================================
// Hanya bisa diakses jika user BELUM login.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    
    // --- ROUTE BARU: Untuk mengecek NIK via AJAX ---
    Route::get('/check-nik', [AuthController::class, 'checkNik'])->name('check.nik');
});


// ====================================================
// 3. ROUTE MASYARAKAT (USER LOGIN)
// ====================================================
Route::middleware('auth')->group(function () {

    // Halaman Pengaduan Masyarakat
    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::post('/pengaduan-simpan', [PengaduanController::class, 'store'])->name('pengaduan.store');

    // Route Logout (Bisa dipakai semua role)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});


// ====================================================
// 4. ROUTE ADMIN DINAS (VERIFIKATOR)
// ====================================================
Route::middleware(['auth', IsAdmin::class])->prefix('admin')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // Form Tanggapan (Edit & Update)
    Route::get('/pengaduan/{id}', [AdminController::class, 'edit'])->name('admin.pengaduan.edit');
    Route::put('/pengaduan/{id}', [AdminController::class, 'update'])->name('admin.pengaduan.update');
});


// ====================================================
// 5. ROUTE KEPALA DINAS (MONITORING)
// ====================================================
Route::middleware(['auth', IsKepalaDinas::class])->prefix('kepala-dinas')->group(function () {
    Route::get('/dashboard', [KepalaDinasController::class, 'index'])->name('kepala.dashboard');
});