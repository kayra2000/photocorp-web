<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SourceEnquiry extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_source_enquiry';
    protected $fillable = [
        'name',
         'commission',
        'status',
        'company_id',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];
}
