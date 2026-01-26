<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SekolahController;
// PENTING: Import Middleware yang baru dibuat
use App\Http\Middleware\IsSuperadmin;
use App\Http\Controllers\SchoolProfileController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\PemdaController;
use App\Http\Controllers\KodeSuratController;
use App\Http\Controllers\SppdController;
use App\Http\Controllers\SmtpController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AppUpdateController;
use App\Http\Controllers\SuperadminProfileController;
use App\Http\Controllers\DasarHukumController;


/*
|--------------------------------------------------------------------------
| Web Routes (FINAL)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Group GUEST
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    // LUPA PASSWORD
    Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

// Group AUTH
Route::middleware('auth')->group(function () {

    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');

    // Bagian Dashboard tak ubah kesini
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // MENU PENGATURAN SEKOLAH
    Route::get('/pengaturan-sekolah', [SchoolProfileController::class, 'index'])->name('sekolah.profile');
    Route::put('/pengaturan-sekolah', [SchoolProfileController::class, 'update'])->name('sekolah.profile.update');
    // MENU KODE SURAT
    Route::get('/kode-surat', [KodeSuratController::class, 'index'])->name('kode_surat.index');
    Route::put('/kode-surat', [KodeSuratController::class, 'update'])->name('kode_surat.update');
    //MENU SPPD
    Route::resource('sppd', SppdController::class);
    // Route khusus cetak
    Route::get('/sppd/{id}/print', [SppdController::class, 'print'])->name('sppd.print');

    Route::resource('pegawai', PegawaiController::class);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // MENU DASAR HUKUM (Accessible by both admin_sekolah and superadmin)
    Route::get('/dasar-hukum', [DasarHukumController::class, 'index'])->name('dasar_hukum.index');
    Route::put('/dasar-hukum', [DasarHukumController::class, 'update'])->name('dasar_hukum.update');
    Route::post('/dasar-hukum/get-sekolah', [DasarHukumController::class, 'getSekolah'])->name('dasar_hukum.get_sekolah');

    // GROUP SUPERADMIN (Sekarang sudah aman karena class IsSuperadmin sudah ada)
    Route::middleware(IsSuperadmin::class)->group(function () {
        Route::get('/sekolah', [SekolahController::class, 'index'])->name('sekolah.index');
        Route::get('/sekolah/{id}/edit', [SekolahController::class, 'edit'])->name('sekolah.edit');
        Route::put('/sekolah/{id}', [SekolahController::class, 'update'])->name('sekolah.update');
        Route::delete('/sekolah/{id}', [SekolahController::class, 'destroy'])->name('sekolah.destroy');
        Route::post('/sekolah/{id}/reset-password', [SekolahController::class, 'resetPassword'])->name('sekolah.resetPassword');

        // Master Data (Jabatan & Golongan)
        Route::get('/master-data', [MasterDataController::class, 'index'])->name('master.index');
        Route::post('/master-data/jabatan', [MasterDataController::class, 'storeJabatan'])->name('master.jabatan.store');
        Route::delete('/master-data/jabatan/{id}', [MasterDataController::class, 'destroyJabatan'])->name('master.jabatan.destroy');
        Route::post('/master-data/golongan', [MasterDataController::class, 'storeGolongan'])->name('master.golongan.store');
        Route::delete('/master-data/golongan/{id}', [MasterDataController::class, 'destroyGolongan'])->name('master.golongan.destroy');

        // ROUTE PROFIL PEMDA
        Route::get('/profil-pemda', [PemdaController::class, 'index'])->name('pemda.index');
        Route::put('/profil-pemda', [PemdaController::class, 'update'])->name('pemda.update');

        // Pengaturan SMTP
        Route::get('/pengaturan-email', [SmtpController::class, 'index'])->name('smtp.index');
        Route::put('/pengaturan-email', [SmtpController::class, 'update'])->name('smtp.update');

        // MENU UPDATE APLIKASI
        Route::get('/update-aplikasi', [AppUpdateController::class, 'index'])->name('app.update.index');
        Route::post('/update-aplikasi', [AppUpdateController::class, 'update'])->name('app.update.process');
        Route::post('/update-aplikasi/save-token', [AppUpdateController::class, 'saveToken'])->name('app.update.saveToken');
        Route::post('/update-aplikasi/clear-config', [AppUpdateController::class, 'clearConfig'])->name('app.update.clearConfig');
        Route::post('/update-aplikasi/clear-cache', [AppUpdateController::class, 'clearCache'])->name('app.update.clearCache');
        Route::post('/update-aplikasi/run-migration', [AppUpdateController::class, 'runMigration'])->name('app.update.runMigration');
        Route::post('/update-aplikasi/symlink-storage', [AppUpdateController::class, 'symlinkStorage'])->name('app.update.symlinkStorage');

        // PROFIL SUPERADMIN (Ganti Password)
        Route::get('/superadmin/profile', [SuperadminProfileController::class, 'edit'])->name('superadmin.profile');
        Route::put('/superadmin/profile', [SuperadminProfileController::class, 'update'])->name('superadmin.profile.update');
        //
        Route::prefix('master')->name('master.')->group(function () {

            // Halaman Utama
            Route::get('/', [MasterDataController::class, 'index'])->name('index');

            // CRUD Jabatan
            Route::post('/jabatan', [MasterDataController::class, 'storeJabatan'])->name('jabatan.store');
            Route::get('/jabatan/{id}/edit', [MasterDataController::class, 'editJabatan'])->name('jabatan.edit');
            Route::put('/jabatan/{id}', [MasterDataController::class, 'updateJabatan'])->name('jabatan.update');
            Route::delete('/jabatan/{id}', [MasterDataController::class, 'destroyJabatan'])->name('jabatan.destroy');

            // CRUD Golongan
            Route::post('/golongan', [MasterDataController::class, 'storeGolongan'])->name('golongan.store');
            Route::get('/golongan/{id}/edit', [MasterDataController::class, 'editGolongan'])->name('golongan.edit');
            Route::put('/golongan/{id}', [MasterDataController::class, 'updateGolongan'])->name('golongan.update');
            Route::delete('/golongan/{id}', [MasterDataController::class, 'destroyGolongan'])->name('golongan.destroy');
        });
    });
});
