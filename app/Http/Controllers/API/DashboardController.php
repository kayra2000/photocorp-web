<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\MasterHelper;
use Illuminate\Support\Facades\Http;


// class DashboardController extends Controller
class DashboardController extends BaseApiController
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

        // Get today enquiries
        $response = Http::withToken($this->jwtToken)
            ->withHeaders($this->headers)
            ->get($this->apiBaseUrl . '/getTodayEnquiriesData');
        $enquiriesData = $response->json();

        // Get company logo
        // $response1 = Http::withToken($this->jwtToken)
        //     ->withHeaders($this->headers)
        //     ->get($this->apiBaseUrl . '/getCompanyLogo');
        // $companyLogoData = $response1->json();
        $companyLogoData = MasterHelper::getCompanyLogo($company_id);

        $baseUrl = rtrim($this->apiBaseUrl, '/api');

        $breadcrumbTitle = 'Dashboard';

        $role = strtolower(session()->get('user_role', ''));

        switch ($role) {
            case 'crew':
                $breadcrumbTitle = 'Crew Dashboard';
                return view('api.crewDashboard', compact('breadcrumbTitle', 'companyLogoData', 'baseUrl'));
            case 'editor':
                $breadcrumbTitle = 'Editor Dashboard';
                return view('api.crewDashboard', compact('breadcrumbTitle', 'companyLogoData', 'baseUrl'));
            case 'both':
                $breadcrumbTitle = 'Crew & Editor Dashboard';
                return view('api.crewDashboard', compact('breadcrumbTitle', 'companyLogoData', 'baseUrl'));
            default:
                return view('api.dashboard', compact('breadcrumbTitle', 'enquiriesData', 'companyLogoData', 'baseUrl'));
        }
    }


    public function homePage(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $companyLogoData = MasterHelper::getCompanyLogo($company_id);
        // dd($companyLogoData);
        $baseUrl = rtrim($this->apiBaseUrl, '/api');
        $breadcrumbTitle = 'Dashboard';
        $user_name = session('user_name');
        $role = strtolower(session()->get('user_role', ''));
        return view('api.home', compact('breadcrumbTitle', 'companyLogoData', 'baseUrl', 'user_name'));
    }
}
