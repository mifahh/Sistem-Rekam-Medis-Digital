<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Staff\PatientController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MedicalRecord\MedicalRecordController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\DataMaster\TypesofAnimalscontroller;
use App\Http\Controllers\DataManagement\AnimalController;
use App\Http\Controllers\DataManagement\AnimalOwnerController;
use App\Http\Controllers\DataManagement\DrugsController;
use App\Http\Controllers\DataManagement\TreatmentController;
use App\Http\Controllers\SuperAdmin\UserAccountController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () { return redirect('/login'); });

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::put('/dashboard/switch-role/{role}', [DashboardController::class, 'switchRole'])->name('dashboard.switchRole');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('forgot-password-authenticated', [PasswordResetLinkController::class, 'store'])->name('password.email.authenticated');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::get('rekam-medis/{id}', [MedicalRecordController::class, 'show'])->name('rekam-medis.show');
});

Route::middleware(['auth', 'role:staff'])->group(function () {
    // Staff-specific routes can be added here
    Route::get('register-pasien', [PatientController::class, 'create'])->name('register-pasien');
    Route::post('hewan/register', [AnimalController::class, 'store'])->name('hewan.register');
    Route::post('pemilik/register', [AnimalOwnerController::class, 'store'])->name('pemilik.register');
    // Route::post('master-jenis-hewan/create', [TypesofAnimalscontroller::class, 'create'])->name('master-jenis-hewan.create');

    Route::get('data-pemilik-pasien', [PatientController::class, 'index'])->name('data-pemilik-pasien');
    Route::get('data-obat-terapi', function () {
        return Inertia::render('Dashboard/Staff/Management/data-obat-terapi');
    })->name('data-obat-terapi');
    Route::get('daftar-pembayaran', [InvoiceController::class, 'index'])->name('daftar-pembayaran');

    // Pemilik CRUD Routes
    Route::post('pemilik/store', [AnimalOwnerController::class, 'store'])->name('pemilik.store');
    Route::get('pemilik/getData', [AnimalOwnerController::class, 'getData'])->name('pemilik.getData');
    Route::put('pemilik/{pemilik}', [AnimalOwnerController::class, 'update'])->name('pemilik.update');
    Route::delete('pemilik/{pemilik}', [AnimalOwnerController::class, 'destroy'])->name('pemilik.delete');

    // Hewan CRUD Routes
    Route::post('hewan/store', [AnimalController::class, 'store'])->name('hewan.store');
    Route::get('hewan/getData', [AnimalController::class, 'getData'])->name('hewan.getData');
    Route::put('hewan/{hewan}', [AnimalController::class, 'update'])->name('hewan.update');
    Route::delete('hewan/{hewan}', [AnimalController::class, 'destroy'])->name('hewan.delete');

    // Obat CRUD Routes
    Route::post('obat/store', [DrugsController::class, 'store'])->name('obat.store');
    Route::get('obat/getData', [DrugsController::class, 'getData'])->name('obat.getData');
    Route::put('obat/{obat}', [DrugsController::class, 'update'])->name('obat.update');
    Route::delete('obat/{obat}', [DrugsController::class, 'destroy'])->name('obat.delete');

    // Tindakan CRUD Routes
    Route::post('tindakan/store', [TreatmentController::class, 'store'])->name('tindakan.store');
    Route::get('tindakan/getData', [TreatmentController::class, 'getData'])->name('tindakan.getData');
    Route::put('tindakan/{tindakan}', [TreatmentController::class, 'update'])->name('tindakan.update');
    Route::delete('tindakan/{tindakan}', [TreatmentController::class, 'destroy'])->name('tindakan.delete');
});

Route::middleware(['auth', 'role:dokter'])->group(function () {
    // Dokter-specific routes can be added here
    Route::get('kelola-rekam-medis', [MedicalRecordController::class, 'index'])->name('kelola-rekam-medis');
    Route::get('buat-rekam-medis', [MedicalRecordController::class, 'create'])->name('buat-rekam-medis');
    Route::post('simpan-rekam-medis', [MedicalRecordController::class, 'store'])->name('simpan-rekam-medis');
});

Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('kelola-akun', [UserAccountController::class, 'index'])->name('kelola-akun');
    Route::get('akun/getData', [UserAccountController::class, 'getData'])->name('akun.getData');
    Route::post('akun/store', [UserAccountController::class, 'store'])->name('akun.store');
    Route::put('akun/{user}/email', [UserAccountController::class, 'updateEmail'])->name('akun.updateEmail');
    Route::post('akun/{user}/reset-password', [UserAccountController::class, 'sendResetPassword'])->name('akun.sendResetPassword');
    Route::put('akun/{user}/toggle-active', [UserAccountController::class, 'toggleActive'])->name('akun.toggleActive');
});

require __DIR__.'/auth.php';

