<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Edit</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Light gray background for the body */
        body {
            background-color: #f5f5f5;
            /* Light gray */
            color: #212529;
            /* Default dark text */
        }

        /* Center the dashboard container */
        .dashboard-container {
            min-height: 100vh;
            /* Full viewport height */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* White dashboard for a clean look */
        .dashboard {
            background-color: #ffffff;
            /* White background */
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            /* Subtle shadow */
            padding: 20px;
            width: 100%;
            max-width: 600px;
            /* Limit maximum width */
        }

        h2 {
            font-weight: bold;
        }

        .home-icon {
            top: 15px;
            left: 15px;
            font-size: 24px;
            color: #848cd1;
            text-decoration: none;
            background-color: #ffffff;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, background-color 0.2s ease;
        }

        .home-icon:hover {
            background-color: #f0f0f0;
            transform: scale(1.1);
            text-decoration: none;
        }


        @media (max-width: 576px) {

            /* Mobile screens (max width 576px) */
            .dashboard {
                padding: 10px;
                /* Reduce padding */
                margin: 5px;
                /* Add margin */
            }
        }
    </style>
</head>

<body>
    <div class="dashboard-container">

        <div class="dashboard position-relative">

            <a href="{{ url('/laundry') }}" class="home-icon position-absolute">
                <i class="fas fa-home"></i>
            </a>

            <!-- Back Button -->
            <a href="{{ url()->previous() }}" class="home-icon position-absolute" style="left: 70px;">
                <i class="fas fa-arrow-left"></i>
            </a>

            <h2 class="text-center mt-5">Payment Edit</h2>
            <table class="table table-bordered table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Id</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr id="payment-row-{{ $payment->id }}">
                            <td>{{ $payment->id }}</td>
                            <td>
                                <input type="number" class="form-control payment-amount" data-id="{{ $payment->id }}"
                                    value="{{ $payment->amount }}" min="0" step="0.01">
                            </td>
                            <td>
                                <button class="btn btn-danger btn-sm delete-payment" data-id="{{ $payment->id }}">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">No records available</td>
                        </tr>
                    @endforelse
                </tbody>


            </table>
        </div>
    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.payment-amount').forEach(input => {
            input.addEventListener('change', (event) => {
                const paymentId = event.target.dataset.id; // Get payment ID
                const newAmount = event.target.value; // Get new amount

                fetch(`/laundry/admin/payment/update/${paymentId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({
                            amount: newAmount
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Payment updated successfully!');
                        } else {
                            alert('Failed to update payment: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error updating payment:', error);
                        alert('An error occurred. Please try again.');
                    });
            });
        });

        document.querySelectorAll('.delete-payment').forEach(button => {
            button.addEventListener('click', (event) => {
                const paymentId = event.target.dataset.id;

                if (confirm('Are you sure you want to delete this payment?')) {
                    fetch(`/laundry/admin/payment/delete/${paymentId}`, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Payment deleted successfully!');
                                // Remove the row from the table
                                document.getElementById(`payment-row-${paymentId}`).remove();
                            } else {
                                alert('Failed to delete payment: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error deleting payment:', error);
                            alert('An error occurred. Please try again.');
                        });
                }
            });
        });
    </script>


</body>

</html>
