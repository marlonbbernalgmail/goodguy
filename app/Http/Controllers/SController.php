<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\EconosaveItem;
use App\Models\EconosaveItemStock;
use Carbon\Carbon;

class SController extends Controller
{

    protected $items;
    protected $stocks;

    public function __construct()
    {
        $this->items = ['item_name','item_price','mark_up','bundle','is_price_locked','barcode','cage', 'delivery_price'];
        $this->stocks = ['count','category', 'company'];
    }   
    
    public function index(Request $request){

        $results = false;

        if ($request->isMethod('post') && $request->barcode != '') {

            $exists = EconosaveItem::where('barcode', $request->barcode)->exists();

            if ($exists) {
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
                        'barcode',
                        'cage',
                        'delivery_price'
                    ) 
                    ->where('econosave_items.barcode', '=', $request->barcode)
                    ->first();
            } else {
                return redirect('/s/add')->with('barcode', $request->barcode);
            }              
        }

        return view('s.update',['results' => $results]);

    }

    public function add(Request $request){

        $barcode = $request->session()->get('barcode');

        if(!$barcode){
            return redirect('/s');
        }

        return view('s.add', compact('barcode'));

    }

    public function save(Request $request){

        $itemData = EconosaveItem::where('id', $request->item_id)->first();
        $stockData = EconosaveItemStock::where('id', $request->stock_id)->first();

        foreach($this->items as $item){
            $itemData->$item = $request->$item;
        }
        $itemData->update();

        foreach($this->stocks as $stock){
            $stockData->$stock = $request->$stock;
        }

        $stockData->update();

        return redirect()->back();

    }

    public function create(Request $request){
        
        $itemData = [];
        $itemStock = [];

        foreach($this->stocks as $stock){
            $itemStock[$stock] = $request->$stock;
        }
        
        $stock = EconosaveItemStock::create($itemStock);

        $itemData['stock_id'] = $stock->id;

        foreach($this->items as $item){
            $itemData[$item] = $request->$item;
        }

        EconosaveItem::create($itemData);

        return redirect('/s');
    }


}