<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class LaundryList extends Model
{
    use HasFactory;
    
    protected $guarded = ['id'];
    protected $table = 'laundry_lists';

    public function customer()
    {
        return $this->belongsTo(LaundryCustomer::class, 'customer_id');
    }

    public function payments()
    {
        return $this->hasMany(LaundryPayment::class, 'list_id');
    }
}