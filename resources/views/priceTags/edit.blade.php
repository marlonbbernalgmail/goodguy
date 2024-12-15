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
      <h5 class="mb-0">Edit</h5>
    </div>
    <div class="card-body">
      <form action="{{ url('price-tags/update') }}" method="POST">
        @csrf
        <!-- Reminder Title -->
        <div class="mb-3">
          <label class="form-label">Short Name</label>
          <input type="hidden" name="id" value="{{$item->id}}">
          <input type="text" name="short_name" class="form-control" value="{{$item->short_name}}"  required>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary w-100">Save</button>
      </form>
    </div>
  </div>
  
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
