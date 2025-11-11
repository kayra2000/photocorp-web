<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventTable;
use App\Models\EventServiceQty;
use App\Helpers\MasterHelper;
use Illuminate\Support\Facades\Http;

// class ReportsController extends Controller
class ReportsController extends BaseApiController
{

    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt')->except('bookingRecPrintView');

    }


    public function bookingReceiptView(Request $request)
    {
        $bookingReceipt = [];
        $this->initToken($request);
        $company_id = session('company_id');
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->retry(3, 200)->get($this->apiBaseUrl . '/bookingReceiptData');
        // $bookingReceipt = $response->json();
        $bookingReceipt = MasterHelper::bookingReceiptReport($company_id);
        // $bookingReceipt = $this->bookingReceiptReport();
        return view('api.bookingReceipt', compact('bookingReceipt'));
    }


    public function bookingReceiptReport()
    {
        $company_id = session('company_id');
        return EventTable::with('customer', 'eventName', 'getCeremonyData.ceremony')
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();
    }



    public function bookingReportsView(Request $request, $id = null)
    {
        $this->initToken($request);
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/add-more-ceremony/getEventDetails/{$id}");
        // $bookingReport = $response->json();
        $bookingReport = $this->getEventDetailsByEventID($id);
        // dd($bookingReport);
        $baseUrl = rtrim($this->apiBaseUrl, '/api');
        return view('api.bookingReports', compact('bookingReport', 'baseUrl'));
    }


    public function bookingRecPrintView(Request $request, $id = null)
    {
        
        $bookingReport = $this->getEventDetailsByEventID($id);
        $baseUrl = rtrim($this->apiBaseUrl, '/api');
        return view('api.bookingRecPrint', compact('bookingReport', 'baseUrl'));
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
                    $serviceIds = array_filter(explode(',', $ceremony['service_booking_for']));

                    $serviceNames = collect($eventData['services_data'])
                        ->whereIn('id', $serviceIds)
                        ->pluck('name')
                        ->toArray();

                    $ceremony['service_booking_for_names'] = implode(', ', $serviceNames);
                    $qtyData = EventServiceQty::where('tblevent_id', $ceremony['tblevent_id'])
                        ->whereIn('service_id', $serviceIds)
                        ->where('ceremony_id', $ceremony['ceremony_name'])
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

    public function getCeremonyCalendar()
    {
        return view('api.calendar.ceremony_calendar');
    }

    public function sideBarMaster()
    {
        return view('api.serviceMaster');
    }
}
