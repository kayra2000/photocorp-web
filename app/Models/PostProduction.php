<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostProduction extends Model
{
    protected $table = 'postproductions';

    protected $fillable = [
        'company_id',
        'event_id',
        'ceremony_id',
        'crew_id',
        'editor_id',
        'service_id',
        'file_name',
        'file_location',
        'upload_date',
        'due_date',
        'deliverd_date',
        'remarks',
        'deliverd_status',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',

    ];


    public function editor()
    {
        return $this->belongsTo(Crew::class, 'editor_id', 'id');
    }


    public function ceremony()
    {
        return $this->belongsTo(Ceremony::class, 'ceremony_id', 'id');
    }


    public function event()
    {
        return $this->belongsTo(EventTable::class, 'event_id', 'id');
    }


    public function services()
    {
        return $this->belongsTo(ServiceBookingFor::class, 'service_id', 'booking_for_name');
    }

    public function crews()
    {
        return $this->belongsTo(Crew::class, 'crew_id', 'id');
    }


    public function eventName()
    {
        return $this->belongsTo(Event::class, 'event_name', 'id');
    }

    public function masterEvent()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }


    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function company()
    {
        return $this->belongsTo(CompanyMaster::class, 'company_id', 'id');
    }
}
