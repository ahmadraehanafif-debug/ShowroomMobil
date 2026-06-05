@extends('layouts.app')

@section('title', 'Tes Drive Berhasil Dipesan')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div style="font-size: 5rem; color: #27ae60; margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Penjadwalan Tes Drive Telah Terdaftar!</h1>
            <p class="lead mt-3">Pesanan tes drive Anda sudah tercatat. Tim kami akan menghubungi Anda untuk konfirmasi jadwal.</p>

            <div class="alert alert-info mt-4">
                <h5>Informasi Penting:</h5>
                <ul class="text-start">
                    <li>Penjadwalan test drive Anda sudah terdaftar</li>
                    <li>Kami akan mengkonfirmasi jadwal tes drive Anda</li>
                    <li>Pastikan dokumen identitas siap saat tes drive</li>
                    <li>Lokasi tes drive akan kami tentukan</li>
                </ul>
            </div>

            <div class="mt-4">
                @if(session('whatsapp_url'))
                    <a href="{{ session('whatsapp_url') }}" class="btn btn-success btn-lg mb-2" target="_blank" rel="noopener">
                        Kirim ke WhatsApp Admin
                    </a>
                    <br>
                @endif
                <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                    Kembali ke Beranda
                </a>
                <a href="{{ route('cars.index') }}" class="btn btn-outline-primary btn-lg">
                    Lihat Mobil Lain
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
