@extends('finances.expenses.master')

@section('content')
    <div class="container">
        <h1 class="mb-4">Expenses</h1>

        <!-- Add Expenses Button -->
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addExpenseModal">Add Expenses</button>

        <!-- Expenses Table -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Type</th>
                    <th>Note</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($expenses as $expense)
                    <tr>
                        <td>{{ $expense->id }}</td>
                        <td>{{ $expense->created_at }}</td>
                        <td>{{ $expense->amount }}</td>
                        <td>{{$expense->sub_category}}</td>
                        <td>{{ $expense->note }}</td>
                        <td>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editExpenseModal"
                                data-id="{{ $expense->id }}" data-amount="{{ $expense->amount }}"
                                data-note="{{ $expense->note }}" data-category="{{ $expense->sub_category }}">Edit</button>
                            <!-- Delete Button -->
                            <form action="{{ url('/finances/expenses/delete/' . $expense->id) }}" method="POST"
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
            {{ $expenses->links() }}
        </div>

    </div>

    <!-- Edit Expense Modal -->
    <div class="modal fade" id="editExpenseModal" tabindex="-1" aria-labelledby="editExpenseModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editExpenseModalLabel">Edit Expense</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Edit Expense Form -->
                    <form method="POST" action="{{ url('/finances/expenses/update') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="expense_id" name="expense_id">
                        <div class="mb-3">
                            <label for="edit_amount" class="form-label">Amount</label>
                            <input type="text" class="form-control" id="edit_amount" name="amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_note" class="form-label">Note</label>
                            <input type="text" class="form-control" id="edit_note" name="note" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_category" class="form-label">Category</label>
                            <select class="form-select" id="edit_category" name="category" required>
                                <option value="food">Food</option>
                                <option value="gas">Gas</option>
                                <option value="rent">Rent</option>
                                <option value="office_supplies">Office Supplies</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Expense</button>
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
                    <form method="POST" action="{{ url('/finances/expenses/store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount</label>
                            <input type="text" class="form-control" id="amount" name="amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="note" class="form-label">Note</label>
                            <input type="text" class="form-control" id="note" name="note" required>
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="food">Food</option>
                                <option value="gas">Gas</option>
                                <option value="rent">Rent</option>
                                <option value="office_supplies">Office Supplies</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Expense</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
@endsection
@section('scripts')

<script>
    $(document).ready(function() {
        // Ensure the event triggers correctly
        $('#editExpenseModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var id = button.data('id'); // Extract data-id attribute
            var amount = button.data('amount'); // Extract data-amount attribute
            var note = button.data('note'); // Extract data-note attribute
            var category = button.data('category'); // Extract data-category attribute

            // Populate modal fields
            $('#expense_id').val(id);
            $('#edit_amount').val(amount);
            $('#edit_note').val(note);
            $('#edit_category').val(category);

            // Debugging: Ensure values are being captured
            console.log(id, amount, note, category);
        });
    });
</script>
@endsection
