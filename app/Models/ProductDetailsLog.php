<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDetailsLog extends Model
{
    use HasFactory;
    protected $table = 'product_details_logs';

    protected $fillable = [
        'tbl_productDId',
        'company_id',
        'product_id',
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
