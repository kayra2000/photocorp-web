<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseIncome extends Model
{
    use HasFactory;
    protected $table = 'other_income_expense_account';

    protected $fillable = [
        'company_id',
        'type',
        'amount',
        'mode_of_payment',
        'payment_date',
        'event_id',
        'status',
        'remarks',
        'created_at',
        'updated_at'

    ];

    public function companyId()
    {
        return $this->belongsTo(CompanyMaster::class, 'company_id');
    }

    public function eventId()
    {
        return $this->belongsTo(EventTable::class, 'event_id');
    }
    
}
