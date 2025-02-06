<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$company}}</title>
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
            text-align: center;
            vertical-align: middle;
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
        <div style="position: absolute; top: 20px; right: 20px;">
            <a href="{{ url('/stocks') }}" class="btn btn-light">
                <i class="fas fa-th"></i> Home
            </a>
        </div>

        <div class="section-title">
            <h1>{{$company}} Stocks</h1>
        </div>

        <div class="d-flex justify-content-end">
            <!-- Company Dropdown -->
            <div class="dropdown">
                <button 
                    class="btn btn-outline-secondary dropdown-toggle" 
                    type="button" 
                    id="dropdownMenuButton" 
                    data-bs-toggle="dropdown" 
                    aria-expanded="false">
                    Select Company
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    @foreach($companies as $companyOption)
                        <li><a class="dropdown-item" href="?company={{ urlencode($companyOption) }}">{{ $companyOption }}</a></li>
                    @endforeach
                </ul>
            </div>
        
            <!-- Category Dropdown -->
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="categoryDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    Select Category
                </button>
                <ul class="dropdown-menu" aria-labelledby="categoryDropdown">
                    @foreach($categories as $categoryOption)
                        <li>
                            <a class="dropdown-item" href="?category={{ urlencode($categoryOption) }}">{{ $categoryOption }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        
            <!-- Supplier Dropdown -->
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="supplierDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    Select Supplier
                </button>
                <ul class="dropdown-menu" aria-labelledby="supplierDropdown">
                    <li><a class="dropdown-item" href="?supplier=">All Suppliers</a></li>
                    @foreach($suppliers as $id => $name)
                        <li>
                            <a class="dropdown-item" href="?supplier={{ $id }}" {{ request('supplier') == $id ? 'selected' : '' }}>
                                {{ $name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        
        <div class="mt-3">
            <h5>Current Filters:</h5>
            <ul>
                @if(request('company'))
                    <li>Company: <strong>{{ request('company') }}</strong></li>
                @endif
        
                @if(request('category'))
                    <li>Category: <strong>{{ request('category') }}</strong></li>
                @endif
        
                @if(request('supplier'))
                    <li>Supplier: <strong>{{ $suppliers[request('supplier')] ?? 'Unknown Supplier' }}</strong></li>
                @endif
        
                @if(!request('company') && !request('category') && !request('supplier'))
                    <li>No filters applied</li>
                @endif
            </ul>
        </div>

        <!-- Stocks Table -->
        <div class="card p-4 mb-4">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>Stock Name</th>
                            <th>Barcode</th>
                            <th>Stocks</th>
                            <th>Low Stock Alert</th>
                            <th>Suggested Replenishment</th>
                            <th>Total Sales (Last 7 Days)</th>
                            @foreach($dates as $date)
                                <th>{{ $date }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    <a href="{{ url('/stocks/sales/' . $product->id) }}" class="text-decoration-none">
                                        {{ $product->item_name }}
                                    </a>
                                </td>
                                <td>{{ $product->barcode }}</td>
                                <td>
                                    @if(auth()->user()->role === 'super admin')
                                        <input 
                                            type="number" 
                                            class="form-control" 
                                            value="{{ $product->count ?? 0 }}" 
                                            data-stock-id="{{ $product->stock_id }}"
                                            onchange="updateStock(this)"
                                        >
                                    @else
                                        {{ $product->count ?? 0 }}
                                    @endif
                                </td>
                                <td>
                                    @if(auth()->user()->role === 'super admin')
                                        <input 
                                            type="number" 
                                            class="form-control" 
                                            value="{{ $product->stock_lo ?? 0 }}" 
                                            data-stock-id="{{ $product->stock_id }}"
                                            onchange="updateStockLo(this)"
                                        >
                                    @else
                                        {{ $product->stock_lo ?? 0 }}
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $averageDailySales = $product->last_7_days_sales / 7;
                                        $threshold = 3 * $averageDailySales;
                                    @endphp
                                    <span style="color: {{ $product->suggested_replenishment < $threshold ? 'red' : 'black' }};">
                                        {{ round($product->suggested_replenishment, 2) }}
                                    </span>
                                </td>
                                <td>{{ $product->last_7_days_sales }}</td>
                                @foreach($dates as $date)
                                    <td>
                                        @php
                                            $salesValue = $sales[$product->barcode][$date] ?? 0;
                                            $color = 'red'; // Default color for zero sales
                                            if ($salesValue > 0 && $salesValue < 6) {
                                                $color = 'orange'; // For sales less than 6
                                            } elseif ($salesValue >= 6) {
                                                $color = 'green'; // For sales 6 and above
                                            }
                                        @endphp
                                        <span style="color: {{ $color }};">
                                            {{ $salesValue }}
                                        </span>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                    
                    


                </table>
            </div>
        </div>

        <!-- Summary Table -->
        <div class="card p-4 mb-4">
            <h2 class="section-title">Summary</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Key</th>
                            <th scope="col">Total</th>
                            <th scope="col">Average</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($totalAndAverage as $key => $values)
                            <tr>
                                <td>{{ $key }}</td>
                                <td>{{ $values['total'] }}</td>
                                <td>{{ $values['avg'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Stock Button -->
        <div class="text-center">
            <button class="btn btn-custom btn-lg">Add Stock</button>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script>

        const csrfToken = '{{ csrf_token() }}'; 

        function updateStock(input) {
            const stockId = input.getAttribute('data-stock-id');
            const newValue = input.value;

            fetch(`/stocks/updateCount/${stockId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ count: newValue })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Stock updated successfully!');
                } else {
                    console.log('Failed to update stock.');
                }
            })
            .catch(error => {
                console.error('Error updating stock:', error);
                alert('An error occurred.');
            });
        }

        function updateStockLo(input) {
            const stockId = input.getAttribute('data-stock-id');
            const newValue = input.value;

            fetch(`/stocks/updateStockLo/${stockId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ stock_lo: newValue })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Low stock alert updated successfully!');
                } else {
                    console.log('Failed to update low stock alert.');
                }
            })
            .catch(error => {
                console.error('Error updating low stock alert:', error);
                alert('An error occurred.');
            });
        }

    </script>
</body>
</html>
