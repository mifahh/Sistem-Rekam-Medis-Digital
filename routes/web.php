<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Staff\PatientController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MedicalRecord\MedicalRecordController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\DataManagement\AnimalController;
use App\Http\Controllers\DataManagement\AnimalOwnerController;
use App\Http\Controllers\DataManagement\DrugsController;
use App\Http\Controllers\DataManagement\TreatmentController;
use App\Http\Controllers\DataManagement\DiagnosaController;
use App\Http\Controllers\DataManagement\PemeriksaanFisikController;
use App\Http\Controllers\DataManagement\PemeriksaanPenunjangController;
use App\Http\Controllers\DataManagement\TypeofAnimalController;
use App\Http\Controllers\SuperAdmin\UserAccountController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'super_admin') {
            return redirect()->route('kelola-akun');
        }
        return redirect()->route('dashboard');
    }
    return redirect('/login');
});

Route::middleware(['auth', 'status'])->group(function () {
    //profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::middleware('throttle:3,1')->group(function () {
        Route::post('forgot-password-authenticated', [PasswordResetLinkController::class, 'store'])->name('password.email.authenticated');
    });
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'status', 'role:dokter'])->group(function () {
    // Dokter-specific routes
    // page route
    Route::get('buat-rekam-medis', [MedicalRecordController::class, 'create'])->name('buat-rekam-medis');

    // Medical Record Management (CRUD)
    Route::middleware(['pet.status', 'owner.status'])->group(function () {
        Route::get('rekam-medis/draft', [MedicalRecordController::class, 'getDraft'])->name('rekam-medis.draft');
        // Wizard step routes
        Route::post('rekam-medis/step/{step}', [MedicalRecordController::class, 'storeStep'])->name('rekam-medis.storeStep')
            ->where('step', '1|2|3|4|5|6');
    });
    Route::delete('rekam-medis/draft/{id}', [MedicalRecordController::class, 'deleteDraft'])->name('rekam-medis.deleteDraft');
    Route::delete('pemeriksaan-penunjang/file/{id}', [MedicalRecordController::class, 'deleteFilePenunjang'])->name('pemeriksaan-penunjang.deleteFilePenunjang');

    Route::post('rekam-medis/{id}/generate-invoice', [MedicalRecordController::class, 'generateInvoice'])->name('rekam-medis.generateInvoice');
    Route::post('rekam-medis/{id}/finalize', [MedicalRecordController::class, 'finalize'])->name('rekam-medis.finalize');
});

Route::middleware(['auth', 'status', 'role:staff,dokter'])->group(function () {
    //dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::put('/dashboard/switch-role/{role}', [DashboardController::class, 'switchRole'])->name('dashboard.switchRole');

    // Routes accessible by both staff and dokter (Master Data Inline Addition)
    Route::post('diagnosa/store', [DiagnosaController::class, 'store'])->name('diagnosa.store');
    Route::post('pemeriksaan-fisik/store', [PemeriksaanFisikController::class, 'store'])->name('pemeriksaan-fisik.store');

    //search
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    // get data rekam medis by search
    Route::middleware('throttle:50,1')->group(function () {
        Route::get('kelola-rekam-medis', [MedicalRecordController::class, 'index'])->name('kelola-rekam-medis');
        Route::get('/rekam-medis/search', [SearchController::class, 'search'])->name('rekam-medis.search');
        // get detail rekam medis by id
        Route::get('rekam-medis/{id}', [MedicalRecordController::class, 'show'])->name('rekam-medis.show');
        Route::get('cetak-rekam-medis/{id}', [MedicalRecordController::class, 'print'])->name('rekam-medis.print');
        // get rekam medis by hewan(histori)
        Route::get('rekam-medis/hewan/{id}', [MedicalRecordController::class, 'getRecordsByHewan'])->name('rekam-medis.hewan');
    });
});

