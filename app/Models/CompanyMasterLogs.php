<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyMasterLogs extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'company_master_logs';
    protected $fillable = [
        'tbl_companyId',
        'company_id',
        'company_name',
        'email_id',
        'mobile_no',
        'contact_person',
        'alt_email',
        'alt_mobile_no',
        'logo_image',
        'gst_no',
        'bank_name',
        'account_no',
        'ifsc_code',
        'bank_address',
        'pincode',
        'state',
        'city',
        'country',
        'address',
        'bill_pincode',
        'bill_state',
        'bill_city',
        'bill_country',
        'bill_address',
    ];
}
