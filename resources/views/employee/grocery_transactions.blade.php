@extends('employee.layouts.master')

@section('content')
<div class="container">
    <h2 class="text-center">{{ $employee->first_name }} {{ $employee->last_name }}'s Grocery Transactions</h2>

    <!-- Button to mark all as paid -->
    <form action="{{ url('/employee/grocery-transactions/mark-all-paid/' . $employee->id) }}" method="POST" class="mb-3">
        @csrf
        <button type="submit" class="btn btn-success" onclick="return confirm('Are you sure you want to mark all unpaid transactions as paid?')">
            Mark All as Paid
        </button>
    </form>

    <!-- Grocery Transactions Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($groceryTransactions as $transaction)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($transaction->created_at)->format('F j, Y g:i A') }}</td>
                    <td>{{ number_format($transaction->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
