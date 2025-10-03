<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialEntry extends Model
{
    use HasFactory;
    protected $table = 'material_entry';

    protected $fillable = [
        'company_id',
        'studio_address',
        'material_id',
        'counter_id',
        'product_id',
        'avl_qty',
        'new_qty',
        'total_qty',
        'status',
        'remark',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function ComBusinessAddress()
    {
        return $this->belongsTo(ComBusinessAddress::class, 'studio_address', 'id');
    }

    public function materialMaster()
    {
        return $this->belongsTo(MaterialMaster::class, 'material_id', 'id');
    }
}
