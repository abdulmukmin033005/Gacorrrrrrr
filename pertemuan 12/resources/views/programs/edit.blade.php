<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Program</title>
</head>
<body>
    <h1>Edit Program</h1>

    <form action="{{ route('programs.update', $program) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="nama">Nama</label>
        <input id="nama" name="nama" value="{{ old('nama', $program->nama) }}" maxlength="100" required>
        @error('nama') <p>{{ $message }}</p> @enderror

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $program->deskripsi) }}</textarea>
        @error('deskripsi') <p>{{ $message }}</p> @enderror

        <label for="image">Gambar Program</label>
        @if ($program->image)
            <p><img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->nama }}" width="180"></p>
        @else
            <p><img src="{{ asset('images/default-program.svg') }}" alt="Gambar default" width="180"></p>
        @endif
        <input id="image" name="image" type="file" accept="image/*">
        @error('image') <p>{{ $message }}</p> @enderror

        <button type="submit">Perbarui</button>
    </form>

    <p><a href="{{ route('programs.index') }}">Kembali</a></p>
</body>
</html>
