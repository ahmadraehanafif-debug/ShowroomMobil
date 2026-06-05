@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<style>
    .auth-page {
        min-height: calc(100vh - 80px);
        background: #f3f6fb;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 0;
    }

    .auth-popup {
        width: min(100%, 520px);
        background: #ffffff;
        border-radius: 28px;
        box-shadow: 0 28px 80px rgba(16, 24, 40, 0.12);
        padding: 40px 38px;
        position: relative;
    }

    .auth-popup .title {
        font-size: 1.9rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .auth-popup .subtitle {
        color: #677294;
        margin-bottom: 2rem;
        line-height: 1.7;
    }

    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1050;
        padding: 24px;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-card {
        width: min(100%, 520px);
        background: white;
        border-radius: 28px;
        box-shadow: 0 28px 80px rgba(16, 24, 40, 0.18);
        padding: 36px;
        position: relative;
    }

    .modal-card .modal-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .modal-card .modal-text {
        color: #4b5563;
        margin-bottom: 1.8rem;
        line-height: 1.7;
    }

    .otp-boxes {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 0.75rem;
    }

    .otp-boxes input {
        width: 100%;
        height: 72px;
        padding: 0;
        text-align: center;
        font-size: 1.75rem;
        font-weight: 700;
        border: 1px solid #d2d7df;
        border-radius: 18px;
        background: #f8fafc;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .otp-boxes input:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.16);
        background: white;
    }

    .otp-help {
        color: #6b7280;
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
    }

    .modal-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .modal-actions .btn {
        flex: 1 1 auto;
    }

    .modal-close {
        position: absolute;
        top: 18px;
        right: 18px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid #e5e7eb;
        background: white;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .modal-close:hover {
        background: #f8fafc;
    }

    .invalid-feedback {
        display: block;
    }
</style>

<div class="auth-page">
    <div class="auth-popup">
        <div class="text-center mb-4">
            <div class="title">Daftar Akun Baru</div>
            <div class="subtitle">Isi data akun Anda. Setelah klik Daftar, akan muncul pop-up kode OTP.</div>
        </div>

        <form action="{{ route('register') }}" method="POST" id="registerForm">
            @csrf
            <input type="hidden" name="otp_code" id="otpCodeInput" value="{{ old('otp_code') }}">

            <div class="alert alert-danger d-none" id="registerError"></div>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="registerEmail" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3" id="registerSubmit">Daftar</button>
        </form>

        <hr>

        <p class="text-center mb-0">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </p>
    </div>
</div>

<div class="modal-overlay" id="otpModal">
    <div class="modal-card">
        <button type="button" class="modal-close" id="closeOtpModal" aria-label="Tutup">
            <span aria-hidden="true">×</span>
        </button>

        <div class="modal-title">Verifikasi Kode OTP</div>
        <div class="modal-text">Masukkan kode OTP 6 digit yang telah diberikan oleh admin. Jika belum menerima, kirim ulang OTP ke email Anda.</div>

        <div class="otp-boxes" id="otpBoxes">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-digit">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-digit">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-digit">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-digit">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-digit">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-digit">
        </div>
        <div class="otp-help">Kode OTP hanya bisa digunakan sekali dan berlaku 10 menit.</div>
        @error('otp_code')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary w-100" id="backToRegister">Kembali</button>
            <button type="button" class="btn btn-outline-primary w-100" id="resendOtp">Kirim Ulang</button>
            <button type="button" class="btn btn-primary w-100" id="verifyOtp">Verifikasi</button>
        </div>

        <form id="resendOtpForm" action="{{ route('otp.resend.ajax') }}" method="POST" style="display:none;">
            @csrf
            <input type="hidden" name="email" id="resendEmail" value="{{ old('email') }}">
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const registerForm = document.getElementById('registerForm');
        const otpModal = document.getElementById('otpModal');
        const closeOtpModal = document.getElementById('closeOtpModal');
        const backToRegister = document.getElementById('backToRegister');
        const resendOtp = document.getElementById('resendOtp');
        const verifyOtp = document.getElementById('verifyOtp');
        const registerError = document.getElementById('registerError');
        const otpDigits = document.querySelectorAll('.otp-digit');
        const otpCodeInput = document.getElementById('otpCodeInput');
        const registerEmail = document.getElementById('registerEmail');
        const resendEmail = document.getElementById('resendEmail');
        const resendOtpForm = document.getElementById('resendOtpForm');
        const originalAction = registerForm.action;

        const verifyUrl = '{{ route('register.verify') }}';
        const resendAjaxUrl = '{{ route('otp.resend.ajax') }}';

        function openModal() {
            otpModal.classList.add('active');
            otpDigits[0].focus();
            updateResendEmail();
        }

        function closeModal() {
            otpModal.classList.remove('active');
            registerForm.action = originalAction;
        }

        function updateOtpValue() {
            otpCodeInput.value = Array.from(otpDigits).map(input => input.value.trim()).join('');
        }

        function updateResendEmail() {
            resendEmail.value = registerEmail.value;
        }

        registerForm.addEventListener('submit', function (event) {
            event.preventDefault();
            clearError();
            const formData = new FormData(registerForm);
            fetch(registerForm.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json',
                },
                body: formData,
            })
                .then(async (response) => {
                    const data = await response.json();
                    if (!response.ok || !data.success) {
                        const errors = data.errors ? Object.values(data.errors).flat().join(' ') : null;
                        throw new Error(errors || data.message || 'Gagal mengirim OTP.');
                    }
                    openModal();
                })
                .catch((error) => {
                    showError(error.message);
                });
        });

        closeOtpModal.addEventListener('click', closeModal);
        backToRegister.addEventListener('click', closeModal);

        verifyOtp.addEventListener('click', function () {
            updateOtpValue();
            if (otpCodeInput.value.length !== 6) {
                alert('Masukkan 6 digit kode OTP terlebih dahulu.');
                return;
            }
            registerForm.action = verifyUrl;
            registerForm.submit();
        });

        resendOtp.addEventListener('click', function () {
            updateResendEmail();
            if (!registerEmail.value) {
                alert('Masukkan email terlebih dahulu agar OTP dapat dikirim ulang.');
                return;
            }
            fetch(resendAjaxUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ email: registerEmail.value }),
            })
                .then(async (response) => {
                    const data = await response.json();
                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Gagal mengirim ulang OTP.');
                    }
                    alert(data.message);
                })
                .catch((error) => {
                    alert(error.message);
                });
        });

        otpDigits.forEach((input, index) => {
            input.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 1);
                updateOtpValue();
                if (this.value && index < otpDigits.length - 1) {
                    otpDigits[index + 1].focus();
                }
            });

            input.addEventListener('keydown', function (event) {
                if (event.key === 'Backspace' && !this.value && index > 0) {
                    otpDigits[index - 1].focus();
                }
            });
        });

        registerEmail.addEventListener('input', updateResendEmail);

        function showError(message) {
            registerError.textContent = message;
            registerError.classList.remove('d-none');
        }

        function clearError() {
            registerError.textContent = '';
            registerError.classList.add('d-none');
        }

        @if($errors->has('otp_code'))
            openModal();
        @endif
    });
</script>
@endsection
