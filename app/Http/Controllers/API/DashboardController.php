<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\MasterHelper;
use App\Models\Customer;
use App\Models\EventTable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\CustomerEventPayment;
use App\Models\EventImageUpload;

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

        $response = Http::withToken($this->jwtToken)
            ->withHeaders($this->headers)
            ->get($this->apiBaseUrl . '/getTodayEnquiriesData');
        $enquiriesData = $response->json();


        $dashboard_crewskills_data = DB::table('crew_skill as cs')
            ->select(
                'cs.id',
                'cs.skill_name',
                DB::raw("COUNT(mc.id) as count")
            )
            ->leftJoin('master_crews as mc', function ($join) {
                $join->on(DB::raw("FIND_IN_SET(cs.id, mc.crew_skills)"), ">", DB::raw("0"));
            })
            ->where('cs.status', 1)
            ->where('cs.company_id', $company_id)
            ->where('mc.company_id', $company_id)
            ->groupBy('cs.id', 'cs.skill_name')
            ->get();
        //dd($dashboard_crewskills_data);

        $dashboard_event_data = DB::table('tbl_events as ecd')
            ->join('master_events as c', 'ecd.event_name', '=', 'c.id')
            ->select('ecd.event_name', 'c.name', DB::raw('COUNT(*) as count'))
            //->where('ecd.status', 1)
            ->where('ecd.company_id', $company_id)
            ->groupBy('ecd.event_name', 'c.name')
            ->get();

        $dashboard_ceremony_data = DB::table('tbl_event_ceremony_details as ecd')
            ->join('master_ceremonies as c', 'ecd.ceremony_name', '=', 'c.id')
            ->select('ecd.ceremony_name', 'c.name', DB::raw('COUNT(*) as count'))
            ->where('ecd.status', 1)
            ->where('ecd.company_id', $company_id)
            ->groupBy('ecd.ceremony_name', 'c.name')
            ->get();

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

        $customerEventList = EventTable::with('customer', 'eventName', 'getCeremonyData.ceremony')
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();

        $customerDobList = Customer::where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();

        $companyLogoData = MasterHelper::getCompanyLogo($company_id);

        $baseUrl = rtrim($this->apiBaseUrl, '/api');

        $breadcrumbTitle = 'Dashboard';

        $role = strtolower(session()->get('user_role', ''));

        // Get payment chart data
        $paymentSummary = EventTable::where('company_id', $company_id)
            ->selectRaw('
                COALESCE(SUM(bill_amount),0) as total,
                COALESCE(SUM(advanced_taken),0) as advance,
                COALESCE(SUM(discount),0) as discount,
                COALESCE(SUM(balance_amount),0) as balance
            ')
            ->first();

        $paymentChart = [
            'total' => $paymentSummary->total,
            'advance' => $paymentSummary->advance,
            'discount' => $paymentSummary->discount,
            'balance' => $paymentSummary->balance,
        ];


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
            case 'customer':
                $breadcrumbTitle = 'Customer Dashboard';
                $customerId = session('user_role_master_id');

                // Fetch events for this customer
                $customerEventList = EventTable::with(['eventName', 'getCeremonyData.ceremony', 'customer'])
                    ->where('customer_id', $customerId)
                    ->where('company_id', $company_id)
                    ->get();

                // Fetch birthdates/anniversaries (only for themselves)
                $customerDobList = Customer::where('company_id', $company_id)
                    ->where('id', $customerId)
                    ->get();

                // Fetch image galleries for this customer
                $customerImagesData = EventImageUpload::with(['eventName', 'ceremony', 'eventImages'])
                    ->where('customer_id', $customerId)
                    ->where('company_id', $company_id)
                    ->get();

                // Fetch recent payments for this customer
                $customerPaymentsData = CustomerEventPayment::where('customer_id', $customerId)
                    ->where('company_id', $company_id)
                    ->get();

                $paymentSummary = EventTable::where('company_id', $company_id)
                    ->where('customer_id', $customerId)
                    ->selectRaw('
                        COALESCE(SUM(bill_amount),0) as total,
                        COALESCE(SUM(advanced_taken),0) as advance,
                        COALESCE(SUM(discount),0) as discount,
                        COALESCE(SUM(balance_amount),0) as balance
                    ')
                    ->first();

                $paymentChart = [
                    'total' => $paymentSummary->total,
                    'advance' => $paymentSummary->advance,
                    'discount' => $paymentSummary->discount,
                    'balance' => $paymentSummary->balance,
                ];

                return view('api.customerDashboard', compact(
                    'breadcrumbTitle',
                    'companyLogoData',
                    'baseUrl',
                    'customerEventList',
                    'paymentChart',
                    'customerImagesData',
                    'customerPaymentsData'
                ));
            default:
                return view('api.dashboard', compact('breadcrumbTitle', 'enquiriesData', 'companyLogoData', 'baseUrl', 'customerEventList', 'customerDobList', 'dashboard_crewskills_data', 'dashboard_event_data', 'dashboard_ceremony_data', 'dashboard_state_data', 'dashboard_city_data', 'dashboard_month_data', 'dashboard_crew_data','paymentChart'));
        }
    }


    public function homePage(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $companyLogoData = MasterHelper::getCompanyLogo($company_id);
        $baseUrl = rtrim($this->apiBaseUrl, '/api');
        $breadcrumbTitle = 'Dashboard';
        $user_name = session('user_name');
        $role = strtolower(session()->get('user_role', ''));
        return view('api.home', compact('breadcrumbTitle', 'companyLogoData', 'baseUrl', 'user_name'));
    }
}
