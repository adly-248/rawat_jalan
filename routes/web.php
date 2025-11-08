<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ProfileController;

// Landing page atau redirect
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('dashboard');
        }
    }
    return redirect()->route('login');
});

// =======================
// Route untuk USER BIASA
// =======================
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard User
    Route::get('/dashboard', function () {
        return view('public.dashboard');
    })->name('dashboard');

    // Profil Pasien (Pendaftaran & View)
    Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
    Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');

    // Riwayat Kunjungan User
    Route::get('/kunjungan', [KunjunganController::class, 'index'])->name('kunjungan.index');
    Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');
    Route::delete('/kunjungan/{id}', [KunjunganController::class, 'destroy'])->name('kunjungan.destroy');

    // Daftar Dokter (Read Only untuk user)
    Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =======================
// Route untuk ADMIN
// =======================
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', function () {
        $totalPasien = \App\Models\Pasien::count();
        $totalDokter = \App\Models\Dokter::count();
        $totalKunjungan = \App\Models\Kunjungan::count();
        $kunjunganHariIni = \App\Models\Kunjungan::whereDate('tanggal_kunjungan', today())->count();

        return view('admin.dashboard', compact('totalPasien', 'totalDokter', 'totalKunjungan', 'kunjunganHariIni'));
    })->name('dashboard');

    // CRUD Pasien
    Route::resource('pasien', PasienController::class)->except(['show']);

    // CRUD Dokter
    Route::resource('dokter', DokterController::class)->except(['show']);

    // CRUD Kunjungan
    Route::resource('kunjungan', KunjunganController::class)->except(['show']);
});

require __DIR__.'/auth.php';
