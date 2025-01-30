<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DailyCashTracker extends Model
{
    protected $table = 'daily_cash_tracker';
    protected $guarded = ['id']; 
    public $timestamps = true;


    public static function saveCash($amount, $date)
    {
        return self::create([
            'amount' => $amount,
            'batch_date' => Carbon::parse($date)->format('Ymd')
        ]);
    }
}
