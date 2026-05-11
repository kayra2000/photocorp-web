<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CustomerAccount;
use App\Models\CrewSkills;
use App\Helpers\MasterHelper;
use App\Models\Customer;
use App\Models\EventTable;
use App\Models\CompanyMaster;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\CustomerEventPayment;
use App\Models\EventImageUpload;
use Illuminate\Support\Facades\Http;

class DashboardController extends BaseApiController
{
    public function __construct()
    {
        parent::__construct();
        $this->middleware('jwt.verify');
    }

    public function index(Request $request)
    {
        $this->initToken($request);
        $company_id = $request->header('X-Company-ID') ?? $request->company_id ?? session('company_id');
        $companyLogoData = MasterHelper::getCompanyLogo($company_id);
        $baseUrl = rtrim($this->apiBaseUrl, '/api');
        $role = strtolower($request->header('X-User-Role') ?? $request->role ?? session()->get('user_role', ''));
        $breadcrumbTitle = 'Dashboard';

        // Fetching dashboard data via API call as requested
        $endpoint = '/dashboard';
        if (in_array($role, ['crew', 'editor', 'both'])) $endpoint = '/dashboard/crew';
        elseif ($role === 'customer') $endpoint = '/dashboard/customer';

        $response = Http::withToken($this->jwtToken)
            ->withHeaders($this->headers)
            ->get($this->apiBaseUrl . $endpoint);
        
        $apiData = $response->json();

        switch ($role) {
            case 'crew':
            case 'editor':
            case 'both':
                return $this->crewDashboard($company_id, $companyLogoData, $baseUrl, false);

            case 'customer':
                return $this->customerDashboard($company_id, $companyLogoData, $baseUrl, false);

            default:
                return $this->adminDashboard($company_id, $companyLogoData, $baseUrl, false);
        }
    }


    public function getCrewType(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $crewSkills = CrewSkills::where('status', 1)
            ->where('company_id', $company_id)
            ->get();

        $crewSkillsWithCounts = $crewSkills->map(function ($skill) use ($company_id) {
            $count = DB::table('master_crews')
                ->where('company_id', $company_id)
                ->whereRaw("FIND_IN_SET(?, crew_skills)", [$skill->id])
                ->count();

            return [
                'id' => $skill->id,
                'name' => $skill->skill_name,
                'count' => $count,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $crewSkillsWithCounts
        ]);
    }

    public function getTotalCollection(Request $request)
    {
        $company_id = $request->header('X-Company-ID');

        if (!$company_id) {
            return response()->json(['message' => 'Company ID is missing'], 400);
        }

        $collections = CustomerAccount::select(
            DB::raw('MONTH(payment_date) as month'),
            DB::raw('SUM(amount) as total')
        )
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->groupBy(DB::raw('MONTH(payment_date)'))
            ->orderBy(DB::raw('MONTH(payment_date)'))
            ->get();

        return response()->json($collections);
    }

    public function getCeremonyWiseBooking(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $ceremonyCounts = DB::table('tbl_event_ceremony_details as ecd')
            ->join('master_ceremonies as c', 'ecd.ceremony_name', '=', 'c.id')
            ->select('ecd.ceremony_name', 'c.name', DB::raw('COUNT(*) as count'))
            ->where('ecd.status', 1)
            ->where('ecd.company_id', $company_id)
            ->groupBy('ecd.ceremony_name', 'c.name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $ceremonyCounts
        ]);
    }

     public function apiIndex(Request $request)
    {
        $this->initToken($request);
        $company_id = $request->header('X-Company-ID') ?? $request->company_id ?? session('company_id');
        $role = strtolower($request->header('X-User-Role') ?? $request->role ?? session()->get('user_role', ''));
        
        $data = [];
        switch ($role) {
            case 'crew':
            case 'editor':
            case 'both':
                $data = $this->crewDashboard($company_id, null, null, true);
                break;
            case 'customer':
                $data = $this->customerDashboard($company_id, null, null, true);
                break;
            default:
                $data = $this->adminDashboard($company_id, null, null, true);
                break;
        }

        return response()->json([
            'status' => 'success',
            'role' => $role,
            'data' => $data
        ]);
    }

