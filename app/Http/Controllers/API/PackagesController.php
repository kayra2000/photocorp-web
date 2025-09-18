<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use App\Helpers\MasterHelper;
use App\Models\Package;



// class PackagesController extends Controller
class PackagesController extends BaseApiController
{
    public function __construct()
    {
        parent::__construct();
        $this->middleware('check.jwt');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Packages';
        $packages = $this->getPackages();

        $events = MasterHelper::event_master($company_id);

        $ceremoniesData = MasterHelper::ceremony_master($company_id);


        $selectedCeremonies = [];

        $services = MasterHelper::service_master($company_id);


        $albumtypesData = MasterHelper::album_master($company_id);

        $mediaprintsData = MasterHelper::media_master($company_id);

        $covertypesData = MasterHelper::cover_type($company_id);

        $photoprint_sizeData = MasterHelper::photo_print_size($company_id);


        if ($id) {
            $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/packages/{$id}");
            if ($response->successful()) {
                $package = $response->json();

                return view('api.servicesMaster.packages.index', compact('package', 'breadcrumbTitle', 'company_id'));
            } else {

                return redirect()->route('api.servicesMaster.packages.index')->withErrors('Customer not found or API error.');
            }
        }

        return view('api.servicesMaster.packages.index', compact(
            'packages',
            'selectedCeremonies',
            'breadcrumbTitle',
            'events',
            'services',
            'ceremoniesData',
            'company_id',
            'albumtypesData',
            'mediaprintsData',
            'covertypesData',
            'photoprint_sizeData'
        ));
    }

    public function getPackages()
    {
        $company_id = session('company_id');
        return Package::where('status', 1)->where('company_id', $company_id)->get();
    }


    public function packageEdit(Request $request, $id = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Packages';
        $packages = $this->getPackages();
        $events = MasterHelper::event_master($company_id);

        $ceremoniesData = MasterHelper::ceremony_master($company_id);


        $selectedCeremonies = [];

        $services = MasterHelper::service_master($company_id);


        $albumtypesData = MasterHelper::album_master($company_id);

        $mediaprintsData = MasterHelper::media_master($company_id);

        $covertypesData = MasterHelper::cover_type($company_id);

        $photoprint_sizeData = MasterHelper::photo_print_size($company_id);

        $packagesEditData = Http::withToken($this->jwtToken)->withHeaders($this->headers)->get($this->apiBaseUrl . "/packages/edit/{$id}");
        $packagesGetEditData = $packagesEditData->json();

        // dd($packagesGetEditData);

        return view('api.servicesMaster.packages.index', compact(
            'packages',
            'selectedCeremonies',
            'breadcrumbTitle',
            'events',
            'services',
            'ceremoniesData',
            'company_id',
            'albumtypesData',
            'mediaprintsData',
            'covertypesData',
            'photoprint_sizeData',
            'packagesGetEditData'
        ));
    }
    /**
     * Show the form for creating a new resource.
     */
}
