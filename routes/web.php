<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\Admin\StudioController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== POV PENGUNJUNG (Terbuka untuk Umum) ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog-studio', [HomeController::class, 'katalogStudio'])->name('user.katalog-studio');

// Keranjang Reservasi berbasis Session
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang/tambah/{studio}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::patch('/keranjang/update/{studio}', [KeranjangController::class, 'update'])->name('keranjang.update');
Route::delete('/keranjang/hapus/{studio}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

// ===== PROFIL (Semua yang sudah login) ===== //
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== KHUSUS ROLE USER (Checkout & Riwayat Reservasi) ===== //
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'proses'])->name('checkout.proses');
    Route::get('/reservasi-saya', [CheckoutController::class, 'riwayat'])->name('user.reservasi');
});

// ===== POV ADMIN (Wajib Login DAN Role Admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('studio', StudioController::class);
    Route::resource('kategori', KategoriController::class)->except('show');
    Route::resource('promo', PromoController::class)->except('show');

    // Transaksi Penjualan / Reservasi
    Route::get('/reservasi', [AdminReservasiController::class, 'index'])->name('reservasi.index');
    Route::patch('/reservasi/{reservasi}/status', [AdminReservasiController::class, 'updateStatus'])->name('reservasi.status');

    // Data Pengguna (Tugas 3 Modul 13)
    Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');
});

require __DIR__ . '/auth.php';