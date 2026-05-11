<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\EmployeeDetails;
use App\Models\EmployeeDetailsLogs;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    public function getOneEmployeeDetails(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');

        if (!$company_id) {
            return response()->json(['error' => 'X-Company-ID header is missing'], 400);
        }

        $employeeDetails = DB::table('employee_details')
            ->where('status', 1)
            ->where('id', $id)
            ->where('company_id', $company_id)
            ->first();



        return response()->json($employeeDetails, 200);
    }

    public function getEmployeeDetails(Request $request)
    {
        $company_id = $request->header('X-Company-ID');

        if (!$company_id) {
            return [];
        }

        $employeeDetails = DB::table('employee_details')
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($employeeDetails, 200);
    }


    public function employeeDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_id' => 'required',
            'employeeId' => 'required',
            'salary' => 'nullable',
            'emp_name' => 'required|string',
            'mobile_no' => 'required|digits:10',
            'alternate_nu' => 'nullable|string',
            'companyEmail' => 'nullable|email|unique:employee_details,companyEmail',
            'personalEmail' => 'required|email|unique:employee_details,personalEmail',
            'F_spouse' => 'required|string',
            'designation' => 'nullable|string',
            'department' => 'nullable|string',
            'joinDate' => 'nullable|date',
            'aadhar' => 'nullable|string',
            'pan_card' => 'nullable|string',
            'employee_type' => 'required|in:permanent,contractual,intern,freelancer',
            'work_location' => 'nullable|string',
            'status' => 'required|in:0,1',
            'statusReason' => 'nullable|string',
            'currentAddress' => 'required|string',
            'permanentAddress' => 'nullable|string',
            'remark' => 'nullable|string|max:255',

            'bank_name' => 'nullable|string',
            'branch_name' => 'nullable|string',
            'bankAccount' => 'nullable|string',
            'ifscCode' => 'nullable|string',

            'jobProfile' => 'nullable|in:Managing Director,Director,Sales Manager,Customer Relationship,Sales Executive,HR & Admin,Finance',
            'attachmentDocument' => 'nullable|file|mimes:pdf',
            'uploadPicture' => 'nullable|file|mimes:jpg,jpeg,png'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('attachmentDocument')) {
            $data['attachmentDocument'] = $request->file('attachmentDocument')->store('uploads/documents', 'public');
        }

        if ($request->hasFile('uploadPicture')) {
            $data['uploadPicture'] = $request->file('uploadPicture')->store('uploads/pictures', 'public');
        }

        $generatedPassword = $request->emp_password;
        $data['password'] = Hash::make($generatedPassword);
        $data['plan_password'] = $generatedPassword;

        $employee = EmployeeDetails::create($data);

        // Create user account
        User::create([
            'company_id' => $data['company_id'],
            'role_master_id' => $employee->id,
            'name' => $data['emp_name'],
            'email' => $data['personalEmail'],
            'password' => Hash::make($generatedPassword),
        ]);

        return response()->json(['message' => 'Employee details saved successfully.', 'employee' => $employee]);
    }

    public function employeeDetailsUpdate(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');

        // Get employee as stdClass
        $employeeDetails = DB::table('employee_details')
            ->where('id', $id)
            ->where('company_id', $company_id)
            ->first();

        if (!$employeeDetails) {
            return response()->json(['message' => 'Employee not found'], 404);
        }

        // Validation
        $validator = Validator::make($request->all(), [
            'employeeId' => 'required|string',
            'salary' => 'nullable',
            'emp_name' => 'required|string',
            'mobile_no' => 'required|digits:10',
            'alternate_nu' => 'nullable|string',
            'companyEmail' => 'nullable|email',
            'personalEmail' => 'required|email',
            'F_spouse' => 'required|string',
            'designation' => 'nullable|string',
            'department' => 'nullable|string',
            'joinDate' => 'nullable|date',
            'aadhar' => 'nullable|string',
            'pan_card' => 'nullable|string',
            'employee_type' => 'required|in:permanent,contractual,intern,freelancer',
            'work_location' => 'nullable|string',
            'status' => 'required|in:0,1',
            'statusReason' => 'nullable|string',
            'currentAddress' => 'required|string',
            'permanentAddress' => 'nullable|string',
            'remark' => 'nullable|string|max:255',

            'bank_name' => 'nullable|string',
            'branch_name' => 'nullable|string',
            'bankAccount' => 'nullable|string',
            'ifscCode' => 'nullable|string',

            'jobProfile' => 'nullable|string',
            'attachmentDocument' => 'nullable|file|mimes:pdf',
            'uploadPicture' => 'nullable|file|mimes:jpg,jpeg,png'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

        // Save log manually using insert (not create)
        $logData = (array) $employeeDetails;
        unset($logData['id']); // Remove conflicting primary key
        $logData['tbl_empId'] = $employeeDetails->id;
        $logData['created_at'] = now();
        $logData['updated_at'] = now();
        DB::table('employee_details_logs')->insert($logData);

        // Handle file uploads
        if ($request->hasFile('attachmentDocument')) {
            $data['attachmentDocument'] = $request->file('attachmentDocument')->store('uploads/documents', 'public');
        }

        if ($request->hasFile('uploadPicture')) {
            $data['uploadPicture'] = $request->file('uploadPicture')->store('uploads/pictures', 'public');
        }

        // Update employee details
        DB::table('employee_details')
            ->where('id', $id)
            ->where('company_id', $company_id)
            ->update($data);

        // Update user details
        DB::table('users')
            ->where('role_master_id', $id)
            ->where('company_id', $company_id)
            ->update([
                'company_id' => $company_id,
                'name' => $data['emp_name'],
                'email' => $data['personalEmail']
            ]);

        return response()->json([
            'message' => 'Employee details updated successfully',
            'employee' => DB::table('employee_details')->where('id', $id)->first()
        ]);
    }


    public function index(Request $request)
    {
        $company_id = $request->header('X-Company-ID');

        if (!$company_id) {
            return response()->json(['error' => 'X-Company-ID header is missing'], 400);
        }

        $employeeDetails = DB::table('employee_details')
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();

        //$employeeDetails = EmployeeDetails::all();

        if ($employeeDetails->isEmpty()) {
            return response()->json(['message' => 'No employee data found for this company.'], 404);
        }

        return response()->json($employeeDetails, 200);
    }


    public function empChangePassword(Request $request, $user_email)
    {
        $user = User::where('email', $user_email)
            ->where('role', 'user')
            ->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // Validate password
        $request->validate([
            'new_password' => 'required|min:6|confirmed',
        ]);

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['message' => 'Password changed successfully.'], 200);
    }
}
