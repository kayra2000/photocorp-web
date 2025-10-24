<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalarySlipLogs extends Model
{
    use HasFactory;

    protected $table = 'salary_slip_logs';

    protected $fillable = [
        'salary_slip_id',
        'company_id',
        'employee_id',
        'month',
        'approval_days',
        'month_salary',
        'calculated_salary',
        'approved_salary',
        'remarks',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
