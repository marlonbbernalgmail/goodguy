<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\EconosaveItem;
use App\Models\EconosaveItemStock;
use App\Models\CashOnhand;



class UploadsController extends Controller
{

    public function index(){
        return view('uploads');
    }

    // Handle file upload
    public function upload_file(Request $request)
    {
        // $request->validate([
        //     'file' => 'required|file|mimes:csv|max:2048',
        // ]);

        if (($handle = fopen($request->file('file'), 'r')) !== false) {
            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                // 0 - name, 1 uprice, 2 total paid, 3 qty, 4 bundle, 5 marked up price, 6 barcode
                (int)$total_paid = str_replace(",", "", $data[2]);
                if(trim($data[0]) != ''){
                    $item = EconosaveItem::where('barcode', $data[6])->first();
                    if($item){
                        $item->sup_price = $data[1];
                        $item->bundle = $data[4];
                        $price = $item->sup_price * $item->bundle;

                        if($item->is_price_locked == 'false'){
                            $percent = $item->mark_up_percent / 100;
                            $item->item_price = $price * (1 + $percent);
                        }

                        $item->mark_up = $item->item_price - $price;

                        $item->update();
                        $stock = EconosaveItemStock::where('id', $item->stock_id)->first();
                        if($stock){
                            $stock->count += $data[3];
                            $stock->update();
                        }
                    }else{
                        $stock = EconosaveItemStock::create([
                            'count' => $data[3],
                            'stock_name' => $data[0]
                        ]);

                        if($stock){
                            $price = $data[1] * $data[4];
                            $sell_price = $price * 1.05;
                            EconosaveItem::create([
                                'item_name' => $data[0],
                                'sup_price' => $data[1],
                                'bundle' => $data[4],
                                'item_price' => $sell_price,
                                'mark_up' => $sell_price - $price,
                                'barcode' => $data[6],
                                'stock_id' => $stock->id
                            ]);                           
                        }
                    }
                    CashOnhand::create([
                        'amount' => -abs($total_paid),
                        'from' => 'stocks',
                        'batch_date' => Carbon::now()->format('Ymd')
                    ]);
                }
            }
            fclose($handle);
        }
        return redirect()->back();
    }   

    public function price_editor(Request $request){

        $data = [];

        if($request->barcode){
            $data = EconosaveItem::where('barcode', $request->barcode)->first();
        }

        return view('price-editor',['data' => $data]);
    }

    public function price_update(Request $request){
        
        if($request->barcode){
            $data = EconosaveItem::where('barcode', $request->barcode)->first();
            $data->item_price = $request->price;
            if($request->is_price_locked){
                $data->is_price_locked = 'true';
            }
            $data->save();
        }
        return redirect()->back();
    }

}