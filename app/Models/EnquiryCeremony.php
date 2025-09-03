<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EnquiryCeremony extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'enquiry_ceremonies';
    protected $fillable = [
        'company_id',
        'event_id',
        'ceremony_id',
        'enquiry_id',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];

    public function ceremony()
    {
        return $this->belongsTo(Ceremony::class, 'ceremony_id');
    }

 
    
}
