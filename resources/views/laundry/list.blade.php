<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$laundryList->customer->name}}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f9f9;
            /* Light gray background */
        }

        .list-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            background: #848cd1;
            /* Set list-item background color */
            border-radius: 8px;
            margin-bottom: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            color: #ffffff;
            /* Set text color to white for contrast */
        }

        .list-item .item-name {
            font-size: 16px;
            font-weight: 600;
        }

        .list-item .btn-group .btn {
            background-color: #ffffff;
            /* Buttons with white background */
            color: #848cd1;
            /* Text color matching the list-item background */
            border: none;
        }

        .list-item .btn-group .btn:hover {
            background-color: #d1d1d1;
            /* Lighter gray on hover */
            color: #848cd1;
        }


        .item-count {
            width: 40px;
            text-align: center;
            font-weight: bold;
            margin: 0 10px;
        }

        body {
            background-color: #f9f9f9;
        }

        .dashboard-container {
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin: 20px auto;
            max-width: 800px;
            position: relative;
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


        @media (max-width: 767px) {
            .dashboard-container {
                padding: 0px;
                margin: 20px 10px;
            }
        }
    </style>
</head>

<body>

    <div class="dashboard-container position-relative" data-id="{{ $laundryList->id }}">

        <a href="{{ url('/laundry') }}" class="home-icon position-absolute">
            <i class="fas fa-home"></i>
        </a>

        <!-- Pay Button -->
        <a href="#" class="home-icon position-absolute" style="left: 70px;" data-bs-toggle="modal"
            data-bs-target="#payModal">
            <i class="fas fa-money-bill-alt"></i>
        </a>

        <!-- Update Status Button -->
        <a href="#" class="home-icon position-absolute" style="left: 130px;" data-bs-toggle="modal" data-bs-target="#statusModal">
            <i class="fas fa-sync-alt"></i>
        </a>

        <!-- Back Button -->
        <a href="{{ url()->previous() }}" class="home-icon position-absolute" style="left: 190px;">
            <i class="fas fa-arrow-left"></i>
        </a>       
       
        <!-- Delete Button - Super Admin Only -->
        @if(auth()->user()->role === 'super admin')
        <a href="#" class="home-icon position-absolute" 
           style="left: 250px;" 
           data-bs-toggle="modal" 
           data-bs-target="#deleteModal">
            <i class="fas fa-trash"></i>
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
                        <form action="{{ url('/laundry/admin/adminDelete/' . $laundryList->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Total Amount -->
        <div class="total-amount position-absolute">
            ₱<span id="totalAmount">{{ $laundryList->total }}</span>
        </div>
        <div class="container py-5">
            <h2 class="text-center mt-4">{{ $laundryList->customer->name }}</h2>
            <div class="list-group">
                <!-- List Items -->
                <div class="list-item">
                    <span class="item-name">Wash</span>
                    <div class="btn-group">
                        <button class="btn btn-custom btn-decrement">-</button>
                        <input type="text" class="item-count" name="wash" value="{{ $laundryList->wash }}"
                            readonly>
                        <button class="btn btn-custom btn-increment">+</button>
                    </div>
                </div>
                <div class="list-item">
                    <span class="item-name">Dry</span>
                    <div class="btn-group">
                        <button class="btn btn-custom btn-decrement">-</button>
                        <input type="text" class="item-count" name="dry" value="{{ $laundryList->dry }}"
                            readonly>
                        <button class="btn btn-custom btn-increment">+</button>
                    </div>
                </div>
                <div class="list-item">
                    <span class="item-name">Fold</span>
                    <div class="btn-group">
                        <button class="btn btn-custom btn-decrement">-</button>
                        <input type="text" class="item-count" name="fold" value="{{ $laundryList->fold }}"
                            readonly>
                        <button class="btn btn-custom btn-increment">+</button>
                    </div>
                </div>
                <div class="list-item">
                    <span class="item-name">Detergent</span>
                    <div class="btn-group">
                        <button class="btn btn-custom btn-decrement">-</button>
                        <input type="text" class="item-count" name="detergent" value="{{ $laundryList->detergent }}"
                            readonly>
                        <button class="btn btn-custom btn-increment">+</button>
                    </div>
                </div>
                <div class="list-item">
                    <span class="item-name">Fabcon</span>
                    <div class="btn-group">
                        <button class="btn btn-custom btn-decrement">-</button>
                        <input type="text" class="item-count" name="fabcon" value="{{ $laundryList->fabcon }}"
                            readonly>
                        <button class="btn btn-custom btn-increment">+</button>
                    </div>
                </div>
                <div class="list-item">
                    <span class="item-name">Bleach</span>
                    <div class="btn-group">
                        <button class="btn btn-custom btn-decrement">-</button>
                        <input type="text" class="item-count" name="bleach" value="{{ $laundryList->bleach }}"
                            readonly>
                        <button class="btn btn-custom btn-increment">+</button>
                    </div>
                </div>
                <div class="list-item">
                    <span class="item-name">Plastic</span>
                    <div class="btn-group">
                        <button class="btn btn-custom btn-decrement">-</button>
                        <input type="text" class="item-count" name="plastic" value="{{ $laundryList->plastic }}"
                            readonly>
                        <button class="btn btn-custom btn-increment">+</button>
                    </div>
                </div>
                <div class="list-item">
                    <span class="item-name">Extra Dry</span>
                    <div class="btn-group">
                        <button class="btn btn-custom btn-decrement">-</button>
                        <input type="text" class="item-count" name="extra_dry" value="{{ $laundryList->extra_dry }}"
                            readonly>
                        <button class="btn btn-custom btn-increment">+</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pay Modal -->
    <div class="modal fade" id="payModal" tabindex="-1" aria-labelledby="payModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="payForm" action="{{ url('/laundry/pay/' . $laundryList->id) }}" method="POST">
                    @csrf
                    @method('POST')
                    <div class="modal-header">
                        <h5 class="modal-title" id="payModalLabel">Pay for Laundry</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="amount" class="form-label">Enter Payment Amount</label>
                            <input type="number" class="form-control" id="amount" name="amount" min="1"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Pay</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Update Status Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="statusForm" action="{{ url('/laundry/update-pending-ongoing/' . $laundryList->id) }}" method="POST">
                    @csrf
                    @method('POST')
                    <div class="modal-header">
                        <h5 class="modal-title" id="statusModalLabel">Update Laundry Status</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>
                            Are you sure you want to update the status of this laundry?
                            <br><br>
                            <strong>Current Status:</strong> {{ ucfirst($laundryList->status) }}
                            <br>
                            <strong>Next Status:</strong> 
                            {{ $laundryList->status === 'pending' ? 'Ongoing' : ($laundryList->status === 'ongoing' ? 'Ready for Pick Up' : 'No further updates') }}
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Confirm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.list-item').forEach(item => {
            const decrementBtn = item.querySelector('.btn-decrement');
            const incrementBtn = item.querySelector('.btn-increment');
            const countInput = item.querySelector('.item-count');
            const inputName = countInput.name; // e.g., 'wash'
            const itemPrice = parseFloat(decrementBtn.dataset.price); // Price per unit for this item

            decrementBtn.addEventListener('click', () => {
                const currentValue = parseInt(countInput.value, 10);
                if (currentValue > 0) {
                    countInput.value = currentValue - 1;
                    updateBackend(inputName, countInput.value, -itemPrice);
                }
            });

            incrementBtn.addEventListener('click', () => {
                const currentValue = parseInt(countInput.value, 10);
                countInput.value = currentValue + 1;
                updateBackend(inputName, countInput.value, itemPrice);
            });
        });

        function updateBackend(field, value, totalChange) {
            const totalAmountEl = document.getElementById('totalAmount');



            // Get laundry list ID from the dashboard container
            const laundryListId = document.querySelector('.dashboard-container').dataset.id;

            // Send the updated field and total to the backend
            fetch(`/laundry/list/${laundryListId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        [field]: value
                    })
                })
                .then(response => response.json())
                .then(data => {
                    // Use the backend-provided total to update the frontend
                    if (data.total !== undefined) {
                        totalAmountEl.textContent = `${parseFloat(data.total).toFixed(2)}`;
                    }
                })
                .catch(error => {
                    console.error('Error updating backend:', error);
                });
        }
    </script>


</body>

</html>
