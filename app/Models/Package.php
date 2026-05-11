<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Package extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_packages';

    protected $fillable = [
        'company_id',
        'package_name',
        'package_type',
        'event_name',
        'charges',

        'album_type',
        'no_of_sheets',
        'photo_print_no',
        'media_print',
        'no_of_photos',
        'post_production_remarks',
        'cover_type',
        'photo_print_size',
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


    public function getPackageServices()
    {
        return $this->hasMany(PackageService::class, 'package_id', 'id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_name', 'id');
    }
      public function AlbumType()
    {
        return $this->belongsTo(AlbumType::class, 'album_type', 'id');
    }

    public function CoverType()
    {
        return $this->belongsTo(CoverType::class, 'cover_type', 'id');
    }

    public function MediaPrint()
    {
        return $this->belongsTo(MediaPrint::class, 'media_print', 'id');
    }

    public function PhotoPrintSize()
    {
        return $this->belongsTo(PhotoPrintSize::class, 'photo_print_size', 'id');
    }
}
