<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\EconosaveItem;

class EconosaveItemStock extends Model
{
    use HasFactory;

    // protected $guarded = ['id'];

    // Mass assignable fields
    protected $fillable = [
        'supplier_id', 
        'count',  // Current stock count
        'stock_name',  // Name of the stock item
        'stock_hi',  // High stock threshold, if needed
        'stock_lo',  // Low stock threshold, if needed
        'is_checked',  // Whether stock has been checked (for inventory control)
        'category',  // Category of the stock item
        'company',  // Associated company
        'sale',  // Sale quantity
        'mark_up',  // Markup on the stock
        'mark_up_percent',  // Markup percentage, if needed
        'sup_price',  // Supplier price for the stock item
        'new_sup_price',  // New supplier price, if applicable
        'delivery_price',  // Delivery price, if applicable
        'bundle',  // Bundle quantity
        'cage',  // Storage location, if applicable
    ];


    protected $table = 'econosave_item_stocks';

    public function econosaveItems()
    {
        return $this->hasMany(EconosaveItem::class, 'stock_id');
    }

}