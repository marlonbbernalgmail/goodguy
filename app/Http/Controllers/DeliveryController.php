<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\EconosaveItemStock;
use App\Models\CashOnhand;
use App\Models\DeliveryOrder;
use App\Models\Batch;


class DeliveryController extends Controller
{

    public function home(){

        return view('delivery.home');

    }

    public function batch(Request $request){

        pre($request->all());
        return view('delivery.batch');

    }

    public function newBatch(){
        $batch = Batch::create([
            'name' => Carbon::now()->timezone('Asia/Manila')->format('YMD:his')
        ]);

        return redirect()->to('/delivery/batch?batchId=' . $batch->id );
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



}