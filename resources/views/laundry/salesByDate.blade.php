<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales By Date</title>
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

            <div class="container mt-5">
                <h2>Sales for {{ $date }}</h2>
                <h4>Total Payments Received: ₱{{ number_format($totalPayments, 2) }}</h4>
                <table class="table table-bordered mt-3">
                    <thead class="table-dark">
                        <tr>
                            <th>Customer Name</th>
                            <th>List Amount</th>
                            <th>Amount Paid</th>
                            <th>Time</th>
                            @if (auth()->user()->role == 'super admin')
                                <th>Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            <tr>
                                <td>{{ $payment->laundryList->customer->name }}</td>
                                <td>₱{{ number_format($payment->laundryList->total, 2) }}</td>
                                <td>₱{{ number_format($payment->amount, 2) }}</td>
                                <td>{{ \Carbon\Carbon::parse($payment->created_at)->format('H:i:s') }}</td>
                                @if (auth()->user()->role == 'super admin')
                                    <!-- Replace this with your actual super admin check -->
                                    <td>
                                        <form action="{{ url('/laundry/admin/payment/delete2/' . $payment->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this payment?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
