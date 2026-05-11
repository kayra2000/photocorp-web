<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomerAccount;
use App\Models\EventTable;
use App\Models\EventCeremonyDetail;
use App\Models\CustomerAccountLog;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class CustomerAccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    public function store(Request $request)
    {

        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->merge(['created_by' => Auth::id()]);

        $validator = Validator::make($request->all(), [
            'company_id' => 'required|integer',
            'event_id' => 'required|integer',
            'customer_id' => 'required|integer',
            'amount' => 'required|numeric',
            'type' => 'required|string|in:Event,Ceremony',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }
        $customerPayment = CustomerAccount::create([
            'company_id'      => $request->company_id,
            'event_id'        => $request->event_id,
            'customer_id'     => $request->customer_id,
            'amount'          => $request->amount,
            'type'            => $request->type,
            'ceremony_name'   => $request->ceremony_name,
            'balance'         => $request->balance,
            'payment_type'    => $request->payment_type,
            'payment_date'    => $request->payment_date,
            'remarks'         => $request->remarks,
            'created_by'      => Auth::user()->id,
        ]);
        // $data = $request->all();
        //$customerPayment = CustomerAccount::create($data);

        if (!$customerPayment) {
            return response()->json(['error' => 'CustomerAccount not created'], 500);
        }

        $event = EventTable::find($request->event_id);
        if ($event) {
            $amount = floatval($request->amount);
            $event->advanced_taken += $amount;
            $event->balance_amount -= $amount;
            $event->save();
        }

        return response()->json([
            'message' => '',
            'payment_details' => $customerPayment
        ]);
    }



    public function event_payment_details(Request $request, $event_id)
    {
        $company_id = $request->header('X-Company-ID');
        return response()->json(CustomerAccount::where('status', 1)->where('event_id', $event_id)->where('company_id', $company_id)->get(), 200);
    }

    // public function event_details_ceremony(Request $request, $event_id)
    // {
    //     $company_id = $request->header('X-Company-ID');
    //     $details = DB::table('tbl_event_ceremony_details')
    //         ->join('master_ceremonies', 'tbl_event_ceremony_details.ceremony_name', '=', 'master_ceremonies.id')
    //         ->where('tbl_event_ceremony_details.tblevent_id', $event_id)
    //         ->where('tbl_event_ceremony_details.company_id', $company_id)
    //         ->select('master_ceremonies.name as ceremony_type_name', 'master_ceremonies.id as id')
    //         ->get();
    //     return response()->json($details, 200);
    // }

    public function event_details_ceremony(Request $request, $event_id)
    {
        $company_id = $request->header('X-Company-ID');

        $details = EventCeremonyDetail::with('ceremony:id,name')
            ->where('tblevent_id', $event_id)
            ->where('company_id', $company_id)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->ceremony->id,
                    'ceremony_type_name' => $item->ceremony->name,
                ];
            });

        return response()->json($details, 200);
    }

    public function editor_details_for_crew(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $details = DB::table('master_crews')
            ->whereIn('creweditor_type', ['Editor', 'Both'])
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->get();
        return response()->json($details, 200);
    }

    public function services_details_regarding_ceremony(Request $request, $tblEventId, $event_id, $ceremony_id)
    {
        $company_id = $request->header('X-Company-ID');
         $details = DB::table('tbl_service_booking_for')
        ->where('event_id', $event_id)
        ->where('tblevent_id', $tblEventId)
        ->where('ceremony_no', $ceremony_id)
        ->where('company_id', $company_id)
        ->select(DB::raw('MIN(id) as id'), 'booking_for_name')
        ->groupBy('booking_for_name')
        ->get();
        return response()->json($details, 200);
    }
    public function crews_details_regarding_services(Request $request, $tblEventId, $event_id, $ceremony_id, $service_id)
    {
        $company_id = $request->header('X-Company-ID');
        $details = DB::table('tbl_service_booking_for')
            ->join('master_crews', 'tbl_service_booking_for.crew_id', '=', 'master_crews.id')
            ->where('tbl_service_booking_for.event_id', $event_id)
            ->where('tbl_service_booking_for.tblevent_id', $tblEventId)
            ->where('tbl_service_booking_for.ceremony_no', $ceremony_id)
            ->where('tbl_service_booking_for.booking_for_name', $service_id)
            ->where('tbl_service_booking_for.company_id', $company_id)
            ->select(
                'tbl_service_booking_for.id',
                'tbl_service_booking_for.crew_id',
                'master_crews.crew_name as crew_name'
            )
            ->get();
        return response()->json($details, 200);
    }
    
      public function show(Request $request, $id)
    {
        try {
            $company_id = $request->header('X-Company-ID');

            $customerAccount = CustomerAccount::where('id', $id)
                ->where('company_id', $company_id)
                ->first();

            if (!$customerAccount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer account not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $customerAccount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch customer account'
            ], 500);
        }
    }


    public function update(Request $request, $id)
    {
        // Find the specific record
        $customerAccount = CustomerAccount::find($id);

        if (!$customerAccount) {
            return response()->json([
                'status'  => false,
                'message' => 'Customer Account record not found.',
            ], 404);
        }

        // Validate input data
        $validated = $request->validate([
            'company_id' => 'required|integer',
            'event_id' => 'required|integer',
            'customer_id' => 'required|integer',
            'amount' => 'required|numeric',
            'type' => 'required|string|in:Event,Ceremony',
        ]);


        // ✅ Step 1: Log the old data before update
        CustomerAccountLog::create([
            'tbl_customerAccountId' => $customerAccount->id,
            'company_id'          => $customerAccount->company_id,
            'event_id'            => $customerAccount->event_id,
            'customer_id'         => $customerAccount->customer_id,
            'type'                => $customerAccount->type,
            'ceremony_name'       => $customerAccount->ceremony_name,
            'amount'              => $customerAccount->amount,
            'balance'             => $customerAccount->balance,
            'payment_type'        => $customerAccount->payment_type,
            'payment_date'        => $customerAccount->payment_date,
            'remarks'             => $customerAccount->remarks,
            'updated_by'          => Auth::id(),
        ]);


        // Update the record
        $customerAccount->update([
            'company_id'    => $request->company_id,
            'event_id'      => $request->event_id,
            'customer_id'   => $request->customer_id,
            'amount'        => $request->amount,
            'type'          => $request->type,
            'ceremony_name' => $request->ceremony_name,
            'balance'       => $request->balance,
            'payment_type'  => $request->payment_type,
            'payment_date'  => $request->payment_date,
            'remarks'       => $request->remarks,
            'updated_by'    => Auth::id(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Customer Account updated successfully!',
            'data'    => $customerAccount
        ], 200);
    }
}
