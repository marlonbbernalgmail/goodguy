<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\GroceryTransaction;
use App\Models\GroceryTransactionItem;
use App\Models\EconosaveItem;
use App\Models\CashOnhand;
use App\Models\EconosaveItemStock;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class InventoryController extends Controller
{

    public function index(Request $request)
    {
        return Inertia::render('Grocery/Inventory');
    }

    public function add(Request $request)
    {
        // if($request->id){

        //     return Inertia::render('Grocery/InventoryAdd2',['item' => EconosaveItem::find($request->id)]);
            
        // }else{

        //     return Inertia::render('Grocery/InventoryAdd');

        // }
        echo 'disabled temporarily';
    }

    public function get_or_create(Request $r){

       $item = EconosaveItem::firstOrCreate(['barcode' => $r->barcode], ['barcode' => $r->barcode]);
       return redirect()->route('inventory-add', ['id' => $item->id]);

    }

    public function update(Request $request)
    {
        if($request->count > 0){
            $stock = EconosaveItemStock::where('id', $request->stock_id)->first();
            $stock->count += $request->count;
            $stock->update();
        }

        $item = EconosaveItem::where('id', $request->item_id)->first();

        if($request->item_price > 0){
            $item->item_price = $request->item_price;
        }
    
        if($request->item_name != ''){
            $item->item_name = $request->item_name;
        }   

        $orig_price = $request->bundle * $request->orig_price;

        $item->mark_up = $request->item_price - $orig_price;
        $item->sup_price = $request->orig_price;

        $item->update();

        return redirect()->route('inventory-add');

    }

    public function suysing(){
        
    }
    

}