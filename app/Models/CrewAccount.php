<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrewAccount extends Model
{

  protected $table = 'crew_accounts';

  protected $fillable = [
    'crew_id',
    'ceremony_id',
    'service_id',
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

  public function event()
  {
    return $this->belongsTo(EventTable::class, 'event_id');
  }

  public function ceremony()
  {
    return $this->belongsTo(Ceremony::class, 'ceremony_id');
  }

  public function services()
  {
    return $this->belongsTo(Service::class, 'service_id');
  }
}
