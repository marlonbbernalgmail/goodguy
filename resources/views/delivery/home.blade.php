<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Button Container</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    body {
      background-color: #f8f9fa;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }
    .container-box {
      background-color: #f8f8f8; /* Subtle background color */
      padding: 20px;
      margin: 10px;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
      width: 100%;
      max-width: 420px; /* Centering the container */
    }
    .button-container {
      display: flex;
      flex-direction: column;
      gap: 15px; /* Spacing between buttons */
    }
    .custom-btn {
      background-color: #848cd1; /* Button color */
      color: white;
      width: 100%;
      height: 70px; /* Button height */
      border-radius: 12px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      text-decoration: none;
      font-size: 1rem;
      font-weight: bold;
      transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }
    .custom-btn:hover {
      background-color: #5a54c7; /* Darker shade for hover */
      transform: scale(1.02);
      box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
    }
    .custom-btn:active {
      transform: scale(1);
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .custom-btn i {
      font-size: 1.5rem;
      margin-bottom: 5px;
    }
  </style>
</head>
<body>

  <div class="container-box">
    <div class="button-container">
      <a href="{{url('/delivery/newBatch')}}" class="custom-btn">
        <i class="fas fa-plus"></i>
        Create New Batch
      </a>
      <a href="{{url('/delivery/batches')}}" class="custom-btn">
        <i class="fas fa-boxes"></i>
        Batches
      </a>
      <a href="#" class="custom-btn">
        <i class="fas fa-users"></i>
        Customers
      </a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
