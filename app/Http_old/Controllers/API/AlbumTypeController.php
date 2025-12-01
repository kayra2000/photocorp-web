<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;



// class AlbumTypeController extends Controller
class AlbumTypeController extends BaseApiController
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
        $breadcrumbTitle = 'Album Type';
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)
        ->get($this->apiBaseUrl . '/albumtypes');
        $albumTypes = $response->json();
        // dd($albumTypes);
        return view('api.servicesMaster.albumType.index', compact('albumTypes', 'breadcrumbTitle', 'company_id'));
    }
}
