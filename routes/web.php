<?php

use App\Http\Controllers\CategoryController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;


// Ubah ini:
Route::get('/', [TaskController::class, 'calendar'])->name('tasks.index');
Route::get('/calendar', [TaskController::class, 'calendar'])->name('tasks.calendar');

Route::get('/create', [TaskController::class, 'create'])->name('tasks.create');
Route::post('/store', [TaskController::class, 'store'])->name('tasks.store');

Route::get('/edit/{id}', [TaskController::class, 'edit'])->name('tasks.edit');
Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');

Route::put('/done/{id}', [TaskController::class, 'markDone'])->name('tasks.done');

Route::delete('/delete/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');

Route::get('/calendar', [TaskController::class, 'calendar'])->name('tasks.calendar');

Route::get('/tasks-by-date/{date}', [TaskController::class, 'tasksByDate'])
->name('tasks.by_date');

Route::get('/task-panel/{id}', [TaskController::class, 'taskDetailPanel']);

Route::resource('categories', CategoryController::class);

Route::get('/categories/{id}/detail', [CategoryController::class, 'detail']);
