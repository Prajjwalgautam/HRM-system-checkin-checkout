@extends('layouts.app')

@section('title', 'Employee Details')

@section('content')
<div class="card shadow-lg rounded-4 p-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Employee Details - {{ $employee->user->name ?? 'N/A' }}</h4>
    </div>
    <div class="card-body">
        <form id="employeeForm" action="{{ route('admin.employee.update', $employee->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ $employee->user->name }}" readonly>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ $employee->user->email }}" readonly>
                </div>
                <div class="col-md-6">
                    <label for="department" class="form-label">Department</label>
                    <input type="text" id="department" name="department" class="form-control" value="{{ $employee->department }}" readonly>
                </div>
                <div class="col-md-6">
                    <label for="position" class="form-label">Position</label>
                    <input type="text" id="position" name="position" class="form-control" value="{{ $employee->position }}" readonly>
                </div>
                <div class="col-md-6">
                    <label for="joined" class="form-label">Joined</label>
                    <input type="text" id="joined" class="form-control" value="{{ $employee->created_at->format('d M Y') }}" readonly>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center mt-3">
        
                <a href="{{ route('admin.employees') }}" class="btn btn-secondary">
                    Back
                </a>

                <!-- Edit and Save Buttons -->
                <div class="d-flex gap-2">
                    <button type="button" id="editBtn" 
                            class="btn text-white" 
                            style="background-color: #37f607ff; min-width: 100px;">
                        Edit
                    </button>

                    <button type="submit" id="saveBtn" 
                            class="btn btn-primary text-white" 
                            style="min-width: 100px;" 
                            disabled>
                        Save
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const editBtn = document.getElementById('editBtn');
    const saveBtn = document.getElementById('saveBtn');
    const form = document.getElementById('employeeForm');
    const inputs = form.querySelectorAll('input');

    editBtn.addEventListener('click', () => {
        inputs.forEach(input => input.removeAttribute('readonly'));
        saveBtn.removeAttribute('disabled');
        editBtn.setAttribute('disabled', true);
    });
</script>
@endsection
