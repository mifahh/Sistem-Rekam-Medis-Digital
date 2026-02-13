<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\SearchController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () { return redirect('/login'); });

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::put('/dashboard/switch-role/{role}', [DashboardController::class, 'switchRole'])->name('dashboard.switchRole');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::get('rekam-medis/{id}', [MedicalRecordController::class, 'show'])->name('rekam-medis.show');
});

Route::middleware('role:staff')->group(function () {
    // Staff-specific routes can be added here
    Route::get('register-pasien', function () {
        return Inertia::render('Dashboard/Staff/registrasi');
    })->name('register-pasien');
    Route::get('data-pemilik-pasien', function () {
        return Inertia::render('Dashboard/Staff/Management/data-pemilik-pasien');
    })->name('data-pemilik-pasien');
    Route::get('data-obat-terapi', function () {
        return Inertia::render('Dashboard/Staff/Management/data-obat-terapi');
    })->name('data-obat-terapi');
    Route::get('daftar-pembayaran', [InvoiceController::class, 'index'])->name('daftar-pembayaran');
});

Route::middleware('role:dokter')->group(function () {
    // Dokter-specific routes can be added here
    Route::get('kelola-rekam-medis', [MedicalRecordController::class, 'index'])->name('kelola-rekam-medis');
    Route::get('buat-rekam-medis', [MedicalRecordController::class, 'create'])->name('buat-rekam-medis');
    Route::post('simpan-rekam-medis', [MedicalRecordController::class, 'store'])->name('simpan-rekam-medis');
});

require __DIR__.'/auth.php';
