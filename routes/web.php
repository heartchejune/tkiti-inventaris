<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PemeliharaanController;
use App\Http\Controllers\PerangkatController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Route;

// Halaman root arahkan ke dashboard jika sudah login, atau ke login jika belum
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Rute Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Rute Terautentikasi (Admin & User)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Kesiapan Ruang CBT FK Unand
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // =========================================================================
    // MODUL 1: Manajemen Ruangan (Admin: Full CRUD | User: Read Only)
    // =========================================================================
    Route::get('/ruangan', [RuanganController::class, 'index'])->name('ruangan.index');
    Route::middleware('role:admin')->group(function () {
        Route::get('/ruangan/create', [RuanganController::class, 'create'])->name('ruangan.create');
        Route::post('/ruangan', [RuanganController::class, 'store'])->name('ruangan.store');
        Route::get('/ruangan/{ruangan}/edit', [RuanganController::class, 'edit'])->whereNumber('ruangan')->name('ruangan.edit');
        Route::put('/ruangan/{ruangan}', [RuanganController::class, 'update'])->whereNumber('ruangan')->name('ruangan.update');
        Route::delete('/ruangan/{ruangan}', [RuanganController::class, 'destroy'])->whereNumber('ruangan')->name('ruangan.destroy');
    });
    Route::get('/ruangan/{ruangan}', [RuanganController::class, 'show'])->whereNumber('ruangan')->name('ruangan.show');

    // =========================================================================
    // MODUL 2: Inventaris Perangkat TI (Admin: Full CRUD | User: Read Only)
    // =========================================================================
    Route::get('/perangkat', [PerangkatController::class, 'index'])->name('perangkat.index');
    Route::middleware('role:admin')->group(function () {
        Route::get('/perangkat/create', [PerangkatController::class, 'create'])->name('perangkat.create');
        Route::post('/perangkat', [PerangkatController::class, 'store'])->name('perangkat.store');
        Route::get('/perangkat/{perangkat}/edit', [PerangkatController::class, 'edit'])->whereNumber('perangkat')->name('perangkat.edit');
        Route::put('/perangkat/{perangkat}', [PerangkatController::class, 'update'])->whereNumber('perangkat')->name('perangkat.update');
        Route::delete('/perangkat/{perangkat}', [PerangkatController::class, 'destroy'])->whereNumber('perangkat')->name('perangkat.destroy');
    });
    Route::get('/perangkat/{perangkat}', [PerangkatController::class, 'show'])->whereNumber('perangkat')->name('perangkat.show');

    // =========================================================================
    // MODUL 3: Pengecekan & Pemeliharaan
    // (Admin: Full CRUD | User: Buat laporan, lihat, edit/hapus milik sendiri saat Menunggu)
    // =========================================================================
    Route::resource('pemeliharaan', PemeliharaanController::class);

    // Redirect kompatibilitas URL lama (jika diakses)
    Route::redirect('/locations', '/ruangan');
    Route::redirect('/assets', '/perangkat');
    Route::redirect('/maintenances', '/pemeliharaan');
});
