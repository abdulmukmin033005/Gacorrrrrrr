<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Program</title>
</head>
<body>
    <h1>Tambah Program</h1>

    <form action="{{ route('programs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="nama">Nama</label>
        <input id="nama" name="nama" value="{{ old('nama') }}" maxlength="100" required>
        @error('nama') <p>{{ $message }}</p> @enderror

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi') }}</textarea>
        @error('deskripsi') <p>{{ $message }}</p> @enderror

        <label for="image">Gambar Program</label>
        <input id="image" name="image" type="file" accept="image/*" required>
        @error('image') <p>{{ $message }}</p> @enderror

        <button type="submit">Simpan</button>
    </form>

    <p><a href="{{ route('programs.index') }}">Kembali</a></p>
</body>
</html>
