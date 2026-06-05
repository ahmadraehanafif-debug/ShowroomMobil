<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Console\Command;

class SendTestOtp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'otp:send {email} {--purpose=registration}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send OTP to a user for testing. Usage: php artisan otp:send user@email.com --purpose=reset_password';

    /**
     * Execute the console command.
     */
    public function handle(OtpService $otpService): int
    {
        $email = $this->argument('email');
        $purpose = $this->option('purpose');

        // Find user
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User with email '{$email}' not found.");
            return self::FAILURE;
        }

        $this->info("Sending OTP to {$user->name} ({$email})...");

        // Send OTP
        if ($otpService->generateAndSendOtp($user, $purpose)) {
            $this->success("OTP sent successfully!");
            $this->newLine();
            
            // Display OTP for development (check logs)
            $this->info("📧 OTP Details:");
            $this->line("   Email: " . $user->email);
            $this->line("   Name: " . $user->name);
            $this->line("   Purpose: " . $purpose);
            $this->line("   Expires: " . $user->otp_expires_at->diffForHumans());
            $this->newLine();
            
            $this->warn("ℹ️  OTP Code is logged in: storage/logs/laravel.log");
            $this->line("   Run: tail -f storage/logs/laravel.log");
            $this->newLine();
            
            return self::SUCCESS;
        }

        $this->error("Failed to send OTP. Check logs for details.");
        return self::FAILURE;
    }
}
