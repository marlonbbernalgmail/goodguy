<?php

namespace App\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Model;


class GroceryTransactionItem extends BaseModel
{
    protected $guarded = ['id'];
    protected $table = 'grocery_transaction_items';

}