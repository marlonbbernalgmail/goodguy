@extends('employee.layouts.master')

@section('content')
    <div class="container">
        <h2 class="text-center">Edit Employee</h2>

        <form action="{{ url('/employee/update/' . $employee->id) }}" method="POST">
            @csrf
            <div class="row">
                <!-- First Name -->
                <div class="col-md-6 mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" name="first_name" id="first_name" class="form-control"
                        value="{{ old('first_name', $employee->first_name) }}" required>
                </div>

                <!-- Last Name -->
                <div class="col-md-6 mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" name="last_name" id="last_name" class="form-control"
                        value="{{ old('last_name', $employee->last_name) }}" required>
                </div>
            </div>

            <div class="row">
                <!-- Email -->
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control"
                        value="{{ old('email', $employee->email) }}" required>
                </div>

                <!-- Contact Number -->
                <div class="col-md-6 mb-3">
                    <label for="contact_number" class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" id="contact_number" class="form-control"
                        value="{{ old('contact_number', $employee->contact_number) }}">
                </div>
            </div>

            <div class="row">
                <!-- Address -->
                <div class="col-md-12 mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea name="address" id="address" rows="3" class="form-control">{{ old('address', $employee->address) }}</textarea>
                </div>
            </div>

            <div class="row">
                <!-- Date of Birth -->
                <div class="col-md-6 mb-3">
                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" id="date_of_birth" class="form-control"
                        value="{{ old('date_of_birth', \Carbon\Carbon::parse($employee->date_of_birth)->format('Y-m-d')) }}"
                        required>
                </div>

                <!-- Date Hired -->
                <div class="col-md-6 mb-3">
                    <label for="date_hired" class="form-label">Date Hired</label>
                    <input type="date" name="date_hired" id="date_hired" class="form-control"
                        value="{{ old('date_hired', \Carbon\Carbon::parse($employee->date_hired)->format('Y-m-d')) }}"
                        required>
                </div>
            </div>

            <div class="row">
                <!-- Monthly Salary -->
                <div class="col-md-6 mb-3">
                    <label for="monthly_salary" class="form-label">Monthly Salary</label>
                    <input type="number" step="0.01" name="monthly_salary" id="monthly_salary" class="form-control"
                        value="{{ old('monthly_salary', $employee->monthly_salary) }}" required>
                </div>

                <!-- Status -->
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="active" {{ $employee->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $employee->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="terminated" {{ $employee->status == 'terminated' ? 'selected' : '' }}>Terminated
                        </option>
                    </select>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">Update Employee</button>
            </div>
        </form>
    </div>
@endsection
