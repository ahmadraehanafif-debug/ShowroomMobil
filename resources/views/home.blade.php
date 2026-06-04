@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Showroom Mobil Indonesia - Jual Beli Mobil Terpercaya dengan Harga Terbaik')

@section('content')
<!-- Hero Section -->
<div class="hero">
    <div class="container">
        <h1>Selamat Datang di Showroom Mobil</h1>
        <p class="lead">Temukan Mobil Impian Anda dengan Harga Terbaik</p>
        <a href="{{ route('cars.index') }}" class="btn btn-primary btn-lg">Lihat Katalog Mobil</a>
    </div>
</div>

<div class="container my-5">
    <!-- Featured Cars -->
    <section class="mb-5">
        <h2 class="section-title">Mobil Unggulan</h2>
        <div class="row g-4">
            @forelse($featuredCars as $car)
                <div class="col-md-4 col-lg-4">
                    <div class="card">
                        <div style="height: 250px; background: #ddd; display: flex; align-items: center; justify-content: center; color: #999;">
                            <i class="fas fa-image fa-3x"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $car->brand }} {{ $car->model }}</h5>
                            <p class="card-text small text-muted">{{ $car->year }} • {{ $car->transmission }} • {{ $car->fuel_type }}</p>
                            <div class="price-badge mb-3">Rp {{ number_format($car->price, 0, ',', '.') }}</div>
                            <a href="{{ route('cars.show', $car->slug) }}" class="btn btn-outline-primary btn-sm w-100">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">Belum ada mobil yang ditambahkan</p>
                </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('cars.index') }}" class="btn btn-primary">Lihat Semua Mobil</a>
        </div>
    </section>

    <!-- Features -->
    <section class="my-5">
        <h2 class="section-title">Mengapa Memilih Kami</h2>
        <div class="row">
            <div class="col-md-3 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h4>Mobil Berkualitas</h4>
                <p>Semua mobil telah melalui inspeksi ketat dan berkualitas terbaik</p>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <h4>Harga Kompetitif</h4>
                <p>Dapatkan harga terbaik dengan penawaran menarik setiap hari</p>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h4>Pelayanan Terpercaya</h4>
                <p>Tim profesional siap membantu Anda menemukan mobil impian</p>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4>Garansi Lengkap</h4>
                <p>Semua mobil dilengkapi dengan garansi dan dokumentasi lengkap</p>
            </div>
        </div>
    </section>

    <!-- Latest Blog Posts -->
    <section class="my-5">
        <h2 class="section-title">Artikel Terbaru</h2>
        <div class="row g-4">
            @forelse($latestBlogs as $post)
                <div class="col-md-4">
                    <div class="card">
                        <div style="height: 200px; background: #ddd; display: flex; align-items: center; justify-content: center; color: #999;">
                            <i class="fas fa-newspaper fa-3x"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $post->title }}</h5>
                            <p class="card-text small text-muted mb-3">
                                <i class="fas fa-calendar"></i> {{ $post->published_at->format('d M Y') }}
                            </p>
                            <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-outline-primary btn-sm">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">Belum ada artikel yang dipublikasikan</p>
                </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('blog.index') }}" class="btn btn-primary">Lihat Semua Artikel</a>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="my-5 p-5" style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: white; border-radius: 0.5rem;">
        <div class="text-center">
            <h2 class="mb-3">Tes Drive Gratis</h2>
            <p class="lead mb-4">Rasakan pengalaman berkendara mobil pilihan Anda secara langsung</p>
            <a href="{{ route('bookings.create') }}" class="btn btn-light btn-lg">
                Pesan Tes Drive Sekarang
            </a>
        </div>
    </section>
</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Showroom Mobil Indonesia",
  "url": "{{ url('/') }}",
  "logo": "{{ url('/') }}/logo.png",
  "sameAs": [
    "https://www.facebook.com/showroommobil",
    "https://www.instagram.com/showroommobil"
  ]
}
</script>
@endsection