     protected function adminDashboard($company_id, $companyLogoData, $baseUrl, $isApi = false)
    {
        $breadcrumbTitle = 'Dashboard';

        // API Call for enquiries
        $response = Http::withToken($this->jwtToken)
            ->withHeaders($this->headers)
            ->get($this->apiBaseUrl . '/getTodayEnquiriesData');
        $enquiriesData = $response->json();

        // Crew Skills Data
        $dashboard_crewskills_data = DB::table('crew_skill as cs')
            ->select('cs.id', 'cs.skill_name', DB::raw("COUNT(mc.id) as count"))
            ->leftJoin('master_crews as mc', function ($join) use ($company_id) {
                $join->on(DB::raw("FIND_IN_SET(cs.id, mc.crew_skills)"), ">", DB::raw("0"))
                     ->where('mc.company_id', '=', $company_id);
            })
            ->where('cs.status', 1)
            ->where('cs.company_id', $company_id)
            ->groupBy('cs.id', 'cs.skill_name')
            ->get();

        // Event Wise Data
        $dashboard_event_data = DB::table('tbl_events as ecd')
            ->join('master_events as c', 'ecd.event_name', '=', 'c.id')
            ->select('ecd.event_name', 'c.name', DB::raw('COUNT(*) as count'))
            ->where('ecd.company_id', $company_id)
            ->groupBy('ecd.event_name', 'c.name')
            ->get();

        // Ceremony Data
        $dashboard_ceremony_data = DB::table('tbl_event_ceremony_details as ecd')
            ->join('master_ceremonies as c', 'ecd.ceremony_name', '=', 'c.id')
            ->select('ecd.ceremony_name', 'c.name', DB::raw('COUNT(*) as count'))
            ->where('ecd.status', 1)
            ->where('ecd.company_id', $company_id)
            ->groupBy('ecd.ceremony_name', 'c.name')
            ->get();

        // Location Data
        $dashboard_state_data = DB::table('master_customers')
            ->select('state as name', DB::raw('count(*) as count'))
            ->where('company_id', $company_id)
            ->groupBy('state')
            ->get();

        $dashboard_city_data = DB::table('master_customers')
            ->select('city as name', DB::raw('count(*) as count'))
            ->where('company_id', $company_id)
            ->groupBy('city')
            ->get();

        // Monthly Data
        $dashboard_month_data = DB::table('tbl_event_ceremony_details')
            ->select(
                DB::raw("DATE_FORMAT(ceremony_start_date, '%M - %Y') as name"),
                DB::raw('COUNT(*) as count')
            )
            ->where('company_id', $company_id)
            ->whereNotNull('ceremony_start_date')
            ->groupBy(DB::raw("DATE_FORMAT(ceremony_start_date, '%M - %Y')"))
            ->orderBy(DB::raw("MIN(ceremony_start_date)"), 'asc')
            ->get();

        // Crew Rating Data
        $dashboard_crew_data = DB::table('tbl_service_booking_for')
            ->join('master_crews', 'tbl_service_booking_for.crew_id', '=', 'master_crews.id')
            ->select(
                'tbl_service_booking_for.crew_id',
                'master_crews.crew_name as name',
                DB::raw('SUM(rating) as total'),
                DB::raw('ROUND(AVG(rating), 1) as count')
            )
            ->whereNotNull('tbl_service_booking_for.rating')
            ->where('tbl_service_booking_for.company_id', $company_id)
            ->groupBy('tbl_service_booking_for.crew_id', 'master_crews.crew_name')
            ->get();

        // Lists
        $customerEventList = EventTable::with('customer', 'eventName', 'getCeremonyData.ceremony')
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();

        $customerDobList = Customer::where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();

        // Payment Data
        $paymentChart = $this->getPaymentSummary($company_id);

        $result = compact(
            'breadcrumbTitle', 'enquiriesData', 'companyLogoData', 'baseUrl', 
            'customerEventList', 'customerDobList', 'dashboard_crewskills_data', 
            'dashboard_event_data', 'dashboard_ceremony_data', 'dashboard_state_data', 
            'dashboard_city_data', 'dashboard_month_data', 'dashboard_crew_data', 'paymentChart'
        );

        if ($isApi) return $result;

        return view('api.dashboard', $result);
    }

