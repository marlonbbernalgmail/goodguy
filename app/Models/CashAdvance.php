<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashAdvance extends Model
{
    use HasFactory;

    // Define the table name (optional, since Laravel assumes the plural of the model name)
    protected $table = 'cash_advances';

    // Define the fillable attributes
    protected $fillable = [
        'employee_id',
        'amount',
        'status',
    ];

    // Define the relationship with the Employee model
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
