<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryDetail extends Model
{
    use HasFactory;

    // The table associated with the model.
    protected $table = 'delivery_details';

    // The primary key associated with the table.
    protected $primaryKey = 'id';

    // The attributes that are mass assignable.
    protected $fillable = [
        'product_id',
        'finance_id',
        'unit_price',
        'amount',
        'quantity'
    ];

    /**
     * Get the product associated with the delivery detail.
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Get the finance associated with the delivery detail.
     */
    public function finance()
    {
        return $this->belongsTo(Finance::class, 'finance_id');
    }   
}
