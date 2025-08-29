<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Admin assigns a new task.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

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
     * Employee updates own task status (pending|in_progress|completed).
     */
    public function updateStatus(Request $request, Task $task)
    {
        $user = Auth::user();

        if (!$user || !$user->employee) {
            return redirect()->route('login')->with('error', 'Employee profile not found.');
        }

        if ($user->is_admin) {
            return redirect()->route('admin.dashboard')->with('error', 'Admins cannot update task status this way.');
        }

        if ($task->employee_id !== $user->employee->id) {
            return redirect()->route('employee.dashboard')->with('error', 'You are not authorized to update this task.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task->status       = $validated['status'];
        $task->completed_at = $validated['status'] === 'completed' ? now() : null;
        $task->save();

        return back()->with('success', 'Task status updated.');
    }

    /**
     * Admin updates task (including status).
     */
    public function update(Request $request, Task $task)
    {
        $user = Auth::user();

        if (!$user || !$user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'due_date'    => 'nullable|date',
            'status'      => 'required|in:pending,in_progress,completed',
        ]);

        $task->employee_id = $validated['employee_id'];
        $task->title       = $validated['title'];
        $task->description = $validated['description'];
        $task->due_date    = $validated['due_date'] ?? $task->due_date;

        $wasCompleted = $task->status === 'completed';
        $task->status = $validated['status'];

        if ($task->status === 'completed' && !$wasCompleted) {
            $task->completed_at = now();
        } elseif ($task->status !== 'completed') {
            $task->completed_at = null;
        }

        $task->save();

        return back()->with('success', 'Task updated successfully.');
    }

    /**
     * Admin deletes task.
     */
    public function destroy(Task $task)
    {
        $user = Auth::user();

        if (!$user || !$user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $task->delete();

        return back()->with('success', 'Task deleted successfully.');
    }
}
