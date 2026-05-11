<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Ceremony;
use App\Models\CrewCeremonyServiceCharges;
use Illuminate\Http\Request;
use App\Models\EventCeremonyDetail;
use App\Models\CustomerEventPayment;
use App\Models\CustomerAccount;
use App\Models\Event;
use App\Models\EventTable;
use App\Models\EventServiceQty;
use App\Models\EventServiceQtyLog;
use App\Models\EventCeremonyDetailLog;
use App\Models\ServiceBookingForLog;
use App\Models\Quotation;
use App\Models\Service;
use App\Models\ServiceBookingFor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;



class EventCeremonyController extends Controller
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
        $events = EventTable::select(
            'tbl_events.*',
            'master_enquiry_remarks.remarks',
            'master_enquiries.lead_type',
            'master_enquiries.source_of_enquiry'

        )
            ->leftJoin('master_enquiry_remarks', 'tbl_events.enquiry_id', '=', 'master_enquiry_remarks.enquiry_id')
            ->leftJoin('master_enquiries', 'tbl_events.enquiry_id', '=', 'master_enquiries.id')
            ->where('tbl_events.status', 1)
            ->where('tbl_events.company_id', $company_id)
            ->get();

        return response()->json($events);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // -------------------- VALIDATION --------------------
            $validator = Validator::make($request->all(), [
                'event_id'      => 'required',
                'company_id'    => 'required',
                'customer_id'   => 'required',
                'customer_name' => 'required',
                'ceremony_no'         => 'required|string',
                'event_status'  => 'required|string',
                'service_booking_for' => 'nullable|array',
                'service_booking_for.*' => 'nullable|array',
                'service_booking_for.*.*' => 'nullable|integer|exists:master_services,id',
                'qty.*.*' => 'nullable|integer|min:0',
            ]);

            if ($validator->fails()) {
                DB::rollBack();
                Log::warning('Validation failed', ['errors' => $validator->errors(), 'request' => $request->all()]);
                return response()->json(['errors' => $validator->errors()], 422);
            }

            // Log request data for debugging
            Log::info('Request data received:', $request->all());


            // -------------------- EVENT CHECK --------------------
            $existingEvent = EventTable::where([
                'event_id'    => $request->event_id,
                'company_id'  => $request->company_id,
                'customer_id' => $request->customer_id
            ])->first();

            if ($existingEvent) {
                DB::rollBack();
                return response()->json([
                    'error'             => 'Event already exists with this ID',
                    'existing_event_id' => $existingEvent->id
                ], 409);
            }

            // -------------------- CREATE EVENT --------------------


            $event = EventTable::create([
                'company_id'              => $request->company_id,
                'com_business_address_id' => $request->com_business_address_id,
                'event_id'                => $request->event_id,
                'event_name'              => $request->event_name,
                'customer_phone'          => $request->customer_phone,
                'event_for'               => $request->event_for,
                'customer_id'             => $request->customer_id,
                'ceremony_no'             => $request->ceremony_no,
                'refer_by'                => $request->refer_by,
                'bride_name'              => $request->bride_name,
                'groom_name'              => $request->groom_name,
                'album_type'              => $request->album_type,
                'no_of_albums'             => $request->no_of_albums,
                'no_of_sheets'            => $request->no_of_sheets,
                'photo_print_no'          => $request->photo_print_no,
                'media_print'             => $request->media_print,
                'no_of_photos'            => $request->no_of_photos,
                'post_prodction_remarks'  => $request->post_prodction_remarks,
                'cover_type'              => $request->cover_type,
                'photo_print_size'        => $request->photo_print_size,
                'remark'                  => $request->remark,
                'bill_amount'             => $request->bill_amount,
                'advanced_taken'          => $request->advanced_taken,
                'discount'                => $request->discount,
                'balance_amount'          => $request->balance_amount,
                'payment_type'            => $request->payment_type,
                'event_status'            => $request->event_status,
                'quotation_id'            => $request->quotation_id ?? null,
                'enquiry_id'              => $request->enquiry_id ?? null,
                'created_by'              => Auth::id(),
                'highlight'               => $request->highlight,
                'teaser'                  => $request->teaser,
                'full_movie'              => $request->full_movie,
                'reel'                    => $request->reel,
                'e_invitation_card'       => $request->e_invitation_card,
                'pen_drive'               => $request->pen_drive,
            ]);


            // -------------------- CEREMONY DETAILS --------------------
            $ceremonyDetails = [];
            if ($request->has('ceremony_name') && is_array($request->ceremony_name)) {
                foreach ($request->ceremony_name as $index => $ceremonyId) {

                    // Get services for this ceremony if they exist
                    $servicesForCeremony = [];
                    if (isset($request->service_booking_for[$index]) && is_array($request->service_booking_for[$index])) {
                        $servicesForCeremony = $request->service_booking_for[$index];
                    }

                    $ceremonyDetail = EventCeremonyDetail::create([
                        'event_id'            => $request->event_name,
                        'tblevent_id'         => $event->id,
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

            // -------------------- SERVICE BOOKINGS & QUANTITIES --------------------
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
                                    'tblevent_id' => $event->id,
                                    'customer_id' => $request->customer_id,
                                    'event_id'    => $request->event_name,
                                    'ceremony_id' => $ceremonyId,
                                    'service_id'  => $serviceId,
                                    'qty'         => $qty,
                                    'created_by'  => Auth::id(),
                                ]);
                                $createdServiceQty[] = $serviceQty;

                                // Service Booking - FIXED: Include ceremony_no
                                $booking = ServiceBookingFor::create([
                                    'company_id'       => $request->company_id,
                                    'tblevent_id'      => $event->id,
                                    'event_id'         => $request->event_name,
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
            // -------------------- PAYMENT --------------------

            $payment =  CustomerAccount::create([
                'company_id'      => $request->company_id,
                'event_id'        => $event->id,
                'customer_id'     => $request->customer_id,
                'amount'          => $request->advanced_taken,
                'type'            => 'Event',
                'ceremony_name'   =>  '',
                'balance'         => $request->balance_amount,
                'payment_type'    => $request->payment_type ?? '',
                'payment_date'    => date('Y-m-d'),
                'remarks'         => $request->remark ?? '',
                'created_by'      => Auth::user()->id,
            ]);


            DB::commit();

            return response()->json([
                'message' => 'Event data saved successfully',
                'data'    => [
                    'event'              => $event,
                    'ceremony_details'   => $ceremonyDetails,
                    'payment'            => $payment,
                    'service_bookings'   => $createdBookings,
                    'service_quantities' => $createdServiceQty,
                ],
                'last_inserted_event_id' => $event->id,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Event creation failed: ' . $e->getMessage(), [
                'request' => $request->all(),
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'error'   => 'Failed to create event',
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
        $event = EventTable::with('businessAddress')->where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        //     $event = EventTable::with(
        //     'getCeremonyData.ceremony',
        //     'getCeremonyData.services.crew',
        //     'getCeremonyData.services.cameraType'
        // )->where('id', $id)
        //     ->where('status', 1)
        //     ->first();

        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        return response()->json($event);
    }


    public function update(Request $request, $id)
    {

        $event = EventTable::find($id);
        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }
        $bookingFor = is_array($request->service_booking_for)
            ? implode(",", $request->service_booking_for)
            : '';


        $ceremonyNames = is_array($request->ceremony_name)
            ? $request->ceremony_name
            : explode(',', $request->ceremony_name);

        $oldCeremonyNames = is_array($request->old_ceremony_name ?? [])
            ? $request->old_ceremony_name
            : explode(',', $request->old_ceremony_name ?? '');


        $request->merge(['updated_by' => Auth::user()->id]);
        if ($request->bill_amount) {
            $event->update($request->all());
        } else {
            foreach ($ceremonyNames as $index => $ceremonyName) {
                $ceremonyId = $request->ceremony_id[$index] ?? null;

                if ($ceremonyId) {
                    EventCeremonyDetail::where('ceremony_id', $ceremonyId) // ✅ use PK
                        ->where('tblevent_id', $id)
                        ->where('event_id', $request->event_id)
                        ->update([
                            'event_id'            => $request->event_id,
                            'tblevent_id'         => $event->id,
                            'company_id'          => $request->company_id,
                            'customer_id'         => $request->customer_id,
                            'ceremony_no'         => $request->ceremony_no,
                            'ceremony_name'       => $ceremonyName,  // ✅ new name
                            'ceremony_start_date' => $request->ceremony_start_date,
                            'ceremony_end_date'   => $request->ceremony_end_date,
                            'ceremony_start_time' => $request->ceremony_start_time,
                            'ceremony_end_time'   => $request->ceremony_end_time,
                            'ceremony_location'   => $request->ceremony_location,
                            'ceremony_venue'      => $request->ceremony_venue,
                            'ceremony_remark'     => $request->ceremony_remark,
                            'service_booking_for' => $bookingFor,
                            'updated_by'          => Auth::user()->id,
                        ]);
                }
            }

            // Don’t delete existing rows now
            $createdOrUpdated = [];

            // 1. Get all serviceIds from DB for this event
            $existingServiceIds = EventServiceQty::where('tblevent_id', $event->id)
                ->where('event_id', $request->event_id)
                ->where('customer_id', $request->customer_id)
                ->pluck('service_id')
                ->unique()
                ->toArray();

            // 2. Services selected in form
            $selectedServiceIds = $request->service_booking_for ?? [];

            // 3. Find removed (unchecked) services
            $removedServiceIds = array_diff($existingServiceIds, $selectedServiceIds);

            // 4. Delete removed services from EventServiceQty and ServiceBookingFor
            if (!empty($removedServiceIds)) {
                EventServiceQty::where('tblevent_id', $event->id)
                    ->where('event_id', $request->event_id)
                    ->where('customer_id', $request->customer_id)
                    ->whereIn('service_id', $removedServiceIds)
                    ->delete();


                // Map service_id → service_name
                $removedServiceNames = Service::whereIn('id', $removedServiceIds)
                    ->pluck('name') // adjust column name
                    ->toArray();


                // Delete by booking_for_name
                ServiceBookingFor::where('tblevent_id', $event->id)
                    ->where('event_id', $request->event_id)
                    ->where('customer_id', $request->customer_id)
                    ->whereIn('booking_for_name', $removedServiceNames)
                    ->delete();
            }




            if ($request->has('qty') && is_array($request->qty)) {
                foreach ($request->qty as $serviceId => $qty) {
                    foreach ($ceremonyNames as $ceremonyName) {
                        $existingQty = EventServiceQty::where([
                            'tblevent_id' => $event->id,
                            'event_id' => $request->event_id,
                            'customer_id' => $request->customer_id,
                            'ceremony_id' => $ceremonyName,
                            'service_id' => $serviceId
                        ])->first();

                        if ($existingQty) {
                            $existingQty->update([
                                'qty' => $qty,
                                'updated_by' => Auth::user()->id,
                            ]);
                        } else {
                            EventServiceQty::create([
                                'company_id'     => $request->company_id,
                                'tblevent_id'    => $event->id,
                                'customer_id'    => $request->customer_id,
                                'event_id'       => $request->event_id,
                                'ceremony_id'    => $ceremonyName,
                                'service_id'     => $serviceId,
                                'qty'            => $qty,
                                'created_by'     => Auth::user()->id,
                            ]);
                        }
                    }
                }
            }


            if ($request->has('service_booking_for')) {
                foreach ($request->service_booking_for as $serviceId) {
                    $crewIds = $request->input("crew_id.$serviceId", []);
                    $cameras = $request->input("camera.$serviceId", []);
                    $bookingName = $request->input("booking_for_name.$serviceId", null);

                    // Get the quantity for this service to determine how many crew positions we need
                    $serviceQty = $request->input("qty.$serviceId", 0);

                    foreach ($ceremonyNames as $ceremonyName) {
                        // First, get all existing bookings for this service and ceremony
                        $existingBookings = ServiceBookingFor::where([
                            ['tblevent_id', '=', $event->id],
                            ['event_id', '=', $request->event_id],
                            ['customer_id', '=', $request->customer_id],
                            ['ceremony_no', '=', $ceremonyName],
                            ['booking_for_name', '=', $bookingName],
                        ])->get();

                        // Delete excess bookings if quantity decreased
                        if ($existingBookings->count() > $serviceQty) {
                            $excessBookings = $existingBookings->slice($serviceQty);
                            foreach ($excessBookings as $excessBooking) {
                                $excessBooking->delete();
                            }
                        }

                        // Update or create bookings based on the quantity
                        for ($i = 0; $i < $serviceQty; $i++) {
                            $existingBooking = $existingBookings->get($i);

                            $crewId = isset($crewIds[$i]) ? $crewIds[$i] : null;
                            $camera = isset($cameras[$i]) ? $cameras[$i] : null;

                            if ($existingBooking) {
                                // Update existing booking
                                $existingBooking->update([
                                    'camera' => $camera,
                                    'crew_id' => $crewId,
                                    'updated_by' => Auth::user()->id,
                                ]);
                                $createdOrUpdated[] = $existingBooking;
                            } else {
                                // Create new booking
                                $booking = ServiceBookingFor::create([
                                    'company_id' => $request->company_id,
                                    'tblevent_id' => $event->id,
                                    'event_id' => $request->event_id,
                                    'customer_id' => $request->customer_id,
                                    'ceremony_no' => $ceremonyName,
                                    'booking_for_name' => $bookingName,
                                    'camera' => $camera,
                                    'crew_id' => $crewId,
                                    'created_by' => Auth::user()->id,
                                    'updated_by' => Auth::user()->id,
                                ]);
                                $createdOrUpdated[] = $booking;
                            }
                        }
                    }
                }
            }
        }
        return response()->json(['message' => 'Event updated successfully'], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    //   public function update(Request $request, $id)
    //  {

    //     $event = EventTable::find($id);
    //     if (!$event) {
    //         return response()->json(['message' => 'Event not found'], 404);
    //     }
    //     $bookingFor = is_array($request->service_booking_for)
    //         ? implode(",", $request->service_booking_for)
    //         : '';


    //     $ceremonyNames = is_array($request->ceremony_name)
    //         ? $request->ceremony_name
    //         : explode(',', $request->ceremony_name);


    //     $request->merge(['updated_by' => Auth::user()->id]);
    //     if ($request->bill_amount) {
    //         $event->update($request->all());
    //     } else {
    //         EventCeremonyDetail::where('tblevent_id', $id)
    //             ->where('event_id', $request->event_id)
    //             ->whereIn('ceremony_name', $ceremonyNames)
    //             ->update([
    //                 'event_id' => $request->event_id,
    //                 'tblevent_id' => $event->id,
    //                 'company_id' => $request->company_id,
    //                 'customer_id' => $request->customer_id,
    //                 'ceremony_no' => $request->ceremony_no,
    //                 // 'ceremony_name' => $ceremonyName,
    //                 'ceremony_start_date' => $request->ceremony_start_date,
    //                 'ceremony_end_date' => $request->ceremony_end_date,
    //                 'ceremony_start_time' => $request->ceremony_start_time,
    //                 'ceremony_end_time' => $request->ceremony_end_time,
    //                 'ceremony_location' => $request->ceremony_location,
    //                 'ceremony_venue' => $request->ceremony_venue,
    //                 'ceremony_remark' => $request->ceremony_remark,
    //                 'service_booking_for' => $bookingFor,
    //                 'updated_by' => Auth::user()->id,
    //             ]);

    //         // Don’t delete existing rows now
    //         $createdOrUpdated = [];

    //         if ($request->has('qty') && is_array($request->qty)) {
    //             foreach ($request->qty as $serviceId => $qty) {
    //                 foreach ($ceremonyNames as $ceremonyName) {
    //                     $existingQty = EventServiceQty::where([
    //                         'tblevent_id' => $event->id,
    //                         'event_id' => $request->event_id,
    //                         'customer_id' => $request->customer_id,
    //                         'ceremony_id' => $ceremonyName,
    //                         'service_id' => $serviceId
    //                     ])->first();

    //                     if ($existingQty) {
    //                         $existingQty->update([
    //                             'qty' => $qty,
    //                             'updated_by' => Auth::user()->id,
    //                         ]);
    //                     } else {
    //                         EventServiceQty::create([
    //                             'company_id'     => $request->company_id,
    //                             'tblevent_id'    => $event->id,
    //                             'customer_id'    => $request->customer_id,
    //                             'event_id'       => $request->event_id,
    //                             'ceremony_id'    => $ceremonyName,
    //                             'service_id'     => $serviceId,
    //                             'qty'            => $qty,
    //                             'created_by'     => Auth::user()->id,
    //                         ]);
    //                     }
    //                 }
    //             }
    //         }



    //         // if ($request->has('service_booking_for')) {
    //         //     foreach ($request->service_booking_for as $serviceId) {
    //         //         $crewIds = $request->input("crew_id.$serviceId", []);
    //         //         $cameras = $request->input("camera.$serviceId", []);
    //         //         $bookingName = $request->input("booking_for_name.$serviceId", null);

    //         //         foreach ($ceremonyNames as $ceremonyName) {
    //         //             for ($i = 0; $i < count($crewIds); $i++) {

    //         //                 $existingBooking = ServiceBookingFor::where([
    //         //                     ['tblevent_id', '=', $event->id],
    //         //                     ['event_id', '=', $request->event_id],
    //         //                     ['customer_id', '=', $request->customer_id],
    //         //                     ['ceremony_no', '=', $ceremonyName],
    //         //                     ['booking_for_name', '=', $bookingName],
    //         //                     // ['crew_id', '=', $crewIds[$i] ?? null],
    //         //                 ])->first();

    //         //                 if ($existingBooking) {

    //         //                     $existingBooking->update([
    //         //                         'camera' => $cameras[$i] ?? $existingBooking->camera,
    //         //                         'crew_id' => $crewIds[$i] ?? $existingBooking->crew_id,
    //         //                     ]);
    //         //                     $createdOrUpdated[] = $existingBooking;
    //         //                 } else {

    //         //                     $booking = ServiceBookingFor::create([
    //         //                         'company_id' => $request->company_id,
    //         //                         'tblevent_id' => $event->id,
    //         //                         'event_id' => $request->event_id,
    //         //                         'customer_id' => $request->customer_id,
    //         //                         'ceremony_no' => $ceremonyName,
    //         //                         'booking_for_name' => $bookingName,
    //         //                         'camera' => $cameras[$i] ?? null,
    //         //                         'crew_id' => $crewIds[$i] ?? null,
    //         //                         'updated_by' => Auth::user()->id,
    //         //                     ]);
    //         //                     $createdOrUpdated[] = $booking;
    //         //                 }
    //         //             }
    //         //         }
    //         //     }
    //         // }

    //         if ($request->has('service_booking_for')) {
    //             foreach ($request->service_booking_for as $serviceId) {
    //                 $crewIds = $request->input("crew_id.$serviceId", []);
    //                 $cameras = $request->input("camera.$serviceId", []);
    //                 $bookingName = $request->input("booking_for_name.$serviceId", null);

    //                 // Get the quantity for this service to determine how many crew positions we need
    //                 $serviceQty = $request->input("qty.$serviceId", 0);

    //                 foreach ($ceremonyNames as $ceremonyName) {
    //                     // First, get all existing bookings for this service and ceremony
    //                     $existingBookings = ServiceBookingFor::where([
    //                         ['tblevent_id', '=', $event->id],
    //                         ['event_id', '=', $request->event_id],
    //                         ['customer_id', '=', $request->customer_id],
    //                         ['ceremony_no', '=', $ceremonyName],
    //                         ['booking_for_name', '=', $bookingName],
    //                     ])->get();

    //                     // Delete excess bookings if quantity decreased
    //                     if ($existingBookings->count() > $serviceQty) {
    //                         $excessBookings = $existingBookings->slice($serviceQty);
    //                         foreach ($excessBookings as $excessBooking) {
    //                             $excessBooking->delete();
    //                         }
    //                     }

    //                     // Update or create bookings based on the quantity
    //                     for ($i = 0; $i < $serviceQty; $i++) {
    //                         $existingBooking = $existingBookings->get($i);

    //                         $crewId = isset($crewIds[$i]) ? $crewIds[$i] : null;
    //                         $camera = isset($cameras[$i]) ? $cameras[$i] : null;

    //                         if ($existingBooking) {
    //                             // Update existing booking
    //                             $existingBooking->update([
    //                                 'camera' => $camera,
    //                                 'crew_id' => $crewId,
    //                                 'updated_by' => Auth::user()->id,
    //                             ]);
    //                             $createdOrUpdated[] = $existingBooking;
    //                         } else {
    //                             // Create new booking
    //                             $booking = ServiceBookingFor::create([
    //                                 'company_id' => $request->company_id,
    //                                 'tblevent_id' => $event->id,
    //                                 'event_id' => $request->event_id,
    //                                 'customer_id' => $request->customer_id,
    //                                 'ceremony_no' => $ceremonyName,
    //                                 'booking_for_name' => $bookingName,
    //                                 'camera' => $camera,
    //                                 'crew_id' => $crewId,
    //                                 'created_by' => Auth::user()->id,
    //                                 'updated_by' => Auth::user()->id,
    //                             ]);
    //                             $createdOrUpdated[] = $booking;
    //                         }
    //                     }
    //                 }
    //             }
    //         }
    //     }
    //     return response()->json(['message' => 'Event updated successfully'], 200);
    // }




    /**
     * Remove the specified resource from storage.
     */


    // public function deleteCeremony(Request $request, $id, $ceremony_name)
    // {
    //     try {
    //         $event = EventTable::find($id);
    //         if (!$event) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Event not found'
    //             ], 404);
    //         }

    //         $ceremonyRecord = EventCeremonyDetail::where('tblevent_id', $id)
    //             ->where('ceremony_name', $ceremony_name)
    //             ->first();

    //         $ceremonyNo = $ceremonyRecord->ceremony_no;


    //         // Check if ceremony exists
    //         $ceremonyExists = EventCeremonyDetail::where('tblevent_id', $id)
    //             ->where('ceremony_name', $ceremony_name)
    //             ->exists();

    //         if (!$ceremonyExists) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Ceremony not found'
    //             ], 404);
    //         }

    //         // Get authenticated user ID from JWT
    //         $userId = Auth::id() ?? $request->user()->id ?? null;

    //         if (!$userId) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Authentication required'
    //             ], 401);
    //         }

    //         // =======================
    //         // Copy records to log tables
    //         // =======================

    //         // 1. Event Ceremony Detail
    //         $ceremonyRecords = EventCeremonyDetail::where('tblevent_id', $id)
    //             ->where('ceremony_name', $ceremony_name)
    //             ->get();

    //         foreach ($ceremonyRecords as $record) {
    //             EventCeremonyDetailLog::create(array_merge(
    //                 $record->toArray(),
    //                 [
    //                     'deleted_by' => $userId,
    //                     'deleted_at' => now()
    //                 ]
    //             ));
    //         }

    //         // 2. Event Service Qty
    //         $serviceQtyRecords = EventServiceQty::where('tblevent_id', $id)
    //             ->where('ceremony_id', $ceremony_name)
    //             ->get();

    //         foreach ($serviceQtyRecords as $record) {
    //             EventServiceQtyLog::create(array_merge(
    //                 $record->toArray(),
    //                 [
    //                     'deleted_by' => $userId,
    //                     'deleted_at' => now()
    //                 ]
    //             ));
    //         }

    //         // 3. Service Booking For
    //         $bookingRecords = ServiceBookingFor::where('tblevent_id', $id)
    //             ->where('ceremony_no', $ceremony_name)
    //             ->get();

    //         foreach ($bookingRecords as $record) {
    //             ServiceBookingForLog::create(array_merge(
    //                 $record->toArray(),
    //                 [
    //                     'deleted_by' => $userId,
    //                     'deleted_at' => now()
    //                 ]
    //             ));
    //         }

    //         // =======================
    //         // Delete from original tables
    //         // =======================
    //         EventCeremonyDetail::where('tblevent_id', $id)
    //             ->where('ceremony_name', $ceremony_name)
    //             ->forceDelete();

    //         EventServiceQty::where('tblevent_id', $id)
    //             ->where('ceremony_id', $ceremony_name)
    //             ->forceDelete();

    //         ServiceBookingFor::where('tblevent_id', $id)
    //             ->where('ceremony_no', $ceremony_name)
    //             ->forceDelete();

    //         // =======================
    //         // Check if there are any remaining ceremonies
    //         // =======================


    //         return response()->json([
    //             'success' => true,
    //             'message' => "Ceremony '{$ceremonyNo}' deleted successfully."
    //         ], 200);
    //     } catch (\Exception $e) {
    //         Log::error('Delete ceremony error in API', [
    //             'id' => $id,
    //             'ceremony_name' => $ceremony_name,
    //             'error' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString()
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to delete ceremony: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function deleteCeremony(Request $request, $id, $ceremony_name)
    {
        try {
            $event = EventTable::find($id);
            if (!$event) {
                return response()->json(['success' => false, 'message' => 'Event not found'], 404);
            }
            $ceremonyRecord = EventCeremonyDetail::where('tblevent_id', $id)
                ->where('ceremony_name', $ceremony_name)
                ->first();
            // Check if ceremony exists BEFORE accessing property
            if (!$ceremonyRecord) {
                return response()->json(['success' => false, 'message' => 'Ceremony not found'], 404);
            }
            $ceremonyNo = $ceremonyRecord->ceremony_no;
            $userId = Auth::id() ?? $request->user()->id ?? null;
            if (!$userId) {
                return response()->json(['success' => false, 'message' => 'Authentication required'], 401);
            }
            // =======================
            // Copy records to log tables
            // =======================
            // 1. Event Ceremony Detail
            EventCeremonyDetailLog::create(array_merge(
                $ceremonyRecord->toArray(),
                ['deleted_by' => $userId, 'deleted_at' => now()]
            ));
            // 2. Event Service Qty
            $serviceQtyRecords = EventServiceQty::where('tblevent_id', $id)
                ->where('ceremony_id', $ceremony_name)
                ->get();
            foreach ($serviceQtyRecords as $record) {
                EventServiceQtyLog::create(array_merge(
                    $record->toArray(),
                    ['deleted_by' => $userId, 'deleted_at' => now()]
                ));
            }
            // 3. Service Booking For
            $bookingRecords = ServiceBookingFor::where('tblevent_id', $id)
                ->where('ceremony_no', $ceremony_name)
                ->get();
            foreach ($bookingRecords as $record) {
                ServiceBookingForLog::create(array_merge(
                    $record->toArray(),
                    ['deleted_by' => $userId, 'deleted_at' => now()]
                ));
            }
            // =======================
            // Delete from original tables
            // =======================
            EventCeremonyDetail::where('tblevent_id', $id)
                ->where('ceremony_name', $ceremony_name)
                ->forceDelete();
            EventServiceQty::where('tblevent_id', $id)
                ->where('ceremony_id', $ceremony_name)
                ->forceDelete();
            ServiceBookingFor::where('tblevent_id', $id)
                ->where('ceremony_no', $ceremony_name)
                ->forceDelete();
            return response()->json([
                'success' => true,
                'message' => "Ceremony '{$ceremonyNo}' deleted successfully."
            ], 200);
        } catch (\Exception $e) {
            Log::error('Delete ceremony error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    // public function getEventDetailsByEventID($id)
    // {

    //     $event = EventTable::with(['customer', 'eventName', 'albumName', 'mediaPrintName', 'coverTypeName', 'photoPrintSizeName'])
    //         ->where('id', $id)
    //         ->where('status', 1)
    //         ->first();
    //     if (!$event) {
    //         return response()->json(['message' => 'Event not found'], 404);
    //     }

    //     $ceremony = EventTable::with('getCeremonyData')
    //         ->where('id', $id)
    //         ->where('status', 1)
    //         ->get();

    //     return response()->json(['EventData' => $event, 'CeremonyData' => $ceremony], 200);
    // }


    public function getCeremonyDetailsByEventID(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        // Fetch event details along with related ceremonies and service bookings
        $eventDetails = EventTable::join('tbl_event_ceremony_details', 'tbl_events.id', '=', 'tbl_event_ceremony_details.event_id')
            ->leftJoin('tbl_service_booking_for', function ($join) {
                $join->on('tbl_event_ceremony_details.ceremony_id', '=', 'tbl_service_booking_for.ceremony_no')
                    ->on('tbl_events.id', '=', 'tbl_service_booking_for.event_id');
            })
            ->leftJoin('master_crews', 'tbl_service_booking_for.crew_id', '=', 'master_crews.id')
            ->where('tbl_events.id', $id)
            ->where('tbl_events.company_id', $company_id)
            ->select(
                'tbl_events.*',
                'tbl_event_ceremony_details.*',
                'tbl_service_booking_for.camera',
                'master_crews.crew_name',
                'tbl_service_booking_for.booking_for_name'
            )
            ->get();

        if (!$eventDetails) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        return response()->json(['CeremonyData' => $eventDetails], 200);
    }

    public function getEventDetails($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json(['success' => false, 'message' => 'Event not found'], 404);
        }

        return response()->json([
            'success' => true,
            'event' => [
                'name' => $event->name,

            ]
        ]);
    }


    public function quotationReport(Request $request)
    {
        $company_id = $request->header('X-Company-ID');

        $latestIds = Quotation::select(DB::raw('MAX(id) as id'))
            ->groupBy('q_id')
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC');

        $quotations = Quotation::whereIn('id', $latestIds)
            ->with('event')
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($quotations, 200);
    }




    public function bookingReceiptReport(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $events = EventTable::with('customer', 'eventName', 'getCeremonyData.ceremony')
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($events, 200);
    }



    public function checkCrewAvailability(Request $request)
    {
        $crewId = $request->crew_id;
        $date = $request->date;
        $company_id = $request->header('X-Company-ID');


        $existingAssignment = ServiceBookingFor::where('crew_id', $crewId)->where('company_id', $company_id)
            ->whereHas('ceremonyDetail', function ($query) use ($date) {
                $query->whereDate('ceremony_start_date', $date);
            })
            ->first();

        if ($existingAssignment) {
            return response()->json([
                'available' => false,
                'ceremony_no' => $existingAssignment->ceremonyDetail->ceremony_no ?? 'N/A',
                'ceremony_name' => $existingAssignment->ceremonyDetail->ceremony_name ?? 'N/A'
            ]);
        }

        return response()->json(['available' => true]);
    }


    public function showByEventAndCeremony($eventId, $ceremonyId = null)
    {
        $ceremonyDetail = EventCeremonyDetail::with([
            'ceremony',
            'services.crew',
            'services.cameraType'
        ])
            ->where('tblevent_id', $eventId)
            ->when($ceremonyId, function ($query) use ($ceremonyId) {
                $query->where('ceremony_name', $ceremonyId);
            })
            ->where('status', 1)
            ->first();

        if (!$ceremonyDetail) {
            return response()->json(['message' => 'Event or Ceremony not found'], 404);
        }

        $event = Event::find($ceremonyDetail->event_id);

        if (!$event) {
            return response()->json(['success' => false, 'message' => 'Event not found'], 404);
        }


        $qtyMap = [];


        $filteredServices = collect($ceremonyDetail->services)
            ->where('tblevent_id', $ceremonyDetail->tblevent_id)
            ->values();

        $ceremonyDetail->setRelation('services', $filteredServices);


        return response()->json([
            'success' => true,
            'event' => [
                'id' => $event->id,
                'name' => $event->name,
            ],
            'ceremony_detail' => $ceremonyDetail,
            'service_qty' => $qtyMap,
            'qtys' => $qtyMap,
        ]);
    }


    public function getNonDeletedEventCeremony(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        return response()->json(EventTable::where('status', '!=', 2)->where('company_id', $company_id)->get(), 200);
    }




    public function bookingReceiptReportForInvoice(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $event = EventTable::with('customer', 'eventName', 'company.getCompanyBusinessAddress')
            ->where('id', $id)
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->first();

        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        return response()->json($event);
    }

    public function  getLastInsertedEventId(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $lastEvent = EventTable::where('company_id', $company_id)
            ->orderByDesc('id')
            ->select('event_id')
            ->first();
        if (!$lastEvent) {
            return response()->json(['message' => 'No Event found'], 404);
        }

        return response()->json(['last_inserted_event_id' => $lastEvent->event_id], 200);
    }


    public function getEventCeremonyDetails(Request $request, $tblEventId, $crewId)
    {
        $company_id = $request->header('X-Company-ID');
        $crew_id = $crewId;

        if (!$crew_id) {
            return response()->json([
                'success' => false,
                'message' => 'Crew ID is required'
            ], 400);
        }

        $tblEvent = EventTable::where('company_id', $company_id)
            ->where('id', $tblEventId)
            ->first();

        if (!$tblEvent) {
            return response()->json([
                'success' => false,
                'message' => 'TblEvent not found'
            ], 404);
        }

        // Get service bookings with crew_id and event_id
        $eventData = ServiceBookingFor::where('tblevent_id', $tblEvent->id)
            ->where('company_id', $company_id)
            ->where('crew_id', $crew_id)
            ->get();

        // Get UNIQUE ceremony numbers from service bookings
        $ceremonyNumbers = $eventData->pluck('ceremony_no')->unique()->filter()->values();

        $ceremonyData = [];
        $ceremonyNames = [];

        if ($ceremonyNumbers->isNotEmpty()) {
            // Get ceremony data
            $ceremonyData = EventCeremonyDetail::where('tblevent_id', $tblEventId)
                ->where('company_id', $company_id)
                ->whereIn('ceremony_name', $ceremonyNumbers)
                ->get()
                ->groupBy('ceremony_name');

            // Get ceremony names from Ceremony model
            $ceremonyNames = Ceremony::whereIn('id', $ceremonyNumbers->toArray())
                ->pluck('name', 'id')
                ->toArray();
        }

        if ($eventData->isNotEmpty()) {
            return response()->json([
                'success' => true,
                'ceremony_numbers' => $ceremonyNumbers,
                'ceremony_names' => $ceremonyNames,
                'ceremony_data' => $ceremonyData,
                'event' => $eventData->map(function ($service) use ($ceremonyData, $company_id, $crew_id, $ceremonyNames) {

                    $ceremonyDetails = $ceremonyData->get($service->ceremony_no, collect());

                    // ✅ Get crew-specific bookings
                    $serviceBookings = ServiceBookingFor::where('tblevent_id', $service->tblevent_id)
                        ->where('company_id', $company_id)
                        ->where('crew_id', $crew_id)
                        ->where('ceremony_no', $service->ceremony_no)
                        ->get()
                        ->unique('booking_for_name');

                    // ✅ Prepare services from master_services
                    $servicesData = $serviceBookings->map(function ($item) {

                        $service = DB::table('master_services')
                            ->where('name', $item->booking_for_name)
                            ->first();

                        return [
                            'id' => $service->id ?? null,   // ✅ IMPORTANT
                            'service_name' => $item->booking_for_name,
                            'charges' => $service->charges ?? 0
                        ];
                    })->filter(function ($item) {
                        return !empty($item['id']); // remove null
                    })->values()->toArray();

                    return [
                        'service_booking' => [
                            'ceremony_no' => $service->ceremony_no,
                            'tblevent_id' => $service->tblevent_id
                        ],
                        'ceremonyDetails' => $ceremonyDetails,
                        'ceremony_name' => $ceremonyNames[$service->ceremony_no] ?? 'Ceremony ' . $service->ceremony_no,
                        'services_data' => $servicesData
                    ];
                })
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No services found for this event and crew'
            ]);
        }
    }
}
