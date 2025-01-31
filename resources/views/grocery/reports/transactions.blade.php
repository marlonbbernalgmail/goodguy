@extends('grocery.reports.master')

@section('title', 'Transactions')

@section('content')
    <div class="mt-5">
        <div class="d-flex justify-content-between align-items-center">
            <h3>Transactions</h3>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFundsModal">
                Add Actual Funds Onhand
            </button>
        </div>

        <!-- Display transactions in the table -->
        <div class="card p-4 mb-4">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID#</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $transaction)
                            <tr data-transaction-id="{{ $transaction->id }}">
                                <td>{{ $transaction->id }}</td>
                                <td>
                                    {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $transaction->created_at, 'Asia/Manila')->setTimezone('UTC')->toDateTimeString() }}
                                </td>
                                <td class="transaction-total">{{ number_format($transaction->total, 2) }}</td>
                                <td>{{ $transaction->status }}</td>
                                <td>
                                    <button class="btn btn-info" data-bs-toggle="modal"
                                        data-bs-target="#transactionDetailsModal"
                                        data-transaction-id="{{ $transaction->id }}">
                                        View Details
                                    </button>
                                    <button class="btn btn-primary print-receipt"
                                        data-transaction-id="{{ $transaction->id }}">
                                        Print Receipt
                                    </button>
                                    <button class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#payViaGcashModal" data-transaction-id="{{ $transaction->id }}">
                                        Pay via GCash
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

                <!-- Pagination for transactions -->
                <div class="d-flex justify-content-between">
                    <div>{{ $transactions->links() }}</div>
                </div>
            </div>
        </div>


        <!-- Modal for Transaction Details -->
        <div class="modal fade" id="transactionDetailsModal" tabindex="-1" aria-labelledby="transactionDetailsModalLabel">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="transactionDetailsModalLabel">Transaction Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Transaction items will be loaded here -->
                        <div id="transactionItemsList"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal for GCash Payment -->
        <div class="modal fade" id="payViaGcashModal" tabindex="-1" aria-labelledby="payViaGcashModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="payViaGcashModalLabel">Pay via GCash</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Payment Method Selection Form -->
                        <form id="gcashPaymentForm">
                            <input type="hidden" id="gcashTransactionId" name="gcashTransactionId">
                            <input type="number" class="form-control" id="paymentAmount" name="paymentAmount" readonly
                                hidden>
                            <div class="mb-3">
                                <label for="sub_category" class="form-label">Account</label>
                                <select class="form-select" id="sub_category" name="sub_category" required>
                                    <option value="673">673</option>
                                    <option value="297">297</option>
                                    <option value="075">075</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary">Confirm Payment</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>



    </div>
@endsection

