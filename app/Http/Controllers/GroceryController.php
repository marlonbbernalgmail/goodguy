<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\GroceryTransaction;
use App\Models\GroceryTransactionItem;
use App\Models\EconosaveItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class GroceryController extends Controller
{

    public function index(Request $request)
    {
        return Inertia::render('Grocery/Index');
    }

    public function transact(Request $request)
    {
        return Inertia::render('Grocery/Transact',[
            'id' => $request->id, 
            'items' => EconosaveItem::all(), 
            'orders' => GroceryTransactionItem::where('transaction_id',$request->id)->get()
        ]);
    }

    public function transact_new()
    {
        $transact = GroceryTransaction::create([
            'batch_date' => Carbon::now()->format('Ymd')
        ]);
        return redirect()->route('grocery-transact', ['id' => $transact->id]);
    }

    public function transact_ad(Request $r)
    {
        $res = GroceryTransactionItem::where([
            'barcode' => $r->barcode,
            'transaction_id' => $r->transaction_id
        ])->first();

        if(!$res){
            GroceryTransactionItem::create([
                'barcode' => $r->barcode,
                'transaction_id' => $r->transaction_id,
                'item_name' => $r->item_name,
                'unit_price' => $r->item_price,
                'qty' => 1,
                'sub_total' => $r->item_price,
                'mark_up' => $r->mark_up,
            ]);
        }else{
            $res->qty++;
            $res->sub_total = $res->qty * $res->unit_price;
            $res->mark_up = $res->qty * $r->mark_up;
            $res->update();
        }
    }
    
    public function transact_qty(Request $r)
    {
        GroceryTransactionItem::where('id', $r->id)->update([
            'qty' => $r->qty,
            'sub_total' => $r->qty * $r->unit_price
        ]);
    }

    public function transact_remove(Request $r)
    {
        GroceryTransactionItem::where('id', $r->id)->delete();
    }

}