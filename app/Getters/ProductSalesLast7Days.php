<?php

namespace App\Getters;
use Illuminate\Support\Facades\DB;
use App\Models\GroceryTransactionItem;
use Carbon\Carbon;



class ProductSalesLast7Days
{
    public static function get($barcodes)
    {
        $startDate = Carbon::now('Asia/Manila')->subDays(7)->format('Ymd');
        $endDate = Carbon::now('Asia/Manila')->format('Ymd');

        $results = GroceryTransactionItem::whereIn('barcode', $barcodes)
        ->whereBetween('date_created', [$startDate,$endDate])
        ->get();

        $results2 = [];

        foreach($results as $result){

            $date = Carbon::createFromFormat('Ymd', $result->date_created)->format('Y-m-d');

            $dates[] = $date;
            if(!isset($results2[$result->barcode][$date])){
                $results2[$result->barcode][$date] = 0;
            }

           $results2[$result->barcode][$date] += $result->qty;

        }

        return $results2;

    }

}