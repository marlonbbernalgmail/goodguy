<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'product_name',
        'item_code',
        'unit',
        'unit_price',
        'qty_per_unit',
        'barcode',
        'supplier_id',
        'quantity',
        'bundle'
    ];

    /**
     * Accessor to calculate the amount dynamically.
     *
     * @return float
     */
    public function getAmountAttribute()
    {
        return $this->unit_price * $this->qty_per_unit; // Adjusted to use qty_per_unit
    }

    /**
     * Define the relationship with the Supplier.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Define the relationship with the DeliveryDetail.
     */
    public function deliveryDetails()
    {
        return $this->hasMany(DeliveryDetail::class, 'product_id');
    }
}
