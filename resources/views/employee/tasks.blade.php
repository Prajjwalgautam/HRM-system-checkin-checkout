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
                                <form action="{{ route('employee.tasks.updateStatus', $task->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <div class="btn-group btn-group-sm">
                                    <button type="submit" name="status" value="pending" 
        class="btn btn-sm btn-outline-secondary rounded-pill hover-float @if($task->status==='pending') active @endif" 
        style="    height: 41px;
    margin: 2px;">
    Pending
</button>

                                        <button type="submit" name="status" value="in_progress"   style="    height: 41px;
    margin: 2px;" class="btn btn-outline-primary rounded-pill hover-float @if($task->status==='in_progress') active @endif">
                                            InProgress
                                        </button>
                                        <button type="submit" name="status" value="completed"  style="    height: 41px;
    margin: 2px;" class="btn btn-outline-success rounded-pill hover-float @if($task->status==='completed') active @endif">
                                            Completed
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No tasks found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<style>
    /* Rounded input fields */
    .form-control {
        border-radius: 50px;
        padding: 0.5rem 1rem;
    }

    /* Floating hover effect */
    .hover-float {
        transition: all 0.2s ease-in-out;
    }
    .hover-float:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    /* Rounded table badges */
    .badge {
        border-radius: 50px;
        padding: 0.4em 0.8em;
    }
</style>

<script>
    $(function() {
        $('#tasksTable').DataTable();
    });
</script>
@endpush
@endsection
