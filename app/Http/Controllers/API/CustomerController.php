<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\CustomerLog;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class CustomerController extends Controller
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

        if (!$company_id) {
            return response()->json(['message' => 'Company ID is missing'], 400);
        }

        $customers = Customer::with('GetEventTableDataByCustomerId')->where('company_id', $company_id)
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();
        return response()->json($customers, 200);
    }

    public function home()
    {
        return view('api.customer.index');
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|unique:master_customers,customer_id',
            'customer_name' => 'required',
            'customer_type' => 'required',
            'customer_email' => 'nullable|email|unique:master_customers,customer_email',
            'address' => 'nullable',
            'mobile_no' => 'required|digits:10|regex:/^[6-9]\d{9}$/',
            'state' => 'required',
            'city' => 'required',
            'pincode' => 'required|digits:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();
        $data['created_by'] = Auth::id();

        // Handle Password logic
        $password = Hash::make($request->password);
        if (empty($password) && !empty($request->customer_email)) {
            $password = Str::random(6);
        }
        $data['password'] = $password;

        $customer = Customer::create($data);

        if (!empty($request->customer_email)) {
            User::create([
                'company_id'     => $request->company_id,
                'name'           => $request->customer_name,
                'role_master_id' => $customer->id,
                'role'           => $request->role ?? 'customer',
                'email'          => $request->customer_email,
                'password'       => Hash::make($password),
                'plan_password'  => $password,
            ]);
        }
        return response()->json([
            'message' => 'Customer created successfully',
            'customer_id' => $customer->id,
            'data' => $customer
        ], 200);
    }



    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $customer = Customer::where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        return response()->json($customer, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $customer = Customer::where('id', $id)
            ->where('company_id', $company_id)
            ->firstOrFail();

        // Convert empty dates to NULL ✅
        $data = $request->all();
        $data['anniversary_date'] = $request->anniversary_date ?: null;
        $data['date_of_birth'] = $request->date_of_birth ?: null;
        $data['updated_by'] = Auth::user()->id;

        // Password logic for update
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']); // Don't overwrite if not provided
        }

        $logData = $customer->toArray();
        $logData['tbl_customerId'] = $customer->id;
        $logData['updated_at'] = now();
        $logData['created_at'] = now();

        CustomerLog::create($logData);

        // Update customer
        $customer->update($data);

        // User account logic for update
        if (!empty($request->customer_email)) {
            $user = User::where('role_master_id', $customer->id)
                ->where('role', 'customer')
                ->first();

            if ($user) {
                $userUpdateData = [
                    'name'  => $request->customer_name,
                    'email' => $request->customer_email,
                ];
                if ($request->filled('password')) {
                    $userUpdateData['password'] = Hash::make($request->password);
                    $userUpdateData['plan_password'] = $request->password;
                }
                $user->update($userUpdateData);
            } else {
                // Create user if it doesn't exist
                $password = $request->password;
                if (empty($password)) {
                    $password = Str::random(6);
                    // Update customer with the generated password since it wasn't provided
                    $customer->update(['password' => $password]);
                }
                User::create([
                    'company_id'     => $company_id,
                    'name'           => $request->customer_name,
                    'role_master_id' => $customer->id,
                    'role'           => 'customer',
                    'email'          => $request->customer_email,
                    'password'       => Hash::make($password),
                    'plan_password'  => $password,
                ]);
            }
        }

        return response()->json([
            'message' => 'Customer updated successfully',
            'data' => $customer
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $customer = Customer::where('id', $id)
            ->where('company_id', $company_id)
            ->firstOrFail();
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }
        $customer->status = 2;
        $customer->deleted_by = Auth::user()->id;
        $customer->save();
        $customer->delete();
        return response()->json(['message' => 'Customer soft deleted successfully'], 200);
    }

    public function  getLastInsertedCustomerId(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $lastCustomer = Customer::withTrashed()->where('company_id', $company_id)->latest()->first();

        if (!$lastCustomer) {
            return response()->json(['message' => 'No Customer found'], 404);
        }

        return response()->json(['last_inserted_customer_id' => $lastCustomer->customer_id], 200);
    }


    public function getNonDeletedCustomers(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $nonDeletedCustomer = Customer::where('status', 1)->where('company_id', $company_id)->get();

        if ($nonDeletedCustomer->isEmpty()) {
            return response()->json(['message' => 'Customer not found'], 200);
        }

        return response()->json($nonDeletedCustomer, 200);
    }
}
