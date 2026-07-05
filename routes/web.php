<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;

// ✅ Halaman Utama
Route::get('/', [MediaController::class, 'beranda'])->name('beranda');

// ✅ Rute Belum Login
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/post-login', [AuthController::class, 'postLogin'])->name('post.login');
});

// ✅ Logout
Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');

// ✅ RUTE PENGGUNA BIASA (WAJIB ADA INI!)
Route::middleware(['auth'])->group(function () {
    Route::get('/beranda', [MediaController::class, 'beranda'])->name('user.dashboard');
    // ✅ INI YANG HILANG: Rute Halaman Detail Media
    Route::get('/media/{id}', [MediaController::class, 'show'])->name('user.media.detail');
});

// ✅ RUTE KHUSUS ADMIN
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'adminDashboard'])->name('dashboard');
    Route::resource('category', CategoryController::class);
    Route::resource('distributor', DistributorController::class);
    Route::resource('media', MediaController::class);
    Route::resource('users', UserController::class);
});