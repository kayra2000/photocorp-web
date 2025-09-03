<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ceremony extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_ceremonies';
    protected $fillable = [
        'name',
        'status',
        'event_id',
        'company_id',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

  }
