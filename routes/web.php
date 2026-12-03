<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudioController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog-studio', [HomeController::class, 'katalogStudio'])->name('user.katalog-studio');

// ===== POV ADMIN ===== //
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/data-studio', [StudioController::class, 'index'])->name('data-studio');
});