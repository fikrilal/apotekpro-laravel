# Tutorial Setup ApotekPro Laravel

Panduan langkah demi langkah untuk menjalankan sistem manajemen apotek ApotekPro dari awal sampai selesai.

## Persiapan Yang Dibutuhkan

Sebelum memulai, pastikan komputer Anda sudah terinstall:

-   **PHP 8.1+** dengan ekstensi: `openssl`, `pdo`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`
-   **Composer** (versi terbaru)
-   **Node.js 16+** dan **npm**
-   **MySQL 8.0+** atau **MariaDB 10.3+**
-   **Git**

## Langkah 1: Install Dependencies

Buka terminal/command prompt di folder project, lalu jalankan perintah berikut **satu per satu**:

```bash
# Install dependencies PHP
composer install
```

Tunggu sampai selesai, lalu lanjut:

```bash
# Install dependencies JavaScript
npm install
```

Tunggu sampai selesai, lalu lanjut:

```bash
# Copy file environment
cp .env.example .env
```

Terakhir:

```bash
# Generate kunci aplikasi
php artisan key:generate
```

✅ **Pastikan tidak ada error sebelum lanjut ke langkah berikutnya!**

## Langkah 2: Setup Database

### 2.1 Buat Database Baru

Buka MySQL Command Line atau phpMyAdmin, lalu jalankan:

```sql
-- Buat database baru
CREATE DATABASE apotekpro_pharmacy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2.2 Konfigurasi Environment

Buka file `.env` dengan text editor, lalu ubah bagian berikut:

```env
APP_NAME="ApotekPro Pharmacy"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apotekpro_pharmacy
DB_USERNAME=root
DB_PASSWORD=
```

**Penting**: Pastikan `DB_USERNAME` dan `DB_PASSWORD` sesuai dengan pengaturan MySQL Anda!

✅ **Save file `.env` sebelum lanjut!**

## Langkah 3: Jalankan Migration dan Seeding

Sekarang kita akan membuat tabel-tabel database dan mengisi data awal:

```bash
# Jalankan migration (membuat semua tabel)
php artisan migrate
```

Jika ada konfirmasi, ketik `yes` dan tekan Enter.

Tunggu sampai selesai, lalu lanjut:

```bash
# Isi database dengan data awal
php artisan db:seed
```

**Alternatif** (jika ingin reset database):

```bash
# Reset dan isi ulang database
php artisan migrate:fresh --seed
```

✅ **Pastikan muncul pesan sukses sebelum lanjut!**

## Langkah 4: Setup Storage

Jalankan perintah untuk membuat link storage:

```bash
# Buat symbolic link untuk storage
php artisan storage:link
```

**Untuk Windows** (jalankan sebagai Administrator jika diperlukan):

```bash
# Tidak perlu pengaturan permission khusus di Windows
```

**Untuk Linux/Mac**:

```bash
# Set permission yang tepat
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

✅ **Pastikan muncul pesan "The [public/storage] link has been connected to [storage/app/public]"**

## Langkah 5: Build Assets Frontend

Sekarang kita compile CSS dan JavaScript:

```bash
# Build untuk development
npm run dev
```

Tunggu sampai selesai. Jika berhasil, akan muncul pesan build completed.

**Pilihan lain**:

```bash
# Build untuk production (jika ingin deploy)
npm run build

