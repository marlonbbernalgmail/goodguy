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
                        <th>Quantity</th>
                        <th>Exists</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $index => $item)
                        <tr>
                            <td>{{ $item['item_code'] }}</td>
                            <td>{{ $item['product_name'] }}</td>
                            <td>{{ number_format($item['unit_price'], 2) }}</td>
                            <td>
                                <input type="number" name="quantities[{{ $index }}]" class="form-control" min="1" step="1" required>
                            </td>
                            <td>
                                @if ($item['exists'])
                                    <span class="badge bg-success">Yes</span>  <!-- Green if exists -->
                                @else
                                    <span class="badge bg-danger">No</span>   <!-- Red if not exists -->
                                @endif
                            </td>
                            <input type="hidden" name="item_codes[{{ $index }}]" value="{{ $item['item_code'] }}">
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
