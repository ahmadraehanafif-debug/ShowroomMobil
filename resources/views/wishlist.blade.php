@extends('layouts.app')

@section('title','Wishlist Saya')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">❤️ Wishlist Saya ({{ count($items) }})</h2>
    <div class="row">
        @forelse($items as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 position-relative">
                    <!-- Wishlist Badge -->
                    <span class="position-absolute top-0 end-0 badge bg-danger" style="z-index: 10; margin: 10px;">❤️</span>

                    <!-- Car Image -->
                    @php
                        $heroImage = $item->car->image_path ?: ($item->car->image_paths[0] ?? null);
                    @endphp
                    
                    @if($heroImage)
                        <a href="{{ route('cars.show', $item->car->slug) }}">
                            <img src="{{ asset($heroImage) }}" class="card-img-top" alt="{{ $item->car->brand }} {{ $item->car->model }}" style="height:250px;object-fit:cover;cursor:pointer;">
                        </a>
                    @else
                        <div style="height:250px;background:#ddd;display:flex;align-items:center;justify-content:center;color:#999;">
                            <i class="fas fa-image fa-3x"></i>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <!-- Title Clickable -->
                        <h5 class="card-title" style="color:#007bff;">
                            <a href="{{ route('cars.show', $item->car->slug) }}" style="color:inherit;text-decoration:none;">{{ $item->car->brand ?? 'Brand' }} {{ $item->car->model ?? 'Model' }}</a>
                        </h5>

                        <!-- Details -->
                        <p class="small text-muted mb-2">
                            <i class="fas fa-calendar"></i> {{ $item->car->year ?? '-' }}
                            |
                            <i class="fas fa-cogs"></i> {{ $item->car->transmission ?? '-' }}
                            |
                            <i class="fas fa-gas-pump"></i> {{ $item->car->fuel_type ?? '-' }}
                        </p>

                        <!-- Price Badge -->
                        <div class="alert alert-info py-2 px-3 mb-3" style="font-size:14px;">
                            <strong>Rp {{ number_format($item->car->price, 0, ',', '.') }}</strong>
                        </div>

                        <!-- Description -->
                        @if($item->car->description)
                            <p class="card-text small text-muted flex-grow-1">{{ Str::limit($item->car->description, 60) }}</p>
                        @endif

                        <!-- Buttons -->
                        <div class="d-grid gap-2">
                            <a href="{{ route('cars.show', $item->car->slug) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-info-circle"></i> Lihat Detail
                            </a>
                            <a href="{{ route('bookings.create', ['car_id' => $item->car->id]) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-calendar-check"></i> Tes Drive
                            </a>
                            <a href="{{ route('customer.wishlist.remove', $item->id) }}" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus dari wishlist?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-heart fa-3x mb-3 d-block" style="color:#ccc;"></i>
                    <p class="text-muted mb-0">Belum ada wishlist. <a href="{{ route('cars.index') }}">Jelajahi katalog mobil kami</a></p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
