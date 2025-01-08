<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
            text-align: left; /* Default alignment */
        }
        .table .text-end {
            text-align: right;
        }
        .table-bordered th, .table-bordered td {
            border: 2px solid #dee2e6 !important; /* Enhanced border */
        }
        .table-bordered th {
            background-color: #f1f1f1; /* Light background for header */
        }
        .editable {
            cursor: pointer;
        }
        .editable-input {
            width: 100%;
            border: none;
            background: transparent;
            text-align: inherit;
        }
        .editable-input:focus {
            outline: none;
            background-color: #e9ecef;
        }
        .btn-custom {
            background-color: #6c63ff; /* Light purple */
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
</head>
<body>
    <div class="container mt-5">
        <!-- Back to Home Button -->
        <div style="position: absolute; top: 20px; right: 20px;">
            <a href="{{ url('/finances') }}" class="btn btn-light">
                <i class="fas fa-calculator"></i> Finances
            </a>
        </div>

        <!-- Page Title -->
        <div class="section-title">
            <h1>Products</h1>
        </div>


        <!-- Search and Filter Form -->
        <form method="GET" action="" class="mb-3">
            <div class="row">
                <!-- Search Input -->
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search products..." >
                </div>

                <!-- Category Dropdown -->
                <div class="col-md-4">
                    <select name="category" class="form-control">
                        <option value="">All Categories</option>

                    </select>
                </div>

                <!-- Submit Button -->
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </div>
        </form>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Stocks Table -->
        <div class="card p-4 mb-4">
            <div class="table-responsive">
                <!-- Products Table -->
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-end barcode-column">Date</th>
                            <th class="text-start">Supplier</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($finances as $finance)
                            <tr>
                                <td class="text-end">{{ $finance->batch_date }}</td>
                                <td class="text-start">{{ $finance->supplier->name }}</td>
                                <td>{{ peso_format($finance->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">No deliveries found.</td>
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
                    <form method="POST" action="{{ url('/finances/deliveries/store') }}">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
