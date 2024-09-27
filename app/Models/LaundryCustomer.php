<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaundryCustomer extends Model
{
    protected $guarded = ['id'];
    protected $table = 'laundry_customers';
}