<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Program PresidentKu</title>
</head>
<body>
    <h1>Program PresidentKu</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <p><a href="{{ route('programs.create') }}">Tambah Program</a></p>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>No.</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($programs as $program)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if ($program->image)
                            <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->nama }}" width="120">
                        @else
                            <img src="{{ asset('images/default-program.svg') }}" alt="Gambar default" width="120">
                        @endif
                    </td>
                    <td>{{ $program->nama }}</td>
                    <td>{{ $program->deskripsi }}</td>
                    <td>
                        <a href="{{ route('programs.show', $program) }}">Detail</a>
                        <a href="{{ route('programs.edit', $program) }}">Edit</a>
                        <form action="{{ route('programs.destroy', $program) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus program ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada program.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
