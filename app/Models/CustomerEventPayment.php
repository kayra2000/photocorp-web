<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerEventPayment extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'tbl_customer_event_payments';
    protected $fillable = [
        'customer_id',
        'tblevent_id',
        'company_id',
        'event_id',
        'advanced_taken',
        'discount',
        'bill_amount',
        'balance_amount',
        'remarks',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
    protected $dates = ['deleted_at'];
}
