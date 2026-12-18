@extends('layouts.app')

@section('title', 'Gacorrrrrrr — Program Lingkungan & Sosial')
@section('meta_description', 'Gacorrrrrrr adalah aplikasi pengelolaan dan publikasi program lingkungan dan sosial. Jelajahi daftar program dan lihat detail setiap kegiatan.')
@section('canonical', url('/'))

@section('content')
    <section class="hero" aria-labelledby="hero-title">
        <p class="eyebrow">Program Lingkungan &amp; Sosial</p>
        <h1 id="hero-title">Program Lingkungan &amp; Sosial Gacorrrrrrr</h1>
        <p class="hero-lead">
            Gacorrrrrrr membantu mengelola dan mempublikasikan program lingkungan dan sosial
            dalam satu tempat. Lihat daftar program, baca detail kegiatannya, lalu kelola data
            program melalui formulir yang terhubung dengan REST API Laravel.
        </p>
        <div class="hero-actions">
            <a class="button button-primary" href="{{ route('programs.index') }}">Lihat Daftar Program</a>
            <a class="button button-secondary" href="{{ route('programs.create') }}">Tambah Program</a>
        </div>
    </section>

    <section class="home-section" aria-labelledby="fitur-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">SEKILAS APLIKASI</p>
                <h2 id="fitur-title">Satu ruang untuk data dan informasi program</h2>
            </div>
        </div>

        <div class="feature-grid">
            <article class="panel feature-card">
                <h3>Daftar program terpusat</h3>
                <p>Semua program lingkungan dan sosial tersusun rapi dan dapat dibaca langsung dari halaman daftar program.</p>
            </article>
            <article class="panel feature-card">
                <h3>Detail program yang jelas</h3>
                <p>Setiap program memiliki halaman detail berisi gambar, deskripsi, dan informasi yang mudah dipahami.</p>
            </article>
            <article class="panel feature-card">
                <h3>Pengelolaan melalui REST API</h3>
                <p>Tambah, ubah, dan hapus program melalui antarmuka web yang terhubung dengan REST API Laravel.</p>
            </article>
        </div>
    </section>
@endsection
