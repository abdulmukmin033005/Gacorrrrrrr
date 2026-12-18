# Gacorrrrrrr — Pemweb Semester 5

## Struktur

```text
laravel/                 satu project Laravel terpadu (Pertemuan 9, 9+11, 10, 12, 13)
KELOMPOK WEB GACORR/     tugas web lama (Pertemuan 1–7), tidak diubah
```

Project Laravel terpadu menyediakan CRUD Program, autentikasi JWT, API barang barter,
upload gambar, CORS, dan API integration. Detail fitur dan endpoint ada di
[`laravel/README.md`](laravel/README.md).

## Menyiapkan dan menjalankan (PowerShell)

```powershell
cd laravel
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (-not (Select-String -Path .env -Pattern '^APP_KEY=.+$' -Quiet)) { php artisan key:generate }
if (-not (Select-String -Path .env -Pattern '^JWT_SECRET=.+$' -Quiet)) { php artisan jwt:secret --force }
if (-not (Test-Path database\database.sqlite)) {
    New-Item -ItemType File -Path database\database.sqlite | Out-Null
}
if (-not (Test-Path public\storage)) { php artisan storage:link }
php artisan migrate --force
php artisan test
php artisan serve --host=127.0.0.1 --port=8000
```

`laravel/.env`, `laravel/vendor/`, dan database SQLite lokal diabaikan Git.
Jangan menjalankan `php artisan migrate:fresh` pada database yang berisi data.
