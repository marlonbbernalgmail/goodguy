@extends('grocery.reports.master')

@section('title', 'Cash Registry')

@section('content')
    <div class="mt-5">
        <div class="d-flex justify-content-between align-items-center">
            <h3>Cash Registry</h3>
            <div class="d-flex">
                <!-- Reset Cash Registry Button -->
                <form action="{{ url('/grocery/reports/cash-registry/reset') }}" method="POST" class="mr-2">
                    @csrf
                    <button type="submit" class="btn btn-danger">Reset Cash Registry</button>
                </form>
                <!-- Update Funds Button (opens modal) -->
                <button type="button" class="btn btn-primary ml-2" data-toggle="modal" data-target="#updateFundsModal">
                    Update Funds
                </button>
            </div>
        </div>

        <!-- Display Cash Registry Data -->
        <div class="card p-4 mb-4">
            <div class="table-responsive">
                @if($cashRegistry)
                    <p>Amount: {{ number_format($cashRegistry->amount, 2) }}</p>
                    <p>Created at: {{ $cashRegistry->created_at->format('Y-m-d H:i') }}</p>
                @else
                    <p>No cash registry data for today.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Update Funds Modal -->
    <div class="modal fade" id="updateFundsModal" tabindex="-1" role="dialog" aria-labelledby="updateFundsModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form action="{{ url('/grocery/reports/cash-registry/update') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateFundsModalLabel">Update Cash Registry Funds</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Action</label>
                            <select name="action" class="form-control" required>
                                <option value="add">Add Funds</option>
                                <option value="remove">Remove Funds</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Amount</label>
                            <input type="number" name="amount" class="form-control" placeholder="Enter amount" step="0.01" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Funds</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<!-- Ensure you include Bootstrap's JS if not already loaded -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
@endsection

@section('styles')
<!-- Ensure you include Bootstrap's CSS if not already loaded -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
@endsection
