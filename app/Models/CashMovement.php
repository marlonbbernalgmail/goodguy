<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CashMovement extends Model
{
    protected $fillable = [
        'activity',
        'sales',
        'vault',
        'register'
    ];

    // protected $casts = [
    //     'date' => 'date',
    //     'time' => 'datetime',
    //     'sales' => 'decimal:2',
    //     'vault' => 'decimal:2',
    //     'register' => 'decimal:2'
    // ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $now = Carbon::now('Asia/Manila');
            $model->date = $now->format('Y-m-d');
            $model->time = $now->format('H:i:s');
        });
    }
}