Route::middleware(['auth', 'status', 'role:staff,dokter,super_admin'])->group(function () {
    //get data
    Route::middleware('throttle:50,1')->group(function () {
        //all data
        Route::get('pemilik/getAllData', [AnimalOwnerController::class, 'getAllData'])->name('pemilik.getAllData');
        Route::get('hewan/getAllData', [AnimalController::class, 'getAllData'])->name('hewan.getAllData');
        Route::get('obat/getAllData', [DrugsController::class, 'getAllData'])->name('obat.getAllData');
        Route::get('tindakan/getAllData', [TreatmentController::class, 'getAllData'])->name('tindakan.getAllData');
        Route::get('pemeriksaan-penunjang/getAllData', [PemeriksaanPenunjangController::class, 'getAllData'])->name('pemeriksaan-penunjang.getAllData');

        //selected data
        Route::get('hewan/getById/{id}', [AnimalController::class, 'getById'])->name('hewan.getById');
        //active data
        Route::get('user/getDokterData', [UserAccountController::class, 'getDokterData'])->name('user.getDokterData');
        Route::get('pemilik/getData', [AnimalOwnerController::class, 'getData'])->name('pemilik.getData');
        Route::get('hewan/getData', [AnimalController::class, 'getData'])->name('hewan.getData');
        Route::get('hewan/get-by-period', [AnimalController::class, 'getDataByPeriod'])->name('hewan.getByPeriod');
        Route::get('obat/getData', [DrugsController::class, 'getData'])->name('obat.getData');
        Route::get('tindakan/getData', [TreatmentController::class, 'getData'])->name('tindakan.getData');
        Route::get('pemeriksaan-fisik/getData', function () {
            return \App\Models\MasterPemeriksaanFisik::all();
        })->name('pemeriksaan-fisik.getData');
        Route::get('diagnosa/getData', function () {
            return \App\Models\MasterDiagnosa::all();
        })->name('diagnosa.getData');
        Route::get('pemeriksaan-penunjang/getData', [PemeriksaanPenunjangController::class, 'getData'])->name('pemeriksaan-penunjang.getData');
    });
});

Route::middleware(['auth', 'status', 'role:staff'])->group(function () {
    //register pasien
    Route::get('register-pasien', [PatientController::class, 'create'])->name('register-pasien');
    Route::post('hewan/register', [AnimalController::class, 'store'])->name('hewan.register');
    Route::post('pemilik/register', [AnimalOwnerController::class, 'store'])->name('pemilik.register');

    //management data page
    Route::get('data-pemilik-pasien', [PatientController::class, 'index'])->name('data-pemilik-pasien');

    Route::get('daftar-pembayaran', [InvoiceController::class, 'index'])->name('daftar-pembayaran');
    Route::get('buat-invoice', [InvoiceController::class, 'create'])->name('buat-invoice');

    // get data invoice
    Route::middleware('throttle:50,1')->group(function () {
        Route::get('invoice/getAllData', [InvoiceController::class, 'getAllData'])->name('invoice.getAllData');
    });

    // Invoice CRUD
    Route::post('invoice/store', [InvoiceController::class, 'store'])->name('invoice.store');
    Route::get('invoice/{id}', [InvoiceController::class, 'show'])->name('invoice.show');
    Route::post('invoice/{id}/confirm-payment', [InvoiceController::class, 'confirmPayment'])->name('invoice.confirmPayment');
    Route::get('cetak-invoice/{id}', [InvoiceController::class, 'print'])->name('invoice.print');

    // Pemilik CRUD Routes
    Route::post('pemilik/store', [AnimalOwnerController::class, 'store'])->name('pemilik.store');
    Route::put('pemilik/{pemilik}', [AnimalOwnerController::class, 'update'])->name('pemilik.update');
    // Route::delete('pemilik/{pemilik}', [AnimalOwnerController::class, 'destroy'])->name('pemilik.delete');
    Route::put('pemilik/{pemilik}/toggle-active', [AnimalOwnerController::class, 'toggleActive'])->name('pemilik.toggleActive');

    // Hewan CRUD Routes
    Route::post('hewan/store', [AnimalController::class, 'store'])->name('hewan.store');
    Route::put('hewan/{hewan}', [AnimalController::class, 'update'])->name('hewan.update');
    // Route::delete('hewan/{hewan}', [AnimalController::class, 'destroy'])->name('hewan.delete');
    Route::put('hewan/{hewan}/toggle-active', [AnimalController::class, 'toggleActive'])->name('hewan.toggleActive');
});

