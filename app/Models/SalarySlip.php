<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalarySlip extends Model
{
    use HasFactory;
    protected $table = 'salary_slip';
    protected $fillable = [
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
    protected $dates = ['deleted_at'];
    public function userName()
    {
        return $this->belongsTo(User::class, 'employee_id', 'id');
    }
}
