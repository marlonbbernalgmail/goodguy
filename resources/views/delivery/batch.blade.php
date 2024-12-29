<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Customer to Batch</title>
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
      background-color: #f8f8f8;
      padding: 20px;
      margin: 10px;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 420px;
    }
    .custom-btn {
      background: linear-gradient(135deg, #6a5acd, #836fff);
      color: white;
      width: 100%;
      height: 50px;
      border-radius: 25px;
      display: flex;
      justify-content: center;
      align-items: center;
      text-decoration: none;
      font-size: 1rem;
      font-weight: bold;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease;
      border: none;
    }
    .custom-btn:hover {
      background: linear-gradient(135deg, #5a4acb, #726eff);
      transform: translateY(-2px) scale(1.03);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
    }
    .summary-btn {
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
    .summary-btn:hover {
      background: linear-gradient(135deg, #218838, #28c754);
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
    }
    .delete-btn {
      background: linear-gradient(135deg, #dc3545, #ff6f6f);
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
    .delete-btn:hover {
      background: linear-gradient(135deg, #c82333, #e06060);
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
    }
    .list-group-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 15px;
      border: 1px solid #ddd;
      border-radius: 8px;
      margin-bottom: 10px;
      text-decoration: none;
      background-color: #ffffff;
      transition: background-color 0.2s ease;
    }
    .list-group-item:hover {
      background-color: #f8f9fa;
    }
    .list-group-item i {
      color: #848cd1;
    }
  </style>
</head>
<body>

    <div style="position: absolute; top: 20px; right: 20px;">
    <a href="{{ url('/delivery') }}" class="btn btn-light">
        <i class="fas fa-home"></i> Home
    </a>
    </div>

  <div class="container-box">
    <h3 class="text-center mb-4">Add Customer to Batch</h3>
    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ url('/delivery/addCustomer') }}" method="POST" class="form-container">
      @csrf
      <input type="hidden" name="batch_id" value="{{ $batch->id }}">

      <div class="mb-3">
        <label for="customer_id" class="form-label">Select Customer</label>
        <select class="form-select" name="customer_id" id="customer_id" required>
          <option value="">-- Select Customer --</option>
          @foreach ($customers as $customer)
            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
          @endforeach
        </select>
      </div>

      <button type="submit" class="custom-btn">
        <i class="fas fa-save me-2"></i> Save
      </button>
    </form>

    <!-- List Section -->
    <h5 class="mt-5 mb-3">Batch Customers</h5>
    <div class="list-group">
      @forelse ($batchCustomers as $bc)
        <a href="{{ url('/delivery/createOrder/' . $bc->id) }}" class="list-group-item">
          <span>{{ $bc->name }}</span>
          <i class="fas fa-arrow-right"></i>
        </a>
      @empty
        <p class="text-center">No customers have been added to this batch yet.</p>
      @endforelse
    </div>

      <div class="d-flex justify-content-between mt-4">
        <!-- Unlock/Lock Batch -->
        @if (auth()->user()->role === 'super admin' || auth()->user()->role === 'admin')
          <form action="{{ url('/delivery/toggleLock/' . $batch->id) }}" method="POST" class="d-inline-block">
            @csrf
            <button type="submit" class="btn btn-light border" title="{{ $batch->locked ? 'Unlock Batch' : 'Lock Batch' }}">
              <i class="fas {{ $batch->locked ? 'fa-lock' : 'fa-unlock' }}"></i>
            </button>
          </form>
        @endif

        <!-- Back to Batches -->
        <a href="{{ url('/delivery/batches') }}" class="btn btn-light border" title="Back to Batches">
          <i class="fas fa-arrow-left"></i>
        </a>

        <!-- View Batch Orders Summary -->
        <a href="{{ url('/delivery/batchOrdersSummary/' . $batch->id) }}" class="btn btn-light border" title="View Batch Orders Summary">
          <i class="fas fa-list"></i>
        </a>

        <!-- Delete Batch -->
        @if (auth()->user()->role === 'super admin')
          <form action="{{ url('/delivery/deleteBatch/' . $batch->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this batch? This action cannot be undone.')" class="d-inline-block">
            @csrf
            <button type="submit" class="btn btn-light border" title="Delete Batch">
              <i class="fas fa-trash"></i>
            </button>
          </form>
        @endif
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
