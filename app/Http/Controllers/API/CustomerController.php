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

        if (session('user_role') === 'customer') {
            return view('api.customer.customerAccountStatement', compact('customerAccountPay', 'ceremonyDetails'));
        }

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
        $role = session('user_role');
        $session_customer_id = session('user_role_master_id');

        // Security check for customers
        if ($role == 'customer' && $session_customer_id) {
            // customer_id in route is usually primary key 'id' of master_customers
            if ($customer_id != $session_customer_id) {
                return redirect()->route('api.dashboard')->with('error', 'Unauthorized access to this customer data.');
            }
        }
    
        $customerEventList = EventTable::with('customer', 'eventName', 'getCeremonyData.ceremony')
            ->where('company_id', $company_id)
            ->where('customer_id', $customer_id)
            ->orderBy('id', 'DESC')
            ->get();
    
        $customer = $customerEventList->isNotEmpty() 
            ? $customerEventList->first()->customer 
            : null;
    
        $view = session('user_role') === 'customer' ? 'api.customer.customerEventHistory' : 'api.customer.customerEventList';
        return view($view, compact('customerEventList', 'customer'));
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

    public function customerPaymentReport(Request $request)
    {
        $this->initToken($request);
        $breadcrumbTitle = 'Payment History';
        $customerId = session('user_role_master_id');
        $company_id = session('company_id');

        $customers = Customer::with('GetEventTableDataByCustomerId')
            ->where('id', $customerId)
            ->where('company_id', $company_id)
            ->get();

        $view = session('user_role') === 'customer' ? 'api.customer.customerPaymentSummary' : 'api.customer.paymentReport';
        return view($view, compact('customers', 'breadcrumbTitle'));
    }

    public function getCustomers()
    {
        $company_id = session('company_id');
        $role = session('user_role');
        $customerId = session('user_role_master_id');

        if (!$company_id) {
            return null;
        }

        $query = Customer::with('GetEventTableDataByCustomerId')->where('company_id', $company_id)
            ->where('status', 1);

        if ($role == 'customer' && $customerId) {
            $query->where('id', $customerId);
        }

        $customers = $query->orderBy('id', 'DESC')->get();

        return $customers;
    }
}
