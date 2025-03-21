<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Table Example</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .custom-select {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            background-color: #007bff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.3rem;
            text-transform: uppercase;
        }
        .custom-select:focus {
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.5);
        }
        .custom-select option {
            color: black;
            background-color: white;
        }
        .scoreboard {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            background-color: #28a745;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.3rem;
            display: inline-block;
            text-align: center;
            min-width: 150px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="mx-auto">
                <form id="data-type-form" method="POST" action="{{ url('tags') }}">
                    @csrf
                    <select class="form-select custom-select w-auto" name="dataType" aria-label="Select data type" onchange="document.getElementById('data-type-form').submit();">
                        <option selected disabled>Select Data Type</option>
                        @foreach($tags as $tag)
                            <option  value="{{$tag}}" {{ request('dataType') == $tag ? 'selected' : '' }}>{{$tag}}</option>
                        @endforeach
                    </select>
                </form>
                
            </div>
            <button class="btn btn-success me-2" onclick="markAllAsPaid()">Mark All as Paid</button>
            <div class="scoreboard">
                Total: &#8369; {{ number_format($grandTotal, 2) }}
            </div>
        </div>
        <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Batch Date</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $transaction)
                    <tr onclick="handleRowClick({{ $transaction->id }})">
                        <td>{{ $transaction->batch_date }}</td>
                        <td>{{ $transaction->total }}</td>
                        <td>
                            <button class="btn btn-primary btn-sm" onclick="event.stopPropagation(); confirmPayment({{ $transaction->id }})">Pay</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <!-- Modal -->
    <div class="modal fade" id="transactionModal" tabindex="-1" aria-labelledby="transactionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="transactionModalLabel">Transaction Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody id="modalTableBody">
                                <!-- Data will be populated via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function loadModalTable(transactionId) {
            // Simulate an AJAX call to fetch data (replace with actual implementation)
            fetch(`/tags/transaction-details/${transactionId}`)
                .then(response => response.json())
                .then(data => {
                    const modalTableBody = document.getElementById('modalTableBody');
                    modalTableBody.innerHTML = '';
                    data.forEach(row => {
                        const tableRow = document.createElement('tr');
                        tableRow.innerHTML = `
                            <td>${row.id}</td>
                            <td>${row.item_name}</td>
                            <td>${row.qty}</td>
                            <td>${row.unit_price}</td>
                            <td>${row.sub_total}</td>
                        `;
                        modalTableBody.appendChild(tableRow);
                    });
                })
                .catch(error => console.error('Error fetching transaction details:', error));
        }

        function confirmPayment(transactionId) {
            if (confirm('Are you sure you want to mark this transaction as paid?')) {
                fetch(`/tags/pay-transaction/${transactionId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                })
                .then(response => {
                    if (response.ok) {
                        alert('Transaction marked as paid successfully.');
                        location.reload();
                    } else {
                        alert('Failed to mark the transaction as paid.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while processing the payment.');
                });
            }
        }

        function handleRowClick(transactionId) {
            // Open the modal
            const transactionModal = new bootstrap.Modal(document.getElementById('transactionModal'));
            loadModalTable(transactionId);
            transactionModal.show();
        }

        function markAllAsPaid() {
            // Retrieve the selected data type value from the form
            const dataTypeElement = document.querySelector('select[name="dataType"]');
            const dataType = dataTypeElement ? dataTypeElement.value : '';
            
            if (confirm('Are you sure you want to mark all transactions as paid for "' + dataType + '"?')) {
                fetch(`{{ url('tags/mark-all-as-paid') }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({ dataType: dataType })
                })
                .then(response => {
                    if (response.ok) {

                        alert('All transactions marked as paid successfully.');
                        location.reload();
                    } else {
                        alert('Failed to mark all transactions as paid.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while processing the request.');
                });
            }
        }
    
    </script>
</body>
</html>
