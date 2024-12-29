<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Orders</title>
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
      max-width: 600px;
    }
    .form-container {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    .custom-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    .custom-table th, .custom-table td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }
    .custom-table th {
      background-color: #848cd1;
      color: white;
    }
    .custom-table tr:nth-child(even) {
      background-color: #f2f2f2;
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
    <!-- Print Button -->
    <div class="print-btn">
        <a href="{{ url('/delivery/printReceipt/' . $batch_customer_id) }}" target="_blank" class="btn btn-primary">
            <i class="fas fa-print"></i> Print
        </a>
    </div>
    <h3 class="text-center mb-4">
        <a href="{{ url('/delivery/batch?batchId=' . $batch_id )}}" class="text-decoration-none">
            {{ $batch_name }}
        </a>
    </h3>
    <h4>{{$customer_name}}</h4>

    <form action="{{ url('/delivery/updateSpecialStatus') }}" method="POST" class="d-inline">
        @csrf
        <input type="hidden" name="batch_customer_id" value="{{ $batch_customer_id }}">
        <input type="hidden" name="is_special" value="0"> <!-- Default hidden input -->
        <input type="hidden" name="batch_id" value="{{$batch_id}}">
        <div class="d-flex align-items-center">
            <!-- Toggle -->
            <div class="form-check form-switch">
                <input type="checkbox" class="form-check-input" id="specialToggle" name="is_special" value="1" 
                    onchange="this.form.submit()" {{ $is_special ? 'checked' : '' }}>
                <label class="form-check-label" for="specialToggle">Enable Special Pricing</label>
            </div>

            <!-- Right-aligned Cage Counts -->
            <span class="ms-auto text-muted">
                S: {{ $cageCounts['s'] ?? 0 }}, 
                B: {{ $cageCounts['b'] ?? 0 }},
                R: {{ $cageCounts['r'] ?? 0 }},
                PP: {{ $cageCounts['p'] ?? 0 }}
            </span>
        </div>
    </form>

    <!-- Barcode Input -->
    <form action="{{url('/delivery/addCustomerOrder')}}" method="POST" class="form-container">
        @csrf
      <div class="mb-3">
        <label for="barcode" class="form-label">Barcode</label>
        <input type="text" class="form-control" id="barcode" name="barcode" placeholder="Enter barcode" required>
        <input type="hidden" name="batch_customer_id" value="{{$batch_customer_id}}">
        <input type="hidden" name="is_special" value="{{$is_special}}">
        <input type="hidden" name="batch_id" value="{{$batch_id}}">
      </div>
      <button type="submit" class="btn btn-primary w-100">
        <i class="fas fa-plus"></i> Add Order
      </button>
    </form>

    <!-- Orders Table -->
    <table class="custom-table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Quantity</th>
          <th class="text-end">Total</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($orders as $order)
        <tr class="product-row" 
            data-item-name="{{ $order->item_name }}" 
            data-order-id="{{ $order->id }}">
          <td>{{ $order->item_name }}</td>
          @php
            $price = $is_special 
              ? $order->item_price 
              : ($order->delivery_price ?? $order->item_price);
          @endphp
          <td>{{ $order->qty }} @ {{ $price }}</td>
          <td class="text-end">{{ number_format($order->sub_total, 2) }}</td>
        </tr>
        @endforeach
      </tbody>
  </table>

  <!-- Delete Confirmation Modal -->
  <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteModalLabel">Delete Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to delete <strong id="modal-item-name"></strong> from the order?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <form id="deleteForm" action="{{ url('/delivery/deleteOrder') }}" method="POST">
            @csrf
            <input type="hidden" name="order_id" id="modal-order-id">
            <input type="hidden" name="batch_id" value="{{$batch_id}}" >
            <button type="submit" class="btn btn-danger">Delete</button>
          </form>
        </div>
      </div>
    </div>
  </div>


  </div>

  <script>
  // JavaScript for handling the product click and populating the modal
  document.addEventListener('DOMContentLoaded', () => {
    const productRows = document.querySelectorAll('.product-row');
    const modalItemName = document.getElementById('modal-item-name');
    const modalOrderId = document.getElementById('modal-order-id');

    productRows.forEach(row => {
      row.addEventListener('click', () => {
        const itemName = row.getAttribute('data-item-name');
        const orderId = row.getAttribute('data-order-id');

        // Populate the modal with product details
        modalItemName.textContent = itemName;
        modalOrderId.value = orderId;

        // Show the modal
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
      });
    });
  });
</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
