<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Pelanggan\HomeController;
use App\Http\Controllers\Pelanggan\ObjekWisataController;
use App\Http\Controllers\Pelanggan\TiketController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ObjekWisataController as AdminObjekWisataController;
use App\Http\Controllers\Admin\TiketController as AdminTiketController;

// Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Autentikasi Pelanggan
Route::prefix('pelanggan')->group(function () {
    Route::get('login', [LoginController::class, 'showPelangganLoginForm'])->name('pelanggan.login');
    Route::post('login', [LoginController::class, 'pelangganLogin']);
    Route::get('register', [RegisterController::class, 'showPelangganRegisterForm'])->name('pelanggan.register');
    Route::post('register', [RegisterController::class, 'pelangganRegister']);
    Route::post('logout', [LoginController::class, 'pelangganLogout'])->name('pelanggan.logout');
    
    Route::middleware('auth:pelanggan')->group(function () {
        Route::get('dashboard', [HomeController::class, 'dashboard'])->name('pelanggan.dashboard');
        Route::get('objek-wisata', [ObjekWisataController::class, 'index'])->name('pelanggan.objek-wisata');
        Route::get('objek-wisata/{id}', [ObjekWisataController::class, 'show'])->name('pelanggan.objek-wisata.show');
        Route::get('pesan-tiket/{id}', [TiketController::class, 'create'])->name('pelanggan.pesan-tiket');
        Route::post('pesan-tiket', [TiketController::class, 'store'])->name('pelanggan.pesan-tiket.store');
        Route::get('tiket-saya', [TiketController::class, 'index'])->name('pelanggan.tiket-saya');
        Route::get('tiket-saya/{id}', [TiketController::class, 'show'])->name('pelanggan.tiket.show');
        Route::post('upload-bukti/{id}', [TiketController::class, 'uploadBukti'])->name('pelanggan.upload-bukti');
        Route::get('profil', [HomeController::class, 'profil'])->name('pelanggan.profil');
        Route::post('profil', [HomeController::class, 'updateProfil'])->name('pelanggan.profil.update');
        // Di dalam grup pelanggan
        Route::get('/tiket-saya/{id}/cetak', [TiketController::class, 'cetakPdf'])->name('pelanggan.tiket.cetak');

        Route::post('tiket-saya/{id}/cancel', [TiketController::class, 'cancel'])->name('pelanggan.tiket.cancel');
        Route::delete('tiket-saya/{id}', [TiketController::class, 'destroy'])->name('pelanggan.tiket.destroy');
        
    });
});

// Autentikasi Admin
Route::prefix('admin')->group(function () {
    Route::get('login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
    Route::post('login', [LoginController::class, 'adminLogin']);
    Route::post('logout', [LoginController::class, 'adminLogout'])->name('admin.logout');
    
    Route::middleware('auth:admin')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('objek-wisata', [AdminObjekWisataController::class, 'index'])->name('admin.objek-wisata');
        Route::get('objek-wisata/create', [AdminObjekWisataController::class, 'create'])->name('admin.objek-wisata.create');
        Route::post('objek-wisata', [AdminObjekWisataController::class, 'store'])->name('admin.objek-wisata.store');
        Route::get('objek-wisata/{id}/edit', [AdminObjekWisataController::class, 'edit'])->name('admin.objek-wisata.edit');
        Route::put('objek-wisata/{id}', [AdminObjekWisataController::class, 'update'])->name('admin.objek-wisata.update');
        Route::delete('objek-wisata/{id}', [AdminObjekWisataController::class, 'destroy'])->name('admin.objek-wisata.destroy');
        Route::get('tiket', [AdminTiketController::class, 'index'])->name('admin.tiket');
        Route::get('tiket/{id}', [AdminTiketController::class, 'show'])->name('admin.tiket.show');
        Route::post('tiket/{id}/konfirmasi', [AdminTiketController::class, 'konfirmasi'])->name('admin.tiket.konfirmasi');
        Route::post('tiket/{id}/tolak', [AdminTiketController::class, 'tolak'])->name('admin.tiket.tolak');
        Route::get('pelanggan', [DashboardController::class, 'pelanggan'])->name('admin.pelanggan');
        Route::get('laporan', [DashboardController::class, 'laporan'])->name('admin.laporan');
    
        // Di dalam grup admin
        Route::get('profil', [DashboardController::class, 'profil'])->name('admin.profil');
        Route::post('profil', [DashboardController::class, 'updateProfil'])->name('admin.profil.update');


    });
});