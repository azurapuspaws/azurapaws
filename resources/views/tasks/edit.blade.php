<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>
<body>
    <h1>Edit Tugas</h1>

<form action="{{ route('tasks.update', $task->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Tugas:</label>
    <input type="text" name="title" value="{{ $task->title }}">


    <label>Deadline:</label>
    <input type="date" name="due_date" value="{{ $task->due_date }}">

    <button type="submit">Update</button>
</form>

</body>
</html>