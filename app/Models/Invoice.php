<?php

namespace App\Models;

use Faker\Provider\ar_EG\Company;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Invoice extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'invoices';


    protected $fillable = [
        'company_id',
        'customer_billing_address_id',
        'invoice_type',
        'invoice_no',
        'customer_id',
        'event_id',
        'amount',
        'sgst',
        'cgst',
        'igst',
        'total_tax',
        'total_amount',
        'discount',
        'date',
        'created_by',
        'updated_by',
        'deleted_by',
        'remarks',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Relationships
    public function company()
    {
        return $this->belongsTo(
            CompanyMaster::class,
            'company_id',        // Foreign key in invoices table
            'id'         // Primary key in company_master table
        );
    }

    public function companyBillingAddress()
    {
        return $this->belongsTo(ComBusinessAddress::class, 'customer_billing_address_id', 'id');
    }


    public static function createWithTaxes(array $data)
    {
        $amount = $data['amount'] ?? 0;
        $discount = $data['discount'] ?? 0;

        if ($data['invoice_type'] === 'With GST') {
            $data['sgst'] = $amount * 0.09;
            $data['cgst'] = $amount * 0.09;
            $data['igst'] = 0;
            $data['total_tax'] = $data['sgst'] + $data['cgst'];
        } else {
            $data['sgst'] = 0;
            $data['cgst'] = 0;
            $data['igst'] = 0;
            $data['total_tax'] = 0;
        }

        $data['total_amount'] = $amount + $data['total_tax'] - $discount;

        return self::create($data);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function event()
    {
        return $this->belongsTo(EventTable::class, 'event_id', 'event_name');
    }

    public function studio()
    {
        return $this->belongsTo(CompanyMaster::class, 'company_id');
    }

     public function eventMaster()
    {
        return $this->hasOneThrough(
            Event::class,        
            EventTable::class,   
            'id',               // Foreign key on EventTable (matches event_id in Invoice)
            'id',               // Foreign key on Event (matches event_name in EventTable)
            'event_id',         // Local key on Invoice
            'event_name'        // Local key on EventTable
        );
    }

}