<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\Auth\PasswordResetController;

// Guest routes
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    
    // Register
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::post('/register/verify', [RegisteredUserController::class, 'verify'])->name('register.verify');
    
    // OTP Verification (Registration)
    Route::get('/verify-otp', [OtpVerificationController::class, 'show'])->name('otp.show');
    Route::post('/otp/resend-ajax', [OtpVerificationController::class, 'resendAjax'])->name('otp.resend.ajax');
    Route::post('/verify-otp', [OtpVerificationController::class, 'verify'])->name('otp.verify');
    Route::post('/resend-otp', [OtpVerificationController::class, 'resend'])->name('otp.resend');
    
    // Password Reset
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotPassword'])->name('password.forgot');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendOtp'])->name('password.send-otp');
    Route::get('/verify-reset-otp', [PasswordResetController::class, 'showVerifyOtp'])->name('password.verify-otp');
    Route::post('/verify-reset-otp', [PasswordResetController::class, 'verifyOtp'])->name('password.verify-otp-submit');
    Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'updatePassword'])->name('password.update');
    Route::post('/resend-reset-otp', [PasswordResetController::class, 'resendOtp'])->name('password.resend-otp');
});

// Authenticated routes
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

