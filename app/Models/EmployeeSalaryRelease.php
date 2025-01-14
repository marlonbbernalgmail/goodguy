<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeSalaryRelease extends Model
{
    use HasFactory;

    // Define the table name if it differs from the default plural form
    protected $table = 'employee_salary_releases';

    // Define the fillable attributes
    protected $fillable = [
        'employee_id',
        'salary_cycle',
        'released_date',
        'amount',
        'status',
    ];

    // Define the relationship with the Employee model
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
