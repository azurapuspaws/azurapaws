@extends('layout')

@section('content')

<style>
    body {
        background: #EFECE3;
    }

    /* Panel slide */
    #taskPanel {
        position: fixed;
        top: 0;
        right: -420px;
        width: 400px;
        height: 100vh;
        background: #EFECE3; /* Background baru */
        box-shadow: -3px 0 10px rgba(0,0,0,0.25);
        padding: 20px;
        transition: right 0.3s ease;
        overflow-y: auto;
        z-index: 9999;
        color: #000000;
    }

    /* Modal */
    #addTaskModal .modal-content,
    #editTaskModal .modal-content {
        background: #EFECE3;
        border: 1px solid #8FABD4;
    }

    /* Buttons */
    .btn {
        padding: 7px 12px;
        border-radius: 5px;
        cursor:pointer;
        font-weight: 600;
    }

    .btn-primary {
        background: #4A70A9;
        color: #FFF;
        border: none;
    }

    .btn-primary:hover {
        background: #8FABD4;
    }

    .btn-secondary {
        background: #EFECE3;
        color: #000;
        border: 1px solid #8FABD4;
    }

    .btn-secondary:hover {
        background: #8FABD4;
        color: #fff;
    }

    /* Calendar cell */
    .calendar-cell {
        background: #EFECE3;
        border: 1px solid #8FABD4;
        border-radius: 6px;
        padding: 10px;
        cursor:pointer;
    }

    /* Upcoming tasks block */
    .task-box {
        padding:10px;
        border-bottom:1px solid #4A70A9;
        cursor:pointer;
        display:flex;
        justify-content:space-between;
        background: #8FABD4;
        color: white;
        border-radius:6px;
        margin-bottom:10px;
    }

    .task-box:hover {
        background: #4A70A9;;
        color: white;
    }
</style>


<div style="display:flex; height:100vh; overflow:hidden;">

    <!-- Calendar -->
<!-- Calendar Section -->
<div style="flex:2; padding:20px; border-right:1px solid #ddd; overflow-y:auto;">

    <!-- Header bulan + tombol -->
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
        <a href="/calendar?month={{ $month == 1 ? 12 : $month - 1 }}&year={{ $month == 1 ? $year - 1 : $year }}"
           class="btn btn-secondary">⟵</a>

        <h2>{{ $monthName }} {{ $year }}</h2>

        <a href="/calendar?month={{ $month == 12 ? 1 : $month + 1 }}&year={{ $month == 12 ? $year + 1 : $year }}"
           class="btn btn-secondary">⟶</a>
    </div>
    <div class="calendar-weekdays" 
     style="display:grid; grid-template-columns:repeat(7,1fr); text-align:center; font-weight:bold; margin-bottom:8px;">
    <div style="color:red;">Sun</div>
    <div>Mon</div>
    <div>Tue</div>
    <div>Wed</div>
    <div>Thur</div>
    <div>Fri</div>
    <div>Sat</div>
</div>

    <!-- Grid kalender -->
<div style="display:grid; grid-template-columns:repeat(7, 1fr); gap:5px;">

    @for($i = 0; $i < $startDay; $i++)
        <div></div>
    @endfor

    @for($i = 1; $i <= $daysInMonth; $i++)
        @php
            $date = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($i,2,'0',STR_PAD_LEFT);
            $status = $taskStatusByDate[$date] ?? null;

            $bgColor = '#EFECE3'; // default
            if($status == 'genting') $bgColor = '#F87171'; // merah
            elseif($status == 'segera') $bgColor = '#FACC15'; // kuning
            elseif($status == 'aman') $bgColor = '#34D399'; // hijau
        @endphp
        <div onclick="openPanel('{{ $date }}')" class="calendar-cell" style="height:80px; background: {{ $bgColor }};">
            <strong>{{ $i }}</strong>
        </div>
    @endfor

</div>

