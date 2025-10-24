<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\MaterialMaster;
use App\Models\ProductMaster;
use App\Models\MaterialEntry;
use App\Models\ProductDetails;
use App\Models\CounterBookingDetails;
use App\Models\CounterPayment;
use App\Models\CounterBookingEntry;
use App\Models\CounterCustomerMaster;
use App\Models\MaterialMasterLogs;
use App\Models\ProductMasterLogs;
use App\Models\ComBusinessAddress;

class CounterBookingController extends BaseApiController
{
    public function __construct()
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }

    public function materialMaster(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Material Master';

        return view('api.counterBooking.materialMaster', compact('company_id', 'breadcrumbTitle'));
    }

    public function productMaster(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $productResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/productStore');
        $productDatas = $productResponse->json();

        $productResponseEdit = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/productEdit/' . $id);
        $productEdit = $productResponseEdit->json();
        // dd($productEdit);

        $materialData = MaterialMaster::where('company_id', $company_id)->where('status', 1)->get();
        $productData = ProductMaster::with('productDetails.materialName')->where('company_id', $company_id)->where('status', 1)->get();
        // dd($productData);
        $breadcrumbTitle = 'Product Master';

        return view('api.counterBooking.productMaster', compact('productData', 'breadcrumbTitle', 'company_id', 'materialData', 'productEdit'));
    }

    public function materialEntry(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $productResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/productStore');
        $productDatas = $productResponse->json();

        $productResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/productEdit/' . $id);

        $materialData = MaterialMaster::with('materialEntries.ComBusinessAddress')->where('company_id', $company_id)->where('status', 1)->get();
        // dd($materialData);
        $productData = ProductMaster::with('productDetails.materialName')->where('company_id', $company_id)->where('status', 1)->get();
        $studioAddress = ComBusinessAddress::where('companyId', $company_id)->where('status', 1)->get();
        // dd($studioAddress);
        $breadcrumbTitle = 'Material Entry';

        return view('api.counterBooking.materialEntry', compact('productData', 'breadcrumbTitle', 'company_id', 'materialData', 'studioAddress'));
    }

    public function customerPayment(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $customerDetails = CounterBookingEntry::with('customerName')
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->where('id', $id)
            ->first();
        // dd($customerDetails);

        $customerPaymentDetails = CounterPayment::with('customerName')
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->where('counter_id', $id)
            ->get();

        // dd($customerPaymentDetails);

        $breadcrumbTitle = 'Counter Customer Payment';

        return view('api.counterBooking.customerPayment', compact('breadcrumbTitle', 'company_id', 'customerDetails', 'customerPaymentDetails'));
    }

    public function materialEntryReportol(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');

        // Har material_id ka latest record lao
        $latestIds = MaterialEntry::selectRaw('MAX(id) as id')
            ->where('company_id', $company_id)
            ->groupBy('material_id')
            ->pluck('id'); // pluck use karke array of ids le liye

        // Studio addresses group karke laao
        $addresses = MaterialEntry::where('company_id', $company_id)
            ->select('studio_address')
            ->groupBy('studio_address')
            ->get();

        $materialEntryData = MaterialEntry::with('materialMaster', 'ComBusinessAddress')
            ->whereIn('id', $latestIds)
            ->get();



        $breadcrumbTitle = 'Material Entry Report';

        return view('api.counterBooking.materialEntryReport', compact('breadcrumbTitle', 'company_id', 'materialEntryData', 'addresses'));
    }

    public function materialEntryReport(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Material Entry';

        $branches = DB::table('company_business_address')->where('companyId', $company_id)->pluck('address_title as name', 'id');

        $query = DB::table('material_entry')
            ->join('material_master', 'material_master.id', '=', 'material_entry.material_id')
            ->select('material_master.material_name as materialName');

        // Branch-wise IN, OUT, DAMAGE
        foreach ($branches as $id => $name) {
            // Create safe alias names by replacing spaces with underscores
            $safeName = str_replace(' ', '_', $name);

            $query->addSelect(DB::raw("
            SUM(CASE WHEN studio_address = $id AND material_entry.status = 1 THEN new_qty ELSE 0 END) as `{$name}_IN`,
            SUM(CASE WHEN studio_address = $id AND material_entry.status = 2 THEN new_qty ELSE 0 END) as `{$name}_OUT`,
            SUM(CASE WHEN studio_address = $id AND material_entry.status = 3 THEN new_qty ELSE 0 END) as `{$name}_DAMAGE`
        "));
        }

        // Totals
        $query->addSelect(DB::raw("SUM(CASE WHEN material_entry.status = 1 THEN new_qty ELSE 0 END) as total_in"));
        $query->addSelect(DB::raw("SUM(CASE WHEN material_entry.status = 2 THEN new_qty ELSE 0 END) as total_out"));
        $query->addSelect(DB::raw("SUM(CASE WHEN material_entry.status = 3 THEN new_qty ELSE 0 END) as total_damage"));

        // Closing Balance = IN - OUT - DAMAGE
        $query->addSelect(DB::raw("(SUM(CASE WHEN material_entry.status = 1 THEN new_qty ELSE 0 END)
                       - SUM(CASE WHEN material_entry.status = 2 THEN new_qty ELSE 0 END)
                       - SUM(CASE WHEN material_entry.status = 3 THEN new_qty ELSE 0 END)) as balance"));

        $query->groupBy('material_master.id', 'material_master.material_name');

        $report = $query->get();

        return view('api.counterBooking.materialEntryReport', compact('breadcrumbTitle', 'company_id', 'report', 'branches'));
    }

    public function counterEntry(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');

        $breadcrumbTitle = 'Counter Entry';

        $productResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/productStore');
        $productDatas = $productResponse->json();

        $productResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/productEdit/' . $id);

        $materialData = MaterialMaster::with('materialEntries.ComBusinessAddress')->where('company_id', $company_id)->where('status', 1)->get();
        // dd($materialData);
        $productData = ProductMaster::where('company_id', $company_id)->where('status', 1)->get();
        // dd($productData);
        $lastCounter = CounterBookingEntry::where('company_id', $company_id)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastCounter && preg_match('/COUNT(\d+)/', $lastCounter->counter_id, $matches)) {
            $nextId = (int)$matches[1] + 1;
        } else {
            $nextId = 1;
        }

        $counterID = 'COUNT' . $nextId;
        $studioAddress = ComBusinessAddress::where('companyId', $company_id)->where('status', 1)->get();
        // dd($studioAddress);

        return view('api.counterBooking.counterEntry', compact('breadcrumbTitle', 'company_id', 'productData', 'materialData', 'studioAddress', 'counterID'));
    }

    public function counterBookingView(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Counter Booking View';

        $viewCounterBooking = CounterBookingEntry::with('customerName')->where('company_id', $company_id)->where('status', 1)->orderBy('id', 'desc')->get();
        // dd($viewCounterBooking);

        return view('api.counterBooking.counterBookingView', compact('company_id', 'breadcrumbTitle', 'viewCounterBooking'));
    }

    public function counterBookingDetailsReports(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Counter Booking Details';

        $viewCounterDetails = CounterBookingDetails::with('counterID', 'productName')->where('company_id', $company_id)->orderBy('id', 'desc')->get();
        // dd($viewCounterDetails);

        return view('api.counterBooking.counterBookingDetails', compact('company_id', 'breadcrumbTitle', 'viewCounterDetails'));
    }

    public function materialFilterReport(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Material Filter Report';

        $studioAddress = ComBusinessAddress::where('companyId', $company_id)->where('status', 1)->get();
        $materialData = MaterialMaster::with('materialEntries.ComBusinessAddress')->where('company_id', $company_id)->where('status', 1)->get();

        return view('api.counterBooking.materialFilterReport', compact('company_id', 'breadcrumbTitle', 'materialData', 'studioAddress'));
    }

    public function materialDamageEntry(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $productResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/productStore');
        $productDatas = $productResponse->json();

        $productResponse = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/productEdit/' . $id);

        $materialData = MaterialMaster::with('materialEntries.ComBusinessAddress')->where('company_id', $company_id)->where('status', 1)->get();
        // dd($materialData);
        $productData = ProductMaster::with('productDetails.materialName')->where('company_id', $company_id)->where('status', 1)->get();
        $studioAddress = ComBusinessAddress::where('companyId', $company_id)->where('status', 1)->get();
        $damageData = MaterialEntry::with('materialMaster', 'ComBusinessAddress')->where('company_id', $company_id)->where('status', 3)->get();

        // dd($damageData);
        $breadcrumbTitle = 'Material Damage Entry';

        return view('api.counterBooking.materialDamageEntry', compact('productData', 'breadcrumbTitle', 'company_id', 'materialData', 'studioAddress', 'damageData'));
    }

    public function counterProfitLoss(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Counter Profit Loss';

        $viewCounterBooking = CounterBookingEntry::with('customerName', 'counterID')->where('company_id', $company_id)->where('status', 1)->orderBy('id', 'desc')->get();
        // dd($viewCounterBooking);

        return view('api.counterBooking.counterProfitLoss', compact('breadcrumbTitle', 'viewCounterBooking'));
    }
}
