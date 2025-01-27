<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\EconosaveItemStock;
use App\Models\CashOnhand;
use App\Models\DeliveryOrder;
use App\Models\Batch;
use App\Models\Customer;
use App\Models\BatchCustomer;
use App\Models\DeliveryProduct;
use App\Models\EconosaveItem;
use App\Models\GroceryTransaction;
use App\Models\GroceryTransactionItem;
use App\Services\UpdateStockServices;



class DeliveryController extends Controller
{

    protected UpdateStockServices $updateStocks;

    public function __construct(UpdateStockServices $updateStocks)
    {
        $this->updateStocks = $updateStocks;
    }

    public function home(){

        return view('delivery.home');

    }

    public function batch(Request $request){

        $batch = Batch::find($request->batchId);

        $customers = Customer::all();

        $batchCustomers = BatchCustomer::join('econosave_customers','econosave_customers.id','=','batch_customers.customer_id')
            ->where('batch_customers.batch_id', $request->batchId)
            ->select('econosave_customers.name', 'batch_customers.batch_id', 'batch_customers.customer_id','batch_customers.id')
            ->get();

        return view('delivery.batch',compact('batch','customers','batchCustomers'));

    }

    public function addCustomer(Request $r){

        $batch = Batch::findOrFail($r->batch_id);

        if($batch->locked){
            return redirect()->back();
        }        

        BatchCustomer::firstOrCreate([
            'batch_id' => $r->batch_id,
            'customer_id' => $r->customer_id,
        ], 
        [
            'batch_id' => $r->batch_id,
            'customer_id' => $r->customer_id,
            'customer_name' => $r->customer_name
        ]);

        return redirect()->to('/delivery/batch?batchId=' . $r->batch_id );

    }


    public function newBatch(){
        $batch = Batch::create([
            'name' => Carbon::now()->timezone('Asia/Manila')->format('Ymd:his')
        ]);

        return redirect()->to('/delivery/batch?batchId=' . $batch->id );
    }

    public function createOrder($id)
    {

        $batchCustomers = BatchCustomer::join('econosave_customers','econosave_customers.id','=','batch_customers.customer_id')
            ->join('econosave_batches', 'econosave_batches.id', '=', 'batch_customers.batch_id')
            ->where('batch_customers.id', $id)
            ->select('econosave_customers.name', 'batch_customers.batch_id', 'batch_customers.customer_id','econosave_batches.name as batch_name', 'is_special')
            ->first();

        $orders = DeliveryOrder::join('econosave_items','econosave_items.id','product_id')
                    ->where('batch_customer_id', $id)
                    ->select('econosave_items.item_name','qty','sub_total', 'econosave_items.item_price', 'delivery_price','cage','delivery_orders.id')
                    ->get();

        // Group by cage and sum the qty for each cage
        $cageCounts = $orders->groupBy('cage')
            ->map(function ($group) {
                return $group->sum('qty'); // Sum the qty for each cage type
            });

        return view('delivery.createOrder',[
            'batch_name' => $batchCustomers->batch_name,
            'batch_id' => $batchCustomers->batch_id,
            'customer_name' => $batchCustomers->name,
            'batch_customer_id' => $id,
            'is_special' => $batchCustomers->is_special,
            'orders' => $orders,
            'cageCounts' => $cageCounts     
        ]);

    } 
    
    public function addCustomerOrder(Request $request){

        $batch = Batch::findOrFail($request->batch_id);

        if($batch->locked){
            return redirect()->back();
        }

        $input = $request->input('barcode');
    
        // Initialize default values
        $qty = 1; // Default quantity
        $barcode = trim($input);
    
        // Check if the input contains the '@' symbol
        if (strpos($input, '@') !== false) {
            [$qty, $barcode] = explode('@', $input, 2);
    
            // Convert qty to a float and sanitize barcode
            $qty = (float) $qty;
            $barcode = trim($barcode);
    
        }

        $item = EconosaveItem::where('barcode', $barcode)->first();

        
        if($item){

            $itemPrice = ($request->is_special == 1) 
                ? $item->item_price 
                : ($item->delivery_price ?? $item->item_price);

            // Find the order or create a new instance
            $order = DeliveryOrder::firstOrNew(
                [
                    'batch_customer_id' => $request->batch_customer_id,
                    'product_id' => $item->id,
                ]
            );

            // Update the quantity and subtotal
            $order->qty = ($order->exists ? $order->qty : 0) + $qty;
            $order->sub_total = $order->qty * $itemPrice;

            // Save the record
            $order->save();

        }
    
        return redirect()->back();

    }

