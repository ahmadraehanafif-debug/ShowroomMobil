<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\OtpService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OtpVerificationController extends Controller
{
    protected OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Show OTP verification form
     */
    public function show(Request $request): View|RedirectResponse
    {
        $email = $request->query('email');
        
        if (!$email) {
            return redirect()->route('register')->withErrors('Email tidak ditemukan');
        }

        $user = User::where('email', $email)->first();
        
        if (!$user || $user->email_verified_at) {
            return redirect()->route('login')->with('info', 'Email sudah terverifikasi atau akun tidak ditemukan');
        }

        return view('auth.verify-otp', ['email' => $email]);
    }

    /**
     * Verify OTP code
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp_code' => 'required|string|size:6',
        ], [
            'otp_code.required' => 'Kode OTP wajib diisi',
            'otp_code.size' => 'Kode OTP harus 6 digit',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors('Email tidak ditemukan');
        }

        if ($user->email_verified_at) {
            return redirect()->route('login')->with('info', 'Email sudah terverifikasi');
        }

        if ($this->otpService->verifyOtp($user, $request->otp_code)) {
            auth()->login($user);
            return redirect()->route('home')->with('success', 'Email berhasil diverifikasi! Selamat datang di Showroom Mobil');
        }

        return back()->withErrors('Kode OTP tidak valid atau sudah kadaluarsa. Silakan coba lagi.');
    }

    /**
     * Resend OTP code
     */
    public function resend(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors('Email tidak ditemukan');
        }

        if ($user->email_verified_at) {
            return back()->with('info', 'Email sudah terverifikasi');
        }

        if ($this->otpService->resendOtp($user, 'registration')) {
            return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda');
        }

        return back()->withErrors('Silakan tunggu beberapa saat sebelum meminta kode baru');
    }

    public function resendAjax(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Email tidak ditemukan.'], 404);
        }

        if ($user->email_verified_at) {
            return response()->json(['success' => false, 'message' => 'Email sudah terverifikasi.'], 422);
        }

        if ($this->otpService->resendOtp($user, 'registration')) {
            return response()->json(['success' => true, 'message' => 'Kode OTP baru berhasil dikirim ke email Anda.']);
        }

        return response()->json(['success' => false, 'message' => 'Silakan tunggu beberapa saat sebelum meminta kode baru.'], 429);
    }
}
