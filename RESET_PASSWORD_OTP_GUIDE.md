# Reset Password & OTP Feature Documentation

## Overview

Sistem reset password dan OTP (One-Time Password) telah diimplementasikan lengkap di aplikasi Showroom Mobil. Fitur ini memungkinkan pengguna untuk:

1. Reset password mereka jika lupa
2. Verifikasi email mereka menggunakan OTP
3. Mengirim ulang OTP jika tidak diterima

## Arsitektur

```
┌─────────────────────────────────────────────────────────────┐
│                      User Request                           │
└────────────────┬────────────────────────────────────────────┘
                 │
                 ▼
        ┌────────────────┐
        │ PasswordReset  │         ┌──────────────┐
        │  Controller    │◄───────►│ OtpService   │
        └────────────────┘         └──────────────┘
                 │                        │
                 │                        ├─► Generate OTP
                 │                        ├─► Send via Mail
                 │                        ├─► Verify OTP
                 │                        └─► Resend OTP
                 │
                 ▼
        ┌──────────────────┐
        │   User Model     │
        └──────────────────┘
         (otp_code, otp_expires_at)
```

## Database Fields

User model memiliki 2 field tambahan untuk OTP:

```php
'otp_code'       // Kode OTP 6 digit
'otp_expires_at' // Waktu expiry OTP (10 menit)
```

## Flow Diagram

### Password Reset Flow

```
┌────────────────────────────────────────────────────────────┐
│ 1. User klik "Lupa Password" di login page                 │
└────────────────┬───────────────────────────────────────────┘
                 │
                 ▼
┌────────────────────────────────────────────────────────────┐
│ 2. Masukkan email → POST /forgot-password                  │
│    Route: password.send-otp                                │
└────────────────┬───────────────────────────────────────────┘
                 │
                 ▼
┌────────────────────────────────────────────────────────────┐
│ 3. OTP digenerate dan dikirim via email                    │
│    - OTP: 6 digit random                                   │
│    - Expires: 10 menit                                     │
│    - Logged: storage/logs/laravel.log                      │
└────────────────┬───────────────────────────────────────────┘
                 │
                 ▼
┌────────────────────────────────────────────────────────────┐
│ 4. Verifikasi OTP → GET /verify-reset-otp?email=...       │
│    Route: password.verify-otp                              │
└────────────────┬───────────────────────────────────────────┘
                 │
                 ▼
┌────────────────────────────────────────────────────────────┐
│ 5. Masukkan OTP 6 digit                                    │
│    Route: password.verify-otp-submit (POST)                │
└────────────────┬───────────────────────────────────────────┘
                 │ ✓ OTP Valid
                 ▼
┌────────────────────────────────────────────────────────────┐
│ 6. Redirect ke reset form → GET /reset-password            │
│    Route: password.reset                                   │
└────────────────┬───────────────────────────────────────────┘
                 │
                 ▼
┌────────────────────────────────────────────────────────────┐
│ 7. Masukkan password baru + konfirmasi                     │
│    Route: password.update (POST)                           │
└────────────────┬───────────────────────────────────────────┘
                 │ ✓ Password Valid
                 ▼
┌────────────────────────────────────────────────────────────┐
│ 8. Password updated, OTP cleared                           │
│    Redirect ke /login dengan success message               │
└────────────────────────────────────────────────────────────┘
```

## Routes

Semua route di `routes/auth.php`:

```php
// Guest routes (tidak perlu login)
Route::middleware('guest')->group(function () {
    // Forgot password
    GET  /forgot-password          → password.forgot
    POST /forgot-password          → password.send-otp
    
    // Verify OTP for reset
    GET  /verify-reset-otp?email   → password.verify-otp
    POST /verify-reset-otp         → password.verify-otp-submit
    
    // Reset password form
    GET  /reset-password           → password.reset
    POST /reset-password           → password.update
    
    // Resend OTP
    POST /resend-reset-otp         → password.resend-otp
});
```

## Controllers

### PasswordResetController

Lokasi: `app/Http/Controllers/Auth/PasswordResetController.php`

Methods:
- `showForgotPassword()` - Display forgot password form
- `sendOtp(Request)` - Send OTP to email
- `showVerifyOtp(Request)` - Display OTP verification form
- `verifyOtp(Request)` - Verify OTP code
- `showResetForm(Request)` - Display reset password form
- `updatePassword(Request)` - Update password
- `resendOtp(Request)` - Resend OTP

