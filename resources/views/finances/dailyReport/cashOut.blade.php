@extends('finances.master')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Daily Cash Out Report for {{ \Carbon\Carbon::parse($batchDate)->format('F j, Y') }}</h3>
        <a href="{{ url('finances/dailyReport') }}" class="btn btn-secondary">Back to Daily Reports</a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Category</th>
                            <th>Sub Category</th>
                            <th>Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cashOuts as $cashOut)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($cashOut->created_at)->subHours(8)->format('g:i A') }}</td>
                            <td class="text-end">{{ number_format($cashOut->amount, 2) }}</td>
                            <td>{{ $cashOut->category }}</td>
                            <td>{{ $cashOut->sub_category ?? '-' }}</td>
                            <td>{{ $cashOut->note ?? '-' }}</td>
                        </tr>
                        @endforeach
                        <tr class="table-info">
                            <td colspan="1" class="text-end"><strong>Total</strong></td>
                            <td class="text-end"><strong>{{ number_format($cashOuts->sum('amount'), 2) }}</strong></td>
                            <td colspan="3"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection