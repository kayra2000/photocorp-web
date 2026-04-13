<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enquiry extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_enquiries';
    protected $fillable = [
        'company_id',
        'enquiry_id',
        'ceremony_id',
        'enquiry_date',
        'lead_type',
        'enquiry_type',
        'event_id',
        'contact_person',
        'event_tentative_date',
        'lead_for',
        'lead_id',
        'customer_id',
        'source_of_enquiry',
        'remark_of_source',
        'is_lead_interested',
        'followup_date',
        'ivr_no',
        'move_to_opportunity',
        'task_assigned',
        'function_end_date',
        'remarks',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $dates = ['deleted_at'];

    public function getLeadData()
    {
        return $this->belongsTo(Lead::class, 'lead_id');
    }
    
    
    public function employee()
    {
        return $this->belongsTo(EmployeeDetails::class, 'task_assigned', 'id')->withTrashed();
    }


    public function getCustomerData()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function getEventData()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }


    public function getCeremonyData()
    {
        return $this->hasMany(EnquiryCeremony::class, 'enquiry_id', 'id')->with('ceremony');
    }

    public function getEnquiryCeremony()
    {
        return $this->hasMany(EnquiryCeremony::class, 'enquiry_id');
    }



    public function getSourceEnquiry()
    {
        return $this->belongsTo(SourceEnquiry::class, 'source_of_enquiry');
    }

    // To Get Quotaion Data

    public function lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function source()
    {
        return $this->belongsTo(SourceEnquiry::class, 'source_of_enquiry');
    }

    public function quotation()
    {
        return $this->hasOne(Quotation::class, 'enquiry_id');
    }

    public function event()
    {
        return $this->hasOne(EventTable::class, 'enquiry_id');
    }


    public function getQuotationFormat()
    {
        return $this->hasOne(Quotation::class, 'enquiry_id');
    }
}
