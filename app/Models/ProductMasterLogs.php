<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductMasterLogs extends Model
{
    use HasFactory;

    protected $table = 'product_master_logs';

    protected $fillable = [
        'tbl_product_id',
        'company_id',
        'product_name',
        'product_price',
        'quantity',
        'material_name',
        'material_price',
        'grand_total',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
