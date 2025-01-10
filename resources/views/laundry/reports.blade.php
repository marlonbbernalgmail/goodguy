<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports</title>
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
      <a href="{{ url('/laundry') }}" class="home-icon position-absolute">
        <i class="fas fa-home"></i>
      </a>      
        <div class="row text-center">
            <div class="col-4">
                <a href="{{ url('/laundry/reports/daily-sales') }}" class="dashboard-button w-100">
                    <i class="fas fa-calendar-alt menu-icon"></i>
                    <span>Daily Sales</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/laundry/reports/taskDoneToday') }}" class="dashboard-button w-100">
                    <i class="fas fa-clipboard-check menu-icon"></i>
                    <span>Tasks Done Today</span>
                </a>
            </div>
            <div class="col-4">
                <a href="{{ url('/laundry/reports/taskDoneDaily') }}" class="dashboard-button w-100">
                    <i class="fas fa-calendar-check menu-icon"></i>
                    <span>Tasks Done Daily</span>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
</body>

</html>
