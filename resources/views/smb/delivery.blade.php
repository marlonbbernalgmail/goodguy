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
    <h2 class="mb-4">SMB Delivery</h2>
    <form action="{{ route('smb.delivery') }}" method="POST">
    @csrf
      <!-- Name Field -->
      <div class="row mt-2">
        <div class="col-md-1">
          <div class="mb-3">
            <label  class="form-label">RHL</label>
            <input type="text" name="rhl" value="{{$data['rhl']['qty']}}" class="form-control" >
          </div>

          <div class="mb-3">
            <label  class="form-label">RH5</label>
            <input type="text" name="rh5" value="{{$data['rh5']['qty']}}" class="form-control" >
          </div>
        </div>
        <div class="col-md-1">
          <div class="mb-3">
            <label  class="form-label">{{$data['rhl']['qty']}} X {{$data['rhl']['price']}}</label>
            <input type="text" class="form-control" value="{{$data['rhl']['total']}}" disabled >
          </div>

          <div class="mb-3">
          <label  class="form-label">{{$data['rh5']['qty']}} X {{$data['rh5']['price']}}</label>
          <input type="text" class="form-control" value="{{$data['rh5']['total']}}" disabled >
          </div>
        </div>

        <div class="col-md-1">
        </div>

        <div class="col-md-1">
          <div class="mb-3">
            <label  class="form-label">Grande</label>
            <input type="text" name="gran" value="{{$data['gran']['qty']}}" class="form-control" >
          </div>

          <div class="mb-3">
            <label  class="form-label">PP</label>
            <input type="text" name="pp" value="{{$data['pp']['qty']}}" class="form-control" >
          </div>
        </div>
        <div class="col-md-1">
          <div class="mb-3">
          <label  class="form-label">{{$data['gran']['qty']}} X {{$data['gran']['price']}}</label>
          <input type="text" class="form-control" value="{{$data['gran']['total']}}" disabled >
          </div>

          <div class="mb-3">
          <label  class="form-label">{{$data['pp']['qty']}} X {{$data['pp']['price']}}</label>
          <input type="text" class="form-control" value="{{$data['pp']['total']}}" disabled >
          </div>
        </div>

        <div class="col-md-1">
        </div>

        <div class="col-md-1">
          <div class="mb-3">
            <label  class="form-label">SML</label>
            <input type="text" name="sml" value="{{$data['sml']['qty']}}" class="form-control" >
          </div>

          <div class="mb-3">
            <label  class="form-label">Mave</label>
            <input type="text" name='mabe' value="{{$data['mabe']['qty']}}" class="form-control" >
          </div>
        </div>
        <div class="col-md-1">
          <div class="mb-3">
          <label  class="form-label">{{$data['sml']['qty']}} X {{$data['sml']['price']}}</label>
          <input type="text" class="form-control" value="{{$data['sml']['total']}}" disabled >
          </div>

          <div class="mb-3">
            <label  class="form-label">{{$data['mabe']['qty']}} X {{$data['mabe']['price']}}</label>
            <input type="text" name="mabe" class="form-control" value="{{$data['mabe']['total']}}" disabled >
          </div>
        </div>

        <div class="col-md-1">
        </div>

        <div class="col-md-1">
          <div class="mb-3">
            <label  class="form-label">Total</label>
            <input type="text" class="form-control" >
          </div>
        </div>
        <div class="col-md-1">
          <div class="mb-3">
            <label  class="form-label">Total</label>
            <input type="text" class="form-control" value="{{$total}}" disabled >
          </div>
        </div>

      </div>

      <div class="form-check">
          <input name="save" type="checkbox" class="form-check-input" >
          <label  class="form-check-label" >Save and close</label>
      </div>
      <button type="submit" class="btn btn-primary">Submit</button>
    </form>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
