<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

/**
 * CONTROLLER - Business logic goes here
 * Controllers handle requests and return responses
 */
class TaskController extends Controller
{

    /**
     * Display all tasks (READ)
     */
    public function index()
    {
        // Get all tasks from database
        $tasks = Task::all();
        return view('tasks.index', ['tasks' => $tasks]);
    }

    /**
     * Show create task form
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store new task in database (CREATE)
     */
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // Create new task in database
        Task::create($validated);

        // Redirect to tasks list
        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    /**
     * Show single task (READ)
     */
    public function show($id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.show', ['task' => $task]);
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.edit', ['task' => $task]);
    }

    /**
     * Update task (UPDATE)
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'completed' => 'nullable|boolean',
        ]);

        // Convert checkbox value to boolean
        $validated['completed'] = $request->has('completed') ? true : false;

        $task = Task::findOrFail($id);
        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    /**
     * Delete task (DELETE)
     */
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }
}
