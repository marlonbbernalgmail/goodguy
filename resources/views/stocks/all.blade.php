<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
            <a href="{{ url('/stocks') }}" class="btn btn-light">
                <i class="fas fa-th"></i> Home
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
                           placeholder="Search products..." value="{{ request('search') }}">
                </div>

                <!-- Category Dropdown -->
                <div class="col-md-4">
                    <select name="category" class="form-control">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                {{ ucfirst($category) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Submit Button -->
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </div>
        </form>

        <!-- Stocks Table -->
        <div class="card p-4 mb-4">
            <div class="table-responsive">
                <!-- Products Table -->
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-end barcode-column">Barcode</th>
                            <th class="text-start">Name</th>
                            <th>Short Name</th>
                            <th>MU</th>
                            <th>Bundle</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Stocks</th>
                            <th class="text-end">Category</th>
                            <th class="text-end">Company</th>
                            <th class="text-end">Sales L7D</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td class="text-start @if(auth()->user()->role === 'super admin') editable @endif" data-field="barcode" data-id="{{ $product->id }}">{{ $product->barcode }}</td>
                                <td class="text-start editable" data-field="item_name" data-id="{{ $product->id }}">{{ $product->item_name }}</td>
                                <td class="text-start editable" data-field="short_name" data-id="{{ $product->id }}">{{ $product->short_name }}</td>
                                <td class="text-start @if(auth()->user()->role === 'super admin') editable @endif" data-field="mark_up" data-id="{{ $product->id }}">{{ $product->mark_up }}</td>
                                <td class="text-start @if(auth()->user()->role === 'super admin') editable @endif" data-field="bundle" data-id="{{ $product->id }}">{{ $product->bundle }}</td>
                                <td class="text-end @if(auth()->user()->role === 'super admin') editable @endif" data-field="item_price" data-id="{{ $product->id }}">{{ number_format($product->item_price, 2) }}</td>
                                <td class="text-end @if(auth()->user()->role === 'super admin') editable @endif" data-field="count" data-id="{{ $product->id }}">{{ $product->count }}</td>
                                <td class="text-end editable" data-field="category" data-id="{{ $product->id }}">{{ $product->category }}</td>
                                <td class="text-end editable" data-field="company" data-id="{{ $product->id }}">{{ $product->company }}</td>
                                <td class="text-end">{{ $product->last_7_days_sales }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No products found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <!-- Pagination Links -->
                <div class="d-flex justify-content-center">
                    {{ $products->appends(request()->input())->links() }}
                </div>
            </div>
        </div>

        <!-- Add Stock Button -->
        <div class="text-center">
            <button class="btn btn-custom btn-lg">Add Stock</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const table = document.querySelector('.table');

            table.addEventListener('click', function (event) {
                const cell = event.target;
                if (cell.classList.contains('editable')) {
                    const currentValue = cell.textContent.trim();
                    const field = cell.dataset.field;
                    const id = cell.dataset.id;

                    // Create an input field
                    const input = document.createElement('input');
                    input.type = 'text';
                    input.value = currentValue;
                    input.className = 'editable-input';
                    input.dataset.field = field;
                    input.dataset.id = id;

                    // Replace cell content with input
                    cell.innerHTML = '';
                    cell.appendChild(input);
                    input.focus();

                    // Enhanced cell editing with Save/Cancel buttons
                    input.addEventListener('blur', function () {
                        const newValue = input.value.trim();
                        if (newValue !== currentValue) {
                            // Show Save/Cancel buttons
                            const saveButton = document.createElement('button');
                            const cancelButton = document.createElement('button');
                            saveButton.textContent = 'Save';
                            cancelButton.textContent = 'Cancel';

                            saveButton.addEventListener('click', function () {
                                cell.textContent = newValue;

                                fetch(`/stocks/product/update/${id}`, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                    },
                                    body: JSON.stringify({
                                        field: field,
                                        value: newValue
                                    })
                                })
                                .then(response => {
                                    if (!response.ok) {
                                        throw new Error(`HTTP error! status: ${response.status}`);
                                    }
                                    return response.json();
                                })
                                .then(data => {
                                    if (!data.success) {
                                        alert('Failed to save changes.');
                                        cell.textContent = currentValue; // Revert on failure
                                    }
                                })
                                .catch(error => {
                                    console.error('Fetch error:', error);
                                    alert('An error occurred while saving changes.');
                                    cell.textContent = currentValue; // Revert on error
                                });

                            });

                            cancelButton.addEventListener('click', function () {
                                cell.textContent = currentValue;
                            });

                            cell.append(saveButton, cancelButton);
                        }
                    });

                }
            });
        });
    </script>
</body>
</html>
