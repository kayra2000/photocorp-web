<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\MasterPrefix;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    public function index(Request $request)
    {

        $company_id = $request->header('X-Company-ID');

        $query = Invoice::with('company', 'companyBillingAddress', 'customer', 'event', 'eventMaster')
            ->where('status', 1)
             ->where('company_id', $company_id)
            ->orderBy('id', 'DESC');
        if ($request->has('event_id')) {
            $query->where('event_id', $request->event_id);
        }
        if ($request->has('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }
        if ($request->has('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        return response()->json($query->orderBy('id', 'desc')->get(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'company_id'   => 'required',
            'customer_billing_address_id' => 'required',
            'invoice_type' => 'required|in:With GST,Without GST',
            'invoice_no'   => 'required',
            'customer_id'  => 'required',
            'event_id'     => 'required',
            'amount'       => 'required|numeric|min:0',
            'discount'     => 'nullable|numeric|min:0',
            'date'         => 'required|date',
            'remarks'       => 'nullable|string'
        ]);

        if ($validated->fails()) {
            return response()->json(['errors' => $validated->errors()], 422);
        }

        $data = $validated->validated();
        $data['created_by'] = Auth::id();

        $invoice = Invoice::createWithTaxes($data);

        return response()->json(['message' => 'Invoice created successfully', 'invoice' => $invoice], 201);
    }


    public function show($id)
    {
        $invoice = Invoice::findOrFail($id);
        return response()->json($invoice);
    }

    public function getNextInvoiceNumber(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'invoice_type' => 'required|in:With GST,Without GST',

        ]);


        $prefixRow = MasterPrefix::where('companyId', $request->company_id)->first();

        if (!$prefixRow) {
            return response()->json(['message' => 'No prefix found'], 404);
        }

        if ($request->invoice_type === 'With GST') {
            $prefix = $prefixRow->invgst_prefix;
            $startValue = (int) $prefixRow->invgst_start_value;
        } else {
            $prefix = $prefixRow->invwithoutgst_prefix;
            $startValue = (int) $prefixRow->invwithoutgst_start_value;
        }

        $lastInvoice = Invoice::where('company_id', $request->company_id)
            ->where('invoice_type', $request->invoice_type)
            ->where('invoice_no', 'LIKE', $prefix . '-%')
            ->orderByRaw("CAST(SUBSTRING_INDEX(invoice_no, '-', -1) AS UNSIGNED) DESC")
            ->first();

        if ($lastInvoice) {
            $lastNumberPart = (int) strrchr($lastInvoice->invoice_no, '-') ? substr(strrchr($lastInvoice->invoice_no, '-'), 1) : 0;
            $nextNumber = $lastNumberPart + 1;
        } else {
            $nextNumber = $startValue;
        }

        $nextInvoiceNo = $prefix . '-' . $nextNumber;

        return response()->json([
            'success' => true,
            'next_invoice_no' => $nextInvoiceNo,
        ]);
    }



    public function invoices_service(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $lastInvoice = Invoice::where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        if (!$lastInvoice) {
            return response()->json(['message' => 'Invoice not found'], 404);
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
        ->map(function ($services, $ceremonyName) {
            $countedServices = $services->groupBy('serviceName')->map(function ($group) {
                $first = $group->first();
                return [
                    'serviceName' => $first->serviceName,
                    'hsn' => $first->hsn,
                    'count' => $group->count(),
                ];
            })->values();

            return [
                'ceremonyName' => $ceremonyName,
                'services' => $countedServices,
            ];
        })->values();

    // Step 3: Return or use $grouped as needed
    return response()->json([
        'status' => true,
        'data' => $grouped
    ]);

} catch (\Exception $e) {
   
    return response()->json([
        'status' => false,
        'message' => 'Something went wrong while fetching data.',
        'error' => $e->getMessage()
    ], 500);
}

        // return response()->json([
        //     'ceremony' => $ceremony,
        //     'service' => $service
        // ], 200);
    }


    public function invoices_format(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $lastInvoice = Invoice::with([
            'customer',
            'studio',
            'event',
            'companyBillingAddress',
            'event.eventName'
        ])
            ->where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        return response()->json($lastInvoice, 200);
    }
}
