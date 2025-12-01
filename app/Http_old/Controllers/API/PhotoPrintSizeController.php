<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;


// class PhotoPrintSizeController extends Controller
class PhotoPrintSizeController extends BaseApiController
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
        $breadcrumbTitle = 'Photo Print Size';
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/photoprint_size');
        $photoPrintSizes = $response->json();
        return view('api.servicesMaster.photoPrintSize.index', compact('photoPrintSizes', 'breadcrumbTitle', 'company_id'));
    }
}
