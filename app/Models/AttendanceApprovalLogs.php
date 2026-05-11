<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceApprovalLogs extends Model
{
    use HasFactory;
    protected $table = 'attendance_approval_logs';

    protected $fillable = [
        'attendance_approval_id',
        'company_id',
        'user_id',
        'employee_id',
        'month',
        'present_days',
        'approval_days',
        'remarks',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
