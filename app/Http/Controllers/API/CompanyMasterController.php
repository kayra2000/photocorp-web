<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CompanyMaster;
use App\Models\ComBusinessAddress;
use App\Models\MasterPrefix;
use App\Models\CompanyMasterLogs;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Mail\StudioMailSend;
use Illuminate\Support\Facades\Mail;

class CompanyMasterController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('jwt.verify');
    // }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(CompanyMaster::with('getCompanyBusinessAddress')->where('status', 1)->get(), 200);
    }

    public function home()
    {
        return view('api.companyMaster.index');
    }

    /**
     * Store a newly created resource in storage.
     */


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_name' => 'required',
            'address_title' => 'required',
            'email_id' => 'required|email|unique:company_master,email_id',
            'mobile_no' => 'required|digits:10',
            'contact_person' => 'required',
            'alt_email' => 'nullable|email',
            'alt_mobile_no' => 'nullable|digits:10',
            'logo_image' => 'nullable|image|mimes:jpg,jpeg,png,gif',
            'business_state' => 'array',
            'business_state.*' => 'nullable|string',
            'business_city' => 'array',
            'business_city.*' => 'nullable|string',
            'business_pincode' => 'array',
            'business_pincode.*' => 'nullable|string',
            'business_country' => 'array',
            'business_country.*' => 'nullable|string',
            'business_address' => 'array',
            'business_address.*' => 'nullable|string',
            'gst_no' => 'array',
            'linkedin_link' => 'nullable|url',
            'website_link' => 'nullable|url',
            'insta_link' => 'nullable|url',
            'facebook_link' => 'nullable|url',
            'youtube_link' => 'nullable|url',
            'gst_no.*' => 'nullable|string',

        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $logo_image_path = null;
        if ($request->hasFile('logo_image')) {
            $logo_image_path = $request->file('logo_image')->store('company_master', 'public');
        }

        $data = $request->except('logo_image');
        $data['logo_image'] = $logo_image_path;

        $lastCompany = CompanyMaster::orderBy('id', 'desc')->first();
        $nextId = $lastCompany ? $lastCompany->id + 1 : 1;
        $data['company_id'] = 'PHOT' . $nextId;

        $generatedPassword = Str::random(6);
        $data['password'] = Hash::make($generatedPassword);
        $data['plan_password'] = $generatedPassword;

        $company = CompanyMaster::create($data);

        MasterPrefix::create([
            'companyId' => $company->id,
            'crew_prefix' => $request->crew_prefix,
            'crew_start_value' => $request->crew_start_value,
            'customer_prefix' => $request->customer_prefix,
            'customer_start_value' => $request->customer_start_value,
            'enquiry_prefix' => $request->enquiry_prefix,
            'enquiry_start_value' => $request->enquiry_start_value,
            'quotation_prefix' => $request->quotation_prefix,
            'quotation_start_value' => $request->quotation_start_value,
            'invgst_prefix' => $request->invgst_prefix,
            'invgst_start_value' => $request->invgst_start_value,
            'invwithoutgst_prefix' => $request->invwithoutgst_prefix,
            'invwithoutgst_start_value' => $request->invwithoutgst_start_value,
            'tbl_event_prefix' => $request->tbl_event_prefix,
            'tbl_event_start_value' => $request->tbl_event_start_value,

        ]);


        $pincodes = (array) $request->input('business_pincode', []);

        for ($i = 0; $i < count($pincodes); $i++) {
            ComBusinessAddress::create([
                'companyId'         => $company->id,
                'address_title'     => $request->address_title[$i] ?? '',
                'business_pincode'  => $pincodes[$i] ?? null,
                'business_state'    => $request->business_state[$i] ?? null,
                'business_city'     => $request->business_city[$i] ?? null,
                'business_country'  => $request->business_country[$i] ?? 'India',
                'business_address'  => $request->business_address[$i] ?? null,
                'gst_no'            => $request->gst_no[$i] ?? null,
                'bank_name'         => $request->bank_name[$i] ?? null,
                'account_no'        => $request->account_no[$i] ?? null,
                'ifsc_code'         => $request->ifsc_code[$i] ?? null,
                'bank_address'      => $request->bank_address[$i] ?? null,
            ]);
        }



        User::create([
            'company_id' => $nextId,
            'name' => $request->contact_person,
            'email' => $request->email_id,
            'password' => Hash::make($generatedPassword)
        ]);

        // Send email
        // Mail::to($company->email_id)->send(new StudioMailSend($company, $generatedPassword));

        return response()->json([
            'message' => 'Company created successfully. Email sent.',
            'company_id' => $company->company_id,
            'data' => $company
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $companyMaster = CompanyMaster::with('getCompanyBusinessAddress', 'getMasterPrefixByCompanyId')->where('id', $id)
            ->where('status', 1)
            ->first();

        if (!$companyMaster) {
            return response()->json(['message' => 'Company not found'], 404);
        }

        return response()->json($companyMaster, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $companyMaster = CompanyMaster::find($id);
        if (!$companyMaster) {
            return response()->json(['message' => 'Company not found'], 404);
        }

        MasterPrefix::updateOrCreate(
            ['companyId' => $companyMaster->id],
            [
                'crew_prefix'               => $request->crew_prefix,
                'crew_start_value'         => $request->crew_start_value,
                'customer_prefix'          => $request->customer_prefix,
                'customer_start_value'     => $request->customer_start_value,
                'enquiry_prefix'           => $request->enquiry_prefix,
                'enquiry_start_value'      => $request->enquiry_start_value,
                'quotation_prefix'         => $request->quotation_prefix,
                'quotation_start_value'    => $request->quotation_start_value,
                'invgst_prefix'            => $request->invgst_prefix,
                'invgst_start_value'       => $request->invgst_start_value,
                'invwithoutgst_prefix'     => $request->invwithoutgst_prefix,
                'invwithoutgst_start_value' => $request->invwithoutgst_start_value,
                'tbl_event_prefix'         => $request->tbl_event_prefix,
                'tbl_event_start_value'    => $request->tbl_event_start_value,
            ]
        );




        $data = $request->except('logo_image');

        if ($request->hasFile('logo_image')) {
            $logo_image_path = $request->file('logo_image')->store('company_master', 'public');
            $data['logo_image'] = $logo_image_path;
        }

        $companyMaster->update($data);;

        $pincodes         = (array) $request->input('business_pincode', []);
        $states           = (array) $request->input('business_state', []);
        $titles           = (array) $request->input('address_title', []);
        $cities           = (array) $request->input('business_city', []);
        $countries        = (array) $request->input('business_country', []);
        $addresses        = (array) $request->input('business_address', []);
        $gst_nos          = (array) $request->input('gst_no', []);
        $bank_names       = (array) $request->input('bank_name', []);
        $account_nos      = (array) $request->input('account_no', []);
        $ifsc_codes       = (array) $request->input('ifsc_code', []);
        $bank_addresses   = (array) $request->input('bank_address', []);

        $existingAddresses = ComBusinessAddress::withTrashed()
            ->where('companyId', $companyMaster->id)
            ->get()
            ->keyBy('business_pincode');

        for ($i = 0; $i < count($pincodes); $i++) {
            $pincode = $pincodes[$i];

            if (isset($existingAddresses[$pincode])) {
                $existing = $existingAddresses[$pincode];

                if (method_exists($existing, 'restore') && $existing->trashed()) {
                    $existing->restore();
                }

                $existing->update([
                    'business_state'   => $states[$i] ?? null,
                    'address_title'   => $titles[$i] ?? null,
                    'business_city'    => $cities[$i] ?? null,
                    'business_country' => $countries[$i] ?? 'India',
                    'business_address' => $addresses[$i] ?? null,
                    'gst_no'           => $gst_nos[$i] ?? null,
                    'bank_name'        => $bank_names[$i] ?? null,
                    'account_no'       => $account_nos[$i] ?? null,
                    'ifsc_code'        => $ifsc_codes[$i] ?? null,
                    'bank_address'     => $bank_addresses[$i] ?? null,
                ]);
            } else {
                ComBusinessAddress::create([
                    'companyId'        => $companyMaster->id,
                    'business_pincode' => $pincode,
                    'business_state'   => $states[$i] ?? null,
                    'address_title'   => $titles[$i] ?? null,
                    'business_city'    => $cities[$i] ?? null,
                    'business_country' => $countries[$i] ?? 'India',
                    'business_address' => $addresses[$i] ?? null,
                    'gst_no'           => $gst_nos[$i] ?? null,
                    'bank_name'        => $bank_names[$i] ?? null,
                    'account_no'       => $account_nos[$i] ?? null,
                    'ifsc_code'        => $ifsc_codes[$i] ?? null,
                    'bank_address'     => $bank_addresses[$i] ?? null,
                ]);
            }
        }
        $logData = $companyMaster->toArray();
        $logData['tbl_companyId'] = $companyMaster->id;
        $logData['updated_at'] = now();
        $logData['created_at'] = now();

        CompanyMasterLogs::create($logData);
        $recipientEmail = $data['email_id'] ?? $companyMaster->email_id;
        $generatedPassword = $data['password'] ?? $companyMaster->password;

        // Mail::to($recipientEmail)->send(new StudioMailSend($companyMaster, $generatedPassword));

        return response()->json([
            'message' => 'Company updated successfully',
            'data' => $companyMaster
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $companyMaster = CompanyMaster::find($id);
        if (!$companyMaster) {
            return response()->json(['message' => 'Company not found'], 404);
        }
        $companyMaster->status = 2;
        // $customer->deleted_by = Auth::user()->id;
        $companyMaster->save();
        $companyMaster->delete();
        return response()->json(['message' => 'Company soft deleted successfully'], 200);
    }

    public function getLastInsertedCustomerId()
    {
        $lastCompany = CompanyMaster::withTrashed()->latest()->first();

        if (!$lastCompany) {
            return response()->json(['message' => 'No Company found'], 404);
        }

        return response()->json(['last_inserted_company_id' => $lastCompany->id], 200);
    }


    public function getNonDeletedCustomers()
    {
        $nonDeletedCompany = CompanyMaster::where('status', 1)->get();

        if ($nonDeletedCompany->isEmpty()) {
            return response()->json(['message' => 'Company not found'], 200);
        }

        return response()->json($nonDeletedCompany, 200);
    }

    public function getprefixdatabycompanyid($company_id)
    {
        try {
            if (!is_numeric($company_id)) {
                return response()->json(['message' => 'Invalid company ID'], 400);
            }

            $prefixes = MasterPrefix::where('companyId', $company_id)->get();

            if ($prefixes->isEmpty()) {
                return response()->json(['message' => 'No prefix found'], 404);
            }

            return response()->json($prefixes, 200);
        } catch (\Exception $e) {
            //  Log::error('Prefix Fetch Error: ' . $e->getMessage());
            return response()->json(['message' => 'Server Error'], 500);
        }
    }
}
