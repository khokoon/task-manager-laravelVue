<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TaskController extends Controller
{
    // Display a listing of the resource.
    public function index(Request $request)
    {
        $tasks  = Task::latest()->get();
        return response()->json($tasks); // Return tasks as JSON response
       
    }

    // Store a newly created resource in storage.
     
    public function store(Request $request)
    {
            // Validate incoming data
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:pending,in_progress,completed',
        ]);

        // Create the task
        $task = Task::create([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status'      => $validated['status'] ?? 'pending',
        ]);
            // Return a JSON response with the new task and a 201 Created status
        return response()->json([
            'message' => 'Task created successfully!',
            'task' => $task,
        ], 201);

    }   


    public function update(Request $request, $id){
        $task = Task::findOrFail($id);

        // Validate incoming data
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:pending,in_progress,completed',
        ]);

        // Update the task
        $task->update([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? $task->description,
            'status'      => $validated['status'] ?? $task->status,
        ]);

        // Redirect back with success
        return response()->json([
            'message' => 'Task updated successfully!',
            'task' => $task,
        ]);
    }


    public function destroy($id){
        $task = Task::findOrFail($id);
        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully!',
        ]);
    }

   // Display the specified resource.
    public function show($id){
        $task = Task::findOrFail($id);
        return response()->json($task);
    }



    // Toggle the status of a task between 'completed' and 'pending'.
    public function toggleStatus($id){
        $task = Task::findOrFail($id);
        $task->status = $task->status === 'completed' ? 'pending' : 'completed';
        $task->save();

        return response()->json([
            'message' => 'Task status toggled successfully!',
            'task' => $task,
        ]);
    }

}