    public function updateSpecialStatus(Request $request){

        $batch = Batch::findOrFail($request->batch_id);

        if($batch->locked){
            return redirect()->back();
        }

        $batchCustomerId = $request->input('batch_customer_id');
        $isSpecial = $request->input('is_special');
    
        // Update the is_special status in the database
        BatchCustomer::where('id', $batchCustomerId)
            ->update(['is_special' => $isSpecial]);

        $orders = DeliveryOrder::join('econosave_items','econosave_items.id','product_id')
            ->where('batch_customer_id', $batchCustomerId)
            ->select('econosave_items.item_name','qty','sub_total', 'econosave_items.item_price', 'delivery_price')
            ->get();


        $priceColumn = $isSpecial 
            ? 'econosave_items.item_price' 
            : 'COALESCE(econosave_items.delivery_price, econosave_items.item_price)';

        DB::table('delivery_orders')
            ->join('econosave_items', 'econosave_items.id', '=', 'delivery_orders.product_id')
            ->where('delivery_orders.batch_customer_id', $batchCustomerId) // Condition from joined table
            ->update([
                'delivery_orders.sub_total' => DB::raw("delivery_orders.qty * $priceColumn") // Update with joined column
            ]);        

    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Special status updated successfully!');

    }

    public function batchOrdersSummary($batchId){

        $orders = DeliveryOrder::join('econosave_items', 'econosave_items.id', '=', 'product_id')
        ->join('batch_customers', 'batch_customers.id', '=', 'delivery_orders.batch_customer_id')
        ->where('batch_customers.batch_id', $batchId)
        ->groupBy('econosave_items.id', 'econosave_items.item_name', 'econosave_items.cage') // Include cage in GROUP BY
        ->select(
            'econosave_items.item_name',
            'econosave_items.cage',
            DB::raw('SUM(qty) as total_qty'),
            DB::raw('SUM(delivery_orders.sub_total) as sub_total')
        )
        ->get();
    
        $totalAmount = $orders->sum('sub_total');

        // Group by cage and sum the qty for each cage
        $cageCounts = $orders->filter(function ($order) {
                return !empty($order->cage);
            })->groupBy('cage')
            ->map(function ($group) {
                return $group->sum('total_qty'); // Sum the quantities for each cage
            });

        return view('delivery.batchOrdersSummary', compact('orders','cageCounts','batchId', 'totalAmount'));
    }


    public function index(){

        $batches = DB::table('delivery_orders')
            ->join('batch_customers', 'batch_customers.id', '=', 'delivery_orders.batch_customer_id')
            ->join('econosave_batches', 'econosave_batches.id', '=', 'batch_customers.batch_id')
            ->select('econosave_batches.name','batch_customer_id as id', DB::raw('SUM(delivery_orders.sub_total) AS total'))
            ->where('delivery_orders.is_paid', 0)
            ->groupBy('econosave_batches.id','econosave_batches.name', 'delivery_orders.batch_customer_id')
            ->get();

        return view('delivery.index', ['batches' => $batches]);

    }

    public function save(Request $request){
        $orders = DeliveryOrder::join('delivery_products', 'delivery_products.id', '=', 'delivery_orders.product_id')
            ->where('batch_customer_id', $request->id)->get();
        $total_sales = 0;
        foreach($orders as $order){
            $stock = EconosaveItemStock::where('id', $order->stock_id)->first();
            if($stock){
                $stock->count -= $order->qty;
                $stock->update();
            }
            $total_sales += $order->sub_total;
            DeliveryOrder::where('batch_customer_id',$order->batch_customer_id)->update([
                'is_paid' => 1
            ]);
        }
        CashOnhand::create(
            [
                'amount' => $total_sales,
                'from' => 'sales',
                'batch_date' => Carbon::now()->format('Ymd')
            ]
        );
        return redirect()->back();
    }

