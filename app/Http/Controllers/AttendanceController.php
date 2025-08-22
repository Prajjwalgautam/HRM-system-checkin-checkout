<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function checkIn()
    {
        $user = Auth::user();

        if (!$user || !$user->employee) {
            return back()->with('error', 'Employee profile not found.');
        }

        $employee = $user->employee;

        $existing = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', Carbon::today())
            ->first();

        if ($existing) {
            return back()->with('error', 'Already checked in today at ' . Carbon::parse($existing->check_in)->format('h:i A'));
        }

        Attendance::create([
            'employee_id' => $employee->id,
            'date'        => Carbon::today(),
            'check_in'    => Carbon::now(),
            'status'      => 'present',
        ]);

        return back()->with('success', 'Checked in successfully at ' . Carbon::now()->format('h:i A'));
    }

    public function checkOut()
    {
        $user = Auth::user();

        if (!$user || !$user->employee) {
            return back()->with('error', 'Employee profile not found.');
        }

        $employee = $user->employee;

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', Carbon::today())
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Please check in first!');
        }

        if ($attendance->check_out) {
            return back()->with('error', 'Already checked out at ' . Carbon::parse($attendance->check_out)->format('h:i A'));
        }

        $checkIn  = Carbon::parse($attendance->check_in);
        $checkOut = Carbon::now();

        $attendance->update([
            'check_out'     => $checkOut,
            'working_hours' => round($checkOut->diffInMinutes($checkIn) / 60, 2),
        ]);

        return back()->with('success', 'Checked out successfully at ' . $checkOut->format('h:i A'));
    }
}
