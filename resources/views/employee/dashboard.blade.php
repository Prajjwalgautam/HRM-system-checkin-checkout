@extends('layouts.app')

@section('title', 'Employee Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h2>Dashboard</h2>
        <span class="badge bg-primary">{{ now()->format('l, F j, Y') }}</span>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Employee Info -->
    <div class="col-md-4">
        <div class="card border-start border-primary border-4 h-100 shadow-sm">
            <div class="card-body">
                <h5>Your Information</h5>
                <p><strong>Position:</strong> {{ $employee->position }}</p>
                <p><strong>Department:</strong> {{ $employee->department }}</p>
                <p><strong>Hire Date:</strong> {{ $employee->hire_date->format('M d, Y') }}</p>
            </div>
        </div>
    </div>

    <!-- Tasks Summary -->
    <div class="col-md-4">
        <div class="card border-start border-warning border-4 h-100 shadow-sm">
            <div class="card-body">
                <h5>Tasks Summary</h5>
                @php
                    $pending = $employee->tasks->where('status', 'pending')->count();
                    $progress = $employee->tasks->where('status', 'in_progress')->count();
                    $done = $employee->tasks->where('status', 'completed')->count();
                    $total = $employee->tasks->count();
                @endphp
                <div>Pending: {{ $pending }}</div>
                <div>In Progress: {{ $progress }}</div>
                <div>Completed: {{ $done }}</div>
                <div class="text-center mt-3">
                    <a href="{{ route('employee.tasks') }}" class="btn btn-sm btn-primary rounded-pill">View All Tasks</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pending Tasks -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                @forelse($tasks as $task)
                    <div class="border rounded-3 p-3 mb-3 shadow-sm">
                        <h5>{{ $task->title }}</h5>
                        <p>{{ $task->description }}</p>
                        <small>
                            @if($task->due_date)
                                Due: {{ $task->due_date->format('M d, Y') }} ({{ $task->due_date->diffForHumans() }})
                            @else
                                <em>No due date</em>
                            @endif
                        </small>
                        <form action="{{ route('employee.tasks.updateStatus', $task->id) }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" name="status" value="pending" class="btn btn-secondary btn-sm" @if($task->status === 'pending') disabled @endif>Pending</button>
                            <button type="submit" name="status" value="in_progress" class="btn btn-info btn-sm" @if($task->status === 'in_progress') disabled @endif>In Progress</button>
                            <button type="submit" name="status" value="completed" class="btn btn-success btn-sm" @if($task->status === 'completed') disabled @endif>Complete</button>
                        </form>
                    </div>
                @empty
                    <p class="text-center">No pending tasks. You're all caught up!</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
