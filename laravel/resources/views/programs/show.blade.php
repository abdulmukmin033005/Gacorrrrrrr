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
    $isOwner = auth()->check() && $program->user_id !== null && auth()->id() === $program->user_id;
    $isTraded = $program->isTraded();
    $ownerWhatsappUrl = $program->user?->whatsappUrl('Halo, saya tertarik barter "' . $program->nama . '" di Barterin.');
    $myOffers = auth()->check()
        ? $program->offers->where('proposer_id', auth()->id())
        : collect();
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

    @if (session('success'))
        <p class="feedback" role="status">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="feedback" data-type="error" role="alert">{{ session('error') }}</p>
    @endif

    <article class="panel detail-card">
        <figure class="detail-figure">
            <img class="detail-image" src="{{ $imageUrl }}" alt="Foto barang {{ $program->nama }}" width="1200" height="675" loading="eager" fetchpriority="high">
        </figure>

        <div class="detail-body">
            <div class="detail-meta-row">
                <p class="eyebrow">Detail Barang</p>
                <span class="status-pill {{ $isTraded ? 'status-pill-traded' : 'status-pill-open' }}">
                    {{ $isTraded ? 'Sudah Ditukar' : 'Tersedia untuk Barter' }}
                </span>
            </div>

            <h1>{{ $program->nama }}</h1>

            @if ($program->user)
                <p class="detail-owner">Ditawarkan oleh <strong>{{ $program->user->name }}</strong></p>
            @endif

            <section class="detail-description" aria-labelledby="program-description-heading">
                <h2 id="program-description-heading">Deskripsi Barang</h2>
                <p>{{ $program->deskripsi }}</p>
            </section>

            <div class="detail-actions">
                @if ($ownerWhatsappUrl && ! $isOwner && ! $isTraded)
                    <a class="button button-whatsapp" href="{{ $ownerWhatsappUrl }}" target="_blank" rel="noopener noreferrer">
                        Hubungi via WhatsApp
                    </a>
                @endif

                @if ($canManage)
                    <form class="inline-form" action="{{ route('programs.status', $program) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="button button-secondary" type="submit">
                            {{ $isTraded ? 'Buka Kembali Barter' : 'Tandai Sudah Ditukar' }}
                        </button>
                    </form>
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

    <section id="penawaran" class="panel offer-section" aria-labelledby="offer-section-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">PERTUKARAN BARANG</p>
                <h2 id="offer-section-title">
                    {{ $canManage ? 'Penawaran Barter Masuk (' . $program->offers->count() . ')' : 'Ajukan Penawaran Barter' }}
                </h2>
            </div>
        </div>

        @if ($canManage)
            @forelse ($program->offers as $offer)
                @php
                    $proposerWa = $offer->proposer?->whatsappUrl(
                        'Halo ' . ($offer->proposer?->name ?? '') . ', saya menanggapi tawaran barter "' . $offer->offered_item_name . '" untuk "' . $program->nama . '" di Barterin.'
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
                            <p class="offer-proposer">Dari <strong>{{ $offer->proposer?->name ?? 'Anggota Barterin' }}</strong></p>
                            <h3>Menawarkan: {{ $offer->offered_item_name }}</h3>
                        </div>
                        <span class="status-pill offer-status-{{ $offer->status }}">{{ $statusLabel }}</span>
                    </div>

                    @if ($offer->offeredProgram)
                        <p class="offer-catalog-ref">
                            Dari katalog: <a href="{{ route('programs.show', $offer->offeredProgram) }}">{{ $offer->offeredProgram->nama }}</a>
                        </p>
                    @endif

                    @if ($offer->message)
                        <p class="offer-message">{{ $offer->message }}</p>
                    @endif

                    <div class="offer-actions">
                        @if ($offer->status === 'pending' && ! $isTraded)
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
                <p class="empty-state">Belum ada penawaran barter yang masuk untuk barang ini.</p>
            @endforelse
        @else
            @if ($isTraded)
                <p class="empty-state">Barang ini sudah ditukar dan tidak lagi menerima penawaran barter.</p>
            @elseif (auth()->check())
                <form class="offer-form" action="{{ route('programs.offers.store', $program) }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        @if ($myOpenPrograms->isNotEmpty())
                            <div class="field field-wide">
                                <label for="offered_program_id">Pilih barang milikmu di katalog (opsional)</label>
                                <select id="offered_program_id" name="offered_program_id" @error('offered_program_id') aria-invalid="true" aria-describedby="offered-program-error" @enderror>
                                    <option value="">-- Atau tulis manual di bawah --</option>
                                    @foreach ($myOpenPrograms as $myProgram)
                                        <option value="{{ $myProgram->id }}" @selected((string) old('offered_program_id') === (string) $myProgram->id)>
                                            {{ $myProgram->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('offered_program_id')
                                    <p id="offered-program-error" class="field-error" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <div class="field field-wide">
                            <label for="offered_item_name">Nama barang yang kamu tawarkan</label>
                            <input id="offered_item_name" name="offered_item_name" type="text" value="{{ old('offered_item_name') }}" maxlength="120" placeholder="Contoh: Sepeda Lipat Polygon atau kosongkan jika sudah memilih dari katalog" @error('offered_item_name') aria-invalid="true" aria-describedby="offered-name-error" @enderror>
                            @error('offered_item_name')
                                <p id="offered-name-error" class="field-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field field-wide">
                            <label for="offer_message">Pesan untuk pemilik (opsional)</label>
                            <textarea id="offer_message" name="message" rows="3" maxlength="1000" placeholder="Tuliskan kondisi barangmu, lokasi COD, atau detail tambahan.">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="field-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="button button-primary" type="submit">Kirim Penawaran Barter</button>
                    </div>
                </form>
            @else
                <div class="offer-guest-box">
                    <p>Ingin menukar barang ini dengan barang milikmu? Masuk ke akun Barterin terlebih dahulu untuk mengajukan penawaran.</p>
                    <div class="form-actions">
                        <a class="button button-primary" href="{{ route('login') }}">Masuk untuk Ajukan Barter</a>
                        <a class="button button-secondary" href="{{ route('users.create') }}">Daftar Anggota</a>
                    </div>
                </div>
            @endif

            @if ($myOffers->isNotEmpty())
                <div class="my-offers-list">
                    <h3>Riwayat Penawaran Anda untuk Barang Ini</h3>
                    @foreach ($myOffers as $offer)
                        @php
                            $statusLabel = match ($offer->status) {
                                'accepted' => 'Diterima',
                                'rejected' => 'Ditolak',
                                default => 'Menunggu Konfirmasi',
                            };
                        @endphp
                        <div class="offer-card">
                            <div class="offer-card-top">
                                <div>
                                    <p class="offer-proposer">Anda menawarkan</p>
                                    <h3>{{ $offer->offered_item_name }}</h3>
                                </div>
                                <span class="status-pill offer-status-{{ $offer->status }}">{{ $statusLabel }}</span>
                            </div>
                            @if ($offer->message)
                                <p class="offer-message">{{ $offer->message }}</p>
                            @endif
                            @if ($offer->status === 'accepted' && $ownerWhatsappUrl)
                                <div class="offer-actions">
                                    <a class="button button-whatsapp button-sm" href="{{ $ownerWhatsappUrl }}" target="_blank" rel="noopener noreferrer">
                                        Lanjut ke WhatsApp Pemilik
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </section>
@endsection
