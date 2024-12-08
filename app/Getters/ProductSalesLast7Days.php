<?php

namespace App\Getters;
use Illuminate\Support\Facades\DB;
use App\Models\GroceryTransactionItem;
use Carbon\Carbon;



class ProductSalesLast7Days
{
    public static function get($barcodes)
    {
        $startDate = Carbon::now('Asia/Manila')->subDays(7)->toDateString(); // 7 days ago
        $endDate = Carbon::now('Asia/Manila')->toDateString(); // Today's date
        
        $results = GroceryTransactionItem::select(
            DB::raw('DATE(created_at) as date'),
            'created_at',
            'barcode',
            DB::raw('SUM(qty) as total')
        )
        ->whereIn('barcode', $barcodes)
        // ->where('created_at', '>=', DB::raw('DATE_SUB(CURDATE(), INTERVAL 7 DAY)'))
        ->whereBetween('created_at', [$startDate, $endDate])
        ->groupBy(DB::raw('DATE(created_at)'), 'barcode', 'created_at', 'qty')
        ->orderBy('date', 'desc')
        ->get();

        // $dates = [];
        $results2 = [];
        foreach($results as $result){
            $date = Carbon::parse($result->created_at)->setTimezone('Asia/Manila')->toDateString();
            // $dates[] = $date;
            if(!isset($results2[$result->barcode][$date])){
                $results2[$result->barcode][$date] = 0;
            }

            $results2[$result->barcode][$date] += $result->total;
        }

        return $results2;

    }

}