<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

// class CrewSkillsController extends Controller
class CrewSkillsController extends BaseApiController
{
    public function __construct()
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
        $breadcrumbTitle = 'Crew Skills';
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/crew-skills');
        $crewSkills = $response->json();
        return view('api.crew-skills.index', compact('crewSkills', 'breadcrumbTitle', 'company_id'));
    }


    /**
     * Show the form for creating a new resource.
     */
}
