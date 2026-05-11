<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Crew extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_crews';
    protected $fillable = [

        'company_id',
        'crew_id',
        'crew_type',
        'creweditor_type',
        'crew_name',
        'crew_phone',
        'crew_email',
        'address',
        'state',
        'city',
        'pincode',
        'dob',
        'gender',
        'crew_password',
        'emergency_contact_person',
        'emergency_phone',
        'aadhar_no',
        'comments',
        'crew_image',
        'salary',
        'crew_doc',
        'crew_skills',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $dates = ['deleted_at'];
}
