<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrewAccount extends Model
{

    protected $table = 'crew_accounts';

    protected $fillable = [
        'crew_id',
        'crew_type',
        'charges',
        'advance',
        'balance',
        'event_id',
        'company_id',
        'remarks',
        'payment_date',

    ];


   
}
