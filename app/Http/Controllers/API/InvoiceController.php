<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Helpers\MasterHelper;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;


class InvoiceController extends BaseApiController
{

    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }


    public function index(Request $request, $id)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $invoices = MasterHelper::bookingReceiptReportForInvoice($company_id, $id);
        return view('api.invoice.index', compact('invoices'));
    }

    public function invoiceCreation(Request $request, $id = null)
    {

        $this->initToken($request);

        $responseInv = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/bookingReceiptData');

        $invoiceCreation = $responseInv->json() ?? [];

        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/invoices');
        $invoicesData = $response->json() ?? [];
        // dd($invoiceCreation);
        foreach ($invoiceCreation as &$booking) {
            $eventId = $booking['id'];
            $customerId = $booking['customer_id'];
            $companyId = $booking['company_id'];
            $bookedAmount = (float)($booking['bill_amount'] ??  0);
            $relatedInvoices = array_filter($invoicesData, function ($invoice) use ($eventId, $customerId, $companyId) {
                return $invoice['event_id'] == $eventId &&
                    $invoice['customer_id'] == $customerId &&
                    $invoice['company_id'] == $companyId;
            });

            $createdInvoiceTotal = array_reduce($relatedInvoices, function ($sum, $invoice) {
                return $sum + (float)($invoice['amount'] ?? 0);
            }, 0);

            $booking['created_invoice_value'] = round($createdInvoiceTotal, 2);
            $booking['balance_invoice_amount'] = round($bookedAmount - $createdInvoiceTotal, 2);
        }

        return view('api.invoice.invoicesCreation', compact('invoiceCreation'));
    }

    public function invoiceList(Request $request)
    {
        $this->initToken($request);
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/invoices');
        $invoicesData = $response->json() ?? [];
       // dd($invoicesData);
        return view('api.invoice.invoicesList', compact('invoicesData'));
    }


    public function invoice_format(Request $request, $id)
    {
        $this->initToken($request);
        $invoicesFormat = $this->invoices_format($id);
        $baseUrl = rtrim($this->apiBaseUrl, '/api');
        $invoicesService = $this->invoiceService($id);
        // dd($invoicesService);
        return view('api.invoice.invoice_format', compact('invoicesFormat', 'invoicesService', 'baseUrl'));
    }

    public function invoiceService($id)
    {
        $company_id = session('company_id');
        $lastInvoice = Invoice::where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        if (!$lastInvoice) {
            return [];
        }


        try {
            $eventId = $lastInvoice['event_id'];

            // Step 1: Fetch joined data
            $rawData = DB::table('tbl_event_ceremony_details as ec')
                ->join('tbl_service_booking_for as sb', 'sb.tblevent_id', '=', 'ec.tblevent_id')
                ->leftJoin('master_ceremonies as mcn', 'ec.ceremony_name', '=', 'mcn.id')
                ->leftJoin('master_services as ms', 'sb.booking_for_name', '=', 'ms.name')
                ->where('ec.tblevent_id', $eventId)
                ->where('ec.status', 1)
                ->select(
                    'mcn.name as ceremonyName',
                    'ms.name as serviceName',
                    'ms.hsn'
                )
                ->get();

            // Step 2: Group and count services under each ceremony
            $grouped = $rawData
                ->groupBy('ceremonyName')
                ->map(function ($services) {
                    return [
                        'ceremonyName' => $services->first()->ceremonyName,
                        'services' => $services->groupBy('serviceName')->map(function ($group) {
                            $first = $group->first();
                            return [
                                'serviceName' => $first->serviceName,
                                'hsn' => $first->hsn,
                                'count' => $group->count(),
                            ];
                        })->values(),
                    ];
                })
                ->values();

            return $grouped;
        } catch (\Exception $e) {
            return []; // Fail gracefully for the view
        }
    }

    public function invoices_format($id)
    {
        $company_id = session('company_id');
        $lastInvoice = Invoice::with([
            'customer',
            'studio',
            // 'event',
            'companyBillingAddress',
            'event.eventName'
        ])
            ->where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        return $lastInvoice;
    }
}
