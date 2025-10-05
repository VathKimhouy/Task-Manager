<?php

namespace App\Http\Controllers;

use App\Models\Task;  

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all(); // get all tasks
        return view('tasks.index', compact('tasks'));
    }

    // Add a new task
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required',
            'hours' => 'nullable|numeric|min:0',
        ]);

        Task::create($request->all());

        return redirect('/')->with('success', 'Task added successfully!');
    }

    public function edit($id)
    {
        $tasks = Task::all();
        $task = Task::findOrFail($id);
        return view('tasks.index', compact('tasks', 'task')); // include task for edit form
    }

    // Update task status or content
    public function update(Request $request, Task $task)
    {
        $task->update($request->all());
        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');

    }

    // Delete a task
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->back();
    }
}
