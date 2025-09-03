<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;

// class SourceEnquiryController extends Controller
class SourceEnquiryController extends BaseApiController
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
        $breadcrumbTitle = 'Source Enquiry';
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/source_enquiry');
        $sourceEnquiries = $response->json();
        return view('api.servicesMaster.sourceOfEnquiry.index', compact('sourceEnquiries', 'breadcrumbTitle', 'company_id'));
    }
}
