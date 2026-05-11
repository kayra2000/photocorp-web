<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerAccount extends Model
{

    protected $table = 'customer_accounts';

 protected $fillable = [
        'customer_id',
        'company_id',
        'event_id',
        'type',
        'ceremony_name',
        'amount',
        'balance',
        'remarks',
        'payment_type',
        'payment_date',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
