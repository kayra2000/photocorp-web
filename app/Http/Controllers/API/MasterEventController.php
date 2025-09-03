<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Helpers\MasterHelper;



class MasterEventController extends BaseApiController
// class MasterEventController extends Controller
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
        $breadcrumbTitle = 'Event';
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/events');
        // $events = $response->json();
        $events = MasterHelper::event_master($company_id);
        // dd($events);

        return view('api.servicesMaster.eventMaster.index', compact('events', 'breadcrumbTitle', 'company_id'));
    }
}
