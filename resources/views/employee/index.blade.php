@extends('employee.layouts.master')

@section('content')
    <div class="container">
        <h2 class="text-center">Employee List</h2>

        <!-- Employee Table -->
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>Name</th>
                    <th>Total Cash Advance</th>
                    <th>Grocery</th>
                    <th>Salary {{ getCurrentSalaryCycle()['cycle'] }}</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                        <td>{{ peso_format($employee->total_cash_advance, 2) }}</td>
                        <td>
                            <!-- Make the grocery total clickable -->
                            <a href="{{ url('/employee/grocery-transactions/' . $employee->id) }}">
                                {{ peso_format($employee->total_grocery_transactions, 2) }}
                            </a>
                        </td>
                        <td>
                            @if (auth()->user()->role === 'super admin')
                                @if ($employee->salary_release_status === 'available')
                                    <!-- Show 'Available' button if salary is already released for the current cycle -->
                                    <a href="{{ url('/employee/salary-details/' . $employee->id) }}"
                                        class="btn btn-sm btn-success">Available</a>
                                @else
                                    <!-- Show 'Release Salary' button if salary is not yet released -->
                                    <form action="{{ url('/employee/release-salary/' . $employee->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Release Salary</button>
                                    </form>
                                @endif
                            @else
                                @if ($employee->salary_release_status === 'available')
                                        <!-- Show 'Available' button if salary is already released for the current cycle -->
                                        <a href="{{ url('/employee/salary-details/' . $employee->id) }}"
                                        class="btn btn-sm btn-success">Available</a>
                                @else
                                    <span class="text-warning">Pending</span>
                                @endif
                            @endif
                        </td>
                        <td>
                            <a href="{{ url('/employee/edit/' . $employee->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <a href="{{ url('/employee/delete/' . $employee->id) }}" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this employee?')">Delete</a>
                            <a href="{{ url('/employee/show/' . $employee->id) }}" class="btn btn-sm btn-info">View
                                Details</a>
                            <a href="{{ url('/employee/cash-advance/' . $employee->id) }}"
                                class="btn btn-sm btn-warning">Cash Advance</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- No Employees Message -->
        @if ($employees->isEmpty())
            <div class="alert alert-warning text-center" role="alert">
                No employees found.
            </div>
        @endif
    </div>
@endsection
