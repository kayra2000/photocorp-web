<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;

    protected $table = 'holiday';

    protected $fillable = [
        'company_id',
        'date',
        'holiday_file',
        'leave_type',
        'holiday_title',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
    protected $dates = ['holiday_title'];
}
