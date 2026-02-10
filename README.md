# SIKEMBAR

**Sistem Informasi Kearsipan Kantor Wilayah Kementerian Agama Provinsi Sulawesi Barat**

Aplikasi berbasis web untuk pengelolaan arsip digital yang mencakup arsip aktif, arsip inaktif, arsip vital, dan arsip usul musnah di lingkungan Kantor Wilayah Kementerian Agama Provinsi Sulawesi Barat.

## Teknologi

- **Framework:** Laravel 12
- **PHP:** 8.4+
- **Database:** MySQL
- **Frontend:** Bootstrap 5, Bootstrap Icons
- **Server:** Apache (XAMPP)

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

## Instalasi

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

## Struktur Modul

```
arsip-aktif/          → Arsip aktif (daftar berkas per tahun)
arsip-inaktif/        → Arsip inaktif (digitalisasi)
arsip-vital/          → Arsip vital (jenis arsip barang)
arsip-usul-musnah/    → Arsip inaktif usul musnah
admin/                → Panel admin (user, unit kerja, log)
```

## Lisensi

Aplikasi ini dikembangkan untuk keperluan internal Kantor Wilayah Kementerian Agama Provinsi Sulawesi Barat.
