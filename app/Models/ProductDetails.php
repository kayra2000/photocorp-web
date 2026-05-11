<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDetails extends Model
{
    use HasFactory;

    protected $table = 'product_details';

    protected $fillable = [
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

    public function materialName()
    {
        return $this->belongsTo(MaterialMaster::class, 'material_name', 'id');
    }

     public function productName()
    {
        return $this->belongsTo(ProductMaster::class, 'product_id', 'id');
    }
}
