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
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($programs as $program)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $program->nama }}</td>
                    <td>{{ $program->deskripsi }}</td>
                    <td>
                        <a href="{{ route('programs.edit', $program->id) }}">Edit</a>
                        <form action="{{ route('programs.destroy', $program->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada program.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
