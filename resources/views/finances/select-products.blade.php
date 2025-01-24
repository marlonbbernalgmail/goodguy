@extends('finances.master')

@section('title', 'Select Products for Delivery')

@section('content')
    <div class="mt-5">
        <h1>Select Products for Delivery</h1>

        <!-- Form for selecting products -->
        <form method="POST" action="{{ url('finances/deliveries/details/add-selected-products') }}" id="bulkUploadForm">
            @csrf

            <!-- Hidden field to pass the finance ID -->
            <input type="hidden" name="finance_id" value="{{ $financeId }}">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Select</th>
                        <th>Item Code</th>
                        <th>Product Name</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" class="product-checkbox">
                            </td>
                            <td>{{ $product->item_code }}</td>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ number_format($product->unit_price, 2) }}</td>
                            <td>
                                <input type="number" name="quantities[]" class="form-control quantity-input" min="1" step="1" data-product-id="{{ $product->id }}" disabled>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">Add Selected Products</button>
            </div>
        </form>

        <div class="text-end mt-3">
            <a href="{{ url('finances/deliveries/details/'.$financeId) }}" class="btn btn-secondary">Back to Delivery Details</a>
        </div>
    </div>

    <!-- JavaScript to Enable/Disable Quantity Inputs Based on Checkbox Selection -->
    <script>
        document.querySelectorAll('.product-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                const quantityInput = this.closest('tr').querySelector('.quantity-input');
                
                if (this.checked) {
                    quantityInput.disabled = false; // Enable quantity input if checked
                } else {
                    quantityInput.disabled = true; // Disable quantity input if unchecked
                }
            });
        });

        // Form submission validation
        document.getElementById('bulkUploadForm').addEventListener('submit', function(event) {
            let valid = true;

            // Check if quantities are filled for selected products
            document.querySelectorAll('.product-checkbox').forEach((checkbox, index) => {
                const quantityInput = checkbox.closest('tr').querySelector('.quantity-input');

                if (checkbox.checked && quantityInput.value.trim() === "") {
                    valid = false;
                    quantityInput.setCustomValidity("This field is required for selected products.");
                } else {
                    quantityInput.setCustomValidity(""); // Reset the custom validity
                }
            });

            // If any validation fails, prevent form submission
            if (!valid) {
                event.preventDefault();
                alert("Please fill in the quantities for selected products.");
            }
        });
    </script>
@endsection
