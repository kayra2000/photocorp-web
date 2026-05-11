<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceBookingFor;
use App\Models\EventTable;
use App\Models\EventCeremonyDetail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AddCrewBookingController extends Controller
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
        $bookings = ServiceBookingFor::with(['master_events', 'master_customers'])->where('company_id', $company_id)->get();
        return response()->json($bookings, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|integer',
            'customer_id' => 'required|integer',
            'ceremony_no' => 'required|string',

        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $crew_data = [];
        foreach ($request->crew_id as $key => $crew) {
            $crew_data[] = [
                'company_id' => $request->company_id,
                'event_id' => $request->event_id,
                'customer_id' => $request->customer_id,
                'ceremony_no' => $request->ceremony_no,
                'booking_for_name' => $request->booking_for_name[$key],
                'camera' => $request->camera[$key],
                'crew_id' => $crew,
                'created_at' => now(),
                'created_by' => Auth::user()->id,
            ];
        }

        ServiceBookingFor::insert($crew_data);

        return response()->json(['message' => 'Crew booking saved successfully'], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'nullable',
            'review' => 'nullable|string',
            'rating' => 'nullable|numeric|min:0|max:5',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $service = ServiceBookingFor::find($id);
        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }

        $service->update([
            'status' => $request->filled('status') ? $request->status : $service->status,
            'review' => $request->filled('review') ? $request->review : $service->review,
            'rating' => $request->filled('rating') ? $request->rating : $service->rating,
            'updated_at' => now(),
            'updated_by' => Auth::user()->id,
        ]);


        return response()->json(['message' => 'Service updated successfully', 'data' => $service], 200);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id, $event_id, $ceremony_id)
    {
        $company_id = $request->header('X-Company-ID');

        $service = ServiceBookingFor::where('id', $id)
            ->where('company_id', $company_id)
            ->where('event_id', $event_id)
            ->where('ceremony_no', $ceremony_id)
            ->first();

        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }

        $ceremonyDetail = EventCeremonyDetail::where('ceremony_id', $ceremony_id)
            ->where('event_id', $event_id)
            ->where('company_id', $company_id)
            ->first();

        $service->update([
            'updated_by' => Auth::user()->id,
            'status' => 2
        ]);

        $ceremonyDetail->update([
            'updated_by' => Auth::user()->id,
            'status' => 2
        ]);

        $service->delete();
        $ceremonyDetail->delete();

        return response()->json(['message' => 'Service and related ceremony details set to inactive & deleted successfully'], 200);
    }


    public function updateCeremony(Request $request, $event_id, $ceremony_no)
    {
        $company_id = $request->header('X-Company-ID');
        $ceremony = EventCeremonyDetail::where('event_id', $event_id)
            ->where('company_id', $company_id)
            ->where('ceremony_no', $ceremony_no)
            ->first();

        if (!$ceremony) {
            return response()->json(['message' => 'Ceremony not found'], 404);
        }

        // Validate request data
        $validatedData = $request->validate([
            'customer_id' => 'nullable|integer',

        ]);

        // Convert booking_for array to a string
        if (isset($validatedData['booking_for'])) {
            $validatedData['booking_for'] = implode(',', $validatedData['booking_for']);
        }

        $validatedData['updated_by'] = Auth::user()->id;
        $ceremony->update($validatedData);

        return response()->json([
            'message' => 'Ceremony updated successfully',
            'data' => $ceremony
        ], 200);
    }




    public function showCeremony(Request $request, $id, $event_id)
    {
        $company_id = $request->header('X-Company-ID');
        $booking = ServiceBookingFor::addCrew($id, $event_id)
            ->where('company_id', $company_id)
            ->first();
        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        return response()->json($booking, 200);
    }
}