</div>


    <!-- Upcoming Tasks -->
    <div style="flex:1; padding:20px; overflow-y:auto;">
        <h2>Upcoming Tasks</h2>

        @forelse($upcomingTasks as $task)
            @php 
    // Priority label
    $priorityLabel = $task->is_done ? 'Selesai' : ucfirst($task->priority);

    // Background color hanya dipakai jika belum selesai
    if (!$task->is_done) {
        $bgColor = '#34D399'; // Low → green
        if ($task->priority == 'genting') $bgColor = '#F87171';
        elseif ($task->priority == 'segera') $bgColor = '#FACC15';
    } else {
        $bgColor = 'transparent'; // Tidak ada warna untuk task selesai
    }
@endphp

            <div onclick="openTaskDetailPanel({{ $task->id }})" class="task-box" style="background: {{ $bgColor }};">

                    <strong>{{ $task->title }}</strong><br>
                    <small>{{ \Carbon\Carbon::parse($task->due_date)->translatedFormat('D, d M Y') }} | {{ $priorityLabel }}</small>
                </div>
                @if($task->is_done)
                    <span style="font-size:20px; color:green;">✔</span>
                @endif
            
        @empty
            <p>Yay! you have no urgent tasks! Check your calendar for your medium priority task.</p>
        @endforelse
</div>

<!-- Floating Category Button -->
<button onclick="openCategoryModal()" 
    style="
        position: fixed;
        bottom: 25px;
        right: 25px;
        background: #3B82F6;
        color:white;
        border:none;
        padding:12px 24px;
        border-radius:25px;
        cursor:pointer;
        font-weight:bold;
        box-shadow:0 4px 10px rgba(0,0,0,0.3);
        z-index:9999;
    ">
    Category
</button>

<!-- Slide Panel -->
<div id="taskPanel">
    <button onclick="closePanel()" style="background:none;border:none;font-size:22px;cursor:pointer;float:right;">✖</button>
    <h2 id="panelDate" style="margin-top:40px;"></h2>
    <div id="panelContent"></div>
</div>

<!-- Add Task Modal -->
<div id="addTaskModal" 
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(0,0,0,0.5); align-items:center; justify-content:center; 
            z-index:99999;">

    <div class="modal-content" style="background:white; padding:30px 25px; border-radius:10px; width:400px; max-width:90%; box-sizing:border-box;">

        <h3>Add Task</h3>
        <form id="addTaskForm" method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <input type="hidden" id="form_date" name="due_date">

            <label>Task:</label>
            <input type="text" name="title" required minlength="3" style="width:100%; padding:10px; margin:5px 0 20px 0; box-sizing:border-box;">

            <label>Category:</label>
            <select name="category_id" required style="width:100%; padding:10px; margin:5px 0 20px 0;">
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" onclick="closeAddTaskModal()" class="btn btn-secondary">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Task Modal -->
<div id="editTaskModal" 
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
            background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:99999;">

    <div class="modal-content" 
         style="background:white; padding:30px 25px; border-radius:10px; width:400px; max-width:90%; box-sizing:border-box;">

        <h3>Edit Task</h3>

        <form id="editTaskForm" method="POST">
            @csrf
            @method('PUT')

            <label>Edit Task Name:</label>
            <input type="text" id="edit_title" name="title" required minlength="3" 
                   style="width:100%; padding:10px; margin:5px 0 20px 0; box-sizing:border-box;">

            <label>Edit Deadline:</label>
            <input type="date" id="edit_due_date" name="due_date" required 
                   style="width:100%; padding:10px; margin:5px 0 20px 0; box-sizing:border-box;">

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button class="btn btn-primary" type="submit">Update</button>
                <button type="button" onclick="closeEditTaskModal()" class="btn btn-secondary">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Category Modal -->
