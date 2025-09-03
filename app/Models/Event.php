<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_events';
    protected $fillable = [
        'name',
        'company_id',
        'charges',
        'status',
        'company_id',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];
    
    
    public function eventName()
    {
        return $this->belongsTo(Event::class, 'event_name', 'id');
    }
}
