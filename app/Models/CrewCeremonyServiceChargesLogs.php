<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrewCeremonyServiceChargesLogs extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_crew_ceremony_services_logs';

    protected $fillable = [
        'master_crew_ceremony_services_id',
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
}
