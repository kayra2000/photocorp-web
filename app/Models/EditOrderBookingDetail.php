<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EditOrderBookingDetail extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'tbl_editing_order_booking_details';

    protected $fillable = [
        'company_id',
        'editing_order_id',
        'customer_id',
        'file_no',
        'file_type',
        'file_received_in',
        'file_received_date',
        'file_name',
        'file_location',
        'package_name',
        'remarks',
        'service_type',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    protected $dates = ['deleted_at'];

    public function getServiceData()
    {
        return $this->hasMany(EditOrderBookingServiceDetail::class, 'editor_details_id', 'id');
    }


    
     public function getOrderData()
    {
        return $this->belongsTo(EditOrderBooking::class, 'editing_order_id', 'id');
    }


    public function getOrderBookingDetails()
    {
        return $this->hasMany(EditOrderBookingDetail::class, 'editing_order_id', 'id');
    }
}
