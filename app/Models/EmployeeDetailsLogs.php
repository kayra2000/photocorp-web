<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeDetailsLogs extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'employee_details_logs';
    protected $fillable = [
        'tbl_empId',
        'company_id',
        'employeeId',
        'emp_name',
        'mobile_no',
        'alternate_nu',
         'salary',
        'companyEmail',
        'personalEmail',
        'F_spouse',
        'designation',
        'department',
        'joinDate',
        'aadhar',
        'pan_card',
        'employee_type',
        'work_location',
        'jobProfile',
        'attachmentDocument',
        'uploadPicture',
        'status',
        'statusReason',
        'password',
        'plan_password',
        'currentAddress',
        'permanentAddress',
        'remark',
        'bank_name',
        'branch_name',
        'bankAccount',
        'ifscCode'
    ];

    protected $dates = ['deleted_at'];
}
