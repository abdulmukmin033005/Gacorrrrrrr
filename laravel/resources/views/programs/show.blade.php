@extends('layouts.app')

@php
    $pageTitle = $program->nama . ' | Program Gacorrrrrrr';
    $plainDescription = trim(preg_replace('/\s+/', ' ', strip_tags($program->deskripsi)));
    $pageDescription = $plainDescription !== ''
        ? \Illuminate\Support\Str::limit($plainDescription, 155)
        : 'Detail program ' . $program->nama . ' di Gacorrrrrrr.';
    $hasImage = $program->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($program->image);
    $imageUrl = $hasImage ? asset('storage/' . $program->image) : asset('images/default-program.svg');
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
            <li><a href="{{ route('programs.index') }}">Program</a></li>
            <li aria-current="page">{{ $program->nama }}</li>
        </ol>
    </nav>

    <article class="panel detail-card">
        <figure class="detail-figure">
            <img class="detail-image" src="{{ $imageUrl }}" alt="Ilustrasi program {{ $program->nama }}" width="1200" height="675" loading="eager" fetchpriority="high">
        </figure>

        <div class="detail-body">
            <p class="eyebrow">Detail Program</p>
            <h1>{{ $program->nama }}</h1>

            <section class="detail-description" aria-labelledby="program-description-heading">
                <h2 id="program-description-heading">Deskripsi Program</h2>
                <p>{{ $program->deskripsi }}</p>
            </section>

            <div class="detail-actions">
                <a class="button button-primary" href="{{ route('programs.edit', $program) }}">Edit Program</a>
                <a class="button button-secondary" href="{{ route('programs.index') }}">Kembali ke Daftar Program</a>
            </div>
        </div>
    </article>
@endsection
