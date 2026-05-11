<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuotationService extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'quotation_services';

    protected $fillable = [
        'quotation_id',
        'company_id',
        'quotation_type',
        'ceremony_name',
        'services',
        'qty',
        'price',
        'total',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    protected $dates = ['deleted_at'];

    public function ceremony()
    {
        return $this->belongsTo(Ceremony::class, 'ceremony_name', 'id');
    }

    public function servicesData()
    {
        return $this->belongsTo(Service::class, 'services', 'id');
    }
}
