@extends('finances.master')

@section('title', 'Bulk Upload - Enter Quantities')

@section('content')
    <div class="mt-5">
        <h1>Bulk Upload - Enter Quantities</h1>

        <!-- Display success or error messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Form for entering quantities -->
        <form method="POST" action="{{ url('finances/deliveries/details/bulk-save') }}">
            @csrf
            <input type="hidden" name="supplier_id" value="{{ $supplierId }}">
            <input type="hidden" name="finance_id" value="{{ $financeId }}">
        
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Item Code</th>
                        <th>Product Name</th>
                        <th>Unit Price</th>
                        <th>SRP</th>
                        <th>Quantity</th>
                        <th>Qty Per Unit</th>
                        <th>Bundle</th>
                        <th>Barcode</th>
                        <th>Total Paid (Amount)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $index => $item)
                        <tr>
                            <!-- Item Code is not editable -->
                            <td>{{ $item['item_code'] }}
                                <input type="hidden" name="item_codes[{{ $index }}]" value="{{ $item['item_code'] }}">
                            </td>
        
                            <!-- Editable Product Name -->
                            <td>
                                <input type="text" name="product_names[{{ $index }}]" value="{{ $item['product_name'] }}" class="form-control" required>
                            </td>
        
                            <!-- Editable Unit Price -->
                            <td>
                                <input type="number" name="unit_prices[{{ $index }}]" value="{{ $item['unit_price'] }}" class="form-control" min="0" step="0.01" required>
                            </td>
        
                            <!-- SRP Display (Not editable) -->
                            <td>{{ number_format($item['srp'], 2) }}</td>
        
                            <!-- Editable Quantity -->
                            <td>
                                <input type="number" name="qty[{{ $index }}]" value="{{ $item['qty'] }}" class="form-control" min="1" step="1" required>
                            </td>
        
                            <!-- Editable Qty Per Unit -->
                            <td>
                                <input type="number" name="qty_per_units[{{ $index }}]" value="{{ $item['qty_per_unit'] }}" class="form-control" min="1" step="1" required>
                            </td>
        
                            <!-- Editable Bundle -->
                            <td>
                                <input type="number" name="bundles[{{ $index }}]" value="{{ $item['bundle'] }}" class="form-control" min="1" step="1" required>
                            </td>
        
                            <!-- Editable Barcode -->
                            <td>
                                <input type="text" name="barcodes[{{ $index }}]" value="{{ $item['barcode'] }}" class="form-control" required>
                            </td>
        
                            <!-- Editable Total Paid (Amount) -->
                            <td>
                                <input type="number" name="total_paid[{{ $index }}]" value="{{ $item['total_paid'] }}" class="form-control" min="0" step="0.01" required>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        
            <div class="text-end">
                <button type="submit" class="btn btn-primary">Save Quantities</button>
            </div>
        </form>
        
    </div>
@endsection

@section('scripts')
<script>
    // Function to move to the next row's input when Enter is pressed
    document.querySelectorAll('input').forEach(function(inputField) {
        inputField.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault(); // Prevent form submission

                // Find the next input field in the next row (same column)
                let currentRow = this.closest('tr');
                let nextRow = currentRow.nextElementSibling; // Get next row

                if (nextRow) {
                    // Find the corresponding input field in the next row
                    let currentColumnIndex = Array.from(currentRow.children).indexOf(this.closest('td'));
                    let nextInput = nextRow.children[currentColumnIndex].querySelector('input');
                    
                    if (nextInput) {
                        nextInput.focus(); // Move focus to the next input field
                    }
                }
            }
        });
    });
</script>
@endsection
