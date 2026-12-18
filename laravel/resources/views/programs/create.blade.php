@extends('layouts.app')

@section('title', 'Tambah Barang Barter | Barterin')
@section('meta_description', 'Pasang penawaran barang baru di katalog Barterin dengan mengisi nama barang, deskripsi, dan foto barang.')
@section('robots', 'noindex, nofollow')

@section('content')
    <header class="page-header">
        <p class="eyebrow">Form Barter</p>
        <h1>Tambah Barang Barter</h1>
        <p>Lengkapi informasi barang yang ingin kamu tawarkan di bawah ini. Semua kolom wajib diisi.</p>
    </header>

    <section class="panel form-panel" aria-labelledby="form-section-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">DATA BARANG</p>
                <h2 id="form-section-title">Informasi barang</h2>
            </div>
        </div>

        <form action="{{ route('programs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="nama">Nama barang</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}" maxlength="100" placeholder="Contoh: Sepeda Lipat Polygon" required @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
                    @error('nama')
                        <p id="nama-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="image">Foto barang</label>
                    <input id="image" name="image" type="file" accept="image/*" required @error('image') aria-invalid="true" aria-describedby="image-help image-error" @else aria-describedby="image-help" @enderror>
                    <small id="image-help">Pilih file foto (JPG, PNG, atau WebP) dengan ukuran maksimal 2 MB.</small>
                    @error('image')
                        <p id="image-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field field-wide">
                    <label for="deskripsi">Deskripsi barang</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" placeholder="Jelaskan kondisi barang dan barang apa yang kamu inginkan sebagai gantinya." required @error('deskripsi') aria-invalid="true" aria-describedby="deskripsi-error" @enderror>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p id="deskripsi-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit">Simpan Barang</button>
                <a class="button button-secondary" href="{{ route('programs.index') }}">Kembali ke Katalog</a>
            </div>
        </form>
    </section>
@endsection
