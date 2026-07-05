<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;

Route::get('/', [MediaController::class, 'beranda'])->name('beranda');

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/post-login', [AuthController::class, 'postLogin'])->name('post.login');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'adminDashboard'])->name('dashboard');

    // ✅ Rute Kategori Sudah Benar
    Route::resource('category', CategoryController::class);
    Route::resource('distributor', DistributorController::class);
    Route::resource('media', MediaController::class);
    Route::resource('users', UserController::class);
});