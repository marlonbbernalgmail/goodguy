<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DeliveryOrder;
use App\Models\EconosaveItemStock;

class EconosaveItem extends Model
{
    use HasFactory;
    
    protected $guarded = ['id'];
    protected $table = 'econosave_items';

    // Define relationship with Order
    public function orders()
    {
        return $this->hasMany(DeliveryOrder::class, 'id');
    }

    public function stocks()
    {
        return $this->hasOne(EconosaveItemStock::class, 'id', 'stock_id');
    }
}