@extends('layouts.app')

@section('title', 'Kelola Program | Gacorrrrrrr')
@section('meta_description', 'Kelola dan jelajahi daftar program lingkungan dan sosial Gacorrrrrrr. Tambahkan program baru, perbarui informasi, atau lihat detail setiap kegiatan.')
@section('canonical', route('programs.index'))

@push('head')
    <meta name="programs-default-image" content="{{ asset('images/default-program.svg') }}">
@endpush

@section('content')
    <header class="page-header">
        <p class="eyebrow">Program Lingkungan &amp; Sosial</p>
        <h1>Kelola Program</h1>
        <p>Daftar program dirender dari server dan tetap terhubung dengan REST API Laravel untuk pengelolaan data.</p>
    </header>

    <section class="panel" aria-labelledby="formTitle">
        <div class="section-heading">
            <div>
                <p class="eyebrow">FORM PROGRAM</p>
                <h2 id="formTitle">Tambah program</h2>
            </div>
        </div>

        <form id="programForm" enctype="multipart/form-data">
            <input id="programId" name="program_id" type="hidden">

            <div class="form-grid">
                <div class="field">
                    <label for="nama">Nama program</label>
                    <input id="nama" name="nama" type="text" maxlength="100" required>
                </div>
                <div class="field">
                    <label for="image">Gambar program</label>
                    <input id="image" name="image" type="file" accept="image/*" required aria-describedby="imageHelp">
                    <small id="imageHelp">Gambar wajib diisi saat membuat program (maksimal 2 MB).</small>
                </div>
                <div class="field field-wide">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" required></textarea>
                </div>
            </div>

            <div id="imagePreview" class="image-preview" hidden>
                <img id="currentImage" src="{{ asset('images/default-program.svg') }}" alt="Pratinjau gambar program" width="68" height="68">
                <span>Gambar saat ini. Pilih file baru jika ingin menggantinya.</span>
            </div>

            <div class="form-actions">
                <button id="submitButton" class="button button-primary" type="submit">Simpan program</button>
                <button id="cancelEdit" class="button button-secondary" type="button" hidden>Batalkan edit</button>
            </div>
        </form>

        <noscript>
            <p class="feedback">Formulir pengelolaan memerlukan JavaScript. Anda tetap dapat melihat daftar program atau membuka <a href="{{ route('programs.create') }}">halaman tambah program</a>.</p>
        </noscript>
    </section>

    <section class="program-section" aria-labelledby="programListTitle">
        <div class="section-heading">
            <div>
                <p class="eyebrow">DAFTAR PROGRAM</p>
                <h2 id="programListTitle">Daftar program</h2>
            </div>
            <button id="refreshButton" class="button button-secondary" type="button">Muat ulang</button>
        </div>

        <p id="feedback" class="feedback" role="status" aria-live="polite" hidden></p>

        <div id="programList" class="program-grid" aria-busy="false">
            @forelse ($programs as $program)
                @php
                    $hasImage = $program->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($program->image);
                    $imageUrl = $hasImage ? asset('storage/' . $program->image) : asset('images/default-program.svg');
                @endphp

                <article class="program-card">
                    <img class="program-image" src="{{ $imageUrl }}" alt="Ilustrasi program {{ $program->nama }}" width="640" height="360" loading="lazy" decoding="async">
                    <div class="program-body">
                        <h3>{{ $program->nama }}</h3>
                        <p>{{ $program->deskripsi }}</p>
                        <div class="program-actions">
                            <a class="button button-primary button-detail" href="{{ route('programs.show', $program) }}">Lihat detail</a>
                            <a class="button button-secondary" href="{{ route('programs.edit', $program) }}">Edit</a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="empty-state">Belum ada program. Tambahkan program menggunakan form di atas.</p>
            @endforelse
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/programs.js') }}?v={{ filemtime(public_path('js/programs.js')) }}" defer></script>
@endpush
