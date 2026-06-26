<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman awal diarahkan ke Landing Page (Beranda)
Route::get('/', function () {
    return view('beranda'); 
});

// Rute Otentikasi
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::post('/login', [AuthController::class, 'loginPost']);

Route::get('/registrasi', function () { return view('auth.register'); });
Route::post('/registrasi', [AuthController::class, 'registerPost']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Lupa Password
Route::get('/lupa-password', [AuthController::class, 'forgotPassword']);
Route::post('/lupa-password', [AuthController::class, 'verifyForgotPassword']);

Route::get('/reset-password', [AuthController::class, 'resetPasswordForm']);
Route::post('/reset-password', [AuthController::class, 'updateForgottenPassword']);

// ROUTE UNTUK PELAPOR (Masyarakat) - DI-UPDATE
Route::prefix('pelapor')->middleware('auth')->group(function () {
    
    // Rute Dashboard & Pengaduan Tetap Sama
    Route::get('/dashboard', [PengaduanController::class, 'dashboardPelapor']);
    Route::get('/buat-pengaduan', [PengaduanController::class, 'create']);
    Route::post('/submit-pengaduan', [PengaduanController::class, 'store']);
    
    // --- RUTE PROFIL BARU ---
    Route::get('/profil', [ProfileController::class, 'index']); // Tampilan Profil Saya
    Route::get('/profil/edit', [ProfileController::class, 'edit']); // Form Edit Profil
    Route::post('/profil/update', [ProfileController::class, 'update']); // Memproses Update Profil
    Route::get('/profil/password', [ProfileController::class, 'editPassword']); // Form Ganti Password
    Route::post('/profil/update-password', [ProfileController::class, 'updatePassword']);// Update Password
    
});

// ROUTE UNTUK ADMIN SPKT
// Tambahkan middleware 'auth' agar aman
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/kelola-pengaduan', [AdminController::class, 'index']);
    Route::post('/update-status/{id}', [AdminController::class, 'updateStatus']); // Rute baru untuk update status
    Route::get('/kelola-pengaduan/{id}', [AdminController::class, 'show']);
    Route::get('/export-excel', [AdminController::class, 'exportExcel']);
});
