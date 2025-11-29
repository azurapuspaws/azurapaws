<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    //showing all tasks
    public function index()
    {
        $tasks = Task::orderBy('created_at', 'desc')->get();
        return view('tasks.index', compact('tasks'));
    }

    //add form
    public function create(Request $request)
    {
        $date = $request->date;
        return view('tasks.create', compact('date'));
    }

    //store
  public function store(Request $request)
{
    $request->validate([
        'title' => 'required|min:3',
        'due_date' => 'required|date',
    ]);

    $task = Task::create([
        'title' => $request->title,
        'due_date' => $request->due_date,
        'priority' => $request->priority,
        'category_id' => $request->category_id,
        'is_done' => false,
    ]);

    // redirect ke kalender dengan panel terbuka di tanggal yang sama
    return redirect('/calendar?date=' . $request->due_date)
           ->with('open_date', $request->due_date)
           ->with('success', 'Tugas berhasil ditambahkan!');
}




    //edot cekidot edit mkstnyh
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.edit', compact('task'));
    }

    //apdet
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|min:3',
            'due_date' => 'nullable|date',
        ]);

        $task = Task::findOrFail($id);
        $task->title = $request->title;
        $task->due_date = $request->due_date;
        $task->save();

        return redirect('/calendar')
        ->with('open_date', $request->due_date);
    }

    //done marking
    public function markDone($id)
    {
        $task = Task::findOrFail($id);
        $task->is_done = true;
        $task->save();

        return back();
    }

    //dilet
    public function destroy($id)
    {
        Task::findOrFail($id)->delete();
        return redirect()->route('tasks.index');
    }

    public function calendar(Request $request)
{
    // Ambil bulan & tahun dari query, default bulan ini
    $month = $request->query('month', now()->month);
    $year  = $request->query('year', now()->year);

    // Carbon instance untuk bulan yang dipilih
    $current = \Carbon\Carbon::create($year, $month, 1);

    // Nama bulan
    $monthName = $current->translatedFormat('F');

    // Hari dalam bulan & awal minggu
    $daysInMonth = $current->daysInMonth;
    $startDay = $current->dayOfWeek;

    // Upcoming tasks
    $upcomingTasks = Task::whereIn('priority', ['genting','segera'])
        ->where('is_done', false)
        ->orderBy('due_date')
        ->limit(10)
        ->get();

    // Task grouped by date
    $tasksByDate = Task::all()->groupBy(function ($task) {
        return \Carbon\Carbon::parse($task->due_date)->format('Y-m-d');
    });

     $taskStatusByDate = [];
    foreach($tasksByDate as $date => $tasks) {
        $status = 'aman'; // default hijau
        foreach($tasks as $task) {
            if($task->is_done) continue;
            if($task->priority == 'genting') { 
                $status = 'genting'; // merah
                break;
            } elseif($task->priority == 'segera' && $status != 'genting') {
                $status = 'segera'; // kuning
            }
        }
        $taskStatusByDate[$date] = $status;
    }
    
    $categories = Category::all();
    return view('tasks.calendar', compact(
        'upcomingTasks',
        'tasksByDate',
        'taskStatusByDate',
        'month',
        'year',
        'monthName',
        'daysInMonth',
        'startDay',
        'categories'
    ));
}





    public function tasksByDate($date)
    {
        $tasks = Task::whereDate('due_date', $date)->get();
        return view('tasks.partials.by_date', compact('tasks','date'));
    }

    public function taskDetailPanel($id)
{
    $task = Task::findOrFail($id);

    if (request()->has('ajax')) {
        return response()->json($task);
    }

    return view('tasks.partials.task_detail_panel', compact('task'));
}


    

}
