<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Enquiry;
use App\Models\Quotation;
use App\Models\EventTable;
use App\Models\EventServiceQty;
use App\Models\CustomerAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Helpers\PrefixHelper;
use App\Helpers\MasterHelper;
use App\Models\Invoice;





// class EventController extends Controller
class EventController extends BaseApiController
{
    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }



    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $id = null, $ceremonyId = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbEventTitle = 'Without Reference';
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/events');
        // $eventData = $response->json();
        $eventData = MasterHelper::event_master($company_id);

        $data = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/customers');
        $customers = $data->json();
        // $albumtypes_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/albumtypes');
        // $albumtypesData = $albumtypes_response->json();

        $albumtypesData = MasterHelper::album_master($company_id);

        // $mediaprints_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/mediaprints');
        // $mediaprintsData = $mediaprints_response->json();

        $mediaprintsData = MasterHelper::media_master($company_id);

        // $covertypes_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/covertypes');
        // $covertypesData = $covertypes_response->json();
        $covertypesData = MasterHelper::cover_type($company_id);


        // $photoprint_size_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/photoprint_size');
        // $photoprint_sizeData = $photoprint_size_response->json();

        $photoprint_sizeData = MasterHelper::photo_print_size($company_id);


        // $services_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/services');
        // $servicesData = $services_response->json();

        $servicesData = MasterHelper::service_master($company_id);

        // $crews_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/crews');
        // $crews = $crews_response->json();
        $crews = MasterHelper::getCrewsbooking($company_id);
        $crewsData = $crews['crews'] ?? [];


        $cameratypes_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/cameratypes');
        $cameraTypesData = $cameratypes_response->json();

        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/getQuotationCompanyAddress');
        $quotationAddressResponse = $response->json();
        // dd($quotationAddressResponse);

        $lastEventResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/event-ceremonyData/last-inserted-id');

        // $prefix_details = Http::withToken($this->jwtToken)->get($this->apiBaseUrl . "/get-prefix/{$company_id}");
        // $prefix_data = json_decode($prefix_details->body(), true);
        $prefix_details = PrefixHelper::getprefix($company_id);

        if ($lastEventResponse->status() === 404) {
            $max_event_id = ($prefix_details->tbl_event_prefix ?? '') . ($prefix_details->tbl_event_start_value ?? '');
        } else {
            $numericPart = (int) filter_var($lastEventResponse ?? '', FILTER_SANITIZE_NUMBER_INT);
            $max_event_id = ($prefix_details->tbl_event_prefix ?? '') . ($numericPart + 1);
        }
        //dd($max_event_id);
        $lastCeremonyResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/ceremoniesData/last-inserted-id');

        if (!$lastCeremonyResponse) {
            $max_ceremony_id = 'CER1';
        } else {
            $numericPart = (int) filter_var($lastCeremonyResponse, FILTER_SANITIZE_NUMBER_INT);
            $max_ceremony_id = 'CER' . ($numericPart + 1);
        }

        $selectedCeremonies = [];

        // Determine view mode
        $isAddMode = !$id; // True when no ID is provided
        $isCeremonyEdit = (bool) $ceremonyId; // True if ceremony ID exists, false otherwise
        $eventName = [];


        if ($id) {
            $ceremonyId = $request->query('ceremony_id', $ceremonyId);

            $isCeremonyEdit = (bool) $ceremonyId; // True if ceremony ID exists, false otherwise

            $url = $ceremonyId
                ? $this->apiBaseUrl . "/event-ceremony/{$id}/{$ceremonyId}"
                : $this->apiBaseUrl . "/event-ceremony/{$id}";
            $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($url);

            if ($response->successful()) {
                $eventName = $response->json();
                $tblEvtId = $eventName['id'] ?? null;
                $invoiceAmt = $this->getTotalInvoiceAmt($tblEvtId);
                $customerPaymentAmt = $this->getTotalCustomerAdvanceAmt($tblEvtId);
            
                $eventCeremony = [];
                $selectedCeremonies = [];

                if (isset($eventName['event'])) {
                    $event = $eventName['event'];
                }

                if (isset($eventName['ceremony_detail'])) {
                    $eventCeremony = $eventName['ceremony_detail'];


                    if (isset($eventCeremony['ceremony']['id'])) {
                        $selectedCeremonies[] = $eventCeremony['ceremony']['id'];
                    }
                }


                // dd($eventCeremony);
                return view('api.event.index', [
                    'eventName' => $eventName,
                     'invoiceAmt' => $invoiceAmt,
                    'customerPaymentAmt' => $customerPaymentAmt,
                    'eventCeremony' => $eventCeremony,
                    'breadcrumbEventTitle' => $breadcrumbEventTitle,
                    'eventData' => $eventData,
                    'albumtypesData' => $albumtypesData,
                    'mediaprintsData' => $mediaprintsData,
                    'covertypesData' => $covertypesData,
                    'photoprint_sizeData' => $photoprint_sizeData,
                    'servicesData' => $servicesData,
                    'crewsData' => $crewsData,
                    'customers' => $customers,
                    'quotationAddressResponse' => $quotationAddressResponse,
                    'cameraTypesData' => $cameraTypesData,
                    'selectedCeremonies' => $selectedCeremonies,
                    'company_id' => $company_id,
                    'max_event_id' => $max_event_id,
                    'max_ceremony_id' => $max_ceremony_id,
                    'showCustomerSection' => !$isCeremonyEdit, // Only show for event edit
                    'showCeremonySection' => $isCeremonyEdit,   // Only show for ceremony edit
                    'isEditMode' => true,
                    'isAddMode' => false
                ]);
                return redirect()->route('api.event.index')->withErrors('Event not found or API error.');
            }
        }


        // Default page (Add new)
        return view('api.event.index', [
            'breadcrumbEventTitle' => $breadcrumbEventTitle,
            'eventData' => $eventData,
            'eventName' => $eventName,
            'albumtypesData' => $albumtypesData,
            'mediaprintsData' => $mediaprintsData,
            'covertypesData' => $covertypesData,
            'photoprint_sizeData' => $photoprint_sizeData,
            'servicesData' => $servicesData,
            'customers' => $customers,
            'quotationAddressResponse' => $quotationAddressResponse,
            'crewsData' => $crewsData,
            'cameraTypesData' => $cameraTypesData,
            'company_id' => $company_id,
            'max_event_id' => $max_event_id,
            'max_ceremony_id' => $max_ceremony_id,
            // 'selectedCeremonies' => [],
            'showCustomerSection' => true,
            'showCeremonySection' => true,
            'isEditMode' => false,
            'isAddMode' => true
        ]);
    }


 public function getTotalInvoiceAmt($id)
    {
        $company_id = session('company_id');

        $invoices = Invoice::where('company_id', $company_id)
            ->where('event_id', $id)
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();

        $totalBill = $invoices->sum('amount');

        return [
            'invoices' => $invoices,
            'totalBill' => $totalBill,
        ];
    }

     public function getTotalCustomerAdvanceAmt($id)
    {
        $company_id = session('company_id');

        $custPayments = CustomerAccount::where('company_id', $company_id)
            ->where('event_id', $id)
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();

        $totalAdv = $custPayments->sum('amount');

        return [
            'custPayments' => $custPayments,
            'totalAdv' => $totalAdv,
        ];
    }


    public function enquiryReference(Request $request)
    {
        $this->initToken($request);
        $breadcrumbTitle = 'Enquiry';
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/quotationsData');
        $enquiries = $this->getEventEnquiryReferenceResponse();
        return view('api.event.enqReference', compact('enquiries', 'breadcrumbTitle'));
    }

    public function customerEventReport(Request $request)
    {
        $this->initToken($request);
        $breadcrumbTitle = 'My Events';
        $customerId = session('user_role_master_id');
        $company_id = session('company_id');

        $events = EventTable::with(['eventName', 'getCeremonyData.ceremony', 'customer'])
            ->where('customer_id', $customerId)
            ->where('company_id', $company_id)
            ->get();

        return view('api.customer.eventReport', compact('events', 'breadcrumbTitle'));
    }


    public function getEventEnquiryReferenceResponse()
    {
        $company_id = session('company_id');
        $enquiries = Enquiry::with('lead', 'customer', 'source', 'quotation', 'event', 'getQuotationFormat')
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();

        return $enquiries;
    }



    public function quotationReference(Request $request)
    {
        $this->initToken($request);
      
        $quotations = $this->getEventQuotationReferenceResponse();
        // dd($quotations);

        return view('api.event.quotationReference', compact('quotations'));
    }


    public function getEventQuotationReferenceResponse()
    {
        $company_id = session('company_id');

        $latestIds = Quotation::select(DB::raw('MAX(id) as id'))
            ->groupBy('q_id')
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC');

        $quotations = Quotation::whereIn('id', $latestIds)
            ->with(['event', 'customer']) // 👈 eager load customer
            ->orderBy('id', 'DESC')
            ->get();

        return $quotations;
    }




    public function addMoreEvents(Request $request, $id)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/add-more-ceremony/getEventDetails/{$id}");
        // $eventData = $response->json();
        $eventData = $this->getEventDetailsByEventID($id);

        // dd($eventData);
        // $services_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/services');
        // $servicesData = $services_response->json();
        $servicesData = MasterHelper::service_master($company_id);
        // dd($servicesData);

        // $crews_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/crews');
        // $crews = $crews_response->json();
        $crews = MasterHelper::getCrewsbooking($company_id);

        $crewsData = $crews['crews'] ?? [];


        $cameratypes_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/cameratypes');
        $cameraTypesData = $cameratypes_response->json();

        $lastCeremonyResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/ceremoniesData/last-inserted-id');

        if (!$lastCeremonyResponse) {
            $max_ceremony_id = 'CER1';
        } else {
            $numericPart = (int) filter_var($lastCeremonyResponse, FILTER_SANITIZE_NUMBER_INT);
            $max_ceremony_id = 'CER' . ($numericPart + 1);
        }


        return view('api.event.addMoreEvents', compact('eventData', 'servicesData', 'crewsData', 'cameraTypesData', 'company_id', 'max_ceremony_id'));
    }




    public function show(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $role = session('user_role');
        $customerId = session('user_role_master_id');

        if ($role == 'customer' && $customerId) {
            $events = EventTable::with('customer', 'eventName', 'getCeremonyData.ceremony')
                ->where('company_id', $company_id)
                ->where('customer_id', $customerId)
                ->orderBy('id', 'DESC')
                ->get();
        } else {
            $events = MasterHelper::bookingReceiptReport($company_id);
        }
        
        return view('api.event.show', compact('events', 'company_id'));
    }


    public function eventprofitloss(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/bookingReceiptData');

        // if (!$response->successful()) {
        //     dd('API call failed', $response->status(), $response->body());
        // }

        // $events = $response->json() ?? [];
        $events = $this->profitlossevent($company_id);
        //  dd($events);
        return view('api.event.profit_loss_report', compact('events', 'company_id'));
    }


    public function profitlossevent($company_id)
    {
        try {
            if (!is_numeric($company_id)) {
                return null;
            }

            return EventTable::with([
                'customer',
                'eventName',
                'getCeremonyData.ceremony',
            ])
                ->withSum(['crewaccounts as crew_charges_account' => function ($query) {
                    $query->where('crew_type', 'Crew');
                }], 'charges')
                ->withSum(['crewaccounts as editor_charges_account' => function ($query) {
                    $query->where('crew_type', 'Editor');
                }], 'charges')
                ->withSum(['otherincomeexpenseaccounts as other_income_amount' => function ($query) {
                    $query->where('type', 'income');
                }], 'amount')
                ->withSum(['otherincomeexpenseaccounts as other_expense_amount' => function ($query) {
                    $query->where('type', 'expense');
                }], 'amount')
                ->where('company_id', $company_id)
                ->orderBy('id', 'DESC')
                ->get();
        } catch (\Exception $e) {
            return null;
        }
    }


    public function viewEvents(Request $request, $id)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $role = session('user_role');
        $customerId = session('user_role_master_id');

        $eventData = $this->getEventDetailsByEventID($id);

        if ($role == 'customer' && $customerId) {
            if (!$eventData || $eventData['customer_id'] != $customerId) {
                return redirect()->route('api.dashboard')->with('error', 'Unauthorized access to this event.');
            }
        }
        $servicesData = MasterHelper::service_master($company_id);

        // $crews_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/crews');
        // $crews = $crews_response->json();
        $crews = MasterHelper::getCrewsbooking($company_id);
        $crewsData = $crews['crews'] ?? [];

        $cameratypes_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/cameratypes');
        $cameraTypesData = $cameratypes_response->json();

        return view('api.event.viewEvents', compact('eventData', 'servicesData', 'crewsData', 'cameraTypesData', 'company_id'));
    }

    public function customerViewEvents(Request $request, $id)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $role = session('user_role');
        $customerId = session('user_role_master_id');

        $eventData = $this->getEventDetailsByEventID($id);

        if (!$eventData || ($role == 'customer' && $eventData['customer_id'] != $customerId)) {
            return redirect()->route('api.dashboard')->with('error', 'Unauthorized access to this event.');
        }

        $servicesData = MasterHelper::service_master($company_id);
        $crews = MasterHelper::getCrewsbooking($company_id);
        $crewsData = $crews['crews'] ?? [];

        $cameratypes_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/cameratypes');
        $cameraTypesData = $cameratypes_response->json();

        // Pass a flag to hide edit/add icons
        return view('api.customer.viewEvents', compact('eventData', 'servicesData', 'crewsData', 'cameraTypesData', 'company_id'));
    }

    public function invoice()
    {
        $title = 'Event Invoice';

        return view('api.event.invoice', compact('title'));
    }




   
    public function destroy(Request $request, $id, $ceremony_name)
    {
        try {
            $this->initToken($request);
            $company_id = session('company_id');

            $url = $this->apiBaseUrl . '/event-ceremony/delete-ceremony/' . $id . '/' . $ceremony_name;

            Log::info('Calling Delete API', [
                'url' => $url,
                'id' => $id,
                'ceremony_name' => $ceremony_name
            ]);

            $response = Http::withToken($this->jwtToken)
                ->withHeaders($this->headers)
                ->delete($url);

            Log::info('API Response', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            // Check if response is successful
            if ($response->successful()) {
                $data = $response->json();
                return response()->json([
                    'success' => true,
                    'message' => $data['message'] ?? 'Ceremony deleted successfully.'
                ], 200);
            }

            // Handle error response
            $errorData = $response->json();
            return response()->json([
                'success' => false,
                'message' => $errorData['message'] ?? 'Failed to delete ceremony.'
            ], $response->status());
        } catch (\Exception $e) {
            Log::error('Delete ceremony exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function event_enquiry_reference(Request $request, $enquiryId)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbEventTitle = 'With Enquiry Reference';
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/events');
        // $eventData = $response->json();

        $eventData = MasterHelper::event_master($company_id);


        $data = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/customers');
        $customers = $data->json();
       
        $albumtypesData = MasterHelper::album_master($company_id);

        $mediaprintsData = MasterHelper::media_master($company_id);

        $covertypesData = MasterHelper::cover_type($company_id);

        $photoprint_sizeData = MasterHelper::photo_print_size($company_id);

        // $services_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/services');
        // $servicesData = $services_response->json();
        $servicesData = MasterHelper::service_master($company_id);


        // $crews_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/crews');
        // $crews = $crews_response->json();
        $crews = MasterHelper::getCrewsbooking($company_id);
        $crewsData = $crews['crews'] ?? [];


        $cameratypes_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/cameratypes');
        $cameraTypesData = $cameratypes_response->json();

        // $lastEventId = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/event-ceremony/{$enquiryId}");
        // $lastEventIdR = $lastEventId->json();

        $lastEventIdR = $this->getEventCeremonyById($enquiryId);

        $lastEventResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/event-ceremonyData/last-inserted-id');

        $prefix_details = PrefixHelper::getprefix($company_id);

        if ($lastEventResponse->status() === 404) {
            $max_event_id = ($prefix_details->tbl_event_prefix ?? '') . ($prefix_details->tbl_event_start_value ?? '');
        } else {
            $numericPart = (int) filter_var($lastEventResponse ?? '', FILTER_SANITIZE_NUMBER_INT);
            $max_event_id = ($prefix_details->tbl_event_prefix ?? '') . ($numericPart + 1);
        }
        $lastCeremonyResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/ceremoniesData/last-inserted-id');

        if (!$lastCeremonyResponse) {
            $max_ceremony_id = 'CER1';
        } else {
            $numericPart = (int) filter_var($lastCeremonyResponse, FILTER_SANITIZE_NUMBER_INT);
            $max_ceremony_id = 'CER' . ($numericPart + 1);
        }


        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/getQuotationCompanyAddress');
        $quotationAddressResponse = $response->json();

        // dd($quotationAddressResponse);

        if ($enquiryId) {
            $enquiry = Enquiry::with('lead', 'customer', 'source', 'quotation', 'event', 'getQuotationFormat', 'getEnquiryCeremony.ceremony')
                ->where('id', $enquiryId)
                ->where('status', 1)
                ->where('company_id', $company_id)
                ->first();

            //  $enquiry = $response->json();
        }
        //  dd($enquiry);
        return view('api.event.reference', compact('breadcrumbEventTitle', 'lastEventIdR', 'quotationAddressResponse', 'enquiry', 'eventData', 'albumtypesData', 'mediaprintsData', 'covertypesData', 'photoprint_sizeData', 'servicesData', 'customers', 'crewsData', 'cameraTypesData', 'company_id', 'max_event_id', 'max_ceremony_id'));
    }


    public function event_quotation_Reference(Request $request, $quotationid)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbEventTitle = 'With Quotation Reference';
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/events');
        // $eventData = $response->json();

        $eventData = MasterHelper::event_master($company_id);

        $data = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/customers');
        $customers = $data->json();
        // $albumtypes_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/albumtypes');
        // $albumtypesData = $albumtypes_response->json();

        // $mediaprints_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/mediaprints');
        // $mediaprintsData = $mediaprints_response->json();

        // $covertypes_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/covertypes');
        // $covertypesData = $covertypes_response->json();

        // $photoprint_size_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/photoprint_size');
        // $photoprint_sizeData = $photoprint_size_response->json();

        $albumtypesData = MasterHelper::album_master($company_id);

        $mediaprintsData = MasterHelper::media_master($company_id);

        $covertypesData = MasterHelper::cover_type($company_id);

        $photoprint_sizeData = MasterHelper::photo_print_size($company_id);

        // $services_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/services');
        // $servicesData = $services_response->json();

        $servicesData = MasterHelper::service_master($company_id);

        // $crews_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/crews');
        // $crews = $crews_response->json();
        $crews = MasterHelper::getCrewsbooking($company_id);
        $crewsData = $crews['crews'] ?? [];


        $cameratypes_response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/cameratypes');
        $cameraTypesData = $cameratypes_response->json();

        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/getQuotationCompanyAddress');
        $quotationAddressResponse = $response->json();


        $lastEventIdR = $this->getEventCeremonyById($quotationid);
        $lastEventResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/event-ceremonyData/last-inserted-id');
        $prefix_details = PrefixHelper::getprefix($company_id);

        if ($lastEventResponse->status() === 404) {
            $max_event_id = ($prefix_details->tbl_event_prefix ?? '') . ($prefix_details->tbl_event_start_value ?? '');
        } else {
            $numericPart = (int) filter_var($lastEventResponse ?? '', FILTER_SANITIZE_NUMBER_INT);
            $max_event_id = ($prefix_details->tbl_event_prefix ?? '') . ($numericPart + 1);
        }

        $lastCeremonyResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/ceremoniesData/last-inserted-id');

        if (!$lastCeremonyResponse) {
            $max_ceremony_id = 'CER1';
        } else {
            $numericPart = (int) filter_var($lastCeremonyResponse, FILTER_SANITIZE_NUMBER_INT);
            $max_ceremony_id = 'CER' . ($numericPart + 1);
        }


        if ($quotationid) {
            // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/getQuotationDataReport/{$quotationid}");

            // if (!$response->successful()) {
            //     dd("API Call Failed", $response->status(), $response->body());
            // }
            // $quotations = $response->json();

            $quotations = $this->getQuotationDataReport($quotationid);
            // dd($quotations);
        }
        return view('api.event.reference', compact(
            'breadcrumbEventTitle',
            'quotations',
            'lastEventIdR',
            'eventData',
            'albumtypesData',
            'mediaprintsData',
            'covertypesData',
            'photoprint_sizeData',
            'servicesData',
            'customers',
            'crewsData',
            'cameraTypesData',
            'company_id',
            'max_event_id',
            'max_ceremony_id',
            'quotationAddressResponse'
        ));
    }

    public function getQuotationDataReport($id)
    {
        $company_id = session('company_id');
        $quotation = Quotation::with([
            'eventName',
            'getQuotationCeremony.ceremony',
            'getQuotationCeremony.servicesData',
            'customer',
            'getUserName',
            'studio',
            'albumType',
            'mediaPrintName',
            'coverTypeName',
            'photoPrintSizeName',
        ])->where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        return $quotation;
    }

    public function getEventDetailsByEventID($id)
    {
        $company_id = session('company_id');
        $event = EventTable::with([
            'customer',
            'eventName',
            'albumName',
            'mediaPrintName',
            'coverTypeName',
            'photoPrintSizeName',
            'getCeremonyData.ceremony',
            'servicesData',
            'getCeremonyData.services.crew',
            'getCeremonyData.services.cameraType',
            'company.getCompanyBusinessAddress',
            'businessAddress'
        ])->where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        if (!$event) {
            return null;
        }
        // Build custom structured response
        $eventData = $event->toArray();

        if (!empty($eventData['get_ceremony_data'])) {
            foreach ($eventData['get_ceremony_data'] as &$ceremony) {

                if (!empty($ceremony['services'])) {
                    $ceremony['services'] = collect($ceremony['services'])
                        ->where('tblevent_id', $ceremony['tblevent_id'])
                        ->values()
                        ->all();
                } else {
                    $ceremony['services'] = [];
                }


                // Convert service_booking_for IDs to names
                if (!empty($ceremony['service_booking_for']) && !empty($eventData['services_data'])) {
                    $rawServiceIds = array_filter(explode(',', $ceremony['service_booking_for']));

                    // Get active booking names from tbl_service_booking_for (via services relationship)
                    $activeBookingNames = collect($ceremony['services'])->pluck('booking_for_name')->map(function($name) {
                        return trim($name);
                    })->toArray();

                    // Filter services to only include active ones (present in services_data AND in active bookings)
                    $filteredServices = collect($eventData['services_data'])
                        ->whereIn('id', $rawServiceIds)
                        ->filter(function ($service) use ($activeBookingNames) {
                             return in_array(trim($service['name']), $activeBookingNames);
                        });
                    
                    // Get filtered IDs and Names
                    $validServiceIds = $filteredServices->pluck('id')->toArray();
                    $serviceNames = $filteredServices->pluck('name')->toArray();

                    // Update the ceremony data with filtered lists
                    $ceremony['service_booking_for'] = implode(',', $validServiceIds);
                    $ceremony['service_booking_for_names'] = implode(', ', $serviceNames);

                    // Fetch quantities matching the working getQtysAttribute approach
                $qtyData = EventServiceQty::where('tblevent_id', $ceremony['tblevent_id'])
                    ->where('ceremony_id', $ceremony['ceremony_name'])
                    ->whereIn('service_id', $validServiceIds)
                    ->whereNull('deleted_at')  // Exclude soft-deleted records
                    ->get(['service_id', 'qty']);

                $ceremony['service_qty'] = $qtyData->pluck('qty', 'service_id')->toArray();
                } else {
                    $ceremony['service_booking_for_names'] = '';
                    $ceremony['service_qty'] = [];
                }
            }
        } else {
            $eventData['get_ceremony_data'] = [];
        }

        return $eventData;
    }

    public function getEventCeremonyById($quotationid)
    {
        $company_id = session('company_id');

        $event = EventTable::with('businessAddress')
            ->where('quotation_id', $quotationid)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        if (!$event) {
            return null;
        }

        return $event;
    }
    
    

}

