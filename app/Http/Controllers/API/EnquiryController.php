<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Enquiry;
use App\Helpers\PrefixHelper;
use App\Helpers\MasterHelper;
use Illuminate\Support\Facades\DB;


// class EnquiryController extends Controller
class EnquiryController extends BaseApiController
{

    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }



    public function index(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Enquiry';
        $data = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/customers');
        $customers = $data->json();
        $isEdit = false;

        if ($id) {
            $isEdit = true;
        }


        $lastEnquiryidResponse = $this->getLastInsertedEnquiryId();
        $lastEnquiryResponse = $lastEnquiryidResponse->getData(true) ?? [];


        $prefix_details = PrefixHelper::getprefix($company_id);

        if (empty($lastEnquiryResponse['last_inserted_enquiry_id'])) {
            $max_enq_id = ($prefix_details->enquiry_prefix ?? '') . ($prefix_details->enquiry_start_value ?? '');
        } else {
            $numericPart = (int) filter_var($lastEnquiryResponse['last_inserted_enquiry_id'] ?? '', FILTER_SANITIZE_NUMBER_INT);
            $max_enq_id = ($prefix_details->enquiry_prefix ?? '') . ($numericPart + 1);
        }

        $employees = $this->getEmployeeData();

        //   dd($employees);
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/events');
        // $eventData = $response->json();
        $eventData = MasterHelper::event_master($company_id);

        $sourceEnquiryData = MasterHelper::source_of_enquiry($company_id);
        //$sourceEnquiryData = $source_response->json();

        $lastLeadId_response = Http::withToken($this->jwtToken)
            ->withHeaders($this->headers)
            ->get($this->apiBaseUrl . '/leadsData/getLastLeadId');

        if ($lastLeadId_response->successful() && isset($lastLeadId_response->json()['last_lead_id'])) {
            $lastLeadId = $lastLeadId_response->json()['last_lead_id'];
        } else {
            $lastLeadId = null;
        }
        // dd($lastLeadId);

        if ($id) {
            $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/enquiries/{$id}");
            if ($response->successful()) {
                $enquiry = $response->json();
                // dd($enquiry['lead_id']);

                $selectedCeremonies = [];

                if (isset($enquiry['get_ceremony_data']) && is_array($enquiry['get_ceremony_data'])) {
                    foreach ($enquiry['get_ceremony_data'] as $ceremonyData) {
                        if (isset($ceremonyData['ceremony_id'])) {
                            $selectedCeremonies[] = $ceremonyData['ceremony_id'];
                        }
                    }
                }
                return view('api.enquiry.index', compact('enquiry', 'breadcrumbTitle', 'eventData', 'customers', 'employees', 'sourceEnquiryData', 'lastLeadId', 'selectedCeremonies', 'max_enq_id', 'company_id', 'isEdit'));
            } else {

                return redirect()->route('api.enquiry.index')->withErrors('Enquiry not found or API error.');
            }
        }


        return view('api.enquiry.index', compact('breadcrumbTitle', 'eventData', 'customers', 'sourceEnquiryData', 'employees', 'lastLeadId', 'max_enq_id', 'company_id', 'isEdit'));
    }


    public function getEmployeeData()
    {
        $company_id = session('company_id');

        if (!$company_id) {
            return [];
        }

        $employeeDetails = DB::table('employee_details')
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();

        return $employeeDetails;
    }

    public function  getLastInsertedEnquiryId()
    {
        $company_id = session('company_id');
        $lastEnquiry = Enquiry::withTrashed()->where('company_id', $company_id)->latest()->first();

        if (!$lastEnquiry) {
            return response()->json(['message' => 'No Enquiries found'], 404);
        }

        return response()->json(['last_inserted_enquiry_id' => $lastEnquiry->enquiry_id], 200);
    }

    public function show(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/quotationsData');
        // $enquiries = $response->json();
        $enquiries = MasterHelper::getQuotationsData($company_id);
        // dd($enquiries);

        return view('api.enquiry.show', compact('enquiries', 'company_id'));
    }
}
