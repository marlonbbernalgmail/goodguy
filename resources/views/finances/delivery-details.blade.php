@extends('finances.master')

@section('title', 'Delivery Details')

@section('content')
    <div class="mt-5">
        <h1>Delivery Details</h1>

        <!-- Direct Add by Barcode Input -->
        @if(!$finance->stocks_updated)
        <form id="barcodeForm" method="POST" action="{{ url('finances/deliveries/details/' . $finance->id . '/storeByBarCode') }}">
            @csrf
            <div class="mb-3">
                <label for="barcodeInput" class="form-label">Add Item by Barcode</label>
                <input type="text" id="barcodeInput" name="barcode" class="form-control" placeholder="Scan barcode and press Enter" autofocus>
                <input type="hidden" name="quantity" value="1">
                <input type="hidden" name="supplier_id" value="{{ $finance->supplier_id }}">
                <input type="hidden" name="finance_id" value="{{ $finance->id }}">
            </div>
        </form>
        @endif

        <!-- Display delivery details -->
        <div class="card p-4 mb-4">
            <h3>Delivery Information</h3>

            <h3>Items</h3>

            <!-- Display error message -->
            @if ($errors->has('barcode'))
                <div class="alert alert-danger">
                    {{ $errors->first('barcode') }}
                </div>
            @endif

            <!-- Make the table scrollable horizontally -->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>SRP</th>  
                            <th>Unit Price</th>
                            <th>Bundle</th>
                            <th>Item Code</th>
                            <th>Barcode</th>
                            <th>Qty</th>
                            <th>Qty Per Unit</th>
                            <th>Total</th>
                            @if(!$finance->stocks_updated)
                                <th>Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($deliveryDetails as $detail)
                            <tr id="row-{{ $detail->id }}">
                                <td>
                                    <input type="text" 
                                        class="editable" 
                                        data-field="product_name" 
                                        data-id="{{ $detail->id }}" 
                                        value="{{ $detail->product->product_name }}"
                                        style="width: 100%; white-space: normal; word-wrap: break-word;">
                                </td>

                                <td>
                                    <input class="srp" style="max-width: 80px;" type="text" value="{{ number_format(($detail->unit_price / $detail->product->qty_per_unit) * $detail->product->bundle * 1.05, 2) }}" readonly>
                                    
                                </td>

                                <td>
                                    <input type="number" class="editable" data-field="unit_price" style="max-width: 80px;"
                                        value="{{ $detail->unit_price }}" data-id="{{ $detail->id }}">
                                </td>
                                <td>
                                    @if(!$finance->stocks_updated)
                                        <input type="number" class="editable" data-field="bundle" style="max-width: 60px;"
                                            value="{{ $detail->product->bundle }}" data-id="{{ $detail->id }}">
                                    @else
                                        {{ $detail->product->bundle }}
                                    @endif
                                </td>
                                <td>{{ $detail->product->item_code }}</td>
                                <td>
                                    @if(!$finance->stocks_updated)
                                        <input type="text" class="editable" data-field="barcode"
                                            value="{{ $detail->product->barcode }}" data-id="{{ $detail->id }}"
                                            style="max-width: 120px;">
                                    @else
                                        {{ $detail->product->barcode }}
                                    @endif
                                </td>
                                <td>
                                    @if(!$finance->stocks_updated)
                                        <input type="number" class="editable" data-field="quantity"
                                            value="{{ $detail->quantity }}" data-id="{{ $detail->id }}"
                                            style="max-width: 80px;">
                                    @else
                                        {{ $detail->quantity }}
                                    @endif
                                </td>
                                <td>
                                    @if(!$finance->stocks_updated)
                                        <input type="number" class="editable" data-field="qty_per_unit"
                                            value="{{ $detail->product->qty_per_unit }}" data-id="{{ $detail->id }}"
                                            style="max-width: 80px;">
                                    @else
                                        {{ $detail->product->qty_per_unit }}
                                    @endif
                                </td>
                                <td>
                                    @if(!$finance->stocks_updated)
                                        <input type="number" class="editable" data-field="amount"
                                            value="{{ $detail->amount }}" data-id="{{ $detail->id }}"
                                            style="max-width: 80px;">
                                    @else
                                        {{ $detail->amount }}
                                    @endif
                                </td>
                                @if(!$finance->stocks_updated)
                                <td>
                                    <form action="{{ url('finances/deliveries/details/'. $finance->id . '/delete/'.$detail->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                        @endforeach
                        <!-- Display Total from Delivery Details -->
                        <tr>
                            <td colspan="5" class="text-end"><strong>Total Amount</strong></td>
                            <td colspan="2"><strong>{{ number_format($totalFromDeliveryDetails, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Action Buttons Grouped at the Bottom Right -->
            <div class="d-flex justify-content-end gap-2 mt-3">
                @if(!$finance->stocks_updated)
                     
                    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addByCodeModal">Add by Code</button>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#bulkUploadModal">Bulk Upload</button>
                    <a href="{{ url('finances/deliveries/details/select-products/' . $finance->id) }}"
                        class="btn btn-info">Select Products</a>                   
                @endif
                <a href="{{ url('finances/deliveries/details/select-products/' . $finance->id) }}"
                    class="btn btn-info">Select Products</a>
                <a href="{{ url('finances/deliveries') }}" class="btn btn-secondary">Back to Deliveries</a>
            </div>
        </div>
    </div>

    <!-- Bulk Upload Modal -->
    <div class="modal fade" id="bulkUploadModal" tabindex="-1" aria-labelledby="bulkUploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ url('finances/deliveries/details/bulk-upload') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="bulkUploadModalLabel">Bulk Upload CSV</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- File Input for CSV -->
                        <div class="mb-3">
                            <label for="csv_file" class="form-label">Select CSV File</label>
                            <input type="file" id="csv_file" name="csv_file" class="form-control" required
                                accept=".csv">
                            <input type="hidden" name="supplier_id" value="{{ $finance->supplier_id }}">
                            <input type="hidden" name="finance_id" value="{{ $finance->id }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal to add item by code -->
    <div class="modal fade" id="addByCodeModal" tabindex="-1" aria-labelledby="addByCodeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ url('finances/deliveries/details/' . $finance->id . '/storeByCode') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="addByCodeModalLabel">Add Item by Code</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Item Code Input -->
                        <div class="mb-3">
                            <label for="item_code" class="form-label">Item Code</label>
                            <input type="text" id="item_code" name="item_code" class="form-control" required>
                            <input type="hidden" name="supplier_id" value="{{ $finance->supplier_id }}">
                            <input type="hidden" name="finance_id" value="{{ $finance->id }}">
                        </div>
                        <!-- Quantity Input -->
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" id="quantity" name="quantity" class="form-control" required
                                min="1" step="1">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Loop through all input elements with the "editable" class.
        document.querySelectorAll('.editable').forEach(function(input) {
            // Store the current value on focus.
            input.addEventListener('focus', function() {
                input.dataset.oldValue = input.value;
            });

            // On blur, check if the value changed; if yes, update the field.
            input.addEventListener('blur', function() {
                if (input.dataset.oldValue !== input.value) {
                    const field = input.getAttribute('data-field');
                    const value = input.value;
                    const id = input.getAttribute('data-id');
                    updateField(field, value, id);
                }
            });

            // Optional: move to the next input on Enter key press.
            input.addEventListener('keyup', function(e) {
                if (e.key === 'Enter') {
                    const nextRow = input.closest('tr').nextElementSibling;
                    if (nextRow) {
                        const nextInput = nextRow.querySelector(
                            `input[data-field="${input.getAttribute('data-field')}"]`
                        );
                        if (nextInput) {
                            nextInput.focus();
                        }
                    }
                }
            });
        });

        // Function to update the field using AJAX
        function updateField(field, value, id) {
            const url = "{{ url('finances/deliveries/details/update') }}";
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ field: field, value: value, id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Refresh the entire row with updated data.
                    updateRow(id, data.data);
                } else {
                    alert('Error updating data');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        // Function to update the row's cells with the latest data from the server.
        // Expected updatedData contains keys such as:
        // updatedData.unit_price, updatedData.quantity, updatedData.amount,
        // and updatedData.product (with product_name, bundle, barcode, qty_per_unit)
        function updateRow(id, updatedData) {
            const row = document.getElementById('row-' + id);
            if (!row || !updatedData) return;

            // Update product_name
            let productNameInput = row.querySelector('input[data-field="product_name"]');
            if (productNameInput) {
                productNameInput.value = updatedData.product.product_name;
            }

            // Update unit_price
            let unitPriceInput = row.querySelector('input[data-field="unit_price"]');
            if (unitPriceInput) {
                unitPriceInput.value = updatedData.unit_price;
            }

            // Update bundle
            let bundleInput = row.querySelector('input[data-field="bundle"]');
            if (bundleInput) {
                bundleInput.value = updatedData.product.bundle;
                let srp = row.querySelector('.srp');
                if (srp) {
                    srp.value = (updatedData.unit_price / updatedData.product.qty_per_unit) * updatedData.product.bundle * 1.05;
                }
            }

            // Update barcode
            let barcodeInput = row.querySelector('input[data-field="barcode"]');
            if (barcodeInput) {
                barcodeInput.value = updatedData.product.barcode;
            }

            // Update quantity
            let quantityInput = row.querySelector('input[data-field="quantity"]');
            if (quantityInput) {
                quantityInput.value = updatedData.quantity;
            }

            // Update qty_per_unit
            let qtyPerUnitInput = row.querySelector('input[data-field="qty_per_unit"]');
            if (qtyPerUnitInput) {
                qtyPerUnitInput.value = updatedData.product.qty_per_unit;
            }

            // Update amount
            let amountInput = row.querySelector('input[data-field="amount"]');
            if (amountInput) {
                amountInput.value = updatedData.amount;
            }
        }
    </script>
@endsection

@section('styles')
    <style>
        /* Fixed width for the columns */


        th,
        td {
            text-align: center;
        }

        /* Flexbox for aligning quantity, qty_per_unit, and amount inputs in the same row */
        .d-flex input {
            flex: 1;
            max-width: 30px;
        }
    </style>
@endsection
