<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add For Print</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .floating-form {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 300px;
    }
  </style>
</head>
<body class="bg-light">
  <!-- Floating Form Container -->
  <div class="floating-form card shadow-lg">
    <div class="card-header bg-primary text-white text-center">
      <h5 class="mb-0">Add for Print</h5>
    </div>
    <div class="card-body">
      <form action="{{ url('price-tags/save') }}" method="POST">
        @csrf
        <!-- Reminder Title -->
        <div class="mb-3">
          <label class="form-label">Barcode</label>
          <input type="text" name="barcode" class="form-control" placeholder="barcode" required>
        </div>
      </form>
    </div>
  </div>
  
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
