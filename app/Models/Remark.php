<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Remark extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_enquiry_remarks';
    protected $fillable = [
        'enquiry_id',
        'status',
        'company_id',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];
    
    public function getUserName()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    
       public function getEnquireId()
    {
        return $this->belongsTo(Enquiry::class, 'enquiry_id', 'id');
    }

    
}
