<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceLab extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_service_lab';
    protected $fillable = [
        'name',
        'charges',
        'status',
        'company_id',
        'created_by',
        'updated_by',
        'deleted_by',

    ];
}
