<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    // Define the table associated with the model
    protected $table = 'employees';

    // Define the fillable attributes (columns you want to allow mass assignment)
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'contact_number',
        'address',
        'date_of_birth',
        'date_hired',
        'monthly_salary',
        'sss_rate',
        'philhealth_rate',
        'pagibig_rate',
        'daily_salary',  // Add daily_salary
        'salary_type',    // Add salary_type
        'status',
    ];

    // Define the attributes that should be cast to specific types (for example, dates)
    protected $casts = [
        'date_of_birth' => 'date',
        'date_hired' => 'date',
    ];

    // If you want to automatically update timestamps for each record
    public $timestamps = true;

    // Optionally, you can define any relationships, for example, if Employee has many transactions
    // public function transactions() {
    //     return $this->hasMany(Transaction::class);
    // }

    // Define the relationship to CashAdvance
    public function cashAdvances()
    {
        return $this->hasMany(CashAdvance::class);
    }    
}
