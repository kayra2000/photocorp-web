<?php

namespace  App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;



class EditingPackagesController extends BaseApiController
{
    public function __construct()
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }


    public function index(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $labResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/serviceLab');
        $labServiceData = $labResponse->json() ?? [];

        return view('api.editingPackages.index',compact('company_id','labServiceData'));
    }




    public function editingPackagesOrder(Request $request)
    {
        $this->initToken($request);
        $packages =  Http::withToken($this->jwtToken)->withHeaders($this->headers)
            ->get($this->apiBaseUrl . '/editing-packages');
        $packagesData = $packages->json();
        //  dd($packagesData);

        return view('api.editingPackages.editingPackagesOrder', compact('packagesData'));
    }
}
