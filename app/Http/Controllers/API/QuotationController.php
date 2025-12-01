<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Helpers\PrefixHelper;
use App\Helpers\MasterHelper;
use App\Models\Package;
use App\Models\QuotationFormat;
use App\Models\Enquiry;
use App\Models\Quotation;




// class QuotationController extends Controller
class QuotationController extends BaseApiController
{
    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }



    public function index(Request $request, $enquiryId = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');

        $breadcrumbTitle = 'Without Reference';
        $data = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/customers');
        $customers = $data->json();
        
        // $ceremonies = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/ceremonies');
        // $ceremoniesData = $ceremonies->json();
        
         $ceremoniesData = MasterHelper::ceremony_master($company_id);


        $allPackages = Package::where('status', 1)->where('company_id', $company_id)->get();
       // $allPackages = $response->json();

        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/quotationsData');
        // $quotations = $response->json();

        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/getQuotationCompanyAddress');
        $quotationAddressResponse = $response->json();

        $lastQuotationResponsejson = $this->getLastInsertedquotationId();
        $lastQuotationResponse = $lastQuotationResponsejson->getData(true) ?? []; 
       
         $events = MasterHelper::event_master($company_id);
         $services = MasterHelper::service_master($company_id);

        $albumtypesData = MasterHelper::album_master($company_id);

        $mediaprintsData = MasterHelper::media_master($company_id);
       
        $covertypesData = MasterHelper::cover_type($company_id);

        $photoprint_sizeData = MasterHelper::photo_print_size($company_id);
 $quotationFormat = QuotationFormat::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();


        $prefix_details = PrefixHelper::getprefix($company_id);
        // $prefix_data = json_decode($prefix_details->body(), true);
        // dd($lastQuotationResponse);
        //  if ($lastQuotationResponse->status() === 404) {
        //     $max_quotation_id = ($prefix_details->quotation_prefix ?? '') . ($prefix_details->quotation_start_value ?? '');
        //     } else {
        //         $numericPart = (int) filter_var($lastQuotationResponse ?? '', FILTER_SANITIZE_NUMBER_INT);
        //         $max_quotation_id = ($prefix_details->quotation_prefix ?? '') . ($numericPart + 1);
        //     }
            
            if (empty($lastQuotationResponse['last_inserted_quotation_id'])) {
                $max_quotation_id = ($prefix_details->quotation_prefix ?? '') . ($prefix_details->quotation_start_value ?? '');
            } else {
                $numericPart = (int) filter_var($lastQuotationResponse['last_inserted_quotation_id'] ?? '', FILTER_SANITIZE_NUMBER_INT);
                $max_quotation_id = ($prefix_details->quotation_prefix ?? '') . ($numericPart + 1);
            }
            
            //dd($max_quotation_id);

        $selectedCeremonies = [];

        if ($enquiryId) {
             $breadcrumbTitle = 'Enquiry Reference';
            try {
                // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)
                //     ->get($this->apiBaseUrl . "/by-enquiry-id/{$enquiryId}");
                // if (!$response->successful()) {
                //     dd("API Call Failed", $response->status(), $response->body());
                // }
                
              $enquiry = Enquiry::with('lead', 'customer', 'source', 'quotation', 'event', 'getQuotationFormat','getEnquiryCeremony.ceremony')
            ->where('id', $enquiryId)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

              //  $enquiry = $response->json();

                // dd($enquiry);
                if ($response->successful()) {
                    return view('api.quotation.index', compact(
                        'enquiry',
                        'company_id',
                        'breadcrumbTitle',
                        'events',
                        'services',
                        'allPackages',
                        'ceremoniesData',
                        'selectedCeremonies',
                        'customers',
                        'albumtypesData',
                        'mediaprintsData',
                        'covertypesData',
                        'photoprint_sizeData',
                        'max_quotation_id',
                        'quotationFormat',
                        'quotationAddressResponse'
                    ));
                } else {
                    return redirect()->route('api.quotation.index')->withErrors('Quotation not found.');
                }
            } catch (\Exception $e) {
                dd("Exception Caught", $e->getMessage(), $e->getTraceAsString());
            }
        }



        return view('api.quotation.index', compact(
            // 'quotations',
            'breadcrumbTitle',
            'events',
            'services',
            'allPackages',
            'ceremoniesData',
            'selectedCeremonies',
            'customers',
            'albumtypesData',
            'mediaprintsData',
            'covertypesData',
            'company_id',
            'max_quotation_id',
            'photoprint_sizeData',
            'quotationAddressResponse',
            'quotationFormat'
        ));
    }

   public function enquiryReference(Request $request)
    {
        $this->initToken($request);
        $breadcrumbTitle = 'Enquiry Reference';
        $company_id = session('company_id');

        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/quotationsData');
        // $enquiries = $response->json() ?? [];
        $enquiries = MasterHelper::getQuotationsData($company_id);

        return view('api.quotation.enqReference', compact('enquiries', 'breadcrumbTitle'));
    }


    public function showQuotation(Request $request)
    {
         $company_id = session('company_id');
        $this->initToken($request);
      //  $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/getQuotationData');
         $quotations = Quotation::with('event')->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        // $quotations = $response->json();
        // // Make sure $quotations is at least an array
        // if (!is_array($quotations)) {
        //     $quotations = [];
        // }
        return view('api.quotation.show', compact('quotations'));
    }



     public function quotationPrint(Request $request, $id = null)
    {
        $this->initToken($request);
          $company_id = session('company_id');
     
        $quotations = $this->getQuotationDataReport($id);
        
         $quotationsServices = DB::table('quotation_services as q')
            ->leftJoin('master_ceremonies as cn', 'q.ceremony_name', '=', 'cn.id')
            ->leftJoin('master_services as s', 'q.services', '=', 's.id')
            ->where('q.quotation_id', $id)
             ->whereNull('q.deleted_at')
            ->where('q.status', 1)
            ->where('q.company_id', $company_id)
            ->orderBy('q.quotation_id', 'asc')
            ->select(
                'q.*',
                'cn.name as ceremonyName',
                's.name as service_name'
            )
            ->get();
        // dd($quotationsServices);
       
        $baseUrl = rtrim($this->apiBaseUrl, '/api');
        return view('api.quotation.quotation_print', compact('quotations', 'quotationsServices', 'baseUrl'));
    }

     public function getQuotationDataReport($id)
    {
        $company_id = session('company_id');
        $quotation = Quotation::with([
            'eventName',
            'getQuotationCeremony.ceremony',
            'getQuotationCeremony.servicesData',
            'customer',
            'getUserName',
            'studio',
            'albumType',
            'mediaPrintName',
            'coverTypeName',
            'photoPrintSizeName',
        ])->where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();
        if (!$quotation) {
            return response()->json(['message' => 'Quotation not found'], 404);
        }

        return $quotation;
    }
    
     public function getQuotationServiceDetails($id)
    {
        $company_id = session('company_id');
        $quotation_services = DB::table('quotation_services as q')
            ->leftJoin('master_ceremonies as cn', 'q.ceremony_name', '=', 'cn.id')
            ->leftJoin('master_services as s', 'q.services', '=', 's.id')
            ->where('q.quotation_id', $id)
            ->where('q.status', 1)
            ->where('q.company_id', $company_id)
            ->orderBy('q.quotation_id', 'asc')
            ->select(
                'q.*',
                'cn.name as ceremonyName',
                's.name as service_name'
            )
            ->get();

        if ($quotation_services->isEmpty()) {
            return response()->json(['message' => 'Quotation not found'], 404);
        }

        return response()->json($quotation_services, 200);
    }


   public function quotationFormat(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/quotationFormatGetData");
        $quotations = $response->json() ?? [];
        // dd($quotations);
        $response2 = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/quotationFormatUpdate/{$id}");
        $quotationsData = $response2->json() ?? [];
        $response3 = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/getOneQuotationFormat/{$id}");
        $quotationsGetOne = $response3->json() ?? [];
        return view('api.quotation.quotationFormat', compact('quotations', 'company_id', 'quotationsData', 'quotationsGetOne'));
    }
    
     public function  getLastInsertedquotationId()
    {
       $company_id = session('company_id');
        $lastQuotation = Quotation::withTrashed()->where('company_id', $company_id)->latest()->first();

        if (!$lastQuotation) {
            return response()->json(['message' => 'No Customer found'], 404);
        }

        return response()->json(['last_inserted_quotation_id' => $lastQuotation->q_id], 200);
    }
    
    public function edit(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');

        $breadcrumbTitle = 'Edit';
        $data = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/customers');
        $customers = $data->json();

        $ceremoniesData = MasterHelper::ceremony_master($company_id);


        $allPackages = Package::where('status', 1)
            ->where('company_id', $company_id)
            ->get()
            ->toArray();


        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/getQuotationCompanyAddress');
        $quotationAddressResponse = $response->json();

        $lastQuotationResponsejson = $this->getLastInsertedquotationId();
        $lastQuotationResponse = $lastQuotationResponsejson->getData(true) ?? [];

        $events = MasterHelper::event_master($company_id);
        $services = MasterHelper::service_master($company_id);

        $albumtypesData = MasterHelper::album_master($company_id);

        $mediaprintsData = MasterHelper::media_master($company_id);

        $covertypesData = MasterHelper::cover_type($company_id);

        $photoprint_sizeData = MasterHelper::photo_print_size($company_id);
        $quotationFormat = QuotationFormat::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();


        $prefix_details = PrefixHelper::getprefix($company_id);
    
        if (empty($lastQuotationResponse['last_inserted_quotation_id'])) {
            $max_quotation_id = ($prefix_details->quotation_prefix ?? '') . ($prefix_details->quotation_start_value ?? '');
        } else {
            $numericPart = (int) filter_var($lastQuotationResponse['last_inserted_quotation_id'] ?? '', FILTER_SANITIZE_NUMBER_INT);
            $max_quotation_id = ($prefix_details->quotation_prefix ?? '') . ($numericPart + 1);
        }

      

        $selectedCeremonies = [];

        if ($id) {
            try {
               

                $quotationEdit = Quotation::with(
                    'ComBusinessAddress',
                    'customer',
                    'QuotationFormat',
                    'eventName',
                    'getQuotationCeremony.ceremony',
                    'getQuotationCeremony.servicesData'
                )
                    ->where('id', $id)
                    ->where('status', 1)
                    ->where('company_id', $company_id)
                    ->first();

                // dd($ceremoniesData);
                if ($response->successful()) {
                    return view('api.quotation.edit', compact(
                        'quotationEdit',
                        'company_id',
                        'breadcrumbTitle',
                        'events',
                        'services',
                        'allPackages',
                        'ceremoniesData',
                        'selectedCeremonies',
                        'customers',
                        'albumtypesData',
                        'mediaprintsData',
                        'covertypesData',
                        'photoprint_sizeData',
                        'max_quotation_id',
                        'quotationFormat',
                        'quotationAddressResponse'
                    ));
                } else {
                    return redirect()->route('api.quotation.edit')->withErrors('Quotation not found.');
                }
            } catch (\Exception $e) {
                dd("Exception Caught", $e->getMessage(), $e->getTraceAsString());
            }
        }

        return view('api.quotation.edit', compact(
            // 'quotations',
            'breadcrumbTitle',
            'events',
            'services',
            'allPackages',
            'ceremoniesData',
            'selectedCeremonies',
            'customers',
            'albumtypesData',
            'mediaprintsData',
            'covertypesData',
            'company_id',
            'max_quotation_id',
            'photoprint_sizeData',
            'quotationAddressResponse',
            'quotationFormat'
        ));
    }
}
