@extends('layouts.app')

@section('title', 'Verifikasi Email')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="card-title text-center mb-4">Verifikasi Email Anda</h2>
                    
                    <p class="text-center text-muted mb-4">
                        Kami telah mengirim kode OTP ke email <strong>{{ $email }}</strong>
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('otp.verify') }}" method="POST">
                        @csrf

                        <input type="hidden" name="email" value="{{ $email }}">

                        <div class="mb-4">
                            <label for="otp_code" class="form-label">Kode OTP (6 Digit)</label>
                            <input 
                                type="text" 
                                class="form-control form-control-lg text-center @error('otp_code') is-invalid @enderror" 
                                id="otp_code" 
                                name="otp_code" 
                                placeholder="000000"
                                maxlength="6"
                                inputmode="numeric"
                                required
                                autofocus
                            >
                            @error('otp_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg mb-3">
                            Verifikasi Email
                        </button>
                    </form>

                    <hr>

                    <p class="text-center text-muted small">
                        Belum menerima kode? 
                    </p>

                    <form action="{{ route('otp.resend') }}" method="POST" class="mb-3">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
                        <button type="submit" class="btn btn-link w-100">
                            Kirim Ulang Kode OTP
                        </button>
                    </form>

                    <p class="text-center text-muted small mt-3">
                        Kode OTP akan kadaluarsa dalam 10 menit
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto format input ke uppercase dan hanya angka
document.getElementById('otp_code').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '').substring(0, 6);
});
</script>
@endsection
