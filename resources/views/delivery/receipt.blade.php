<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Print Receipt</title>
  <style>
    @page {
        margin: 0; /* Remove page margins */
    }
    body {
      font-family: Arial, sans-serif;
      font-size: 12px;
      margin: 0;
      padding: 0;
      width: 58mm; /* Receipt width */
    }
    .receipt {
      width: 100%;
      text-align: center;
      padding: 10px;
    }
    .receipt h2 {
      margin: 0;
      font-size: 16px;
    }
    .receipt p {
      margin: 4px 0;
      line-height: 1.2;
    }
    .divider {
      border-top: 1px dashed #000;
      margin: 8px 0;
    }
    .table {
      width: 100%;
      border-collapse: collapse;
    }
    .table th, .table td {
      text-align: left;
      padding: 4px 0;
    }
    .table th {
      font-weight: bold;
    }
    .text-right {
      text-align: right;
    }
    .total {
      font-size: 14px;
      font-weight: bold;
    }
  </style>
</head>
<body onload="window.print();">

  <div class="receipt">
    <h2>Econosave Minimart</h2>
    <p>Sitio Paglabas, Morong Rizal</p>
    <p>Date: {{ date('Y-m-d H:i') }}</p>
    <div class="divider"></div>

    <!-- Customer Details -->
    <p><strong>Customer:</strong> {{ $customer_name }}</p>

    <!-- Orders -->
    <table class="table">
      <thead>
        <tr>
          <th>Item</th>
          <th class="text-right">Qty</th>
          <th class="text-right">Total</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($orders as $order)
              <tr>
                  <td>{{ $order['item_name'] }}</td>
                  <td>{{ $order['qty'] }}</td>
                  <td>{{ number_format($order['sub_total'], 2) }}</td>
              </tr>
          @endforeach
      </tbody>
    </table>
    <div class="divider"></div>

    <!-- Total -->
    <p class="total text-right">Total: {{ number_format($orders->sum('sub_total'), 2) }}</p>

    <div class="divider"></div>
    <p>Thank you for your purchase!</p>
  </div>

</body>
</html>
