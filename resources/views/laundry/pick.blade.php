<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $list->customer->name }}</title>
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

        .total-amount {
            top: 15px;
            right: 15px;
            font-weight: bold;
            font-size: 18px;
            background-color: #848cd1;
            color: #fff;
            padding: 8px 12px;
            border-radius: 5px;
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

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="dashboard-container ">
        <div class="dashboard position-relative">

            <a href="{{ url('/laundry') }}" class="home-icon position-absolute">
                <i class="fas fa-home"></i>
            </a>

            <div class="total-amount position-absolute">
                ₱<span id="totalAmount">{{ $list->total }}</span>
            </div>

            <!-- Back Button -->
            <a href="{{ url('laundry/pickups') }}" class="home-icon position-absolute" style="left: 70px;">
                <i class="fas fa-arrow-left"></i>
            </a>

            <!-- Super Admin Controls -->
            @if (auth()->user()->role === 'super admin')
                <!-- Delete Button -->
                <a href="#" class="home-icon position-absolute" style="left: 130px;" data-bs-toggle="modal"
                    data-bs-target="#deleteModal">
                    <i class="fas fa-trash"></i>
                </a>

                <!-- Status Button -->
                <a href="#" class="home-icon position-absolute" style="left: 190px;" data-bs-toggle="modal"
                    data-bs-target="#statusModalTag">
                    <i class="fas fa-tag"></i>
                </a>

                <!-- Delete Confirmation Modal -->
                <div class="modal fade" id="deleteModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Confirm Delete</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p>Are you sure you want to delete this laundry list?</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <form action="{{ url('/laundry/admin/adminDelete/' . $list->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Modal -->
                <div class="modal fade" id="statusModalTag" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Tag as</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ url('/laundry/tag-as/' . $list->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <select name="status" class="form-select">
                                            <option value="picked up">Picked Up</option>
                                            <option value="inhouse">In House</option>
                                            <option value="void">Void</option>
                                        </select>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <h2 class="text-center mt-5">{{ $list->customer->name }}</h2>
            <table class="table table-bordered table-hover text-center">
                <tbody>
                    <tr>
                        <td>Total Amount</td>
                        <td>{{ $list->total }}</td>
                    </tr>
                    <tr>
                        <td>Wash</td>
                        <td>{{ $list->wash }}</td>
                    </tr>
                    <tr>
                        <td>Dry</td>
                        <td>{{ $list->dry }}</td>
                    </tr>
                    <tr>
                        <td>Fold</td>
                        <td>{{ $list->fold }}</td>
                    </tr>
                    <tr>
                        <td>Detergent</td>
                        <td>{{ $list->detergent }}</td>
                    </tr>
                    <tr>
                        <td>Fabcon</td>
                        <td>{{ $list->fabcon }}</td>
                    </tr>
                    <tr>
                        <td>Bleach</td>
                        <td>{{ $list->bleach }}</td>
                    </tr>
                    <tr>
                        <td>Plastic</td>
                        <td>{{ $list->plastic }}</td>
                    </tr>
                    <tr>
                        <td>Extra Dry</td>
                        <td>{{ $list->extra_dry }}</td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>{{ $list->status }}</td>
                    </tr>
                    <tr>
                        <td>Paid</td>
                        <td>{{ $list->is_paid == 'true' ? 'Yes' : 'NO' }}</td>
                    </tr>
                    <tr>
                        <td>Amount Received</td>
                        <td>{{ peso_format($list->amount_received) }}</td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-4">
                <a href="{{ url('/laundry/pickups') }}" class="btn btn-secondary w-100">Back to List</a>
            </div>
            <!-- Button to Trigger Modal -->
            @if ($list->status != 'picked up')
                <div class="mt-2">
                    <button class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#statusModal">
                        Update Status
                    </button>
                </div>
            @endif
            <!-- Modal -->
            <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="statusForm" method="POST" action="{{ url('/laundry/update-status/' . $list->id) }}">
                            @csrf
                            @method('POST')
                            <div class="modal-header">
                                <h5 class="modal-title" id="statusModalLabel">Update Status</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Dynamic Content Based on Payment Status -->
                                @if ($list->is_paid === 'false')
                                    <p>This list is not yet paid. Please enter the amount to be paid:</p>
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Amount</label>
                                        <input type="number" name="amount" id="amount" class="form-control"
                                            required>
                                    </div>
                                @else
                                    <p>Are you sure you want to change the status to <strong>picked up</strong>?</p>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Confirm</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

    </div>



    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
