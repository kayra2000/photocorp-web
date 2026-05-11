<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class ComBusinessAddress extends Model
{

    use HasFactory, SoftDeletes;
    protected $table = 'company_business_address';



    protected $fillable = [
        'companyId',
        'gst_no',
        'business_pincode',
        'business_state',
        'business_city',
        'business_country',
        'business_address',
        'bank_name',
        'account_no',
        'ifsc_code',
        'bank_address',
        'address_title',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];
}
