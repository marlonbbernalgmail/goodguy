@extends('employee.layouts.master')

@section('content')
<div class="container">
    <h2 class="text-center">Employee List</h2>

    <!-- Employee Table -->
    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>#</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Monthly Salary</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employees as $employee)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $employee->first_name }}</td>
                    <td>{{ $employee->last_name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->contact_number ?? 'N/A' }}</td>
                    <td>{{ number_format($employee->monthly_salary, 2) }}</td>
                    <td>
                        <span class="badge 
                            {{ $employee->status == 'active' ? 'bg-success' : 
                            ($employee->status == 'inactive' ? 'bg-warning' : 'bg-danger') }}">
                            {{ ucfirst($employee->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ url('/employee/edit/' . $employee->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <a href="{{ url('/employee/delete/' . $employee->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this employee?')">Delete</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- No Employees Message -->
    @if($employees->isEmpty())
        <div class="alert alert-warning text-center" role="alert">
            No employees found.
        </div>
    @endif
</div>
@endsection
