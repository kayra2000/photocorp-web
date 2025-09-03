<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EditingPackage extends Model
{
    use SoftDeletes;

    protected $table = 'editing_package';

    protected $fillable = [
        'company_id',
        'title',
        'grand_total',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    public function details()
    {
        return $this->hasMany(EditingPackageDetail::class, 'editing_package_id');   
    }
}
