<?php

namespace App\Http\Controllers\Finance;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Models\Finance;
use App\Models\DeliveryDetail;


class ProductController extends Controller
{
    public function create($supplierId = null)
    {
        // Get the suppliers to populate the select field
        $supplier = Supplier::findOrFail($supplierId);

        // If a supplier_id is provided, pre-select it in the form
        return view('finances.products.create', compact('supplier'));
    }


    public function store(Request $request)
    {

        $request->validate([
            'product_name' => 'required|string|max:255',
            'item_code' => 'required|string|max:50|unique:products,item_code',
            'unit_price' => 'required|numeric',
            'supplier_id' => 'required|exists:suppliers,id',
            'finance_id' => 'required|exists:finances,id', // Make sure finance_id is provided
            'quantity' => 'required|numeric|min:1',
            'unit' => 'required|in:case,pc,sub_case',
        ]);

        $product = Product::create([
            'product_name' => $request->product_name,
            'item_code' => $request->item_code,
            'unit_price' => $request->unit_price,
            'supplier_id' => $request->supplier_id,
            'unit' => $request->unit,
            'qty_per_unit' => $request->qty_per_unit,
            'barcode' => $request->barcode,
        ]);


        DeliveryDetail::create([
            'product_id' => $product->id,
            'unit_price' => $product->unit_price,
            'amount' => $product->unit_price * $request->quantity,
            'quantity' => $request->quantity, // Save quantity
            'finance_id' => $request->finance_id, // Associate with the finance entry
        ]);

        // Redirect back to the delivery details page with success message
        return redirect(url('finances/deliveries/details/'. $request->finance_id))
                ->with('success', 'Product added and delivery detail created successfully!');

    }

}
