<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CoverType extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_cover_types';
    protected $fillable = [
        'name',
        'status',
        'company_id',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];
    
      public function CoverType()
    {
        return $this->belongsTo(CoverType::class, 'cover_type', 'id');
    }
}
