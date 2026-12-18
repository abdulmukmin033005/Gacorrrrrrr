@extends('layouts.app')

@section('title', 'Aktivitas Barter Saya | Barterin')
@section('meta_description', 'Pantau barang milikmu, tawaran barter yang masuk, dan riwayat penawaran yang kamu kirim di Barterin.')
@section('robots', 'noindex, nofollow')

@section('content')
    <header class="page-header page-header-split">
        <div>
            <p class="eyebrow">Dashboard Anggota</p>
            <h1>Aktivitas Barter Saya</h1>
            <p>Kelola tawaran barter yang masuk ke barangmu dan pantau penawaran yang kamu ajukan.</p>
        </div>
        <a class="button button-primary" href="{{ route('programs.create') }}">+ Pasang Barang</a>
    </header>

    @if (session('success'))
        <p class="feedback" role="status">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="feedback" data-type="error" role="alert">{{ session('error') }}</p>
    @endif

    <section class="panel activity-section" aria-labelledby="incoming-offers-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">TAWARAN MASUK</p>
                <h2 id="incoming-offers-title">Penawaran untuk Barang Saya ({{ $incomingOffers->count() }})</h2>
            </div>
        </div>

        @forelse ($incomingOffers as $offer)
            @php
                $proposerWa = $offer->proposer?->whatsappUrl(
                    'Halo ' . ($offer->proposer?->name ?? '') . ', saya menanggapi tawaran barter "' . $offer->offered_item_name . '" untuk "' . ($offer->program?->nama ?? '') . '" di Barterin.'
                );
                $statusLabel = match ($offer->status) {
                    'accepted' => 'Diterima',
                    'rejected' => 'Ditolak',
                    default => 'Menunggu',
                };
            @endphp

            <div class="offer-card">
                <div class="offer-card-top">
                    <div>
                        <p class="offer-proposer">
                            Dari <strong>{{ $offer->proposer?->name ?? 'Anggota' }}</strong>
                            untuk <a href="{{ route('programs.show', $offer->program) }}"><strong>{{ $offer->program?->nama }}</strong></a>
                        </p>
                        <h3>Menawarkan: {{ $offer->offered_item_name }}</h3>
                    </div>
                    <span class="status-pill offer-status-{{ $offer->status }}">{{ $statusLabel }}</span>
                </div>

                @if ($offer->message)
                    <p class="offer-message">{{ $offer->message }}</p>
                @endif

                <div class="offer-actions">
                    @if ($offer->status === 'pending' && $offer->program && ! $offer->program->isTraded())
                        <form class="inline-form" action="{{ route('barter-offers.accept', $offer) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="button button-primary button-sm" type="submit">Terima Barter</button>
                        </form>
                        <form class="inline-form" action="{{ route('barter-offers.reject', $offer) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="button button-danger button-sm" type="submit">Tolak</button>
                        </form>
                    @endif

                    @if ($proposerWa)
                        <a class="button button-whatsapp button-sm" href="{{ $proposerWa }}" target="_blank" rel="noopener noreferrer">
                            WhatsApp Penawar
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <p class="empty-state">Belum ada tawaran barter yang masuk ke barang Anda.</p>
        @endforelse
    </section>

    <section class="panel activity-section" aria-labelledby="outgoing-offers-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">TAWARAN KELUAR</p>
                <h2 id="outgoing-offers-title">Penawaran yang Saya Ajukan ({{ $outgoingOffers->count() }})</h2>
            </div>
        </div>

        @forelse ($outgoingOffers as $offer)
            @php
                $ownerWa = $offer->program?->user?->whatsappUrl(
                    'Halo ' . ($offer->program?->user?->name ?? '') . ', saya penawar "' . $offer->offered_item_name . '" untuk "' . ($offer->program?->nama ?? '') . '" di Barterin.'
                );
                $statusLabel = match ($offer->status) {
                    'accepted' => 'Diterima',
                    'rejected' => 'Ditolak',
                    default => 'Menunggu',
                };
            @endphp

            <div class="offer-card">
                <div class="offer-card-top">
                    <div>
                        <p class="offer-proposer">
                            Menawar barang <a href="{{ route('programs.show', $offer->program) }}"><strong>{{ $offer->program?->nama }}</strong></a>
                            milik <strong>{{ $offer->program?->user?->name ?? 'Anggota' }}</strong>
                        </p>
                        <h3>Barang Anda: {{ $offer->offered_item_name }}</h3>
                    </div>
                    <span class="status-pill offer-status-{{ $offer->status }}">{{ $statusLabel }}</span>
                </div>

                @if ($offer->message)
                    <p class="offer-message">{{ $offer->message }}</p>
                @endif

                <div class="offer-actions">
                    <a class="button button-secondary button-sm" href="{{ route('programs.show', $offer->program) }}">Lihat Barang</a>
                    @if ($offer->status === 'accepted' && $ownerWa)
                        <a class="button button-whatsapp button-sm" href="{{ $ownerWa }}" target="_blank" rel="noopener noreferrer">
                            WhatsApp Pemilik
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <p class="empty-state">Anda belum mengajukan penawaran barter ke barang lain. Jelajahi <a href="{{ route('programs.index') }}">Katalog</a> untuk mulai menawar.</p>
        @endforelse
    </section>

    <section class="panel activity-section" aria-labelledby="my-items-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">KATALOG SAYA</p>
                <h2 id="my-items-title">Barang Saya ({{ $myPrograms->count() }})</h2>
            </div>
        </div>

        <div class="program-grid">
            @forelse ($myPrograms as $program)
                @php
                    $hasImage = $program->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($program->image);
                    $imageUrl = $hasImage ? asset('storage/' . $program->image) : asset('images/default-program.svg');
                @endphp

                <article class="program-card">
                    <img class="program-image" src="{{ $imageUrl }}" alt="Foto barang {{ $program->nama }}" width="640" height="360" loading="lazy" decoding="async">
                    <div class="program-body">
                        <div class="detail-meta-row">
                            <span class="status-pill {{ $program->isTraded() ? 'status-pill-traded' : 'status-pill-open' }}">
                                {{ $program->isTraded() ? 'Sudah Ditukar' : 'Tersedia' }}
                            </span>
                            @if ($program->pending_offers_count > 0)
                                <span class="badge-count">{{ $program->pending_offers_count }} tawaran baru</span>
                            @endif
                        </div>
                        <h3>{{ $program->nama }}</h3>
                        <p>{{ $program->deskripsi }}</p>
                        <div class="program-actions">
                            <a class="button button-primary button-detail" href="{{ route('programs.show', $program) }}">Lihat detail</a>
                            <a class="button button-secondary" href="{{ route('programs.edit', $program) }}">Edit</a>
                            <form class="inline-form" action="{{ route('programs.destroy', $program) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="button button-danger" type="submit" onclick="return confirm('Yakin ingin menghapus barang {{ $program->nama }}?')">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <p class="empty-state">Anda belum memasang barang. Klik <strong>+ Pasang Barang</strong> di atas untuk mulai menawarkan barang.</p>
            @endforelse
        </div>
    </section>
@endsection
