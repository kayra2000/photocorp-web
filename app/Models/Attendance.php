<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attendance extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'attendances';
    protected $fillable = [
        'company_id',
        'user_id',
        'attendance_date',
        'attendance_type',
          'att_time',
        'end_time',
        'to_date',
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