<div id="categoryModal" 
     style="display:none; position:fixed; top:0; left:0; 
            width:100%; height:100%; background:rgba(0,0,0,0.5);
            align-items:center; justify-content:center; z-index:99999;">

    <div style="background:white; padding:25px; border-radius:10px; width:350px;">
        <h3>Categories</h3>

        <div style="max-height:250px; overflow-y:auto; margin-top:10px;">
            @foreach($categories as $cat)
                <div onclick="closeCategoryModal(); openCategoryPanel({{ $cat->id }})"
                     style="padding:10px; border:1px solid #ddd; border-radius:6px; margin-bottom:8px; cursor:pointer;">
                    {{ $cat->name }}
                </div>
            @endforeach
        </div>

        <button onclick="openAddCategoryModal()" class="btn btn-primary" style="margin-top:10px;">Add Category</button>
        <button onclick="closeCategoryModal()" class="btn btn-secondary" style="margin-top:10px;">Close</button>
    </div>
</div>

<!-- Add Category Modal -->
<div id="addCategoryModal"
     style="display:none; position:fixed; top:0; left:0;
            width:100%; height:100%; background:rgba(0,0,0,0.5);
            align-items:center; justify-content:center; z-index:100000;">
            
    <div style="background:white; padding:25px; border-radius:10px; width:350px;">
        <h3>Add Category</h3>

        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            <label>Name:</label>
            <input type="text" name="name" required
                style="width:100%; padding:10px; margin:5px 0 20px 0; box-sizing:border-box;">

            <button type="submit" class="btn btn-primary">Save</button>
            <button type="button" onclick="closeAddCategoryModal()" class="btn btn-secondary">Cancel</button>
        </form>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="editCategoryModal"
     style="display:none; position:fixed; top:0; left:0;
            width:100%; height:100%; background:rgba(0,0,0,0.5);
            align-items:center; justify-content:center; z-index:100000;">

    <div style="background:white; padding:25px; border-radius:10px; width:350px;">
        <h3>Edit Category</h3>

        <form id="editCategoryForm" method="POST">
            @csrf
            @method('PUT')

            <label>Name:</label>
            <input type="text" id="editCatName" name="name" required
                   style="width:100%; padding:10px; margin:5px 0 20px 0; box-sizing:border-box;">
            <button type="submit" class="btn btn-primary">Update</button>
            <button type="button" onclick="closeEditCategoryModal()" class="btn btn-secondary">Cancel</button>
        </form>
    </div>
</div>


<!-- Category Panel -->
<div id="categoryPanel"
     style="
        width:400px;
        height:100vh;
        background: #EFECE3;
        position:fixed;
        top:0;
        right:-420px;
        box-shadow:-3px 0 10px rgba(0,0,0,0.3);
        padding:20px;
        transition:0.3s;
        z-index:999999;">
    
    <button onclick="closeCategoryPanel()" 
        style="float:right; background:none;border:none;font-size:22px;cursor:pointer;">✖</button>

    <h2 id="categoryPanelName" style="margin-top:40px;"></h2>

    <h3>Tasks</h3>
    <div id="categoryPanelTasks"></div>

    <div style="margin-top:20px;">
        <button id="editCategoryBtn" class="btn btn-primary" type="button">Edit Category</button>

        <form id="deleteCategoryForm" method="POST" style="margin-top:10px;">
            @csrf @method('DELETE')
            <button class="btn btn-danger" style="width:100%;">Delete Category</button>
        </form>
    </div>
</div>


