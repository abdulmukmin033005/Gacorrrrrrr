# BUILD 3 — Catatan Deployment & Konfigurasi

Dokumen ini melengkapi konfigurasi teknis SEO, HTTPS/security headers, dan performa aset statis. Jangan mengaktifkan opsi HTTPS di environment lokal.

## Sitemap XML

- Route: `GET /sitemap.xml` (`SitemapController`).
- Isi: homepage, halaman daftar program (`/programs`), dan detail setiap program yang ada di database.
- URL dihasilkan dari route Laravel dan `APP_URL`/host request aktif. Tidak ada endpoint API, halaman create/edit, atau `lastmod` untuk halaman yang tidak memiliki sumber tanggal valid. Detail program memakai `updated_at` dari database.
- Content-Type: `application/xml; charset=UTF-8`.

## robots.txt

- File statis: `public/robots.txt`.
- Aturan: `Allow: /`, `Disallow: /api/`, `Disallow: /programs/create`, `Disallow: /programs/*/edit`.
- Referensi `Sitemap:` saat ini memakai URL lokal/demo `http://127.0.0.1:8000/sitemap.xml` karena `robots.txt` statis tidak membaca `APP_URL` secara otomatis.
- **Saat deployment**, ganti baris `Sitemap:` dengan URL absolut HTTPS domain produksi yang sebenarnya, misalnya `https://domain-anda.example/sitemap.xml`. Jangan memakai domain fiktif.
- `robots.txt` hanya panduan crawler, bukan pengganti metadata `noindex, nofollow` pada halaman create/edit.

## Canonical & Metadata

- Homepage: canonical `url('/')`.
- Daftar program: canonical `route('programs.index')`.
- Detail program: canonical `route('programs.show', $program)`.
- Create/edit: `noindex, nofollow`, tanpa canonical.
- Canonical tidak menyertakan query string; `og:url` mengikuti canonical (atau URL saat ini untuk halaman tanpa canonical).

## HTTPS & Security Headers

Middleware global didaftarkan di `bootstrap/app.php`:

- `App\Http\Middleware\SecurityHeaders` menambahkan:
  - `X-Content-Type-Options: nosniff`
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `X-Frame-Options: SAMEORIGIN`
  - `Permissions-Policy` yang membatasi kamera, mikrofon, lokasi, pembayaran, USB, dan sensor gerak.
- `App\Http\Middleware\ForceHttps` hanya mengalihkan HTTP ke HTTPS jika `FORCE_HTTPS=true`, request belum HTTPS, dan `APP_ENV` bukan `local`.
- `Strict-Transport-Security` hanya dikirim jika `HSTS_ENABLED=true`, request benar-benar HTTPS, dan `APP_ENV` bukan `local`. Default `max-age` 31536000 detik (`HSTS_MAX_AGE`), dengan `includeSubDomains` dan tanpa `preload`.
- Konfigurasi default lokal: `FORCE_HTTPS=false`, `HSTS_ENABLED=false`, `APP_URL=http://127.0.0.1:8000`.
- Tidak ada Content-Security-Policy ketat yang dipasang agar JavaScript, CSS, gambar, dan form yang sudah berjalan tidak rusak.

### Deployment HTTPS di balik reverse proxy

Konfigurasi `trusted proxies` belum diaktifkan di `bootstrap/app.php`. Jika aplikasi ditempatkan di balik reverse proxy yang mengakhiri TLS:

1. Pastikan reverse proxy meneruskan header `X-Forwarded-Proto: https`.
2. Daftarkan IP proxy secara eksplisit melalui `$middleware->trustProxies(at: [...])` di `bootstrap/app.php` (jangan memakai `*` tanpa alasan yang jelas).
3. Setelah HTTPS terdeteksi benar, barulah set `FORCE_HTTPS=true` dan `HSTS_ENABLED=true` sesuai kebutuhan.

Aplikasi tidak mengasumsikan adanya reverse proxy. Jika diakses langsung melalui HTTPS, `$request->secure()` sudah mendeteksi HTTPS tanpa konfigurasi tambahan.

## Frontend Performance & Apache

- Layout memuat `public/css/programs.css` satu kali dengan cache busting `?v=<filemtime>`.
- Halaman daftar program memuat `public/js/programs.js` satu kali dengan atribut `defer`.
- Tidak ada Vite, font eksternal, atau CSS inline; font memakai system font stack.
- Gambar kartu memakai `loading="lazy"`, `decoding="async"`, serta `width`/`height` eksplisit. Gambar hero detail memakai `loading="eager"` dan `fetchpriority="high"`.
- `public/.htaccess` (Apache) menambahkan, hanya jika modul tersedia:
  - `mod_expires`: cache CSS/JS 1 tahun dan gambar/favicon 30 hari.
  - `mod_headers`: `Cache-Control: public, max-age=31536000, immutable` untuk CSS/JS (aman karena versi `?v=filemtime`), dan `Cache-Control: public, max-age=2592000` untuk gambar.
  - `mod_deflate`: kompresi teks/HTML/CSS/JS/JSON/XML/SVG.
- Aturan rewrite Laravel yang lama dipertahankan; direktif statis tidak mengganggu route dinamis seperti `/sitemap.xml` atau `/api/`.
- Jika server produksi memakai Nginx, aturan `.htaccess` tidak dibaca; terjemahkan direktif cache/kompresi ke konfigurasi Nginx secara terpisah.
