<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetReturn extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'asset_returns';

    protected $fillable = [
        'asset_id',
        'company_id',
        'return_qty',
        'return_date',
        'returned_by',
        'received_by',
        'remark',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    public function asset()
    {
        return $this->belongsTo(AssetMaster::class, 'asset_id');
    }
}