# Watch mode (auto-compile saat ada perubahan)
npm run watch
```

✅ **Pastikan tidak ada error dan muncul pesan build successful!**

## Langkah 6: Jalankan Server Development

Sekarang saatnya menjalankan aplikasi:

```bash
# Start server Laravel
php artisan serve
```

Jika berhasil, akan muncul pesan:

```
Laravel development server started: http://127.0.0.1:8000
```

🎉 **Selamat! Aplikasi sudah berjalan di: http://localhost:8000**

**Jangan tutup terminal** - biarkan tetap berjalan selama menggunakan aplikasi.

## Langkah 7: Test Login

Buka browser dan kunjungi **http://localhost:8000**

Gunakan akun berikut untuk login:

### 👤 Akun Admin

-   **Email**: `admin@apotekpro.com`
-   **Password**: `password123`
-   **URL Dashboard**: `/admin/dashboard`
-   **Fitur**: Manajemen lengkap sistem, laporan, kelola user

### 👨‍⚕️ Akun Apoteker

-   **Email**: `pharmacist@apotekpro.com`
-   **Password**: `password123`
-   **URL Dashboard**: `/dashboard`
-   **Fitur**: Kelola inventori obat, penjualan

### 👥 Akun Customer

-   **Email**: `customer@apotekpro.com`
-   **Password**: `password123`
-   **URL Dashboard**: `/customer/dashboard`
-   **Fitur**: Browse katalog, keranjang belanja, kelola pesanan

✅ **Coba login dengan salah satu akun untuk memastikan aplikasi berjalan dengan baik!**

## Fitur-Fitur Aplikasi

### 🔧 Dashboard Admin

-   **URL**: `/admin/dashboard`
-   **Fitur**: Kelola seluruh sistem, laporan lengkap, manajemen user

### 💊 Dashboard Apoteker

-   **URL**: `/dashboard`
-   **Fitur**: Kelola inventori obat, manajemen penjualan, laporan terbatas

### 🛒 Portal Customer

-   **URL**: `/customer/dashboard`
-   **Fitur**: Jelajahi katalog obat, keranjang belanja, kelola pesanan

## Struktur Folder Penting

```
apotekpro-laravel/
├── app/
│   ├── Http/Controllers/     # Kontroller aplikasi
│   ├── Models/              # Model Eloquent
│   └── Middleware/          # Custom middleware
├── database/
│   ├── migrations/          # Schema database
│   ├── seeders/            # Data awal database
│   └── factories/          # Factory model
├── resources/
│   ├── views/              # Template Blade
│   │   ├── admin/          # Interface admin
│   │   ├── customer/       # Interface customer
│   │   └── layouts/        # Template layout
│   └── js/                 # Asset JavaScript
├── routes/
│   └── web.php             # Route aplikasi
└── docs/                   # Dokumentasi
```

## Troubleshooting - Jika Ada Masalah

### ❌ Error Migration: "Access denied"

**Solusi**:

```bash
# Cek kredensial database di file .env
# Pastikan MySQL service berjalan
sudo systemctl start mysql  # Linux
# atau restart MySQL service di Windows melalui Services
```

### ❌ Error Storage Permission

**Solusi**:

```bash
# Clear cache dan fix permission
php artisan cache:clear
php artisan config:clear
chmod -R 775 storage  # Linux/Mac saja
```

### ❌ Assets Tidak Muncul

**Solusi**:

```bash
# Build ulang assets
npm run dev
php artisan storage:link
```

### ❌ Error 500 Internal Server

**Solusi**:

```bash
# Clear semua cache
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
```

### ❌ Tidak Bisa Login

**Pastikan**:

1. Database sudah di-seed: `php artisan db:seed`
2. Cache config sudah clear: `php artisan config:clear`
3. Email dan password benar (lihat bagian Login Credentials)

## Perintah Development Yang Berguna

```bash
# Clear semua cache
php artisan optimize:clear

# Buat migration baru
php artisan make:migration create_table_name

# Buat controller baru
php artisan make:controller ControllerName

# Buat model dengan migration
php artisan make:model ModelName -m

# Jalankan seeder tertentu
php artisan db:seed --class=SeederName

# Lihat daftar route
php artisan route:list

# Laravel REPL untuk testing
php artisan tinker
```

## Deployment Production (Opsional)

Jika ingin deploy ke server production:

```bash
# Set environment production
APP_ENV=production
APP_DEBUG=false

# Install dependencies production only
composer install --optimize-autoloader --no-dev

# Build assets production
npm run build

# Cache konfigurasi
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

## Bantuan & Support

-   **Repository**: [https://github.com/fikrilal/apotekpro-laravel](https://github.com/fikrilal/apotekpro-laravel)
-   **Dokumentasi Laravel**: [https://laravel.com/docs](https://laravel.com/docs)
-   **Issues**: Buat issue di GitHub repository jika ada bug

---

**🎯 Informasi Teknis**:
Aplikasi ini menggunakan Laravel 10.x dengan Bootstrap 5 dan sistem autentikasi berbasis role dengan tiga tipe user: Admin, Apoteker, dan Customer.

**✅ Selamat! Anda telah berhasil menjalankan ApotekPro Pharmacy Management System!**
