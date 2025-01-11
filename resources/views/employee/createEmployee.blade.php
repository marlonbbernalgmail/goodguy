@extends('employee.layouts.master')

@section('content')
<div class="container">
    <h2 class="text-center">Add New Employee</h2>

    <form action="{{url('/employee/store')}}" method="POST">
        @csrf
        <div class="row">
            <!-- First Name -->
            <div class="col-md-6 mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" name="first_name" id="first_name" class="form-control" required>
            </div>

            <!-- Last Name -->
            <div class="col-md-6 mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" name="last_name" id="last_name" class="form-control" required>
            </div>
        </div>

        <div class="row">
            <!-- Email -->
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>

            <!-- Contact Number -->
            <div class="col-md-6 mb-3">
                <label for="contact_number" class="form-label">Contact Number</label>
                <input type="text" name="contact_number" id="contact_number" class="form-control">
            </div>
        </div>

        <div class="row">
            <!-- Address -->
            <div class="col-md-12 mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea name="address" id="address" rows="3" class="form-control"></textarea>
            </div>
        </div>

        <div class="row">
            <!-- Date of Birth -->
            <div class="col-md-6 mb-3">
                <label for="date_of_birth" class="form-label">Date of Birth</label>
                <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" required>
            </div>

            <!-- Date Hired -->
            <div class="col-md-6 mb-3">
                <label for="date_hired" class="form-label">Date Hired</label>
                <input type="date" name="date_hired" id="date_hired" class="form-control" required>
            </div>
        </div>

        <div class="row">
            <!-- Monthly Salary -->
            <div class="col-md-6 mb-3">
                <label for="monthly_salary" class="form-label">Monthly Salary</label>
                <input type="number" step="0.01" name="monthly_salary" id="monthly_salary" class="form-control" required>
            </div>

            <!-- SSS Rate -->
            <div class="col-md-6 mb-3">
                <label for="sss_rate" class="form-label">SSS Rate (%)</label>
                <input type="number" step="0.01" name="sss_rate" id="sss_rate" class="form-control">
            </div>
        </div>

        <div class="row">
            <!-- PhilHealth Rate -->
            <div class="col-md-6 mb-3">
                <label for="philhealth_rate" class="form-label">PhilHealth Rate (%)</label>
                <input type="number" step="0.01" name="philhealth_rate" id="philhealth_rate" class="form-control">
            </div>

            <!-- Pag-IBIG Rate -->
            <div class="col-md-6 mb-3">
                <label for="pagibig_rate" class="form-label">Pag-IBIG Rate (%)</label>
                <input type="number" step="0.01" name="pagibig_rate" id="pagibig_rate" class="form-control">
            </div>
        </div>

        <div class="row">
            <!-- Cash Advance Balance -->
            <div class="col-md-6 mb-3">
                <label for="cash_advance_balance" class="form-label">Cash Advance Balance</label>
                <input type="number" step="0.01" name="cash_advance_balance" id="cash_advance_balance" class="form-control">
            </div>

            <!-- Status -->
            <div class="col-md-6 mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="terminated">Terminated</option>
                </select>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="text-center">
            <button type="submit" class="btn btn-primary">Save Employee</button>
        </div>
    </form>
</div>
@endsection
