<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\EconosaveItem;
use App\Models\EconosaveItemStock;
use App\Getters\ProductSalesLast7Days;
use App\Getters\ProductStocksByCompany;
use App\Helpers\ExtractUniqueDates;
use App\Helpers\CalculateTotalAndAverage;


class SmbController extends Controller
{

    
    public function index(){

        $sales = ProductSalesLast7Days::get(['rhl', 'rh5', 'gran', 'pp', 'sml', 'smla', 'mabe','rh65', 'rh60','rhl118','rhl125','gran110','gran118']);

        return view('productStocks',[
            'products' => ProductStocksByCompany::get('smb'),
            'sales' => $sales,
            'dates' => ExtractUniqueDates::get($sales),
            'company' => 'SMB',
            'totalAndAverage' => CalculateTotalAndAverage::get($sales)
        ]);

    }

    public function delivery(Request $request){

        $total = 0;
        $data = [
            'rhl' => [
                'qty' => 0,
                'price' => 626,
                'total' => 0
            ],
            'rh5' => [
                'qty' => 0,
                'price' => 614,
                'total' => 0
            ],
            'gran' => [
                'qty' => 0,
                'price' => 596,
                'total' => 0
            ],
            'pp' => [
                'qty' => 0,
                'price' => 852,
                'total' => 0
            ],
            'sml' => [
                'qty' => 0,
                'price' => 1005,
                'total' => 0
            ],
            'mabe' => [
                'qty' => 0,
                'price' => 205,
                'total' => 0                
            ],
            'smla' => [
                'qty' => 0,
                'price' => 832,
                'total' => 0                
            ]
        ];
        if ($request->isMethod('post')) {

            foreach(['rhl','rh5','gran','pp','sml','mabe','smla'] as $code){
                if($request->$code > 0){
                    $data[$code]['qty'] = $request->$code;
                    $sub_total = $request->$code * $data[$code]['price'];
                    $data[$code]['total'] = $sub_total;
                    $total += $sub_total;
                }
            }

        }

        if($request->save && $request->save == 'on'){
            $this->save_to_db($data);
            return redirect()->back();
        }        

        return view('smb.delivery', ['data' => $data, 'total' => $total]);
    }

    private function save_to_db($data){
        foreach($data as $k => $v){
            $product = EconosaveItem::where('barcode',$k)->first();
            if($product){
                $product->sup_price = $v['price'];
                $product->mark_up = $product->item_price - $product->sup_price;
                $stock = EconosaveItemStock::where('id', $product->stock_id)->first();
                $product->update();
                if($stock){
                    $stock->count += $v['qty'];
                    $stock->update();
                }
            }
        }
    }

}