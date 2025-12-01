<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{



    public function login()
    {

        $breadcrumbTitle = 'Login';
        return view('api.login', compact('breadcrumbTitle'));
    }
    

    public function forgotPassword()
    {
        $breadcrumbTitle = 'Forgot Password';
        return view('api.forgotPassword', compact('breadcrumbTitle'));
    }


}
