<?php

namespace App\Models;
use App\Models\Supplier;

use Illuminate\Database\Eloquent\Model;

class Finance extends Model
{
    protected $guarded = ['id'];
    protected $table = 'finances';

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /**
     * Get the delivery details for the finance entry.
     */
    public function deliveryDetails()
    {
        return $this->hasMany(DeliveryDetail::class, 'finance_id');
    }
}