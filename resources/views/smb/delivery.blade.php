<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SMB Delivery</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9f9f9;
      font-family: 'Arial', sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0;
    }
    .form-container {
      background-color: #ffffff;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      padding: 20px;
      width: 100%;
      max-width: 600px; /* Limit the form container width */
    }
    .form-label {
      font-weight: bold;
    }
    .btn-primary {
      background-color: #6c63ff;
      border: none;
    }
    .btn-primary:hover {
      background-color: #574fd6;
    }
    .disabled-input {
      background-color: #f5f5f5;
      border: none;
      font-weight: bold;
      color: #6c63ff;
      text-align: center;
    }
    .form-check-label {
      font-size: 0.9rem;
      color: #6c63ff;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #6c63ff;
    }
    .submit-button-container {
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>SMB Delivery</h2>
    <form action="{{ route('smb.delivery') }}" method="POST">
      @csrf

      <!-- Balanced Rows -->
      <div class="row g-4">
        <!-- Row 1 -->
        <div class="col-md-6">
          <label class="form-label">RHL</label>
          <input type="text" name="rhl" value="{{$data['rhl']['qty']}}" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">{{$data['rhl']['qty']}} X {{$data['rhl']['price']}}</label>
          <input type="text" class="form-control disabled-input" value="{{$data['rhl']['total']}}" disabled>
        </div>

        <!-- Row 2 -->
        <div class="col-md-6">
          <label class="form-label">RH5</label>
          <input type="text" name="rh5" value="{{$data['rh5']['qty']}}" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">{{$data['rh5']['qty']}} X {{$data['rh5']['price']}}</label>
          <input type="text" class="form-control disabled-input" value="{{$data['rh5']['total']}}" disabled>
        </div>

        <!-- Row 3 -->
        <div class="col-md-6">
          <label class="form-label">Grande (PL)</label>
          <input type="text" name="gran" value="{{$data['gran']['qty']}}" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">{{$data['gran']['qty']}} X {{$data['gran']['price']}}</label>
          <input type="text" class="form-control disabled-input" value="{{$data['gran']['total']}}" disabled>
        </div>

        <!-- Row 4 -->
        <div class="col-md-6">
          <label class="form-label">PP</label>
          <input type="text" name="pp" value="{{$data['pp']['qty']}}" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">{{$data['pp']['qty']}} X {{$data['pp']['price']}}</label>
          <input type="text" class="form-control disabled-input" value="{{$data['pp']['total']}}" disabled>
        </div>

        <!-- Row 5 -->
        <div class="col-md-6">
          <label class="form-label">SML</label>
          <input type="text" name="sml" value="{{$data['sml']['qty']}}" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">{{$data['sml']['qty']}} X {{$data['sml']['price']}}</label>
          <input type="text" class="form-control disabled-input" value="{{$data['sml']['total']}}" disabled>
        </div>

        <!-- Row 6 -->
        <div class="col-md-6">
          <label class="form-label">SMLA</label>
          <input type="text" name="smla" value="{{$data['smla']['qty']}}" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">{{$data['smla']['qty']}} X {{$data['smla']['price']}}</label>
          <input type="text" class="form-control disabled-input" value="{{$data['smla']['total']}}" disabled>
        </div>

        <!-- Row 7 -->
        <div class="col-md-6">
          <label class="form-label">Mave</label>
          <input type="text" name="mabe" value="{{$data['mabe']['qty']}}" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">{{$data['mabe']['qty']}} X {{$data['mabe']['price']}}</label>
          <input type="text" class="form-control disabled-input" value="{{$data['mabe']['total']}}" disabled>
        </div>

        <!-- Row 8 -->
        <div class="col-md-6">
          <label class="form-label">Grand Total</label>
          <input type="text" class="form-control disabled-input" value="{{$total}}" disabled>
        </div>
        <div class="col-md-6 d-flex align-items-center">
          <div class="form-check">
            <input name="save" type="checkbox" class="form-check-input">
            <label class="form-check-label">Save and close</label>
          </div>
        </div>
      </div>

      <!-- Submit Button -->
      <div class="submit-button-container mt-4">
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
