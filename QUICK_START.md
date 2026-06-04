# 🚗 Showroom Mobil Indonesia - Quick Start Guide

Website Showroom Mobil lengkap dengan standar SEO telah berhasil dibuat! Berikut panduan untuk menjalankan website.

## ✅ Yang Sudah Dibuat

### Backend & Database
- ✅ **Laravel 11** - Framework PHP modern
- ✅ **5 Models** - Car, CarDetail, Booking, BlogPost, Category
- ✅ **5 Controllers** - Home, Car, Booking, Blog, Admin + Auth Controllers
- ✅ **Database** - 5 migrations dengan relasi yang tepat
- ✅ **20 Mobil Indonesia** - Toyota, Honda, Daihatsu, Mitsubishi, Suzuki, Hyundai
- ✅ **Demo Users** - Admin & Customer untuk testing

### Frontend & Views
- ✅ **16 Blade Views** - Homepage, Katalog, Detail, Booking, Blog, Admin
- ✅ **Bootstrap 5** - Responsive design untuk semua devices
- ✅ **SEO Optimized** - Meta tags, JSON-LD, structured data
- ✅ **Navigation** - Menu lengkap, breadcrumb, pagination

### Features
- ✅ **Katalog Mobil** - Search, filter by brand, price range
- ✅ **Detail Mobil** - Spesifikasi lengkap, related cars, booking button
- ✅ **Sistem Tes Drive** - Form pemesanan dengan validasi
- ✅ **Blog** - Artikel otomotif dengan kategori dan search
- ✅ **Admin Panel** - CRUD mobil, manage pesanan
- ✅ **Authentication** - Login/Register untuk customers

---

## 🚀 Cara Menjalankan

### Opsi 1: Menggunakan Laragon (Recommended)
```bash
1. Buka Laragon
2. Klik "Start All" untuk mulai Apache & MySQL
3. Buka browser: http://showrooml.test
```

### Opsi 2: Menggunakan Artisan Server
```bash
cd c:\laragon\www\showrooml
php artisan serve
```
Akses: http://localhost:8000

---

## 👤 Login Demo

### Admin Account
```
Email: admin@showroom.local
Password: password
```

### Customer Account
```
Email: customer@example.com
Password: password
```

---

## 📍 URL Website

### Public Pages
| Halaman | URL |
|---------|-----|
| Beranda | `/` |
| Katalog Mobil | `/mobil` |
| Detail Mobil | `/mobil/{slug}` |
| Pesan Tes Drive | `/tes-drive` |
| Blog | `/blog` |
| Blog Detail | `/blog/{slug}` |
| Login | `/login` |
| Register | `/register` |

### Admin Pages
| Halaman | URL | Login |
|---------|-----|-------|
| Dashboard | `/admin/dashboard` | Admin |
| List Mobil | `/admin/mobil` | Admin |
| Tambah Mobil | `/admin/mobil/buat` | Admin |
| Edit Mobil | `/admin/mobil/{id}/edit` | Admin |
| Manajemen Pesanan | `/admin/pesanan` | Admin |

---

## 🛠️ Struktur Folder

```
c:\laragon\www\showrooml\
├── app/
│   ├── Models/              ← Database models (Car, Booking, etc)
│   └── Http/Controllers/    ← Business logic
├── database/
│   ├── migrations/          ← Database schema
│   └── seeders/             ← Demo data (20 cars, categories, users)
├── routes/
│   ├── web.php             ← Public routes
│   └── auth.php            ← Login/Register routes
├── resources/views/         ← HTML templates (16 blade files)
├── public/                  ← CSS, JS, assets
├── .env                    ← Configuration file
└── README_ID.md            ← Dokumentasi lengkap
```

---

## 📊 Data yang Sudah Ada

### Mobil (20 units)
- Toyota: Avanza, Innova, Fortuner, Corolla, Camry
- Honda: Mobilio, CR-V, Civic, Accord
- Daihatsu: Sigra, Terios, Xenia
- Mitsubishi: Xpander, Pajero, Mirage
- Suzuki: Ertiga, Vitara, Swift
- Hyundai: Creta, Tucson

Setiap mobil memiliki:
- Brand, Model, Tahun
- Harga (dalam Rupiah)
- Tipe Mesin, Transmisi, Bahan Bakar
- Warna, Tempat Duduk
- Slug untuk URL SEO-friendly
- Meta description untuk SEO

### Blog Categories (5)
- Tips Perawatan Mobil
- Panduan Membeli Mobil
- Teknologi Otomotif
- Promo dan Diskon
- Berita Industri

### Demo Users (2)
- Admin: admin@showroom.local (is_admin = true)
- Customer: customer@example.com (is_admin = false)

---

## 🎨 SEO Features

