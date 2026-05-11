<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuotationFormat extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'quotation_format';

    protected $fillable = [
        'company_id',
        'title',
         'pre_pro_image',
        'post_pro_images',
        'header_text',
        'footer_text',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    protected $dates = ['deleted_at'];
}
