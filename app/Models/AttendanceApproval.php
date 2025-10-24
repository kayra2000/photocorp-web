<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceApproval extends Model
{
    use HasFactory;

    protected $table = 'attendance_approval';
    protected $fillable = [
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

    protected $dates = ['deleted_at'];

    public function userName()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
