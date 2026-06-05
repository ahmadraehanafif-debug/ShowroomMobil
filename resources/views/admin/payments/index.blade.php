@extends('layouts.app')

@section('title', 'Pembayaran & Checkout')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-column flex-md-row gap-3">
        <div>
            <h2>Daftar Checkout & Pembayaran</h2>
            <p class="text-muted">Cari dan sortir pembayaran berdasarkan ID, nama, atau email pelanggan.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Cari ID, nama, atau email" value="{{ request('search') }}">
                </div>
                <div class="col-12 col-md-4">
                    <select name="sort" class="form-select">
                        <option value="">Urutkan berdasarkan</option>
                        <option value="id" {{ request('sort') === 'id' ? 'selected' : '' }}>ID terbaru</option>
                        <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Nama pelanggan</option>
                        <option value="email" {{ request('sort') === 'email' ? 'selected' : '' }}>Email pelanggan</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $payment->id }}</td>
                        <td>
                            {{ $payment->user->name }}<br>
                            <small class="text-muted">{{ $payment->user->email }}</small>
                        </td>
                        <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td>
                            {{ $payment->payment_type ?: '-' }}{{ $payment->bank_name ? ' / ' . $payment->bank_name : '' }}
                            @if($payment->va_number)
                                <div><small class="text-muted">VA: {{ $payment->va_number }}</small></div>
                            @endif
                            @if($payment->order_id)
                                <div><small class="text-muted">Order: {{ $payment->order_id }}</small></div>
                            @endif
                        </td>
                        <td>
                            @if(strtolower($payment->status) === 'completed')
                                <span class="badge bg-success">Sudah Bayar</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum Bayar</span>
                            @endif
                        </td>
                        <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                @if($payment->status === 'pending')
                                    <form action="{{ route('admin.payments.confirm', $payment->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-success">Konfirmasi</button>
                                    </form>
                                @else
                                    <span class="badge bg-secondary">Selesai</span>
                                @endif
                                <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST" onsubmit="return confirm('Hapus pembayaran ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada checkout atau pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $payments->links() }}
    </div>
</div>
@endsection
