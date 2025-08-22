@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0">Dashboard</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                Add Employee
            </button>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-start border-primary border-4 h-100">
            <div class="card-body" >
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Total Employees</h6>
                        <h3 class="mb-0">{{ $totalEmployees }}</h3>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="">Present Today</span>
                        <span class="fw-bold text-success">{{ $presentToday }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="">Absent Today</span>
                        <span class="fw-bold text-danger">{{ $absentToday }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-start border-warning border-4 h-100">
            <div class="card-body" >
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class=" mb-1">Tasks Overview</h6>
                        <h3 class="mb-0">{{ $pendingTasks + $inProgressTasks + $completedTasks }}</h3>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="">Pending</span>
                        <span class="fw-bold text-warning">{{ $pendingTasks }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="">In Progress</span>
                        <span class="fw-bold text-info">{{ $inProgressTasks }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="">Completed</span>
                        <span class="fw-bold text-success">{{ $completedTasks }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Check-ins -->
<div class="row">
    <div class="col-12">
        <div class="card" style="min-height: 50vh;">
       
            <div class="card-body" >
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Employee</th>
                                <th>Position</th>
                                <th>Check-in Time</th>
                                <th>Check-out Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentCheckins as $attendance)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($attendance->employee->user->name) }}&background=random" 
                                                 alt="{{ $attendance->employee->user->name }}" 
                                                 class="rounded-circle me-2" width="32" height="32">
                                            <span>{{ $attendance->employee->user->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $attendance->employee->position }}</td>
                                    <td>{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('h:i A') : '-' }}</td>
                                    <td>
                                        @if($attendance->check_out)
                                            {{ \Carbon\Carbon::parse($attendance->check_out)->format('h:i A') }}
                                        @else
                                            <span class="badge bg-light text-warning">Not checked out</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($attendance->check_out)
                                            <span class="badge bg-success bg-opacity-10 text-success">Completed</span>
                                        @else
                                            <span class="badge bg-warning bg-opacity-10 text-warning">Working</span>
                                        @endif
                                    </td>
                                    <td>
                                      <button 
                                          class="btn btn-primary btn-round" 
                                          data-bs-toggle="modal"
                                          data-bs-target="#assignTaskModal"
                                          data-employee-id="{{ $attendance->employee->id }}"
                                          data-employee-name="{{ $attendance->employee->user->name }}">
                                          Assign Task
                                      </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 ">
                                        <p class="mb-0">No check-ins yet today</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="{{ route('admin.employee.store') }}" method="POST">
        @csrf
        <div class="modal-content" >
            <div class="modal-header">
                <h5 class="modal-title text-muted" id="addEmployeeLabel">Add New Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label  text-muted">Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label  text-muted">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label  text-muted">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label  text-muted">Department</label>
                    <input type="text" name="department" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label  text-muted">Salary</label>
                    <input type="text" name="salary" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label  text-muted">Position</label>
                    <input type="text" name="position" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label  text-muted">Hire Date</label>
                    <input type="date" name="hire_date" class="form-control" value="{{ now()->toDateString() }}" required>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary" type="submit">Save Employee</button>
            </div>
        </div>
    </form>
  </div>
</div>

<!-- Assign Task Modal -->
<div class="modal fade" id="assignTaskModal" tabindex="-1" aria-labelledby="assignTaskLabel" aria-hidden="true">
  <div class="modal-dialog">
 <form action="{{ route('admin.tasks.store') }}" method="POST">
    @csrf
    <input type="hidden" name="employee_id" id="assign-employee-id">
    <div class="modal-content" style="background: white; color: black;">
        <div class="modal-header border-0">
            <h5 class="modal-title">Assign Task to <span id="assign-employee-name"></span></h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
            <!-- Floating input for Title -->
            <div class="form-floating mb-3">
                <input type="text" name="title" class="form-control" id="task-title" placeholder="Title" required>
                <label for="task-title">Title</label>
            </div>

            <!-- Floating textarea for Description -->
            <div class="form-floating mb-3">
                <textarea name="description" class="form-control" id="task-description" placeholder="Description" style="height: 100px;" required></textarea>
                <label for="task-description">Description</label>
            </div>

            <!-- Floating input for Due Date -->
            <div class="form-floating mb-3">
                <input type="date" name="due_date" class="form-control" id="task-due-date" placeholder="Due Date">
                <label for="task-due-date">Due Date</label>
            </div>
        </div>

        <div class="modal-footer border-0 mt-3">
            <button type="button" class="btn btn-secondary btn-round" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-success btn-round">Assign Task</button>
        </div>
    </div>
</form>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('assignTaskModal');
    modal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var id = button.getAttribute('data-employee-id');
        var name = button.getAttribute('data-employee-name');
        modal.querySelector('#assign-employee-id').value = id;
        modal.querySelector('#assign-employee-name').textContent = name;
    });
});
</script>
@endpush
