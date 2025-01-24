<?php

namespace App\Http\Controllers\Finance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Finance;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\EconosaveItem;
use App\Models\DeliveryDetail;
use Carbon\Carbon;


class DeliveryController extends Controller
{


    public function index(){

        // Get all finance records related to deliveries
        $finances = Finance::where('category', 'deliveries')->paginate(20);

        // For each finance record, calculate the total amount from related delivery_details
        foreach ($finances as $finance) {
            $finance->total_amount = $finance->deliveryDetails->sum('amount');
        }

        $suppliers = Supplier::all();

        return view('finances.deliveries', compact('finances', 'suppliers'));

    }


    public function storeDelivery(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);
    
        // Create the finance record for the delivery
        $finance = Finance::create([
            'amount' => $request->amount,
            'type' => 'out', // Default to 'out'
            'category' => 'deliveries', // Default to 'deliveries'
            'batch_date' => Carbon::now()->format('Ymd'),
            'supplier_id' => $request->supplier_id,
        ]);
    
        return redirect(url('finances/deliveries/details/'. $finance->id)) ->with('success', 'Delivery added successfully!');
    }

    public function showDetails($id)
    {

        $finance = Finance::findOrFail($id);

        $totalFromFinance = $finance->amount;

        $deliveryDetails = $finance->deliveryDetails;

        $totalFromDeliveryDetails = $finance->deliveryDetails->sum('amount');


        return view('finances.delivery-details', compact('finance', 'deliveryDetails', 'totalFromFinance', 'totalFromDeliveryDetails'));
    }

    public function storeByCode(Request $request, $financeId)
    {
        $request->validate([
            'item_code' => 'required',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|numeric|min:1', // Validate quantity
        ]);

        $finance = Finance::findOrFail($financeId);

        $product = Product::where('item_code', $request->item_code)
            ->where('supplier_id', $request->supplier_id)
            ->first();

        if ($product) {
            // If the product is found, create the delivery detail
            DeliveryDetail::create([
                'product_id' => $product->id,
                'unit_price' => $product->unit_price,
                'amount' => $product->unit_price * $request->quantity,
                'quantity' => $request->quantity, // Save quantity
                'finance_id' => $finance->id,
            ]);

            return redirect(url('finances/deliveries/details/'.$financeId))
                            ->with('success', 'Delivery Detail added successfully!');
        } else {

            return redirect(url('finances/products/add/'.$request->supplier_id))
                            ->with('error', 'Item code not found. Please add a new product.')
                            ->withInput();
        }
    }

    public function deleteDeliveryDetail($financeId, $detailId)
    {

        $finance = Finance::findOrFail($financeId);

        if ($finance->stocks_updated) {
            return redirect()->back()->with('info', 'Stocks have already been updated for this delivery.');
        }

        // Find the delivery detail and delete it
        $deliveryDetail = DeliveryDetail::findOrFail($detailId);
        $deliveryDetail->delete();
    
        // Redirect back with success message
        return redirect(url('finances/deliveries/details/'.$financeId))
                         ->with('success', 'Delivery Detail deleted successfully!');
    }


    // app/Http/Controllers/Finance/DeliveryController.php

    public function updateStocks($financeId)
    {
        // Fetch the finance record and related delivery details
        $finance = Finance::findOrFail($financeId);
        $deliveryDetails = $finance->deliveryDetails; // Get all delivery details related to the finance

        if ($finance->stocks_updated) {
            return redirect()->back()->with('info', 'Stocks have already been updated for this delivery.');
        }

        // Check if all delivery_details have barcodes
        foreach ($deliveryDetails as $detail) {
            if (empty($detail->product->barcode)) {
                // If a barcode is missing, return an error message and stop the process
                return redirect()->back()->withErrors(['barcode' => 'All delivery items must have a barcode before submitting.']);
            }
        }

        // Loop through each delivery detail and proceed with stock updates
        foreach ($deliveryDetails as $detail) {
            // Get the product linked to the delivery detail
            $product = $detail->product;

            // Check if the econosave_item exists by barcode
            $econosaveItem = EconosaveItem::where('barcode', $product->barcode)
            ->first();

            if ($econosaveItem) {
                // If econosave_item exists, proceed with updating item_price and stock
                $this->updateExistingEconosaveItem($econosaveItem, $detail, $product);
            } else {
                // If econosave_item does not exist, create new entries
                $this->createNewEconosaveItemAndStock($detail, $product);
            }
        }

        $finance->stocks_updated = true;
        $finance->save();

        // Redirect back to the delivery list page with a success message
        return redirect(url('finances/deliveries'))->with('success', 'Stocks updated successfully!');
    }

    /**
     * Update existing econosave_item and its stock
     */
    private function updateExistingEconosaveItem($econosaveItem, $detail, $product)
    {
        // Calculate the new unit price: unit_price divided by qty_per_unit, plus 5%
        $finalUnitPrice = ($detail->unit_price / $product->qty_per_unit) * 1.05;

        // Calculate the difference (markup) between the new price and the original price
        $markUp = $finalUnitPrice - $detail->unit_price;

        // Update the item_price, mark_up, and bundle in the econosave_items table
        $econosaveItem->item_price = $finalUnitPrice;
        $econosaveItem->mark_up = $markUp;
        $econosaveItem->bundle = 1; // Set bundle to 1
        $econosaveItem->supplier_id = $product->supplier_id; // Save the supplier_id

        // Save the updated item
        $econosaveItem->save();

        // Get the corresponding econosave_item_stock using stock_id
        $econosaveItemStock = $econosaveItem->stock; // Using the relationship

        // If the econosave_item_stock is found, update the stock count
        if ($econosaveItemStock) {
            $econosaveItemStock->count += $detail->quantity;
            $econosaveItemStock->save();
        }
    }

    /**
     * Create a new econosave_item and its stock entry if barcode doesn't exist
     */
    private function createNewEconosaveItemAndStock($detail, $product)
    {
        // Create a new econosave_item
        $econosaveItem = new \App\Models\EconosaveItem();
        $econosaveItem->item_name = $product->product_name;
        $econosaveItem->barcode = $product->barcode;
        $econosaveItem->item_price = ($detail->unit_price / $product->qty_per_unit) * 1.05; // 5% added to unit_price
        $econosaveItem->mark_up = $econosaveItem->item_price - $detail->unit_price;
        $econosaveItem->supplier_id = $product->supplier_id; // Set supplier_id
        $econosaveItem->bundle = 1; // Set bundle to 1
        $econosaveItem->save();

        // Create a new econosave_item_stock entry
        $econosaveItemStock = new \App\Models\EconosaveItemStock();
        $econosaveItemStock->supplier_id = $product->supplier_id; // Set supplier_id
        $econosaveItemStock->count = $detail->quantity; // Set initial stock count from the delivery detail
        $econosaveItemStock->stock_name = $product->product_name; // You can set this to match the stock name
        $econosaveItemStock->stock_hi = 0; // Set stock_hi if needed
        $econosaveItemStock->stock_lo = 0; // Set stock_lo if needed
        $econosaveItemStock->is_checked = 0; // Set default is_checked if needed
        $econosaveItemStock->category = $product->category ?? null; // Optionally use product category
        $econosaveItemStock->company = $product->company ?? null; // Optionally use product company
        $econosaveItemStock->save();

        // Link the newly created stock with the econosave_item
        $econosaveItem->stock_id = $econosaveItemStock->id; // Link stock_id to econosave_item
        $econosaveItem->save(); // Save the econosave_item with the linked stock
    }

    public function bulkUpload(Request $request)
    {
        // Validate the uploaded CSV file
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048', // Max size 2MB
        ]);
    
        // Get the supplier_id from the request (pass it via the form if needed)
        $supplierId = $request->input('supplier_id');
        $financeId = $request->input('finance_id');
    
        // Handle the uploaded file
        $file = $request->file('csv_file');
        
        // Open the CSV file for reading
        $fileHandle = fopen($file->getRealPath(), 'r');
    
        // Create an array to store the item codes, product names, unit prices, and existence status
        $items = [];
    
        // Loop through each row in the CSV file
        while (($row = fgetcsv($fileHandle)) !== false) {
            // Assuming CSV column contains 'item_code' in the first column
            $itemCode = $row[0];  // Item code in the first column
    
            // Check if the product exists for the given supplier
            $product = Product::where('item_code', $itemCode)->where('supplier_id', $supplierId)->first();
    
            // Store item code, product name, unit price, and existence status in the array
            if ($product) {
                $items[] = [
                    'item_code' => $itemCode,
                    'product_name' => $product->product_name,
                    'unit_price' => $product->unit_price,
                    'exists' => true,  // Product exists for this supplier
                ];
            } else {
                $items[] = [
                    'item_code' => $itemCode,
                    'product_name' => 'Not Found',
                    'unit_price' => 0,
                    'exists' => false,  // Product does not exist for this supplier
                ];
            }
        }
    
        // Close the CSV file after processing
        fclose($fileHandle);
    
        // Pass the item codes, product names, unit prices, and existence status to the view
        return view('finances.bulk-upload', compact('items', 'supplierId', 'financeId'));
    }
    
    public function bulkSave(Request $request)
    {
        // Validate the quantities
        $request->validate([
            'quantities' => 'required|array',             // Ensure that the 'quantities' field is an array
            'quantities.*' => 'required|numeric|min:1',    // Ensure that each quantity is numeric, greater than or equal to 1
        ]);
    
        // Loop through each item code and quantity
        foreach ($request->quantities as $index => $quantity) {
            $itemCode = $request->item_codes[$index];
    
            // Find the product by item_code (barcode)
            $product = Product::where('item_code', $itemCode)->where('supplier_id', $request->supplier_id)->first();
    
            if ($product) {
                // Create a new delivery detail
                DeliveryDetail::create([
                    'finance_id' => $request->input('finance_id'), // Make sure you pass finance_id if needed
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->unit_price,  // Use unit price from the product
                    'amount' => $quantity * $product->unit_price,  // Calculate the total amount
                ]);
            }
        }
    
        // Redirect back with a success message /finances/deliveries/details/4
        return redirect(url('finances/deliveries/details/'. $request->input('finance_id')))
                ->with('success', 'Quantities save successfully!');

    }
    
    public function selectProducts($financeId)
    {

        $finance = Finance::findOrFail($financeId);
        
        $products = Product::where('supplier_id', $finance->supplier_id)->get();
    
        return view('finances.select-products', compact('products', 'financeId'));
    }
    
    public function addSelectedProducts(Request $request)
    {
 
        $request->validate([
            'product_ids' => 'required|array',
            'quantities' => 'required|array',
            'quantities.*' => 'required|numeric|min:1',
        ]);
    
        // Loop through each selected product and quantity
        foreach ($request->product_ids as $index => $productId) {
            $product = Product::findOrFail($productId);
            $quantity = $request->quantities[$index];
    
            // Calculate the total amount for the product
            $amount = $product->unit_price * $quantity;
    
            // Create a new delivery detail for each selected product
            DeliveryDetail::create([
                'finance_id' => $request->input('finance_id'),
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->unit_price,
                'amount' => $amount,
            ]);
        }
    
        // Redirect back to the delivery details page with the updated data
        return redirect()->to('finances/deliveries/details/'.$request->input('finance_id'))
            ->with('success', 'Selected products added to delivery details!');
    }
    

}