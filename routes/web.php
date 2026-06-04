<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('mobil')->group(function () {
    Route::get('/', [CarController::class, 'index'])->name('cars.index');
    Route::get('/{slug}', [CarController::class, 'show'])->name('cars.show');
});

Route::prefix('tes-drive')->group(function () {
    Route::get('/', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/', [BookingController::class, 'store'])->name('bookings.store')->middleware('auth');
    Route::get('/konfirmasi', [BookingController::class, 'confirmation'])->name('bookings.confirmation');
    Route::get('/{id}', [BookingController::class, 'show'])->name('bookings.show')->middleware('auth');
});

Route::prefix('blog')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('blog.show');
});

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::prefix('mobil')->group(function () {
        Route::get('/', [AdminController::class, 'carIndex'])->name('admin.cars.index');
        Route::get('/buat', [AdminController::class, 'carCreate'])->name('admin.cars.create');
        Route::post('/', [AdminController::class, 'carStore'])->name('admin.cars.store');
        Route::get('/{car}/edit', [AdminController::class, 'carEdit'])->name('admin.cars.edit');
        Route::put('/{car}', [AdminController::class, 'carUpdate'])->name('admin.cars.update');
        Route::delete('/{car}', [AdminController::class, 'carDestroy'])->name('admin.cars.destroy');
    });

    Route::prefix('pesanan')->group(function () {
        Route::get('/', [AdminController::class, 'bookingIndex'])->name('admin.bookings.index');
        Route::put('/{booking}', [AdminController::class, 'bookingUpdate'])->name('admin.bookings.update');
    });
});

require __DIR__.'/auth.php';
