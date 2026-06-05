@extends('layouts.app')

@section('title','Payment')

@section('content')
<div class="container my-5">
    <h2>Payment</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                    <tr>
                        <td>{{ $p->created_at->format('d M Y H:i') }}</td>
                        <td>Rp {{ number_format($p->amount,0,',','.') }}</td>
                        <td>{{ $p->method }}</td>
                        <td>{{ ucfirst($p->status) }}</td>
                        <td>{{ $p->description }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada pembelian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <hr>
    <h4>Catat Pembayaran Manual</h4>
    <form action="{{ route('customer.payment.record') }}" method="POST" class="row g-3">
        @csrf
        <div class="col-md-3">
            <input type="text" name="amount" class="form-control" placeholder="Jumlah (contoh: 1500000)">
        </div>
        <div class="col-md-3">
            <input type="text" name="method" class="form-control" placeholder="Metode (offline/transfer)">
        </div>
        <div class="col-md-4">
            <input type="text" name="description" class="form-control" placeholder="Deskripsi (mis. DP Mobil X)">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Simpan</button>
        </div>
    </form>
</div>
@endsection
