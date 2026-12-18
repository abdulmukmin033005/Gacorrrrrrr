@extends('layouts.app')

@section('title', 'Kelola Anggota | Admin Barterin')
@section('meta_description', 'Panel admin untuk mengelola daftar anggota komunitas Barterin.')
@section('robots', 'noindex, nofollow')

@section('content')
    <header class="page-header page-header-split">
        <div>
            <p class="eyebrow">Panel Admin</p>
            <h1>Kelola Anggota</h1>
            <p>Halaman khusus admin untuk melihat, mengubah peran, dan mengelola akun anggota Barterin.</p>
        </div>
        <a class="button button-primary" href="{{ route('users.create') }}">+ Tambah Anggota</a>
    </header>

    @if (session('success'))
        <p class="feedback" role="status">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="feedback" data-type="error" role="alert">{{ session('error') }}</p>
    @endif

    <section class="panel" aria-labelledby="users-table-title">
        <div class="section-heading">
            <div>
                <p class="eyebrow">DATA ANGGOTA</p>
                <h2 id="users-table-title">Anggota terdaftar ({{ $users->count() }})</h2>
            </div>
        </div>

        @if ($users->isEmpty())
            <p class="empty-state">Belum ada anggota terdaftar. Tambahkan anggota pertama melalui tombol di atas.</p>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Email</th>
                            <th scope="col">No. Telepon</th>
                            <th scope="col">Peran</th>
                            <th scope="col">Barang</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?: '-' }}</td>
                                <td>
                                    <span class="{{ $user->isAdmin() ? 'badge-role badge-role-admin' : 'badge-role' }}">
                                        {{ $user->isAdmin() ? 'Admin' : 'Anggota' }}
                                    </span>
                                </td>
                                <td><span class="badge-count">{{ $user->items_count + $user->programs_count }} barang</span></td>
                                <td>
                                    <div class="table-actions">
                                        <a class="button button-secondary button-sm" href="{{ route('users.edit', $user) }}">Edit</a>
                                        @if (auth()->id() !== $user->id)
                                            <form class="inline-form" action="{{ route('users.destroy', $user) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="button button-danger button-sm" type="submit" onclick="return confirm('Yakin ingin menghapus anggota {{ $user->name }}?')">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
