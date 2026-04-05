<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Tentang Laravel

Laravel adalah web application framework dengan sintaks ekspresif dan elegan. Kami percaya pengembangan harus menyenangkan dan kreatif. Laravel menyederhanakan tugas umum dalam proyek web seperti:

- [Routing engine yang sederhana dan cepat](https://laravel.com/docs/routing).
- [Container dependency injection yang powerful](https://laravel.com/docs/container).
- Multiple back-end untuk [session](https://laravel.com/docs/session) dan [cache](https://laravel.com/docs/cache).
- [Database ORM intuitif](https://laravel.com/docs/eloquent).
- [Schema migrations database agnostic](https://laravel.com/docs/migrations).
- [Background job processing yang robust](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

## Belajar Laravel

Laravel memiliki dokumentasi dan tutorial video paling lengkap. Coba juga [Laravel Bootcamp](https://bootcamp.laravel.com) atau [Laracasts](https://laracasts.com).

---

#  Project Sepatu - Toko Sepatu Online

## Ikhtisar
Aplikasi Laravel untuk mengelola toko sepatu online dengan fitur autentikasi, manajemen produk, kategori, dan tampilan responsif.

## Fitur Utama
- Login & Registrasi pengguna
- CRUD Produk (Tambah, Edit, Hapus, Lihat)
- Kategori produk sepatu
- Desain responsif Bootstrap 5
- Dashboard produk admin
- Galeri gambar produk (Nike, Jordan, dll)

## Tech Stack
```
Backend: Laravel 11.x, PHP 8.2+
Database: MySQL
Frontend: Blade, Bootstrap 5, Tailwind CSS
Assets: Custom CSS/JS, Gambar produk
```

## Instalasi & Setup

### Prasyarat
```
- PHP 8.2+ & Composer
- Node.js & NPM  
- MySQL / XAMPP
- Git


### Langkah Instalasi
bash
# 1. Clone project
git clone <repo-url> project-sepatu
cd project-sepatu

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Konfigurasi .env (Database)
DB_DATABASE=sepatu_db
DB_USERNAME=root
DB_PASSWORD=

# 4. Install dependencies
composer install
npm install

# 5. Migrasi & Seed
php artisan migrate
php artisan db:seed

# 6. Build assets
npm run dev

# 7. Jalankan server
php artisan serve
```

### Akses Aplikasi
```
Halaman Utama: http://localhost:8000
Login: http://localhost:8000/login  
Produk: http://localhost:8000/products

**Kredensial Default:**

Email: admin@example.com
Password: password

## Struktur Folder
```
app/
├── Controllers/
│   ├── ProductController.php  # Kelola produk
│   └── AuthController.php     # Login/Register
├── Models/
│   ├── Product.php           # Model Produk  
│   └── Category.php          # Model Kategori

resources/views/
├── index.blade.php          # Beranda
├── product.blade.php        # Daftar produk
└── login.blade.php          # Halaman login

public/
├── css/style.css            # Styling custom
└── assets/                  # Gambar sepatu (Nike Air Force, Jordan, dll)

database/
├── migrations/              # Tabel products, categories
└── seeders/                 # Data dummy
```

## Routes Tersedia
| Method | URL | Deskripsi |
|--------|-----|-----------|
| GET | `/` | Halaman Utama |
| GET | `/products` | Daftar Produk |
| GET/POST | `/login` | Login User |

## Perintah Development
```bash
php artisan migrate:fresh --seed     # Reset + Seed DB
php artisan tinker                   # Console Laravel
npm run dev                          # Hot reload assets
php artisan config:clear             # Clear cache
php artisan route:list               # Lihat routes
```

## 🔧 Troubleshooting
```
Migrasi gagal → Cek koneksi DB di .env
Gambar tidak muncul → npm run build
404 Assets → php artisan storage:link
Login error → php artisan cache:clear
Styling rusak → Cek public/css/style.css
```

## Kustomisasi
1. **Tambah Produk Baru**: Edit `ProductController`
2. **Gambar Sepatu**: Upload ke `public/assets/`
3. **Desain**: Modifikasi `resources/views/product.blade.php`
4. **CSS**: Edit `public/css/style.css`

## Kontribusi
```
1. Fork repository ini
2. Buat branch `git checkout -b feature/xyz`
3. Commit: `git commit -m "Add: fitur xyz"`
4. Push: `git push origin feature/xyz`
5. Buat Pull Request
```
