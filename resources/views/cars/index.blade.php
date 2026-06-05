@extends('layouts.app')

@section('title', 'Katalog Mobil')
@section('meta_description', 'Katalog lengkap mobil di Showroom Mobil Indonesia - Temukan mobil impian Anda')

@section('content')
<div class="container my-5">
    <h1 class="section-title">Katalog Mobil Kami</h1>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Filter</h5>

                    <form method="GET" action="{{ route('cars.index') }}">
                        <div class="mb-3">
                            <label class="form-label">Cari</label>
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                value="{{ request('search') }}"
                                placeholder="Merek/Model">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Merek</label>
                            <select name="brand" class="form-select">
                                <option value="">Semua Merek</option>

                                @foreach($brands as $brand)
                                    <option
                                        value="{{ $brand }}"
                                        {{ request('brand') == $brand ? 'selected' : '' }}>
                                        {{ $brand }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga Min</label>
                            <input
                                type="text"
                                name="min_price"
                                class="form-control price-input"
                                inputmode="numeric"
                                value="{{ request('min_price') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga Max</label>
                            <input
                                type="text"
                                name="max_price"
                                class="form-control price-input"
                                inputmode="numeric"
                                value="{{ request('max_price') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Urutkan Harga</label>
                            <select name="sort_price" class="form-select">
                                <option value="">Tidak Urut</option>
                                <option value="price_desc" {{ request('sort_price') == 'price_desc' ? 'selected' : '' }}>Tertinggi ke Terendah</option>
                                <option value="price_asc" {{ request('sort_price') == 'price_asc' ? 'selected' : '' }}>Terendah ke Tertinggi</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Urutkan Tahun</label>
                            <select name="sort_year" class="form-select">
                                <option value="">Tidak Urut</option>
                                <option value="year_desc" {{ request('sort_year') == 'year_desc' ? 'selected' : '' }}>Termuda ke Tertua</option>
                                <option value="year_asc" {{ request('sort_year') == 'year_asc' ? 'selected' : '' }}>Tertua ke Termuda</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Filter
                        </button>

                        <a href="{{ route('cars.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                            Reset
                        </a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="row g-4">
                @forelse($cars as $car)
                    <div class="col-md-4">
                        <div class="card h-100">
                            @if($car->image_path)
                                <img src="{{ asset($car->image_path) }}" class="card-img-top" alt="{{ $car->brand }} {{ $car->model }}" style="height:250px;object-fit:cover;">
                            @else
                                <div style="height:250px;background:#ddd;display:flex;align-items:center;justify-content:center;color:#999;">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif

                            <div class="card-body">
                                <h5 class="card-title">
                                    {{ $car->brand }} {{ $car->model }}
                                </h5>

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
                                    <a href="{{ route('cars.show', $car->slug) }}"
                                       class="btn btn-primary btn-sm">
                                        Lihat Detail
                                    </a>

                                    <a href="{{ route('bookings.create', ['car_id' => $car->id]) }}"
                                       class="btn btn-outline-primary btn-sm">
                                        Tes Drive
                                    </a>
                                    @auth
                                        <button
                                            type="button"
                                            class="btn wishlist-toggle-btn btn-sm {{ $inWishlist ? 'btn-pink' : 'btn-outline-secondary' }}"
                                            data-url="{{ route('customer.wishlist.toggle', $car->slug) }}"
                                            data-car-id="{{ $car->id }}"
                                            data-in-wishlist="{{ $inWishlist ? '1' : '0' }}"
                                        >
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
                    <div class="col-12">
                        <p class="text-center text-muted py-5">
                            Tidak ada mobil yang sesuai dengan filter Anda
                        </p>
                    </div>
                @endforelse
            </div>

            <nav aria-label="Page navigation" class="mt-4">
                {{ $cars->links() }}
            </nav>
        </div>
    </div>
</div>

<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    'name' => 'Katalog Mobil',
    'url' => route('cars.index')
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection