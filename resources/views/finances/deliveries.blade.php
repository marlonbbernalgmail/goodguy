<!-- resources/views/finances/deliveries.blade.php -->
@extends('finances.master')

@section('title', 'Deliveries')

@section('styles')
    <style>
        body {
            background-color: #f8f9fa; /* Light background */
            font-family: Arial, sans-serif;
        }
        .card {
            background-color: white;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .table th, .table td {
            text-align: left;
        }
        .table .text-end {
            text-align: right;
        }
        .table-bordered th, .table-bordered td {
            border: 2px solid #dee2e6 !important;
        }
        .table-bordered th {
            background-color: #f1f1f1;
        }
        .btn-custom {
            background-color: #6c63ff;
            color: white;
            border: none;
            font-weight: bold;
        }
        .btn-custom:hover {
            background-color: #5a52d1;
        }
        .section-title {
            color: #333;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
@endsection

@section('content')
    <div class="mt-5">
        <!-- Back to Home Button -->
        <div style="position: absolute; top: 20px; right: 80px;">
            <a href="{{ url('/finances') }}" class="btn btn-light">
                <i class="fas fa-calculator fa-2x"></i>
            </a>
        </div>
        <div style="position: absolute; top: 20px; right: 20px;">
            <a href="{{ url('/grocery') }}" class="btn btn-light">
                <i class="fas fa-home fa-2x"></i>
            </a>
        </div>

        <!-- Page Title -->
        <div class="section-title">
            <h1>Deliveries</h1>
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
        <div class="card p-4 mb-4">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-end">Date</th>
                            <th class="text-start">Supplier</th>
                            <th>Amount From Invoice</th>
                            <th>Total Input Amount</th>
                            <th>Actions</th> <!-- New column for Details button -->
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($finances as $finance)
                            <tr>
                                <td class="text-end">{{ $finance->batch_date }}</td>
                                <td class="text-start">{{ $finance->supplier->name }}</td>
                                <td>{{ peso_format($finance->amount, 2) }}</td>
                                <td>{{ peso_format($finance->total_amount, 2) }}</td>
                                <td>
                                    <!-- "Details" Button -->
                                    <a href="{{ url('/finances/deliveries/details/' . $finance->id) }}" class="btn btn-info btn-sm">Details</a>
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
                                <td colspan="4" class="text-center">No deliveries found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination Links -->
                <div class="d-flex justify-content-center">
                    {{ $finances->links() }}
                </div>
            </div>
        </div>

        <!-- Add Stock Button -->
        <div class="text-center">
            <button class="btn btn-custom btn-lg" data-bs-toggle="modal" data-bs-target="#addDeliveriesModal">
                Add Deliveries
            </button>
        </div>

        <!-- Add Deliveries Modal -->
        <div class="modal fade" id="addDeliveriesModal" tabindex="-1" aria-labelledby="addDeliveriesModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ url('finances/deliveries/store') }}">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="addDeliveriesModalLabel">Add New Delivery</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Amount -->
                            <div class="mb-3">
                                <label for="amount" class="form-label">Amount</label>
                                <input type="number" id="amount" name="amount" class="form-control" placeholder="Enter amount" step="0.01" required>
                            </div>
                            <!-- Supplier -->
                            <div class="mb-3">
                                <label for="supplier_id" class="form-label">Supplier</label>
                                <select id="supplier_id" name="supplier_id" class="form-control" required>
                                    <option value="">Select Supplier</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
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
    </div>
@endsection

@section('scripts')
    <!-- Additional Scripts -->
@endsection
