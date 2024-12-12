<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\EconosaveItem;
use App\Models\EconosaveItemStock;
use Carbon\Carbon;

class SController extends Controller
{

    
    public function index(Request $request){

        $datetime = Carbon::now('Asia/Manila')->toDateString();
        pre($datetime);
        $results = false;

        if ($request->isMethod('post') && $request->barcode != '') {
            $results = DB::table('econosave_items')
                ->join('econosave_item_stocks', 'econosave_item_stocks.id', '=', 'econosave_items.stock_id')
                ->select(
                    'econosave_items.id as item_id', 
                    'item_name',
                    'item_price',
                    'econosave_item_stocks.id as stock_id', 
                    'count',
                    'mark_up',
                    'bundle',
                    'is_price_locked',
                    'category',
                    'company',
                    'barcode'
                ) 
                ->where('econosave_items.barcode', '=', $request->barcode)
                ->first();    
        }

        return view('s',['results' => $results]);
    }

    public function save(Request $request){

        $items = ['item_name','item_price','mark_up','bundle','is_price_locked','barcode'];
        $stocks = ['count','category', 'company'];

        $itemData = EconosaveItem::where('id', $request->item_id)->first();
        $stockData = EconosaveItemStock::where('id', $request->stock_id)->first();

        foreach($items as $item){
            $itemData->$item = $request->$item;
        }
        $itemData->update();

        foreach($stocks as $stock){
            $stockData->$stock = $request->$stock;
        }

        $stockData->update();

        return redirect()->back();

    }


}