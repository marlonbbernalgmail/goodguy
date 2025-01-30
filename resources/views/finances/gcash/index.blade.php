@extends('finances.gcash.master')

@section('content')
    <div class="container">
        <h1 class="mb-4">Gcash</h1>


        <!-- Flex Container for Add Gcash Button and Status Counter -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <!-- Add Cash Button -->
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal">Add Gcash</button>

            <!-- Status Counter -->
            <div>
                <strong>Status Counter:</strong>
                @foreach ($gcashStatus as $status)
                    <span>{{ $status->flag }}: {{ number_format($status->amount, 2) }}</span>
                    @if (!$loop->last) | @endif
                @endforeach
            </div>
        </div>

        <!-- Expenses Table -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>In/Out</th>
                    <th>Type</th>
                    <th>Acc</th>
                    <th>Note</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($gcash as $cash)
                    <tr>
                        <td>{{ $cash->id }}</td>
                        <td>{{ $cash->created_at }}</td>
                        <td>{{ $cash->amount }}</td>
                        <td>{{ $cash->type == 'in' ? 'In' : 'Out' }}</td>
                        <td>{{ $cash->stocks_updated ? 'Load' : 'Gcash' }}</td>
                        <td>{{ $cash->sub_category }}</td>
                        <td>{{ $cash->note }}</td>
                        <td>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editExpenseModal"
                                data-id="{{ $cash->id }}" 
                                data-amount="{{ $cash->amount }}"
                                data-inout="{{ $cash->type }}" 
                                data-type="{{ $cash->stocks_updated ? 'load' : 'gcash' }}" 
                                data-accnt="{{ $cash->sub_category }}"
                                data-note="{{ $cash->note }}">
                                Edit
                            </button>
                            <!-- Delete Button -->
                            <form action="{{ url('/finances/gcash/delete/' . $cash->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-center">
            {{ $gcash->links() }}
        </div>

    </div>

    <!-- Edit Expense Modal -->
    <div class="modal fade" id="editExpenseModal" tabindex="-1" aria-labelledby="editExpenseModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editExpenseModalLabel">Edit Gcash</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Edit Expense Form -->
                    <form method="POST" action="{{ url('/finances/gcash/update') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="gcash_id" name="gcash_id">
                        <div class="mb-3">
                            <label for="edit_amount" class="form-label">Amount</label>
                            <input type="text" class="form-control" id="edit_amount" name="amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_inout" class="form-label">In/Out</label>
                            <select class="form-select" id="edit_inout" name="inout" required>
                                <option value="in">In</option>
                                <option value="out">Out</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_type" class="form-label">Type</label>
                            <select class="form-select" id="edit_type" name="type" required>
                                <option value="gcash">Gcash</option>
                                <option value="load">Load</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_accnt" class="form-label">Account Number</label>
                            <select class="form-select" id="edit_accnt" name="accnt" required>
                                <option value="673">673</option>
                                <option value="297">297</option>
                                <option value="075">075</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_note" class="form-label">Note</label>
                            <input type="text" class="form-control" id="edit_note" name="note" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Gcash</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Add Expense Modal -->
    <div class="modal fade" id="addExpenseModal" tabindex="-1" aria-labelledby="addExpenseModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addExpenseModalLabel">Add Expense</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Add Expense Form -->
                    <form method="POST" action="{{ url('/finances/gcash/store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount</label>
                            <input type="text" class="form-control" id="amount" name="amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="inout" class="form-label">In/Out</label>
                            <select class="form-select" id="inout" name="inout" required>
                                <option value="in">In</option>
                                <option value="out">Out</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="accnt" class="form-label">Account Number</label>
                            <select class="form-select" id="accnt" name="accnt" required>
                                <option value="673">673</option>
                                <option value="297">297</option>
                                <option value="075">075</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">Gash/Load</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="gcash">Gcash</option>
                                <option value="load">Load</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="ref" class="form-label">Ref #</label>
                            <input type="text" class="form-control" id="ref" name="ref">
                        </div>
                        <button type="submit" class="btn btn-primary">Save Gcash</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
<script>
    $(document).ready(function() {
        $('#editExpenseModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var id = button.data('id'); // Extract data-id attribute
            var amount = button.data('amount'); // Extract data-amount attribute
            var inout = button.data('inout'); // Extract data-inout attribute
            var type = button.data('type'); // Extract data-type attribute
            var accnt = button.data('accnt'); // Extract data-accnt attribute
            var note = button.data('note'); // Extract data-note attribute

            // Populate modal fields
            $('#gcash_id').val(id);
            $('#edit_amount').val(amount);
            $('#edit_inout').val(inout); // Set In/Out dropdown
            $('#edit_type').val(type); // Set Type dropdown
            $('#edit_accnt').val(accnt); // Set Account Number dropdown
            $('#edit_note').val(note); // Set Note input
        });
    });
</script>
@endsection
