<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventCeremonyDetail;
use App\Models\EventTable;
use App\Models\EventServiceQty;
use App\Models\ServiceBookingFor;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class AddMoreCeremonyContoller extends Controller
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
        $ceremony = EventCeremonyDetail::select(
            'tbl_event_ceremony_details.*',
            'tbl_service_booking_for.camera',
            'tbl_service_booking_for.booking_for_name',
            'master_crews.crew_name'
        )
            ->leftJoin('tbl_service_booking_for', 'tbl_event_ceremony_details.ceremony_id', '=', 'tbl_service_booking_for.ceremony_no')
            ->leftJoin('master_crews', 'master_crews.id', '=', 'tbl_service_booking_for.crew_id')
            ->where('tbl_event_ceremony_details.status', 1)
            ->where('tbl_event_ceremony_details.company_id', $company_id)
            ->get();

        return response()->json($ceremony);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 🔹 Step 1: Validate inputs
        $validator = Validator::make($request->all(), [
            'event_id' => 'required',
            'customer_id' => 'required',
            'ceremony_no' => 'required',
            'ceremony_name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 🔹 Step 2: Handle ceremony name (array or single)
        $ceremonyName = is_array($request->ceremony_name)
            ? implode(",", $request->ceremony_name)
            : $request->ceremony_name;

        $ceremonyDetails = [];

        // 🔹 Step 3: Create ceremony details
        if ($request->has('ceremony_name') && is_array($request->ceremony_name)) {
            foreach ($request->ceremony_name as $index => $ceremonyId) {

                // Get services for this ceremony
                $servicesForCeremony = [];
                if (isset($request->service_booking_for[$index]) && is_array($request->service_booking_for[$index])) {
                    $servicesForCeremony = $request->service_booking_for[$index];
                }

                $ceremonyDetail = EventCeremonyDetail::create([
                    'event_id'            => $request->event_id,
                    'tblevent_id'         => $request->tblevent_id,
                    'company_id'          => $request->company_id,
                    'customer_id'         => $request->customer_id,
                    'ceremony_no'         => $request->ceremony_no,
                    'ceremony_name'       => $ceremonyId,
                    'ceremony_start_date' => $request->ceremony_start_date[$index] ?? null,
                    'ceremony_end_date'   => $request->ceremony_end_date[$index] ?? null,
                    'ceremony_start_time' => $request->ceremony_start_time[$index] ?? null,
                    'ceremony_end_time'   => $request->ceremony_end_time[$index] ?? null,
                    'ceremony_location'   => $request->ceremony_location[$index] ?? null,
                    'ceremony_venue'      => $request->ceremony_venue[$index] ?? null,
                    'ceremony_remark'     => $request->ceremony_remark[$index] ?? null,
                    'service_booking_for' => !empty($servicesForCeremony) ? implode(',', $servicesForCeremony) : null,
                    'created_by'          => Auth::id(),
                ]);

                $ceremonyDetails[$index] = $ceremonyDetail;
            }
        }

        // 🔹 Step 4: Create bookings (crew assignments, cameras, etc.)
        $createdBookings = [];
        $createdServiceQty = [];
        $serviceErrors = [];

        if ($request->has('service_booking_for') && is_array($request->service_booking_for)) {
            foreach ($request->service_booking_for as $ceremonyIndex => $services) {
                if (!isset($ceremonyDetails[$ceremonyIndex])) {
                    Log::warning("No ceremony found for index $ceremonyIndex, skipping service bookings.");
                    continue;
                }

                // Get the ceremony detail
                $ceremonyDetail = $ceremonyDetails[$ceremonyIndex];
                $ceremonyId = $ceremonyDetail->ceremony_name;

                foreach ($services as $serviceId) {
                    // Get quantity - handle the correct array structure
                    $qty = $request->input("qty.$ceremonyIndex.$serviceId", 0);

                    // Get booking name - handle the correct array structure
                    $bookingName = $request->input("booking_for_name.$ceremonyIndex.$serviceId", 'Unknown Service');

                    // Only save if quantity is provided and greater than 0
                    if ($qty > 0) {
                        try {
                            // Service Quantity
                            $serviceQty = EventServiceQty::create([
                                'company_id'  => $request->company_id,
                                'tblevent_id' => $request->tblevent_id,
                                'customer_id' => $request->customer_id,
                                'event_id'    => $request->event_id,
                                'ceremony_id' => $ceremonyId,
                                'service_id'  => $serviceId,
                                'qty'         => $qty,
                                'created_by'  => Auth::id(),
                            ]);
                            $createdServiceQty[] = $serviceQty;

                            // Service Booking - FIXED: Include ceremony_no
                            $booking = ServiceBookingFor::create([
                                'company_id'       => $request->company_id,
                                'tblevent_id'      => $request->tblevent_id,
                                'event_id'         => $request->event_id,
                                'customer_id'      => $request->customer_id,
                                'ceremony_no'      => $ceremonyId,

                                'booking_for_name' => $bookingName,
                                'created_by'       => Auth::id(),
                            ]);
                            $createdBookings[] = $booking;

                            Log::info("Saved service booking", [
                                'service_id' => $serviceId,
                                'ceremony_id' => $ceremonyId,
                                'qty' => $qty,
                                'booking_name' => $bookingName
                            ]);
                        } catch (\Exception $e) {
                            $serviceErrors[] = "Failed to save service ID $serviceId for ceremony index $ceremonyIndex: " . $e->getMessage();
                            Log::error("Service save failed", [
                                'service_id' => $serviceId,
                                'ceremony_index' => $ceremonyIndex,
                                'error' => $e->getMessage()
                            ]);
                        }
                    } else {
                        Log::info("Skipping service $serviceId for ceremony index $ceremonyIndex due to zero or missing quantity.");
                    }
                }
            }
        } else {
            Log::info('No service bookings provided in request.');
        }

      

        // Check for service save errors
        if (!empty($serviceErrors)) {
            DB::rollBack();
            return response()->json([
                'error' => 'Failed to save services',
                'message' => implode('; ', $serviceErrors),
            ], 500);
        }

        // 🔹 Step 5: Insert service quantity records
        if ($request->has('qty') && is_array($request->qty)) {
            foreach ($request->qty as $serviceId => $qtyValues) {
                // If qty is an array, loop through each value
                if (is_array($qtyValues)) {
                    foreach ($qtyValues as $qty) {
                        foreach ($request->ceremony_name as $ceremony) {
                            EventServiceQty::create([
                                'company_id'  => $request->company_id,
                                'tblevent_id' => $request->tblevent_id,
                                'customer_id' => $request->customer_id,
                                'event_id'    => $request->event_id,
                                'ceremony_id' => $ceremony,
                                'service_id'  => $serviceId,
                                'qty'         => $qty,
                                'created_by'  => Auth::id(),
                            ]);
                        }
                    }
                } else {
                    // Single quantity case
                    foreach ($request->ceremony_name as $ceremony) {
                        EventServiceQty::create([
                            'company_id'  => $request->company_id,
                            'tblevent_id' => $request->tblevent_id,
                            'customer_id' => $request->customer_id,
                            'event_id'    => $request->event_id,
                            'ceremony_id' => $ceremony,
                            'service_id'  => $serviceId,
                            'qty'         => $qtyValues,
                            'created_by'  => Auth::id(),
                        ]);
                    }
                }
            }
        }

        // 🔹 Step 6: Return response
        return response()->json([
            'message' => 'Ceremony data saved successfully',
            'last_inserted_id' => $ceremonyDetail->tblevent_id,

        ], 200);
    }


    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $ceremony = EventCeremonyDetail::select(
            'tbl_event_ceremony_details.*',
            'tbl_service_booking_for.camera',
            'tbl_service_booking_for.booking_for_name',
            'master_crews.crew_name'
        )
            ->leftJoin('tbl_service_booking_for', 'tbl_event_ceremony_details.ceremony_id', '=', 'tbl_service_booking_for.ceremony_no')
            ->leftJoin('master_crews', 'master_crews.id', '=', 'tbl_service_booking_for.crew_id')
            ->where('tbl_event_ceremony_details.ceremony_id', $id)
            ->where('tbl_event_ceremony_details.status', 1)
            ->where('tbl_event_ceremony_details.company_id', $company_id)
            ->first();

        if (!$ceremony) {
            return response()->json(['message' => 'Ceremony not found'], 404);
        }

        return response()->json($ceremony);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}

    public function getEventDetailsByEventID(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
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
            return response()->json(['message' => 'Event not found'], 404);
        }

        // Build custom structured response
        $eventData = $event->toArray();

        foreach ($eventData['get_ceremony_data'] as &$ceremony) {
            $ceremony['services'] = collect($ceremony['services'])
                ->where('tblevent_id', $ceremony['tblevent_id'])
                ->values()
                ->all();


            // Convert service_booking_for IDs to names
            if (!empty($ceremony['service_booking_for']) && !empty($eventData['services_data'])) {
                $serviceIds = explode(',', $ceremony['service_booking_for']);

                $serviceNames = collect($eventData['services_data'])
                    ->whereIn('id', $serviceIds)
                    ->pluck('name')
                    ->toArray();                  


                $ceremony['service_booking_for_names'] = implode(', ', $serviceNames);
                $qtyData = EventServiceQty::where('tblevent_id', $ceremony['tblevent_id'])
                    ->whereIn('service_id', $serviceIds)
                    ->get(['service_id', 'qty']);                

                $qtyMap = [];
                foreach ($qtyData as $item) {
                    $qtyMap[$item->service_id] = $item->qty;
                }

                $ceremony['service_qty'] = $qtyMap;
            } else {
                $ceremony['service_booking_for_names'] = '';
                $ceremony['service_qty'] = [];
            }
        }

        return response()->json(['EventData' => $eventData], 200);
    }
}
