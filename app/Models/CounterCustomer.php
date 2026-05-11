<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CounterCustomer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tbl_counter_customer';
    protected $fillable = [
        'company_id',
        'customer_id',
        'customer_name',
        'customer_mobile',
        'customer_email',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];
}
