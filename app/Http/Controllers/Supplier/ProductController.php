<?php
namespace App\Http\Controllers\Supplier;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;


class ProductController extends Controller
{

    public function index(Request $request, $supplierId)
    {
        $supplier = Supplier::findOrFail($supplierId);
        $query = Product::where('supplier_id', $supplierId);
    
        // Apply search if there's a query
        if ($request->has('search') && !empty($request->search)) {
            $query->where(function ($q) use ($request) {
                $q->where('product_name', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('item_code', 'LIKE', '%' . $request->search . '%');
            });
        }
    
        $products = $query->paginate(10); // Paginate with 10 products per page
    
        return view('suppliers.products', compact('products', 'supplier'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'item_code' => 'required|string|max:50|unique:products,item_code',
            'unit' => 'required|in:case,pc,sub_case',
            'unit_price' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);
    
        Product::create($request->all());
    
        return redirect()->back()->with('success', 'Product added successfully!');
    } 
    
    public function bulkUpload(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);
    
        $file = $request->file('csv_file');
        $data = array_map('str_getcsv', file($file));
        $header = array_map('trim', $data[0]); // Extract header row
        $rows = array_slice($data, 1); // Exclude header row
    
        $relevantColumns = [
            'item code' => 'item_code',
            'product name' => 'product_name',
            'unit' => 'unit',
            'unit price' => 'unit_price',
            'qty_per_unit' => 'qty_per_unit',
            'barcode' => 'barcode',
            'bundle' => 'bundle',  // Add 'bundle' column to the relevant columns
        ];
    
        $validUnits = ['case', 'pc', 'sub_case']; // Define valid values for the unit column
    
        $supplierId = $request->input('supplier_id');
        $products = [];
        $existingProducts = Product::where('supplier_id', $supplierId)
            ->pluck('item_code') // Get all existing item codes for the supplier
            ->toArray();
    
        $duplicates = 0; // Counter for duplicates
        $errors = []; // To store any errors for the user
    
        foreach ($rows as $row) {
            $row = array_combine($header, $row);
    
            // Validate and sanitize relevant columns
            $unit = strtolower(trim($row['unit'] ?? 'pc')); // Default to 'pc' if empty
            $unit = in_array($unit, $validUnits) ? $unit : 'pc'; // Ensure it's a valid unit
            $itemCode = $row['item code'] ?? null;
    
            // Skip if the product already exists
            if (in_array($itemCode, $existingProducts)) {
                $duplicates++;
                continue;
            }
    
            if (empty($itemCode) || empty($row['product name'])) {
                $errors[] = "Row with item code '$itemCode' has missing required fields.";
                continue;
            }
    
            // Add the 'bundle' field here, default to 1 if not present
            $bundle = isset($row['bundle']) ? (float)$row['bundle'] : 1; // Default to 1 if not provided
    
            $products[] = [
                'item_code' => $itemCode,
                'product_name' => $row['product name'] ?? null,
                'unit' => $unit,
                'unit_price' => $row['unit price'] ?: 0, // Default to 0 if empty
                'qty_per_unit' => $row['qty_per_unit'] ?: 1, // Default to 1 if empty
                'barcode' => $row['barcode'] ?? null, // Optional barcode column
                'supplier_id' => $supplierId, // Supplier ID from the request
                'bundle' => $bundle == 0 ? 1 : $bundle, // Include the 'bundle' column here
            ];
        }
    
        // Filter out invalid rows (e.g., missing required fields)
        $products = array_filter($products, function ($product) {
            return !empty($product['item_code']) && !empty($product['product_name']);
        });
    
        // Insert valid products into the database
        Product::insert($products);
    
        return redirect()->back()->with('success', count($products) . ' products imported successfully, excluding ' . $duplicates . ' duplicates.')->withErrors($errors);
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'item_code' => 'required|string|max:50|unique:products,item_code,' . $id,
            'product_name' => 'required|string|max:255',
            'unit' => 'required|in:case,pc,sub_case',
            'unit_price' => 'required|numeric|min:0',
            'qty_per_unit' => 'required|integer|min:1',
            'barcode' => 'nullable|string|max:255',
        ]);
    
        $product = Product::findOrFail($id);
        $product->update($request->all());
    
        return redirect()->back()->with('success', 'Product updated successfully!');
    }
    
    
        
}