<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaundryPayment extends Model
{
    protected $guarded = ['id'];
    protected $table = 'laundry_payments';
}