@extends('layouts.app')

@section('title', 'Barterin - Tukar Barang dengan Mudah')
@section('meta_description', 'Temukan barang yang kamu butuhkan, tawarkan barang milikmu, dan lakukan pertukaran dengan mudah melalui Barterin.')
@section('canonical', url('/'))

@section('content')
    @php
        $catalogPrograms = $programs ?? collect();

        $deckCards = $catalogPrograms->map(function ($program) {
            $hasImage = $program->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($program->image);

            return [
                'id' => 'program-' . $program->id,
                'title' => $program->nama,
                'subtitle' => $program->deskripsi,
                'status' => $program->isTraded() ? 'SUDAH DITUKAR' : 'TERSEDIA UNTUK BARTER',
                'image' => $hasImage ? asset('storage/' . $program->image) : asset('images/default-program.svg'),
                'url' => route('programs.show', $program),
            ];
        })->values();

        foreach ($items as $item) {
            $deckCards->push([
                'id' => 'item-' . $item->id,
                'title' => $item->nama,
                'subtitle' => 'Dicari: ' . $item->barang_dicari,
                'status' => $item->status === 'traded' ? 'SUDAH DITUKAR' : 'TERSEDIA UNTUK BARTER',
                'image' => asset('images/default-program.svg'),
                'url' => '#barang',
            ]);
        }

        $featuredProgram = $catalogPrograms->first();
        $featuredItem = $items->firstWhere('status', 'open') ?? $items->first();
        $useFeaturedProgram = $featuredProgram && (! $featuredItem || $featuredProgram->created_at >= $featuredItem->created_at);

        $featuredTitle = $useFeaturedProgram
            ? $featuredProgram->nama
            : ($featuredItem?->nama ?? 'Tukar barang, temukan peluang');
        $featuredSubtitle = $useFeaturedProgram
            ? \Illuminate\Support\Str::limit($featuredProgram->deskripsi, 70)
            : ($featuredItem ? 'Dicari: ' . $featuredItem->barang_dicari : 'Barang yang tak terpakai bisa jadi yang orang lain cari.');
        $featuredNoteTitle = $useFeaturedProgram
            ? $featuredProgram->nama
            : ($featuredItem?->nama ?? 'Barang pertamamu');
        $hasLatest = $useFeaturedProgram || $featuredItem !== null;

        $featuredImageUrl = null;
        if ($useFeaturedProgram) {
            $hasFeaturedImage = $featuredProgram->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($featuredProgram->image);
            $featuredImageUrl = $hasFeaturedImage
                ? asset('storage/' . $featuredProgram->image)
                : asset('images/default-program.svg');
        }
    @endphp

    @if (session('success'))
        <div class="home-flash-wrap">
            <p class="feedback" role="status">{{ session('success') }}</p>
        </div>
    @endif

    <section class="market-hero" aria-labelledby="hero-title">
        <div class="market-hero-inner">
            <div class="market-hero-copy">
                <p class="eyebrow">Cara baru untuk bertukar barang</p>
                <h1 id="hero-title">Barangmu punya nilai. <span>Tukarkan dengan yang kamu mau.</span></h1>
                <p class="hero-lead">Temukan barang yang kamu butuhkan, tawarkan barang yang kamu miliki, dan lakukan pertukaran dengan mudah, aman, dan nyaman.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#barang">Jelajahi Barang <span aria-hidden="true">→</span></a>
                    <a class="button button-secondary" href="{{ route('users.create') }}">Gabung Barterin</a>
                </div>
                <p class="market-proof"><strong>{{ number_format($itemCount, 0, ',', '.') }}</strong> barang telah ditawarkan</p>
            </div>

            <div class="market-hero-art" aria-label="Ringkasan penawaran terbaru">
                <div class="floating-note floating-note-top">
                    <span class="floating-icon" aria-hidden="true">📦</span>
                    <span>
                        <strong id="heroNoteTitle">{{ $featuredNoteTitle }}</strong>
                        <small>{{ $hasLatest ? 'Penawaran terbaru' : 'Mulai perjalanan barter' }}</small>
                    </span>
                    <span class="status-dot" aria-hidden="true"></span>
                </div>
                <div id="heroShowcaseCard" class="showcase-card" data-hero-items='@json($deckCards)'>
                    @if ($featuredImageUrl)
                        <div class="showcase-art showcase-art-photo">
                            <img id="heroShowcaseImage" src="{{ $featuredImageUrl }}" alt="Foto barang {{ $featuredTitle }}" width="640" height="360" loading="eager">
                        </div>
                    @else
                        <div class="showcase-art" aria-hidden="true">↔</div>
                    @endif
                    <div class="showcase-meta-row">
                        <p class="showcase-category">BARTERIN</p>
                        @if ($deckCards->count() > 1)
                            <div class="hero-switch-controls" aria-label="Ganti sorotan barang">
                                <button id="heroPrevBtn" class="hero-switch-btn" type="button" aria-label="Barang sebelumnya">←</button>
                                <span id="heroCounter" class="hero-switch-counter">1/{{ $deckCards->count() }}</span>
                                <button id="heroNextBtn" class="hero-switch-btn" type="button" aria-label="Barang berikutnya">→</button>
                            </div>
                        @endif
                    </div>
                    <h2 id="heroShowcaseTitle">{{ $featuredTitle }}</h2>
                    <p id="heroShowcaseSubtitle">{{ $featuredSubtitle }}</p>
                </div>
                <div class="floating-note floating-note-bottom">
                    <span class="success-icon" aria-hidden="true">✓</span>
                    <span>
                        <strong>Barter lebih bermakna</strong>
                        <small>Barang bertemu pemilik baru</small>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <section class="market-stats" aria-label="Statistik Barterin">
        <div class="market-stats-inner">
            <div><strong id="total-listings">{{ number_format($itemCount, 0, ',', '.') }}</strong><span>Barang Ditawarkan</span></div>
            <div><strong id="open-listings">{{ number_format($openItemCount, 0, ',', '.') }}</strong><span>Barter Tersedia</span></div>
            <div><strong id="traded-listings">{{ number_format($tradedItemCount, 0, ',', '.') }}</strong><span>Barter Selesai</span></div>
        </div>
    </section>

    @if ($deckCards->isNotEmpty())
        <section class="fan-showcase" aria-labelledby="fan-title">
            <div class="fan-showcase-inner">
                <header class="fan-heading">
                    <h2 id="fan-title">
                        <span class="fan-title-top">BARANG TERBARU</span>
                        <span class="fan-title-bottom">DI BARTERIN</span>
                    </h2>
                </header>

                <div id="fanDeck" class="fan-deck" tabindex="0" aria-roledescription="carousel" aria-label="Galeri geser barang barter">
                    <div class="fan-stage">
                        @foreach ($deckCards as $index => $card)
                            <article class="fan-card" data-fan-index="{{ $index }}">
                                <img class="fan-card-image" src="{{ $card['image'] }}" alt="Foto {{ $card['title'] }}" width="420" height="540" loading="lazy" decoding="async">
                                <div class="fan-card-overlay">
                                    <span class="fan-card-badge">{{ $card['status'] }}</span>
                                    <h3>{{ $card['title'] }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit($card['subtitle'], 68) }}</p>
                                    <a class="fan-card-cta" href="{{ $card['url'] }}">Lihat detail <span aria-hidden="true">→</span></a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="fan-controls">
                        <button id="fanPrev" class="fan-nav-btn" type="button" aria-label="Kartu sebelumnya">←</button>
                        <div class="fan-dots" role="tablist" aria-label="Pilih kartu barang">
                            @foreach ($deckCards as $index => $card)
                                <button class="fan-dot {{ $index === 0 ? 'is-active' : '' }}" type="button" data-fan-dot="{{ $index }}" aria-label="Tampilkan {{ $card['title'] }}"></button>
                            @endforeach
                        </div>
                        <span id="fanCounter" class="fan-counter">01 / {{ str_pad((string) $deckCards->count(), 2, '0', STR_PAD_LEFT) }}</span>
                        <button id="fanNext" class="fan-nav-btn" type="button" aria-label="Kartu berikutnya">→</button>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section id="barang" class="market-section" aria-labelledby="items-title">
        <div class="market-section-heading">
            <div>
                <p class="eyebrow">Jelajahi Barang</p>
                <h2 id="items-title">Temukan barang yang kamu cari</h2>
                <p>Penawaran terbaru dari komunitas Barterin.</p>
            </div>
            <a class="text-link" href="{{ route('programs.index') }}">Lihat katalog <span aria-hidden="true">→</span></a>
        </div>

        <div class="item-grid">
            @foreach ($catalogPrograms as $program)
                @php
                    $hasImage = $program->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($program->image);
                    $imageUrl = $hasImage ? asset('storage/' . $program->image) : asset('images/default-program.svg');
                @endphp
                <article class="item-card">
                    <div class="item-card-art item-card-art-photo">
                        <img class="item-card-image" src="{{ $imageUrl }}" alt="Foto barang {{ $program->nama }}" width="640" height="360" loading="lazy" decoding="async">
                    </div>
                    <div class="item-card-body">
                        <p class="item-card-status">{{ $program->isTraded() ? 'SUDAH DITUKAR' : 'TERSEDIA UNTUK BARTER' }}</p>
                        <h3>{{ $program->nama }}</h3>
                        <p class="item-description">{{ $program->deskripsi }}</p>
                        <div class="item-card-footer">
                            <a class="item-card-link" href="{{ route('programs.show', $program) }}">Lihat detail <span aria-hidden="true">→</span></a>
                        </div>
                    </div>
                </article>
            @endforeach

            @foreach ($items as $item)
                <article class="item-card">
                    <div class="item-card-art" aria-hidden="true">📦</div>
                    <div class="item-card-body">
                        <p class="item-card-status">{{ $item->status === 'traded' ? 'SUDAH DITUKAR' : 'TERSEDIA UNTUK BARTER' }}</p>
                        <h3>{{ $item->nama }}</h3>
                        <p class="item-description">{{ $item->deskripsi }}</p>
                        <div class="item-card-footer">
                            <span>Ingin ditukar</span>
                            <strong>{{ $item->barang_dicari }}</strong>
                        </div>
                        <p class="item-owner">Ditawarkan oleh {{ $item->user?->name ?? 'Anggota Barterin' }}</p>
                    </div>
                </article>
            @endforeach

            @if ($catalogPrograms->isEmpty() && $items->isEmpty())
                <p class="empty-state">Belum ada barang yang ditawarkan. Jadilah anggota pertama yang memulai barter!</p>
            @endif
        </div>
    </section>

    <section id="cara-kerja" class="how-it-works" aria-labelledby="how-title">
        <div class="how-it-works-inner">
            <div class="market-section-heading">
                <div>
                    <p class="eyebrow">Mudah dan sederhana</p>
                    <h2 id="how-title">Cara kerja Barterin</h2>
                </div>
            </div>
            <div class="steps-grid">
                <article class="step-card"><span>01</span><h3>Temukan barang</h3><p>Jelajahi penawaran dan pilih barang yang sesuai kebutuhanmu.</p></article>
                <article class="step-card"><span>02</span><h3>Tawarkan pertukaran</h3><p>Cocokkan barang yang kamu punya dengan yang sedang dicari.</p></article>
                <article class="step-card"><span>03</span><h3>Sepakati barter</h3><p>Hubungi pemilik dan sepakati pertukaran secara langsung.</p></article>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/home-deck.js') }}?v={{ filemtime(public_path('js/home-deck.js')) }}" defer></script>
@endpush
