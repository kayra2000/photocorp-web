<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class MasterPrefix extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_prefix';
    protected $fillable = [
        'companyId',
        'crew_prefix',
        'crew_start_value',
        'customer_prefix',
        'customer_start_value',
        'enquiry_prefix',
        'enquiry_start_value',
        'quotation_prefix',
        'quotation_start_value',
        'invgst_prefix',
        'invgst_start_value',
        'invwithoutgst_prefix',
        'invwithoutgst_start_value',
        'tbl_event_prefix',
        'tbl_event_start_value',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    protected $dates = ['deleted_at'];
}
