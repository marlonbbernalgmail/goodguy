<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroceryTransactionItem extends Model
{
    protected $guarded = ['id'];
    protected $table = 'grocery_transaction_items';
}