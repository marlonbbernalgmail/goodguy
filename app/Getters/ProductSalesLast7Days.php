<?php

namespace App\Getters;
use Illuminate\Support\Facades\DB;
use App\Models\GroceryTransactionItem;
use Carbon\Carbon;



class ProductSalesLast7Days
{
    public static function get($barcodes)
    {
        $startDate = Carbon::now('Asia/Manila')->subDays(7);
        $endDate = Carbon::tomorrow('Asia/Manila');

        $results = GroceryTransactionItem::whereIn('barcode', $barcodes)
        ->whereBetween('created_at', [$startDate,$endDate])
        ->get();

        $results2 = [];

        foreach($results as $result){

            $date = Carbon::parse($result->created_at->setTimezone('UTC'))->toDateString();
            $dates[] = $date;
            if(!isset($results2[$result->barcode][$date])){
                $results2[$result->barcode][$date] = 0;
            }

           $results2[$result->barcode][$date] += $result->qty;

        }

        return $results2;

    }

}