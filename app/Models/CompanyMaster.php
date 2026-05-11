<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyMaster extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'company_master';



    protected $fillable = [
        'company_id',
        'company_name',
        'email_id',
        'mobile_no',
        'contact_person',
        'alt_email',
        'alt_mobile_no',
        'logo_image',
        'pincode',
        'state',
        'city',
        'country',
        'address',
        'website_link',
        'insta_link',
        'youtube_link',
        'facebook_link',
        'linkedin_link',
        'password',
        'plan_password',
    ];

  

    public function getCompanyBusinessAddress()
    {
        return $this->hasMany(ComBusinessAddress::class, 'companyId','id');
    }
    public function getMasterPrefixByCompanyId()
    {
        return $this->hasMany(MasterPrefix::class, 'companyId','id');
    }


    
    
}
