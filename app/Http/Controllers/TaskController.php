<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Employee;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Store a new task (used by Admin Assign Task form).
     * Expected inputs: employee_id, title, description, due_date (optional)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'due_date'    => 'nullable|date',
        ]);

        Task::create([
            'employee_id' => $validated['employee_id'],
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'due_date'    => $validated['due_date'] ?? null,
            'status'      => 'pending',
        ]);

        return back()->with('success', 'Task assigned successfully.');
    }

    /**
     * Update a task status (used by employees to update their task).
     * Accepts 'status' in request with values pending|in_progress|completed.
     */
    public function updateStatus(Request $request, Task $task)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task->update([
            'status' => $validated['status'],
            'completed_at' => $validated['status'] === 'completed' ? now() : null,
        ]);

        return back()->with('success', 'Task status updated.');
    }
    public function update(Request $request, Task $task)
    {
        // Admin-driven edit of a task
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],


        ]);

        // Update fields individually to avoid mass-assign surprises
        $task->employee_id = $validated['employee_id'];
        $task->title       = $validated['title'];
        $task->description = $validated['description'];
        $task->due_date    = $validated['due_date'] ?? $task->due_date;
        $wasCompleted      = $task->status === 'completed';

        $task->status = $validated['status'];
        // Maintain completed_at coherently
        if ($task->status === 'completed' && !$wasCompleted) {
            $task->completed_at = now();
        }
        if ($task->status !== 'completed') {
            $task->completed_at = null;
        }

        $task->save();

        return back()->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return back()->with('success', 'Task deleted successfully.');
    }
}
