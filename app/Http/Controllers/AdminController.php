<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();

        if (!$user || !$user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $today     = Carbon::today();
        $yesterday = Carbon::yesterday();

        $totalEmployees   = Employee::count();
        $presentToday     = Attendance::whereDate('date', $today)->whereNotNull('check_in')->count();
        $absentToday      = max(0, $totalEmployees - $presentToday);
        $presentYesterday = Attendance::whereDate('date', $yesterday)->whereNotNull('check_in')->count();

        $pendingTasks    = Task::where('status', 'pending')->count();
        $completedTasks  = Task::where('status', 'completed')->count();
        $inProgressTasks = Task::where('status', 'in_progress')->count();

        $recentCheckins = Attendance::with(['employee.user'])
            ->whereDate('date', $today)
            ->orderByDesc('check_in')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalEmployees',
            'presentToday',
            'absentToday',
            'presentYesterday',
            'pendingTasks',
            'completedTasks',
            'inProgressTasks',
            'recentCheckins'
        ));
    }

    /**
     * Show all employees with today's attendance.
     */
    public function employees()
    {
        $user = Auth::user();

        if (!$user || !$user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $employees = Employee::with([
            'user',
            'todayAttendance',
            'tasks' => fn($q) => $q->orderBy('due_date', 'asc'),
        ])->get();

        return view('admin.employees', compact('employees'));
    }

    /**
     * Show a single employee's details.
     */
    public function showEmployee($id)
    {
        $user = Auth::user();

        if (!$user || !$user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $employee = Employee::with([
            'user',
            'tasks'       => fn($q) => $q->orderBy('due_date', 'asc'),
            'attendances' => fn($q) => $q->orderByDesc('date')->limit(30),
        ])->findOrFail($id);

        return view('admin.employee-details', compact('employee'));
    }

    /**
     * Handle employee check-in (admin-triggered).
     */
    public function checkIn(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);

        Attendance::updateOrCreate(
            ['employee_id' => $validated['employee_id'], 'date' => Carbon::today()],
            ['check_in' => now(), 'status' => 'present']
        );

        return back()->with('success', 'Checked in successfully at ' . now()->format('h:i A'));
    }

    /**
     * Handle employee check-out (admin-triggered).
     */
    public function checkOut(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);

        $attendance = Attendance::where('employee_id', $validated['employee_id'])
            ->whereDate('date', Carbon::today())
            ->firstOrFail();

        $checkIn  = Carbon::parse($attendance->check_in);
        $checkOut = now();

        $attendance->update([
            'check_out'     => $checkOut,
            'working_hours' => round($checkOut->diffInMinutes($checkIn) / 60, 2),
            'status'        => 'present',
        ]);

        return back()->with('success', 'Checked out successfully at ' . $checkOut->format('h:i A'));
    }

    /**
     * Assign a new task to an employee.
     */
    public function storeTask(Request $request)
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
            'due_date'    => $validated['due_date'],
            'status'      => 'pending',
        ]);

        return back()->with('success', 'Task assigned successfully!');
    }

    /**
     * Update task status (admin).
     */
    public function updateTaskStatus(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user || !$user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task = Task::findOrFail($id);
        $task->update([
            'status'       => $validated['status'],
            'completed_at' => $validated['status'] === 'completed' ? now() : null,
        ]);

        return back()->with('success', 'Task status updated successfully');
    }

    /**
     * Store a new employee (creates User + Employee).
     */
    public function storeEmployee(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:6',
            'department' => 'required|string|max:255',
            'position'   => 'required|string|max:255',
            'salary'     => 'required|numeric|min:0',
            'hire_date'  => 'required|date',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_admin' => false,
        ]);

        Employee::create([
            'user_id'    => $user->id,
            'department' => $validated['department'],
            'position'   => $validated['position'],
            'salary'     => $validated['salary'],
            'hire_date'  => $validated['hire_date'],
        ]);

        return back()->with('success', 'Employee created successfully!');
    }

    /**
     * Show tasks page.
     */
    public function tasks()
    {
        $user = Auth::user();
        if (!$user || !$user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $employees = Employee::with('user')->orderBy('id')->get();
        $tasks = Task::with(['employee.user'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 WHEN status = 'in_progress' THEN 1 ELSE 2 END")
            ->orderBy('due_date', 'asc')
            ->latest('updated_at')
            ->get();

        return view('admin.tasks', compact('employees', 'tasks'));
    }

    /**
     * Update employee details.
     */
    public function updateEmployee(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user || !$user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $employee = Employee::findOrFail($id);

        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:users,email,' . $employee->user_id,
            'department' => 'nullable|string|max:255',
            'position'   => 'nullable|string|max:255',
        ]);

        $employee->user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        $employee->update([
            'department' => $request->department,
            'position'   => $request->position,
        ]);

        return redirect()->back()->with('success', 'Employee details updated successfully.');
    }

    /**
     * Delete employee + related user.
     */
    public function destroyEmployee($id)
    {
        $user = Auth::user();
        if (!$user || !$user->is_admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $employee = Employee::findOrFail($id);

        $employee->user()->delete();
        $employee->delete();

        return redirect()->route('admin.employees')->with('success', 'Employee deleted successfully.');
    }

    /**
     * API dashboard (JSON).
     */
    public function apiDashboard(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->is_admin) {
            return response()->json(['error' => 'Unauthorized access'], 401);
        }

        $today     = Carbon::today();
        $yesterday = Carbon::yesterday();

        $totalEmployees   = Employee::count();
        $presentToday     = Attendance::whereDate('date', $today)->whereNotNull('check_in')->count();
        $absentToday      = max(0, $totalEmployees - $presentToday);
        $presentYesterday = Attendance::whereDate('date', $yesterday)->whereNotNull('check_in')->count();

        $pendingTasks    = Task::where('status', 'pending')->count();
        $completedTasks  = Task::where('status', 'completed')->count();
        $inProgressTasks = Task::where('status', 'in_progress')->count();

        $recentCheckins = Attendance::with(['employee.user'])
            ->whereDate('date', $today)
            ->orderByDesc('check_in')
            ->take(5)
            ->get();

        return response()->json([
            'totalEmployees'   => $totalEmployees,
            'presentToday'     => $presentToday,
            'absentToday'      => $absentToday,
            'presentYesterday' => $presentYesterday,
            'pendingTasks'     => $pendingTasks,
            'completedTasks'   => $completedTasks,
            'inProgressTasks'  => $inProgressTasks,
            'recentCheckins'   => $recentCheckins,
        ]);
    }
}
