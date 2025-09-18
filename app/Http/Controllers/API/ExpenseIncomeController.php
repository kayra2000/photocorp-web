<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ExpenseIncome;
use Illuminate\Support\Facades\Http;

class ExpenseIncomeController extends BaseApiController
{
    public function __construct()
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }
    public function index(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Other Expense Income';

        $EventId = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/eventName/{$company_id}");
        $eventName = $EventId->json();
        //dd($eventName);
        if ($id) {
            $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/expenseShow/{$id}");

            if ($response->successful()) {
                $expense = $response->json();
                // dd($expense);
                return view('api.expenseIncome.index', compact('expense', 'breadcrumbTitle', 'company_id', 'eventName'));
            } else {

                return redirect()->route('api.expenseIncome.show')->withErrors('Expense Income not found or API error.');
            }
        }

        return view('api.expenseIncome.index', compact('breadcrumbTitle', 'company_id', 'eventName'));
    }

    public function show(Request $request)
    {
        $this->initToken($request);
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/expenseGetData');
        // $expenses = $response->json() ?? [];
        $expenses = $this->getExpenseData();
        // dd($expenses);
        return view('api.expenseIncome.show', compact('expenses'));
    }


    public function getExpenseData()
    {
        $company_id = session('company_id');
        $expenseIncome = ExpenseIncome::with([
            'companyId',
            'eventId',
            'eventId.eventName'
        ])
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();

        return $expenseIncome;
    }
}
