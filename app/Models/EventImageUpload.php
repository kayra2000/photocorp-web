<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Tymon\JWTAuth\Claims\Custom;

class EventImageUpload extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'event_uploaded_images';
    protected $fillable = [
        'company_id',
        'customer_id',
        'event_id',
        'service_id',
        'crew_id',
        'ceremony_id',
        'customer_approved',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    public function eventImages()
    {
        return $this->hasMany(EventImageDetails::class, 'event_upload_img_id', 'id');
    }

    public function eventName()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }

    public function tblEvent()
    {
        return $this->belongsTo(EventTable::class, 'event_id', 'event_name');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }

    public function ceremony()
    {
        return $this->belongsTo(Ceremony::class, 'ceremony_id', 'id');
    }

     public function eventCeremonyDetails()
    {
        return $this->belongsTo(EventCeremonyDetail::class, 'ceremony_id', 'ceremony_name');
    }

    


    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
}