Route::middleware(['auth', 'status', 'role:staff,super_admin'])->group(function () {
    Route::get('data-obat-terapi', function () {
        return Inertia::render('Dashboard/Staff/Management/data-obat-terapi');
    })->name('data-obat-terapi');
    Route::get('data-pemeriksaan-penunjang', [PemeriksaanPenunjangController::class, 'index'])->name('data-pemeriksaan-penunjang');
    Route::get('data-jenis-hewan', [TypeofAnimalController::class, 'index'])->name('data-jenis-hewan');

    // Obat CRUD Routes
    Route::post('obat/store', [DrugsController::class, 'store'])->name('obat.store');
    Route::put('obat/{obat}', [DrugsController::class, 'update'])->name('obat.update');
    // Route::delete('obat/{obat}', [DrugsController::class, 'destroy'])->name('obat.delete');
    Route::put('obat/{obat}/toggle-active', [DrugsController::class, 'toggleActive'])->name('obat.toggleActive');

    // Tindakan CRUD Routes
    Route::post('tindakan/store', [TreatmentController::class, 'store'])->name('tindakan.store');
    Route::put('tindakan/{tindakan}', [TreatmentController::class, 'update'])->name('tindakan.update');
    // Route::delete('tindakan/{tindakan}', [TreatmentController::class, 'destroy'])->name('tindakan.delete');
    Route::put('tindakan/{tindakan}/toggle-active', [TreatmentController::class, 'toggleActive'])->name('tindakan.toggleActive');

    // Pemeriksaan Penunjang CRUD Routes
    Route::post('pemeriksaan-penunjang/store', [PemeriksaanPenunjangController::class, 'store'])->name('pemeriksaan-penunjang.store');
    Route::put('pemeriksaan-penunjang/{pemeriksaanPenunjang}', [PemeriksaanPenunjangController::class, 'update'])->name('pemeriksaan-penunjang.update');
    Route::put('pemeriksaan-penunjang/{pemeriksaanPenunjang}/toggle-active', [PemeriksaanPenunjangController::class, 'toggleActive'])->name('pemeriksaan-penunjang.toggleActive');

    // Jenis Hewan CRUD Routes
    Route::post('jenis-hewan/store', [TypeofAnimalController::class, 'store'])->name('jenis-hewan.store');
    Route::put('jenis-hewan/{jenisHewan}', [TypeofAnimalController::class, 'update'])->name('jenis-hewan.update');
    Route::put('jenis-hewan/{jenisHewan}/toggle-active', [TypeofAnimalController::class, 'toggleActive'])->name('jenis-hewan.toggleActive');
    Route::get('jenis-hewan/getAllData', [TypeofAnimalController::class, 'getAllData'])->name('jenis-hewan.getAllData');
    Route::get('jenis-hewan/getData', [TypeofAnimalController::class, 'getData'])->name('jenis-hewan.getData');
});

Route::middleware(['auth', 'status', 'role:super_admin'])->group(function () {
    Route::get('kelola-akun', [UserAccountController::class, 'index'])->name('kelola-akun');
    Route::middleware('throttle:10,1')->group(function () {
        Route::get('akun/getData', [UserAccountController::class, 'getData'])->name('akun.getData');
    });
    Route::post('akun/store', [UserAccountController::class, 'store'])->name('akun.store');
    Route::put('akun/{user}/email', [UserAccountController::class, 'updateEmail'])->name('akun.updateEmail');
    Route::middleware('throttle:3,1')->group(function () {
        Route::post('akun/{user}/reset-password', [UserAccountController::class, 'sendResetPassword'])->name('akun.sendResetPassword');
    });
    Route::put('akun/{user}/toggle-active', [UserAccountController::class, 'toggleActive'])->name('akun.toggleActive');
});

require __DIR__.'/auth.php';

