<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrewCeremonyServiceCharges extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_crew_ceremony_services';

    protected $fillable = [
        'company_id',
        'crew_id',
        'ceremony_id',
        'service_id',
        'payment',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
    protected $dates = ['deleted_at'];



    public function ceremony()
    {
        return $this->belongsTo(Ceremony::class, 'ceremony_id', 'id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }
}
