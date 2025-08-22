@extends('layouts.app')

@section('title', 'Employee Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0">Dashboard</h2>
            <span class="badge bg-primary">
                {{ \Carbon\Carbon::now()->format('l, F j, Y') }}
            </span>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <!-- Employee Info -->
    <div class="col-md-4">
        <div class="card border-start border-primary border-4 h-100 shadow-sm rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Your Information</h5>
                </div>
                <div class="employee-info">
                    <div class="d-flex align-items-center mb-2">
                        <span><strong>Position:</strong> {{ $employee->position }}</span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <span><strong>Department:</strong> {{ $employee->department }}</span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <span><strong>Hire Date:</strong> {{ $employee->hire_date->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- <!-- Today's Attendance -->
    <div class="col-md-4">
        <div class="card border-start border-info border-4 h-100 shadow-sm rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Today's Attendance</h5>
                </div>
                
                @php
                    $todayAttendance = $employee->todayAttendance;
                    $isIn  = $todayAttendance && $todayAttendance->check_in;
                    $isOut = $isIn && $todayAttendance->check_out;
                @endphp

                @if(!$isIn)
                    <form action="{{ route('employee.attendance.checkIn') }}" method="POST" class="text-center my-auto py-3">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg rounded-pill shadow-sm hover-shadow">
                            Check In
                        </button>
                        <p class="mt-3 mb-0">You haven't checked in today</p>
                    </form>
                @elseif(!$isOut)
                    <div class="text-center my-auto py-3">
                        <div class="mb-3">
                            <span class="badge bg-info bg-opacity-10 text-info">
                                {{ \Carbon\Carbon::parse($todayAttendance->check_in)->format('h:i A') }}
                            </span>
                        </div>
                        <form action="{{ route('employee.attendance.checkOut') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-lg rounded-pill shadow-sm hover-shadow">
                                Check Out
                            </button>
                        </form>
                    </div>
                @else
                    <div class="alert alert-success my-auto rounded-3">
                        <div class="d-flex justify-content-between mb-2">
                            <strong>Today Completed</strong>


                        </div>
                        <div class="d-flex justify-content-between">
                            <span>
                                {{ \Carbon\Carbon::parse($todayAttendance->check_in)->format('h:i A') }}
                            </span>
                            <span>
                                {{ \Carbon\Carbon::parse($todayAttendance->check_out)->format('h:i A') }}
                            </span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div> --}}

    <!-- Tasks Summary -->
    <div class="col-md-4">
        <div class="card border-start border-warning border-4 h-100 shadow-sm rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Tasks Summary</h5>
                </div>
                
                @php
                    $pending = $employee->tasks->where('status', 'pending')->count();
                    $progress = $employee->tasks->where('status', 'in_progress')->count();
                    $done = $employee->tasks->where('status', 'completed')->count();
                    $total = $employee->tasks->count();
                @endphp

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Pending</span>
                        <span class="fw-bold">{{ $pending }}</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 6px;">
                        <div class="progress-bar bg-secondary rounded-pill" style="width: {{ $total ? ($pending/$total*100) : 0 }}%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>In Progress</span>
                        <span class="fw-bold">{{ $progress }}</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 6px;">
                        <div class="progress-bar bg-info rounded-pill" style="width: {{ $total ? ($progress/$total*100) : 0 }}%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Completed</span>
                        <span class="fw-bold">{{ $done }}</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 6px;">
                        <div class="progress-bar bg-success rounded-pill" style="width: {{ $total ? ($done/$total*100) : 0 }}%"></div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <a href="{{ route('employee.tasks') }}" class="btn btn-sm bg-primary rounded-pill shadow-sm hover-shadow" style="    background: #4da6ff;
    color: white;">
                        View All Tasks
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pending Tasks -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm rounded-3">
         
            <div class="card-body">
                @forelse($tasks as $task)
                    <div class="border rounded-3 p-3 mb-3 shadow-sm">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="mb-1">{{ $task->title }}</h5>
                                <p class="mb-2">{{ $task->description }}</p>
                                <small>
                                    @if($task->due_date)
                                        Due: {{ $task->due_date->format('M d, Y') }} ({{ $task->due_date->diffForHumans() }})
                                    @else
                                        <em>No due date</em>
                                    @endif
                                </small>
                            </div>
                            <span class="badge rounded-pill 
                                @if($task->status === 'pending') bg-secondary bg-opacity-10 text-secondary
                                @elseif($task->status === 'in_progress') bg-info bg-opacity-10 text-info
                                @else bg-success bg-opacity-10 text-success @endif">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </div>
                        <form action="{{ route('employee.tasks.updateStatus', $task->id) }}" method="POST" class="mt-3">
                            @csrf
                          <div class="btn-group btn-group-sm w-100" role="group">
    <button type="submit" name="status" value="pending"
        class="btn btn-outline-secondary rounded-pill"
        style="margin-right: 8px; transition: all 0.3s; box-shadow: 0 2px 6px rgba(0,0,0,0.15);     background: grey;
    color: white;"
        onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 18px rgba(0,0,0,0.25)';"
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 6px rgba(0,0,0,0.15)';"
        @if($task->status === 'pending') disabled @endif
    >
        Pending
    </button>

    <button type="submit" name="status" value="in_progress"
        class="btn btn-outline-primary bg-primary rounded-pill"
        style="margin-right: 8px; transition: all 0.3s; box-shadow: 0 2px 6px rgba(0,0,0,0.15);     background: #66b3ff;
    color: white;"
        onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 18px rgba(0,0,0,0.25)';"
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 6px rgba(0,0,0,0.15)';"
        @if($task->status === 'in_progress') disabled @endif
    >
        In Progress
    </button>

    <button type="submit" name="status" value="completed"
        class="btn btn-outline-success rounded-pill"
        style="transition: all 0.3s; box-shadow: 0 2px 6px rgba(0,0,0,0.15);     background: #28a745;
    color: white;"
        onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 18px rgba(0,0,0,0.25)';"
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 6px rgba(0,0,0,0.15)';"
        @if($task->status === 'completed') disabled @endif
    >
        Complete
    </button>
</div>

                        </form>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <p class="mb-0">No pending tasks. You're all caught up!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-3px);
        box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.15);
        transition: all 0.2s ease-in-out;
    }
</style>
@endsection
