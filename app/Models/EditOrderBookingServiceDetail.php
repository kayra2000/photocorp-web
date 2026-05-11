<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EditOrderBookingServiceDetail extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'tbl_editing_order_booking_service_details';

    protected $fillable = [
        'company_id',
        'editing_order_id',
        'editor_details_id',
        'customer_id',
        'services',
        'delivered_status',
        'quantity',
        'service_type',
        'price',
        'crew_name',
        'retention',
        'discount',
        'advance',
        'total',
        'editor_name',
        'editor_assign_date',
        'editor_delivered_date',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    protected $dates = ['deleted_at'];



    public function getServiceName()
    {
        return $this->belongsTo(ServiceLab::class, 'services', 'id');
    }

    public function getOrderBookingServiceDetails()
    {
        return $this->hasMany(EditOrderBookingServiceDetail::class, 'editing_order_id', 'id');
    }
    
     public function getEditorName()
    {
        return $this->belongsTo(Crew::class, 'editor_name', 'id');
    }

}
