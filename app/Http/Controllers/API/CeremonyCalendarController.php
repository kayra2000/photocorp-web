<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventCeremonyDetail;
use Illuminate\Support\Facades\DB;


class CeremonyCalendarController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    public function index(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $classNames = [
            'event-primary',
            'event-secondary',
            'event-success',
            'event-info',
            'event-warning',
            'event-danger',
            'event-light',
            'event-dark'
        ];

        $ceremonies = EventCeremonyDetail::with([
            'ceremony',
            'event',
            'customer'
        ])
            ->select([
                'ceremony_id',
                'ceremony_name',
                'event_id',
                'customer_id',
                'tblevent_id',
                'ceremony_start_date',
                'ceremony_start_time',
                'ceremony_end_time',
                'ceremony_end_date',
                'ceremony_venue',
                'ceremony_location',
                'service_booking_for'
            ])
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->whereNull('deleted_at')
            ->get()
            ->map(function ($ceremony) use ($classNames) {
                $startDate = $ceremony->ceremony_start_date ?? null;
                $startTime = $ceremony->ceremony_start_time ?? null;
                $endTime   = $ceremony->ceremony_end_time ?? null;
                $endDate   = $ceremony->ceremony_end_date ?? null;

                $start = $startDate;
                $end = $endDate;

                // Handle start datetime
                if ($startDate && $startTime) {
                    $start = date('Y-m-d\TH:i:s', strtotime("$startDate $startTime"));
                } else if ($startDate) {
                    $start = $startDate . 'T00:00:00';
                }

                // ✅ FIX: Add 1 day to end date for FullCalendar (exclusive end behavior)
                if ($endDate && $endTime) {
                    $end = date('Y-m-d\TH:i:s', strtotime("$endDate $endTime"));
                } else if ($endDate) {
                    // For multi-day events without time, add 1 day to make end date inclusive
                    $end = date('Y-m-d', strtotime("$endDate +1 day")) . 'T00:00:00';
                }


                // ✅ Fetch services + crew based on tblevent_id
                $services = DB::table('tbl_service_booking_for as s')
                    ->leftJoin('master_crews as c', 's.crew_id', '=', 'c.id')
                    ->where('s.tblevent_id', $ceremony->tblevent_id)
                    ->where('s.ceremony_no', $ceremony->ceremony_name)
                    ->whereNull('s.deleted_at')
                    ->select('s.booking_for_name', 'c.crew_name')
                    ->get();


                // Step 2: Get qty from event_service_qties (with service_id → service_name)
                $serviceIds = array_filter(explode(',', $ceremony->service_booking_for ?? ''));

                // Step 2: Get qty from event_service_qties (with service_id → service_name)
                $qtyData = DB::table('event_service_qties as q')
                    ->leftJoin('master_services as ms', 'ms.id', '=', 'q.service_id')
                    ->where('q.tblevent_id', $ceremony->tblevent_id)
                    ->where('q.ceremony_id', $ceremony->ceremony_name)
                    ->whereNull('q.deleted_at')
                    ->whereIn('q.service_id', $serviceIds)
                    ->pluck('q.qty', 'ms.name');


                // Step 3: Merge qty into service list
                $serviceCrewRows = $services->groupBy('booking_for_name')->map(function ($rows, $serviceName) use ($qtyData) {
                    $crewList = $rows->pluck('crew_name')
                        ->filter()
                        ->unique()
                        ->values();

                    $qty = $qtyData[$serviceName] ?? '';

                    return [
                        'service' => $serviceName . ($qty !== '' ? " ($qty)" : ""),
                        'crews'   => $crewList->implode(', ')
                    ];
                })->values();

                return [
                    'tblevent_id'  => $ceremony->tblevent_id,
                    'customerName' => $ceremony->customer->customer_name ?? null,
                    'customerMobile' => $ceremony->customer->mobile_no ?? null,
                    'eventName'    => $ceremony->event->name ?? null,
                    'title'        => $ceremony->ceremony->name ?? 'Untitled Ceremony',
                    'start'        => $start,
                    'end'          => $end,
                    'starttime'    => $startTime,
                    'endtime'      => $endTime,
                    'venue'        => $ceremony->ceremony_venue,
                    'location'     => $ceremony->ceremony_location,
                    'services'     => $serviceCrewRows,
                    'allDay'       => (!$startTime && !$endTime),
                    'className'    => $classNames[array_rand($classNames)],
                ];
            });

        return response()->json($ceremonies);
    }
}
