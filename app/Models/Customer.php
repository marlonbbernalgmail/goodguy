<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BatchCustomer;

class Customer extends Model
{
    protected $guarded = ['id'];
    protected $table = 'econosave_customers';

    use HasFactory;



    // Define relationship with BatchCustomer
    public function batchCustomers()
    {
        return $this->hasMany(BatchCustomer::class);
    }

}