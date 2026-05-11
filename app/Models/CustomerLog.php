<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerLog extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'customer_logs';
    protected $fillable = [
        'tbl_customerId',
        'company_id',
        'customer_id',
        'customer_name',
        'customer_email',
        'password',
        'contact_person',
        'mobile_no',
        'alternate_mobile_no',
        'address',
        'state',
        'city',
        'pincode',
        'gst_no',
        'anniversary_date',
        'date_of_birth',
        'facebook_id',
        'instagram',
        'comments',
        'customer_type',
        'status',
        'password',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    protected $dates = ['deleted_at'];
}
