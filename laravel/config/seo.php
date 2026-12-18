<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Site Identity
    |--------------------------------------------------------------------------
    |
    | Nilai default dipakai oleh layout SEO. Jangan menuliskan domain produksi
    | di sini; gunakan APP_URL pada environment deployment.
    |
    */

    'site_name' => env('SEO_SITE_NAME', env('APP_NAME', 'Gacorrrrrrr')),

    'default_title' => env('SEO_DEFAULT_TITLE', 'Gacorrrrrrr — Program Lingkungan & Sosial'),

    'default_description' => env(
        'SEO_DEFAULT_DESCRIPTION',
        'Gacorrrrrrr adalah ruang kolaborasi program lingkungan dan sosial. Jelajahi daftar program, lihat detail kegiatan, dan ikut berkontribusi bersama.'
    ),

    'default_image' => env('SEO_DEFAULT_IMAGE', 'images/og-default.png'),

    'twitter_handle' => env('SEO_TWITTER_HANDLE', ''),

    'locale' => env('SEO_LOCALE', 'id_ID'),

    'robots' => env('SEO_ROBOTS', 'index, follow, max-image-preview:large'),

    'theme_color' => env('SEO_THEME_COLOR', '#1e4fa3'),

    /*
    |--------------------------------------------------------------------------
    | HTTPS & Transport Security
    |--------------------------------------------------------------------------
    |
    | Biarkan nonaktif untuk pengembangan lokal (HTTP). Aktifkan hanya di
    | deployment yang sudah berjalan di balik HTTPS.
    |
    */

    'force_https' => (bool) env('FORCE_HTTPS', false),

    'hsts' => (bool) env('HSTS_ENABLED', false),

    'hsts_max_age' => (int) env('HSTS_MAX_AGE', 31536000),

];
