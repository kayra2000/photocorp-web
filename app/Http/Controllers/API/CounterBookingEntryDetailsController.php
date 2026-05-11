<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CounterCustomer;
use App\Models\CounterEntry;
use App\Models\Customer;
use App\Models\CounterEntryDetails;
use App\Models\CounterEntryPayment;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class CounterBookingEntryDetailsController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify'); 
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $counterEntry = CounterEntry::select(
            'tbl_counter_entry.*',
            'tbl_counter_customer.customer_name',
            'tbl_counter_customer.customer_mobile',
            'tbl_counter_customer.customer_email_id'
        )
            ->join('tbl_counter_customer', 'tbl_counter_customer.customer_id', '=', 'tbl_counter_entry.customer_id')
            ->where('tbl_counter_entry.status', 1)
            ->get();

        return response()->json($counterEntry);
    }





    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $customer_id = $request->customer_id;
        $company_id = $request->company_id;
        $customer_name = $request->customer_name;
        $mobile_no = $request->customer_mobile;
        $customer_email = $request->customer_email;
        $discount = $request->discount;
        $balance = $request->balance;
        $advance = $request->advance;
        $grand_total = $request->grand_total;
        $remarks = $request->remarks;
        $office_type = $request->office_type;

        // Get the next counter_id
        $counter_max_id = CounterEntry::max('counter_id') + 1;

        // Check if customer exists
        $customer = CounterCustomer::where('customer_id', $customer_id)
            ->orWhere('customer_mobile', $mobile_no)
            ->first();

        if (!$customer) {
            $customer_insert_id = CounterCustomer::max('customer_id') + 1;

            // Insert new customer
            CounterCustomer::create([
                'company_id' => $company_id,
                'customer_id' => $customer_insert_id,
                'customer_name' => $customer_name,
                'customer_mobile' => $mobile_no,
                'customer_email' => $customer_email,
                'created_by' =>  Auth::user()->id,
            ]);
        } else {
            $customer_insert_id = $customer->customer_id;
        }

        // Insert counter entry
        CounterEntry::create([
            'company_id' => $company_id,
            'counter_id' => $counter_max_id,
            'customer_id' => $customer_insert_id,
            'grand_total' => $grand_total,
            'discount' => $discount,
            'advance' => $advance,
            'balance' => $balance,
            'remarks' => $remarks,
            'office_type' => $office_type,
            'created_by' =>  Auth::user()->id,
        ]);

        // Insert payment entry
        CounterEntryPayment::create([
            'company_id' => $company_id,
            'counter_id' => $counter_max_id,
            'customer_id' => $customer_insert_id,
            'advance' => $advance,
            'remarks' => $remarks,
            'payment_date' => now(),
            'created_by' =>  Auth::user()->id,
        ]);

        // Insert counter entry details in batch
        if ($request->has('printing_name')) {
            $booking_data = [];

            foreach ($request->printing_name as $key => $value) {
                $booking_data[] = [
                    'company_id' => $company_id,
                    'counter_id' => $counter_max_id,
                    'customer_id' => $customer_insert_id,
                    'printing_name' => $request->printing_name[$key],
                    'print_size' => $request->print_size[$key],
                    'print_type' => $request->print_type[$key],
                    'charges' => $request->charges[$key],
                    'qty' => $request->qty[$key],
                    'total_charges' => $request->total_charges[$key],
                    'delivered_date' => $request->delivered_date[$key],
                    'office_type' => $office_type,
                    'created_by' =>  Auth::user()->id,
                ];
            }

            CounterEntryDetails::insert($booking_data);
        }


        return response()->json(['message' => 'Counter entry saved successfully'], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $counterEntry = CounterEntry::select(
            'tbl_counter_entry.*',
            'tbl_counter_customer.customer_name',
            'tbl_counter_customer.customer_mobile',
            'tbl_counter_customer.customer_email_id'
        )
            ->join('tbl_counter_customer', 'tbl_counter_customer.customer_id', '=', 'tbl_counter_entry.customer_id')
            ->where('tbl_counter_entry.counter_id', $id)
            ->where('tbl_counter_entry.status', 1)
            ->first();

        if (!$counterEntry) {
            return response()->json(['message' => 'Counter ID not found'], 404);
        }

        return response()->json($counterEntry);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
