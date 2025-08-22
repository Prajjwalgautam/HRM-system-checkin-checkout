@extends('layouts.app')

@section('title', 'Tasks Management')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h2 class="fw-bold mb-0">Tasks</h2>
        <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#assignTaskModal">
            New Task
        </button>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-3" style="min-height: 78vh;">
    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold">All Tasks</h5>
        <select id="statusFilter" class="form-select form-select-sm w-auto rounded-pill shadow-sm text-dark">
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="in_progress">In Progress</option>
            <option value="completed">Completed</option>
        </select>
    </div>
    <div class="card-body">
    <div class="table-responsive">
    <table class="table table-hover align-middle" id="tasksTable">
        <thead class="table-light">
            <tr>
                <th>Employee</th>
                <th>Title</th>
                <th>Description</th>
                <th>Due Date</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($task->employee->user->name) }}&background=random" 
                                 alt="{{ $task->employee->user->name }}" 
                                 class="rounded-circle me-2 shadow-sm" width="36" height="36">
                            <span class="fw-semibold">{{ $task->employee->user->name }}</span>
                        </div>
                    </td>
                    <td class="fw-medium">{{ $task->title }}</td>
                    <td style="max-width:420px" class="text-muted">{{ $task->description }}</td>
                    <td>
                        @if($task->due_date)
                            <span class="{{ \Carbon\Carbon::parse($task->due_date)->isPast() ? 'text-danger fw-semibold' : 'fw-medium' }}">
                                {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                            </span>
                        @else
                            <span class="text-muted">--</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $statusClass = [
                                'pending' => 'badge bg-warning-subtle text-warning fw-semibold',
                                'in_progress' => 'badge bg-info-subtle text-info fw-semibold',
                                'completed' => 'badge bg-success-subtle text-success fw-semibold'
                            ][$task->status];
                        @endphp
                        <span class="{{ $statusClass }}">
                            {{ str_replace('_', ' ', $task->status) }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-sm btn-outline-primary rounded-circle shadow-sm btn-edit-task"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editTaskModal"
                                    data-task-id="{{ $task->id }}"
                                    data-employee-id="{{ $task->employee_id }}"
                                    data-title="{{ $task->title }}"
                                    data-description="{{ $task->description }}"
                                    data-due-date="{{ $task->due_date ? $task->due_date->format('Y-m-d') : '' }}"
                                    data-status="{{ $task->status }}">
                                ✏️
                            </button>
                            <button class="btn btn-sm btn-outline-danger rounded-circle shadow-sm btn-delete-task" 
                                    data-task-id="{{ $task->id }}">
                                ❌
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

<!-- Assign Task Modal -->
<div class="modal fade" id="assignTaskModal" tabindex="-1" aria-labelledby="assignTaskLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('admin.tasks.store') }}" method="POST">
        @csrf
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-dark" id="assignTaskLabel">Create & Assign Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">Assign To</label>
                    <select name="employee_id" class="form-select rounded-3 shadow-sm text-dark" required>
                        <option value="" hidden>Select employee...</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->user->name }} ({{ $emp->position }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">Title</label>
                    <input type="text" name="title" class="form-control rounded-3 shadow-sm" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">Description</label>
                    <textarea name="description" rows="4" class="form-control rounded-3 shadow-sm" required></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">Due Date (optional)</label>
                    <input type="date" name="due_date" class="form-control rounded-3 shadow-sm">
                </div>
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary rounded-pill px-4 shadow-sm" type="submit">Assign Task</button>
            </div>
        </div>
    </form>
  </div>
</div>
<!-- Edit Task Modal -->
<div class="modal fade" id="editTaskModal" tabindex="-1" aria-labelledby="editTaskLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form id="editTaskForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-dark" id="editTaskLabel">Edit Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-dark">Assign To</label>
                    <select name="employee_id" id="edit-employee-id" class="form-select rounded-3 shadow-sm text-dark" required>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->user->name }} ({{ $emp->position }})</option>
                        @endforeach
                    </select>
                </div>


                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">Title</label>
                    <input type="text" name="title" id="edit-title" class="form-control rounded-3 shadow-sm" required>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">Description</label>
                    <textarea name="description" id="edit-description" rows="4" class="form-control rounded-3 shadow-sm" required></textarea>
                </div>

          
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary rounded-pill shadow-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary rounded-pill shadow-sm">Save</button>
            </div>
        </div>
    </form>
  </div>
</div>
<!-- Delete Task Modal -->
<div class="modal fade" id="deleteTaskModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-body text-center p-5">
        <div class="mb-4 text-center">
          <div style="width:80px;height:80px;border:3px solid red;border-radius:50%;display:grid;place-items:center;box-shadow:0 0 20px rgba(255,0,0,0.5);font-size:36px;color:red;margin:0 auto;">✖</div>
        </div>
        <h5 class="mb-4 text-danger">Confirm Delete Task?</h5>
        <div class="d-flex justify-content-center gap-3">
          <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal" style="min-width:120px;">Cancel</button>
          <form id="deleteTaskForm" method="POST">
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
     $('#employeesTable').DataTable({
    ordering: false
});
        
        $('#statusFilter').change(function(){
            table.column(4).search($(this).val()).draw();
        });
    });
    document.addEventListener('DOMContentLoaded', function () {
    // EDIT: open and populate the Edit Task modal
    document.querySelectorAll('.btn-edit-task').forEach(function(btn) {
        btn.addEventListener('click', function () {
            const id          = this.dataset.taskId;
            const title       = this.dataset.title || '';
            const description = this.dataset.description || '';
            const dueDate     = this.dataset.dueDate || '';
            const status      = this.dataset.status || 'pending';
            const employeeId  = this.dataset.employeeId || '';

            // set form action
            const form = document.getElementById('editTaskForm');
            form.action = "{{ url('/admin/tasks') }}/" + id;

            // fill fields
            document.getElementById('edit-title').value       = title;
            document.getElementById('edit-description').value = description;
            document.getElementById('edit-due-date').value    = dueDate;
            document.getElementById('edit-status').value      = status;
            document.getElementById('edit-employee-id').value = employeeId;

            // show modal
            new bootstrap.Modal(document.getElementById('editTaskModal')).show();
        });
    });

    // DELETE: open confirm delete and set form action
    document.querySelectorAll('.btn-delete-task').forEach(function(btn) {
        btn.addEventListener('click', function () {
            const id = this.dataset.taskId;
            const form = document.getElementById('deleteTaskForm');
            form.action = "{{ url('/admin/tasks') }}/" + id;
            new bootstrap.Modal(document.getElementById('deleteTaskModal')).show();
        });
    });
});
</script>
@endpush
