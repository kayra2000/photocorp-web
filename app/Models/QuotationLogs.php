<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotationLogs extends Model
{
    use HasFactory;

    protected $table = 'tbl_quotations_logs';
    protected $fillable = [
        'tbl_quotation_id',
        'company_id',
        'q_id',
        'com_business_address_id',
        'footer_text',
        'header_text',
        'title',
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
}
