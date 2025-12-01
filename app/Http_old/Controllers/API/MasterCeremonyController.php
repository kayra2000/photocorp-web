<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Helpers\MasterHelper;



// class MasterCeremonyController extends Controller
class MasterCeremonyController extends BaseApiController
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
        $breadcrumbTitle = 'Ceremony';
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/ceremonies');
        $ceremonies = $response->json();
        // $events = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/events');
        // $events = $events->json();
        $events = MasterHelper::event_master($company_id);
        return view('api.servicesMaster.ceremonyMaster.index', compact('ceremonies', 'breadcrumbTitle', 'events', 'company_id'));
    }
}
