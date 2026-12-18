@extends('layouts.app')

@section('title', 'Barterin - Tukar Barang dengan Mudah')
@section('meta_description', 'Temukan barang yang kamu butuhkan, tawarkan barang milikmu, dan lakukan pertukaran dengan mudah melalui Barterin.')
@section('canonical', url('/'))

@section('content')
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
                        <strong>{{ $items->first()?->nama ?? 'Barang pertamamu' }}</strong>
                        <small>{{ $items->isNotEmpty() ? 'Penawaran terbaru' : 'Mulai perjalanan barter' }}</small>
                    </span>
                    <span class="status-dot" aria-hidden="true"></span>
                </div>
                <div class="showcase-card">
                    <div class="showcase-art" aria-hidden="true">↔</div>
                    <p class="showcase-category">BARTERIN</p>
                    <h2>{{ $items->first()?->nama ?? 'Tukar barang, temukan peluang' }}</h2>
                    <p>{{ $items->first()?->barang_dicari ?? 'Barang yang tak terpakai bisa jadi yang orang lain cari.' }}</p>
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

    <section id="barang" class="market-section" aria-labelledby="items-title">
        <div class="market-section-heading">
            <div>
                <p class="eyebrow">Jelajahi Barang</p>
                <h2 id="items-title">Temukan barang yang kamu cari</h2>
                <p>Penawaran terbaru dari komunitas Barterin.</p>
            </div>
            <a class="text-link" href="{{ route('programs.index') }}">Lihat program <span aria-hidden="true">→</span></a>
        </div>

        <div class="item-grid">
            @forelse ($items as $item)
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
            @empty
                <p class="empty-state">Belum ada barang yang ditawarkan. Jadilah anggota pertama yang memulai barter!</p>
            @endforelse
        </div>
    </section>

    <section id="cara-kerja" class="how-it-works" aria-labelledby="how-title">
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
    </section>
@endsection
