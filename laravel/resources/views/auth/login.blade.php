@extends('layouts.app')

@section('title', 'Masuk | Barterin')
@section('meta_description', 'Masuk ke akun Barterin untuk mengelola penawaran barang atau administrasi komunitas.')
@section('robots', 'noindex, nofollow')

@section('content')
    <header class="page-header">
        <p class="eyebrow">Akses Akun</p>
        <h1>Masuk ke Barterin</h1>
        <p>Gunakan email dan password akun anggota atau admin Anda untuk melanjutkan.</p>
    </header>

    <section class="panel form-panel auth-panel" aria-labelledby="login-form-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">AUTENTIKASI</p>
                <h2 id="login-form-title">Masuk akun</h2>
            </div>
        </div>

        <form action="{{ route('login.attempt') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="field field-wide">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus autocomplete="email" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')
                        <p id="email-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field field-wide">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    @error('password')
                        <p id="password-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field field-wide">
                    <label class="checkbox-label" for="remember">
                        <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                        <span>Ingat sesi saya</span>
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit">Masuk</button>
                <a class="button button-secondary" href="{{ route('users.create') }}">Daftar Anggota Baru</a>
            </div>
        </form>
    </section>
@endsection
