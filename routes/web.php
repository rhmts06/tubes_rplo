<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StoreProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tamu (belum login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:8,1');

    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store']);

    Route::get('/lupa-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Sudah login, belum verifikasi email
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/verifikasi-email', [VerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/verifikasi-email/{id}/{hash}', [VerificationController::class, 'verify'])
        ->middleware('signed')->name('verification.verify');
    Route::post('/verifikasi-email/kirim-ulang', [VerificationController::class, 'send'])
        ->middleware('throttle:6,1')->name('verification.send');
});

/*
|--------------------------------------------------------------------------
| Aplikasi (login + email terverifikasi)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('/', '/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/kasir', [PosController::class, 'index'])->name('pos.index');
    Route::post('/kasir/transaksi', [PosController::class, 'checkout'])->name('pos.checkout');
    Route::post('/kasir/transaksi/{transaction}/batal', [PosController::class, 'cancel'])->name('pos.cancel');

    Route::resource('stok', ProductController::class)
        ->except('show')
        ->parameters(['stok' => 'product'])
        ->names('products');

    Route::get('/laporan/csv', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/laporan/pdf', [ReportController::class, 'printPdf'])->name('reports.pdf');
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::patch('/laporan/transaksi/{transaction}/lunasi', [ReportController::class, 'settle'])->name('reports.settle');

    Route::get('/profil-warung', [StoreProfileController::class, 'show'])->name('store.show');
    Route::get('/profil-warung/edit', [StoreProfileController::class, 'edit'])->name('store.edit');
    Route::put('/profil-warung', [StoreProfileController::class, 'update'])->name('store.update');
});
