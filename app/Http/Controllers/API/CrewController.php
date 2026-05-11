<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Crew;
use App\Models\User;
use App\Models\CrewSkills;
use App\Models\CrewLog;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CrewController extends Controller
{

    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $crewSkills = CrewSkills::where('status', '!=', 2)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        $crews = Crew::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();

        return response()->json([
            'crews' => $crews,
            'crew_skills' => $crewSkills
        ], 200);
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->merge([
            'crew_skills' => array_filter($request->crew_skills ?? [], function ($skill) {
                return trim($skill) !== '';
            }),
        ]);


        $validator = Validator::make($request->all(), [

            'crew_id' => 'required|string|unique:master_crews',
            'crew_name' => 'required|string',
            'crew_phone' => 'required|digits:10|regex:/^[6-9]\d{9}$/',
            'emergency_phone' => 'nullable|digits:10|regex:/^[6-9]\d{9}$/',
            'crew_email' => 'nullable|string|email|unique:master_crews',
            'address' => 'required|string',
            'state' => 'required|string',
            'city' => 'required|string',
            'pincode' => 'required|digits:6',
            'gender' => 'required|string',
            'crew_type' => 'required|string',
            'creweditor_type' => 'required|in:Crew,Editor,Both',
            'crew_skills' => 'array',
            'crew_skills.*' => 'required|string',
            'crew_password' => 'nullable|string|min:6',
            'aadhar_no' => 'nullable|string',
            'crew_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'crew_doc' => 'nullable|mimes:pdf,doc,docx|max:2048',

        ]);


        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        if (!empty($request->crew_image)) {
         $crew_image_path = $request->file('crew_image')->store('crew_images', 'public');
        }else{
           $crew_image_path = NULL; 
        }
        if (!empty($request->crew_doc)) {
         $crew_doc_path = $request->file('crew_doc')->store('crew_docs', 'public');
        }else{
         $crew_doc_path = NULL; 
        }
        $request['crew_password'] = Hash::make($request->crew_password);


        $crew = Crew::create([
            'crew_id' => $request->crew_id,
            'company_id' => $request->company_id,
            'creweditor_type' => $request->creweditor_type,
            'crew_name' => $request->crew_name,
            'crew_phone' => $request->crew_phone,
            'crew_email' => $request->crew_email,
            'address' => $request->address,
            'state' => $request->state,
            'city' => $request->city,
            'pincode' => $request->pincode,
            'salary' => $request->salary,
            'emergency_contact_person' => $request->emergency_contact_person,
            'emergency_phone' => $request->emergency_phone,
            'comments' => $request->comments,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'crew_skills' => implode(',', $request->crew_skills),
            'crew_type' => $request->crew_type,
            'crew_password' => $request->crew_password,
            'aadhar_no' => $request->aadhar_no,
            'crew_image' => $crew_image_path,
            'crew_doc' => $crew_doc_path,
            'created_by' =>  Auth::user()->id,
        ]);

if (!empty($request->crew_email)) {

        User::create([
            'company_id'     => $request->company_id,
            'name'           => $request->crew_name,
            'role_master_id' => $crew->id,
            'role'           => $request->role,
            'email'          => $request->crew_email,
            'password'       => $request->crew_password,
        ]);
}
        return response()->json(['message' => 'Crew created successfully', 'crew_id' => $crew->id, 'data' => $crew], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $crew =  Crew::where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();
        if (!$crew) {
            return response()->json(['message' => 'Crew not found'], 404);
        }

        return response()->json($crew, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $crew = Crew::find($id);

        if (!$crew) {
            return response()->json(['message' => 'Crew not found'], 404);
        }

        if ($request->filled('crew_password')) {
            $request->merge([
                'crew_password' => Hash::make($request->crew_password)
            ]);
        } else {
            $request->request->remove('crew_password');
        }

        if (is_array($request->crew_skills)) {
            $request->merge([
                'crew_skills' => implode(',', $request->crew_skills)
            ]);
        }

        if ($request->salary === '') {
            $request->merge(['salary' => null]);
        }

        $logData = $crew->toArray();

        $logData['tbl_crewId'] = $crew->id;
        $logData['updated_at'] = now();
        $logData['created_at'] = now();

        CrewLog::create($logData);
        $request->merge(['updated_by' => Auth::user()->id]);
        $crew->update($request->all());

        return response()->json([
            'message' => 'Crew updated successfully',
            'data' => $crew
        ], 200);
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $crew = Crew::find($id);
        if (!$crew) {
            return response()->json(['message' => 'Crew not found'], 404);
        }
        $crew->status = 2;
        $crew->deleted_by = Auth::user()->id;
        $crew->save();

        $crew->delete();
        return response()->json(['message' => 'Crew soft deleted successfully'], 200);
    }

    public function  getLastInsertedCrewId(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $lastCrew = Crew::withTrashed()->where('company_id', $company_id)->latest()->first();

        if (!$lastCrew) {
            return response()->json(['message' => 'No Crew found'], 404);
        }

        return response()->json(['last_inserted_crew_id' => $lastCrew->crew_id], 200);
    }

    public function getNonDeletedCrews(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        return response()->json(Crew::where('status', '!=', 2)->where('company_id', $company_id)->get(), 200);
    }
    
     public function crewChangePassword(Request $request, $user_email)
    {
        $user = User::where('email', $user_email)
           ->whereIn('role', ['crew', 'editor', 'both'])
            ->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // Validate password
        $request->validate([
            'new_password' => 'required|min:6|confirmed',
        ]);

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['message' => 'Password changed successfully.'], 200);
    }

    public function reportCeremony(Request $request)
    {
        $company_id = $request->header('X-Company-ID');

        $query = DB::table('tbl_service_booking_for')
            ->leftJoin('master_crews', 'tbl_service_booking_for.crew_id', '=', 'master_crews.id')
            ->leftJoin('tbl_event_ceremony_details', 'tbl_service_booking_for.ceremony_no', '=', 'tbl_event_ceremony_details.ceremony_name')
            ->leftJoin('master_ceremonies', 'tbl_event_ceremony_details.ceremony_name', '=', 'master_ceremonies.id')
            ->leftJoin('tbl_events', 'tbl_service_booking_for.tblevent_id', '=', 'tbl_events.id')
            ->leftJoin('master_events', 'tbl_events.event_name', '=', 'master_events.id')
            ->leftJoin('master_customers', 'tbl_service_booking_for.customer_id', '=', 'master_customers.id')
            ->leftJoin('crew_skill', 'master_crews.crew_skills', '=', 'crew_skill.id')
            ->where('tbl_service_booking_for.company_id', $company_id);

        $ceremony_details = $query->select(
            'tbl_service_booking_for.*',
            'master_crews.crew_name',
            'master_ceremonies.name AS ceremony_name',
            'master_events.name AS event_name',
            'master_customers.customer_name',
            'master_customers.customer_id',
            'master_customers.mobile_no AS customer_phone',
            'tbl_events.event_for',
            'tbl_events.event_id as EventId',
            'crew_skill.skill_name AS crew_skill',
            'tbl_event_ceremony_details.ceremony_start_date',
            'tbl_event_ceremony_details.ceremony_start_time'
        )
            ->get()
            ->map(function ($item) {
                return (array) $item;
            })
            ->toArray();

        return response()->json($ceremony_details, 200);
    }


    public function eventReport(Request $request)
    {
        $company_id = $request->header('X-Company-ID');

       $event_details_raw = DB::table('tbl_event_ceremony_details')
            ->leftJoin('tbl_events', 'tbl_event_ceremony_details.tblevent_id', '=', 'tbl_events.id')
            ->leftJoin('master_events', 'tbl_events.event_name', '=', 'master_events.id')
            ->leftJoin('master_customers', 'tbl_event_ceremony_details.customer_id', '=', 'master_customers.id')
            ->leftJoin('master_ceremonies', 'tbl_event_ceremony_details.ceremony_name', '=', 'master_ceremonies.id')
            ->leftJoin('tbl_service_booking_for', 'tbl_event_ceremony_details.ceremony_name', '=', 'tbl_service_booking_for.ceremony_no')
            ->leftJoin('master_services', 'tbl_event_ceremony_details.service_booking_for', '=', 'master_services.id')
            ->leftJoin('master_crews', 'tbl_service_booking_for.crew_id', '=', 'master_crews.id')
            ->where('tbl_event_ceremony_details.company_id', $company_id)
            ->select(
                'tbl_event_ceremony_details.event_id',
                'tbl_event_ceremony_details.ceremony_no',
                'tbl_event_ceremony_details.ceremony_start_date',
                'tbl_event_ceremony_details.ceremony_end_date',
                'tbl_event_ceremony_details.ceremony_start_time',
                'tbl_event_ceremony_details.ceremony_end_time',
                'tbl_event_ceremony_details.ceremony_location',
                'tbl_events.event_for',
                'master_events.name as event_name',
                'master_ceremonies.name as ceremony_name',
                'tbl_events.event_id as EventId',
                'master_customers.customer_name',
                'master_customers.customer_id',
                'master_customers.mobile_no as customer_phone',
                'master_services.name as service_name',
                'master_crews.crew_name'
            )
            ->orderBy('tbl_event_ceremony_details.ceremony_start_date', 'ASC')
            ->get();

        $event_details = $event_details_raw->groupBy(function ($item) {
            return $item->event_id . '' . $item->ceremony_name . '' . $item->ceremony_start_date;
        });

        foreach ($event_details as $groupKey => $details) {
            // Create array of service names and crew names
            $serviceArray = $details->pluck('service_name')->filter()->unique()->values()->all();
            $crewArray = $details->pluck('crew_name')->filter()->unique()->values()->all();

            // Store both as arrays
            $detail = $details->first();
            $detail->service_booking_for_names = $serviceArray;
            $detail->crew_names_array = $crewArray;

            // Also make comma-separated versions for display
            $detail->service_booking_for_names_str = implode(', ', $serviceArray);
            $detail->crew_names_str = implode(', ', $crewArray);

            $event_details[$groupKey] = $detail;
        }

        return response()->json($event_details, 200);
    }
}
