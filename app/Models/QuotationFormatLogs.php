<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuotationFormatLogs extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'quotation_format_logs';

    protected $fillable = [
        'tbl_qfId',
        'company_id',
        'title',
        'header_text',
        'footer_text',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    protected $dates = ['deleted_at'];
}
