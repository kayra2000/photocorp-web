<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CounterBookingDetails extends Model
{
    use HasFactory;
    protected $table = 'counter_booking_details';
    protected $fillable = [
        'company_id',
        'counter_id',
        'product_id',
        'customer_id',
        'selling_price',
        'buy_price',
        'qty',
        'total_amount',
        'due_date',
        'delivered_date',
        'remark',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function productName()
    {
        return $this->belongsTo(ProductMaster::class, 'product_id');   
    }

    public function counterID()
    {
        return $this->belongsTo(CounterBookingEntry::class, 'counter_id');   
    }

    public function customerName()
    {
        return $this->belongsTo(CounterCustomerMaster::class, 'customer_id');   
    }
}
