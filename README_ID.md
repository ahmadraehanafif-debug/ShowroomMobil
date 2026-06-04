# Showroom Mobil Indonesia - Laravel Website

Website Showroom Mobil dengan standar SEO modern, dibangun menggunakan Laravel 11 dengan data mobil Indonesia.

## Fitur Utama

✅ **Katalog Mobil** - Daftar lengkap dengan filter search, harga, brand, dll
✅ **Detail Mobil** - Halaman detail dengan spesifikasi lengkap dan SEO meta tags
✅ **Sistem Tes Drive** - Customer dapat memesan tes drive mobil pilihan
✅ **Blog Otomotif** - Artikel dan tips otomotif dengan kategori
✅ **Admin Dashboard** - Panel untuk mengelola mobil dan pesanan
✅ **Optimasi SEO** - Meta tags, structured data JSON-LD, canonical URLs
✅ **Responsive Design** - Mobile-friendly dengan Bootstrap 5

## Teknologi

- **Framework**: Laravel 11
- **Database**: SQLite (default, bisa MySQL/PostgreSQL)
- **Frontend**: Bootstrap 5 + Blade Templates
- **Authentication**: Laravel Breeze

## Instalasi & Setup

### 1. Clone/Download Project
```bash
cd c:/laragon/www/showrooml
```

### 2. Konfigurasi Environment
File `.env` sudah tersedia dengan konfigurasi default.

### 3. Database
Migrations dan seeding sudah dilakukan. Database berisi:
- 20 mobil Indonesia (Toyota, Honda, Daihatsu, dll)
- 5 kategori blog
- 2 user demo (admin & customer)

### 4. Admin Login Credentials
```
Email: admin@showroom.local
Password: password
```

## Menjalankan Website

### Menggunakan Laragon
1. Buka Laragon
2. Klik "Start All"
3. Buka browser: http://showrooml.test

### Menggunakan Artisan Server
```bash
cd c:/laragon/www/showrooml
php artisan serve
```
Akses di: http://localhost:8000

## Struktur Direktori

```
app/
  ├── Models/              # Database models
  ├── Http/Controllers/    # Application controllers
  │   ├── HomeController
  │   ├── CarController
  │   ├── BookingController
  │   ├── BlogController
  │   ├── AdminController
  │   └── Auth/            # Authentication controllers
  └── ...

database/
  ├── migrations/          # Database migrations
  └── seeders/             # Database seeders (car, category, user data)

routes/
  ├── web.php             # Web routes (public pages)
  └── auth.php            # Authentication routes

resources/views/
  ├── layouts/app.blade.php   # Master layout
  ├── home.blade.php          # Homepage
  ├── cars/                    # Car catalog pages
  ├── bookings/                # Test drive booking pages
  ├── blog/                    # Blog pages
  ├── admin/                   # Admin panel pages
  └── auth/                    # Login/Register pages
```

## Fitur Detail

### 1. Homepage
- Mobil unggulan
- Artikel blog terbaru
- Feature section
- CTA untuk tes drive

### 2. Katalog Mobil (`/mobil`)
- Daftar semua mobil dengan pagination
- Filter: Brand, Harga Min-Max, Search
- Card design dengan harga & spesifikasi

### 3. Detail Mobil (`/mobil/{slug}`)
- Informasi lengkap mobil
- Spesifikasi teknis
- Related cars dari brand yang sama
- Tombol "Tes Drive" dan "Kembali ke Katalog"
- SEO structured data (JSON-LD)

### 4. Tes Drive (`/tes-drive`)
- Form booking dengan validasi
- Kirim ke database
- Confirmation page
- Admin bisa ubah status (pending, confirmed, completed, cancelled)

### 5. Blog (`/blog`)
- List artikel dengan pagination
- Filter by category
- Search functionality
- View counter per artikel
- Related articles

### 6. Admin Panel (`/admin`)
- Dashboard dengan statistik
- **Manajemen Mobil**:
  - Lihat daftar mobil
  - Tambah mobil baru
  - Edit mobil
  - Hapus mobil
- **Manajemen Pesanan**:
  - Lihat semua pesanan tes drive
  - Update status pesanan
  - Lihat detail customer

## SEO Optimization

✅ Meta descriptions di setiap halaman
✅ Meta keywords & og:tags
✅ Canonical URLs
✅ Structured Data (JSON-LD) untuk:
   - Organization (homepage)
   - Product/Vehicle (car detail pages)
   - BlogPosting (blog articles)
   - CollectionPage (katalog)
✅ Mobile responsive design
✅ Image placeholder optimization
✅ Sitemap-ready URL structure

## Database Schema

### Cars
```
id, brand, model, year, price, engine_type, transmission,
fuel_type, seating, color, image_path, description, slug,
meta_description, views, created_at, updated_at
```

### Bookings
```
id, user_id, car_id, booking_date, preferred_time,
customer_name, customer_email, customer_phone,
message, status, created_at, updated_at
```

### Blog Posts
```
id, category_id, user_id, title, slug, content,
featured_image, meta_description, views,
published_at, created_at, updated_at
```

### Categories
```
id, name, slug, description, created_at, updated_at
```

## Customization

### Menambah Mobil Baru
1. Login sebagai admin
2. Ke Admin > Manajemen Mobil > Tambah Mobil
3. Isi form dan submit
4. Mobil otomatis muncul di katalog

### Menambah Blog Post
Perlu extends admin controller dengan BlogPostController untuk menambah artikel via admin.

### Mengubah Logo/Brand
Edit di `resources/views/layouts/app.blade.php` navbar brand.

### Mengubah Styling
Edit CSS di `resources/views/layouts/app.blade.php` dalam `<style>` tag atau buat file `public/css/custom.css`.

## TODO/Enhancement Ideas

- [ ] Upload gambar mobil & blog
- [ ] Email notification untuk booking
- [ ] Customer history pesanan
- [ ] Rating & review mobil
- [ ] Comparison tool (bandingkan 2-3 mobil)
- [ ] Advanced admin reports
- [ ] Multi-language support
- [ ] Payment integration
- [ ] WhatsApp chatbot
- [ ] Google Analytics integration

## Troubleshooting

**Error "No such file or directory" untuk migration?**
- Jalankan: `php artisan migrate --force`

**Database tidak terlihat setelah seeding?**
- Jalankan: `php artisan db:seed`

**Login tidak bisa?**
- Pastikan sudah jalankan migration: `php artisan migrate`
- Pastikan sudah seeding user: `php artisan db:seed --class=UserSeeder`

**Website tidak bisa diakses?**
- Pastikan Laragon running
- Cek virtual host sudah configured
- Atau gunakan `php artisan serve`

## Deployment

### Production Checklist
- [ ] Update `.env` dengan production database
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_ENV=production`
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Setup SSL certificate
- [ ] Configure proper file permissions
- [ ] Setup backup database schedule

## Support

Untuk bantuan lebih lanjut, silakan check Laravel documentation:
- [Laravel Docs](https://laravel.com/docs)
- [Laravel SEO Best Practices](https://laravel.com/docs/eloquent)

---

**Build Date**: June 4, 2026
**Laravel Version**: 11.x
**Status**: Development Ready