<script>
function openPanel(date){
    const d = new Date(date);

    // format nama hari
    const days = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];

    // format nama bulan
    const months = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Agu","Sep","Oct","Nov","Dec"];

    const formatted = `${days[d.getDay()]}, ${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;

    document.getElementById('panelDate').innerText = formatted;

    fetch('/tasks-by-date/' + date)
        .then(res => res.text())
        .then(html => {
            document.getElementById('panelContent').innerHTML =
                `<button onclick="openAddTaskModal('${date}')" class="btn btn-primary" style="margin-bottom:10px;">+ Add Task</button>` + html;
        });

    document.getElementById('taskPanel').style.right = "0";
}


function closePanel(){
    document.getElementById('taskPanel').style.right = "-420px";
}

function openTaskDetailPanel(id){
    fetch('/task-panel/' + id)
        .then(res => res.text())
        .then(html => {
            document.getElementById('panelDate').innerText = "Detail Tugas";
            document.getElementById('panelContent').innerHTML = html;
            document.getElementById('taskPanel').style.right = "0";
        });
}

function openAddTaskModal(date){
    document.getElementById('form_date').value = date;
    document.getElementById('addTaskModal').style.display = 'flex';
}

function closeAddTaskModal(){
    document.getElementById('addTaskModal').style.display = 'none';
}

// buka panel tanggal yg sama setelah reload jika ada session
@if(false)
document.addEventListener("DOMContentLoaded", function(){
    openPanel("{{ session('open_date') }}");
});
@endif

function openEditTaskModal(id) {
    fetch('/task-panel/' + id + '?ajax=1')
        .then(res => res.json())
        .then(task => {
            
            document.getElementById('edit_title').value = task.title;
            document.getElementById('edit_due_date').value = task.due_date;

            // set action form
            const form = document.getElementById('editTaskForm');
            form.action = '/tasks/' + task.id;

            // setelah submit → reload biar upcoming tasks update
            form.onsubmit = function() {
                setTimeout(() => {
                    location.reload();
                }, 300);
            };

            document.getElementById('editTaskModal').style.display = 'flex';
        });
}


function closeEditTaskModal() {
    document.getElementById('editTaskModal').style.display = 'none';
}

function openCategoryModal() {
    document.getElementById('categoryModal').style.display = 'flex';
}
function closeCategoryModal() {
    document.getElementById('categoryModal').style.display = 'none';
}

function openAddCategoryModal() {
    closeCategoryModal();
    document.getElementById('addCategoryModal').style.display = 'flex';
}
function closeAddCategoryModal() {
    document.getElementById('addCategoryModal').style.display = 'none';
}

function openCategoryPanel(id) {
    closeCategoryModal();
    fetch(`/categories/${id}/detail`)
        .then(res => res.json())
        .then(data => {
            
            document.getElementById('categoryPanelName').innerText = data.category.name;

            let html = "";
            data.tasks.forEach(t => {
                
                // Format priority
                let priority = t.priority 
                    ? t.priority.charAt(0).toUpperCase() + t.priority.slice(1) 
                    : '';

                html += `
                    <div style="padding:10px; border-bottom:1px solid #ddd;">
                        <strong>${t.title}</strong><br>
                        <small>Priority: ${priority}</small>
                    </div>
                `;
            });

            document.getElementById('categoryPanelTasks').innerHTML = html;

            document.getElementById('deleteCategoryForm').action = `/categories/${id}`;
            document.getElementById('editCategoryBtn').onclick = function() {
                openEditCategoryModal(id);
            };

            document.getElementById('categoryPanel').style.right = "0";
        });
}

function closeCategoryPanel() {
    document.getElementById('categoryPanel').style.right = "-420px";
}


function openEditCategoryModal(id) {
    closeCategoryPanel();
    fetch(`/categories/${id}/edit`)
        .then(res => res.json())
        .then(cat => {
            // isi form
            document.getElementById('editCatName').value = cat.name;

            // set action form
            document.getElementById('editCategoryForm').action = `/categories/${id}`;

            // tampilkan modal
            document.getElementById('editCategoryModal').style.display = 'flex';
        });
}

function closeEditCategoryModal() {
    document.getElementById('editCategoryModal').style.display = 'none';
}


document.getElementById('editCategoryForm').addEventListener('submit', function(e) {
    e.preventDefault(); 

    const form = e.target;
    const url = form.action;
    const formData = new FormData(form);

    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(() => {
        closeEditCategoryModal();
        closeCategoryPanel();

        setTimeout(() => {
            location.reload();
        }, 300);
    })
    .catch(err => console.error(err));
});

</script>



@endsection
