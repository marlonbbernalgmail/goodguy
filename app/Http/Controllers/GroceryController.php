<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\GroceryTransaction;
use App\Models\GroceryTransactionItem;
use App\Models\EconosaveItem;
use App\Models\CashOnhand;
use App\Models\Reminder;
use Carbon\Carbon;
use App\Getters\Tags;
use App\Services\UpdateStockServices;
use App\Services\CashRegisterServices;

class GroceryController extends Controller
{

    protected Tags $tags;
    protected UpdateStockServices $updateStocks;
    protected CashRegisterServices $cashRegister;

    
    public function __construct(Tags $tags, UpdateStockServices $updateStocks, CashRegisterServices $cashRegister)
    {
        $this->tags = $tags;
        $this->updateStocks = $updateStocks;
        $this->cashRegister = $cashRegister;
    }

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

        $orders = GroceryTransactionItem::where('transaction_id', $request->id)
        ->orderBy('id', 'desc')
        ->get();

        return Inertia::render('Grocery/Transact',[
            'id' => $request->id,
            'status' => $transaction->status,
            'tags' => $this->tags->all(['pending','paid']),
            'items' => EconosaveItem::all(), 
            'orders' => $orders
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

        $this->updateStocks->update($r->transaction_id);

        GroceryTransaction::where('id', $r->transaction_id)->update(['status' => 'paid', 'total' => $r->total, 'mark_up' => $r->mark_up]);
        CashOnhand::create([
            'amount' => $r->total,
            'from' => 'sales',
            'batch_date' => Carbon::now()->format('Ymd')
        ]);

        $this->cashRegister->add($r->total);
        return redirect()->route('grocery-index');
    }

    public function transactions(Request $r)
    {
        return Inertia::render('Grocery/Transactions',[
            'transactions' => GroceryTransaction::whereBetween('batch_date', [
                Carbon::now()->subDays(5)->format('Ymd'),
                Carbon::now()->format('Ymd')
            ])->orderBy('id', 'DESC')->simplePaginate(5)
        ]);
    }

    public function tag_as(Request $r){

        $this->updateStocks->update($r->transaction_id);

        GroceryTransaction::where('id', $r->transaction_id)->update([
            'status' => $r->tag,
            'total' => $r->total, 
            'mark_up' => $r->mark_up
        ]);

        return redirect()->route('grocery-index');
    }

    public function test(){
        return Inertia::render('Test2');
    }

}