<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;


class UserAccessManageController extends BaseApiController
{
    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }

    public function userAccess(Request $request)
    {

        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'User Access Management';
        return view('api.userAccessManagement', compact('breadcrumbTitle', 'company_id'));
    }


    public function showUserAccess(Request $request, $id)
    {
        $breadcrumbTitle = 'Employee';
        $this->initToken($request);
        $company_id = session('company_id');
        $user_id = $request->id;
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/giveUserAccess/{$id}");
        $userAccessDetails = $response->json() ?? [];
        // dd($user_id);

        return view('api.userAccessManagement', compact('breadcrumbTitle', 'userAccessDetails', 'company_id', 'user_id'));
    }
}
