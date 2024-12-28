<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SMB Delivery</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <h2 class="mb-4">New Product</h2>

    @if ($barcode)
        <form action="{{ url('s/create') }}" method="POST">
            @csrf
        <div class="row mt-2">

            <div class="col-md-2">
                <div class="mb-3">
                    <label  class="form-label">Barcode</label>
                    <input type="text" name="barcode" value="{{$barcode}}" class="form-control" >
                </div>
                <div class="mb-3">
                    <label  class="form-label">Item Name</label>
                    <input type="text" name="item_name"  class="form-control" >
                </div>
                <div class="mb-3">
                    <label  class="form-label">Price</label>
                    <input type="text" name="item_price" class="form-control" >
                </div>
                <div class="mb-3">
                    <label  class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" >
                </div>
                <div class="mb-3">
                    <label  class="form-label">Company</label>
                    <input type="text" name="company" class="form-control" >
                </div>
                <div class="mb-3">
                    <label  class="form-label">Case</label>
                    <input type="text" name="cage" class="form-control" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="mb-3">
                    <label  class="form-label">Stock</label>
                    <input type="text" name="count" class="form-control" >
                </div>
                <div class="mb-3">
                    <label  class="form-label">Mark Up</label>
                    <input type="text" name="mark_up" class="form-control" >
                </div>
                <div class="mb-3">
                    <label  class="form-label">Bundle</label>
                    <input type="text" name="bundle" class="form-control" >
                </div>
                <div class="mb-3">
                    <label  class="form-label">Locked Price</label>
                    <input type="text" name="is_price_locked" class="form-control" >
                </div>
                <div class="mb-3">
                    <label  class="form-label">Delivery Price</label>
                    <input type="text" name="delivery_price" class="form-control" >
                </div>                
            </div>

            <div class="col-md-1">
            </div>

        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    @else

    <p>No barcode provided!</p>

    @endif

  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>