## Services

### OtpService

Lokasi: `app/Services/OtpService.php`

Methods:
```php
// Generate OTP dan kirim via email
generateAndSendOtp(User $user, string $purpose): bool

// Verify OTP code
verifyOtp(User $user, string $otpCode): bool

// Check if OTP masih valid
isOtpValid(User $user): bool

// Resend OTP
resendOtp(User $user, string $purpose): bool

// Generate random 6-digit OTP
generateOtpCode(): string (private)
```

## Views (Blade Templates)

| File | Purpose |
|------|---------|
| `auth/forgot-password.blade.php` | Form untuk masukkan email |
| `auth/verify-otp-reset.blade.php` | Form verifikasi OTP code |
| `auth/reset-password.blade.php` | Form untuk masukkan password baru |
| `emails/otp.blade.php` | Email template untuk OTP |

## Mail Configuration

### Development (Default)

File: `.env`

```env
# Log emails ke storage/logs/laravel.log
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@showroommobil.local"
MAIL_FROM_NAME="Showroom Mobil"
```

### Production (SMTP)

Update `.env`:

```env
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.mailtrap.io          # atau provider lain
MAIL_PORT=465
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS="noreply@showroommobil.com"
MAIL_FROM_NAME="Showroom Mobil"
```

## Testing & Development

### 1. View OTP Logs

```bash
# Real-time log viewer
tail -f storage/logs/laravel.log

# Atau check Laravel log channel
```

OTP akan di-log dengan format:
```json
{
  "email": "user@example.com",
  "name": "User Name",
  "otp_code": "123456",
  "purpose": "reset_password",
  "expires_at": "2026-06-05 15:30:00"
}
```

### 2. Send Test OTP via CLI

```bash
# Send OTP untuk registration
php artisan otp:send user@example.com

# Send OTP untuk reset password
php artisan otp:send user@example.com --purpose=reset_password
```

Output:
```
✓ OTP sent successfully!

📧 OTP Details:
   Email: user@example.com
   Name: User Name
   Purpose: reset_password
   Expires: 9 minutes from now

ℹ️  OTP Code is logged in: storage/logs/laravel.log
   Run: tail -f storage/logs/laravel.log
```

### 3. Run Test Suite

```bash
# Run password reset tests
php artisan test tests/Feature/PasswordResetTest.php

# Run specific test
php artisan test tests/Feature/PasswordResetTest.php --filter=test_send_otp_with_valid_email

# Run with coverage
php artisan test --coverage tests/Feature/PasswordResetTest.php
```

## Features

### ✅ Implemented Features

1. **OTP Generation**
   - Random 6-digit code
   - Database storage
   - 10-minute expiry

2. **OTP Sending**
   - Via email (configurable driver)
   - Logged to file for development
   - Includes HTML email template

3. **OTP Verification**
   - Code validation
   - Expiry checking
   - Clear OTP after use

4. **Resend Functionality**
   - Prevent spam (check previous OTP validity)
   - Generate new code
   - Re-send email

5. **Password Reset**
   - Secure update with OTP verification
   - Password confirmation validation
   - Minimum 8 characters requirement
   - Clear OTP after successful reset

6. **Email Verification (Registration)**
   - Same OTP system untuk registration flow
   - Routes: `/verify-otp`, `/resend-otp`

7. **Error Handling**
   - User-friendly error messages
   - Validation errors
   - Invalid OTP handling
   - Expired OTP handling

8. **Security**
   - CSRF protection
   - Password hashing
   - Email verification
   - OTP not exposed in URLs (hanya di email)
   - Time-based expiry

## Workflow Examples

### Example 1: User Lupa Password

1. User di login page, klik "Lupa Password?"
2. Masuk ke `/forgot-password`
3. Input email: `user@example.com`
4. OTP digenerate: `123456` (logged di console)
5. Email dikirim dengan OTP
6. User buka email, lihat OTP code
7. Input OTP di `/verify-reset-otp`
8. Jika valid → redirect ke `/reset-password?email=user@example.com&otp=123456`
9. Input password baru + konfirmasi
10. ✓ Password updated, login dengan password baru

