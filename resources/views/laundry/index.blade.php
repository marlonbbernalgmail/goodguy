<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Dashboard UI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f9f9;
            font-family: Arial, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .dashboard-container {
            max-width: 800px;
            width: 100%;
            padding: 20px;
            /* Default padding for larger screens */
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .dashboard-button {
            background-color: #848cd1;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 30px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .dashboard-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .menu-icon {
            font-size: 50px !important;
            margin-bottom: 10px;
        }

        .dashboard-button span {
            font-size: 14px;
            display: block;
            margin-top: 5px;
            font-weight: 500;
        }

        .row {
            row-gap: 15px;
            /* Default gap for larger screens */
        }

        @media (max-width: 767px) {
            .dashboard-container {
                padding: 16px;
                margin: 0 25px;
            }

            .row {
                row-gap: 7px;
                /* Reduced gap between buttons */
            }

            .dashboard-button {
                padding: 12px 10px;
                /* Smaller padding for mobile */
            }

            .menu-icon {
                font-size: 30px !important;
                /* Smaller icon size */
            }

            .dashboard-button span {
                font-size: 12px;
                /* Smaller text size */
                font-weight: bold;
            }

            .col-4 {
                flex: 0 0 50%;
                /* Two buttons per row */
                max-width: 50%;
            }
        }

        @media (max-width: 480px) {
            .col-4 {
                flex: 0 0 100%;
                /* One button per row */
                max-width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <div class="row text-center">
            <div class="col-4">
                <a href="{{ url('/laundry/drop') }}" class="dashboard-button w-100" aria-label="Drop"
                    data-bs-toggle="modal" data-bs-target="#dropModal">
                    <i class="fas fa-handshake menu-icon"></i>
                    <span>Drop</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/laundry/pickups') }}" class="dashboard-button w-100">
                    <i class="fas fa-arrow-up menu-icon"></i>
                    <span>Pick up</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/laundry/reports') }}" class="dashboard-button w-100">
                    <i class="fas fa-chart-line menu-icon"></i>
                    <span>Reports</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/laundry/tasks') }}" class="dashboard-button w-100">
                    <i class="fas fa-tasks menu-icon"></i>
                    <span>Task</span>
                </a>
            </div>
            @if (auth()->user()->role === 'super admin')
                <div class="col-4">
                    <a href="{{ url('/laundry/admin') }}" class="dashboard-button w-100">
                        <i class="fas fa-shield-alt menu-icon"></i>
                        <span>Admin</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="dropModal" tabindex="-1" aria-labelledby="dropModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="dropModalLabel">New Laundry Drop</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="dropForm" action="{{ url('/laundry/drop') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="customerName" class="form-label">Customer Name</label>
                            <input type="text" class="form-control" id="customerName" name="customer_name" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Proceed</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>


</body>

</html>
