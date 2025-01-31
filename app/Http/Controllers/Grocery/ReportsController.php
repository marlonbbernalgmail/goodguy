<?php

namespace App\Http\Controllers\Grocery;
use App\Http\Controllers\Controller;
use App\Models\GroceryTransaction;
use App\Models\GroceryTransactionItem;
use App\Models\EconosaveItemStock;
use Illuminate\Http\Request;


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

        return response()->json($transactionItems); // Return data as JSON

    } 
    

    public function updateItemQuantity(Request $request)
    {
        // Find the transaction item by its ID
        $item = GroceryTransactionItem::findOrFail($request->item_id);
        $oldQty = $item->qty; // Store the old quantity to adjust the stock count properly
        $item->qty = $request->qty; // Update the quantity
        $item->sub_total = $item->unit_price * $item->qty; // Recalculate the subtotal
        $item->save();
    
        // Update the total amount in the grocery_transactions table
        $this->updateTransactionTotal($item->transaction_id);
    
        // Update the stock count in the econosave_item_stocks table
        $stockItem = EconosaveItemStock::find($item->stock_id);
        if ($stockItem) {
            // Adjust stock count based on the change in quantity
            $quantityDifference = $item->qty - $oldQty; // Calculate the difference
    
            // Update the stock count based on whether the quantity increased or decreased
            $stockItem->count = $stockItem->count - $quantityDifference; // Subtract the quantity difference from stock count
            $stockItem->save(); // Save the updated stock item
        }
    
        // Return the updated transaction items
        $transactionItems = GroceryTransactionItem::where('transaction_id', $item->transaction_id)->get();
        return response()->json($transactionItems); // Return the updated list of items
    }
    
    
    public function deleteItem(Request $request)
    {
        // Find the transaction item by its ID
        $item = GroceryTransactionItem::findOrFail($request->item_id);
        $transactionId = $item->transaction_id;
    
        // Get the quantity to be added back to stock
        $quantityToAddBack = $item->qty;
    
        // Delete the transaction item
        $item->delete();
    
        // Update the total amount in the grocery_transactions table
        $this->updateTransactionTotal($transactionId);
    
        // Update the stock count in the econosave_item_stocks table
        $stockItem = EconosaveItemStock::find($item->stock_id);
        if ($stockItem) {
            // Add the quantity back to stock (since item is deleted)
            $stockItem->count += $quantityToAddBack; // Add back the deleted quantity
            $stockItem->save(); // Save the updated stock item
        }
    
        // Return the updated transaction items
        $transactionItems = GroceryTransactionItem::where('transaction_id', $transactionId)->get();
        return response()->json($transactionItems); // Return the updated list of items
    }
    

    protected function updateTransactionTotal($transactionId)
    {
        // Get the transaction and all its items
        $transaction = GroceryTransaction::findOrFail($transactionId);
        $items = GroceryTransactionItem::where('transaction_id', $transactionId)->get();

        // Calculate the new total amount
        $newTotal = $items->sum('sub_total'); // Sum up all item subtotals

        // Update the transaction's total amount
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
    
    
}