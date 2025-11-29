<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tugas</title>
</head>
<body>

<div>
    <h3 style="margin-bottom: 10px;">{{ $task->title }}</h3>

    <p><strong>Deadline:</strong> {{ $task->due_date }}</p>
    <p><strong>Prioritas:</strong> {{ ucfirst($task->priority) }}</p>

    @if ($task->description)
        <p><strong>Deskripsi:</strong><br>{{ $task->description }}</p>
    @endif

    <div style="margin-top: 20px;">

        <!-- GANTI LINK EDIT MENJADI TOMBOL POPUP -->
        <button onclick="openEditTaskModal({{ $task->id }})"
        style="display: block; width:100%; margin-bottom: 10px; padding:8px;">
    ✏ Edit Tugas
</button>


        <form action="{{ route('tasks.done', $task->id) }}" method="POST" style="margin-bottom: 10px;">
            @csrf @method('PUT')
            <button style="width:100%; padding:8px;">✔ Tandai Selesai</button>
        </form>

        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
            @csrf @method('DELETE')
            <button style="width:100%; padding:8px; color:red;">🗑 Hapus</button>
        </form>

    </div>
</div>

</body>
</html>
