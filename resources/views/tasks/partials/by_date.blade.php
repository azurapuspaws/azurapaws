<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Task List</h3>

@forelse ($tasks as $task)
    @php
    if ($task->is_done){
        $priorityLabel = 'Selesai';
    } else {
        $priorityLabel = ucfirst($task->priority);
    }
    @endphp
    <div 
        onclick="openTaskDetailPanel({{ $task->id }})"
        style="
            padding:12px;
            border-bottom:1px solid #ddd;
            margin-bottom:10px;
            cursor:pointer;
            display:flex;
            justify-content:space-between;
            align-items:center;
        "
    >
        <div>
            <strong 
                style="
                    {{ $task->is_done ? 'text-decoration: line-through; color: gray;' : '' }}
                "
            >
                {{ $task->title }}
            </strong><br>

            <small style="color:#555;">Priority: {{ $priorityLabel }}</small>
        </div>

        @if($task->is_done)
            <span style="font-size:20px; color:green;">✔</span>
        @endif
    </div>
@empty
    <p>Tidak ada tugas.</p>
@endforelse

</body>
</html>
