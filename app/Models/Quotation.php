<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quotation extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'tbl_quotations';
    protected $fillable = [
        'company_id',
        'q_id',
        'com_business_address_id',
        'footer_text',
        'header_text',
        'title',
        'post_pro_images',
        'pre_pro_image',
        'enquiry_id',
        'customer_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'quotation_type',
        'event_name',
        'charges',
        'ceremony_name',
        'package_name',
        'services',
        'album_type',
        'no_of_albums',
        'quotation_valid_date',
        'function_end_date',
        'function_start_date',
        'no_of_sheets',
        'photo_print_no',
        'media_print',
        'no_of_photos',
        'post_production_remarks',
        'cover_type',
        'photo_print_size',
        'remarks',
        'qty',
        'price',
        'highlight',
        'teaser',
        'full_movie',
        'reel',
        'e_invitation_card',
        'pen_drive',
        'grand_total',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',

    ];

    protected $dates = ['deleted_at'];

    public function event()
    {
        return $this->hasOne(EventTable::class, 'quotation_id', 'id');
    }


    public function ComBusinessAddress()
    {
        return $this->belongsTo(ComBusinessAddress::class, 'com_business_address_id', 'id');
    }

    public function QuotationFormat()
    {
        return $this->belongsTo(QuotationFormat::class, 'title', 'id');
    }

    public function getQuotationCeremony()
    {
        return $this->hasMany(QuotationService::class, 'quotation_id');
    }



    public function studio()
    {
        return $this->belongsTo(CompanyMaster::class, 'company_id', 'id');
    }
    public function eventName()
    {
        return $this->belongsTo(Event::class, 'event_name');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function albumType()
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

    public function getUserName()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
