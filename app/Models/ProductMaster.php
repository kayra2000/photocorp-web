<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductMaster extends Model
{
    use HasFactory;
    protected $table = 'product_master';

    protected $fillable = [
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

     public function productDetails()
    {
        return $this->hasMany(ProductDetails::class, 'product_id', 'id');
    }
}
