<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tugas</title>
</head>
<body>
    <h1>Tambah Tugas</h1>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf

    <!-- tanggal otomatis -->
    <input type="hidden" name="date" value="{{ request('date') }}">

    <label>Nama Tugas</label>
    <input type="text" name="title" required style="width:100%; margin-bottom:15px;">

    <button type="submit">Simpan</button>
</form>



</body>
</html>