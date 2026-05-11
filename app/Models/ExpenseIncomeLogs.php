<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseIncomeLogs extends Model
{
    use HasFactory;

    protected $table = 'other_income_expense_account_logs';

    protected $fillable = [
        'tbl_expenseId',
        'company_id',
        'type',
        'amount',
        'payment_date',
        'event_id',
        'status',
        'remarks',
        'created_at',
        'updated_at'
    ];
}
