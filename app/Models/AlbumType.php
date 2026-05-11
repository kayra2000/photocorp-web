<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AlbumType extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'master_album_types';
    protected $fillable = [
        'name',
        'size',
        'status',
        'company_id',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];
    
       public function AlbumType()
    {
        return $this->belongsTo(AlbumType::class, 'album_type', 'id');
    }
}


