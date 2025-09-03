<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class UserLogs extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'users_logs';
    protected $fillable = [
        'tbl_usersID',
        'company_id',
        'name',
        'email',
        'password',
        'role',
        'status',
        'remember_token',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
    protected $dates = ['deleted_at'];
}
