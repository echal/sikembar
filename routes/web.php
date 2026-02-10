<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArsipAktifController;
use App\Http\Controllers\ArsipInaktifController;
use App\Http\Controllers\ArsipUsulMusnahController;
use App\Http\Controllers\ArsipVitalController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UnitKerjaController;
use Illuminate\Support\Facades\Route;

// ── Auth (Guest) ──
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/', function () {
    return redirect('/dashboard');
});

// ── Semua halaman butuh login ──
Route::middleware('auth')->group(function () {

    // Dashboard - semua role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Arsip Aktif ──
    // View: semua role yang sudah login
    Route::get('/arsip-aktif/{tahun}', [ArsipAktifController::class, 'index'])
        ->name('arsip-aktif')
        ->where('tahun', '[0-9]{4}');

    Route::get('/arsip-aktif/detail/{id}', [ArsipAktifController::class, 'show'])
        ->name('arsip-aktif.detail');

    // Create/Store: hanya super_admin, admin_unit, operator
    Route::middleware('role:super_admin,admin_unit,operator')->group(function () {
        Route::get('/arsip-aktif/{tahun}/create', [ArsipAktifController::class, 'create'])
            ->name('arsip-aktif.create')
            ->where('tahun', '[0-9]{4}');

        Route::post('/arsip-aktif/store', [ArsipAktifController::class, 'store'])
            ->name('arsip-aktif.store');

        Route::post('/arsip-aktif/detail/{id}/isi', [ArsipAktifController::class, 'storeIsi'])
            ->name('arsip-aktif.store-isi');
    });

    // ── Arsip Inaktif ──
    Route::get('/arsip-inaktif', [ArsipInaktifController::class, 'index'])
        ->name('arsip-inaktif.index');

    Route::middleware('role:super_admin,admin_unit,operator')->group(function () {
        Route::get('/arsip-inaktif/create', [ArsipInaktifController::class, 'create'])
            ->name('arsip-inaktif.create');
        Route::post('/arsip-inaktif/store', [ArsipInaktifController::class, 'store'])
            ->name('arsip-inaktif.store');
    });

    // ── Arsip Inaktif - Usul Musnah ──
    Route::get('/arsip-inaktif/usul-musnah', [ArsipUsulMusnahController::class, 'index'])
        ->name('arsip-usul-musnah.index');

    Route::middleware('role:super_admin,admin_unit,operator')->group(function () {
        Route::get('/arsip-inaktif/usul-musnah/create', [ArsipUsulMusnahController::class, 'create'])
            ->name('arsip-usul-musnah.create');
        Route::post('/arsip-inaktif/usul-musnah/store', [ArsipUsulMusnahController::class, 'store'])
            ->name('arsip-usul-musnah.store');
    });

    // ── Arsip Vital ──
    Route::get('/arsip-vital', [ArsipVitalController::class, 'index'])
        ->name('arsip-vital.index');

    Route::middleware('role:super_admin,admin_unit,operator')->group(function () {
        Route::get('/arsip-vital/create', [ArsipVitalController::class, 'create'])
            ->name('arsip-vital.create');
        Route::post('/arsip-vital/store', [ArsipVitalController::class, 'store'])
            ->name('arsip-vital.store');
    });

    // ── Admin Panel (Super Admin Only) ──
    Route::middleware('role:super_admin')->prefix('admin')->name('admin.')->group(function () {

        // Manajemen User
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');

        // Manajemen Unit Kerja
        Route::get('/unit-kerja', [UnitKerjaController::class, 'index'])->name('unit-kerja.index');
        Route::get('/unit-kerja/create', [UnitKerjaController::class, 'create'])->name('unit-kerja.create');
        Route::post('/unit-kerja', [UnitKerjaController::class, 'store'])->name('unit-kerja.store');
        Route::get('/unit-kerja/{unit_kerja}/edit', [UnitKerjaController::class, 'edit'])->name('unit-kerja.edit');
        Route::put('/unit-kerja/{unit_kerja}', [UnitKerjaController::class, 'update'])->name('unit-kerja.update');
        Route::delete('/unit-kerja/{unit_kerja}', [UnitKerjaController::class, 'destroy'])->name('unit-kerja.destroy');
    });
});
