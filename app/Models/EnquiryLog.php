<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class EnquiryLog extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'enquiry_logs';
    protected $fillable = [
        'enqId',
        'company_id',
        'task_assigned',
        'enquiry_id',
        'enquiry_type',
        'event_id',
        'ceremony_ids',
        'event_tentative_date',
        'lead_for',
        'enquiry_date',
        'lead_type',
        'lead_id',
        'customer_id',
        'source_of_enquiry',
        'remark_of_source',
        'is_lead_interested',
        'followup_date',
        'ivr_no',
        'move_to_opportunity',
        'remarks',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $dates = ['deleted_at'];
}
