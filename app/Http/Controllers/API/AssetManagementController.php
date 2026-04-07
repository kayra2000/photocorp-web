<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AssetManagementController extends BaseApiController
{
    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }

    public function index(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Asset Master Create';
        return view('api.assetManagement.index', compact('breadcrumbTitle', 'company_id'));
    }

    public function report(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Asset Report';
        return view('api.assetManagement.report', compact('breadcrumbTitle', 'company_id'));
    }

    public function returnReport(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Return Detail Report';
        return view('api.assetManagement.returnReport', compact('breadcrumbTitle', 'company_id'));
    }
}
