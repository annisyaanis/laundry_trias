<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Pelanggan\BerandaController;
use App\Http\Controllers\Pelanggan\PesananPelangganController;
use App\Http\Controllers\Pelanggan\AkunController;

/*
|--------------------------------------------------------------------------
| Halaman Publik & Mode Gelap / Terang
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::post('/theme', [ThemeController::class, 'toggle'])->name('theme.toggle');

/*
|--------------------------------------------------------------------------
| Autentikasi (Login, Daftar, Logout)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');

    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Portal Pelanggan (Khusus role: pelanggan)
|--------------------------------------------------------------------------
*/
Route::prefix('portal')
    ->name('portal.')
    ->middleware(['auth', 'role:pelanggan'])
    ->group(function () {
        Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');
        Route::get('/pesan', [PesananPelangganController::class, 'create'])->name('pesan');
        Route::post('/pesan', [PesananPelangganController::class, 'store'])->name('pesan.store');
        Route::get('/status', [PesananPelangganController::class, 'status'])->name('status');
        Route::get('/akun', [AkunController::class, 'index'])->name('akun');
        Route::put('/akun', [AkunController::class, 'update'])->name('akun.update');
    });

/*
|--------------------------------------------------------------------------
| Panel Admin & Kasir (Khusus role: admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::resource('pelanggan', PelangganController::class);
    Route::resource('layanan', LayananController::class);

    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');
    Route::get('/kasir/nota/{id}', [KasirController::class, 'nota'])->name('kasir.nota');

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::patch('/transaksi/{id}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.status');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});
