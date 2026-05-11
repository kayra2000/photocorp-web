<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Ceremony;
use Illuminate\Http\Request;
use App\Models\CrewAccount;
use App\Models\ServiceBookingFor;
use App\Models\CrewAccountLog;
use App\Models\Crew;
use Illuminate\Auth\Events\Validated;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CrewAccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    public function index(Request $request, $id = null)
    {
        $company_id = $request->header('X-Company-ID');
        $crew = CrewAccount::with('event', 'ceremony', 'services')
            ->where('crew_id', $id)
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($crew, 200);
    }

    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $crew =  CrewAccount::where('id', $id)->where('company_id', $company_id)->get();
        if (!$crew) {
            return response()->json(['message' => 'Crew not found'], 404);
        }

        return response()->json($crew, 200);
    }

    public function ceremony_details_show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $ceremony_details = DB::table('tbl_service_booking_for')
            ->leftJoin('master_crews', 'tbl_service_booking_for.crew_id', '=', 'master_crews.id')
            ->leftJoin('tbl_event_ceremony_details', 'tbl_service_booking_for.ceremony_no', '=', 'tbl_event_ceremony_details.ceremony_id')
            ->leftJoin('master_ceremonies', 'tbl_event_ceremony_details.ceremony_name', '=', 'master_ceremonies.id')
            ->leftJoin('tbl_events', 'tbl_service_booking_for.tblevent_id', '=', 'tbl_events.id')
            ->leftJoin('master_events', 'tbl_events.event_name', '=', 'master_events.id')
            ->leftJoin('master_customers', 'tbl_service_booking_for.customer_id', '=', 'master_customers.id')
            ->where('tbl_service_booking_for.crew_id', $id)
            ->where('tbl_service_booking_for.company_id', $company_id)
            ->select(
                'tbl_service_booking_for.*',
                'master_crews.crew_name',
                'master_ceremonies.name AS ceremony_name',
                'master_events.name AS event_name',
                'master_customers.customer_name',
                'tbl_events.event_for',
                'tbl_event_ceremony_details.ceremony_start_date',
                'tbl_event_ceremony_details.ceremony_start_time'
            )
            ->get();


        if (!$ceremony_details) {
            return response()->json(['message' => 'Crew ceremony Details not found'], 404);
        }

        return response()->json($ceremony_details, 200);
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [

            'crew_id' => 'required',
            'crew_type' => 'required',
            'charges' => 'nullable|required_without:advance',
            'advance' => 'nullable|required_without:charges',
            'payment_mode' => 'nullable',
            'balance' => 'required_without_all:charges,advance|nullable|numeric',
            // 'payment_date' => 'required',
        ]);


        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }


        $crew = CrewAccount::create([
            'crew_id' => $request->crew_id,
            'ceremony_id' => $request->ceremony_id,
            'service_id' => $request->service_id,
            'crew_type' => $request->crew_type,
            'company_id' => $request->company_id,
            'payment_date' => $request->payment_date,
            'event_id' => $request->event_id,
            'charges' => $request->charges,
            'advance' => $request->advance,
            'payment_mode' => $request->payment_mode,
            'balance' => $request->balance,
            'remarks' => $request->remarks,

            // 'created_by' =>  Auth::user()->id,
        ]);

        return response()->json(['message' => 'Crew created successfully', 'crew_id' => $crew->id, 'data' => $crew], 200);
    }



    public function crew_edit(Request $request, $id = null)
    {
        $company_id = $request->header('X-Company-ID');

        $crewEditData = CrewAccount::where('id', $id)
            ->where('company_id', $company_id)
            ->first();

        if (!$crewEditData) {
            return response()->json(['message' => 'Crew account not found'], 404);
        }

        $crew_id = $crewEditData->crew_id;

        $crew = Crew::where('id', $crew_id)
            ->where('company_id', $company_id)
            ->first();

        $serviceBooking = DB::table('tbl_service_booking_for')
            ->where('id', $crewEditData->service_id)
            ->first();

        $service = null;

        if ($serviceBooking) {
            $service = DB::table('master_services')
                ->where('name', $serviceBooking->booking_for_name)
                ->first();
        }

        $eventData = DB::table('tbl_service_booking_for')
            ->leftJoin('tbl_events', 'tbl_service_booking_for.event_id', '=', 'tbl_events.id')
            ->leftJoin('master_customers', 'tbl_events.customer_id', '=', 'master_customers.id')
            ->leftJoin('master_events', 'tbl_events.event_name', '=', 'master_events.id')
            ->where('tbl_service_booking_for.crew_id', $crew_id)
            ->select(
                'tbl_service_booking_for.crew_id as booking_crew_id',
                'tbl_service_booking_for.event_id as booking_event_id',
                'tbl_events.event_id as event_event_id',
                'master_customers.customer_name',
                'master_events.name',
                'tbl_events.event_name as event_id',
                'tbl_events.id'
            )
            ->get();

        if ($eventData->isEmpty()) {
            return response()->json(['message' => 'Crew Event Id not found'], 404);
        }

        $result = [];
        $seenEventNames = [];

        foreach ($eventData as $row) {
            if (in_array($row->event_id, $seenEventNames)) {
                continue; // skip duplicate event_name
            }
            $seenEventNames[] = $row->event_id;

            $result[] = [
                'service_booking_for' => [
                    'crew_id' => $row->booking_crew_id,
                    'event_id' => $row->booking_event_id,
                    'id' => $row->id,
                ],
                'event' => [
                    'event_id' => $row->event_event_id,
                    'event_name' => $row->event_id,
                    'customer_name' => $row->customer_name,
                    'name' => $row->name,
                ]
            ];
        }

        return response()->json([
            'crew_list' => $crew,
            'edit_data' => [
                $crewEditData->toArray(),
                'ceremony_no' => $serviceBooking->ceremony_no ?? null,
                'service_id' => $service->id ?? null, // ✅ IMPORTANT
            ],
            'event_list' => $result
        ], 200);
    }


    public function crewAccountEventId(Request $request, $id)
    {
        $eventData = DB::table('tbl_service_booking_for')
            ->leftJoin('tbl_events', 'tbl_service_booking_for.tblevent_id', '=', 'tbl_events.id')
            ->leftJoin('master_customers', 'tbl_events.customer_id', '=', 'master_customers.id')
            ->leftJoin('master_events', 'tbl_events.event_name', '=', 'master_events.id')
            ->where('tbl_service_booking_for.crew_id', $id)
            ->select(
                'tbl_service_booking_for.crew_id as booking_crew_id',
                'tbl_service_booking_for.event_id as booking_event_id',
                'tbl_events.event_id as event_event_id',
                'tbl_events.event_name as event_id',
                'master_customers.customer_name',
                'master_events.name',
                'tbl_events.id'
            )
            ->get();

        if ($eventData->isEmpty()) {
            return response()->json(['message' => 'Crew Event Id not found'], 404);
        }

        $result = [];
        $seenEventNames = [];

        foreach ($eventData as $row) {
           
            if (in_array($row->id, $seenEventNames)) {
                continue;
            }
            $seenEventNames[] = $row->id;

            $result[] = [
                'service_booking_for' => [
                    'crew_id' => $row->booking_crew_id,
                    'event_id' => $row->booking_event_id,
                    'id' => $row->id,

                ],
                'event' => [
                    'event_id' => $row->event_event_id,
                    'event_name' => $row->event_id,
                    'customer_name' => $row->customer_name,
                    'name' => $row->name,
                ]
            ];
        }

        return response()->json($result, 200);
    }


    public function crewAccountUpdate(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $crewAccount = CrewAccount::find($id);

        if (!$crewAccount) {
            return response()->json(['message' => 'Crew Account not found'], 404);
        }

        $logData = $crewAccount->toArray();

        $logData['tbl_crewAccountId'] = $crewAccount->id;
        $logData['updated_at'] = now();
        $logData['created_at'] = now();

        CrewAccountLog::create($logData);
        $request->merge(['updated_by' => Auth::user()->id]);
        $crewAccount->update($request->all());

        return response()->json([
            'message' => 'Crew updated successfully',
            'data' => $crewAccount
        ], 200);
    }
}
