<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventImageDetails extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'event_image_details';
    protected $fillable = [
        'event_upload_img_id',
        'company_id',
        'customer_id',
        'event_id',
        'ceremony_id',
        'image',
        'customer_approved',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];
}
