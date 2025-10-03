<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CounterCustomerMaster extends Model
{
    use HasFactory;
    protected $table = 'counter_customer_master';
    protected $fillable = [
        'company_id',
        'customer_name',
        'mobile_no',
        'email',
        'remark',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
