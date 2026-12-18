@extends('layouts.app')

@php
    $isAdmin = (bool) auth()->user()?->isAdmin();
@endphp

@section('title', ($isAdmin ? 'Tambah Anggota | Admin Barterin' : 'Gabung Barterin | Daftar Anggota'))
@section('meta_description', 'Daftarkan akun anggota baru untuk bergabung dan bertukar barang di komunitas Barterin.')
@section('robots', 'noindex, nofollow')

@section('content')
    <header class="page-header">
        <p class="eyebrow">{{ $isAdmin ? 'Panel Admin' : 'Komunitas Barterin' }}</p>
        <h1>{{ $isAdmin ? 'Tambah Anggota' : 'Gabung Barterin' }}</h1>
        <p>Buat akun anggota baru untuk mulai menawarkan barang dan terhubung dengan komunitas.</p>
    </header>

    <section class="panel form-panel" aria-labelledby="user-form-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">DATA ANGGOTA</p>
                <h2 id="user-form-title">Informasi akun</h2>
            </div>
        </div>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="name">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="255" placeholder="Contoh: Budi Santoso" required autocomplete="name" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name')
                        <p id="name-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" placeholder="nama@email.com" required autocomplete="email" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')
                        <p id="email-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="phone">Nomor telepon</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" minlength="8" maxlength="20" placeholder="Contoh: 081234567890" required autocomplete="tel" @error('phone') aria-invalid="true" aria-describedby="phone-help phone-error" @else aria-describedby="phone-help" @enderror>
                    <small id="phone-help">Nomor aktif atau WhatsApp untuk koordinasi barter.</small>
                    @error('phone')
                        <p id="phone-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" minlength="8" required autocomplete="new-password" @error('password') aria-invalid="true" aria-describedby="password-help password-error" @else aria-describedby="password-help" @enderror>
                    <small id="password-help">Minimal 8 karakter.</small>
                    @error('password')
                        <p id="password-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                @if ($isAdmin)
                    <div class="field field-wide">
                        <label for="role">Peran akun</label>
                        <select id="role" name="role" @error('role') aria-invalid="true" aria-describedby="role-error" @enderror>
                            <option value="member" @selected(old('role', 'member') === 'member')>Anggota</option>
                            <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                        </select>
                        @error('role')
                            <p id="role-error" class="field-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                @endif
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit">{{ $isAdmin ? 'Simpan Anggota' : 'Daftar Sekarang' }}</button>
                @if ($isAdmin)
                    <a class="button button-secondary" href="{{ route('users.index') }}">Kembali ke Kelola Anggota</a>
                @else
                    <a class="button button-secondary" href="{{ route('login') }}">Sudah Punya Akun? Masuk</a>
                @endif
            </div>
        </form>
    </section>
@endsection
