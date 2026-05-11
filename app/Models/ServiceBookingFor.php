<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceBookingFor extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'tbl_service_booking_for';
    protected $fillable = [
        'tblevent_id',
        'customer_id',
        'company_id',
        'event_id',
        'camera',
        'crew_id',
        'review',
        'rating',
        'ceremony_no',
        'booking_for_name',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
    protected $dates = ['deleted_at'];

    public function master_events()
    {
        return $this->belongsTo(EventTable::class, 'event_id');
    }

 

    public function master_customers()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public static function addCrew($id, $event_id)
    {
        return self::where('ceremony_no', $id)
            ->where('event_id', $event_id)
            ->with(['master_events:id,name', 'master_customers:id,customer_name'])
            ->first();
    }

    public function crew()
    {
        return $this->belongsTo(Crew::class, 'crew_id', 'id');
    }
    
    

    public function cameraType()
    {
        return $this->belongsTo(CameraType::class, 'camera','id');
    }


    
    public function ceremonyDetail()
    {
        return $this->belongsTo(EventCeremonyDetail::class, 'ceremony_no', 'ceremony_name');
    }

   
}
