@extends('layouts.app')

@section('title', 'Profil Saya | Barterin')
@section('meta_description', 'Perbarui nama, nomor WhatsApp/telepon, dan password akun Barterin Anda.')
@section('robots', 'noindex, nofollow')

@section('content')
    <header class="page-header">
        <p class="eyebrow">Akun Saya</p>
        <h1>Profil Saya</h1>
        <p>Perbarui informasi kontak agar anggota lain mudah menghubungi Anda saat barter.</p>
    </header>

    @if (session('success'))
        <p class="feedback" role="status">{{ session('success') }}</p>
    @endif

    <section class="panel form-panel" aria-labelledby="profile-form-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">DATA AKUN</p>
                <h2 id="profile-form-title">Informasi profil</h2>
            </div>
            <span class="{{ $user->isAdmin() ? 'badge-role badge-role-admin' : 'badge-role' }}">
                {{ $user->isAdmin() ? 'Admin' : 'Anggota' }}
            </span>
        </div>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field">
                    <label for="name">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" maxlength="255" required autocomplete="name" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name')
                        <p id="name-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">Email (tidak dapat diubah)</label>
                    <input id="email" type="email" value="{{ $user->email }}" disabled>
                </div>

                <div class="field field-wide">
                    <label for="phone">Nomor telepon / WhatsApp</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" minlength="8" maxlength="20" placeholder="Contoh: 081234567890" required autocomplete="tel" @error('phone') aria-invalid="true" aria-describedby="phone-help phone-error" @else aria-describedby="phone-help" @enderror>
                    <small id="phone-help">Dipakai untuk tombol Hubungi via WhatsApp di halaman detail barang.</small>
                    @error('phone')
                        <p id="phone-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password baru (opsional)</label>
                    <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    @error('password')
                        <p id="password-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Konfirmasi password baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password">
                </div>
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit">Simpan Profil</button>
                <a class="button button-secondary" href="{{ route('activity.index') }}">Lihat Aktivitas Saya</a>
            </div>
        </form>
    </section>
@endsection
