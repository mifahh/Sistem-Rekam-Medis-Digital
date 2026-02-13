<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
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
});

Route::middleware('role:dokter')->group(function () {
    // Dokter-specific routes can be added here
});

require __DIR__.'/auth.php';
