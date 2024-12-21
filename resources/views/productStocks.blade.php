<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$company}}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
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
        <div class="section-title">
            <h1>{{$company}} Stocks</h1>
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
                            @foreach($dates as $date)
                            <th>{{$date}}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>{{$product->stock_name}}</td>
                            <td>{{$product->barcode}}</td>
                            <td>{{$product->count}}</td>
                            @foreach($dates as $date)
                                @isset($sales[$product->barcode][$date])
                                    <td>{{$sales[$product->barcode][$date]}}</td>
                                @else
                                    <td>0</td>
                                @endisset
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
</body>
</html>
