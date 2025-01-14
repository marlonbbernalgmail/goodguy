@extends('employee.layouts.master')

@section('content')
    <div class="container">
        <h2 class="text-center">Salary Release Details</h2>

        <!-- Salary Details Table -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Employee Name</th>
                    <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                </tr>
                <tr>
                    <th>Salary Cycle</th>
                    <td>{{ $salaryRelease->salary_cycle }}</td>
                </tr>
                <tr>
                    <th>Salary Released</th>
                    <td>{{ peso_format($salaryRelease->amount, 2) }}</td>
                </tr>
                <tr>
                    <th>Total Cash Advance</th>
                    <td>{{ peso_format($cashAdvanceTotal, 2) }}</td>
                </tr>
                <tr>
                    <th>Total Grocery Transactions</th>
                    <td>{{ peso_format($totalGroceryTransactions, 2) }}</td>
                </tr>
                <tr>
                    <th>Days Worked</th>
                    <td>{{ $cycleData['daysWorked'] }}</td>
                </tr>
                <tr>
                    <th>Day-Offs</th>
                    <td>{{ $cycleData['dayOffCount'] }}</td>
                </tr>
                <tr>
                    <th>Net Income</th>
                    <td>{{ peso_format($netIncome, 2) }}</td>
                </tr>
            </thead>
        </table>

        <!-- Back Button -->
        <a href="{{ url('/employee') }}" class="btn btn-primary">Back to Employee List</a>
    </div>
@endsection
