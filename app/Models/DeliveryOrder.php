<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BatchCustomer;
use App\Models\EconosaveItem;

class DeliveryOrder extends Model
{
    protected $guarded = ['id'];
    protected $table = 'delivery_orders';

    use HasFactory;

    protected $fillable = [
        'batch_customer_id',
        'item_name',
        'qty',
        'sub_total',
        'item_price',
        'delivery_price',
        // Other fillable attributes
    ];

    // Define relationship with BatchCustomer
    public function batchCustomer()
    {
        return $this->belongsTo(BatchCustomer::class);
    }

    public function item()
    {
        return $this->belongsTo(EconosaveItem::class, 'product_id');
    }
}