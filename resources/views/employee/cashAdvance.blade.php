@extends('employee.layouts.master')

@section('content')
    <div class="container">
        <h2 class="text-center">Cash Advance for {{ $employee->first_name }} {{ $employee->last_name }}</h2>

        <!-- Button to mark all as paid -->
        <form action="{{ url('/employee/cash-advance/mark-all-paid/' . $employee->id) }}" method="POST" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-success"
                onclick="return confirm('Are you sure you want to mark all unpaid cash advances as paid?')">
                Mark All as Paid
            </button>
        </form>

        <h4>Cash Advances</h4>
        <table class="table table-bordered mb-3">
            <thead>
                <tr>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($unpaidCashAdvances as $cashAdvance)
                    <tr>
                        <td>{{ number_format($cashAdvance->amount, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($cashAdvance->created_at)->format('F j, Y g:i A') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Button to trigger modal -->
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#cashAdvanceModal">Add Cash Advance</button>

        <!-- Modal for Adding Cash Advance -->
        <div class="modal fade" id="cashAdvanceModal" tabindex="-1" aria-labelledby="cashAdvanceModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cashAdvanceModalLabel">Add Cash Advance</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ url('/employee/cash-advance/store/' . $employee->id) }}" method="POST">
                            @csrf

                            <!-- Cash Advance Amount -->
                            <div class="mb-3">
                                <label for="amount" class="form-label">Amount</label>
                                <input type="number" name="amount" id="amount" class="form-control" required>
                            </div>

                            <!-- Cash Advance Status (hidden, default 'unpaid') -->
                            <input type="hidden" name="status" value="unpaid">

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Submit Cash Advance</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
