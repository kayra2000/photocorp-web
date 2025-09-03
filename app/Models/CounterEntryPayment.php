<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CounterEntryPayment extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'tbl_counter_entry_payment';
    protected $fillable = [
        'company_id',
        'counter_id',
        'customer_id',
        'advance',
        'remarks',
        'payment_date',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];
}
