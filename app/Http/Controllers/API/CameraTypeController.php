<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;

// class CameraTypeController extends Controller
class CameraTypeController extends BaseApiController
{
    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }


    public function index(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Camera Type';
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/cameratypes');
        $cameraTypes = $response->json();
        return view('api.servicesMaster.cameraType.index', compact('cameraTypes', 'breadcrumbTitle', 'company_id'));
    }
}
