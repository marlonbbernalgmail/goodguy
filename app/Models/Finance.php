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
}