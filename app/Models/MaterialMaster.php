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
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function materialEntries()
    {
        return $this->hasMany(MaterialEntry::class, 'material_id', 'id');
    }
}
