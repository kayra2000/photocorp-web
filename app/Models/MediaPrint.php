<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MediaPrint extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_media_prints';
    protected $fillable = [
        'name',
        'status',
        'company_id',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];
    
      public function MediaPrint()
    {
        return $this->belongsTo(MediaPrint::class, 'media_print', 'id');
    }
}
