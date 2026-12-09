<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Program</title>
</head>
<body>
    <h1>Detail Program</h1>

    @if ($program->image)
        <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->nama }}" width="300">
    @else
        <img src="{{ asset('images/default-program.svg') }}" alt="Gambar default" width="300">
    @endif

    <h2>{{ $program->nama }}</h2>
    <p>{{ $program->deskripsi }}</p>

    <p>
        <a href="{{ route('programs.edit', $program) }}">Edit</a>
        <a href="{{ route('programs.index') }}">Kembali</a>
    </p>
</body>
</html>
