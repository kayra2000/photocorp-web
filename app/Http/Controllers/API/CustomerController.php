<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Helpers\PrefixHelper;
use App\Models\EventTable;
use App\Models\EventCeremonyDetail;
use App\Models\Customer;
use App\Helpers\MasterHelper;




// class CustomerController extends Controller
class CustomerController extends BaseApiController
{

    public function __construct(Request $request)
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
        $breadcrumbTitle = 'Customer';
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/customers');
        $customers = $response->json();

        $lastCustomerResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)
            ->get($this->apiBaseUrl . '/customersData/last-inserted-id');

        $prefix_details = PrefixHelper::getprefix($company_id);
        if ($lastCustomerResponse->status() === 404) {
            $max_customer_id = ($prefix_details->customer_prefix ?? '') . ($prefix_details->customer_start_value ?? '');
        } else {
            $numericPart = (int) filter_var($lastCustomerResponse ?? '', FILTER_SANITIZE_NUMBER_INT);
            $max_customer_id = ($prefix_details->customer_prefix ?? '') . ($numericPart + 1);
        }

        if ($id) {

            $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/customers/{$id}");
            if ($response->successful()) {
                $customer = $response->json();

                return view('api.customer.index', compact('customer', 'breadcrumbTitle', 'max_customer_id', 'company_id'));
            } else {

                return redirect()->route('api.customer.index')->withErrors('Customer not found or API error.');
            }
        }

        return view('api.customer.index', compact('breadcrumbTitle', 'customers', 'max_customer_id', 'company_id'));
    }



    public function show(Request $request)
    {
        $this->initToken($request);
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/customers');
        $customers = $response->json() ?? [];
        // dd($customers);

        return view('api.customer.show', compact('customers'));
    }




    public function customersAccount(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $customersAccount = MasterHelper::bookingReceiptReport($company_id);
        return view('api.customer.customerAccountList', compact('customersAccount'));
    }

    public function customerAccountPay(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $ceremonyDetails = $this->eventDetailsCeremony($id);
        $customerAccountPay = MasterHelper::bookingReceiptReportForInvoice($company_id, $id);
        // dd($customerAccountPay['company']);
        return view('api.customer.customerAccountPay', compact('customerAccountPay', 'ceremonyDetails'));
    }

    public function eventDetailsCeremony($event_id)
    {
        $company_id = session('company_id');

        $details = EventCeremonyDetail::with('ceremony:id,name')
            ->where('tblevent_id', $event_id)
            ->where('company_id', $company_id)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->ceremony->id ?? null,
                    'ceremony_type_name' => $item->ceremony->name ?? '---',
                ];
            });

        return $details;
    }

    public function bookingReceiptReportForInvoice($id)
    {
        $company_id = session('company_id');
        return EventTable::with('customer', 'eventName', 'company.getCompanyBusinessAddress')
            ->where('id', $id)
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->first();
    }


    public function eventList(Request $request, $customer_id)
    {
        $this->initToken($request);
        $company_id = session('company_id');
    
        $customerEventList = EventTable::with('customer', 'eventName', 'getCeremonyData.ceremony')
            ->where('company_id', $company_id)
            ->where('customer_id', $customer_id)
            ->orderBy('id', 'DESC')
            ->get();
    
        $customer = $customerEventList->isNotEmpty() 
            ? $customerEventList->first()->customer 
            : null;
    
        return view('api.customer.customerEventList', compact('customerEventList', 'customer'));
    }


     public function customerEventData(Request $request)
    {
        $this->initToken($request);
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/customers');
        // $customers = $response->json() ?? [];
        $customers = $this->getCustomers();
        // dd($customers);

        return view('api.customer.customerEvents', compact('customers'));
    }

    public function getCustomers()
    {
        $company_id = session('company_id');


        if (!$company_id) {
            return null;
        }

        $customers = Customer::with('GetEventTableDataByCustomerId')->where('company_id', $company_id)
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();

        return $customers;
    }
}
