<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Task Done</title>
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
            <h2 class="text-center mb-4 mt-5">Tasks Done Today</h2>
            <table class="table table-bordered table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Wash</th>
                        <th>Dry</th>
                        <th>Fold</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        <tr>
                            <td>{{ $task->customer->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($task->task_done_at)->format('Y-m-d H:i:s') }}</td>
                            <td>{{ $task->wash }}</td>
                            <td>{{ $task->dry }}</td>
                            <td>{{ $task->fold }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No tasks completed today.</td>
                        </tr>
                    @endforelse
                    <!-- Totals Row -->
                    <tr class="table-dark">
                        <td colspan="2" class="text-end"><strong>Totals:</strong></td>
                        <td><strong>{{ $totals['wash'] }}</strong></td>
                        <td><strong>{{ $totals['dry'] }}</strong></td>
                        <td><strong>{{ $totals['fold'] }}</strong></td>
                    </tr>
                </tbody>
                
            </table>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
