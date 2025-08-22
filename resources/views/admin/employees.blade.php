@extends('layouts.app')

@section('title', 'Employees Management')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0">Employees</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                Add Employee
            </button>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0" style="min-height: 78vh;">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Employee List</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="employeesTable">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th>Attendance</th>
                        <th>Working Hours</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $employee)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($employee->user->name) }}&background=random" 
                                     alt="{{ $employee->user->name }}" 
                                     class="rounded-circle me-2" width="32" height="32">
                                <span>{{ $employee->user->name }}</span>
                            </div>
                        </td>
                        <td>{{ $employee->user->email }}</td>
                        <td>{{ $employee->position }}</td>
                        <td>{{ $employee->department }}</td>
                        <td>
                            @if($employee->todayAttendance && $employee->todayAttendance->check_in)
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    {{ \Carbon\Carbon::parse($employee->todayAttendance->check_in)->format('h:i A') }}
                                </span>
                                @if($employee->todayAttendance->check_out)
                                    <span class="badge bg-info bg-opacity-10 text-info ms-1">
                                        {{ \Carbon\Carbon::parse($employee->todayAttendance->check_out)->format('h:i A') }}
                                    </span>
                                @endif
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger">Absent</span>
                            @endif
                        </td>
                        <td>
                            @if($employee->todayAttendance && $employee->todayAttendance->working_hours)
                                @php
                                    $hours = floor($employee->todayAttendance->working_hours);
                                    $minutes = round(($employee->todayAttendance->working_hours - $hours) * 60);
                                @endphp
                                <span class="badge bg-primary bg-opacity-10 text-primary">
                                    {{ $hours }}h {{ $minutes }}m
                                </span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">-</span>
                            @endif
                        </td>
                        <td>
                            @if($employee->todayAttendance && $employee->todayAttendance->check_in)
                                @if($employee->todayAttendance->check_out)
                                    <span class="badge bg-success bg-opacity-10 text-success">Completed</span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning">Working</span>
                                @endif
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger">Absent</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-primary rounded-circle shadow-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#assignTaskModal"
                                        data-employee-id="{{ $employee->id }}"
                                        data-employee-name="{{ $employee->user->name }}">
                                    +
                                </button>
                                <a href="{{ route('admin.employee.show', $employee->id ) }}" 
                                   class="btn btn-sm btn-outline-info rounded-circle shadow-sm">
                                    👁️
                                </a>
                                <!-- Delete Button -->
                                <button class="btn btn-sm btn-outline-danger rounded-circle shadow-sm btn-delete-employee" 
                                        data-employee-id="{{ $employee->id }}">
                                    ✕
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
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
        <div class="modal-content rounded-3 shadow">
            <div class="modal-header">
                <h5 class="modal-title text-dark ">Assign Task to <span id="assign-employee-name"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label text-dark ">Title</label>
                    <input type="text" name="title" class="form-control rounded-pill shadow-sm" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-dark ">Description</label>
                    <textarea name="description" class="form-control shadow-sm" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label text-dark ">Due Date</label>
                    <input type="date" name="due_date" class="form-control rounded-pill shadow-sm">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary rounded-pill shadow-sm" type="button" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary rounded-pill shadow-sm" type="submit">Assign Task</button>
            </div>
        </div>
    </form>
  </div>
</div>

<!-- Reusable Delete Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center p-5">
                <div class="mb-4 text-center">
                    <div style="width:80px;height:80px;border:3px solid red;border-radius:50%;display:grid;place-items:center;box-shadow:0 0 20px rgba(255,0,0,0.5);font-size:36px;color:red;margin:0 auto;">✕</div>
                </div>
                <h5 class="mb-4 text-danger ">Confirm Delete User?</h5>
                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal" style="min-width:120px;">Cancel</button>
                    <form id="deleteEmployeeForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-lg" style="min-width:120px;">Confirm</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(function() {
    // Initialize DataTable
    // var table = $('#employeesTable').DataTable({
    //     responsive: true
    // });
$('#employeesTable').DataTable({
    ordering: false
});

    // Fill Assign Task Modal with data
    var modal = document.getElementById('assignTaskModal');
    modal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var id = button.getAttribute('data-employee-id');
        var name = button.getAttribute('data-employee-name');
        modal.querySelector('#assign-employee-id').value = id;
        modal.querySelector('#assign-employee-name').textContent = name;
    });

    // Delete Employee Modal (single reusable)
    document.querySelectorAll('.btn-delete-employee').forEach(button => {
        button.addEventListener('click', function() {
            let employeeId = this.dataset.employeeId;
            let form = document.getElementById('deleteEmployeeForm');
            form.action = '/admin/employees/' + employeeId; 
            new bootstrap.Modal(document.getElementById('deleteUserModal')).show();
        });
    });
});
</script>
@endpush