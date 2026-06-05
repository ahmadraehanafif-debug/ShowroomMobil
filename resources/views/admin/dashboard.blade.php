@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container my-5">
    <h1>Admin Dashboard</h1>

    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-primary">{{ $totalCars }}</h3>
                    <p class="text-muted">Total Mobil</p>
                    <a href="{{ route('admin.cars.index') }}" class="btn btn-sm btn-primary">Kelola</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-success">{{ $totalBookings }}</h3>
                    <p class="text-muted">Total Pesanan</p>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-success">Lihat</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-warning">{{ $pendingBookings }}</h3>
                    <p class="text-muted">Pesanan Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-info">{{ $totalPosts }}</h3>
                    <p class="text-muted">Total Artikel</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Manajemen Mobil</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.cars.index') }}" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-list"></i> Lihat Semua Mobil
                    </a>
                    <a href="{{ route('admin.cars.create') }}" class="btn btn-success w-100">
                        <i class="fas fa-plus"></i> Tambah Mobil Baru
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Manajemen Pesanan & Pelanggan</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-success w-100 mb-2">
                        <i class="fas fa-list"></i> Lihat Semua Pesanan Tes Drive
                    </a>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-info w-100 mb-2">
                        <i class="fas fa-users"></i> Data Pelanggan
                    </a>
                    <a href="{{ route('admin.customers.verification') }}" class="btn btn-secondary w-100 mb-2">
                        <i class="fas fa-id-card"></i> Verifikasi Biodata Pelanggan
                    </a>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-warning w-100">
                        <i class="fas fa-credit-card"></i> Kelola Pembayaran
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
