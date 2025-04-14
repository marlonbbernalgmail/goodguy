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


    public function index()
    {
        $finances = Finance::select('batch_date')
            ->where('category', 'deliveries')
            ->groupBy('batch_date')
            ->orderBy('batch_date', 'desc')
            ->paginate(20);

        foreach ($finances as $finance) {
            $finance->total_amount = Finance::where('batch_date', $finance->batch_date)
                ->where('category', 'deliveries')
                ->sum('amount');
        }

        $suppliers = Supplier::orderBy('name')->get();

        return view('finances.deliveries-by-dates', compact('finances', 'suppliers'));
    }

    public function byDates($batchDate)
    {
        $finances = Finance::where('batch_date', $batchDate)
            ->where('category', 'deliveries')
            ->with(['deliveryDetails', 'deliveryDetails.product'])
            ->orderBy('created_at', 'asc')
            ->get();
    
        $totalFromDeliveryDetails = $finances->sum(function($finance) {
            return $finance->deliveryDetails->sum('amount');
        });
    
        return view('finances.deliveries', compact('finances', 'batchDate', 'totalFromDeliveryDetails'));
    }

    public function storeDelivery(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'batch_date' => 'required|date'
        ]);

        $batchDate = Carbon::parse($request->batch_date)->format('Ymd');

        $finance = Finance::create([
            'amount' => $request->amount,
            'type' => 'out',
            'category' => 'deliveries',
            'batch_date' => $batchDate,
            'supplier_id' => $request->supplier_id,
        ]);

        return redirect(url('finances/deliveries/details/'. $finance->id))
            ->with('success', 'Delivery added successfully!');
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

    
    public function storeByBarCode(Request $request, $financeId)
    {
        $request->validate([
            'barcode' => 'required',
            'supplier_id' => 'required|exists:suppliers,id'
        ]);

        $qty = 1;
        

        $finance = Finance::findOrFail($financeId);

        $product = Product::where('barcode', $request->barcode)
            ->where('supplier_id', $request->supplier_id)
            ->first();

            if ($product) {
                DeliveryDetail::create([
                    'product_id' => $product->id,
                    'unit_price' => $product->unit_price,
                    'finance_id' => $finance->id,
                    'quantity' => $qty,
                    'amount' => $product->unit_price * $qty,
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

        $finance = Finance::findOrFail($financeId);
        $deliveryDetails = $finance->deliveryDetails;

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


    private function updateExistingEconosaveItem($econosaveItem, $detail, $product)
    {

        $detailUnitPrice = ($detail->unit_price / $product->qty_per_unit) * $product->bundle;
        $finalUnitPrice = $detailUnitPrice * 1.05;
        $markUp = $finalUnitPrice - $detailUnitPrice;
        if($econosaveItem->is_price_locked == 'false'){
            $econosaveItem->item_price = $finalUnitPrice;
            $econosaveItem->mark_up = $markUp;
        }
        $econosaveItem->bundle = $product->bundle;
        $econosaveItem->supplier_id = $product->supplier_id;
        $econosaveItem->sup_price = $detailUnitPrice;
        $econosaveItem->save();

        $econosaveItemStock = $econosaveItem->stock;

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
        $detailUnitPrice = ($detail->unit_price / $product->qty_per_unit) * $product->bundle;
        $econosaveItem->item_name = $product->product_name;
        $econosaveItem->barcode = $product->barcode;
        $econosaveItem->item_price = $detailUnitPrice * 1.05; // 5% added to unit_price
        $econosaveItem->mark_up = $econosaveItem->item_price - $detailUnitPrice;
        $econosaveItem->supplier_id = $product->supplier_id; // Set supplier_id
        $econosaveItem->bundle = $product->bundle; // Set bundle to 1
        $econosaveItem->save();

        // Create a new econosave_item_stock entry
        $econosaveItemStock = new \App\Models\EconosaveItemStock();
        $econosaveItemStock->supplier_id = $product->supplier_id;
        $econosaveItemStock->count = $detail->quantity;
        $econosaveItemStock->stock_name = $product->product_name;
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
    
        // Skip the first row (headers) and loop through each row in the CSV file
        $header = fgetcsv($fileHandle); // Read header row
        while (($row = fgetcsv($fileHandle)) !== false) {
            // Assuming CSV column contains 'item_code' in the first column
            $itemCode = $row[0];  // Item code in the first column

            // Skip processing if item_code is empty
            if (empty($itemCode)) {
                continue;
            }
            
            $productName = $row[1] ?? null; // Product name in the second column (optional)
            $unitPrice = $row[2] ?? 0; // Unit price in the third column (optional)
            $totalPaid = $row[3] ?? 0; // Total paid (amount) in the fourth column (optional)
            $qty = $row[4] ?? null; // Quantity in the fifth column (optional)
            $unit = $row[5] ?? 'pc'; // Default unit is 'pc' if not provided
            $qtyPerUnit = $row[6] ?? 1; // Default to 1 if not provided or invalid
            $bundle = $row[7] ?? 1; // Default to 1 if not provided or invalid
            $barcode = $row[9] ?? null; // Barcode in the correct index (9)
    
            // Ensure qty_per_unit is a valid integer, default to 1 if invalid
            $qtyPerUnit = is_numeric($qtyPerUnit) && (int)$qtyPerUnit > 0 ? (int)$qtyPerUnit : 1;
    
            // Ensure bundle is a valid number, default to 1 if invalid
            $bundle = is_numeric($bundle) && (float)$bundle > 0 ? (float)$bundle : 1;
    
            // Validate and ensure the unit is a valid value
            $validUnits = ['case', 'pc', 'sub_case'];
            $unit = in_array(strtolower(trim($unit)), $validUnits) ? strtolower(trim($unit)) : 'pc'; // Default to 'pc' if invalid
    
            // Check if the product exists for the given supplier using the item_code
            $product = Product::where('item_code', $itemCode)->where('supplier_id', $supplierId)->first();
    
            // If product does not exist, insert it into the products table
            if (!$product) {
                // Insert the new product with item_code only (other fields can be null)
                $product = Product::create([
                    'item_code' => $itemCode,
                    'product_name' => $productName,
                    'unit_price' => $unitPrice,
                    'unit' => $unit, 
                    'qty_per_unit' => $qtyPerUnit,
                    'bundle' => $bundle,
                    'barcode' => $barcode,
                    'supplier_id' => $supplierId,
                ]);
                $unitPriceChanged = false;
            } else {
                // If product exists, check if the unit price has changed or if we only have the item_code
                $unitPriceChanged = $product->unit_price != $unitPrice;
    
                // Update unit_price if a new price is provided
                if ($unitPrice && $unitPriceChanged) {
                    $product->unit_price = $unitPrice;
                    $product->save();
                }

                $unit = $product->unit;
                $qtyPerUnit = $product->qty_per_unit;
                $bundle = $product->bundle;
                $barcode = $product->barcode;

            }
    
            // Calculate SRP (Sales Recommended Price)
            $srp = ($product->unit_price / $qtyPerUnit) * $bundle * 1.05;

            // Ensure numeric values and prevent division errors
            $totalPaid = floatval($totalPaid);
            $unitPrice = floatval($product->unit_price);

            if ($totalPaid > 0 && $unitPrice > 0) {
                $qty = round($totalPaid / $unitPrice);
            } else {
                $qty = 0;  // Default if values invalid
            }
    
            // Store item code, product name, unit price, and existence status in the array
            $items[] = [
                'item_code' => $itemCode,
                'product_name' => $product->product_name ?? 'Not Found',
                'unit_price' => $product->unit_price,
                'total_paid' => $totalPaid,  // Store the total paid (amount)
                'srp' => $srp,  // Add SRP calculation
                'unit' => $unit,
                'qty' => $qty,
                'qty_per_unit' => $qtyPerUnit,  // Ensure valid qty_per_unit
                'bundle' => $bundle, // Ensure valid bundle
                'barcode' => $barcode,  // Make sure barcode is passed
                'unit_price_changed' => $unitPriceChanged, // Track if unit price has changed
            ];
        }
    
        // Close the CSV file after processing
        fclose($fileHandle);
    
        // Pass the item codes, product names, unit prices, total_paid (amount), and existence status to the view
        return view('finances.bulk-upload', compact('items', 'supplierId', 'financeId'));
    }
    
    

    public function bulkSave(Request $request)
    {

        // Get supplier and finance IDs from the request
        $supplierId = $request->input('supplier_id');
        $financeId = $request->input('finance_id');
        
        // Loop through each item and save/update the delivery details
        foreach ($request->input('item_codes') as $index => $itemCode) {
            $unitPrice = $request->input('unit_prices.' . $index);
            $quantity = $request->input('qty.' . $index);
            $totalPaid = $request->input('total_paid.' . $index);


            // Skip empty item codes, quantities, or unit prices
            if (empty($itemCode) || empty($quantity) || empty($unitPrice)) {
                continue;  // Skip this row if any required field is missing
            }

            // ... rest of the loop
    
            // Find the product by item code and supplier_id (since we already created products previously)
            $product = Product::where('item_code', $itemCode)
                ->where('supplier_id', $supplierId)
                ->first();
                // pre($unitPrice);
            // pre($product->toArray());
            if (!$product) {
                // Skip this row if the product doesn't exist in the products table
                continue;
            }
    
            // Create or update the delivery details entry
            DeliveryDetail::updateOrCreate(
                [
                    'finance_id' => $financeId,
                    'product_id' => $product->id,
                ],
                [
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'amount' => $totalPaid
                ]
            );
        }
    
        // Redirect to the delivery details page
        return redirect(url('finances/deliveries/details/' . $financeId))
            ->with('success', 'Delivery details have been successfully saved/updated.');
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
    

    public function update(Request $request){

        $detail = DeliveryDetail::find($request->id);

        switch($request->field){
            case "barcode":
                $detail->product->barcode = $request->value;
                $detail->product->save();
                break;
            case 'product_name':
                $detail->product->product_name = $request->value;
                $detail->product->save();
                break;
            case 'quantity':
                $detail->quantity = $request->value;
                $detail->amount = $detail->unit_price  * $request->value;
                $detail->save();
                break;
            case 'unit_price':
                    $qty = $detail->quantity ? $detail->quantity : 1;
                    $qtyPerUnit = $detail->product->qty_per_unit ?? 1;
                    $value = $request->value;
                    $detail->quantity = $qty;
                    $detail->unit_price = $value;
                    $detail->amount = $value * $qty;
                    $detail->product->qty_per_unit = $qtyPerUnit;
                    $detail->product->unit_price = $value;
                    $detail->save();
                    $detail->product->save();
                break;
            case 'qty_per_unit':
                $detail->product->qty_per_unit = $request->value;
                $detail->product->save();
                break;
            case 'bundle':
                    $detail->product->bundle = $request->value;
                    $detail->product->save();
                break;
        }

        if(in_array($request->field, ['amount', 'quantity'])){
            $detail->{$request->field} = $request->value;
            $detail->save();
        }

        $srp = number_format(($detail->unit_price / $detail->product->qty_per_unit) * $detail->product->bundle * 1.05, 2);
        $detail->load('product');

        return response()->json(['success' => true, 'data' => $detail, 'srp' => $srp]);

    }

}