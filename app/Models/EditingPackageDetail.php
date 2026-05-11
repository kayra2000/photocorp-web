<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EditingPackageDetail extends Model
{
    use SoftDeletes;
    protected $table = 'package_details';
     protected $fillable = [
        'company_id',
        'editing_package_id',
        'service_name',
        'rate',
        'quantity',
        'total',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    public function editingPackage()
    {
        return $this->belongsTo(EditingPackage::class, 'editing_package_id');
    }
    
       public function getServiceName()
    {
        return $this->belongsTo(ServiceLab::class, 'service_name', 'id');
    }
}