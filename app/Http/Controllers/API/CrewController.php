<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Crew;
use App\Models\PostProduction;
use App\Models\CrewAccount;
use Illuminate\Support\Facades\Http;
use App\Helpers\PrefixHelper;
use App\Helpers\MasterHelper;
use Illuminate\Support\Facades\DB;


// class CrewController extends Controller
class CrewController extends BaseApiController
{

    public function __construct()
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }

    /**
     * Display a listing of the resource.
     */

    public function index(Request $request, $id = null)
    {

        $this->initToken($request);
        $company_id = session('company_id');
        $crewData = MasterHelper::getCrews($company_id);
        $baseUrl = rtrim($this->apiBaseUrl, '/api');

        $lastCrewResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)
            ->get($this->apiBaseUrl . '/crewsData/last-inserted-id');

        $prefix_details = PrefixHelper::getprefix($company_id);


        if ($lastCrewResponse->status() === 404) {
            $max_crew_id = ($prefix_details->crew_prefix ?? '') . ($prefix_details->crew_start_value ?? '');
        } else {
            $numericPart = (int) filter_var($lastCrewResponse ?? '', FILTER_SANITIZE_NUMBER_INT);
            $max_crew_id = ($prefix_details->crew_prefix ?? '') . ($numericPart + 1);
        }


        $crewSkills = $crewData['crew_skills'] ?? [];
        $breadcrumbCrewTitle = 'Crew-Editor';

        if ($id) {

            $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/crews/{$id}");

            if ($response->successful()) {
                $data = $response->json();
                $crew = $data ?? null;


                return view('api.crew.index', compact('crew', 'baseUrl', 'crewSkills', 'breadcrumbCrewTitle', 'max_crew_id', 'company_id'));
            } else {

                return redirect()->route('api.crew.index')->withErrors('Crew not found or API error.');
            }
        }

        return view('api.crew.index', compact('breadcrumbCrewTitle', 'crewSkills', 'max_crew_id', 'baseUrl', 'company_id'));
    }



    public function show(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $data = MasterHelper::getCrews($company_id);
        $crews = $data['crews'] ?? [];
        $crewSkills = $data['crew_skills'] ?? [];
        $baseUrl = rtrim($this->apiBaseUrl, '/api');

        return view('api.crew.show', compact('crews', 'baseUrl', 'crewSkills'));
    }



    public function crewAccount(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $data = MasterHelper::getCrews($company_id);
        $crews = $data['crews'];
        $crewSkills = $data['crew_skills'];

        $baseUrl = rtrim($this->apiBaseUrl, '/api');
        return view('api.crew.crewAccountList', compact('crews', 'baseUrl', 'crewSkills'));
    }





    public function crewAccountCreate(Request $request, $id = null)
    {
        $this->initToken($request);
        $breadcrumbTitle = 'Crew Account';
        $crewAccount = $this->getCrewsById($id);
        $crewAccountEventId = $this->crewAccountEventId($id);
        // dd($crewAccountEventId);
        return view('api.crew.crewAccountCreateById', compact('crewAccount', 'crewAccountEventId', 'breadcrumbTitle'));
    }

    public function crewAccountEventId($id)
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
            return [];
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

        return $result;
    }


    public function crewAccountList(Request $request, $id = null)
    {
        $this->initToken($request);
        $crewAccount = $this->getCrewsById($id);
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/crews-account-list/{$id}");
        $crewAccountList = $response->json() ?? [];
        // dd($crewAccountList);
        return view('api.crew.crewAccountListById', compact('crewAccountList', 'crewAccount'));
    }



    public function crewAccountDetails(Request $request, $id = null)
    {
        $this->initToken($request);
        $crewAccount = $this->getCrewsById($id);
        $crewAccountDetails  = $this->ceremony_details_show($id);
        // dd($crewAccountDetails);
        return view('api.crew.crewAccountDetailsById', compact('crewAccountDetails', 'crewAccount'));
    }



    public function crewAccountBookingReport(Request $request, $id = null)
    {
        $this->initToken($request);
        $crewAccount = $this->getCrewsById($id);
        $crewAccountBookingReport  = $this->ceremony_details_show($id);
        $ratings = collect($crewAccountBookingReport)->pluck('rating')->filter()->all();
        $avgRating =  count($ratings) > 0
            ? round(array_sum($ratings) / count($ratings), 1)
            : null;
        return view('api.crew.crewAccountBookingReport', compact('crewAccount', 'crewAccountBookingReport', 'avgRating'));
    }



    public function crewAccountBookingReportByCrew(Request $request, $id = null)
    {
        $this->initToken($request);
        $crewAccount = $this->getCrewsById($id);
        $crewAccountBookingReportByCrew  = $this->ceremony_details_show($id);

        if (!is_array($crewAccountBookingReportByCrew)) {
            $crewAccountBookingReportByCrew = [];
        }
        return view('api.crew.crewAccountBookingReportByCrew', compact('crewAccount', 'crewAccountBookingReportByCrew'));
    }



    public function crewAccountPaymentReport(Request $request, $id = null)
    {
        $this->initToken($request);
        $crewAccount = $this->getCrewsById($id);
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/crews-account-list/{$id}");
        $crewAccountPaymentReport = $response->json() ?? [];

        return view('api.crew.crewAccountPaymentReport', compact('crewAccount', 'crewAccountPaymentReport'));
    }


    public function crewAccountEditorDetailsById(Request $request, $id = null)
    {
        $this->initToken($request);
        $crewAccount = $this->getCrewsById($id);
        $postProduction = $this->showEditorbyId($id);
        return view('api.crew.crewAccountEditorDetailsById', compact('crewAccount', 'postProduction'));
    }


    public function crewAccountEditorDetailsByIdForCrewDashboard(Request $request, $id = null)
    {
        $this->initToken($request);
        $crewAccount = $this->getCrewsById($id);
        $postProduction = $this->showEditorbyId($id);
        return view('api.crew.crewEditorAccountDetailsByIdForCrewDashboard', compact('crewAccount', 'postProduction'));
    }


    public function crewAccountEdit(Request $request, $editId)
    {
        $this->initToken($request);
        $breadcrumbTitle = 'Crew Account';

        // $response2 = Http::withToken($this->jwtToken)->withHeaders($this->headers)
        //     ->get($this->apiBaseUrl . "/crews-account-edit/{$editId}");
        // $crewAccountData = $response2->json();

        $crewAccountData = $this->crew_edit($editId);

        $crew_id = $crewAccountData['crew_list']['id'] ?? null;
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)
            ->get($this->apiBaseUrl . "/crews/{$crew_id}");
        $crewAccount = $response->json();
        // dd($crewAccountData);
        return view('api.crew.crewAccountCreateById', compact('crewAccountData', 'crewAccount', 'breadcrumbTitle'));
    }

    public function getCrewsById($id)
    {
        $company_id = session('company_id');
        $crew =  Crew::where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();
        if (!$crew) {
            return null;
        }

        return $crew;
    }

    public function crew_edit($id = null)
    {
        $company_id = session('company_id');

        $crewEditData = CrewAccount::where('id', $id)
            ->where('company_id', $company_id)
            ->first();

        if (!$crewEditData) {
            return null;
        }

        // Fetch additional names for edit view
        $eventDetails = DB::table('tbl_events')
            ->leftJoin('master_events', 'tbl_events.event_name', '=', 'master_events.id')
            ->where('tbl_events.id', $crewEditData->event_id)
            ->select('master_events.name as event_name_text')
            ->first();
        $crewEditData->event_name_text = $eventDetails ? $eventDetails->event_name_text : '';

        $ceremonyDetails = DB::table('master_ceremonies')
            ->where('id', $crewEditData->ceremony_id)
            ->first();
        $crewEditData->ceremony_name_text = $ceremonyDetails ? $ceremonyDetails->name : '';

        $serviceDetails = DB::table('master_services')
            ->where('id', $crewEditData->service_id)
            ->first();
        $crewEditData->service_name_text = $serviceDetails ? $serviceDetails->name : '';

        $crew_id = $crewEditData->crew_id;

        $crew = Crew::where('id', $crew_id)
            ->where('company_id', $company_id)
            ->first();

        // Only fetch the event associated with this edit record
        $eventData = DB::table('tbl_events')
            ->leftJoin('master_customers', 'tbl_events.customer_id', '=', 'master_customers.id')
            ->leftJoin('master_events', 'tbl_events.event_name', '=', 'master_events.id')
            ->where('tbl_events.id', $crewEditData->event_id)
            ->select(
                'tbl_events.id as booking_event_id',
                'tbl_events.event_id as event_event_id',
                'master_customers.customer_name',
                'master_events.name',
                'tbl_events.event_name as event_id',
                'tbl_events.id'
            )
            ->get();

        $result = [];
        $seenEventNames = [];

        foreach ($eventData as $row) {
            if (in_array($row->event_id, $seenEventNames)) {
                continue; // skip duplicate event_name
            }
            $seenEventNames[] = $row->event_id;

            $result[] = [
                'service_booking_for' => [
                    'crew_id' => $crew_id,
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

        return [
            'crew_list'   => $crew,
            'edit_data'   => $crewEditData,
            'event_list'  => $result
        ];
    }


    public function showEditorbyId($id)
    {
        $company_id = session('company_id');
        $postProduction = PostProduction::with('event.eventName', 'event.getCeremonyData', 'ceremony', 'services', 'crews', 'editor')
            ->where('editor_id', $id)
            ->where('company_id', $company_id)
            ->get();

        if ($postProduction->isEmpty()) {
            return null;
        }

        return $postProduction;
    }


    public function ceremony_details_show($id)
    {
        $company_id = session('company_id');

        $ceremony_details = DB::table('tbl_service_booking_for')
            ->leftJoin('master_crews', 'tbl_service_booking_for.crew_id', '=', 'master_crews.id')
            ->leftJoin('tbl_event_ceremony_details', function ($join) {
                $join->on('tbl_service_booking_for.ceremony_no', '=', 'tbl_event_ceremony_details.ceremony_name')
                    ->on('tbl_service_booking_for.tblevent_id', '=', 'tbl_event_ceremony_details.tblevent_id');
            })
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
                'tbl_events.event_id',
                'tbl_events.event_name as eventId',
                'tbl_event_ceremony_details.ceremony_start_date',
                'tbl_event_ceremony_details.ceremony_start_time'
            )
            ->get()
            ->map(function ($item) {
                return (array) $item;
            })
            ->toArray();

        return $ceremony_details ?: [];
    }

    public function reportCeremony(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');

        $ceremony_details = DB::table('tbl_service_booking_for')
            ->leftJoin('master_crews', 'tbl_service_booking_for.crew_id', '=', 'master_crews.id')
            ->leftJoin('tbl_event_ceremony_details', 'tbl_service_booking_for.ceremony_no', '=', 'tbl_event_ceremony_details.ceremony_name')
            ->leftJoin('master_ceremonies', 'tbl_event_ceremony_details.ceremony_name', '=', 'master_ceremonies.id')
            ->leftJoin('tbl_events', 'tbl_service_booking_for.tblevent_id', '=', 'tbl_events.id')
            ->leftJoin('master_events', 'tbl_events.event_name', '=', 'master_events.id')
            ->leftJoin('master_customers', 'tbl_service_booking_for.customer_id', '=', 'master_customers.id')
            ->leftJoin('crew_skill', 'master_crews.crew_skills', '=', 'crew_skill.id')
            ->where('tbl_service_booking_for.company_id', $company_id)
            ->select(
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

        if (empty($ceremony_details)) {
            return [];
        }

        return view('api.crew.reportCeremony', compact('ceremony_details'));
    }

public function crewCeremonyServicesMaster(Request $request, $id = null)
    {
        $this->initToken($request);
        $crewAccount = $this->getCrewsById($id);
        $company_id = session('company_id');

        $ceremoniesData = MasterHelper::ceremony_master($company_id);
        $services = MasterHelper::service_master($company_id);

        // Initialize the variable with a default value
        $crewCeremonyCharges = [];

        $response = Http::withToken($this->jwtToken)
            ->withHeaders($this->headers)
            ->get($this->apiBaseUrl . "/crewCeremonyServicesData/{$id}");

        if ($response->successful()) {
            $data = $response->json();

            // Check if data exists and is not empty
            if (!empty($data)) {
                $grouped = collect($data)->groupBy('ceremony.name');
                $crewCeremonyCharges = $grouped->map(function ($items, $ceremonyName) {
                    return [
                        'ceremony_name' => $ceremonyName,
                        'services' => $items->map(function ($item) {
                            return [
                                'service_name' => $item['service']['name'] ?? '—',
                                'payment' => $item['payment'] ?? 0,
                                'id' => $item['id']
                            ];
                        })->toArray()
                    ];
                })->values()->toArray();
            }
        }

        return view('api.crew.crewCeremonyServicesMaster', compact(
            'ceremoniesData',
            'company_id',
            'services',
            'crewAccount',
            'crewCeremonyCharges'
        ));
    }
    
    public function reportEvent(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');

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

        // dd($event_details);

        return view('api.crew.reportEvent', compact('event_details'));
    }
}