✅ **Meta Tags** - Title, description, keywords di setiap halaman
✅ **Canonical URLs** - Mencegah duplicate content
✅ **Open Graph** - Social media sharing (Facebook, Twitter)
✅ **Structured Data** - JSON-LD schema untuk:
   - Organization (homepage)
   - Product/Vehicle (car pages)
   - BlogPosting (articles)
   - CollectionPage (katalog)
✅ **Mobile Responsive** - Bootstrap 5 grid system
✅ **Sitemap-Ready** - URL structure untuk SEO
✅ **Image Placeholders** - Icon fa-image siap untuk real images

---

## 📝 Fitur Utama

### 1. Katalog Mobil
- Grid view dengan card design
- Filter: Brand, Harga Min-Max
- Search: Cari by brand/model
- Pagination: 12 mobil per halaman
- View counter: Track views per car

### 2. Detail Mobil
- Spesifikasi lengkap (transmisi, mesin, dll)
- Harga dalam format Rupiah
- Related cars (same brand)
- Breadcrumb navigation
- JSON-LD structured data
- Button "Tes Drive" untuk booking

### 3. Tes Drive Booking
- Form dengan validasi
- Pilih mobil
- Isi data customer
- Pilih tanggal & waktu
- Optional message
- Confirmation page

### 4. Blog
- List artikel dengan thumbnail
- Filter by category
- Search functionality
- View counter
- Related articles di detail page
- JSON-LD BlogPosting schema

### 5. Admin Panel
**Dashboard:**
- Total cars, bookings, pending, posts
- Quick links ke setiap section

**Manajemen Mobil:**
- List dengan pagination
- Tambah mobil baru
- Edit mobil
- Hapus mobil
- Meta description untuk SEO

**Manajemen Pesanan:**
- List pesanan dengan status
- Update status (pending → confirmed → completed)
- View detail customer
- Modal info lengkap

---

## 🔧 Customization

### Menambah Mobil Baru
1. Login dengan admin
2. Admin → Manajemen Mobil → Tambah Mobil
3. Isi semua field
4. Submit → otomatis muncul di katalog

### Mengubah Color Scheme
Edit `resources/views/layouts/app.blade.php`:
```css
--primary-color: #2c3e50;      /* Dark blue */
--secondary-color: #e74c3c;    /* Red */
```

### Menambah Menu di Navbar
Edit navbar di `layouts/app.blade.php` section navbar.

### Upload Gambar
Siapkan folder `public/images/cars` untuk store gambar mobil.

---

## ✨ Teknologi Stack

- **Backend**: PHP 8.2 + Laravel 11
- **Frontend**: Bootstrap 5 + Blade Templates
- **Database**: SQLite (bisa MySQL/PostgreSQL)
- **Authentication**: Laravel built-in Auth
- **CSS Framework**: Bootstrap 5
- **Icons**: Font Awesome 6

---

## 🐛 Troubleshooting

### "Page Not Found" error
- Pastikan file `.env` sudah ada dan benar
- Cek virtual host di Laragon sudah configured
- Jalankan `php artisan cache:clear`

### Login tidak bisa
- Pastikan migrations sudah run: `php artisan migrate`
- Pastikan seeder sudah run: `php artisan db:seed`
- Cek `.env` database configuration

### Database file not found
- Default menggunakan SQLite di `database/database.sqlite`
- File otomatis dibuat saat migration
- Jika hilang, run: `php artisan migrate --force`

### Styling tidak muncul
- Pastikan inline CSS di `layouts/app.blade.php` terbaca
- Cek browser cache (Ctrl+F5)

---

## 📚 Next Steps

### Development
1. Upload real images untuk cars & blog
2. Buat seeding blog posts
3. Setup email notifications
4. Buat advanced admin reports

### Production
1. Setup database MySQL
2. Configure `.env` untuk production
3. Setup SSL certificate
4. Deploy ke hosting

### Marketing
1. Submit sitemap ke Google Search Console
2. Optimize meta descriptions & keywords
3. Setup Google Analytics
4. Promote di sosial media

---

## 📞 Support Resources

- **Laravel Docs**: https://laravel.com/docs
- **Bootstrap Docs**: https://getbootstrap.com/docs
- **Blade Templating**: https://laravel.com/docs/blade
- **Eloquent ORM**: https://laravel.com/docs/eloquent

---

## ✅ Checklist Selesai

- ✅ Laravel 11 installed & configured
- ✅ Database migrations created & executed
- ✅ 5 Eloquent Models dengan relationships
- ✅ 5 Controllers dengan business logic
- ✅ 16 Blade views dengan Bootstrap 5
- ✅ 20 mobil Indonesia dimasukkan
- ✅ Authentication system (login/register)
- ✅ Admin dashboard dengan CRUD operations
- ✅ SEO optimization (meta tags, JSON-LD)
- ✅ Responsive mobile design
- ✅ Git repository initialized
- ✅ Documentation lengkap

---

**Selamat! Website Showroom Mobil Anda sudah siap digunakan! 🎉**

Untuk informasi lebih detail, lihat `README_ID.md` di folder project.
