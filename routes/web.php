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
    Route::get('/{car:slug}', [CarController::class, 'show'])->name('cars.show');
});

Route::prefix('tes-drive')->group(function () {
    Route::get('/', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/', [BookingController::class, 'store'])->name('bookings.store')->middleware('auth');
    Route::get('/konfirmasi', [BookingController::class, 'confirmation'])->name('bookings.confirmation');
    Route::get('/{id}', [BookingController::class, 'show'])->name('bookings.show')->middleware('auth');
});

Route::prefix('blog')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
});

Route::get('/tentang-kami', function () {
    return view('about');
})->name('about');

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::prefix('pelanggan')->group(function () {
        Route::get('/', [AdminController::class, 'customerIndex'])->name('admin.customers.index');
        Route::get('/verifikasi', [AdminController::class, 'customerVerificationIndex'])->name('admin.customers.verification');
        Route::put('/{user}/verify', [AdminController::class, 'verifyCustomer'])->name('admin.customers.verify');
        Route::put('/{user}/unverify', [AdminController::class, 'unverifyCustomer'])->name('admin.customers.unverify');
    });

    Route::prefix('mobil')->group(function () {
        Route::get('/', [AdminController::class, 'carIndex'])->name('admin.cars.index');
        Route::get('/buat', [AdminController::class, 'carCreate'])->name('admin.cars.create');
        Route::post('/', [AdminController::class, 'carStore'])->name('admin.cars.store');
        Route::get('/{car}/edit', [AdminController::class, 'carEdit'])->name('admin.cars.edit');
        Route::put('/{car}', [AdminController::class, 'carUpdate'])->name('admin.cars.update');
        Route::delete('/{car}', [AdminController::class, 'carDestroy'])->name('admin.cars.destroy');
    });

    Route::prefix('blog')->group(function () {
        Route::get('/', [AdminController::class, 'blogIndex'])->name('admin.blogs.index');
        Route::get('/buat', [AdminController::class, 'blogCreate'])->name('admin.blogs.create');
        Route::post('/', [AdminController::class, 'blogStore'])->name('admin.blogs.store');
        Route::get('/{post}/edit', [AdminController::class, 'blogEdit'])->name('admin.blogs.edit');
        Route::put('/{post}', [AdminController::class, 'blogUpdate'])->name('admin.blogs.update');
        Route::delete('/{post}', [AdminController::class, 'blogDestroy'])->name('admin.blogs.destroy');
    });

    // Admin purchase management
    Route::get('/purchases/create', [AdminController::class, 'purchaseCreate'])->name('admin.purchases.create');
    Route::post('/purchases', [AdminController::class, 'purchaseStore'])->name('admin.purchases.store');

    Route::prefix('payments')->group(function () {
        Route::get('/', [AdminController::class, 'paymentIndex'])->name('admin.payments.index');
        Route::put('/{payment}/confirm', [AdminController::class, 'paymentConfirm'])->name('admin.payments.confirm');
        Route::delete('/{payment}', [AdminController::class, 'paymentDestroy'])->name('admin.payments.destroy');
    });

    Route::prefix('pesanan')->group(function () {
        Route::get('/', [AdminController::class, 'bookingIndex'])->name('admin.bookings.index');
        Route::put('/{booking}', [AdminController::class, 'bookingUpdate'])->name('admin.bookings.update');
    });
});

require __DIR__.'/auth.php';

// Customer account routes
use App\Http\Controllers\CustomerController;

Route::middleware('auth')->group(function () {
    Route::get('/account/profile', [CustomerController::class, 'profile'])->name('customer.profile');
        Route::get('/account/checkout', [CustomerController::class, 'checkout'])->name('customer.checkout');
    Route::post('/account/profile', [CustomerController::class, 'updateProfile'])->name('customer.profile.update');
    Route::post('/account/payments', [CustomerController::class, 'recordPayment'])->name('customer.payment.record');
    Route::post('/account/profile/password', [CustomerController::class, 'updatePassword'])->name('customer.profile.password');

    Route::get('/account/wishlist', [CustomerController::class, 'wishlist'])->name('customer.wishlist');
    Route::post('/account/wishlist/add/{car}', [CustomerController::class, 'addToWishlist'])->name('customer.wishlist.add');
    Route::post('/account/wishlist/toggle/{car}', [CustomerController::class, 'toggleWishlist'])->name('customer.wishlist.toggle');
    Route::get('/account/wishlist/remove/{id}', [CustomerController::class, 'removeWishlist'])->name('customer.wishlist.remove');
});

use App\Http\Controllers\PaymentController;

// Payment routes
Route::get('/payments/{booking}/pay', [PaymentController::class, 'showPayForm'])->name('payments.show')->middleware('auth');
Route::post('/payments/create-va', [PaymentController::class, 'createVA'])->name('payments.create-va')->middleware('auth');
Route::post('/payments/callback', [PaymentController::class, 'callback'])->name('payments.callback');
Route::get('/payments/status/{order_id}', [PaymentController::class, 'status'])->name('payments.status');

