<?php

use App\Http\Controllers\BendaharaController;
use App\Http\Controllers\SekretariatController;
use App\Http\Controllers\PegawaiController; // Tambahkan ini jika nanti ada
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Route untuk root - redirect ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Route untuk Bendahara Barang
Route::prefix('bendahara')->name('bendahara.')->middleware(['auth', 'role:bendahara'])->group(function () {
    Route::get('/dashboard', [BendaharaController::class, 'dashboard'])->name('dashboard');
    Route::post('/barang', [BendaharaController::class, 'storeBarang'])->name('barang.store');
    Route::post('/peminjaman/{id}/approve', [BendaharaController::class, 'approvePeminjaman'])->name('peminjaman.approve');
    Route::post('/peminjaman/{id}/reject', [BendaharaController::class, 'rejectPeminjaman'])->name('peminjaman.reject');
    Route::post('/peminjaman/{id}/complete', [BendaharaController::class, 'completePeminjaman'])->name('peminjaman.complete');
    Route::get('/riwayat', [BendaharaController::class, 'riwayat'])->name('riwayat');
});

// Route untuk Sekretariat
Route::prefix('sekretariat')->name('sekretariat.')->middleware(['auth', 'role:sekretariat'])->group(function () {
    Route::get('/dashboard', [SekretariatController::class, 'dashboard'])->name('dashboard');
    Route::post('/peminjaman/{id}/approve', [SekretariatController::class, 'approve'])->name('approve');
    Route::post('/peminjaman/{id}/reject', [SekretariatController::class, 'reject'])->name('reject');
});

// Route untuk Pegawai (jika nanti diperlukan)
Route::prefix('pegawai')->name('pegawai.')->middleware(['auth', 'role:pegawai'])->group(function () {
    Route::get('/dashboard', function () {
        return view('pegawai.dashboard'); // Buat view ini nanti
    })->name('dashboard');
    // Tambahkan route lainnya untuk pegawai
});