<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            // Handle the case when the employee record does not exist
            abort(404, 'Employee profile not found.');
        }

        $tasks = $employee->tasks()
            ->where('status', '!=', 'completed')
            ->orderBy('due_date')
            ->get();

        return view('employee.dashboard', compact('employee', 'tasks'));
    }

    public function tasks()
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            abort(404, 'Employee profile not found.');
        }

        $filter = request('filter', 'all');

        $tasksQuery = $employee->tasks()->orderBy('due_date');

        if ($filter !== 'all') {
            $tasksQuery->where('status', $filter);
        }

        $tasks = $tasksQuery->get();

        return view('employee.tasks', compact('employee', 'tasks', 'filter'));
    }
    public function attendance()
    {
        $user = Auth::user();

        if (!$user || !$user->employee) {
            return redirect()->route('login')->with('error', 'Employee profile not found.');
        }

        $employee = $user->employee;
        $attendances = $employee->attendances()->orderByDesc('date')->get();

        return view('employee.attendance', compact('attendances'));
    }
}