    /**
     * Handle Crew Dashboard Data
     */
    protected function crewDashboard($company_id, $companyLogoData, $baseUrl, $isApi = false)
    {
        $role = strtolower(request()->header('X-User-Role') ?? session()->get('user_role', ''));
        $breadcrumbTitle = ucfirst($role) . ' Dashboard';
        if ($role === 'both') $breadcrumbTitle = 'Crew & Editor Dashboard';
        
        $crewId = request()->header('X-User-Master-ID') ?? session('user_role_master_id');

        // Fetch crew stats
        $totalEvents = DB::table('tbl_service_booking_for')
            ->where('crew_id', $crewId)
            ->where('company_id', $company_id)
            ->count();

        $avgRating = DB::table('tbl_service_booking_for')
            ->where('crew_id', $crewId)
            ->where('company_id', $company_id)
            ->whereNotNull('rating')
            ->avg('rating') ?? 0;

        $upcomingEvents = DB::table('tbl_service_booking_for as sbf')
            ->join('tbl_event_ceremony_details as ecd', 'sbf.ceremony_no', '=', 'ecd.id')
            ->join('master_events as me', 'sbf.event_id', '=', 'me.id')
            ->select('me.name as event_name', 'ecd.ceremony_start_date', 'sbf.booking_for_name')
            ->where('sbf.crew_id', $crewId)
            ->where('sbf.company_id', $company_id)
            ->where('ecd.ceremony_start_date', '>=', now()->toDateString())
            ->orderBy('ecd.ceremony_start_date', 'asc')
            ->limit(5)
            ->get();

        $result = compact(
            'breadcrumbTitle', 'companyLogoData', 'baseUrl', 
            'totalEvents', 'avgRating', 'upcomingEvents'
        );

        if ($isApi) return $result;

        return view('api.crewDashboard', $result);
    }

    /**
     * Handle Customer Dashboard Data
     */
    protected function customerDashboard($company_id, $companyLogoData, $baseUrl, $isApi = false)
    {
        $breadcrumbTitle = 'Customer Dashboard';
        $customerId = request()->header('X-User-Master-ID') ?? session('user_role_master_id');

        $customerEventList = EventTable::with(['eventName', 'getCeremonyData.ceremony', 'customer'])
            ->where('customer_id', $customerId)
            ->where('company_id', $company_id)
            ->get();

        $customerDobList = Customer::where('company_id', $company_id)
            ->where('id', $customerId)
            ->get();

        $customerImagesData = EventImageUpload::with(['eventName', 'ceremony', 'eventImages'])
            ->where('customer_id', $customerId)
            ->where('company_id', $company_id)
            ->get();

        $customerPaymentsData = CustomerEventPayment::where('customer_id', $customerId)
            ->where('company_id', $company_id)
            ->get();

        $paymentChart = $this->getPaymentSummary($company_id, $customerId);

        $result = compact(
            'breadcrumbTitle', 'companyLogoData', 'baseUrl', 'customerEventList',
            'paymentChart', 'customerImagesData', 'customerPaymentsData', 'customerDobList'
        );

        if ($isApi) return $result;

        return view('api.customerDashboard', $result);
    }

    /**
     * Shared Payment Summary Logic
     */
    protected function getPaymentSummary($company_id, $customerId = null)
    {
        $query = EventTable::where('company_id', $company_id);
        
        if ($customerId) {
            $query->where('customer_id', $customerId);
        }

        $summary = $query->selectRaw('
                COALESCE(SUM(bill_amount),0) as total,
                COALESCE(SUM(advanced_taken),0) as advance,
                COALESCE(SUM(discount),0) as discount,
                COALESCE(SUM(balance_amount),0) as balance
            ')
            ->first();

        return [
            'total' => $summary->total,
            'advance' => $summary->advance,
            'discount' => $summary->discount,
            'balance' => $summary->balance,
        ];
    }
}
