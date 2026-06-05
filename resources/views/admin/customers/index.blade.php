@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <h2 class="mb-4">📋 Data Pelanggan</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Verifikasi</th>
                        <th style="width: 100px;">Wishlist</th>
                        <th style="width: 100px;">Pembayaran</th>
                        <th style="width: 100px;">Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#payment-{{ $customer->id }}">
                            <td><strong>{{ $loop->iteration + ($customers->currentPage() - 1) * 20 }}</strong></td>
                            <td>{{ $customer->name }}</td>
                            <td><small>{{ $customer->email }}</small></td>
                            <td>
                                <small class="text-muted">{{ $customer->phone ?? '-' }}</small>
                            </td>
                            <td>
                                @if($customer->is_verified)
                                    <span class="badge bg-success text-white" style="font-size: 11px;">Verified</span>
                                @else
                                    <span class="badge bg-warning text-dark" style="font-size: 11px;">Belum Verified</span>
                                @endif
                            </td>
                            <td><span class="badge bg-info">{{ $customer->wishlists->count() }}</span></td>
                            <td><span class="badge bg-primary">{{ $customer->payments->count() }}</span></td>
                            <td><small>{{ $customer->created_at->format('d-m-Y') }}</small></td>
                        </tr>
                        
                        <tr class="collapse" id="payment-{{ $customer->id }}">
                            <td colspan="8" class="p-0 border-0">
                                <div class="bg-light p-3">
                                    <h6 class="mb-3"><i class="bi bi-person-badge"></i> Detail Pelanggan</h6>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Nomor KTP:</strong> {{ $customer->ktp_number ?? '-' }}</p>
                                            <p class="mb-1"><strong>Alamat KTP:</strong> {{ $customer->ktp_address ?? '-' }}</p>
                                            <p class="mb-1"><strong>Alamat Domisili:</strong> {{ $customer->domicile_address ?? '-' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Status:</strong> {{ $customer->is_verified ? 'Verified' : 'Belum Verified' }}</p>
                                            <p class="mb-1"><strong>Telepon:</strong> {{ $customer->phone ?? '-' }}</p>
                                            <p class="mb-1"><strong>Email:</strong> {{ $customer->email }}</p>
                                        </div>
                                    </div>
                                    <hr>

                                    <h6 class="mb-2"><i class="bi bi-credit-card"></i> Riwayat Pembayaran ({{ $customer->payments->count() }})</h6>
                                    @if($customer->payments->count() > 0)
                                        <div class="table-responsive mb-3">
                                            <table class="table table-sm table-borderless mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width: 30%;">Jumlah</th>
                                                        <th style="width: 20%;">Status</th>
                                                        <th style="width: 20%;">Metode</th>
                                                        <th style="width: 30%;">Tanggal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($customer->payments as $payment)
                                                        <tr>
                                                            <td><strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></td>
                                                            <td>
                                                                @if(in_array($payment->status, ['completed', 'success']))
                                                                    <span class="badge bg-success text-white">Selesai</span>
                                                                @elseif($payment->status === 'pending')
                                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                                @else
                                                                    <span class="badge bg-danger text-white">{{ ucfirst($payment->status) }}</span>
                                                                @endif
                                                            </td>
                                                            <td><small class="text-muted">{{ $payment->method ?? $payment->bank ?? '-' }}</small></td>
                                                            <td><small>{{ $payment->created_at->format('d-m-Y H:i') }}</small></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <p class="text-muted mb-0"><small>Belum ada riwayat pembayaran</small></p>
                                    @endif
                                    <hr>

                                    @if($customer->wishlists->count() > 0)
                                        <h6 class="mb-3"><i class="bi bi-heart-fill" style="color: #ff6b6b;"></i> Wishlist ({{ $customer->wishlists->count() }})</h6>
                                        <div class="row mb-3">
                                            @foreach($customer->wishlists as $wish)
                                                <div class="col-md-6 mb-2">
                                                    <div class="card border-light h-100" style="font-size: 12px;">
                                                        @php
                                                            $heroImage = $wish->car->image_path ?: ($wish->car->image_paths[0] ?? null);
                                                        @endphp
                                                        @if($heroImage)
                                                            <a href="{{ route('cars.show', $wish->car->slug) }}">
                                                                <img src="{{ asset($heroImage) }}" class="card-img-top" style="height: 120px; object-fit: cover; cursor: pointer;">
                                                            </a>
                                                        @else
                                                            <div style="height: 120px; background: #ddd; display: flex; align-items: center; justify-content: center;">
                                                                <i class="fas fa-image" style="color: #999;"></i>
                                                            </div>
                                                        @endif
                                                        <div class="card-body p-2">
                                                            <h6 class="card-title mb-1"><a href="{{ route('cars.show', $wish->car->slug) }}" style="color:inherit;text-decoration:none;">{{ $wish->car->brand }} {{ $wish->car->model }}</a></h6>
                                                            <small class="text-muted d-block mb-1">{{ $wish->car->year }} • {{ $wish->car->transmission }}</small>
                                                            <strong class="text-primary">Rp {{ number_format($wish->car->price, 0, ',', '.') }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-muted mb-0"><small>Belum ada wishlist</small></p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <p class="text-muted">Belum ada data pelanggan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $customers->links() }}
    </div>
</div>

<style>
    .table tbody tr[data-bs-toggle="collapse"] {
        transition: background-color 0.2s ease;
    }
    .table tbody tr[data-bs-toggle="collapse"]:hover {
        background-color: #f8f9fa;
    }
    .table tbody tr.collapse:not(.show) {
        display: none;
    }
</style>
@endsection
