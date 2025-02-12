@extends('finances.master')

@section('title', 'Daily Reports')

@section('content')
    <div class="mt-5">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/finances') }}" class="me-3">
                    <i class="fas fa-calculator fs-4"></i>
                </a>
                <h3 class="mb-0">Daily Reports</h3>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFundsModal">
                Add Actual Funds Onhand
            </button>
        </div>

        <div class="current-time position-absolute" style="right: 20px; top: 20px;">
            {{ $currentTime }}
        </div>

        <!-- Display sales, total cash, and total cashout in the same table -->
        <div class="card p-4 mb-4">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Batch Date</th>
                            <th>Opening Cash</th>
                            <th>Sales</th>
                            <th>Cash In</th>
                            <th>Cash Out</th>
                            <th>Result</th>
                            <th>Actual Funds Onhand</th>
                            <th>Difference (Result - Actual Funds Onhand)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mergedData as $data)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($data->batch_date)->format('F j, Y') }}</td>
                                <td>{{ number_format($data->opening_cash, 2) }}</td>
                                <td>{{ number_format($data->daily_total, 2) }}</td>
                                <td>
                                    <a href="{{ url('finances/dailyReport/cash-in/' . $data->batch_date) }}" class="text-primary">
                                        {{ number_format($data->daily_cash_in_total, 2) }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ url('finances/dailyReport/cash-out/' . $data->batch_date) }}" class="text-primary">
                                        {{ number_format($data->daily_cashout_total, 2) }}
                                    </a>
                                </td>
                                <td>{{ number_format($data->opening_cash + $data->daily_total + $data->daily_cash_in_total - $data->daily_cashout_total, 2) }}</td>
                                <td>{{ number_format($data->daily_cash_tracker_total, 2) }}</td>
                                <td>{{ number_format($data->opening_cash + $data->daily_total + $data->daily_cash_in_total - $data->daily_cashout_total - $data->daily_cash_tracker_total, 2) }}</td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination for both sales, cash, and cashout -->
                <div class="d-flex justify-content-between">
                    <div>{{ $sales->links() }}</div>
                </div>
            </div>
        </div>

        <!-- Modal for adding funds -->
        <div class="modal fade" id="addFundsModal" tabindex="-1" aria-labelledby="addFundsModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addFundsModalLabel">Add Actual Funds Onhand</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ url('/finances/dailyReport/saveCash') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="amount" class="form-label">Amount</label>
                                <input type="number" class="form-control" id="amount" name="amount" required>
                            </div>
                            <div class="mb-3">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" class="form-control" id="date" name="date" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection


@section('scripts')

@endsection

@section('styles')

@endsection
