<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CrewCeremonyServiceCharges;
use App\Models\EventCeremonyDetail;
use App\Models\Service;
use App\Models\CrewCeremonyServiceChargesLogs;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;




class CrewCeremonyServiceChargesController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            // Validation
            $validator = Validator::make($request->all(), [
                'company_id'    => 'required|integer',
                'crew_id'       => 'required|integer',
                'ceremony_id'   => 'required|array',
                'ceremony_id.*' => 'required|integer|exists:master_ceremonies,id',
                'service_id'    => 'required|array',
                'service_id.*'  => 'required|integer|exists:master_services,id',
                'payment'       => 'required|array',
                'payment.*'     => 'required|numeric|min:0',
            ]);

            if ($validator->fails()) {
                DB::rollBack();
                Log::warning('Validation failed', [
                    'errors' => $validator->errors(),
                    'request' => $request->all()
                ]);
                return response()->json(['errors' => $validator->errors()], 422);
            }

            // Ensure arrays have the same length
            $ceremonyIds = $request->ceremony_id;
            $serviceIds = $request->service_id;
            $payments = $request->payment;

            if (count($ceremonyIds) !== count($serviceIds) || count($ceremonyIds) !== count($payments)) {
                DB::rollBack();
                return response()->json([
                    'error' => 'Data mismatch',
                    'message' => 'Ceremony, service, and payment arrays must have the same length'
                ], 422);
            }

            $createdRecords = [];

            // Process each ceremony-service-payment combination
            foreach ($ceremonyIds as $index => $ceremonyId) {
                $record = CrewCeremonyServiceCharges::create([
                    'company_id'    => $request->company_id,
                    'crew_id'       => $request->crew_id,
                    'ceremony_id'   => $ceremonyId,
                    'service_id'    => $serviceIds[$index],
                    'payment'       => $payments[$index],
                    'created_by'    => Auth::id(),
                ]);

                $createdRecords[] = $record;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Crew ceremony service charges saved successfully',
                'data' => $createdRecords
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to save crew ceremony service charges: ' . $e->getMessage(), [
                'request' => $request->all(),
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to save charges',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');

        $query = CrewCeremonyServiceCharges::with(['ceremony:id,name', 'service:id,name'])
            ->where('company_id', $company_id);

        if ($id) {
            $query->where('crew_id', $id);
        }

        $ceremonies = $query->get();

        return response()->json($ceremonies);
    }



    public function getCeremonyServiceCharges(Request $request, $ceremonyId, $crewId, $tblEventId)
    {
        $company_id = $request->header('X-Company-ID');

        // Get the ceremony details to extract service_booking_for
        $ceremony = EventCeremonyDetail::where('company_id', $company_id)
            ->where('ceremony_name', $ceremonyId)
            ->where('tblevent_id', $tblEventId)
            ->first();

        if (!$ceremony || !$ceremony->service_booking_for) {
            return response()->json([
                'success' => false,
                'message' => 'No services found for this ceremony'
            ]);
        }

        // Explode the service_booking_for to get service IDs
        $serviceIds = explode(',', $ceremony->service_booking_for);
        $serviceIds = array_map('trim', $serviceIds);
        $serviceIds = array_filter($serviceIds);

        // Get services with names and charges using JOIN
        $services = DB::table('master_crew_ceremony_services as mccs')
            ->join('master_services as s', 'mccs.service_id', '=', 's.id')
            ->where('mccs.company_id', $company_id)
            ->where('mccs.crew_id', $crewId)
            ->where('mccs.ceremony_id', $ceremonyId)
            ->whereIn('mccs.service_id', $serviceIds)
            ->select(
                'mccs.id',
                'mccs.service_id',
                's.name as service_name',
                'mccs.payment as charges'
            )
            ->get();

        if ($services->isNotEmpty()) {
            return response()->json([
                'success' => true,
                'services' => $services
            ]);
        }

        // If no services found
        return response()->json([
            'success' => false,
            'message' => 'No services available for this ceremony',
            'services' => []
        ]);
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            // Validate input
            $validator = Validator::make($request->all(), [
                'company_id'    => 'required|integer',
                'crew_id'       => 'required|integer',
                'edit_id'       => 'required|integer',
                'ceremony_id'   => 'required|array',
                'ceremony_id.*' => 'required|integer',
                'service_id'    => 'required|array',
                'service_id.*'  => 'required|integer',
                'payment'       => 'required|array',
                'payment.*'     => 'required|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            // Find the record
            $crewAccount = CrewCeremonyServiceCharges::find($id);

            if (!$crewAccount) {
                return response()->json(['message' => 'Crew record not found'], 404);
            }

            // Log old data before update
            $logData = $crewAccount->toArray();
            $logData['master_crew_ceremony_services_id'] = $crewAccount->id;
            $logData['updated_at'] = now();
            $logData['created_at'] = now();

            CrewCeremonyServiceChargesLogs::create($logData);

            // Update record
            $crewAccount->update([
                'company_id' => $request->company_id,
                'crew_id'    => $request->crew_id,
                'ceremony_id' => $request->ceremony_id[0] ?? null,
                'service_id' => $request->service_id[0] ?? null,
                'payment'    => $request->payment[0] ?? 0,
                'updated_by' => Auth::id(),
            ]);


            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Crew ceremony service charges updated successfully',
                'data' => $crewAccount
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Update failed: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to update crew ceremony service charge',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function crewServiceCharges(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $crewCharges = CrewCeremonyServiceCharges::where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        if (!$crewCharges) {
            return response()->json(['message' => 'Crew Charges not found'], 404);
        }

        return response()->json($crewCharges, 200);
    }
}
