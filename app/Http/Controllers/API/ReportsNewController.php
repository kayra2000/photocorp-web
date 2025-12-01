<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\EventTable;
use App\Models\EventServiceQty;
use App\Models\Quotation;

use App\Helpers\EncryptHelper;

class ReportsNewController extends BaseApiController
{
    public function bookingRecPrintView(Request $request, $company_id = null, $id = null )
    {
         $id1 = EncryptHelper::decryptId($company_id);
        $id2 = EncryptHelper::decryptId($id);
        if (empty($id1) || empty($id2)) {
        // 🚫 Invalid or tampered link
        abort(403, 'Print not authorized');
    }
        $bookingReport = $this->getEventDetailsByEventID($company_id, $id);
        $baseUrl = rtrim($this->apiBaseUrl, '/api');
        return view('api.bookingRecPrint', compact('bookingReport', 'baseUrl'));
    }


    

    public function getEventDetailsByEventID($company_id, $id)
    {
        $id1 = EncryptHelper::decryptId($company_id);
        $id2 = EncryptHelper::decryptId($id);
        if (empty($id1) || empty($id2)) {
        // 🚫 Invalid or tampered link
        abort(403, 'Print not authorized');
    }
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
        ])->where('id', $id2)
            ->where('status', 1)
            ->where('company_id', $id1)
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
    
    
     public function QuotationRecPrintView(Request $request, $company_id, $id)
    {
        $id1 = EncryptHelper::decryptId($company_id);
        $id2 = EncryptHelper::decryptId($id);
        if (empty($id1) || empty($id2)) {
        // 🚫 Invalid or tampered link
        abort(403, 'Print not authorized');
    }
        $quotations = $this->getQuotationDataReport($company_id, $id);
        
         $quotationsServices = DB::table('quotation_services as q')
            ->leftJoin('master_ceremonies as cn', 'q.ceremony_name', '=', 'cn.id')
            ->leftJoin('master_services as s', 'q.services', '=', 's.id')
            ->where('q.quotation_id', $id2)
             ->whereNull('q.deleted_at')
            ->where('q.status', 1)
            ->where('q.company_id', $id1)
            ->orderBy('q.quotation_id', 'asc')
            ->select(
                'q.*',
                'cn.name as ceremonyName',
                's.name as service_name'
            )
            ->get();
        // dd($quotationsServices);
       
        $baseUrl = rtrim($this->apiBaseUrl, '/api');
        return view('api.quotation.quotation_print_share', compact('quotations', 'quotationsServices', 'baseUrl'));
    }

     public function getQuotationDataReport($company_id, $id)
    {
         $id1 = EncryptHelper::decryptId($company_id);
        $id2 = EncryptHelper::decryptId($id);
        if (empty($id1) || empty($id2)) {
        // 🚫 Invalid or tampered link
        abort(403, 'Print not authorized');
    }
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
        ])->where('id', $id2)
            ->where('status', 1)
            ->where('company_id', $id1)
            ->first();
        if (!$quotation) {
            return response()->json(['message' => 'Quotation not found'], 404);
        }

        return $quotation;
    }
    
}
