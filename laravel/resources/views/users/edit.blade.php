@extends('layouts.app')

@section('title', 'Edit ' . $user->name . ' | Admin Barterin')
@section('meta_description', 'Perbarui informasi akun anggota ' . $user->name . ' di Barterin.')
@section('robots', 'noindex, nofollow')

@section('content')
    <header class="page-header">
        <p class="eyebrow">Panel Admin</p>
        <h1>Edit Anggota</h1>
        <p>Perbarui data akun untuk <strong>{{ $user->name }}</strong>. Kosongkan password jika tidak ingin menggantinya.</p>
    </header>

    <section class="panel form-panel" aria-labelledby="user-edit-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">DATA ANGGOTA</p>
                <h2 id="user-edit-title">Informasi akun</h2>
            </div>
        </div>

        <form action="{{ route('users.update', $user) }}" method="POST">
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
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" maxlength="255" required autocomplete="email" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')
                        <p id="email-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="phone">Nomor telepon</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" minlength="8" maxlength="20" placeholder="Contoh: 081234567890" required autocomplete="tel" @error('phone') aria-invalid="true" aria-describedby="phone-help phone-error" @else aria-describedby="phone-help" @enderror>
                    <small id="phone-help">Nomor aktif atau WhatsApp untuk koordinasi barter.</small>
                    @error('phone')
                        <p id="phone-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="role">Peran akun</label>
                    <select id="role" name="role" @error('role') aria-invalid="true" aria-describedby="role-error" @enderror>
                        <option value="member" @selected(old('role', $user->role) === 'member')>Anggota</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                    </select>
                    @error('role')
                        <p id="role-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field field-wide">
                    <label for="password">Password baru</label>
                    <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" @error('password') aria-invalid="true" aria-describedby="password-help password-error" @else aria-describedby="password-help" @enderror>
                    <small id="password-help">Opsional. Kosongkan jika tidak ingin mengubah password (minimal 8 karakter jika diisi).</small>
                    @error('password')
                        <p id="password-error" class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit">Simpan Perubahan</button>
                <a class="button button-secondary" href="{{ route('users.index') }}">Kembali ke Kelola Anggota</a>
            </div>
        </form>
    </section>
@endsection
