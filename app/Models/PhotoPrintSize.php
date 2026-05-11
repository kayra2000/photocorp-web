<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PhotoPrintSize extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_photoprint_size';
    protected $fillable = [
        'name',
        'status',
        'company_id',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];
    public function PhotoPrintSize()
    {
        return $this->belongsTo(PhotoPrintSize::class, 'photo_print_size', 'id');
    }
}
