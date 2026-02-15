<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/**
 * ROUTES - Define all URL endpoints here
 * This is like the "map" of your web app
 */

// Homepage route - shows a welcome page
Route::get('/', function () {
    return view('welcome');
});

// Task routes - CRUD operations
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');           // Show all tasks
Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');  // Show create form
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');          // Save new task
Route::get('/tasks/{id}', [TaskController::class, 'show'])->name('tasks.show');        // Show single task
Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');   // Show edit form
Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');    // Update task
Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy'); // Delete task
