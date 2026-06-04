@extends('layouts.app')

@section('title', $car->brand . ' ' . $car->model)
@section('meta_description', $car->meta_description ?? $car->brand . ' ' . $car->model . ' - Mobil berkualitas di Showroom Mobil Indonesia')

@section('content')
<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cars.index') }}">Katalog</a></li>
            <li class="breadcrumb-item active">{{ $car->brand }} {{ $car->model }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6">
            <div style="height: 400px; background: #ddd; display: flex; align-items: center; justify-content: center; color: #999; border-radius: 0.5rem;">
                <div class="text-center">
                    <i class="fas fa-image fa-5x mb-3"></i>
                    <p>Gambar Mobil</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <h1>{{ $car->brand }} {{ $car->model }}</h1>
            <p class="lead text-muted">{{ $car->year }} • {{ $car->transmission }} • {{ $car->fuel_type }}</p>

            <div class="price-badge" style="font-size: 2rem; padding: 15px 20px; margin-bottom: 20px;">
                Rp {{ number_format($car->price, 0, ',', '.') }}
            </div>

            <div class="row mb-4">
                <div class="col-6">
                    <p><strong>Brand:</strong> {{ $car->brand }}</p>
                    <p><strong>Model:</strong> {{ $car->model }}</p>
                    <p><strong>Tahun:</strong> {{ $car->year }}</p>
                </div>
                <div class="col-6">
                    <p><strong>Transmisi:</strong> {{ $car->transmission }}</p>
                    <p><strong>Bahan Bakar:</strong> {{ $car->fuel_type }}</p>
                    <p><strong>Warna:</strong> {{ $car->color }}</p>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-6">
                    <p><strong>Tipe Mesin:</strong> {{ $car->engine_type }}</p>
                    <p><strong>Tempat Duduk:</strong> {{ $car->seating }} orang</p>
                </div>
            </div>

            <div class="d-grid gap-2">
                <a href="{{ route('bookings.create', ['car_id' => $car->id]) }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-calendar"></i> Pesan Tes Drive Sekarang
                </a>
                <a href="{{ route('cars.index') }}" class="btn btn-outline-secondary">Kembali ke Katalog</a>
            </div>
        </div>
    </div>

    <!-- Description -->
    @if($car->description)
        <div class="row mt-5">
            <div class="col-12">
                <h3>Deskripsi Mobil</h3>
                <p>{{ $car->description }}</p>
            </div>
        </div>
    @endif

    <!-- Related Cars -->
    @if($relatedCars->isNotEmpty())
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">Mobil Sejenis Lainnya</h3>
                <div class="row g-4">
                    @foreach($relatedCars as $related)
                        <div class="col-md-4">
                            <div class="card">
                                <div style="height: 200px; background: #ddd; display: flex; align-items: center; justify-content: center; color: #999;">
                                    <i class="fas fa-image fa-2x"></i>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title">{{ $related->brand }} {{ $related->model }}</h5>
                                    <p class="small text-muted">{{ $related->year }}</p>
                                    <div class="price-badge" style="display: inline-block; margin-bottom: 10px;">
                                        Rp {{ number_format($related->price, 0, ',', '.') }}
                                    </div>
                                    <br>
                                    <a href="{{ route('cars.show', $related->slug) }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Vehicle",
  "name": "{{ $car->brand }} {{ $car->model }}",
  "description": "{{ $car->meta_description }}",
  "brand": {
    "@type": "Brand",
    "name": "{{ $car->brand }}"
  },
  "price": "{{ $car->price }}",
  "priceCurrency": "IDR",
  "fuelType": "{{ $car->fuel_type }}",
  "driveWheelConfiguration": "{{ $car->transmission }}"
}
</script>
@endsection
