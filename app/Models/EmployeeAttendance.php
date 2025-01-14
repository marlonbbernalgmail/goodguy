<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAttendance extends Model
{
    use HasFactory;

    // Define the table name if it differs from the default plural form
    protected $table = 'employee_attendances';

    // Define the fillable attributes
    protected $fillable = [
        'employee_id',
        'attendance_date',
        'attendance_type',
    ];

    // Define the relationship with the Employee model
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
