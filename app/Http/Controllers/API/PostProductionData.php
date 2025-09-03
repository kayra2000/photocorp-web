<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Helpers\MasterHelper;
use App\Models\PostProduction;
use App\Models\EventCeremonyDetail;



class PostProductionData extends BaseApiController
{
    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }



    public function index(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $postProductions = MasterHelper::bookingReceiptReport($company_id);
        // dd($postProductions);
        return view('api.postProduction.postProductionData', compact('postProductions'));
    }



    public function postProductionDataCreate(Request $request, $id = null, $eventId = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/event-ceremony-details/{$id}");
        // $ceremonyDetails = $response->json() ?? [];
        $ceremonyDetails = $this->eventDetailsCeremony($id, $eventId);
        // Filter to match only the selected ceremony id

        $postProductionData = MasterHelper::bookingReceiptReportForInvoice($company_id, $id);
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/editor-details-for-crew");
        $editorDetails = $response->json() ?? [];

        // dd($ceremonyDetails);
        return view('api.postProduction.postProductionDataCreate', compact('postProductionData', 'ceremonyDetails', 'editorDetails', 'company_id'));
    }


    public function eventDetailsCeremony($id, $eventId)
    {
        $company_id = session('company_id');

        $details = EventCeremonyDetail::with('ceremony:id,name')
            ->where('event_id', $eventId)
            ->where('tblevent_id', $id)
            ->where('company_id', $company_id)
            ->get()
            ->filter(fn($item) => $item->ceremony !== null) 
            ->map(fn($item) => [
                'id' => $item->ceremony->id,
                'ceremony_type_name' => $item->ceremony->name,
            ])
            ->unique('id')
            ->values();

        return $details;
    }

    public function view_report(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');

        $viewPostProductions = $this->PostProductionView();
        // dd($viewPostProductions);
        return view('api.postProduction.view_report', compact('viewPostProductions'));
    }

    public function PostProductionView()
    {
        $company_id = session('company_id');
        $viewPostProductions = PostProduction::with(
            'company',
            'ceremony',
            'services',
            'crews',
            'editor',
            'masterEvent',
            'event',
            'event.eventName',
            'event.customer'
        )->where('company_id', $company_id)
            ->where('status', 1)
            ->orderByDesc('id')
            ->get();

        return $viewPostProductions;
    }
}
