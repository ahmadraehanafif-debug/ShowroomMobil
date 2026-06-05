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
            @php
                $gallery = $car->image_paths ?? [];
                if ((!$gallery || !count($gallery)) && $car->image_path) {
                    $gallery = [$car->image_path];
                }
                $mainImage = count($gallery) ? $gallery[0] : null;
            @endphp

            @if($mainImage)
                <div class="car-gallery mb-4">
                    <div class="main-image mb-3">
                        <img id="mainCarImage" src="{{ asset($mainImage) }}" alt="{{ $car->brand }} {{ $car->model }}" style="height: 400px; width: 100%; object-fit: cover; border-radius: 0.5rem;">
                    </div>

                    @if(count($gallery) > 1)
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" id="galleryPrev" class="btn btn-outline-secondary btn-sm">‹</button>
                            <div class="thumbs-wrapper flex-fill overflow-hidden" style="min-height: 90px;">
                                <div id="thumbList" class="d-flex gap-2" style="transition: transform .2s ease;">
                                    @foreach($gallery as $index => $path)
                                        <button type="button" class="thumb-button p-0 border-0 bg-transparent" data-index="{{ $index }}" data-src="{{ asset($path) }}" style="width: 76px; height: 76px;">
                                            <img src="{{ asset($path) }}" alt="{{ $car->brand }} {{ $car->model }}" style="width: 76px; height: 76px; object-fit: cover; border-radius: 0.5rem; border: 2px solid transparent;" class="thumb-image">
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                            <button type="button" id="galleryNext" class="btn btn-outline-secondary btn-sm">›</button>
                        </div>
                    @endif
                </div>
            @else
                <div style="height: 400px; background: #ddd; display: flex; align-items: center; justify-content: center; color: #999; border-radius: 0.5rem;">
                    <div class="text-center">
                        <i class="fas fa-image fa-5x mb-3"></i>
                        <p>Gambar Mobil</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-6">
            <h1>{{ $car->brand }} {{ $car->model }}</h1>
            <p class="lead text-muted">{{ $car->year }} • {{ $car->transmission }} • {{ $car->fuel_type }}</p>

            <div class="price-badge" style="font-size: 2rem; padding: 15px 20px; margin-bottom: 20px;">
                Rp {{ number_format($car->price, 0, ',', '.') }}
            </div>

            <div class="row mb-4">
                <div class="col-6">
                    <p><strong>Merek:</strong> {{ $car->brand }}</p>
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
                @auth
                    @if($car->is_sold)
                        <button type="button" class="btn btn-secondary btn-lg" disabled>
                            <i class="fas fa-ban"></i> Mobil Terjual
                        </button>
                    @else
                        <a href="{{ route('customer.checkout', ['selected_car' => $car->id]) }}" class="btn btn-success btn-lg">
                            <i class="fas fa-shopping-cart"></i> Checkout Sekarang
                        </a>
                    @endif
                    <button
                        type="button"
                        class="btn wishlist-toggle-btn btn-lg {{ $inWishlist ? 'btn-pink' : 'btn-outline-secondary' }}"
                        data-url="{{ route('customer.wishlist.toggle', $car->slug) }}"
                        data-car-id="{{ $car->id }}"
                        data-in-wishlist="{{ $inWishlist ? '1' : '0' }}"
                    >
                        <i class="fa fa-heart"></i>
                        <span>{{ $inWishlist ? 'Sudah di Wishlist' : 'Tambah ke Wishlist' }}</span>
                    </button>
                @endauth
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

