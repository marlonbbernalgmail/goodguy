<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\EconosaveItem;
use App\Models\EconosaveItemStock;
use App\Models\CashOnhand;
use App\Models\DeliveryOrder;


class DeliveryController extends Controller
{

    public function index(){

        // $batches = DB::table('delivery_orders')
        //     ->join('batch_customers', 'batch_customers.id', '=', 'delivery_orders.batch_customer_id')
        //     ->join('econosave_batches', 'econosave_batches.id', '=', 'batch_customers.batch_id')
        //     ->select('econosave_batches.name','batch_customer_id as id', DB::raw('SUM(delivery_orders.sub_total) AS total'))
        //     ->where('delivery_orders.is_paid', 0)
        //     ->groupBy('econosave_batches.id','econosave_batches.name', 'delivery_orders.batch_customer_id')
        //     ->get();

        // return view('delivery.index', ['batches' => $batches]);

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



}