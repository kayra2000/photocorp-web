<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class AssetMaster extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'asset_masters';

    protected $fillable = [
        'company_id',
        'asset_category',
        'asset_type',
        'asset_description',
        'value',
        'make',
        'asset_model',
        'serial_no',
        'issued_to_id',
        'issued_to_name',
        'issued_date',
        'issued_quantity',
        'issued_by',
        'remark',
        'attachment',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    public function category()
    {
        return $this->belongsTo(AssetCategory::class, 'asset_category');
    }

    public function type()
    {
        return $this->belongsTo(AssetType::class, 'asset_type');
    }

    public function returns()
    {
        return $this->hasMany(AssetReturn::class, 'asset_id');
    }
}
