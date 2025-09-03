<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadLog extends Model
{
    use HasFactory;
    protected $table = 'lead_logs';
    protected $fillable = [
        'leadId',
        'company_id',
        'name',
        'email_id',
        'mobile_no',
        'contact_person',
        'alternate_contact_no',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $dates = ['deleted_at'];
}
