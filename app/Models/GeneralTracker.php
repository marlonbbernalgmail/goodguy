<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralTracker extends Model
{
    protected $guarded = ['id'];
    protected $table = 'general_tracker';

    // Optional: If you want to disable timestamps, uncomment the next line.
    // public $timestamps = false;
}
