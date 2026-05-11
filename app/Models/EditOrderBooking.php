<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EditOrderBooking extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'tbl_editing_order_booking';

    protected $fillable = [
        'company_id',
        'order_id',
        'com_business_address_id',
        'customer_id',
        'event_name',
        'event_for',
        'discount',
        'advance',
        'grandTotal',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    protected $dates = ['deleted_at'];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function eventName()
    {
        return $this->belongsTo(Event::class, 'event_name');
    }

    
    public function businessAddress()
    {
        return $this->belongsTo(ComBusinessAddress::class, 'com_business_address_id', 'id');
    }
    public function getOrderBookingDetails()
    {
        return $this->hasMany(EditOrderBookingDetail::class, 'editing_order_id', 'id');
    }

    public function getOrderBookingServiceDetails()
    {
        return $this->hasMany(EditOrderBookingServiceDetail::class, 'editing_order_id', 'id');
    }
    
}


    
