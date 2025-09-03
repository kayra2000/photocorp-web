<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Editor extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_editors';
    protected $fillable = [
        'company_id',
        'editor_id',
        'editor_name',
        'editor_phone',
        'editor_email',
        'address',
        'state',
        'city',
        'pincode',
        'dob',
        'gender',
        'editor_password',
        'emergency_contact_person',
        'emergency_phone',
        'aadhar_no',
        'comments',
        'editor_image',
        'editor_doc',
        'editor_type',
        'editor_skills',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $dates = ['deleted_at'];
}
