@extends('layouts.app')

@section('title', 'Katalog Mobil')
@section('meta_description', 'Katalog lengkap mobil di Showroom Mobil Indonesia - Temukan mobil impian Anda')

@section('content')
<div class="container my-5">
    <h1 class="section-title">Katalog Mobil Kami</h1>

    <!-- Filter Sidebar -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Filter</h5>
                    <form method="GET" action="{{ route('cars.index') }}">
                        <div class="mb-3">
                            <label class="form-label">Cari</label>
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Brand/Model">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Brand</label>
                            <select name="brand" class="form-select">
                                <option value="">Semua Brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>{{ $brand }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga Min</label>
                            <input type="number" name="min_price" class="form-control" value="{{ request('min_price') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga Max</label>
                            <input type="number" name="max_price" class="form-control" value="{{ request('max_price') }}">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                        <a href="{{ route('cars.index') }}" class="btn btn-outline-secondary w-100 mt-2">Reset</a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="row g-4">
                @forelse($cars as $car)
                    <div class="col-md-4">
                        <div class="card">
                            <div style="height: 250px; background: #ddd; display: flex; align-items: center; justify-content: center; color: #999;">
                                <i class="fas fa-image fa-3x"></i>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $car->brand }} {{ $car->model }}</h5>
                                <p class="small text-muted">
                                    <i class="fas fa-calendar"></i> {{ $car->year }} |
                                    <i class="fas fa-cogs"></i> {{ $car->transmission }} |
                                    <i class="fas fa-gas-pump"></i> {{ $car->fuel_type }}
                                </p>
                                <div class="price-badge mb-3">Rp {{ number_format($car->price, 0, ',', '.') }}</div>
                                <div class="d-grid gap-2">
                                    <a href="{{ route('cars.show', $car->slug) }}" class="btn btn-primary btn-sm">Lihat Detail</a>
                                    <a href="{{ route('bookings.create', ['car_id' => $car->id]) }}" class="btn btn-outline-primary btn-sm">Tes Drive</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-center text-muted py-5">Tidak ada mobil yang sesuai dengan filter Anda</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <nav aria-label="Page navigation" class="mt-4">
                {{ $cars->links() }}
            </nav>
        </div>
    </div>
</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Katalog Mobil",
  "url": "{{ route('cars.index') }}"
}
</script>
@endsection
