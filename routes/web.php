<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenggajianController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\AuthController;

// --- Rute Autentikasi (Login & Logout) ---
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);

// --- Rute yang Dilindungi (Wajib Login) ---
Route::middleware('auth')->group(function () {
    
    // 1. Dashboard Utama
    Route::get('/', [PenggajianController::class, 'index'])->name('dashboard');

    // 2. Master Data Jabatan
    Route::get('/jabatan', [JabatanController::class, 'index']);
    Route::get('/jabatan/tambah', [JabatanController::class, 'create']);
    Route::post('/jabatan/simpan', [JabatanController::class, 'store']);
    Route::get('/jabatan/edit/{id}', [JabatanController::class, 'edit']);
    Route::post('/jabatan/update/{id}', [JabatanController::class, 'update']);
    Route::get('/jabatan/hapus/{id}', [JabatanController::class, 'destroy']);

    // 3. Master Data Karyawan (Pegawai)
    Route::get('/pegawai', [PegawaiController::class, 'index']);
    Route::get('/pegawai/tambah', [PegawaiController::class, 'create']);
    Route::post('/pegawai/simpan', [PegawaiController::class, 'store']);
    Route::get('/pegawai/edit/{id}', [PegawaiController::class, 'edit']);
    Route::post('/pegawai/update/{id}', [PegawaiController::class, 'update']);
    Route::get('/pegawai/hapus/{id}', [PegawaiController::class, 'destroy']);

    // 4. Transaksi & Proses Gaji
    Route::get('/penggajian', [PenggajianController::class, 'riwayat']);
    Route::get('/proses-gaji/{id}', [PenggajianController::class, 'hitungGaji']);
    Route::get('/penggajian/cetak/{id}', [PenggajianController::class, 'cetakSlip']);
    Route::get('/penggajian/hapus/{id}', [App\Http\Controllers\PenggajianController::class, 'destroy']);

});