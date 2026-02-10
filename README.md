# SIKEMBAR

**Sistem Informasi Kearsipan Kantor Wilayah Kementerian Agama Provinsi Sulawesi Barat**

Aplikasi berbasis web untuk pengelolaan arsip digital yang mencakup arsip aktif, arsip inaktif, arsip vital, dan arsip usul musnah di lingkungan Kantor Wilayah Kementerian Agama Provinsi Sulawesi Barat.

## Teknologi

- **Framework:** Laravel 12
- **PHP:** 8.4+
- **Database:** MySQL
- **Frontend:** Bootstrap 5, Bootstrap Icons
- **Server:** Apache

## Fitur Utama

- Pengelolaan Arsip Aktif (Daftar Berkas & Isi Berkas)
- Pengelolaan Arsip Inaktif
- Pengelolaan Arsip Vital
- Pengelolaan Arsip Usul Musnah
- Dashboard statistik real-time dengan trend bulanan
- Activity log (pencatatan aktivitas pengguna)
- Manajemen Unit Kerja
- Role-based access control (RBAC)
- Filter & pencarian data arsip

## Role Pengguna

| Role | Akses |
|------|-------|
| **Super Admin** | Seluruh data & panel admin (user, unit kerja, log) |
| **Admin Unit** | Data arsip unit kerja sendiri |
| **Operator** | Input & edit data arsip unit kerja sendiri |
| **Viewer** | Lihat data arsip (read-only) |

## Instalasi (Development)

```bash
# Clone repository
git clone https://github.com/echal/sikembar.git
cd sikembar

# Install dependencies
composer install

# Konfigurasi environment
cp .env.example .env
php artisan key:generate

# Sesuaikan pengaturan database di file .env
# DB_DATABASE=sikembardb
# DB_USERNAME=root
# DB_PASSWORD=

# Jalankan migrasi & seeder
php artisan migrate
php artisan db:seed

# Jalankan aplikasi
php artisan serve
```

## Akun Default (Seeder)

| Email | Password | Role |
|-------|----------|------|
| admin@sikembar.go.id | sikembar2026 | Super Admin |

> **Penting:** Segera ubah password default setelah deploy ke production.

## Struktur Modul

```
arsip-aktif/          → Arsip aktif (daftar berkas per tahun)
arsip-inaktif/        → Arsip inaktif (digitalisasi)
arsip-vital/          → Arsip vital (jenis arsip barang)
arsip-usul-musnah/    → Arsip inaktif usul musnah
admin/                → Panel admin (user, unit kerja, log)
```

## Deploy ke cPanel

### 1. Persiapan File

```bash
# Di lokal, pastikan dependencies terinstall
composer install --optimize-autoloader --no-dev
```

Upload **semua file** (kecuali `vendor/` jika ingin install di server) ke cPanel via **File Manager** atau **Git Version Control**.

### 2. Struktur Folder di cPanel

```
/home/username/
├── sikembar/              ← Semua file Laravel (BUKAN di public_html)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   ├── .env
│   └── ...
└── public_html/           ← Isi folder public/ Laravel
    ├── .htaccess
    ├── index.php           ← Edit path (lihat langkah 3)
    ├── favicon.ico
    └── robots.txt
```

Salin isi folder `public/` ke `public_html/`.

### 3. Edit `public_html/index.php`

Ubah path agar mengarah ke folder Laravel:

```php
// Dari:
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

// Menjadi:
require __DIR__.'/../sikembar/vendor/autoload.php';
$app = require_once __DIR__.'/../sikembar/bootstrap/app.php';
```

### 4. Setup Database

1. Buka **cPanel > MySQL Databases**
2. Buat database baru (contoh: `user_sikembardb`)
3. Buat user database baru dengan **password kuat**
4. Assign user ke database dengan **All Privileges**

### 5. Konfigurasi .env

```bash
# Salin template
cp .env.example .env
```

Edit `.env` di cPanel File Manager:

```env
APP_NAME=SIKEMBAR
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=user_sikembardb
DB_USERNAME=user_dbuser
DB_PASSWORD=password_kuat_anda

SESSION_DRIVER=file
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
```

### 6. Jalankan Artisan via Terminal

Buka **cPanel > Terminal** atau akses via SSH:

```bash
cd ~/sikembar

# Generate application key
php artisan key:generate

# Jalankan migrasi
php artisan migrate --force

# Jalankan seeder (pertama kali saja)
php artisan db:seed --force

# Buat storage link
php artisan storage:link

# Optimasi production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 7. Set Permission Folder

```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

### 8. Setup SSL

1. Buka **cPanel > SSL/TLS** atau **Let's Encrypt**
2. Aktifkan SSL untuk domain
3. Pastikan `APP_URL` menggunakan `https://`

### 9. Checklist Go-Live

- [ ] `APP_DEBUG=false`
- [ ] `APP_ENV=production`
- [ ] `APP_URL` menggunakan HTTPS
- [ ] Database menggunakan user terpisah (bukan root)
- [ ] Password default sudah diganti
- [ ] SSL aktif
- [ ] `storage/` dan `bootstrap/cache/` writable (775)
- [ ] `php artisan config:cache` sudah dijalankan
- [ ] `php artisan route:cache` sudah dijalankan
- [ ] Semua halaman bisa diakses tanpa error

## Keamanan

- Rate limiting login (5 percobaan/menit)
- Security headers (X-Frame-Options, X-Content-Type-Options, HSTS)
- Session terenkripsi dengan cookie secure & HttpOnly
- CSRF protection pada semua form
- Role-based access control pada setiap route

## Lisensi

Aplikasi ini dikembangkan untuk keperluan internal Kantor Wilayah Kementerian Agama Provinsi Sulawesi Barat.
