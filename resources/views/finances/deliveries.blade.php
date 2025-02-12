@extends('finances.master')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Deliveries for {{ \Carbon\Carbon::parse($batchDate)->format('F j, Y') }}</h3>
        <a href="{{ url('finances/deliveries') }}" class="btn btn-secondary">Back to Dates</a>
    </div>

    @if (session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Deliveries Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Supplier</th>
                            <th class="text-end">Amount From Invoice</th>
                            <th class="text-end">Total Input Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($finances as $finance)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($finance->created_at)->subHours(8)->format('g:i A') }}</td>
                                <td>{{ $finance->supplier->name }}</td>
                                <td class="text-end">{{ number_format($finance->amount, 2) }}</td>
                                <td class="text-end">{{ number_format($finance->deliveryDetails->sum('amount'), 2) }}</td>
                                <td>
                                    <a href="{{ url('/finances/deliveries/details/' . $finance->id) }}" 
                                       class="btn btn-info btn-sm">Details</a>
                                       @if ($finance->stocks_updated)
                                        <!-- Label if stocks are already updated -->
                                            <label class="badge bg-success">Stock Updated</label>
                                        @else
                                            <!-- Button if stocks are not updated yet -->
                                            <a href="{{ url('/finances/deliveries/update-stocks/'. $finance->id) }}" class="btn btn-primary btn-sm">Update Stocks</a>
                                        @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No deliveries found for this date.</td>
                            </tr>
                        @endforelse
                        <tr class="table-info">
                            <td colspan="2" class="text-end"><strong>Total</strong></td>
                            <td class="text-end"><strong>{{ number_format($finances->sum('amount'), 2) }}</strong></td>
                            <td class="text-end"><strong>{{ number_format($totalFromDeliveryDetails, 2) }}</strong></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection