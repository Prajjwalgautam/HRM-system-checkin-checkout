@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <h2 class="mb-0">My Tasks</h2>
            <div class="dropdown">
                <button class="btn btn-outline-secondary rounded-pill shadow-sm hover-float" type="button" data-bs-toggle="dropdown">
                    Filter
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('employee.tasks', ['filter'=>'all']) }}">All</a></li>
                    <li><a class="dropdown-item" href="{{ route('employee.tasks', ['filter'=>'pending']) }}">Pending</a></li>
                    <li><a class="dropdown-item" href="{{ route('employee.tasks', ['filter'=>'in_progress']) }}">In Progress</a></li>
                    <li><a class="dropdown-item" href="{{ route('employee.tasks', ['filter'=>'completed']) }}">Completed</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="card shadow-sm rounded-3">
        <div class="card-body" style="min-height: 80vh;">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tasksTable">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th style="width:160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                        <tr>
                            <td>{{ $task->title }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($task->description, 60) }}</td>
                            <td>
                                @if($task->due_date)
                                    {{ $task->due_date->format('M d, Y') }}<br>
                                    <small class="text-muted">{{ $task->due_date->diffForHumans() }}</small>
                                @else
                                    <span class="text-muted">No due date</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge @if($task->status==='pending') bg-secondary @elseif($task->status==='in_progress') bg-primary @else bg-success @endif">
                                    {{ ucfirst(str_replace('_',' ',$task->status)) }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('employee.tasks.updateStatus', $task) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <button name="status" value="in_progress" type="submit"
                                        class="btn btn-sm btn-outline-primary rounded-pill hover-shadow"
                                        @if($task->status === 'in_progress' || $task->status === 'completed') disabled @endif>
                                        Start
                                    </button>

                                    <button name="status" value="completed" type="submit"
                                        class="btn btn-sm btn-success rounded-pill hover-shadow"
                                        @if($task->status === 'completed') disabled @endif>
                                        Complete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                No tasks found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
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
