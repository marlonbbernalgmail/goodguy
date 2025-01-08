<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\LaundryList;

class LaundryCustomer extends Model
{
    protected $guarded = ['id'];
    protected $table = 'laundry_customers';

    use HasFactory;

    public function laundryLists()
    {
        return $this->hasMany(LaundryList::class, 'customer_id');
    }

}