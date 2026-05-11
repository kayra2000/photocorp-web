<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
  use HasFactory, SoftDeletes;
  protected $table = 'master_customers';
  protected $fillable = [
    'customer_id',
    'company_id',
    'customer_name',
    'customer_email',
    'password',
    'contact_person',
    'mobile_no',
    'alternate_mobile_no',
    'address',
    'state',
    'city',
    'pincode',
    'gst_no',
    'anniversary_date',
    'date_of_birth',
    'facebook_id',
    'instagram',
    'comments',
    'customer_type',
    'status',
    'password',
    'created_by',
    'updated_by',
    'deleted_by',
  ];
  protected $dates = ['deleted_at'];
  
  public function getEventTableDataByCustomerId()
  {
    return $this->hasMany(EventTable::class, 'customer_id');
  }
}
