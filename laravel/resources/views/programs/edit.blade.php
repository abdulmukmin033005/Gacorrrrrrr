@extends('layouts.app')

@php
    $hasImage = $program->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($program->image);
    $imageUrl = $hasImage ? asset('storage/' . $program->image) : asset('images/default-program.svg');
@endphp

@section('title', 'Edit ' . $program->nama . ' | Gacorrrrrrr')
@section('meta_description', 'Perbarui informasi program ' . $program->nama . ' di Gacorrrrrrr, termasuk nama, deskripsi, dan gambar program.')
@section('robots', 'noindex, nofollow')

@section('content')
    <header class="page-header">
        <p class="eyebrow">Form Program</p>
        <h1>Edit Program</h1>
        <p>Perbarui data program <strong>{{ $program->nama }}</strong>. Biarkan pilihan gambar kosong jika tidak ingin menggantinya.</p>
    </header>

    <section class="panel form-panel" aria-labelledby="form-section-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">DATA PROGRAM</p>
                <h2 id="form-section-title">Informasi program</h2>
            </div>
        </div>

        <form action="{{ route('programs.update', $program) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field">
                    <label for="nama">Nama program</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $program->nama) }}" maxlength="100" required @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
                    @error('nama')
                        <p id="nama-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="image">Gambar program</label>
                    <figure class="current-image">
                        <img src="{{ $imageUrl }}" alt="Gambar program {{ $program->nama }}" width="320" height="180" loading="lazy" decoding="async">
                        <figcaption>
                            {{ $hasImage ? 'Gambar saat ini. Pilih file baru jika ingin menggantinya.' : 'Belum ada gambar tersimpan. Pilih file untuk menambahkan gambar.' }}
                        </figcaption>
                    </figure>
                    <input id="image" name="image" type="file" accept="image/*" @error('image') aria-invalid="true" aria-describedby="image-help image-error" @else aria-describedby="image-help" @enderror>
                    <small id="image-help">Opsional. Pilih file gambar baru (maksimal 2 MB) untuk mengganti gambar saat ini.</small>
                    @error('image')
                        <p id="image-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field field-wide">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" required @error('deskripsi') aria-invalid="true" aria-describedby="deskripsi-error" @enderror>{{ old('deskripsi', $program->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p id="deskripsi-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit">Perbarui Program</button>
                <a class="button button-secondary" href="{{ route('programs.index') }}">Kembali ke Daftar Program</a>
            </div>
        </form>
    </section>
@endsection
