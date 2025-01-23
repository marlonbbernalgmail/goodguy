<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\Product;


class SupplierController extends Controller
{

    public function index()
    {
        $suppliers = Supplier::all();
        return view('suppliers.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_code' => 'required|string|max:255|unique:suppliers,supplier_code',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:suppliers,email',
            'phone' => 'nullable|string|max:20|unique:suppliers,phone',
            'address' => 'nullable|string',
        ]);
    
        Supplier::create($request->all());
    
        return redirect()->back()->with('success', 'Supplier added successfully!');
    }  

    public function destroy($id)
    {
        // Find the supplier by ID
        $supplier = Supplier::findOrFail($id);
    
        // Delete the supplier
        $supplier->delete();
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Supplier deleted successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'supplier_code' => 'required|string|max:255|unique:suppliers,supplier_code,' . $id,
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:suppliers,email,' . $id,
            'phone' => 'nullable|string|max:20|unique:suppliers,phone,' . $id,
            'address' => 'nullable|string',
        ]);
    
        $supplier = Supplier::findOrFail($id);
        $supplier->update($request->all());
    
        return redirect()->back()->with('success', 'Supplier updated successfully!');
    }


    
}
