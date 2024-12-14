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
use App\Models\Reminder;
use Carbon\Carbon;


class GroceryController extends Controller
{

    public function index(Request $request)
    {
        $today_sales = GroceryTransaction::where([
            'status' => 'paid',
            'batch_date' => Carbon::now()->format('Ymd')
        ])->sum('total');
        $mark_up = GroceryTransaction::where([
            'status' => 'paid',
            'batch_date' => Carbon::now()->format('Ymd')
        ])->sum('mark_up');

        $reminders = Reminder::all();

        return Inertia::render('Grocery/Index',[
            'today_sales' => number_format($today_sales, 0), 
            'mark_up' => number_format($mark_up, 0),
            'reminders' => $reminders
        ]);
    }

    public function transact(Request $request)
    {
        $transaction = GroceryTransaction::find($request->id);
        return Inertia::render('Grocery/Transact',[
            'id' => $request->id,
            'status' => $transaction->status,
            'tags' => $this->getEnumChoices('grocery_transactions', 'status'),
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
                'stock_id' => $r->stock_id,
                'bundle' => $r->bundle,
                'qty' => $r->qty,
                'sub_total' => $r->item_price * $r->qty,
                'mark_up2' => $r->mark_up,
                'mark_up' => $r->mark_up
            ]);
        }else{
            $res->qty += $r->qty;
            $res->sub_total = $res->qty * $res->unit_price;
            $res->mark_up2 = $res->qty * $r->mark_up;
            $res->update();
        }
    }
    
    public function transact_qty(Request $r)
    {
        GroceryTransactionItem::where('id', $r->id)->update([
            'qty' => $r->qty,
            'sub_total' => $r->qty * $r->unit_price,
            'mark_up2' => $r->mark_up * $r->qty
        ]);
    }

    public function transact_remove(Request $r)
    {
        GroceryTransactionItem::where('id', $r->id)->delete();
    }

    public function checkout(Request $r)
    {

        $this->update_stock($r->transaction_id);

        GroceryTransaction::where('id', $r->transaction_id)->update(['status' => 'paid', 'total' => $r->total, 'mark_up' => $r->mark_up]);
        CashOnhand::create([
            'amount' => $r->total,
            'from' => 'sales',
            'batch_date' => Carbon::now()->format('Ymd')
        ]);
        return redirect()->route('grocery-index');
    }

    public function transactions(Request $r)
    {
        return Inertia::render('Grocery/Transactions',[
            'transactions' => GroceryTransaction::where('batch_date', Carbon::now()->format('Ymd'))->orderBy('id', 'DESC')->simplePaginate(5)
        ]);
    }

    private function update_stock($transaction_id){
        $items = GroceryTransactionItem::where('transaction_id', $transaction_id)->get();
        foreach($items as $item){
            $stock = EconosaveItemStock::where('id', $item->stock_id)->first();
            if($stock){
                $stock->count -= ($item->qty * $item->bundle);
                $stock->update();
            }
        }
    }

    private function getEnumChoices(string $tableName, string $columnName): array
    {
        $result = DB::select(DB::raw("SHOW COLUMNS FROM `$tableName` WHERE Field = '$columnName'"));
        
        if (isset($result[0]->Type)) {
            // Extract the enum values
            preg_match('/^enum\((.*)\)$/', $result[0]->Type, $matches);
            if (!empty($matches[1])) {
                // Split and trim the values
                return array_map(fn($value) => trim($value, "'"), explode(',', $matches[1]));
            }
        }
    
        return [];
    }

    public function tag_as(Request $r){

        $this->update_stock($r->transaction_id);

        GroceryTransaction::where('id', $r->transaction_id)->update([
            'status' => $r->tag,
            'total' => $r->total, 
            'mark_up' => $r->mark_up
        ]);

        return redirect()->route('grocery-index');
    }

}