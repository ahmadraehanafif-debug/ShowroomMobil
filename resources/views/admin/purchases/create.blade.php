@extends('layouts.app')

@section('title','Tambah Riwayat Pembelian')

@section('content')
<div class="container my-5">
    <h2>Tambah Riwayat Pembelian Pengguna</h2>
    <form action="{{ route('admin.purchases.store') }}" method="POST" class="row g-3">
        @csrf
        <div class="col-md-6">
            <label class="form-label">Pilih Pengguna</label>
            <select name="user_id" class="form-select">
                @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Jumlah</label>
            <input type="text" name="amount" class="form-control" placeholder="1500000">
        </div>
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="completed">Completed</option>
                <option value="pending">Pending</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <div class="col-12">
            <label class="form-label">Metode</label>
            <input type="text" name="method" class="form-control" placeholder="transfer/offline">
        </div>

        <div class="col-12">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="col-12">
            <button class="btn btn-primary">Simpan Riwayat Pembelian</button>
        </div>
    </form>
</div>
@endsection
