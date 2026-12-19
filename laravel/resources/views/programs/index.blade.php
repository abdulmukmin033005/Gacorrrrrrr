@extends('layouts.app')

@section('title', 'Katalog Barang Barter | Barterin')
@section('meta_description', 'Jelajahi katalog barang barter di Barterin. Temukan barang yang tersedia, lihat detail penawaran, atau pasang barang milikmu.')
@section('canonical', route('programs.index'))

@push('head')
    <meta name="programs-default-image" content="{{ asset('images/default-program.svg') }}">
@endpush

@section('content')
    <header class="page-header page-header-split">
        <div>
            <p class="eyebrow">Katalog Barterin</p>
            <h1>Katalog Barang Barter</h1>
            <p>Jelajahi barang yang siap ditukar dari komunitas Barterin.</p>
        </div>
        <a class="button button-primary" href="{{ route('programs.create') }}">+ Pasang Barang</a>
    </header>

    <section class="program-section" aria-labelledby="programListTitle">
        <div class="section-heading">
            <div>
                <p class="eyebrow">PENAWARAN TERSEDIA</p>
                <h2 id="programListTitle">Daftar barang barter</h2>
            </div>
            <button id="refreshButton" class="button button-secondary" type="button">Muat ulang</button>
        </div>

        <form class="catalog-filter" action="{{ route('programs.index') }}" method="GET" role="search" aria-label="Cari dan saring katalog">
            <div class="catalog-filter-search">
                <label class="sr-only" for="catalog-search">Cari barang</label>
                <input id="catalog-search" name="q" type="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau deskripsi barang...">
            </div>
            <div class="catalog-filter-status">
                <label class="sr-only" for="catalog-status">Filter status</label>
                <select id="catalog-status" name="status">
                    <option value="">Semua status</option>
                    <option value="open" @selected(($statusFilter ?? '') === 'open')>Tersedia</option>
                    <option value="traded" @selected(($statusFilter ?? '') === 'traded')>Sudah Ditukar</option>
                </select>
            </div>
            <div class="catalog-filter-actions">
                <button class="button button-primary button-sm" type="submit">Cari</button>
                @if (($search ?? '') !== '' || ($statusFilter ?? '') !== '')
                    <a class="button button-secondary button-sm" href="{{ route('programs.index') }}">Reset</a>
                @endif
            </div>
        </form>

        <p id="feedback" class="feedback" role="status" aria-live="polite" @unless (session('success')) hidden @endunless>{{ session('success') }}</p>

        <div id="programList" class="program-grid" aria-busy="false">
            @foreach ($programs as $program)
                @php
                    $hasImage = $program->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($program->image);
                    $imageUrl = $hasImage ? asset('storage/' . $program->image) : asset('images/default-program.svg');
                    $canManage = $program->isOwnedBy(auth()->user());
                    $programPayload = [
                        'id' => $program->id,
                        'nama' => $program->nama,
                    ];
                @endphp

                <article class="program-card">
                    <img class="program-image" src="{{ $imageUrl }}" alt="Foto barang {{ $program->nama }}" width="640" height="360" loading="lazy" decoding="async">
                    <div class="program-body">
                        <span class="status-pill {{ $program->isTraded() ? 'status-pill-traded' : 'status-pill-open' }}">
                            {{ $program->isTraded() ? 'Sudah Ditukar' : 'Tersedia' }}
                        </span>
                        <h3>{{ $program->nama }}</h3>
                        <p>{{ $program->deskripsi }}</p>
                        @if ($program->user)
                            <p class="program-owner">Ditawarkan oleh {{ $program->user->name }}</p>
                        @endif
                        <div class="program-actions">
                            <a class="button button-primary button-detail" href="{{ route('programs.show', $program) }}">Lihat detail</a>
                            @if ($canManage)
                                <a class="button button-secondary" href="{{ route('programs.edit', $program) }}">Edit</a>
                                <form class="inline-form" action="{{ route('programs.destroy', $program) }}" method="POST" data-program-delete='@json($programPayload)'>
                                    @csrf
                                    @method('DELETE')
                                    <button class="button button-danger" type="submit">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach

            @foreach ($items ?? [] as $item)
                @php
                    $itemTraded = $item->status === 'traded';
                    $canManageItem = $item->isOwnedBy(auth()->user());
                    $isItemOwner = auth()->check() && $item->user_id !== null && auth()->id() === $item->user_id;
                    $ownerWa = $item->user?->whatsappUrl('Halo, saya tertarik barter "' . $item->nama . '" di Barterin.');
                @endphp

                <article class="program-card">
                    <img class="program-image" src="{{ asset('images/default-program.svg') }}" alt="Foto barang {{ $item->nama }}" width="640" height="360" loading="lazy" decoding="async">
                    <div class="program-body">
                        <span class="status-pill {{ $itemTraded ? 'status-pill-traded' : 'status-pill-open' }}">
                            {{ $itemTraded ? 'Sudah Ditukar' : 'Tersedia' }}
                        </span>
                        <h3>{{ $item->nama }}</h3>
                        <p>{{ $item->deskripsi }} — Dicari: {{ $item->barang_dicari }}</p>
                        @if ($item->user)
                            <p class="program-owner">Ditawarkan oleh {{ $item->user->name }}</p>
                        @endif
                        @if (($ownerWa && ! $isItemOwner && ! $itemTraded) || $canManageItem)
                            <div class="program-actions">
                                @if ($ownerWa && ! $isItemOwner && ! $itemTraded)
                                    <a class="button button-whatsapp button-detail" href="{{ $ownerWa }}" target="_blank" rel="noopener noreferrer">Hubungi via WhatsApp</a>
                                @endif
                                @if ($canManageItem)
                                    <form class="inline-form" action="{{ route('items.status', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="button button-secondary" type="submit">{{ $itemTraded ? 'Buka Lagi' : 'Sudah Ditukar' }}</button>
                                    </form>
                                    <form class="inline-form" action="{{ route('items.destroy', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-danger" type="submit" onclick="return confirm('Yakin ingin menghapus barang {{ $item->nama }}?')">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach

            @if ($programs->isEmpty() && ($items ?? collect())->isEmpty())
                <p class="empty-state">Belum ada barang yang ditawarkan. Klik <strong>+ Pasang Barang</strong> untuk menambahkan penawaran pertama.</p>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/programs.js') }}?v={{ filemtime(public_path('js/programs.js')) }}" defer></script>
@endpush
