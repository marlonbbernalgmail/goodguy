<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroceryTransaction extends Model
{
    protected $guarded = ['id'];
    protected $table = 'grocery_transactions';
}