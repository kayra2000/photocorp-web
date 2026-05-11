<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialMasterLogs extends Model
{
    use HasFactory;
    protected $table = 'material_master_logs';
    protected $fillable = [
        'tbl_material_id',
        'company_id',
        'material_code',
        'material_name',
        'price',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
