@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Showroom Mobil Indonesia - Jual Beli Mobil Terpercaya dengan Harga Terbaik')

@section('content')

<style>
    .hero.hero-slideshow {
        position: relative;
        min-height: 560px;
        background: linear-gradient(135deg, rgba(182,0,1,0.9) 0%, rgba(147,0,1,0.95) 100%);
        background-size: cover;
        background-position: center;
        color: white;
        display: flex;
        align-items: center;
    }

    .hero-slideshow .hero-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.4);
        z-index: 0;
    }

    .hero-content {
        position: relative;
        z-index: 1;
        padding: 100px 0;
        text-align: center;
    }

    .hero-slideshow h1,
    .hero-slideshow p,
    .hero-slideshow .btn {
        color: white;
    }

    .catalog-slider {
        overflow: hidden;
    }

    .catalog-track {
        display: flex;
        flex-wrap: nowrap;
        gap: 1.5rem;
        width: 100%;
        transition: transform 0.5s ease;
    }

    .catalog-card {
        flex: 0 0 calc((100% - 3rem) / 3);
        max-width: calc((100% - 3rem) / 3);
        min-width: calc((100% - 3rem) / 3);
    }

    .catalog-card .card {
        min-height: 100%;
    }
</style>

<!-- Hero Section -->
<div class="hero hero-slideshow" id="heroSlideshow">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <h1>Selamat Datang di Showroom Mobil</h1>
        <p class="lead">Temukan Mobil Impian Anda dengan Harga Terbaik</p>

        <a href="{{ route('cars.index') }}" class="btn btn-primary btn-lg">
            Lihat Katalog Mobil
        </a>
    </div>
</div>

<div class="container my-5">

    <!-- Mobil Unggulan (samakan dengan katalog dan rolling 3 kartu) -->
    <section class="mb-5">
        <h2 class="section-title">Katalog Mobil Terbaru</h2>

        <div class="catalog-slider" id="carLoopContainer">
            <div class="catalog-track">
                @forelse($featuredCars as $car)
                    <div class="catalog-card">
                        <div class="card h-100">
                            @php
                                $heroImage = $car->image_path ?: ($car->image_paths[0] ?? null);
                            @endphp

                            @if($heroImage)
                                <img src="{{ asset($heroImage) }}" class="card-img-top" alt="{{ $car->brand }} {{ $car->model }}" style="height:250px;object-fit:cover;">
                            @else
                                <div style="height:250px;background:#ddd;display:flex;align-items:center;justify-content:center;color:#999;">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif

                            <div class="card-body">
                                <h5 class="card-title">{{ $car->brand }} {{ $car->model }}</h5>

                                <p class="small text-muted">
                                    <i class="fas fa-calendar"></i> {{ $car->year }}
                                    |
                                    <i class="fas fa-cogs"></i> {{ $car->transmission }}
                                    |
                                    <i class="fas fa-gas-pump"></i> {{ $car->fuel_type }}
                                </p>

                                <div class="price-badge mb-3">
                                    Rp {{ number_format($car->price, 0, ',', '.') }}
                                </div>

                                @php $inWishlist = in_array($car->id, $wishlistIds ?? []); @endphp
                                <div class="d-grid gap-2">
                                    <a href="{{ route('cars.show', $car->slug) }}" class="btn btn-primary btn-sm">Lihat Detail</a>

                                    <a href="{{ route('bookings.create', ['car_id' => $car->id]) }}" class="btn btn-outline-primary btn-sm">Tes Drive</a>

                                    @auth
                                        <button type="button" class="btn wishlist-toggle-btn btn-sm {{ $inWishlist ? 'btn-pink' : 'btn-outline-secondary' }}" data-url="{{ route('customer.wishlist.toggle', $car->slug) }}" data-car-id="{{ $car->id }}" data-in-wishlist="{{ $inWishlist ? '1' : '0' }}">
                                            <i class="fa fa-heart"></i>
                                            <span>{{ $inWishlist ? 'Sudah di Wishlist' : 'Tambah ke Wishlist' }}</span>
                                        </button>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm"><i class="fa fa-heart" style="color:gray"></i> Wishlist</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted py-5">Belum ada mobil yang ditambahkan</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('cars.index') }}" class="btn btn-primary">Lihat Semua Mobil</a>
        </div>
    </section>

    <!-- Keunggulan -->
    <section class="my-5">
        <h2 class="section-title">Mengapa Memilih Kami</h2>

        <div class="row">

            <div class="col-md-3 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h4>Mobil Berkualitas</h4>
                <p>
                    Semua mobil telah melalui inspeksi ketat dan berkualitas terbaik.
                </p>
            </div>

            <div class="col-md-3 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <h4>Harga Kompetitif</h4>
                <p>
                    Dapatkan harga terbaik dengan berbagai promo menarik.
                </p>
            </div>

            <div class="col-md-3 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h4>Pelayanan Terpercaya</h4>
                <p>
                    Tim profesional siap membantu Anda menemukan mobil impian.
                </p>
            </div>

            <div class="col-md-3 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4>Garansi Lengkap</h4>
                <p>
                    Setiap mobil dilengkapi garansi dan dokumen lengkap.
                </p>
            </div>

        </div>
    </section>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const heroSection = document.getElementById('heroSlideshow');
        const heroImages = [
            @foreach($featuredCars as $car)
                @php
                    $heroImage = $car->image_path ?: ($car->image_paths[0] ?? null);
                @endphp
                @if($heroImage)
                    "{{ asset($heroImage) }}",
                @endif
            @endforeach
        ];
        let heroSlideIndex = 0;

        const catalogSlider = document.getElementById('carLoopContainer');
        const catalogTrack = document.querySelector('.catalog-track');
        const catalogCards = document.querySelectorAll('.catalog-card');
        const visibleCount = Math.min(3, catalogCards.length);
        const maxIndex = Math.max(0, catalogCards.length - visibleCount);
        let catalogIndex = 0;

        function updateHeroBackground() {
            if (!heroSection || heroImages.length === 0) {
                return;
            }

            heroSection.style.backgroundImage = `linear-gradient(135deg, rgba(182,0,1,0.85) 0%, rgba(147,0,1,0.85) 100%), url('${heroImages[heroSlideIndex]}')`;
            heroSlideIndex = (heroSlideIndex + 1) % heroImages.length;
        }

        function updateCatalogCards() {
            if (!catalogSlider || !catalogTrack || catalogCards.length === 0) {
                return;
            }

            if (catalogCards.length <= visibleCount) {
                catalogTrack.style.transform = 'translateX(0)';
                return;
            }

            const trackGap = parseFloat(getComputedStyle(catalogTrack).gap) || 0;
            const cardWidth = catalogCards[0].offsetWidth;
            const offset = catalogIndex * (cardWidth + trackGap);
            catalogTrack.style.transform = `translateX(-${offset}px)`;

            catalogIndex = catalogIndex < maxIndex ? catalogIndex + 1 : 0;
        }

        if (heroImages.length > 0) {
            updateHeroBackground();
            setInterval(updateHeroBackground, 5000);
        }

        if (catalogCards.length > 0) {
            updateCatalogCards();

            if (catalogCards.length > visibleCount) {
                setInterval(updateCatalogCards, 5000);
            }

            window.addEventListener('resize', function () {
                catalogIndex = 0;
                updateCatalogCards();
            });
        }
    });
</script>

@endsection