<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Pertemuan 13: CORS & API Integration

Project ini mempertahankan CRUD Program dan upload gambar dari Pertemuan 12, lalu menyediakan REST API JSON untuk frontend. Database SQLite yang disalin dari project sebelumnya berada di `database/database.sqlite`; konfigurasi default Laravel menggunakan file tersebut. Jangan menjalankan `php artisan migrate:fresh`.

### Menjalankan aplikasi

Jalankan perintah berikut dari folder `Pertemuan 13`:

```powershell
composer install
if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
    php artisan key:generate
}
if (-not (Test-Path public\storage)) {
    php artisan storage:link
}
php artisan serve --host=127.0.0.1 --port=8000
```

Frontend tersedia di `http://127.0.0.1:8000/programs`. API tersedia di `http://127.0.0.1:8000/api/programs`.

### Endpoint API

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| GET | `/api/programs` | Membaca daftar program |
| GET | `/api/programs/{program}` | Membaca satu program |
| POST | `/api/programs` | Membuat program dan mengunggah gambar |
| PUT/PATCH | `/api/programs/{program}` | Memperbarui program |
| DELETE | `/api/programs/{program}` | Menghapus program dan gambarnya |

POST menerima `nama`, `deskripsi`, dan file `image` dalam `multipart/form-data`. Form frontend memakai Fetch API dan `FormData`; saat edit, `_method=PUT` digunakan agar unggah file tetap kompatibel. Validasi gambar mengikuti aturan project sebelumnya (gambar maksimal 2 MB). API saat ini tidak memakai autentikasi/JWT karena autentikasi belum dikonfigurasi.

CORS mengizinkan frontend development pada `localhost` atau `127.0.0.1` port `3000` dan `5173`. Frontend Blade pada port `8000` menggunakan same-origin dan tidak memerlukan CORS.

### Pemeriksaan

```powershell
php artisan route:list
php artisan migrate:status
php artisan test
```

`migrate:status` hanya memeriksa status migrasi. Jangan gunakan `migrate:fresh` karena dapat menghapus data.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
