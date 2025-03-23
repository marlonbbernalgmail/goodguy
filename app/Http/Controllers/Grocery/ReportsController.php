<?php

namespace App\Http\Controllers\Grocery;

use App\Http\Controllers\Controller;
use App\Models\GroceryTransaction;
use App\Models\GroceryTransactionItem;
use App\Models\EconosaveItemStock;
use App\Models\GeneralTracker;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportsController extends Controller
{
    public function index(){
        return view('grocery.reports.index');
    }

    public function transactions(){
        $transactions = GroceryTransaction::orderBy('created_at', 'desc')->paginate(10);
        return view('grocery.reports.transactions', compact('transactions'));
    }

    public function getTransactionItems($transactionId){
        $transactionItems = GroceryTransactionItem::where('transaction_id', $transactionId)->get();
        return response()->json($transactionItems);
    } 

    public function updateItemQuantity(Request $request)
    {
        $item = GroceryTransactionItem::findOrFail($request->item_id);
        $oldQty = $item->qty;
        $item->qty = $request->qty;
        $item->sub_total = $item->unit_price * $item->qty;
        $item->save();

        $this->updateTransactionTotal($item->transaction_id);

        $stockItem = EconosaveItemStock::find($item->stock_id);
        if ($stockItem) {
            $quantityDifference = $item->qty - $oldQty;
            $stockItem->count = $stockItem->count - $quantityDifference;
            $stockItem->save();
        }
    
        $transactionItems = GroceryTransactionItem::where('transaction_id', $item->transaction_id)->get();
        return response()->json($transactionItems);
    }
    
    public function deleteItem(Request $request)
    {
        $item = GroceryTransactionItem::findOrFail($request->item_id);
        $transactionId = $item->transaction_id;
        $quantityToAddBack = $item->qty;
    
        $item->delete();
    
        $this->updateTransactionTotal($transactionId);
    
        $stockItem = EconosaveItemStock::find($item->stock_id);
        if ($stockItem) {
            $stockItem->count += $quantityToAddBack;
            $stockItem->save();
        }
    
        $transactionItems = GroceryTransactionItem::where('transaction_id', $transactionId)->get();
        return response()->json($transactionItems);
    }
    
    protected function updateTransactionTotal($transactionId)
    {
        $transaction = GroceryTransaction::findOrFail($transactionId);
        $items = GroceryTransactionItem::where('transaction_id', $transactionId)->get();
        $newTotal = $items->sum('sub_total');
        $transaction->total = $newTotal;
        $transaction->save();
    }

    public function payViaGcash(Request $request)
    {
        $transaction = GroceryTransaction::findOrFail($request->transaction_id);
        if($transaction->status == 'pending' || $transaction->status == 'paid'){
            $transaction->status = 'gcash';
            $transaction->save();  
        } else {
            return response()->json(['message' => 'Cannot edit']);
        }
        return response()->json(['message' => 'Payment successful']);
    }

    public function cashRegistry()
    {
        $cashRegistry = GeneralTracker::where('type', 'cash_registry')
            ->whereDate('created_at', Carbon::today())
            ->first();
        return view('grocery.reports.cashRegistry', compact('cashRegistry'));
    }

    public function resetCashRegistry()
    {
        $cashRegistry = GeneralTracker::where('type', 'cash_registry')
            ->whereDate('created_at', Carbon::today())
            ->first();
    
        if ($cashRegistry) {
            $cashRegistry->amount = 0;
            $cashRegistry->save();
        } else {
            GeneralTracker::create([
                'type' => 'cash_registry',
                'amount' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    
        return redirect()->back()->with('success', 'Cash Registry has been reset to zero.');
    }

    public function updateCashRegistryFunds(Request $request)
    {
        $action = $request->input('action'); // 'add' or 'remove'
        $amount = $request->input('amount');
        $cashRegistry = GeneralTracker::where('type', 'cash_registry')
            ->whereDate('created_at', Carbon::today())
            ->first();
    
        if (!$cashRegistry) {
            $cashRegistry = GeneralTracker::create([
                'type'       => 'cash_registry',
                'amount'     => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    
        if ($action === 'add') {
            $cashRegistry->amount += $amount;
        } elseif ($action === 'remove') {
            $cashRegistry->amount -= $amount;
        }
        $cashRegistry->save();
    
        return redirect()->back()->with('success', 'Cash Registry funds updated successfully!');
    }

}