<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Batch Order Summary</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
      background-color: #ffffff;
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      width: 90%;
      max-width: 800px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      table-layout: auto;
    }
    th, td {
      text-align: center;
      padding: 10px;
      border: 1px solid #ddd;
      font-size: 0.9rem;
    }
    th {
      background-color: #6a5acd;
      color: white;
      position: sticky;
      top: 0;
      z-index: 10;
    }
    .table-responsive {
      overflow-x: auto;
      max-height: 80vh;
    }
    .btn-completed {
      background: linear-gradient(135deg, #28a745, #34d058);
      color: white;
      padding: 12px 20px;
      border-radius: 25px;
      text-decoration: none;
      font-size: 1rem;
      font-weight: bold;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .btn-completed:hover {
      background: linear-gradient(135deg, #218838, #28c754);
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
    }
  </style>
</head>
<body>

<div style="position: absolute; top: 20px; right: 20px;">
  <a href="{{ url('/delivery') }}" class="btn btn-light">
    <i class="fas fa-home"></i> Home
  </a>
</div>

  <div class="container-box position-relative">

  <!-- Total Amount -->
  <div class="text-end" style="position: absolute; top: 10px; right: 20px;">
    <h5><strong>Total Amount:</strong> <span id="total-amount">{{ $totalAmount ?? '0.00' }}</span></h5>
  </div>

    <h3 class="text-center mb-4">Batch Order Summary</h3>


    <!-- Table for Batch Order Summary -->
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Item Name</th>
            <th>Quantity</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($orders as $order)
            <tr>
              <td>{{ $order->item_name }}</td>
              <td>{{ $order->total_qty }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="2" class="text-center">No orders found for this batch.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Table for Cage-Wise Quantity Summary -->
    <h3 class="text-center mt-5 mb-4">Cage-Wise Quantity Summary</h3>

    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Cage Type</th>
            <th>Total Quantity</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($cageCounts as $cage => $totalQty)
            <tr>
              <td>{{ $cage }}</td>
              <td>{{ $totalQty }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="2" class="text-center">No cages found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Role-Based "Mark as Completed" Button -->
    <div class="text-center mt-4">
      @if (auth()->user()->role === 'admin' || auth()->user()->role === 'super admin')
        <form action="{{ url('/delivery/markCompleted/' . $batchId) }}" method="POST" onsubmit="return confirm('Are you sure you want to mark this batch as completed?')">
          @csrf
          <button type="submit" class="btn-completed">
            <i class="fas fa-check-circle me-2"></i> Mark as Completed
          </button>
        </form>
      @endif
    </div>

    <!-- Back Button -->
    <div class="text-center back-btn mt-3">
      <a href="{{ url('/delivery/batch?batchId=' . $batchId) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i> Back to Batches
      </a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
