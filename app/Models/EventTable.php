<?php

namespace App\Models;

use Illuminate\Console\View\Components\Alert;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventTable extends Model
{
  use HasFactory, SoftDeletes;
  protected $table = 'tbl_events';
  protected $fillable = [
    'company_id',
    'customer_id',
    'refer_by',
    'payment_type',
    'com_business_address_id',
    'event_id',
    'groom_name',
    'bride_name',
    'quotation_id',
    'enquiry_id',
    'customer_name',
    'customer_phone',
    'event_name',
    'bill_amount',
    'advanced_taken',
    'discount',
    'balance_amount',
    'event_for',
    'event_status',
    'remark',
    'album_type',
    'no_of_sheets',
    'photo_print_no',
    'media_print',
    'no_of_photos',
    'post_prodction_remarks',
    'cover_type',
    'photo_print_size',
    'highlight',
    'teaser',
    'full_movie',
    'reel',
    'e_invitation_card',
    'pen_drive',
    'status',
    'created_by',
    'updated_by',
    'deleted_by',
  ];
  protected $dates = ['deleted_at'];

  public function customer()
  {
    return $this->belongsTo(Customer::class, 'customer_id');
  }


  public function company()
  {
    return $this->belongsTo(CompanyMaster::class, 'company_id', 'id');
  }

  public function businessAddress()
  {
    return $this->belongsTo(ComBusinessAddress::class, 'com_business_address_id', 'id');
  }

  // In EventTable model

  public function eventName()
  {
    return $this->belongsTo(Event::class, 'event_name', 'id');
  }
  public function albumName()
  {
    return $this->belongsTo(AlbumType::class, 'album_type');
  }
  public function mediaPrintName()
  {
    return $this->belongsTo(MediaPrint::class, 'media_print');
  }
  public function coverTypeName()
  {
    return $this->belongsTo(CoverType::class, 'cover_type');
  }
  public function photoPrintSizeName()
  {
    return $this->belongsTo(PhotoPrintSize::class, 'photo_print_size');
  }

  public function getCeremonyData()
  {
    return $this->hasMany(EventCeremonyDetail::class, 'tblevent_id', 'id');
  }


  public function servicesData()
  {
    return $this->hasMany(Service::class, 'company_id', 'company_id');
  }

  public function crewaccounts()
  {
    return $this->hasMany(CrewAccount::class, 'event_id', 'id');
  }

  public function otherincomeexpenseaccounts()
  {
    return $this->hasMany(ExpenseIncome::class, 'event_id', 'id');
  }
}
