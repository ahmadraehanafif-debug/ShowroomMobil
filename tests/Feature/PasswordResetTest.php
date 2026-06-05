<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;
use Carbon\Carbon;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected OtpService $otpService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->otpService = app(OtpService::class);
        // Mock Mail for testing
        Mail::fake();
    }

    public function test_forgot_password_form_accessible()
    {
        $response = $this->get(route('password.forgot'));
        $response->assertStatus(200);
    }

    public function test_send_otp_with_valid_email()
    {
        $user = User::factory()->create(['email' => 'user@example.com']);

        $response = $this->post(route('password.send-otp'), [
            'email' => 'user@example.com'
        ]);

        $response->assertRedirect(route('password.verify-otp', ['email' => 'user@example.com']));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertNotNull($user->otp_code);
        $this->assertNotNull($user->otp_expires_at);
    }

    public function test_send_otp_with_non_existent_email()
    {
        $response = $this->post(route('password.send-otp'), [
            'email' => 'nonexistent@example.com'
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_verify_otp_form_accessible()
    {
        $user = User::factory()->create();
        $response = $this->get(route('password.verify-otp', ['email' => $user->email]));
        $response->assertStatus(200);
    }

    public function test_verify_otp_with_valid_code()
    {
        $user = User::factory()->create();
        $this->otpService->generateAndSendOtp($user, 'reset_password');
        $user->refresh();
        $otpCode = $user->otp_code;

        $response = $this->post(route('password.verify-otp-submit'), [
            'email' => $user->email,
            'otp_code' => $otpCode
        ]);

        $response->assertRedirect(route('password.reset', [
            'email' => $user->email,
            'otp' => $otpCode
        ]));
        $response->assertSessionHas('success');
    }

    public function test_verify_otp_with_invalid_code()
    {
        $user = User::factory()->create();
        $this->otpService->generateAndSendOtp($user, 'reset_password');

        $response = $this->post(route('password.verify-otp-submit'), [
            'email' => $user->email,
            'otp_code' => '000000'
        ]);

        $response->assertSessionHasErrors();
    }

    public function test_verify_otp_with_expired_code()
    {
        $user = User::factory()->create();
        $user->update([
            'otp_code' => '123456',
            'otp_expires_at' => Carbon::now()->subMinutes(1)
        ]);

        $response = $this->post(route('password.verify-otp-submit'), [
            'email' => $user->email,
            'otp_code' => '123456'
        ]);

        $response->assertSessionHasErrors();
    }

    public function test_reset_password_form_accessible()
    {
        $user = User::factory()->create();
        $this->otpService->generateAndSendOtp($user, 'reset_password');
        $user->refresh();
        $otp = $user->otp_code;

        $response = $this->get(route('password.reset', [
            'email' => $user->email,
            'otp' => $otp
        ]));

        $response->assertStatus(200);
    }

    public function test_update_password_with_valid_credentials()
    {
        $user = User::factory()->create();
        $oldPassword = $user->password;

        $this->otpService->generateAndSendOtp($user, 'reset_password');
        $user->refresh();
        $otp = $user->otp_code;

        $response = $this->post(route('password.update'), [
            'email' => $user->email,
            'otp' => $otp,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123'
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertNotEquals($oldPassword, $user->password);
        $this->assertNull($user->otp_code);
        $this->assertNull($user->otp_expires_at);
    }

    public function test_update_password_with_mismatched_confirmation()
    {
        $user = User::factory()->create();
        $this->otpService->generateAndSendOtp($user, 'reset_password');
        $user->refresh();
        $otp = $user->otp_code;

        $response = $this->post(route('password.update'), [
            'email' => $user->email,
            'otp' => $otp,
            'password' => 'newpassword123',
            'password_confirmation' => 'differentpassword'
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_resend_otp()
    {
        $user = User::factory()->create();
        $this->otpService->generateAndSendOtp($user, 'reset_password');
        $user->update(['otp_expires_at' => Carbon::now()->subMinutes(1)]);

        $response = $this->post(route('password.resend-otp'), [
            'email' => $user->email
        ]);

        $user->refresh();
        $response->assertSessionHas('success');
        $this->assertNotNull($user->otp_code);
    }

    public function test_otp_validity_checker()
    {
        $user = User::factory()->create();
        $this->otpService->generateAndSendOtp($user, 'registration');
        $user->refresh();

        $this->assertTrue($this->otpService->isOtpValid($user));

        $user->update(['otp_expires_at' => Carbon::now()->subMinutes(5)]);
        $this->assertFalse($this->otpService->isOtpValid($user));
    }
}
