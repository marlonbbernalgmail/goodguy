<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BatchCustomer;

class Batch extends Model
{
    protected $guarded = ['id'];
    protected $table = 'econosave_batches';

    use HasFactory;

    // Define relationship with BatchCustomer
    public function batchCustomers()
    {
        return $this->hasMany(BatchCustomer::class);
    }

}