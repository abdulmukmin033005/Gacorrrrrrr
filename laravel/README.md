# Gacorrrrrrr — Project Laravel Terpadu

Satu-satunya project Laravel di repository ini. Folder ini adalah gabungan tugas **Pertemuan 9, 9+11, 10, 12, dan 13** yang sudah disatukan:

- **Pertemuan 9 / 10 / 12 / 13:** CRUD Program, validasi, upload gambar, REST API JSON, CORS, SEO, sitemap, dan security headers.
- **Pertemuan 9+11:** autentikasi JWT (`/api/login`, `/api/me`, `/api/logout`), CRUD User, dan REST API barang barter `/api/items`.
- Semua fitur berjalan dalam **satu aplikasi Laravel** dengan satu database dan satu `composer.json`.

## Menjalankan aplikasi

```powershell
cd laravel
composer install
if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
    php artisan key:generate
}
# JWT_SECRET wajib diisi sebelum memakai endpoint JWT:
php artisan jwt:secret
if (-not (Test-Path public\storage)) {
    php artisan storage:link
}
if (-not (Test-Path database\database.sqlite)) {
    New-Item -ItemType File -Path database\database.sqlite | Out-Null
}
php artisan migrate --force
php artisan serve --host=127.0.0.1 --port=8000
```

> File `database/database.sqlite` tidak ikut tersimpan di Git (terabaikan oleh `.gitignore`). Buat file kosong seperti di atas jika belum ada. Setelah ada data, jangan menjalankan `php artisan migrate:fresh` karena akan menghapusnya.

Composer membutuhkan ekstensi PHP `ext-sodium` (untuk `lcobucci/jwt`). Jika belum aktif, aktifkan ekstensi tersebut di `php.ini`, buka ulang terminal, lalu jalankan `php --ri sodium` untuk memverifikasi sebelum `composer install`. Jangan melewati pemeriksaan platform Composer karena JWT memerlukan Sodium saat runtime.

## Halaman & endpoint

### Web (Blade)

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| GET | `/` | Beranda |
| GET | `/programs` | Daftar program |
| GET | `/programs/create` | Form tambah program |
| GET | `/programs/{program}` | Detail program |
| GET | `/programs/{program}/edit` | Form edit program |
| GET | `/users` | Daftar user |
| GET | `/sitemap.xml` | Sitemap dinamis |

### API Publik

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| GET | `/api/programs` | Daftar program (JSON) |
| GET | `/api/programs/{program}` | Detail program |
| POST | `/api/programs` | Tambah program + gambar |
| PUT/PATCH | `/api/programs/{program}` | Update program |
| DELETE | `/api/programs/{program}` | Hapus program + gambar |
| POST | `/api/login` | Login, mengembalikan JWT |

### API dengan JWT (`Authorization: Bearer <token>`)

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| GET | `/api/me` | Data user login |
| POST | `/api/logout` | Logout / blacklist token |
| GET/POST/PUT/PATCH/DELETE | `/api/items` | CRUD barang barter |

CORS mengizinkan origin `localhost`/`127.0.0.1` port `3000` dan `5173` untuk endpoint `api/*`.

## Pemeriksaan

```powershell
php artisan route:list
php artisan migrate:status
php artisan test
```

Seluruh 42 test (gabungan dari semua pertemuan) harus lulus. Token JWT untuk pengujian diambil dari `phpunit.xml`, jadi test tidak bergantung pada `.env`.
