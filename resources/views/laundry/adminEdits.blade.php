<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Edits</title>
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

            <h2 class="text-center mt-5">For Admin Edit</h2>
            <table class="table table-bordered table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Received</th>
                        <th>Paid</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lists as $list)
                        <tr>
                            <td>
                                <a href="{{ url('/laundry/admin/adminEdit/' . $list->id) }}"
                                    class="text-decoration-none">
                                    {{ $list->customer->name }}
                                </a>
                            </td>
                            <td>{{ $list->batch_date }}</td>
                            <td>{{ peso_format($list->total, 2) }}</td>
                            <td>
                                @if ($list->payments_sum_amount > 0)
                                    <a href="{{ url('/laundry/admin/received/' . $list->id) }}"
                                        class="text-decoration-none">
                                        {{ $list->payments_sum_amount }}
                                    </a>
                                @else
                                    {{ $list->payments_sum_amount }}
                                @endif
                            </td>
                            <td>{{ $list->is_paid == 'true' ? 'Yes' : 'No' }}</td>
                            <td>{{ $list->status }}</td>
                            <td>
                                <!-- Delete Button -->
                                <form action="{{ url('/laundry/admin/adminDelete/' . $list->id) }}" method="POST"
                                    style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this record?');">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No records available</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="d-flex justify-content-center">
                {{ $lists->links() }}
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
