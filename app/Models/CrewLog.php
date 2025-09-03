<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrewLog extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'crew_logs';
    protected $fillable = [

        'tbl_crewId',
        'company_id',
        'crew_id',
        'crew_name',
        'crew_phone',
        'crew_email',
        'address',
        'state',
        'city',
        'pincode',
        'dob',
        'gender',
        'crew_skills',
        'salary',
        'crew_password',
        'emergency_contact_person',
        'emergency_phone',
        'creweditor_type',
        'aadhar_no',
        'comments',
        'crew_image',
        'crew_doc',
        'crew_type',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $dates = ['deleted_at'];
}
