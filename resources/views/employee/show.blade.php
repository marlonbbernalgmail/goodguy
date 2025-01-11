@extends('employee.layouts.master')

@section('content')
<div class="container">
    <h2 class="text-center">Employee Details</h2>

    <!-- Employee Details Table -->
    <div class="card">
        <div class="card-body">
            <table class="table">
                <tbody>
                    <tr>
                        <th>First Name</th>
                        <td>{{ $employee->first_name }}</td>
                    </tr>
                    <tr>
                        <th>Last Name</th>
                        <td>{{ $employee->last_name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $employee->email }}</td>
                    </tr>
                    <tr>
                        <th>Contact Number</th>
                        <td>{{ $employee->contact_number ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td>{{ $employee->address ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Date of Birth</th>
                        <td>{{ \Carbon\Carbon::parse($employee->date_of_birth)->format('F j, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Date Hired</th>
                        <td>{{ \Carbon\Carbon::parse($employee->date_hired)->format('F j, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Monthly Salary</th>
                        <td>{{ number_format($employee->monthly_salary, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge 
                                {{ $employee->status == 'active' ? 'bg-success' : 
                                ($employee->status == 'inactive' ? 'bg-warning' : 'bg-danger') }}">
                                {{ ucfirst($employee->status) }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="text-center">
                <a href="{{ url('/employee') }}" class="btn btn-secondary">Back to Employee List</a>
            </div>
        </div>
    </div>
</div>
@endsection