@section('scripts')

    <script>
        // Handle the modal opening and data loading
        $('#transactionDetailsModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var transactionId = button.data('transaction-id'); // Extract transaction id

            // Get CSRF token from meta tag
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            // Fetch transaction items based on transaction ID
            $.ajax({
                url: '/grocery/reports/transaction-items/' +
                    transactionId, // Ensure this matches your route
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Set the CSRF token in the header
                },
                success: function(data) {
                    var itemsHtml =
                        '<table class="table table-bordered"><thead><tr><th>Item</th><th>Quantity</th><th>Price</th><th>Total</th><th>Actions</th></tr></thead><tbody>';
                    data.forEach(function(item) {
                        itemsHtml += `<tr data-item-id="${item.id}">
                                   <td>${item.item_name}</td>
                                   <td>
                                       <input type="number" class="form-control item-qty" value="${item.qty}" data-item-id="${item.id}">
                                   </td>
                                   <td>${item.unit_price}</td>
                                   <td>${item.sub_total}</td>
                                   <td>
                                       <button class="btn btn-warning btn-sm edit-item" data-item-id="${item.id}" data-transaction-id="${item.transaction_id}">Edit</button>
                                       <button class="btn btn-danger btn-sm delete-item" data-item-id="${item.id}" data-transaction-id="${item.transaction_id}">Delete</button>
                                   </td>
                                 </tr>`;
                    });
                    itemsHtml += '</tbody></table>';
                    $('#transactionItemsList').html(itemsHtml);
                }
            });
        });

        // Handle item quantity update (Edit button)
        $(document).on('click', '.edit-item', function() {
            var itemId = $(this).data('item-id');
            var transactionId = $(this).data('transaction-id');
            var newQty = $(this).closest('tr').find('.item-qty').val(); // Get new quantity value
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            // Send AJAX request to update the item quantity
            $.ajax({
                url: '/grocery/reports/update-item-quantity', // Route to update item quantity
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: {
                    item_id: itemId,
                    qty: newQty
                },
                success: function(updatedItems) {

                    var newTotal = updatedItems.reduce(function(total, item) {
                        return total + item.sub_total;
                    }, 0);

                    $('tr[data-transaction-id="' + transactionId + '"] .transaction-total').text(
                        newTotal.toFixed(2));
                },
                error: function(error) {
                    alert('Error updating item quantity.');
                }
            });
        });

        // Handle item deletion (Delete button)
        $(document).on('click', '.delete-item', function() {
            var itemId = $(this).data('item-id');
            var transactionId = $(this).data('transaction-id');
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            // Send AJAX request to delete the item
            $.ajax({
                url: '/grocery/reports/delete-item', // Route to delete item
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: {
                    item_id: itemId
                },
                success: function(updatedItems) {


                    var newTotal = updatedItems.reduce(function(total, item) {
                        return total + item.sub_total;
                    }, 0);
                    $('tr[data-transaction-id="' + transactionId + '"] .transaction-total').text(
                        newTotal.toFixed(2));
                    $('#transactionDetailsModal').modal('hide');
                },
                error: function(error) {
                    alert('Error deleting item.');
                }
            });
        });
    </script>

    <script>
        // Handle the print receipt button click
        $(document).on('click', '.print-receipt', function() {
            var transactionId = $(this).data('transaction-id');
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            // Fetch transaction details
            $.ajax({
                url: '/grocery/reports/transaction-items/' +
                transactionId, // Ensure this matches your route
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                success: function(data) {
                    var customerName = 'Customer Name'; // Replace with actual customer name data
                    var orders = data.map(function(item) {
                        return {
                            item_name: item.item_name,
                            qty: item.qty,
                            sub_total: item.sub_total
                        };
                    });

                    // Generate receipt HTML
                    var receiptHTML = `
                    <!DOCTYPE html>
                    <html lang="en">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Print Receipt</title>
                        <style>
                            @page { margin: 0; }
                            body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; padding: 0; width: 58mm; }
                            .receipt { width: 100%; text-align: center; padding: 10px; }
                            .receipt h2 { margin: 0; font-size: 16px; }
                            .receipt p { margin: 4px 0; line-height: 1.2; }
                            .divider { border-top: 1px dashed #000; margin: 8px 0; }
                            .table { width: 100%; border-collapse: collapse; }
                            .table th, .table td { text-align: left; padding: 4px 0; }
                            .table th { font-weight: bold; }
                            .text-right { text-align: right; }
                            .total { font-size: 14px; font-weight: bold; }
                        </style>
                    </head>
                    <body onload="window.print();">
                        <div class="receipt">
                            <h2>Econosave Minimart</h2>
                            <p>Sitio Paglabas, Morong Rizal</p>
                            <p>Date: ${new Date().toLocaleString()}</p>
                            <div class="divider"></div>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th class="text-right">Qty</th>
                                        <th class="text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${orders.map(function(order) {
                                        return `<tr>
                                                <td>${order.item_name}</td>
                                                <td class="text-right">${order.qty}</td>
                                                <td class="text-right">${order.sub_total.toFixed(2)}</td>
                                            </tr>`;
                                    }).join('')}
                                </tbody>
                            </table>
                            <div class="divider"></div>
                            <p class="total text-right">Total: ${orders.reduce(function(total, order) {
                                return total + order.sub_total;
                            }, 0).toFixed(2)}</p>
                            <div class="divider"></div>
                            <p>Thank you for your purchase!</p>
                        </div>
                    </body>
                    </html>
                `;

                    // Open a new window and write the receipt HTML to it
                    var printWindow = window.open('', '', 'height=600,width=600');
                    printWindow.document.write(receiptHTML);
                    printWindow.document.close();
                }
            });
        });
    </script>

<script>
    // When the "Pay via GCash" modal is shown
    $('#payViaGcashModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var transactionId = button.data('transaction-id'); // Get the transaction ID from the button
        var transactionAmount = button.data('amount'); // Get the transaction amount from the button

        // Populate the hidden fields with the transaction data
        $('#gcashTransactionId').val(transactionId); // Set the transaction ID
        $('#paymentAmount').val(transactionAmount); // Set the payment amount (hidden)
    });

    // Handle the form submission for GCash Payment
    $('#gcashPaymentForm').on('submit', function(event) {
        event.preventDefault(); // Prevent form submission

        var transactionId = $('#gcashTransactionId').val();
        var account = $('#sub_category').val(); // Get selected account
        var paymentAmount = $('#paymentAmount').val();
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        // Send the GCash payment details to the server
        $.ajax({
            url: '/grocery/reports/pay-via-gcash', // Your backend route for processing the payment
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                transaction_id: transactionId,
                account: account,
                amount: paymentAmount
            },
            success: function(response) {
                alert('Payment successful!');
                $('#payViaGcashModal').modal('hide'); // Close the modal after payment
                window.location.reload();
            },
            error: function(error) {
                alert('Error processing payment.');
            }
        });
    });
</script>


@endsection

@section('styles')

@endsection
