# Barterin — Aplikasi Web & REST API Laravel

Aplikasi platform tukar barang **Barterin** dibangun dalam satu project Laravel terpadu (Web Blade, REST API JSON, autentikasi web + role Admin, autentikasi JWT, upload gambar, SEO, sitemap, dan security headers).

## Menjalankan di Laptop Baru (Clone / Pull dari Git)

```powershell
cd laravel
composer install
if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
    php artisan key:generate
}
# JWT_SECRET wajib diisi sebelum memakai endpoint JWT:
php artisan jwt:secret
# Buat ulang symlink storage (hapus dulu jika hasil copy dari laptop lain):
if (-not (Test-Path public\storage)) {
    php artisan storage:link
}
if (-not (Test-Path database\database.sqlite)) {
    New-Item -ItemType File -Path database\database.sqlite | Out-Null
}
php artisan migrate --force
php artisan db:seed --force
php artisan serve --host=127.0.0.1 --port=8000
```

> **Penting untuk dijalankan di laptop lain:**
> - File `database/database.sqlite` dan gambar upload di `storage/app/public/` diabaikan oleh `.gitignore` (tidak ikut ke Git). Karena itu saat baru clone di laptop teman, jumlah barang di beranda awalnya `0` sampai ada barang yang ditambahkan lewat **Pasang Barang** (atau file `database/database.sqlite` dan folder `storage/app/public/` disalin manual).
> - Jika folder disalin langsung (bukan lewat Git), hapus `public/storage` lalu jalankan `php artisan storage:link` agar symlink tidak mengarah ke path laptop lama.
> - Akun Admin bawaan setelah `php artisan db:seed`: `admin@example.com` / password: `password`.

Composer membutuhkan ekstensi PHP `ext-sodium` (untuk `lcobucci/jwt`). Jika belum aktif, aktifkan ekstensi tersebut di `php.ini`, buka ulang terminal, lalu jalankan `php --ri sodium` untuk memverifikasi sebelum `composer install`.

## Halaman & Endpoint

### Web (Blade)

| Method | Endpoint | Akses | Fungsi |
| --- | --- | --- | --- |
| GET | `/` | Publik | Beranda & galeri barang |
| GET | `/programs` | Publik | Katalog barang barter |
| GET | `/programs/{program}` | Publik | Detail barang |
| GET | `/programs/create` | Login | Form pasang barang |
| GET | `/programs/{program}/edit` | Pemilik / Admin | Form edit barang |
| GET | `/login` | Guest | Halaman masuk |
| GET | `/users/create` | Publik / Admin | Daftar anggota baru |
| GET | `/users` | Admin | Kelola daftar anggota |
| GET | `/sitemap.xml` | Publik | Sitemap dinamis |

### API Publik & JWT

| Method | Endpoint | Autentikasi | Fungsi |
| --- | --- | --- | --- |
| GET | `/api/programs` | Publik | Daftar katalog barang (JSON) |
| GET | `/api/programs/{program}` | Publik | Detail katalog barang |
| POST/PUT/PATCH/DELETE | `/api/programs` | JWT (`auth:api`) | Tambah, edit, hapus katalog (pemilik/admin) |
| POST | `/api/login` | Publik | Login, mengembalikan JWT |
| GET | `/api/me` | JWT (`auth:api`) | Data user login |
| POST | `/api/logout` | JWT (`auth:api`) | Logout / blacklist token |
| GET/POST/PUT/PATCH/DELETE | `/api/items` | JWT (`auth:api`) | CRUD barang barter |

Koleksi pengetesan Postman siap impor tersedia di `postman/Barterin-API.postman_collection.json`.

## Pemeriksaan

```powershell
php artisan route:list
php artisan migrate:status
php artisan test
```
