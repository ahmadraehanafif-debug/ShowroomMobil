<?php

namespace App\Services;

use App\Models\User;
use App\Models\OtpCode;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Str;

class OtpService
{
    /**
     * Generate and send OTP code
     */
    public function generateAndSendOtp(User $user, string $purpose = 'registration'): bool
    {
        try {
            $otpCode = $this->generateOtpCode();

            // create otp record
            $expiresAt = Carbon::now()->addMinutes(10);

            $otp = OtpCode::create([
                'user_id' => $user->id ?? null,
                'email' => $user->email,
                'code' => $otpCode,
                'purpose' => $purpose,
                'expires_at' => $expiresAt,
                'used' => false,
            ]);

            // For backward-compatibility with password reset flow that uses
            // `users.otp_code` and `users.otp_expires_at`, persist the generated
            // OTP on the user record when purpose is reset_password.
            if ($purpose === 'reset_password' && $user) {
                $user->update([
                    'otp_code' => $otpCode,
                    'otp_expires_at' => $expiresAt,
                ]);
            }

            \Log::info('OTP Generated', [
                'email' => $user->email,
                'name' => $user->name,
                'otp_code' => $otpCode,
                'purpose' => $purpose,
                'expires_at' => $otp->expires_at->toDateTimeString(),
            ]);

            Mail::to($user->email)->send(new OtpMail($otpCode, $user->name, $purpose));

            return true;
        } catch (\Exception $e) {
            \Log::error('OTP Send Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Verify OTP code
     */
    public function verifyOtp(User $user, string $otpCode): bool
    {
        // find latest unused otp for this email and purpose
        $otp = OtpCode::where('email', $user->email)
            ->where('purpose', 'registration')
            ->where('used', false)
            ->where('code', $otpCode)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$otp) {
            return false;
        }

        if ($otp->expires_at && Carbon::now()->isAfter($otp->expires_at)) {
            return false;
        }

        // mark otp used and verify user
        $otp->update(['used' => true]);
        $user->update(['email_verified_at' => Carbon::now()]);

        return true;
    }

    /**
     * Generate random 6-digit OTP code
     */
    private function generateOtpCode(): string
    {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Check if OTP is still valid
     */
    public function isOtpValid(User $user): bool
    {
        $otp = OtpCode::where('email', $user->email)
            ->where('purpose', 'registration')
            ->where('used', false)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$otp) return false;

        return $otp->expires_at && Carbon::now()->isBefore($otp->expires_at);
    }

    /**
     * Resend OTP
     */
    public function resendOtp(User $user, string $purpose = 'registration'): bool
    {
        // For registration we keep a short throttle to prevent abuse (60s).
        // For reset_password we allow immediate resend so users can request
        // a fresh code without waiting.
        if ($purpose === 'registration') {
            $last = OtpCode::where('email', $user->email)
                ->where('purpose', $purpose)
                ->orderBy('created_at', 'desc')
                ->first();

            if ($last && Carbon::now()->diffInSeconds($last->created_at) < 60) {
                return false;
            }
        }

        return $this->generateAndSendOtp($user, $purpose);
    }
}
