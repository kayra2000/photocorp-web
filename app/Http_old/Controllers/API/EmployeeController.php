<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class EmployeeController extends BaseApiController
{
    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }

    public function index(Request $request, $id = null)
    {
        $breadcrumbTitle = 'Employee';
        $this->initToken($request);
        $company_id = session('company_id');
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/getOneEmployeeDetails/{$id}");
        $employeeDetails = $response->json() ?? [];
        $response1 = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/employeeDetailsUpdate/{$id}");
        $employeeDetails1 = $response1->json() ?? [];
        $baseUrl = rtrim($this->apiBaseUrl, '/api');

        return view('api.employee.index', compact('breadcrumbTitle', 'employeeDetails', 'baseUrl', 'company_id'));
    }

    public function employeeShow(Request $request)
    {
        $this->initToken($request);
        $breadcrumbTitle = 'Employee Report';
        // $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . '/getEmployeeDetails');
        // $employeeDetails = $response->json() ?? [];
        $employeeDetails = $this->getEmployeeDetails();
        $baseUrl = rtrim($this->apiBaseUrl, '/api');

        return view('api.employee.show', compact('breadcrumbTitle', 'employeeDetails', 'baseUrl'));
    }


    public function getEmployeeDetails()
    {
        $company_id = session('company_id');

        if (!$company_id) {
            return [];
        }

        $employeeDetails = DB::table('employee_details')
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get()
            ->map(function ($item) {
                return (array) $item; 
            })
            ->toArray();

        return $employeeDetails; 
    }
}
