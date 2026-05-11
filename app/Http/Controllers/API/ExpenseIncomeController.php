<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\ExpenseIncome;
use App\Models\ExpenseIncomeLogs;
use App\Models\EventTable;

class ExpenseIncomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify'); 
    }

    public function index(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $ExpenseIncome = ExpenseIncome::with([
            'companyId',
            'eventId',
            'eventId.eventName'
        ])
            ->where('status', 1)
            ->where('company_id', $company_id)
             ->orderBy('id', 'DESC')
            ->get();

        return response()->json($ExpenseIncome, 200);
       
    }
   public function eventName(Request $request, $company_id)
    {
        $companies = EventTable::with([
            'customer',
            'eventName'
        ])->where('company_id', $company_id)
          ->where('status', 1)
          ->get();

        if ($companies->isEmpty()) {
            return response()->json(['message' => 'No active events found for this company.'], 404);
        }

        return response()->json($companies, 200);
    }



    public function expenseIncome(Request $request)
    {
       
        $validator = Validator::make($request->all(), [
            'company_id'   => 'required',
            'type'       => 'required',
            'amount'        => 'required',
            'payment_date'  => 'required',
            'mode_of_payment' => 'nullable',
            'event_id'      => 'nullable',
            'remarks'       => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

       
        $expense = ExpenseIncome::create([
            'company_id'   => $request->company_id,
            'type'         => $request->type,
            'amount'       => $request->amount,
            'payment_date' => $request->payment_date,
            'event_id'     => $request->event_id,
            'remarks'      => $request->remarks,
            'mode_of_payment' => $request->mode_of_payment,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data inserted successfully',
            'data' => $expense
        ], 200);
    }

    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $expense = ExpenseIncome::where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        if (!$expense) {
            return response()->json(['message' => 'Expense Income not found'], 404);
        }

        return response()->json($expense, 200);
    }

    public function expenseUpdate(Request $request, $id)
    {
        $expense = ExpenseIncome::find($id);
        if (!$expense) {
            return response()->json(['message' => 'Expense Income not found'], 404);
        }
        $logData = $expense->toArray();

        $logData['tbl_expenseId'] = $expense->id;
        $logData['updated_at'] = now();
        $logData['created_at'] = now();

        ExpenseIncomeLogs::create($logData);

        $request->merge(['updated_by' => Auth::user()->id]);
        $expense->update($request->all());
        return response()->json(['message' => 'Expense Income updated successfully', 'data' => $expense], 200);
    }
}
