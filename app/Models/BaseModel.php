<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BaseModel extends Model
{
    protected static function boot()
    {
        parent::boot();

        // Global event for the `saving` hook
        static::saving(function ($model) {
            $model->date_created = Carbon::now('Asia/Manila')->format('Ymd');
        });
    }
}