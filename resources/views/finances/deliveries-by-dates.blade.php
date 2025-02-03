@extends('finances.master')

@section('content')
<div class="container mt-4">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ url('/finances') }}" class="me-3">
            <i class="fas fa-calculator fs-4"></i>
        </a>
        <h3 class="mb-0 me-auto">Delivery Dates</h3>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newDeliveryModal">
            New Delivery
        </button>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Total Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($finances as $finance)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($finance->batch_date)->format('F j, Y') }}</td>
                            <td class="text-end">{{ number_format($finance->total_amount, 2) }}</td>
                            <td>
                                <a href="{{ url('finances/deliveries/by-dates/' . $finance->batch_date) }}" 
                                   class="btn btn-info btn-sm">View Details</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-end mt-3">
                {{ $finances->links() }}
            </div>
        </div>
    </div>
</div>

<!-- New Delivery Modal -->
<div class="modal fade" id="newDeliveryModal" tabindex="-1" aria-labelledby="newDeliveryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newDeliveryModalLabel">New Delivery</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('finances/deliveries/store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="supplier_id" class="form-label">Supplier</label>
                        <select class="form-select" id="supplier_id" name="supplier_id" required>
                            <option value="">Select Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label">Invoice Amount</label>
                        <input type="number" class="form-control" id="amount" name="amount" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label for="batch_date" class="form-label">Delivery Date</label>
                        <input type="date" class="form-control" id="batch_date" name="batch_date" 
                               value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Delivery</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection