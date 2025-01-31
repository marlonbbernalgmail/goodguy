<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class GroceryTransaction extends Model
{
    protected $guarded = ['id'];
    protected $table = 'grocery_transactions';

}