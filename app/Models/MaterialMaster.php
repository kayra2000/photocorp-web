<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialMaster extends Model
{
    use HasFactory;
    protected $table = 'material_master';

    protected $fillable = [
        'company_id',
        'material_code',
        'material_name',
        'price',
        'status',
        'remark',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
