<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventServiceQtyLog extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'event_service_qties_logs';
    protected $fillable = [
        'company_id',
        'tblevent_id',
        'customer_id',
        'event_id',
        'ceremony_id',
        'service_id',
        'qty',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];
}
