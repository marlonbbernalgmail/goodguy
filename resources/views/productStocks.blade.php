<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$company}}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>{{$company}} Stocks</h1>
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
        <div>
            <button>Add Stock</button>
        </div>

    </div>
</body>
</html>