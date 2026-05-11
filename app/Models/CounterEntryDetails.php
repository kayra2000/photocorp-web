<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CounterEntryDetails extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'tbl_counter_entry_details';
    protected $fillable = [
        'company_id',
        'counter_id',
        'customer_id',
        'printing_name',
        'print_size',
        'print_type',
        'charges',
        'qty',
        'total_charges',
        'delivered_date',
        'office_type',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];
}
