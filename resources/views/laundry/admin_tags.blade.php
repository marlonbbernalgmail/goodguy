<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>For Pick up</title>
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

            <h2 class="text-center mt-5">For Pick Up</h2>
            <table class="table table-bordered table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Total</th>
                        <th>Paid</th>
                    </tr>
                </thead>
                <tbody>
                <tbody>
                    @forelse($forPickUpLists as $list)
                        <tr onclick="openListActionModal({{ $list->id }}, '{{ $list->customer->name }}')">
                            <td>{{ $list->customer->name }}</td>
                            <td>{{ peso_format($list->total, 2) }}</td>
                            <td>{{ $list->is_paid == 'true' ? 'Yes' : 'No' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">No records available for tagging</td>
                        </tr>
                    @endforelse
                </tbody>

                </tbody>
            </table>
            <div class="d-flex justify-content-center">
                {{ $forPickUpLists->links() }}
            </div>
        </div>
    </div>


    <!-- List Action Modal -->
    <div class="modal fade" id="listActionModal" tabindex="-1" aria-labelledby="listActionModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="listActionModalLabel">Choose Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="modalCustomerName"></p>
                    <form id="listActionForm" method="POST">
                        @csrf
                        @method('POST')
                        <input type="hidden" name="list_id" id="listIdInput">
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-warning" onclick="tagList('void')">Tag as
                                Void</button>
                            <button type="button" class="btn btn-info" onclick="tagList('inhouse')">Tag as
                                Inhouse</button>
                            <button type="button" class="btn btn-danger" onclick="deleteList()">Delete</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openListActionModal(listId, customerName) {
            // Set the list ID and customer name in the modal
            document.getElementById('listIdInput').value = listId;
            document.getElementById('modalCustomerName').textContent = `Customer: ${customerName}`;

            // Show the modal
            const listActionModal = new bootstrap.Modal(document.getElementById('listActionModal'));
            listActionModal.show();
        }

        function tagList(tag) {
            const listId = document.getElementById('listIdInput').value;

            // Perform an AJAX request to tag the list
            fetch(`/laundry/admin/tag/${listId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({
                        tag
                    }),
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    location.reload(); // Refresh the page
                })
                .catch(error => {
                    console.error('Error tagging list:', error);
                });
        }

        function deleteList() {
            const listId = document.getElementById('listIdInput').value;

            if (confirm('Are you sure you want to delete this list?')) {
                // Perform an AJAX request to delete the list
                fetch(`/laundry/admin/delete/${listId}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message);
                        location.reload(); // Refresh the page
                    })
                    .catch(error => {
                        console.error('Error deleting list:', error);
                    });
            }
        }
    </script>

</body>

</html>
