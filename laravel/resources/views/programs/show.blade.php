@extends('layouts.app')

@php
    $pageTitle = $program->nama . ' | Barterin';
    $plainDescription = trim(preg_replace('/\s+/', ' ', strip_tags($program->deskripsi)));
    $pageDescription = $plainDescription !== ''
        ? \Illuminate\Support\Str::limit($plainDescription, 155)
        : 'Detail barang barter ' . $program->nama . ' di Barterin.';
    $hasImage = $program->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($program->image);
    $imageUrl = $hasImage ? asset('storage/' . $program->image) : asset('images/default-program.svg');
    $canManage = $program->isOwnedBy(auth()->user());
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('canonical', route('programs.show', $program))
@section('og_type', 'article')
@section('og_image', $imageUrl)

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
            <li><a href="{{ url('/') }}">Beranda</a></li>
            <li><a href="{{ route('programs.index') }}">Katalog</a></li>
            <li aria-current="page">{{ $program->nama }}</li>
        </ol>
    </nav>

    <article class="panel detail-card">
        <figure class="detail-figure">
            <img class="detail-image" src="{{ $imageUrl }}" alt="Foto barang {{ $program->nama }}" width="1200" height="675" loading="eager" fetchpriority="high">
        </figure>

        <div class="detail-body">
            <p class="eyebrow">Detail Barang</p>
            <h1>{{ $program->nama }}</h1>

            @if ($program->user)
                <p class="detail-owner">Ditawarkan oleh <strong>{{ $program->user->name }}</strong></p>
            @endif

            <section class="detail-description" aria-labelledby="program-description-heading">
                <h2 id="program-description-heading">Deskripsi Barang</h2>
                <p>{{ $program->deskripsi }}</p>
            </section>

            <div class="detail-actions">
                @if ($canManage)
                    <a class="button button-primary" href="{{ route('programs.edit', $program) }}">Edit Barang</a>
                    <form class="inline-form" action="{{ route('programs.destroy', $program) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="button button-danger" type="submit" onclick="return confirm('Yakin ingin menghapus barang {{ $program->nama }}?')">Hapus Barang</button>
                    </form>
                @endif
                <a class="button button-secondary" href="{{ route('programs.index') }}">Kembali ke Katalog</a>
            </div>
        </div>
    </article>
@endsection
