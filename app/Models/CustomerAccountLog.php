<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerAccountLog extends Model
{

    protected $table = 'customeraccount_logs';

    protected $fillable = [
        'tbl_customerAccountId',
        'company_id',
        'event_id',
        'customer_id',
        'type',
        'ceremony_name',
        'amount',
        'balance',
        'payment_type',
        'payment_date',
        'remarks',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
