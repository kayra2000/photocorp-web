<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EditOrderBooking;
use App\Models\ServiceLab;
use App\Models\EditingPackage;
use App\Models\Crew;
use Illuminate\Support\Facades\Http;
use App\Helpers\MasterHelper;



// class EditingOrderController extends Controller
class EditingOrderController extends BaseApiController
{

    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }


    public function index(Request $request, $id = null, $fileId = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');

        // $editorResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/getEditorName');
        // $editors = $editorResponse->json();
        $editors = $this->getEditorName();
        

        // $packagesResponse =  Http::withToken($this->jwtToken)->withHeaders($this->headers)
        //     ->get($this->apiBaseUrl . '/editing-packages');
        // $packages = $packagesResponse->json();
        // $packagesData = is_array($packages) ? $packages : [];
        $packagesData = $this->getPackages();

        $data = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/customers');
        $customers = $data->json();

        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/events');
        // $eventData = $response->json() ?? [];
        
          $eventData = MasterHelper::event_master($company_id);

        // $labResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/serviceLab');
        // $labServiceData = $labResponse->json();
        $labServiceData = $this->serviceLab();
        // dd($packagesData);

        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/getQuotationCompanyAddress');
        $quotationAddressResponse = $response->json();
        $orderName = [];
        // For edit 
        $isAddMode = !$id;
        $isServiceDetailsEdit = (bool) $fileId;
        if ($id) {
            $isServiceDetailsEdit = (bool) $fileId;
            $url = $fileId
                ? $this->apiBaseUrl . "/editor-order-booking/{$id}/{$fileId}"
                : $this->apiBaseUrl . "/editor-order-booking/{$id}";

            $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($url);

            if ($response->successful()) {
                $orderName = $response->json();

                $order_id = [];
                $orderService = [];
                $selectedServices = [];


                if (isset($orderName['order_detail'])) {
                    $orderService = $orderName['order_detail'];
                    $order_id = $orderName['order_detail']['get_order_data']['order_id'];
                }

                // dd($orderService);
                return view('api.editingOrder.index', [
                    'orderName' => $orderName,
                    'eventData' => $eventData,
                    'labServiceData' => $labServiceData,
                    'packagesData' => $packagesData,
                    'editors' => $editors,
                    'orderService' => $orderService,
                    'order_id' => $order_id,
                    'customers' => $customers,
                    'quotationAddressResponse' => $quotationAddressResponse,
                    'company_id' => $company_id,
                    'showCustomerSection' => !$isServiceDetailsEdit,
                    'showServiceSection' => $isServiceDetailsEdit,
                    'isEditMode' => true,
                    'isAddMode' => false
                ]);
                return redirect()->route('api.editingOrder.index')->withErrors('Order not found or API error.');
            }
        }

        return view('api.editingOrder.index', [
            'orderName' => $orderName,
            'packagesData' => $packagesData,
            'company_id' => $company_id,
            'eventData' => $eventData,
            'labServiceData' => $labServiceData,
            'customers' => $customers,
            'editors' => $editors,
            'quotationAddressResponse' => $quotationAddressResponse,
            'showCustomerSection' => true,
            'showServiceSection' => true,
            'isEditMode' => false,
            'isAddMode' => true
        ]);
    }



    public function show(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/editor-order-booking');

        // if (!$response->successful()) {
        //     dd('API call failed', $response->status(), $response->body());
        // }


        // $orders = $response->json();
        $orders = $this->getEditOrderBookingResponse();
        // dd($orders);
        return view('api.editingOrder.report', compact('orders', 'company_id'));
    }


    public function getEditOrderBookingResponse()
    {
        $company_id = session('company_id');
        $data = EditOrderBooking::with('customer', 'eventName')
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();

        return $data;
    }


    public function addMoreEditingOrder(Request $request, $id)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/add-more-order/getOrderDetails/{$id}");
        // $orderData = $response->json();
        $orderData = $this->getOrderDetailsByOrderID($id);
        // dd($orderData);

        // $editorResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/getEditorName');
        // $editors = $editorResponse->json();
        $editors = $this->getEditorName();


        // $packages =  Http::withToken($this->jwtToken)->withHeaders($this->headers)
        //     ->get($this->apiBaseUrl . '/editing-packages');
        // $packagesData = $packages->json();
        $packagesData = $this->getPackages();

        // $labResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/serviceLab');
        // $labServiceData = $labResponse->json();
        $labServiceData = $this->serviceLab();
        // dd($labServiceData);

        return view('api.editingOrder.addMoreOrder', compact('orderData', 'labServiceData', 'packagesData', 'editors', 'company_id'));
    }


    public function viewOrders(Request $request, $id)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/add-more-order/getOrderDetails/{$id}");
        $orderData = $response->json();
         $orderData = $this->getOrderDetailsByOrderID($id);
        // dd($orderData);
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/events');
        $eventData = $response->json() ?? [];

        return view('api.editingOrder.viewOrders', compact('orderData', 'company_id', 'eventData'));
    }

    public function labBookingReport(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/lab-booking-report');

        if (!$response->successful()) {
            dd('API call failed', $response->status(), $response->body());
        }

        $orders = $response->json() ?? [];
        //dd($orders);
        return view('api.editingOrder.labBookingReport', compact('orders', 'company_id'));
    }
    
     public function serviceLab()
    {
        $company_id = session('company_id');

        $data = ServiceLab::whereIn('status', [0, 1])->where('company_id', $company_id)->orderBy('id', 'desc')->get();

        return $data;
    }
    
      public function getEditorName()
    {
        $company_id = session('company_id');
        $editors = Crew::whereIn('creweditor_type', ['Editor', 'Both'])
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();

        return $editors;
    }


    public function getOrderDetailsByOrderID($id)
    {
        $company_id = session('company_id');
        $order = EditOrderBooking::with([
            'customer',
            'eventName',
            'getOrderBookingDetails.getServiceData.getServiceName',
            'businessAddress'
        ])->where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        if (!$order) {
            return null;
        }

        return ['OrderData' => $order];
    }

 public function getPackages()
    {
        $company_id = session('company_id');
        $editingPackages = EditingPackage::with('details.getServiceName')
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->orderby('created_at', 'desc')
            ->get();
        // if ($editingPackages->isEmpty()) {
        //     return response()->json([
        //         'status' => 'error',
        //         'message' => 'No editing packages found for this company.',
        //         'data' => []
        //     ], 404);
        // }

        return $editingPackages;
    }

}
