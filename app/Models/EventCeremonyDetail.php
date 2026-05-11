<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventCeremonyDetail extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'tbl_event_ceremony_details';
    protected $primaryKey = 'ceremony_id'; // Custom primary key
    public $incrementing = true; // Ensures auto-incrementing
    protected $keyType = 'int'; // Ensures it's an integer
    protected $appends = ['qtys'];

    protected $fillable = [
        'tblevent_id',
        'customer_id',
        'company_id',
        'event_id',
        'ceremony_no',
        'ceremony_name',
        'ceremony_start_date',
        'ceremony_end_date',
        'ceremony_start_time',
        'ceremony_end_time',
        'ceremony_location',
        'service_booking_for',
        'ceremony_venue',
        'ceremony_remark',
        'Videographer',
        'Photographer',
        'Lightman',
        'Candid_Photographer',
        'Cinematographer',
        'Drone_Pilot',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
    protected $dates = ['deleted_at'];



    public function ceremony()
    {
        return $this->belongsTo(Ceremony::class, 'ceremony_name', 'id');
    }


    public function eventTable()
    {
    return $this->belongsTo(EventTable::class, 'id', 'tblevent_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function services()
    {
        return $this->hasMany(ServiceBookingFor::class, 'ceremony_no', 'ceremony_name');
    }


    public function getQtysAttribute()
    {
        $qtyMap = [];

        $bookingForIds = explode(',', $this->service_booking_for);

        $qtyData = EventServiceQty::where('tblevent_id', $this->tblevent_id)
            ->whereIn('service_id', $bookingForIds)
            ->where('ceremony_id', $this->ceremony_name)
            ->get(['service_id', 'qty']);

        foreach ($qtyData as $item) {
            $qtyMap[$item->service_id] = $item->qty;
        }


        return $qtyMap;
    }
    
    
}
