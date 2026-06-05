<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    protected OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if ($user && $user->email_verified_at) {
            return response()->json([
                'success' => false,
                'message' => 'Email sudah terdaftar. Silakan login.',
            ], 422);
        }

        if (!$user) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'is_admin' => false,
            ]);
        } else {
            $user->update([
                'name' => $validated['name'],
                'password' => Hash::make($validated['password']),
            ]);
        }

        if ($this->otpService->generateAndSendOtp($user, 'registration')) {
            return response()->json([
                'success' => true,
                'message' => 'Kode OTP berhasil dikirim ke email Anda.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal mengirim OTP. Silakan coba lagi.',
        ], 500);
    }

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp_code' => 'required|string|size:6',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.exists' => 'Email tidak ditemukan',
            'otp_code.required' => 'Kode OTP wajib diisi',
            'otp_code.size' => 'Kode OTP harus 6 digit',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || $user->email_verified_at) {
            return back()->withInput()->withErrors('Email sudah terverifikasi atau tidak ditemukan.');
        }

        if ($this->otpService->verifyOtp($user, $validated['otp_code'])) {
            auth()->login($user);
            return redirect()->route('home')->with('success', 'Akun berhasil dibuat dan diverifikasi! Selamat datang di Showroom Mobil');
        }

        return back()->withInput()->withErrors(['otp_code' => 'Kode OTP tidak valid atau sudah kadaluarsa.']);
    }
}
