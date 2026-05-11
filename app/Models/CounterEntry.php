<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CounterEntry extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'tbl_counter_entry';
    protected $fillable = [
        'counter_id',
        'company_id',
        'customer_id',
        'grand_total',
        'discount',
        'advance',
        'balance',
        'remarks',
        'office_type',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];
}
