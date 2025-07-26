<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormulirController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PerjalananController;
 use App\Http\Controllers\RundownController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class,'login'])->name('login');
    Route::post('/login/submit', [AuthController::class,'loginSubmit']);
    Route::get('/registrasi', [AuthController::class,'registrasi'])->name('registrasi');
    Route::post('/registrasi/submit', [AuthController::class,'registrasiSubmit']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class,'logout']);
    Route::get('/profil', [AuthController::class,'profil']);
    Route::post('/profil/update', [AuthController::class,'profil_update']);
    Route::post('/password/update', [AuthController::class,'password_update']);
    Route::get('/dashboard', [DashboardController::class,'tampil']);
    
    Route::get('/paket', [PaketController::class,'tampil']);
    Route::get('/paket/tambah', [PaketController::class,'tambah']);
    Route::post('/paket/submit', [PaketController::class,'submit']);
    Route::get('/paket/detail/{id}', [PaketController::class,'detail']);
    Route::post('/paket/update/{id}', [PaketController::class,'update']);
    Route::post('/paket/delete/{id}', [PaketController::class,'delete']);
    
    
    Route::get('/perjalanan', [PerjalananController::class,'tampil']);
    Route::get('/perjalanan/tambah', [PerjalananController::class,'tambah']);
    Route::post('/perjalanan/submit', [PerjalananController::class,'submit']);
    Route::get('/perjalanan/detail/{id}', [PerjalananController::class,'detail']);
    Route::post('/perjalanan/rundown/{id}', [PerjalananController::class,'uploadRundown']);
    Route::post('/perjalanan/update/{id}', [PerjalananController::class,'update']);
    Route::post('/perjalanan/delete/{id}', [PerjalananController::class,'delete']);
    Route::get('/rundown/cetak/{id}', [PerjalananController::class,'cetakRundown']);

    Route::get('/pesan-paket/{id}', [PemesananController::class, 'pesanPaket']);
    Route::post('/pesan-paket/{id}/submit', [PemesananController::class, 'pesanPaketSubmit']);
    
    Route::get('/pemesanan', [PemesananController::class,'tampil']);
    Route::get('/pemesanan/{id}/detail', [PemesananController::class, 'pemesananDetail']);
    Route::post('/pemesanan/{id}/pembayaran/submit', [PemesananController::class, 'pembayaranSubmit']);


    Route::get('/formulir', [FormulirController::class,'tampil']);
    Route::get('/laporan', [LaporanController::class,'tampil']);
    Route::get('/laporan/arsip', [LaporanController::class,'tampil_arsip']);
    Route::get('/laporan/cetak/{id}', [LaporanController::class,'cetak']);
    Route::post('/laporan/validasi/{id}', [LaporanController::class,'validasi']);
    Route::post('/laporan/kepulangan/{id}', [LaporanController::class,'kepulangan']);

    Route::get('/data-pemesanan', [PemesananController::class,'dataPemesanan']);
    Route::post('/data-pemesanan/{id}/status', [PemesananController::class,'dataPemesananStatus']);
    Route::get('/data-pemesanan/{id}/perjalanan', [PemesananController::class,'dataPemesananPerjalanan']);

   Route::get('/user/rundown/{paket}', [RundownController::class, 'userView'])->name('rundown.userpaket');

    Route::get('/rundown/paket/{paket}', [RundownController::class, 'showByPaket'])->name('rundown.paket');
    Route::post('/rundown/store-multiple', [RundownController::class, 'storeMultiple'])->name('rundown.storeMultiple');
    
    Route::get('/rundown-user', [RundownController::class, 'userBlank'])->name('rundown.user');
    Route::get('/rundown-user/{paket}', [RundownController::class, 'userView'])->name('rundown.userpaket');
    Route::resource('rundown', RundownController::class);
    Route::get('/rundown-user/{paket}/download', [RundownController::class, 'downloadPdf'])->name('rundown.download');
});


