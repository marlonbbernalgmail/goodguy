<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DeliveryOrder;
use App\Models\Customer;
use App\Models\Batch;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BatchCustomer extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $table = 'batch_customers';

    // Define relationship with Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Define relationship with Batch
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    // Define relationship with Orders
    public function orders()
    {
        return $this->hasMany(DeliveryOrder::class, 'batch_customer_id');
    }

}