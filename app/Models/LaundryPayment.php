<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\LaundryList;

class LaundryPayment extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $table = 'laundry_payments';

    public function laundryList()
    {
        return $this->belongsTo(LaundryList::class, 'list_id');
    }
    
}