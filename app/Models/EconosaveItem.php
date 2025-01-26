<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DeliveryOrder;
use App\Models\EconosaveItemStock;

class EconosaveItem extends Model
{
    use HasFactory;
    
    // protected $guarded = ['id'];

    // Mass assignable fields
    protected $fillable = [
        'item_name', 
        'item_price', 
        'mark_up', 
        'supplier_id', 
        'bundle', 
        'stock_id',  // Link to stock_id in econosave_item_stocks
        'barcode',  // Barcode of the item
        'product_name',  // Name of the product
        'item_code',  // Unique item code, if needed
        'unit_price',  // Unit price
        'qty_per_unit',  // Quantity per unit, if applicable
        'category',  // Product category
        'company',  // Associated company name
        'description', // Product description, if any
        'is_price_locked',  // Whether the price is locked, for example, if it's fixed or negotiable
        'new_item_price',  // New price for the item, if applicable
        'new_mark_up',  // New markup value
        'new_sup_price',  // New supplier price
    ];



    protected $table = 'econosave_items';


    // Define relationship with Order
    public function orders()
    {
        return $this->hasMany(DeliveryOrder::class, 'id');
    }

    public function stock()
    {
        return $this->belongsTo(EconosaveItemStock::class, 'stock_id');  // Link to EconosaveItemStock via stock_id
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }
}