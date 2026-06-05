@extends('layouts.app')

@section('title', 'Tentang Kami')
@section('meta_description', 'Profil dan tujuan Showroom Mobil - solusi otomotif terpercaya di Indonesia.')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <h1 class="display-5">Tentang Kami</h1>
                <p class="lead text-muted">Showroom Mobil adalah destinasi terbaik untuk menemukan mobil berkualitas, terpercaya, dan terjangkau di Indonesia.</p>
            </div>

            <div class="card shadow-sm border-0 mb-5">
                <div class="card-body">
                    <h2 class="h4 mb-3">Profil Perusahaan</h2>
                    <p>Showroom Mobil berdiri dengan tujuan memberikan pengalaman membeli mobil yang transparan, aman, dan menyenangkan. Kami mengumpulkan koleksi mobil baru dan bekas dari berbagai merek ternama, lalu menghadirkannya dengan informasi lengkap, kondisi terverifikasi, dan layanan pelanggan yang ramah.</p>
                    <p>Kami percaya bahwa setiap pelanggan berhak mendapatkan solusi otomotif yang sesuai kebutuhan, bukan sekadar penjualan. Dari keluarga yang mencari MPV nyaman hingga profesional yang butuh sedan premium, kami hadir untuk membantu memilih mobil terbaik.</p>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h3 class="h5">Visi</h3>
                            <p>Menjadi showroom mobil terkemuka di Indonesia yang dipercaya untuk kualitas, transparansi, dan layanan pelanggan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h3 class="h5">Misi</h3>
                            <ul class="mb-0">
                                <li>Menyediakan mobil terbaik dengan kondisi terverifikasi.</li>
                                <li>Memberikan layanan konsultasi profesional dan ramah.</li>
                                <li>Membantu pelanggan menemukan pilihan kendaraan sesuai gaya hidup.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h3 class="h5">Nilai Kami</h3>
                            <p>Integritas, kualitas, kepercayaan, dan kenyamanan pelanggan adalah fondasi layanan kami.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-5">
                <div class="card-body">
                    <h2 class="h4 mb-3">Tujuan Kami</h2>
                    <p>Kami berkomitmen untuk memudahkan proses pencarian mobil dari tahap awal sampai test drive. Setiap pelanggan mendapat informasi lengkap, membantu memilih opsi terbaik, dan mendapatkan dukungan penuh selama proses pembelian atau penjadwalan test drive.</p>
                    <p>Kami juga berusaha menciptakan hubungan jangka panjang dengan pelanggan melalui layanan purna jual, komunikasi jujur, serta kontrol kualitas yang konsisten.</p>
                </div>
            </div>

            <div class="text-center">
                <a href="{{ route('home') }}" class="btn btn-primary btn-lg me-2">Kembali ke Beranda</a>
                <a href="{{ route('cars.index') }}" class="btn btn-outline-primary btn-lg">Lihat Katalog Mobil</a>
            </div>
        </div>
    </div>
</div>
@endsection