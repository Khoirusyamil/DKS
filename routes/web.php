<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\DokumentasiController;
use App\Http\Controllers\admin\UnitKerjaController;
use App\Http\Controllers\admin\NamaKegiatanController;
use App\Http\Controllers\admin\JenisDokumenController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\user\DashboardController;
use App\Http\Controllers\user\KelolaDokumentasiController;
use App\Http\Controllers\user\PencarianController;
use App\Http\Controllers\user\HomeController;
use App\Http\Controllers\user\FileController;
use Illuminate\Support\Facades\Mail;

// Route::get('/', [HomeController::class, 'index'])->name('home');

    // Route::get('/tes-email', function () {
    //     try {
    //         Mail::raw('Tes kirim email via SendGrid', function ($message) {
    //             $message->to('emailtujuan@example.com')
    //                     ->subject('Tes SendGrid');
    //         });
    //         return '✅ Email berhasil dikirim!';
    //     } catch (\Exception $e) {
    //         return '❌ Error: ' . $e->getMessage();
    //     }
    // });

    // Home route dengan controller
    Route::get('/', [HomeController::class, 'index'])
        ->name('home');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login');

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');
    
    Route::get('/auth/google/login', [GoogleController::class, 'redirectForLogin'])
        ->name('google.login');
    Route::get('/auth/google/login/callback', [GoogleController::class, 'callbackForLogin']);

    Route::get('/auth/google/register', [GoogleController::class, 'redirectForRegister'])
        ->name('google.register');
    Route::get('/auth/google/register/callback', [GoogleController::class, 'callbackForRegister']);

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->middleware('guest')
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('guest')
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->middleware('guest')
        ->name('password.reset');

    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->middleware('guest')
        ->name('password.update');

    Route::middleware(['auth'])->group(function () {
        // Grup route admin dengan prefix dan namespace
        Route::prefix('admin')->name('admin.')->group(function () {
            // Admin dashboard dengan controller
            Route::get('/dashboard', [AdminController::class, 'index'])
                ->name('dashboard');
                
            Route::get('/unit_kerja', [UnitKerjaController::class, 'index'])
                ->name('unit_kerja');
            Route::post('/unit_kerja/store', [UnitKerjaController::class, 'store'])
                ->name('unit_kerja.store');
            Route::get('/unit_kerja/{id}/edit', [UnitKerjaController::class, 'edit'])
                ->name('unit_kerja.edit');
            Route::put('/unit_kerja/update/{id}', [UnitKerjaController::class, 'update'])
                ->name('unit_kerja.update');
            Route::delete('/unit_kerja/{id}', [UnitKerjaController::class, 'destroy'])
                ->name('unit_kerja.destroy');

            Route::get('/nama_kegiatan', [NamaKegiatanController::class, 'index'])
                ->name('nama_kegiatan');
            Route::post('/nama_kegiatan/store', [NamaKegiatanController::class, 'store'])
                ->name('nama_kegiatan.store');
            Route::get('/nama_kegiatan/{id}/edit', [NamaKegiatanController::class, 'edit'])
                ->name('nama_kegiatan.edit');
            Route::put('/nama_kegiatan/update/{id}', [NamaKegiatanController::class, 'update'])
                ->name('nama_kegiatan.update');
            Route::delete('/nama_kegiatan/{id}', [NamaKegiatanController::class, 'destroy'])
                ->name('nama_kegiatan.destroy');

            Route::get('/jenis_dokumen', [JenisDokumenController::class, 'index'])
                ->name('jenis_dokumen');
            Route::post('/jenis_dokumen/store', [JenisDokumenController::class, 'store'])
                ->name('jenis_dokumen.store');
            Route::get('/jenis_dokumen/{id}/edit', [JenisDokumenController::class, 'edit'])
                ->name('jenis_dokumen.edit');
            Route::put('/jenis_dokumen/update/{id}', [JenisDokumenController::class, 'update'])
                ->name('jenis_dokumen.update');
            Route::delete('/jenis_dokumen/{id}', [JenisDokumenController::class, 'destroy'])
                ->name('jenis_dokumen.destroy');

            Route::get('/users', [UserController::class, 'index'])
                ->name('users');
            Route::post('/users/store', [UserController::class, 'store'])
                ->name('users.store');
            Route::get('/users/{id}/edit', [UserController::class, 'edit'])
                ->name('users.edit');
            Route::put('/users/update/{id}', [UserController::class, 'update'])
                ->name('users.update');
            Route::delete('/users/{id}', [UserController::class, 'destroy'])
                ->name('users.destroy');

            Route::get('/dokumentasi', [DokumentasiController::class, 'index'])
                ->name('dokumentasi');
            Route::post('/dokumentasi/store', [DokumentasiController::class, 'store'])
                ->name('dokumentasi.store');
            Route::get('/dokumentasi/{id}/edit', [DokumentasiController::class, 'edit'])
                ->name('dokumentasi.edit');
            Route::put('/dokumentasi/update/{id}', [DokumentasiController::class, 'update'])
                ->name('dokumentasi.update');
            Route::delete('/dokumentasi/{id}', [DokumentasiController::class, 'destroy'])
                ->name('dokumentasi.destroy');
            Route::get('/dokumentasi/{id}/view', [DokumentasiController::class, 'view'])
                ->name('dokumentasi.view');
            Route::get('/dokumentasi/download/{id}', [DokumentasiController::class, 'download'])
                ->name('dokumentasi.download');

        });
    });

    Route::middleware(['auth'])->group(function () {
        Route::prefix('user')->name('user.')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'dashboard'])
                ->name('dashboard');

            Route::get('/dokumentasi', [KelolaDokumentasiController::class, 'index'])
                ->name('dokumentasi');
            Route::post('/dokumentasi/store', [KelolaDokumentasiController::class, 'store'])
                ->name('dokumentasi.store');
            Route::get('/dokumentasi/{id}/edit', [KelolaDokumentasiController::class, 'edit'])
                ->name('dokumentasi.edit');
            Route::put('/dokumentasi/update/{id}', [KelolaDokumentasiController::class, 'update'])
                ->name('dokumentasi.update');
            Route::delete('/dokumentasi/{id}', [KelolaDokumentasiController::class, 'destroy'])
                ->name('dokumentasi.destroy');
            Route::get('/dokumentasi/{id}/view', [KelolaDokumentasiController::class, 'view'])
                ->name('dokumentasi.view');
            Route::get('/dokumentasi/download/{id}', [KelolaDokumentasiController::class, 'download'])
                ->name('dokumentasi.download');

            Route::get('/pencarian', [PencarianController::class, 'index'])
                ->name('pencarian');
            Route::get('/pencarian/{id}/view', [PencarianController::class, 'view'])
                ->name('pencarian.view');
            Route::get('/pencarian/download/{id}', [PencarianController::class, 'download'])
                ->name('pencarian.download');

            Route::get('/file', [FileController::class, 'index'])
                ->name('file');    
            Route::post('/upload-dokumentasi', [FileController::class, 'store'])
                ->name('file.store');
        });
    });


