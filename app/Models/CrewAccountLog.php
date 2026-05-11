<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrewAccountLog extends Model
{
    use HasFactory;

    protected $table = 'crew_accounts_logs';

    protected $fillable = [
        'tbl_crewAccountId',
        'crew_id',
        'crew_type',
        'charges',
        'advance',
        'payment_mode',
        'balance',
        'event_id',
        'company_id',
        'remarks',
        'payment_date',
    ];
}
