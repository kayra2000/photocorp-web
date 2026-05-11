<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use App\Models\Lead;
use App\Models\Remark;
use App\Models\CompanyMaster;
use App\Models\EnquiryCeremony;
use App\Models\LeadLog;
use App\Models\EnquiryLog;
use App\Models\Customer;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;



class EnquiryController extends Controller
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

        $enquiries = Enquiry::with([
            'employee',
            'lead',
            'customer',
            'source',
            'quotation',
            'event',
            'getQuotationFormat'
        ])
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($enquiries, 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'company_id' => 'required',
            'enquiry_id' => 'required',
            'enquiry_date' => 'required',
            'ceremony_id' => 'nullable|array',
            'enquiry_type' => 'required',
            'ceremony_id.*' => 'nullable',


            // Required only for newCustomer
            'name' => 'required_if:lead_type,newCustomer',
            'mobile_no' => 'required_if:lead_type,newCustomer|digits:10|regex:/^[6-9]\d{9}$/',
            // Required only for existingCustomer
            // 'customer_id' => 'required_if:lead_type,existingCustomer',

        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($request->lead_type === 'newCustomer') {
            $lead = new Lead();
            $lead->company_id = $request->company_id;
            $lead->name =  $request->name;
            $lead->email_id = $request->email_id;
            $lead->mobile_no = $request->mobile_no;
            $lead->contact_person = $request->contact_person;
            $lead->alternate_contact_no = $request->alternate_contact_no;

            $lead->created_by = Auth::user()->id;
            $lead->save();
            $lead_id = $lead->id;
        } else {
            $lead_id = null;
        }


        $enquiry = new Enquiry();
        $enquiry->company_id = $request->company_id;
        $enquiry->enquiry_id = $request->enquiry_id;
        $enquiry->customer_id = $request->customer_id;
        $enquiry->enquiry_date = $request->enquiry_date;
        $enquiry->lead_id = $lead_id;
        $enquiry->lead_type = $request->lead_type;
        $enquiry->task_assigned = $request->task_assigned;
        $enquiry->lead_for = $request->lead_for;
        $enquiry->event_tentative_date = $request->event_tentative_date;
        $enquiry->function_end_date = $request->function_end_date;
        $enquiry->event_id = $request->event_id;
        $enquiry->enquiry_type = $request->enquiry_type;
        $enquiry->source_of_enquiry = $request->source_of_enquiry;
        $enquiry->remark_of_source = $request->remark_of_source ?? null;
        $enquiry->is_lead_interested = $request->is_lead_interested;
        $enquiry->followup_date = $request->followup_date;
        $enquiry->ivr_no = $request->ivr_no;
        $enquiry->move_to_opportunity = $request->move_to_opportunity;
        $enquiry->remarks = $request->remarks;
        $enquiry->created_by = Auth::user()->id;
        $enquiry->save();




        if ($request->ceremony_id && is_array($request->ceremony_id)) {
            foreach ($request->ceremony_id as $ceremonyId) {
                $ceremonies = new EnquiryCeremony();
                $ceremonies->company_id = $request->company_id;
                $ceremonies->enquiry_id = $enquiry->id;
                $ceremonies->event_id = $enquiry->event_id;
                $ceremonies->ceremony_id = $ceremonyId;
                $ceremonies->created_by = Auth::user()->id;
                $ceremonies->save();
            }
        }



        if ($request->remarks) {
            $remarks = new Remark();
            $remarks->company_id = $request->company_id;
            $remarks->enquiry_id = $enquiry->id;
            $remarks->remarks = $request->remarks;
            $remarks->created_by = Auth::user()->id;
            $remarks->save();
        }
        return response()->json(['message' => 'Enquiry Created successfully', 'enquiry_id' => $enquiry->id], 200);
    }


    /**
     * Display the specified resource.
     */

    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $enquiry = Enquiry::with([
            'getLeadData',
            'getCustomerData',
            'getEventData',
            'getCeremonyData.ceremony',
            'getSourceEnquiry'
        ])
            ->where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        if (!$enquiry) {
            return response()->json(['message' => 'Enquiry not found'], 404);
        }

        return response()->json($enquiry, 200);
    }





    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $enquiry = Enquiry::find($id);
        if (!$enquiry) {
            return response()->json(['message' => 'Enquiry not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'company_id' => 'required',
            'enquiry_id' => 'required',
            'enquiry_date' => 'required',
            'ceremony_id' => 'nullable|array',
            'ceremony_id.*' => 'nullable',

            'name' => 'required_if:lead_type,newCustomer',
            // 'email_id' => 'required_if:lead_type,newCustomer|email',
            'mobile_no' => 'required_if:lead_type,newCustomer|digits:10|regex:/^[6-9]\d{9}$/',

            // 'customer_id' => 'required_if:lead_type,existingCustomer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $lead = null;

        if ($request->lead_type === 'newCustomer' && $enquiry->lead_id) {
            $lead = Lead::find($enquiry->lead_id);
            if ($lead) {
                $lead->company_id = $request->company_id;
                $lead->name =  $request->name;
                $lead->email_id = $request->email_id;
                $lead->mobile_no = $request->mobile_no;
                $lead->contact_person = $request->contact_person;
                $lead->alternate_contact_no = $request->alternate_contact_no;
                $lead->updated_by = Auth::user()->id;
                $lead->save();
            }
        }

        $enquiry->company_id = $request->company_id;
        $enquiry->enquiry_id = $request->enquiry_id;
        $enquiry->customer_id = $request->customer_id;
        $enquiry->enquiry_date = $request->enquiry_date;
        $enquiry->lead_type = $request->lead_type;
        $enquiry->task_assigned = $request->task_assigned;
        $enquiry->lead_for = $request->lead_for;
        $enquiry->event_tentative_date = $request->event_tentative_date;
        $enquiry->function_end_date = $request->function_end_date;
        $enquiry->event_id = $request->event_id;
        $enquiry->enquiry_type = $request->enquiry_type;
        $enquiry->source_of_enquiry = $request->source_of_enquiry;
        $enquiry->remark_of_source = $request->remark_of_source ?? null;
        $enquiry->is_lead_interested = $request->is_lead_interested;
        $enquiry->followup_date = $request->followup_date;
        $enquiry->ivr_no = $request->ivr_no;
        $enquiry->move_to_opportunity = $request->move_to_opportunity;
        $enquiry->remarks = $request->remarks;
        $enquiry->updated_by = Auth::user()->id;
        $enquiry->save();


        EnquiryCeremony::where('enquiry_id', $enquiry->id)->delete();
        if ($request->ceremony_id && is_array($request->ceremony_id)) {
            foreach ($request->ceremony_id as $ceremonyId) {
                $ceremony = new EnquiryCeremony();
                $ceremony->company_id = $request->company_id;
                $ceremony->enquiry_id = $enquiry->id;
                $ceremony->event_id = $enquiry->event_id;
                $ceremony->ceremony_id = $ceremonyId;
                $ceremony->updated_by = Auth::user()->id;
                $ceremony->save();
            }
        }



        if ($request->remarks) {
            $remarks = new Remark();
            $remarks->company_id = $request->company_id;
            $remarks->enquiry_id = $enquiry->id;
            $remarks->remarks = $request->remarks;
            $remarks->created_by = Auth::user()->id;
            $remarks->save();
        }


        if ($lead) {
            $leadLogData = $lead->toArray();
            $leadLogData['leadId'] = $lead->id;
            $leadLogData['created_at'] = now();
            $leadLogData['updated_at'] = now();

            LeadLog::create($leadLogData);
        }

        $ceremonyIds = is_array($request->ceremony_id)
            ? implode(',', $request->ceremony_id)
            : null;


        $enquiryLogData = $enquiry->toArray();
        $enquiryLogData['enqId'] = $enquiry->id;
        $enquiryLogData['enquiry_id'] = $enquiry->id;
        $enquiryLogData['ceremony_ids'] = $ceremonyIds;
        $enquiryLogData['created_at'] = now();
        $enquiryLogData['updated_at'] = now();

        EnquiryLog::create($enquiryLogData);

        return response()->json(['message' => 'Enquiry updated successfully', 'data' => $enquiry], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $enquiry = Enquiry::find($id);
        if (!$enquiry) {
            return response()->json(['message' => 'Enquiry not found'], 404);
        }
        $enquiry->status = 2;
        $enquiry->deleted_by = Auth::user()->id;
        $enquiry->save();

        $enquiry->delete();
        return response()->json(['message' => 'Enquiry soft deleted successfully'], 200);
    }

    public function  getLastInsertedEnquiryId(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $lastEnquiry = Enquiry::withTrashed()->where('company_id', $company_id)->latest()->first();

        if (!$lastEnquiry) {
            return response()->json(['message' => 'No Enquiries found'], 404);
        }

        return response()->json(['last_inserted_enquiry_id' => $lastEnquiry->enquiry_id], 200);
    }

    public function getCustomerDetails(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $customer = Customer::where('id', $id)->where('company_id', $company_id)->first();

        if (!$customer) {
            return response()->json(['success' => false, 'message' => 'Customer not found'], 404);
        }

        return response()->json([
            'success' => true,
            'customer' => [
                'name' => $customer->customer_name,
                'type' => $customer->customer_type,
                'email_id' => $customer->customer_email,
                'mobile_no' => $customer->mobile_no,
                'contact_person' => $customer->contact_person,
                'alternate_contact_no' => $customer->alternate_mobile_no,
            ]
        ]);
    }






    public function todayFollowUpdata(Request $request)
    {
        $company_id = $request->query('company_id');
        $today = Carbon::today()->toDateString();

        $enquiries = Enquiry::with('lead', 'customer', 'source', 'quotation', 'event', 'getQuotationFormat')
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->whereDate('followup_date', $today)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($enquiries);
    }

    public function getCompanyLogo(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        if (!$company_id) {
            return response()->json(['error' => 'Company IDss is missing'], 400);
        }

        $company = CompanyMaster::where('id', $company_id)
            ->where('status', 1)
            ->first();

        if (!$company) {
            return response()->json(['error' => 'Company Data not found'], 404);
        }

        return response()->json($company);
    }
}
