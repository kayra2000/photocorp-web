<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegisterUser extends Model
{
    use HasFactory;
    protected $table = 'register_user';

    protected $fillable = [
        'studio_name',
        'contact_person',
        'email',
        'mobile',
        'address',
        'remarks',
        'password',
        'plan_password',
    ];

    protected $hidden = [
        'password',
        'plan_password',
        'remember_token',
    ];
}
