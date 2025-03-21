<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiStock extends Model
{
    use HasFactory;

    protected $table = 'econosave_item_stocks';
}