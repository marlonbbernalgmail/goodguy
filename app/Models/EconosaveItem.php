<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DeliveryOrder;

class EconosaveItem extends Model
{
    protected $guarded = ['id'];
    protected $table = 'econosave_items';

    // Define relationship with Order
    public function orders()
    {
        return $this->hasMany(DeliveryOrder::class, 'id');
    }
}