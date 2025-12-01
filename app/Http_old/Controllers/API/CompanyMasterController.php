<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompanyMaster;
use Illuminate\Auth\Events\Validated;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Mail\StudioMailSend;
use Illuminate\Support\Facades\Mail;


class CompanyMasterController extends BaseApiController
{

    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }



    /**
     * Display a listing of the resource.
     */




    public function index(Request $request, $id = null)
    {

        $this->initToken($request);
        $breadcrumbTitle = 'Studio Master';
        $response = Http::withToken($this->jwtToken)->get($this->apiBaseUrl . '/companyMaster');
        $companyMasters = $response->json();
        $baseUrl = rtrim($this->apiBaseUrl, '/api');


        if ($id) {
            $response = Http::withToken($this->jwtToken)->get($this->apiBaseUrl . "/companyMaster/{$id}");

            if ($response->successful()) {
                $companyMaster = $response->json();
                // dd($companyMaster);
                return view('api.companyMaster.index', compact('companyMaster', 'baseUrl', 'breadcrumbTitle'));
            } else {

                return redirect()->route('api.getCompanyMaster.index')->withErrors('Studio Master not found or API error.');
            }
        }

        return view('api.companyMaster.index', compact('breadcrumbTitle', 'baseUrl', 'companyMasters'));
    }




    public function show(Request $request)
    {
        $this->initToken($request);
        $response = Http::withToken($this->jwtToken)->get($this->apiBaseUrl . '/companyMaster');
        $baseUrl = rtrim($this->apiBaseUrl, '/api');

        if ($response->unauthorized()) {
            return redirect()->route('api.login')->with('error', 'Unauthorized. Please login again.');
        }

        $companyMasters = $response->json() ?? [];
        // dd($companyMasters);
        return view('api.companyMaster.show', compact('companyMasters', 'baseUrl'));
    }
}
