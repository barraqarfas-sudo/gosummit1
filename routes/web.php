<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\GunungController as AdminGunung;
use App\Http\Controllers\User\GunungController as UserGunung;

// --- RUTE PUBLIK (Bisa diakses tanpa login) ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cari-gunung', [UserGunung::class, 'index'])->name('cari');
Route::get('/gunung/{id}', [UserGunung::class, 'show'])->name('gunung.detail');

// --- RUTE USER (Wajib Login) ---
Route::middleware('auth')->group(function () {
    Route::get('/booking/{id_jalur}', [BookingController::class, 'index'])->name('user.booking');
    Route::post('/booking/store', [BookingController::class, 'store'])->name('user.booking.store');
    Route::get('/dashboard', [UserDashboard::class, 'index'])->name('user.dashboard');
   Route::post('/dashboard/upload/{id}', [App\Http\Controllers\User\DashboardController::class, 'uploadPembayaran'])->name('user.upload_pembayaran');
   Route::post('/check-quota', [BookingController::class, 'checkQuota'])->name('check.quota');
   Route::put('/booking/cancel/{id}', [App\Http\Controllers\User\DashboardController::class, 'cancel'])->name('user.booking.cancel');
});

// --- RUTE ADMIN (Wajib Login & Wajib Admin) ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::match(['get', 'post'], '/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('gunung', AdminGunung::class);
    Route::resource('jalur', App\Http\Controllers\Admin\JalurController::class);
    Route::resource('harga', App\Http\Controllers\Admin\HargaController::class);
    Route::resource('pemesanan', App\Http\Controllers\Admin\PemesananController::class)->only(['index', 'update', 'destroy']);
    Route::put('/pemesanan/batal/{id}', [App\Http\Controllers\Admin\PemesananController::class, 'batalkan'])->name('pemesanan.batalkan');
});

require __DIR__.'/auth.php'; // Rute bawaan Breeze