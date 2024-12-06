<?php

namespace App\Getters;
use App\Models\EconosaveItemStock;



class ProductStocksByCompany
{
    public static function get($company)
    {

        return  EconosaveItemStock::join('econosave_items', 'econosave_items.stock_id', '=', 'econosave_item_stocks.id')
            ->where('company', $company)
            ->select('barcode', 'stock_name','count')
            ->get();
            // pre($x->toArray());

    }

}