<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Price Editor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Price Editor</h1>

        <form>
            <div class="form-group row">
                <label  class="col-sm-2 col-form-label">Barcode</label>
                <div class="col-sm-10">
                <input type="text" name="barcode" class="form-control"  placeholder="barcode">
                </div>
            </div>
        </form>
        @if ($data)
        <form action="{{ route('price.edit') }}" method="POST">
        @csrf
            <p>{{$data['item_name']}}</p>
            <p>Supplier Price / unit: {{$data['sup_price']}}</p>
            <p>bundle: {{ $data['bundle']}}</p>
            <p>%: {{ $data['mark_up_percent']}}</p>
            <p>last update: {{ $data['updated_at']}}</p>
            <div class="form-group row">
                <label  class="col-sm-2 col-form-label">Selling Price</label>
                <div class="col-sm-10">
                <input type="text" name="price" class="form-control" value="{{$data['item_price']}}" placeholder="price">
                <input type="hidden" name="barcode" value="{{$data['barcode']}}" >
                </div>
            </div>
            <div class="custom-control custom-checkbox my-1 mr-sm-2">
                <input type="checkbox" class="custom-control-input" name="is_price_locked" value="true" >
                <label class="custom-control-label" >Price Locked</label>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
        @endif
        
            
        
    </div>
</body>
</html>