<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CounterBookingEntry extends Model
{
    use HasFactory;
    protected $table = 'counter_booking_entry';
     protected $fillable = [
        'company_id',
        'counter_id',
        'customer_id',
        'studio_address',
        'total_amount',
        'discount',
        'advance',
        'grand_total',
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

    public function counterID()
{
    return $this->hasMany(CounterBookingDetails::class, 'counter_id', 'id');
}

}
