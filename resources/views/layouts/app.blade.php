<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Showroom Mobil Indonesia - Jual Beli Mobil Terpercaya')">
    <meta name="keywords" content="@yield('meta_keywords', 'showroom mobil, jual mobil, beli mobil, mobil bekas, mobil baru')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Showroom Mobil')">
    <meta property="og:description" content="@yield('meta_description', 'Showroom Mobil Indonesia')">
    <link rel="canonical" href="{{ url()->current() }}">
    <title>@yield('title', 'Showroom Mobil') | Showroom Mobil Indonesia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #b60001;
            --secondary-color: #a50001;
            --light-bg: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, #930001 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: white !important;
        }

        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            transition: color 0.3s;
        }

        .nav-link:hover,
        .nav-link:focus,
        .nav-link.active {
            color: #000 !important;
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 0.25rem;
            transition: background 0.3s;
        }

        .btn-primary:hover {
            background: #930001;
            color: white;
        }

        .hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, #930001 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .card-img-top {
            height: 250px;
            object-fit: cover;
        }

        .price-badge {
            background: var(--primary-color);
            color: white;
            padding: 10px 15px;
            border-radius: 0.25rem;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .footer {
            background: var(--primary-color);
            color: white;
            padding: 40px 0;
            margin-top: 60px;
        }

        .footer a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer a:hover {
            color: var(--secondary-color);
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 40px;
            text-align: center;
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }

        .wishlist-toggle-btn {
            transition: all 0.25s ease;
        }

        .wishlist-toggle-btn .fa-heart {
            margin-right: 0.5rem;
        }

        .btn-pink {
            background: #ff69b4 !important;
            border-color: #ff69b4 !important;
            color: white !important;
        }

        .btn-pink:hover {
            background: #ff85c3 !important;
            border-color: #ff85c3 !important;
        }

        h2, h3 {
            color: var(--primary-color);
            font-weight: bold;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 20px;
        }

        .breadcrumb-item.active {
            color: var(--secondary-color);
        }
    </style>

    @yield('extra_css')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-car"></i> Showroom Mobil
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cars.index') }}">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('blog.index') }}">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('bookings.create') }}">Tes Drive</a>
                    </li>
                    @if(auth()->check())
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('customer.wishlist') }}">
                                <i class="fa fa-heart"></i>
                                <span class="badge bg-danger position-absolute" style="top: -6px; right: -10px;">{{ auth()->user()->wishlists()->count() }}</span>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="userDropdown">
                                @unless(auth()->user()->is_admin)
                                    <li><a class="dropdown-item" href="{{ route('customer.profile') }}">Profil Saya</a></li>
                                    <li><a class="dropdown-item" href="{{ route('customer.checkout') }}">Pembayaran</a></li>
                                @endunless
                                @if(auth()->user()->is_admin)
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Panel</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.blogs.index') }}">Blog (Admin)</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <h5>Tentang Kami</h5>
                    <p>Showroom Mobil Terpercaya di Indonesia dengan koleksi lengkap mobil baru dan bekas.</p>
                </div>
                <div class="col-md-3">
                    <h5>Navigasi</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('cars.index') }}">Katalog</a></li>
                        <li><a href="{{ route('blog.index') }}">Blog</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('bookings.create') }}">Tes Drive</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Hubungi Kami</h5>
                    <p>
                        <i class="fas fa-phone"></i> +62 XXX XXXX XXXX<br>
                        <i class="fas fa-envelope"></i> info@showroommobil.id<br>
                        <i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia
                    </p>
                </div>
                <div class="col-md-3">
                    <h5>Ikuti Kami</h5>
                    <div>
                        <a href="#" class="me-2"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="me-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="me-2"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <hr class="bg-white">
            <div class="text-center">
                <p>&copy; {{ date('Y') }} Showroom Mobil Indonesia. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function parsePrice(str) {
            if (str === null || str === undefined) return '';
            let value = str.toString().trim();

            // Hapus suffix decimal biasa jika ada, seperti .00 atau ,00
            value = value.replace(/(\.00|,00)$/, '');

            // Sisakan hanya angka untuk raw value
            return value.replace(/[^0-9]/g, '');
        }

        function formatPrice(num) {
            if (!num) return '';
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const priceInputs = document.querySelectorAll('input[name="price"], input.price-input, .format-price');

            priceInputs.forEach(input => {
                if (input.value) {
                    const raw = parsePrice(input.value);
                    input.dataset.originalValue = raw;
                    input.value = formatPrice(raw);
                }

                input.addEventListener('focus', function() {
                    const raw = this.dataset.originalValue || parsePrice(this.value);
                    this.value = raw;
                    this.dataset.originalValue = raw;
                });

                input.addEventListener('blur', function() {
                    const raw = parsePrice(this.value);
                    this.dataset.originalValue = raw;
                    this.value = formatPrice(raw);
                });
            });

            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function() {
                    const priceInputsInForm = this.querySelectorAll('input[name="price"], input.price-input, .format-price');
                    priceInputsInForm.forEach(input => {
                        const raw = parsePrice(input.value);
                        input.value = raw || '';
                    });
                });
            });

            const wishlistButtons = document.querySelectorAll('.wishlist-toggle-btn');
            wishlistButtons.forEach(button => {
                button.addEventListener('click', async function () {
                    const url = this.dataset.url;
                    const carId = this.dataset.carId;
                    const currentState = this.dataset.inWishlist === '1';

                    this.disabled = true;
                    this.classList.add('opacity-75');

                    try {
                        const response = await fetch(url, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({})
                        });

                        // read raw text first (server may return HTML on redirect)
                        const raw = await response.text();
                        // try parse JSON if possible
                        let data = null;
                        try {
                            data = JSON.parse(raw);
                        } catch (err) {
                            // not JSON — likely redirected to login or server error
                        }

                        if (!response.ok || !data) {
                            console.error('Wishlist update failed', { status: response.status, body: raw });
                            alert('Gagal memperbarui wishlist. Coba lagi. (status: ' + response.status + ')');
                            return;
                        }

                        const inWishlist = data.in_wishlist;
                        this.dataset.inWishlist = inWishlist ? '1' : '0';
                        this.innerHTML = `<i class="fa fa-heart"></i> <span>${inWishlist ? 'Sudah di Wishlist' : 'Tambah ke Wishlist'}</span>`;
                        this.classList.toggle('btn-pink', inWishlist);
                        this.classList.toggle('btn-outline-secondary', !inWishlist);

                        const badge = document.querySelector('.navbar .badge.bg-danger');
                        if (badge) {
                            badge.textContent = data.count;
                        }
                    } catch (error) {
                        console.error(error);
                        alert('Gagal memperbarui wishlist. Coba lagi.');
                    } finally {
                        this.disabled = false;
                        this.classList.remove('opacity-75');
                    }
                });
            });

            document.querySelectorAll('.modal-backdrop').forEach(backdrop => backdrop.remove());
            document.body.classList.remove('modal-open');
        });
    </script>
    
    @yield('extra_js')
</body>
</html>
