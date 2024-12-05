<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\EconosaveItem;
use App\Models\EconosaveItemStock;
use App\Models\GroceryTransactionItem;
use App\Models\CashOnhand;
use LPrice;


class CocacolaController extends Controller
{

    public function index(){

        $results = GroceryTransactionItem::select(
                DB::raw('DATE(created_at) as date'),
                'created_at',
                'barcode',
                DB::raw('SUM(qty) as total')
            )
            ->whereIn('barcode', ['c8', 's8', 'r8', 'ck', 'sk', 'rk', 'cm', 'sm', 'rm', 'cxl', 'sxl', 'rxl'])
            ->where('created_at', '>=', DB::raw('DATE_SUB(CURDATE(), INTERVAL 7 DAY)'))
            ->groupBy(DB::raw('DATE(created_at)'), 'barcode', 'created_at', 'qty')
            ->orderBy('date', 'desc')
            ->get();

        $dates = [];
        $results2 = [];
        foreach($results as $result){
            $date = Carbon::parse($result->created_at)->setTimezone('UTC')->toDateString();
            $dates[] = $date;
            if(!isset($results2[$result->barcode][$date])){
                $results2[$result->barcode][$date] = 0;
            }

            $results2[$result->barcode][$date] += $result->total;
        }

        $products = EconosaveItemStock::join('econosave_items', 'econosave_items.stock_id', '=', 'econosave_item_stocks.id')
            ->where('company','coca-cola')
            ->select('barcode', 'stock_name','count')
            ->get();

        return view('cocacola.index',[
            'products' => $products,
            'sales' => $results2,
            'dates' => array_unique($dates)
        ]);

    }

    public function calculator(Request $request){

        
        $items = [
            'c8' => [LPrice::C8, LPrice::B8, 0],
            's8' => [LPrice::C8, LPrice::B8, 0],
            'r8' => [LPrice::C8, LPrice::B8, 0],
            'ck' => [LPrice::CK, LPrice::BL, 0],
            'sk' => [LPrice::CK, LPrice::BL, 0],
            'rk' => [LPrice::CK, LPrice::BL, 0],
            'cxl' => [LPrice::CXL, 0, 0],
            'sxl' => [LPrice::CXL, 0, 0],
            'rxl' => [LPrice::CXL, 0, 0],
            'cm' => [LPrice::CM, 0, 0],
            'sm' => [LPrice::CM, 0, 0],
            'rm' => [LPrice::CM, 0, 0],
            'b8' => [LPrice::B8, 0, 0],
            'bl' => [LPrice::BL, 0, 0],
            'sh8' => [LPrice::SH8, 0, 0],
            'shl' => [LPrice::SHL, 0, 0]
        ]; 
        
        $basyo = ['shl','sh8','b8','bl'];
        
        $total_basyo = 0;
        $total_delivery = 0;

        if ($request->isMethod('post')) {
            $data = $request->all();
            foreach($data as $k => $v){
                if (array_key_exists($k, $items)) {
                    $items[$k][2] = $v;

                    if (in_array($k, $basyo)) {
                        $total_basyo += ($items[$k][0] * $v);
                    } else {
                        $content_and_bottle = $items[$k][0] + $items[$k][1];
                        $total_delivery += ($v * $content_and_bottle);
                    }                    
                }
            }
            if($request->save && $request->save == 'on'){
                $this->save_to_db($items);
                return redirect()->back();
            }
            
        }

        return view('cocacola.calculator',['data' => $items, 'total_delivery' => $total_delivery, 'total_basyo' => $total_basyo]);
        
    }

    private function save_to_db($items){
        foreach($items as $k => $item){
            $product = EconosaveItem::where('barcode',$k)->first();
            if($product){
                $product->sup_price = $item[0];
                $product->mark_up = $product->item_price - $product->sup_price;
                $stock = EconosaveItemStock::where('id', $product->stock_id)->first();
                $product->update();
                if($stock){
                    // pre($stock->toArray());
                    $stock->count += $item[2];
                    $stock->update();
                }
            }
        }
    }

}