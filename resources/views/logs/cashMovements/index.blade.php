@extends('finances.master')

@section('title', 'Cash Movements')

@section('content')
    <div class="mt-5">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/logs') }}" class="me-3">
                    <i class="fas fa-calculator fs-4"></i>
                </a>
                <h3 class="mb-0">Cash Movements</h3>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#moveCashModal">Move Cash</button>
        </div>

        <div class="current-time position-absolute" style="right: 20px; top: 20px;">
            {{ $currentDateTime }}
        </div>

        <!-- Display sales, total cash, and total cashout in the same table -->
        <div class="card p-4 mb-4">
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Vault</th>
                            <th>Register</th>
                            <th>Activity</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($movements as $movement)
                            <tr>
                                <td>{{ $movement->time }}</td>
                                <td>{{ $movement->vault }}</td>
                                <td>{{ $movement->sales }}</td>
                                <td>{{$movement->activity}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Move Cash Modal -->
    <div class="modal fade" id="moveCashModal" tabindex="-1" aria-labelledby="moveCashModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="moveCashModalLabel">Move Cash</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="moveCashForm">
                        @csrf <!-- Add CSRF token for security -->
                        <div class="mb-3">
                            <label for="activity" class="form-label">Activity</label>
                            <select class="form-select" id="activity" name="activity" required>
                                <option value="to_vault_from_register">To Vault from Register</option>
                                <option value="to_register_from_vault">To Register from Vault</option>
                                <option value="from_vault">From Vault</option>
                                <option value="from_register">From Register</option>
                                <option value="to_vault">To Vault</option>
                                <option value="to_register">To Register</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount</label>
                            <input type="number" class="form-control" id="amount" name="amount" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    document.getElementById('moveCashForm').addEventListener('submit', function(event) {
        event.preventDefault();
        
        $.ajax({
            url: '{{ url("/logs/cash-movements/store") }}', // Adjust the route as needed
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {

                // if (response.success) {
                //     alert('Cash movement recorded successfully');
                   location.reload(); // Reload the page to reflect changes
                // } else {
                //     alert('Failed to record cash movement: ' + response.message);
                // }
            },
            error: function(xhr) {
                alert('An error occurred: ' + xhr.responseText);
            }
        });
        
    });
</script>
@endsection

@section('styles')
<!-- Add any additional styles here -->
@endsection