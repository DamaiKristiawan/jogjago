<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaketController as AdminPaketController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;

// ═══════════════════════════════
// PUBLIC
// ═══════════════════════════════
Route::get('/', [HomeController::class, 'index'])->name('home');

// Paket publik
Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');
Route::get('/paket/{slug}', [PaketController::class, 'show'])->name('paket.show');

// Booking publik
Route::get('/cek-pesanan',  [BookingController::class, 'cek'])->name('booking.cek');
Route::post('/cek-pesanan', [BookingController::class, 'cekStatus'])->name('booking.cekStatus');

Route::get('/booking/success/{kode}',    [BookingController::class, 'success'])->name('booking.success');
Route::get('/booking/{paket}',           [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking/{paket}',          [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/{booking}/confirm', [BookingController::class, 'confirm'])->name('booking.confirm');
Route::post('/booking/{booking}/upload', [BookingController::class, 'uploadBukti'])->name('booking.upload');

// Booking via modal (dari halaman utama)
Route::post('/booking/modal/{paket}',    [BookingController::class, 'storeModal'])->name('booking.modal');
Route::get('/cek-pesanan/api', [BookingController::class, 'cekApi'])->name('booking.cekApi');


// ═══════════════════════════════
// ADMIN
// ═══════════════════════════════
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('paket', AdminPaketController::class);
        Route::get('/booking',                    [AdminBookingController::class, 'index'])->name('booking.index');
        Route::get('/booking/{booking}',          [AdminBookingController::class, 'show'])->name('booking.show');
        Route::patch('/booking/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('booking.updateStatus');
    });

});