### Example 2: Development Testing

1. Install dependencies:
   ```bash
   composer install
   npm install
   ```

2. Setup database:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

3. Run development server:
   ```bash
   php artisan serve
   ```

4. Send test OTP:
   ```bash
   php artisan otp:send admin@showroom.local --purpose=reset_password
   ```

5. Check logs:
   ```bash
   tail -f storage/logs/laravel.log
   ```

6. Copy OTP code dari logs

7. Visit `/forgot-password` di browser

8. Test verifikasi OTP flow

## Validation Rules

### Send OTP
```php
'email' => 'required|email|exists:users,email'
```

### Verify OTP
```php
'email' => 'required|email|exists:users,email'
'otp_code' => 'required|string|size:6'
```

### Update Password
```php
'email' => 'required|email|exists:users,email'
'otp' => 'required|string'
'password' => 'required|string|min:8|confirmed'
```

## Error Messages (Indonesian)

| Scenario | Message |
|----------|---------|
| Email tidak ditemukan | "Email tidak terdaftar di sistem kami" |
| OTP tidak valid | "Kode OTP tidak valid atau sudah kadaluarsa" |
| Password terlalu pendek | "Password minimal 8 karakter" |
| Password tidak cocok | "Konfirmasi password tidak cocok" |
| Resend terlalu cepat | "Silakan tunggu beberapa saat sebelum meminta kode baru" |

## Troubleshooting

### Email tidak terkirim

**Cek Log:**
```bash
tail -f storage/logs/laravel.log | grep OTP
```

**Setup SMTP:**
1. Daftar di [Mailtrap.io](https://mailtrap.io)
2. Copy credentials
3. Update `.env`:
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.mailtrap.io
   MAIL_PORT=465
   MAIL_USERNAME=xxx
   MAIL_PASSWORD=xxx
   MAIL_ENCRYPTION=tls
   ```

### OTP Expired

- OTP default 10 menit (tunable di OtpService)
- Jangan lewati waktu terlalu lama

### OTP tidak muncul di log

- Ensure `LOG_LEVEL=debug` di `.env`
- Check file permissions di `storage/logs/`
- Run: `php artisan cache:clear && php artisan config:clear`

## Security Considerations

1. **OTP Protection**
   - Generate securely dengan `random_int()`
   - Hanya valid 10 menit
   - Clear setelah use

2. **Email Protection**
   - Email verified sebelum allow actions
   - Resend protected dari spam

3. **Password Protection**
   - Hash dengan bcrypt
   - Minimum 8 characters
   - Confirmation required

4. **CSRF**
   - All forms protected dengan `@csrf`

## Next Steps (Optional Improvements)

1. **SMS OTP** - Gunakan SMS provider (Twilio, AWS SNS) untuk 2FA
2. **Rate Limiting** - Limit OTP requests per IP
3. **Audit Logging** - Log semua password reset attempts
4. **Email Notification** - Notify user setelah password reset
5. **Recovery Codes** - Backup codes jika lupa email
6. **Biometric Auth** - Fingerprint/Face ID support

## Files Summary

```
app/
├── Console/Commands/
│   └── SendTestOtp.php              ← New: CLI command untuk test
├── Http/Controllers/Auth/
│   ├── PasswordResetController.php   ← Updated: Password reset logic
│   └── OtpVerificationController.php ← OTP verification
├── Services/
│   └── OtpService.php               ← Updated: Added logging
└── Models/
    └── User.php                      ← OTP fields

resources/views/
├── auth/
│   ├── forgot-password.blade.php
│   ├── verify-otp-reset.blade.php
│   ├── reset-password.blade.php
│   └── login.blade.php               ← Updated: Add forgot link
└── emails/
    └── otp.blade.php

routes/
└── auth.php                          ← All routes configured

config/
└── mail.php                          ← Mail configuration

.env                                 ← Updated: Mail config

tests/
└── Feature/
    └── PasswordResetTest.php         ← New: Comprehensive tests
```

---

## Support & Questions

Jika ada pertanyaan atau issue, check:
1. Log files: `storage/logs/laravel.log`
2. Database: `users` table untuk OTP fields
3. Config: `.env` untuk mail settings
4. Tests: Run test suite untuk verify semua berjalan

Happy coding! 🚀
