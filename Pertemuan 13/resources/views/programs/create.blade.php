@extends('layouts.app')

@section('title', 'Tambah Program | Gacorrrrrrr')
@section('meta_description', 'Tambahkan program lingkungan atau sosial baru ke dalam daftar Gacorrrrrrr dengan mengisi nama, deskripsi, dan gambar program.')
@section('robots', 'noindex, nofollow')

@section('content')
    <header class="page-header">
        <p class="eyebrow">Form Program</p>
        <h1>Tambah Program</h1>
        <p>Lengkapi data program di bawah ini. Semua kolom wajib diisi.</p>
    </header>

    <section class="panel form-panel" aria-labelledby="form-section-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">DATA PROGRAM</p>
                <h2 id="form-section-title">Informasi program</h2>
            </div>
        </div>

        <form action="{{ route('programs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="nama">Nama program</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}" maxlength="100" required @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
                    @error('nama')
                        <p id="nama-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="image">Gambar program</label>
                    <input id="image" name="image" type="file" accept="image/*" required @error('image') aria-invalid="true" aria-describedby="image-help image-error" @else aria-describedby="image-help" @enderror>
                    <small id="image-help">Pilih file gambar (misalnya JPG, PNG, atau WebP) dengan ukuran maksimal 2 MB.</small>
                    @error('image')
                        <p id="image-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field field-wide">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" required @error('deskripsi') aria-invalid="true" aria-describedby="deskripsi-error" @enderror>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p id="deskripsi-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit">Simpan Program</button>
                <a class="button button-secondary" href="{{ route('programs.index') }}">Kembali ke Daftar Program</a>
            </div>
        </form>
    </section>
@endsection
