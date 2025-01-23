<!-- resources/views/finances/products/create.blade.php -->

@extends('finances.master')

@section('title', 'Add New Product')

@section('content')
    <div class="mt-5">
        <h1>Add New Product for {{$supplier->name}}</h1>

        <form method="POST" action="{{ url('finances/products/store') }}">
            @csrf

            <div class="mb-3">
                <label for="item_code" class="form-label">Item Code</label>
                <input type="text" id="item_code" name="item_code" class="form-control" value="{{ old('item_code') }}" required >
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="text" id="quantity" name="quantity" class="form-control" value="{{ old('quantity') }}" required >
            </div>
    
            <div class="mb-3">
                <label for="product_name" class="form-label">Product Name</label>
                <input type="text" id="product_name" name="product_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="unit_price" class="form-label">Unit Price</label>
                <input type="number" id="unit_price" name="unit_price" class="form-control" required step="0.01">
                <input type="hidden" name="supplier_id" value="{{ old('supplier_id') }}">
                <input type="hidden" name="finance_id" value="{{ old('finance_id') }}">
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
                <label for="qty_per_unit" class="form-label">Qty/Unit</label>
                <input type="number" id="qty_per_unit" name="qty_per_unit" class="form-control" >
            </div>

            <div class="mb-3">
                <label for="barcode" class="form-label">Barcode</label>
                <input type="number" id="barcode" name="barcode" class="form-control" >
            </div>

            <input type="hidden" name="supplier_id" value="{{$supplier->id}}">

            <button type="submit" class="btn btn-primary">Add Product</button>
        </form>
    </div>
@endsection
