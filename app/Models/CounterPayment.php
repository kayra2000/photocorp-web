<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CounterPayment extends Model
{
    use HasFactory;
    protected $table = 'counter_payment';
    protected $fillable = [
        'company_id',
        'counter_id',
        'product_id',
        'customer_id',
        'balance',
        'payment_type',
        'payment_date',
        'amount',
        'remark',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function customerName()
    {
        return $this->belongsTo(CounterCustomerMaster::class, 'customer_id');   
    }
}
