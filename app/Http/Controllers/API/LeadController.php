<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class LeadController extends Controller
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
        return response()->json(Lead::where('status', 1)->where('company_id', $company_id)->get(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'status' => 'required|boolean',
            'company_id' => 'required|integer',
            'email_id' => 'required',
            'mobile_no' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $request->merge(['created_by' => Auth::user()->id]);
        $lead = Lead::create($request->all());
        return response()->json(['message' => 'Lead Create Successfully', 'lead_id' => $lead->id, 'data' => $lead], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $lead = Lead::where('id', $id)
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->first();
        if (!$lead) {
            return response()->json(['message' => 'Lead not found'], 404);
        }
        return response()->json($lead, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $lead = Lead::find($id);
        if (!$lead) {
            return response()->json(['message' => 'Lead not found'], 404);
        }
        $request->merge(['updated_by' => Auth::user()->id]);
        $lead->update($request->all());
        return response()->json(['message' => 'Lead updated successfully', 'data' => $lead], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $lead = Lead::find($id);
        if (!$lead) {
            return response()->json(['message' => 'Lead not found'], 404);
        }

        $lead->status = 2;
        $lead->deleted_by = Auth::user()->id;
        $lead->save();

        $lead->delete();

        return response()->json(['message' => 'Lead marked as inactive and deleted successfully'], 200);
    }

    /**
     * Get the last inserted lead ID.
     */
    public function getLastInsertedLeadId(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $lastLead = Lead::withTrashed()->where('company_id', $company_id)->latest()->first();

        if (!$lastLead) {
            return response()->json(['message' => 'No leads found'], 404);
        }

        return response()->json(['last_inserted_lead_id' => $lastLead->id], 200);
    }

    public function getLastLeadId(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $lastLead = Lead::withTrashed()->orderBy('id', 'desc')->first();
        

        if (!$lastLead) {
            return response()->json(['last_lead_id' => null, 'message' => 'No leads found'], 200);
        }

        return response()->json(['last_lead_id' => $lastLead->id], 200);
    }

    public function getLeadDetails($id)
    {
        $lead = Lead::withTrashed()->find($id);
        if (!$lead) {
            return response()->json(['success' => false, 'message' => 'Lead not found'], 404);
        }

        return response()->json([
            'success' => true,
            'lead' => [
                'name' => $lead->name,
                'email_id' => $lead->email_id,
                'mobile_no' => $lead->mobile_no,
                'contact_person' => $lead->contact_person,
                'alternate_contact_no' => $lead->alternate_contact_no,
            ]
        ], 200);
    }
}
