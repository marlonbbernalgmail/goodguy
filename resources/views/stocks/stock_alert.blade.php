<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Alert</title>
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
    

        <div class="d-flex justify-content-end mb-3">
            <form method="GET" class="d-flex gap-2">
                <select name="category" class="form-select">
                    <option value="all">All Categories</option>
                    @foreach($categories as $categoryOption)
                        <option value="{{ $categoryOption }}" 
                            {{ request('category') == $categoryOption ? 'selected' : '' }}>
                            {{ $categoryOption }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>


        <!-- Stocks Table -->
        <div class="card p-4 mb-4">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Stock Name</th>
                            <th>Barcode</th>
                            <th>Category</th>
                            <th class="text-end">Current Stock</th>
                            <th class="text-end">Low Stock Alert</th>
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
                                <td>{{ $product->stock->category }}</td>
                                <td class="text-end {{ $product->stock->count <= $product->stock->stock_lo ? 'text-danger' : '' }}">
                                    {{ $product->stock->count }}
                                </td>
                                <td class="text-end">{{ $product->stock->stock_lo }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>


    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
