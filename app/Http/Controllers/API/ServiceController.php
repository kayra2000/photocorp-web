<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;



// class ServiceController extends Controller
class ServiceController extends BaseApiController
{
    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }



    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/services');
        $services = $response->json();
        $breadcrumbTitle = 'Services Rate Card';

        return view('api.servicesMaster.services.index', compact('services', 'breadcrumbTitle', 'company_id'));
    }

    /**
     * Store a newly created resource in storage.
     */


    /**
     * Display the specified resource.
     */
}
