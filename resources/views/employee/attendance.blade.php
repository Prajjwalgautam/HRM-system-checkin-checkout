@extends('layouts.app')

@section('title', 'My Attendance')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2>My Attendance Records</h2>

        <!-- Quick actions -->
        <div class="card mb-3">
            <div class="card-body text-center">
                @php
                    $todayAttendance = auth()->user()->employee->todayAttendance;
                    $isCheckedIn = $todayAttendance && $todayAttendance->check_in;
                    $isCheckedOut = $isCheckedIn && $todayAttendance->check_out;
                @endphp

                @if(!$isCheckedIn)
                    <form action="{{ route('employee.attendance.checkIn') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg">
                            Check In
                        </button>
                    </form>
                @elseif(!$isCheckedOut)
                    <form action="{{ route('employee.attendance.checkOut') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-lg">
                            Check Out
                        </button>
                    </form>
                    <p class="mt-2 ">Checked in at: {{ \Carbon\Carbon::parse($todayAttendance->check_in)->format('h:i A') }}</p>
                @else
                    <div class="alert alert-info mb-0">
                        <strong>Today completed.</strong>
                        Checked in: {{ \Carbon\Carbon::parse($todayAttendance->check_in)->format('h:i A') }},
                        Checked out: {{ \Carbon\Carbon::parse($todayAttendance->check_out)->format('h:i A') }},
                        Hours: {{ floor($todayAttendance->working_hours) }}h {{ round(($todayAttendance->working_hours - floor($todayAttendance->working_hours)) * 60) }}m
                    </div>
                @endif
            </div>
        </div>

        <div class="card" style="min-height: 73vh;">
            <div class="card-body">
                <table class="table table-bordered" id="attendanceTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Hours Worked</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attendances as $attendance)
                        <tr>
                            <td>{{ $attendance->date->format('M d, Y') }}</td>
                            <td>{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('h:i A') : '--' }}</td>
                            <td>{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('h:i A') : 'Not checked out' }}</td>
                            <td>
                                @if($attendance->check_out)
                                    @php
                                        $hours = floor($attendance->working_hours);
                                        $minutes = round(($attendance->working_hours - $hours) * 60);
                                    @endphp
                                    {{ $hours }}h {{ $minutes }}m
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    $(function() {
        $('#attendanceTable').DataTable();
    });
    
</script>
@endpush
@endsection
