<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotationServiceLogs extends Model
{
    use HasFactory;

    protected $table = 'quotation_services_logs';

    protected $fillable = [
        'tbl_quotation_services_id',
        'quotation_id',
        'company_id',
        'quotation_type',
        'ceremony_name',
        'services',
        'qty',
        'price',
        'total',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
