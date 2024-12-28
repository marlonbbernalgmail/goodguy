<?php
namespace App\Http\Controllers;
use App\Models\Batch;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Customer;
use App\Models\BatchCustomer;
use App\Models\DeliveryProduct;
use App\Models\DeliveryOrder;


class BatchController extends Controller
{

    public function index(){

        return Inertia::render('Batch/Index',[
            'batches' => Batch::orderBy('id', 'DESC')->limit(10)->get()
        ]);

    }

    public function create(){
        Batch::create([
            'name' => Carbon::now()->timezone('Asia/Manila')->format('Y-m-d-h-i-s')
        ]);
    }

    public function batch(Request $r){
        $customers = Customer::orderBy('id', 'DESC')->get();
        $batch_customers = BatchCustomer::where('batch_id',$r->id)->get();
        return Inertia::render('Batch/Batch',[
            'batch' => Batch::find($r->id),
            'customers' => $customers,
            'batch_customers' => $batch_customers            
        ]);
    }

    // public function new_order(Request $r){

    //     $customers = Customer::orderBy('id', 'DESC')->get();
    //     $batch_customers = BatchCustomer::where('batch_id',$r->id)->get();
    //     return Inertia::render('Batch/NewOrder',[
    //         'batch' => Batch::find($r->id),
    //         'customers' => $customers,
    //         'batch_customers' => $batch_customers
    //     ]);
     
    // }

    // public function add_customer(Request $r){
    //     BatchCustomer::firstOrCreate([
    //         'batch_id' => $r->batch_id,
    //         'customer_id' => $r->customer_id,
    //     ], 
    //     [
    //         'batch_id' => $r->batch_id,
    //         'customer_id' => $r->customer_id,
    //         'customer_name' => $r->customer_name
    //     ]);
    // }

    // public function create_order(Request $r)
    // {
    //     $products = DeliveryProduct::orderBy('id', 'DESC')->get();
    //     $orders = DB::table('delivery_orders')
    //     ->leftJoin('delivery_products', 'delivery_products.id', '=', 'delivery_orders.product_id')
    //     ->where('delivery_orders.batch_customer_id', $r->id)
    //     ->select('delivery_orders.*', 'delivery_products.name as product_name', 'delivery_products.delivery_price', 'delivery_products.pick_up_price')
    //     ->get();

    //     return Inertia::render('Batch/CreateOrder',[
    //         'batch_name' => $r->batch_name,
    //         'customer_name' => $r->customer_name,
    //         'batch_customer_id' => $r->id,
    //         'products' => $products,
    //         'orders' => $orders
    //     ]);
    // }

    // public function add_customer_order(Request $r){

    //     $product = DeliveryProduct::find($r->product_id);
    //     DeliveryOrder::firstOrCreate([
    //         'batch_customer_id' => $r->batch_customer_id,
    //         'product_id' => $r->product_id,
    //     ], 
    //     [
    //         'batch_customer_id' => $r->batch_customer_id,
    //         'product_id' => $r->product_id,
    //         'qty' => $r->qty,
    //         'sub_total' => $product->delivery_price * $r->qty
    //     ]);

    // }

    public function update_qty(Request $r){
        DeliveryOrder::where( 'id' , $r->order_id)->update([
            'qty' => $r->qty,
            'sub_total' => $r->delivery_price * $r->qty
        ]);
    }

    public function delete_order(Request $r){
        DeliveryOrder::where( 'id' , $r->order_id)->delete();
    }

    public function batch_order_summary(Request $r)
    {

        $orders = DB::table('delivery_orders')
        ->leftJoin('batch_customers', 'batch_customers.id', '=', 'delivery_orders.batch_customer_id')
        ->leftJoin('delivery_products', 'delivery_products.id', '=', 'delivery_orders.product_id')
        ->where('batch_customers.batch_id', $r->id)
        ->select('delivery_orders.*', 'batch_customers.customer_name as customer_name', 'delivery_products.name as product_name')
        ->get();

        return Inertia::render('Batch/BatchOrderSummary',[
            'batch_name' => $r->batch_name,
            'orders' => $orders
        ]);

    }


}