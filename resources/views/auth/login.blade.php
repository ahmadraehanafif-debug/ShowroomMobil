@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5 login-page">
            <style>
                .login-page .card-header {
                    background-color: #dc3545 !important;
                }
                .login-page .btn-login {
                    background-color: #dc3545;
                    border-color: #dc3545;
                    color: #fff;
                }
                .login-page .btn-login:hover,
                .login-page .btn-login:focus {
                    background-color: #c82333;
                    border-color: #bd2130;
                    color: #fff;
                }
                .login-page .form-control:focus {
                    color: #000 !important;
                    border-color: #dc3545 !important;
                    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
                }
                .login-page .form-label,
                .login-page a,
                .login-page a:visited,
                .login-page a:hover,
                .login-page a:focus,
                .login-page a:active {
                    color: #000 !important;
                    text-decoration: none !important;
                }
            </style>
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Login</h5>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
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

                        <div class="d-flex justify-content-between mb-3">
                            <a href="{{ route('password.forgot') }}" class="text-decoration-none small">
                                Lupa Password?
                            </a>
                        </div>

                        <button type="submit" class="btn btn-login w-100 mb-3">
                            Login
                        </button>
                    </form>

                    <hr>

                    <p class="text-center mb-0">
                        Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
                    </p>
                </div>
            </div>

            <!-- Demo Credentials -->
            <div class="alert alert-info mt-4">
                <strong>Demo Login:</strong><br>
                Email: <code>admin@showroom.local</code><br>
                Password: <code>password</code>
            </div>
        </div>
    </div>
</div>
@endsection
