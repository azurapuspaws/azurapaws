<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
</head>
<body>
    <h1>Daftar Tugas</h1>
<a href="{{ route('tasks.create') }}">Tambah Tugas</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>Prioritas</th>
        <th>Deadline</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach ($tasks as $task)
    <tr>
        <td>{{ $task->title }}</td>
        <td>{{ $task->priority }}</td>
        <td>{{ $task->due_date }}</td>
        <td>{{ $task->is_done ? 'Selesai' : 'Belum' }}</td>

        <td>
            <a href="{{ route('tasks.edit', $task->id) }}">Edit</a>

            @if(!$task->is_done)
            <form action="{{ route('tasks.done', $task->id) }}" method="POST" style="display:inline">
                @csrf
                @method('PUT')
                <button>Tandai Selesai</button>
            </form>
            @endif

            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button>Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>