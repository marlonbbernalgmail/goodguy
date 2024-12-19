<?php

namespace App\Services;
use App\Models\GroceryTransactionItem;
use App\Models\EconosaveItemStock;



class UpdateStockServices
{

    //update on checkout, tag as, delivery save
    public function update($transaction_id){
        $items = GroceryTransactionItem::where('transaction_id', $transaction_id)->get();
        foreach($items as $item){
            $stock = EconosaveItemStock::where('id', $item->stock_id)->first();
            if($stock){
                $stock->count -= ($item->qty * $item->bundle);
                $stock->update();
            }
        }
    }

}