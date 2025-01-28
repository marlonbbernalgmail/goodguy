@extends('suppliers.master')

@section('content')
    <div class="container">
        <h1>Products for Supplier: {{ $supplier->name }}</h1>

        <!-- Add Product Button -->
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addProductModal">
            Add Product
        </button>

        <!-- Bulk Upload Button -->
        <button class="btn btn-secondary mb-3" data-bs-toggle="modal" data-bs-target="#bulkUploadModal">
            Bulk Upload (CSV)
        </button>


        <!-- Search Form -->
        <form action="{{ url('/suppliers/' . $supplier->id . '/products') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search by product name or item code"
                    value="{{ request('search') }}">
                <button class="btn btn-primary" type="submit">Search</button>
            </div>
        </form>


        <!-- Products Table -->
        @if ($products->isEmpty())
            <p>No products available for this supplier.</p>
        @else
            <!-- Products Table -->
            <!-- Products Table -->
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item Code</th>
                        <th>Product Name</th>
                        <th>SRP</th>
                        <th>Unit</th>
                        <th>Unit Price</th>
                        <th>Qty Per Unit</th>
                        <th>Barcode</th>
                        <th>Bundle</th> <!-- Add this column -->
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->item_code }}</td>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ number_format((($product->unit_price / $product->qty_per_unit) * $product->bundle) * 1.05, 2) }}</td>
                            <td>{{ $product->unit }}</td>
                            <td>{{ $product->unit_price }}</td>
                            <td>{{ $product->qty_per_unit }}</td>
                            <td>{{ $product->barcode }}</td>
                            <td>{{ $product->bundle }}</td> <!-- Display the bundle value -->
                            <td>
                                <!-- Edit Button -->
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editProductModal" data-id="{{ $product->id }}"
                                    data-item_code="{{ $product->item_code }}"
                                    data-product_name="{{ $product->product_name }}" data-unit="{{ $product->unit }}"
                                    data-unit_price="{{ $product->unit_price }}"
                                    data-qty_per_unit="{{ $product->qty_per_unit }}"
                                    data-barcode="{{ $product->barcode }}" data-bundle="{{ $product->bundle }}">
                                    <!-- Include bundle value in edit modal -->
                                    Edit
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>


            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Bulk Upload Modal -->
    <div class="modal fade" id="bulkUploadModal" tabindex="-1" aria-labelledby="bulkUploadLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bulkUploadLabel">Bulk Upload Products</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('/suppliers/products/bulk-upload') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="supplier_id" value="{{ $supplier->id }}">
                        <div class="mb-3">
                            <label for="csv_file" class="form-label">Upload CSV</label>
                            <input type="file" class="form-control" id="csv_file" name="csv_file" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Product Modal -->
<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ url('/suppliers/products/store') }}" method="POST">
                @csrf
                <input type="hidden" name="supplier_id" value="{{ $supplier->id }}">
                <div class="modal-header">
                    <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="product_name" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="product_name" name="product_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="item_code" class="form-label">Item Code</label>
                        <input type="text" class="form-control" id="item_code" name="item_code" required>
                    </div>
                    <div class="mb-3">
                        <label for="unit" class="form-label">Unit</label>
                        <select class="form-control" id="unit" name="unit" required>
                            <option value="case">Case</option>
                            <option value="pc">Piece</option>
                            <option value="sub_case">Sub Case</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="unit_price" class="form-label">Unit Price</label>
                        <input type="number" step="0.01" class="form-control" id="unit_price" name="unit_price" required>
                    </div>
                    <div class="mb-3">
                        <label for="barcode" class="form-label">Barcode</label>
                        <input type="text" class="form-control" id="barcode" name="barcode">
                    </div>
                    <div class="mb-3">
                        <label for="bundle" class="form-label">Bundle</label>
                        <input type="number" step="0.01" class="form-control" id="bundle" name="bundle" value="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editProductForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit_product_id" name="id">
                    <div class="mb-3">
                        <label for="edit_item_code" class="form-label">Item Code</label>
                        <input type="text" class="form-control" id="edit_item_code" name="item_code" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_product_name" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="edit_product_name" name="product_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_unit" class="form-label">Unit</label>
                        <select class="form-control" id="edit_unit" name="unit" required>
                            <option value="case">Case</option>
                            <option value="pc">Piece</option>
                            <option value="sub_case">Sub Case</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_unit_price" class="form-label">Unit Price</label>
                        <input type="number" step="0.01" class="form-control" id="edit_unit_price" name="unit_price" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_qty_per_unit" class="form-label">Qty Per Unit</label>
                        <input type="number" class="form-control" id="edit_qty_per_unit" name="qty_per_unit" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_barcode" class="form-label">Barcode</label>
                        <input type="text" class="form-control" id="edit_barcode" name="barcode">
                    </div>
                    <div class="mb-3">
                        <label for="edit_bundle" class="form-label">Bundle</label>
                        <input type="number" step="0.01" class="form-control" id="edit_bundle" name="bundle" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>



    <script>
const editProductModal = document.getElementById('editProductModal');
editProductModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;

    // Get data attributes from the button
    const id = button.getAttribute('data-id');
    const itemCode = button.getAttribute('data-item_code');
    const productName = button.getAttribute('data-product_name');
    const unit = button.getAttribute('data-unit');
    const unitPrice = button.getAttribute('data-unit_price');
    const qtyPerUnit = button.getAttribute('data-qty_per_unit');
    const barcode = button.getAttribute('data-barcode');
    const bundle = button.getAttribute('data-bundle');  // Add this line to get the bundle value

    // Populate modal fields
    document.getElementById('edit_product_id').value = id;
    document.getElementById('edit_item_code').value = itemCode;
    document.getElementById('edit_product_name').value = productName;
    document.getElementById('edit_unit').value = unit;
    document.getElementById('edit_unit_price').value = unitPrice;
    document.getElementById('edit_qty_per_unit').value = qtyPerUnit;
    document.getElementById('edit_barcode').value = barcode;
    document.getElementById('edit_bundle').value = bundle;  // Populate the bundle field

    // Update the form action
    const form = document.getElementById('editProductForm');
    form.action = `/suppliers/products/${id}/edit`;
});

    </script>

@endsection