    public function batches()
    {
        // Retrieve batches that are not completed and limit to the last 10
        $batches = Batch::where('is_completed', 'no')
            ->orderBy('id', 'DESC')
            ->limit(10)
            ->get();
    
        // Calculate total for each batch and format batch name
        foreach ($batches as $batch) {

            $batch->formatted_batch_name = Carbon::createFromFormat('Ymd:His', $batch->name)
                ->format('F j, Y g:i A'); 
    
            $batch->total_amount = DeliveryOrder::whereIn('batch_customer_id', function($query) use ($batch) {
                    $query->select('id')->from('batch_customers')->where('batch_id', $batch->id);
                })
                ->sum('sub_total');

            // Get cage counts for the batch (S: 1, B: 1.5, R: 0, PP: 0)
            $cageCounts = DeliveryOrder::join('econosave_items', 'econosave_items.id', '=', 'delivery_orders.product_id')
                ->join('batch_customers', 'batch_customers.id', '=', 'delivery_orders.batch_customer_id')
                ->where('batch_customers.batch_id', $batch->id)
                ->select('econosave_items.cage', DB::raw('SUM(delivery_orders.qty) as total_qty'))
                ->groupBy('econosave_items.cage')
                ->get()
                ->pluck('total_qty', 'cage')
                ->toArray();

            // Ensure all cage types ('S', 'B', 'R', 'PP') are included
            $batch->cage_summary = [
                'S' => $cageCounts['s'] ?? 0,
                'B' => $cageCounts['b'] ?? 0,
                'R' => $cageCounts['r'] ?? 0,
                'PP' => $cageCounts['pp'] ?? 0,
            ];
        }
    
        return view('delivery.batches', compact('batches'));
    }
    

    public function deleteBatch($id){

        $batch = Batch::findOrFail($id);
        $batch->delete();
    
        return redirect('/delivery/batches')->with('success', 'Batch deleted successfully.');

    }

    public function markCompleted($id){

        $total = 0;
        $markUp = 0;

        $deliveryOrders = DeliveryOrder::join('batch_customers', 'delivery_orders.batch_customer_id', '=', 'batch_customers.id')
            ->join('econosave_items','econosave_items.id', '=', 'delivery_orders.product_id')
            ->where('batch_customers.batch_id', $id)
            ->select('delivery_orders.qty', 'delivery_orders.sub_total','delivery_orders.is_special','econosave_items.*')
            ->get();

        $transact = GroceryTransaction::create([
            'batch_date' => Carbon::now()->format('Ymd')
        ]);

        foreach($deliveryOrders as $order){

            $price = $order->item_price;
            $mark_up = $order->mark_up * $order->qty;
            
            if(!$order->is_special && $order->delivery_price){
                $price = $order->delivery_price;
                $mark_up += ($order->delivery_price - $order->item_price) * $order->qty;
            }

            GroceryTransactionItem::create([
                'barcode' => $order->barcode,
                'transaction_id' => $transact->id,
                'item_name' => $order->item_name,
                'unit_price' => $price,
                'stock_id' => $order->stock_id,
                'bundle' => $order->bundle,
                'qty' => $order->qty,
                'sub_total' => $order->sub_total,
                'mark_up2' => $order->mark_up,
                'mark_up' => $order->mark_up
            ]);

            $total += $order->sub_total;
            $markUp += $mark_up;
        }

        $this->updateStocks->update($transact->id);

        $transact->status = 'paid';
        $transact->total = $total;
        $transact->mark_up = $markUp;
        $transact->update();

        CashOnhand::create([
            'amount' => $total,
            'from' => 'sales',
            'batch_date' => Carbon::now()->format('Ymd')
        ]);

        $batch = Batch::findOrFail($id);
        $batch->is_completed = 'yes'; // Update the status to 'completed'
        $batch->save();
    
        return redirect('/delivery/batches')->with('success', 'Batch marked as completed.');

    }

    public function printReceipt($id){

        $batchCustomer = BatchCustomer::with('orders')->findOrFail($id);
        
        $customer_name = $batchCustomer->customer->name;
        $batch_name = $batchCustomer->batch->name;

        // Load orders with item details
        $orders = $batchCustomer->orders->map(function ($order) {
            return [
                'item_name' => $order->item->item_name ?? 'Unknown Item', // Fetch item_name from related model
                'qty' => $order->qty,
                'sub_total' => $order->sub_total,
                'item_price' => $order->item_price,
                'delivery_price' => $order->delivery_price,
            ];
        });

    
        return view('delivery.receipt', compact('customer_name', 'batch_name', 'orders'));   

    }

    public function toggleLock($batchId){

        $batch = Batch::findOrFail($batchId);
        $batch->locked = !$batch->locked;
        $batch->save();

        return redirect()->back();
    }

    public function deleteOrder(Request $request){

        $batch = Batch::findOrFail($request->batch_id);

        if(!$batch->locked){
            $order = DeliveryOrder::findOrFail($request->order_id);
            $order->delete();
        }

        return redirect()->back();
    }


    
}