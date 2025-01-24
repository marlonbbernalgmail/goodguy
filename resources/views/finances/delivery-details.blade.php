<!-- resources/views/finances/delivery-details.blade.php -->
@extends('finances.master')

@section('title', 'Delivery Details')

@section('content')
    <div class="mt-5">
        <h1>Delivery Details</h1>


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
            


            <!-- Data table for the details -->
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Item Code</th>
                        <th>Barcode</th>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($deliveryDetails as $detail)
                        <tr>
                            <td>{{ $detail->product->item_code}}</td>
                            <td>{{ $detail->product->barcode}}</td>
                            <td>{{ $detail->product->product_name }}</td>
                            <td>{{ $detail->quantity }}</td>
                            <td>{{ number_format($detail->unit_price, 2) }}</td>
                            <td>{{ number_format($detail->amount, 2) }}</td>
                            <td>
                                <!-- Delete Button with confirmation -->
                                <form method="POST" action="{{ url('finances/deliveries/details/'.$finance->id.'/delete/'.$detail->id) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this delivery detail?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>                        
                        </tr>
                    @endforeach
                    <!-- Display Total from Delivery Details -->
                    <tr>
                        <td colspan="5" class="text-end"><strong>Total Amount</strong></td>
                        <td colspan="2"><strong>{{ number_format($totalFromDeliveryDetails, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>

            <!-- Display Total from Finance -->
            <div class="row">
                <div class="col-md-6 text-end"><strong>Total from Invoice received:</strong></div>
                <div class="col-md-6"><strong>{{ number_format($totalFromFinance, 2) }}</strong></div>
            </div>

            <!-- Action Buttons Grouped at the Bottom Right -->
            <div class="d-flex justify-content-end gap-2 mt-3">
                <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addByCodeModal">Add by Code</button>
                <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#bulkUploadModal">Bulk Upload</button>
                <a href="{{ url('finances/deliveries/details/select-products/'.$finance->id) }}" class="btn btn-info">Select Products</a>
                <a href="{{ url('finances/deliveries') }}" class="btn btn-secondary">Back to Deliveries</a>
            </div>

        </div>
    </div>

    <!-- Bulk Upload Modal -->
    <div class="modal fade" id="bulkUploadModal" tabindex="-1" aria-labelledby="bulkUploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ url('finances/deliveries/details/bulk-upload') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="bulkUploadModalLabel">Bulk Upload CSV</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- File Input for CSV -->
                        <div class="mb-3">
                            <label for="csv_file" class="form-label">Select CSV File</label>
                            <input type="file" id="csv_file" name="csv_file" class="form-control" required accept=".csv">
                            <input type="hidden" name="supplier_id" value="{{$finance->supplier_id}}">
                            <input type="hidden" name="finance_id" value="{{$finance->id}}">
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
    <div class="modal fade" id="addByCodeModal" tabindex="-1" aria-labelledby="addByCodeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ url('finances/deliveries/details/'.$finance->id.'/storeByCode') }}">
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
                            <input type="number" id="quantity" name="quantity" class="form-control" required min="1" step="1">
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
