<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\OtpService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class PasswordResetController extends Controller
{
    protected OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Show forgot password form
     */
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send OTP to email
     */
    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak terdaftar di sistem kami',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($this->otpService->generateAndSendOtp($user, 'reset_password')) {
            return redirect()->route('password.verify-otp', ['email' => $user->email])
                ->with('success', 'Kode OTP telah dikirim ke email Anda');
        }

        return back()->withErrors('Gagal mengirim kode OTP. Silakan coba lagi');
    }

    /**
     * Show OTP verification form for password reset
     */
    public function showVerifyOtp(Request $request): View|RedirectResponse
    {
        $email = $request->query('email');
        
        if (!$email) {
            return redirect()->route('password.forgot')->withErrors('Email tidak ditemukan');
        }

        $user = User::where('email', $email)->first();
        
        if (!$user) {
            return redirect()->route('password.forgot')->withErrors('Email tidak terdaftar');
        }

        return view('auth.verify-otp-reset', ['email' => $email]);
    }

    /**
     * Verify OTP for password reset
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp_code' => 'required|string|size:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors('Email tidak ditemukan');
        }

        // Check if OTP is valid (but don't mark email as verified)
        if (
            $user->otp_code === $request->otp_code &&
            $user->otp_expires_at &&
            \Carbon\Carbon::now()->isBefore($user->otp_expires_at)
        ) {
            return redirect()->route('password.reset', ['email' => $user->email, 'otp' => $request->otp_code])
                ->with('success', 'OTP terverifikasi. Silakan buat password baru');
        }

        return back()->withErrors('Kode OTP tidak valid atau sudah kadaluarsa');
    }

    /**
     * Show reset password form
     */
    public function showResetForm(Request $request): View|RedirectResponse
    {
        $email = $request->query('email');
        $otp = $request->query('otp');

        if (!$email || !$otp) {
            return redirect()->route('password.forgot')->withErrors('Data tidak lengkap');
        }

        $user = User::where('email', $email)->first();
        
        if (!$user || $user->otp_code !== $otp) {
            return redirect()->route('password.forgot')->withErrors('Link reset password tidak valid');
        }

        return view('auth.reset-password', ['email' => $email, 'otp' => $otp]);
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || $user->otp_code !== $request->otp) {
            return back()->withErrors('Data tidak valid');
        }

        // Update password and clear OTP
        $user->update([
            'password' => Hash::make($request->password),
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        return redirect()->route('login')
            ->with('success', 'Password berhasil diubah. Silakan login dengan password baru Anda');
    }

    /**
     * Resend OTP
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($this->otpService->resendOtp($user, 'reset_password')) {
            return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda');
        }

        return back()->withErrors('Silakan tunggu beberapa saat sebelum meminta kode baru');
    }
}
