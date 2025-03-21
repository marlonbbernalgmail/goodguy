<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiProduct extends Model
{
    use HasFactory;

    protected $table = 'econosave_items';

    public function stock()
    {
        return $this->belongsTo(ApiStock::class, 'stock_id');
    }
}