<div id="galleryOverlay" class="gallery-overlay d-none" aria-hidden="true">
    <div class="gallery-overlay-backdrop"></div>
    <div class="gallery-overlay-content">
        <button type="button" class="gallery-close" id="galleryClose" aria-label="Tutup">×</button>
        <button type="button" class="gallery-nav gallery-nav-prev" id="galleryOverlayPrev" aria-label="Sebelumnya">‹</button>
        <div class="gallery-image-wrapper">
            <img id="overlayImage" src="" alt="Gambar mobil" class="gallery-overlay-image">
        </div>
        <button type="button" class="gallery-nav gallery-nav-next" id="galleryOverlayNext" aria-label="Berikutnya">›</button>
        <div class="gallery-counter" id="galleryCounter"></div>
    </div>
</div>

<style>
    .thumb-button {
        position: relative;
    }
    .thumb-button .thumb-image {
        border: 2px solid transparent;
        transition: border-color 0.2s ease;
    }
    .thumb-button.active .thumb-image {
        border-color: #0d6efd;
    }
    .gallery-overlay {
        position: fixed;
        inset: 0;
        z-index: 1050;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }
    .gallery-overlay.d-none {
        display: none;
    }
    .gallery-overlay-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.85);
    }
    .gallery-overlay-content {
        position: relative;
        max-width: 1000px;
        max-height: 1000px;
        width: min(100%, 1000px);
        height: min(100%, 1000px);
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: auto;
        overflow: hidden;
    }
    .gallery-image-wrapper {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        touch-action: none;
    }
    .gallery-overlay-image {
        max-width: 1000px;
        max-height: 1000px;
        width: auto;
        height: auto;
        transform: translate(0, 0) scale(1);
        transform-origin: center center;
        border-radius: 0.5rem;
        box-shadow: 0 20px 60px rgba(0,0,0,.4);
        transition: transform 0.2s ease;
        cursor: zoom-in;
        user-select: none;
    }
    .gallery-close,
    .gallery-nav {
        position: absolute;
        background: rgba(0, 0, 0, 0.7);
        border: none;
        color: white;
        border-radius: 50%;
        font-size: 1.5rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease;
    }
    .gallery-close {
        width: 55px;
        height: 55px;
        top: 15px;
        right: 15px;
        z-index: 10;
        font-size: 2rem;
        background: rgba(0, 0, 0, 0.8);
    }
    .gallery-close:hover {
        background: rgba(0, 0, 0, 0.95);
    }
    .gallery-nav {
        width: 42px;
        height: 42px;
    }
    .gallery-nav:hover {
        background: rgba(0, 0, 0, 0.9);
    }
    .gallery-nav-prev {
        left: 20px;
    }
    .gallery-nav-next {
        right: 20px;
    }
    .gallery-controls {
        position: absolute;
        top: 20px;
        left: 20px;
    }
    .gallery-counter {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        color: #fff;
        font-size: 0.95rem;
        background: rgba(0,0,0,0.45);
        padding: 6px 12px;
        border-radius: 999px;
    }
    .main-image img {
        cursor: zoom-in;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const thumbButtons = Array.from(document.querySelectorAll('.thumb-button'));
        const mainImage = document.getElementById('mainCarImage');
        const prevButton = document.getElementById('galleryPrev');
        const nextButton = document.getElementById('galleryNext');
        const overlay = document.getElementById('galleryOverlay');
        const overlayImage = document.getElementById('overlayImage');
        const overlayClose = document.getElementById('galleryClose');
        const overlayPrev = document.getElementById('galleryOverlayPrev');
        const overlayNext = document.getElementById('galleryOverlayNext');
        const overlayCounter = document.getElementById('galleryCounter');
        const backdrop = document.querySelector('.gallery-overlay-backdrop');
        let currentIndex = 0;
        let zoomLevel = 1;
        const minZoom = 1;
        const maxZoom = 3;
        const zoomStep = 0.25;
        let panX = 0;
        let panY = 0;
        let isDragging = false;
        let dragStartX = 0;
        let dragStartY = 0;
        let dragMoved = false;
        let autoplayEnabled = true;
        let autoplayTimeout = null;
        const autoplayDelay = 4000; // 4 detik per gambar

        if (!mainImage || !thumbButtons.length || !overlay || !overlayImage || !overlayClose || !overlayPrev || !overlayNext || !overlayCounter || !backdrop) {
            return;
        }

        function startAutoplay() {
            if (!autoplayEnabled || autoplayTimeout) {
                return;
            }
            autoplayTimeout = setInterval(function() {
                const nextIndex = (currentIndex + 1) % thumbButtons.length;
                setActive(nextIndex);
            }, autoplayDelay);
        }

        function stopAutoplay() {
            if (autoplayTimeout) {
                clearInterval(autoplayTimeout);
                autoplayTimeout = null;
            }
        }

        function pauseAutoplayTemporarily() {
            stopAutoplay();
            // Resume after user finishes interacting (2 seconds of no activity)
            clearTimeout(resumeAutoplayTimeout);
            resumeAutoplayTimeout = setTimeout(startAutoplay, 2000);
        }

        let resumeAutoplayTimeout = null;

        function updateCounter() {
            overlayCounter.textContent = `${currentIndex + 1} / ${thumbButtons.length}`;
        }

        function setActive(index, openLightbox = false) {
            if (index < 0 || index >= thumbButtons.length) {
                return;
            }
            currentIndex = index;
            const button = thumbButtons[index];
            const src = button.dataset.src;
            mainImage.src = src;
            thumbButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            button.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            if (openLightbox) {
                openOverlay();
            }
        }

        function openOverlay() {
            overlay.classList.remove('d-none');
            overlay.setAttribute('aria-hidden', 'false');
            overlayImage.src = thumbButtons[currentIndex].dataset.src;
            zoomLevel = 1;
            panX = 0;
            panY = 0;
            isDragging = false;
            stopAutoplay();
            updateZoom();
            updateCounter();
        }

        function closeOverlay() {
            overlay.classList.add('d-none');
            overlay.setAttribute('aria-hidden', 'true');
            stopAutoplay();
        }

        function clampPan() {
            const wrapperRect = overlayImage.parentElement.getBoundingClientRect();
            const imageWidth = overlayImage.naturalWidth * zoomLevel;
            const imageHeight = overlayImage.naturalHeight * zoomLevel;
            const maxX = Math.max(0, (imageWidth - wrapperRect.width) / 2);
            const maxY = Math.max(0, (imageHeight - wrapperRect.height) / 2);
            panX = Math.min(maxX, Math.max(-maxX, panX));
            panY = Math.min(maxY, Math.max(-maxY, panY));
        }

        function updateZoom() {
            clampPan();
            overlayImage.style.transition = isDragging ? 'none' : 'transform 0.2s ease';
            overlayImage.style.transform = `translate(${panX}px, ${panY}px) scale(${zoomLevel})`;
            overlayImage.style.cursor = zoomLevel > 1 ? (isDragging ? 'grabbing' : 'grab') : 'zoom-in';
        }

        function showPrev() {
            setActive((currentIndex - 1 + thumbButtons.length) % thumbButtons.length);
            overlayImage.src = thumbButtons[currentIndex].dataset.src;
            zoomLevel = 1;
            panX = 0;
            panY = 0;
            isDragging = false;
            updateZoom();
            updateCounter();
        }

        function showNext() {
            setActive((currentIndex + 1) % thumbButtons.length);
            overlayImage.src = thumbButtons[currentIndex].dataset.src;
            zoomLevel = 1;
            panX = 0;
            panY = 0;
            isDragging = false;
            updateZoom();
            updateCounter();
        }

        thumbButtons.forEach((button, index) => {
            button.addEventListener('click', () => {
                pauseAutoplayTemporarily();
                setActive(index);
            });
            button.addEventListener('dblclick', () => {
                pauseAutoplayTemporarily();
                setActive(index, true);
            });
        });

        mainImage.addEventListener('click', openOverlay);

        overlayImage.addEventListener('click', function(event) {
            pauseAutoplayTemporarily();
            if (dragMoved) {
                dragMoved = false;
                return;
            }
            if (zoomLevel <= 1) {
                zoomLevel = 2;
            } else {
                zoomLevel = 1;
                panX = 0;
                panY = 0;
            }
            updateZoom();
        });

        if (prevButton) {
            prevButton.addEventListener('click', function() {
                pauseAutoplayTemporarily();
                setActive((currentIndex - 1 + thumbButtons.length) % thumbButtons.length);
            });
        }

        if (nextButton) {
            nextButton.addEventListener('click', function() {
                pauseAutoplayTemporarily();
                setActive((currentIndex + 1) % thumbButtons.length);
            });
        }

        overlayClose.addEventListener('click', function(event) {
            event.stopPropagation();
            closeOverlay();
        });
        overlayPrev.addEventListener('click', function(event) {
            event.stopPropagation();
            pauseAutoplayTemporarily();
            showPrev();
        });
        overlayNext.addEventListener('click', function(event) {
            event.stopPropagation();
            pauseAutoplayTemporarily();
            showNext();
        });

        overlayImage.addEventListener('pointerdown', function(event) {
            pauseAutoplayTemporarily();
            if (zoomLevel <= 1) {
                return;
            }
            isDragging = true;
            dragMoved = false;
            dragStartX = event.clientX;
            dragStartY = event.clientY;
            overlayImage.setPointerCapture(event.pointerId);
            overlayImage.style.cursor = 'grabbing';
        });

        overlayImage.addEventListener('pointermove', function(event) {
            if (!isDragging) {
                return;
            }
            const dx = event.clientX - dragStartX;
            const dy = event.clientY - dragStartY;
            if (Math.abs(dx) > 4 || Math.abs(dy) > 4) {
                dragMoved = true;
            }
            dragStartX = event.clientX;
            dragStartY = event.clientY;
            panX += dx;
            panY += dy;
            updateZoom();
        });

        function stopDrag(event) {
            if (!isDragging) {
                return;
            }
            isDragging = false;
            overlayImage.releasePointerCapture(event.pointerId);
            updateZoom();
        }

        overlayImage.addEventListener('pointerup', stopDrag);
        overlayImage.addEventListener('pointercancel', stopDrag);
        
        overlay.addEventListener('wheel', function(event) {
            if (overlay.classList.contains('d-none')) {
                return;
            }
            pauseAutoplayTemporarily();
            event.preventDefault();
            if (event.deltaY < 0) {
                // scroll up = zoom in
                zoomLevel = Math.min(maxZoom, zoomLevel + zoomStep);
            } else {
                // scroll down = zoom out
                zoomLevel = Math.max(minZoom, zoomLevel - zoomStep);
                if (zoomLevel === 1) {
                    panX = 0;
                    panY = 0;
                }
            }
            updateZoom();
        }, { passive: false });
        
        backdrop.addEventListener('click', closeOverlay);

        document.addEventListener('keydown', function(event) {
            if (overlay.classList.contains('d-none')) {
                return;
            }
            if (event.key === 'Escape') {
                closeOverlay();
            }
            if (event.key === 'ArrowLeft') {
                pauseAutoplayTemporarily();
                showPrev();
            }
            if (event.key === 'ArrowRight') {
                pauseAutoplayTemporarily();
                showNext();
            }
            if (event.key === '+' || event.key === '=' ) {
                event.preventDefault();
                zoomLevel = Math.min(maxZoom, zoomLevel + zoomStep);
                updateZoom();
            }
            if (event.key === '-') {
                event.preventDefault();
                zoomLevel = Math.max(minZoom, zoomLevel - zoomStep);
                if (zoomLevel === 1) {
                    panX = 0;
                    panY = 0;
                }
                updateZoom();
            }
        });

        startAutoplay();
        setActive(0);
    });
</script>

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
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
