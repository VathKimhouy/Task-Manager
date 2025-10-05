<?php

use App\Http\Controllers\TaskController;
use App\Models\Task; 
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// Show all tasks (dashboard)
Route::get('/', [TaskController::class, 'index'])->name('tasks.index');

// Add a new task
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');

// Edit
Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');

// Update a task (status or content)
Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');

// Delete a task
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
