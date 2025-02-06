<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finances</title>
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
            /* Ensures no underline */
            display: inline-block;
            /* Maintains button-like appearance */
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .dashboard-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .menu-icon {
            font-size: 50px !important;
            /* Force larger icon size */
            margin-bottom: 10px;
        }

        .dashboard-button span {
            font-size: 14px;
            /* Smaller text */
            display: block;
            margin-top: 5px;
            font-weight: 500;
        }

        .row {
            row-gap: 15px;
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <div class="row text-center">
            <div class="col-4">
                <a href="{{ url('/finances/deliveries') }}" class="dashboard-button w-100">
                    <i class="fas fa-truck menu-icon"></i>
                    <span>Deliveries</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/finances/expenses') }}" class="dashboard-button w-100">
                    <i class="fas fa-calculator menu-icon"></i>
                    <span>Expenses</span>
                </a>
            </div>

            <div class="col-4">
                <a href="{{ url('/finances/gcash') }}" class="dashboard-button w-100">
                    <i class="fas fa-money-bill menu-icon"></i>
                    <span>Gcash</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/finances/dailyReport') }}" class="dashboard-button w-100">
                    <i class="fas fa-file-alt menu-icon"></i>
                    <span>Daily Report</span>
                </a>
            </div>
            @if(auth()->user()->role === 'super admin')
            <div class="col-4">
                <a href="{{ url('/finances/cashflow') }}" class="dashboard-button w-100">
                    <i class="fas fa-money-bill-wave menu-icon"></i>
                    <span>Cash In/Out</span>
                </a>
            </div>
            @endif
            <div class="col-4">
                <a href="{{ url('/grocery') }}" class="dashboard-button w-100">
                    <i class="fas fa-home menu-icon"></i>
                    <span>Home</span>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
</body>

</html>
