<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    /**
     * Show the employee dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        if (!$user || !$user->employee || $user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $employee = $user->employee;
        $tasks = $employee->tasks()
            ->where('status', '!=', 'completed')
            ->orderBy('due_date')
            ->get();

        return view('employee.dashboard', compact('employee', 'tasks'));
    }

    /**
     * Show the employee's tasks.
     */
    public function tasks()
    {
        $user = Auth::user();
        if (!$user || !$user->employee || $user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $employee = $user->employee;
        $filter = request('filter', 'all');

        $tasksQuery = $employee->tasks()->orderBy('due_date');
        if ($filter !== 'all') {
            $tasksQuery->where('status', $filter);
        }

        $tasks = $tasksQuery->get();
        return view('employee.tasks', compact('employee', 'tasks', 'filter'));
    }

    /**
     * Update task status (employee).
     */
    public function updateTaskStatus(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user || !$user->employee || $user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $task = $user->employee->tasks()->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task->update([
            'status'       => $validated['status'],
            'completed_at' => $validated['status'] === 'completed' ? now() : null,
        ]);

        return back()->with('success', 'Task status updated.');
    }

    /**
     * Show attendance records.
     */
    public function attendance()
    {
        $user = Auth::user();
        if (!$user || !$user->employee || $user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $employee = $user->employee;
        $attendances = $employee->attendances()->orderByDesc('date')->get();

        return view('employee.attendance', compact('attendances'));
    }
}
