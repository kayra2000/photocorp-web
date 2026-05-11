<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\PackageService;
use App\Models\MasterPackageLogs;
use App\Models\Quotation;
use App\Models\QuotationService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class PackageController extends Controller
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
        return response()->json(Package::where('status', 1)->where('company_id', $company_id)->get(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */

   public function store(Request $request)
    {
        $request->validate([
            'package_name' => 'required',
            'package_type' => 'required|in:Event,Ceremony',
        ]);


        // if ($request->package_type === 'Event') {
        //     $request->validate([
        //         'ceremony_name' => 'required|array',
        //         'ceremony_name.*' => 'required|integer',
        //         'services' => 'required|array',
        //         'services.*' => 'required|integer',
        //         'qty' => 'required|array',
        //         'qty.*' => 'required|numeric|min:1',
        //     ]);
        // } else if ($request->package_type === 'Ceremony') {
        //     $request->validate([
        //         'ceremony_name' => 'required|array',
        //         'ceremony_name.*' => 'required|integer',
        //         'services' => 'required|array',
        //         'services.*' => 'required|integer',
        //         'qty' => 'required|array',
        //         'qty.*' => 'required|numeric|min:1',
        //         'price' => 'required|array',
        //         'price.*' => 'required|numeric|min:0',
        //     ]);
        // }

        if ($request->package_type === 'Event') {
            $request->validate([
                'ceremony_name' => 'required|array|min:1',
                'ceremony_name.*' => 'required|integer',
                'services' => 'required|array|min:1',
                'services.*' => 'required|integer',
                'qty' => 'required|array|min:1',
                'qty.*' => 'required|numeric|min:1',
            ], [
                'qty.*.required' => 'The team members field is required for all services.',
                'qty.*.min' => 'The team members must be at least 1.',
            ]);
        } else if ($request->package_type === 'Ceremony') {
            $request->validate([
                'ceremony_name' => 'required|array|min:1',
                'ceremony_name.*' => 'required|integer',
                'services' => 'required|array|min:1',
                'services.*' => 'required|integer',
                'qty' => 'required|array|min:1',
                'qty.*' => 'required|numeric|min:1',
                'price' => 'required|array|min:1',
                'price.*' => 'required|numeric|min:0',
            ], [
                'qty.*.required' => 'The team members field is required for all services.',
                'qty.*.min' => 'The team members must be at least 1.',
            ]);
        }

        // if ($validator->fails()) {
        //     return response()->json(['errors' => $validator->errors()], 422);
        // }



        $package = Package::create([
            'company_id'    => $request->company_id,
            'package_name'  => $request->package_name,
            'package_type'  => $request->package_type,
            'event_name'    => $request->event_name,
            'charges'       => $request->charges,

            'album_type'    => $request->album_type,
            'no_of_sheets'  => $request->no_of_sheets,
            'photo_print_no' => $request->photo_print_no,
            'media_print'   => $request->media_print,
            'no_of_photos'  => $request->no_of_photos,
            'post_production_remarks' => $request->post_production_remarks,
            'cover_type'    => $request->cover_type,
            'photo_print_size' => $request->photo_print_size,
            'highlight' => $request->highlight,
            'teaser' => $request->teaser,
            'full_movie' => $request->full_movie,
            'reel' => $request->reel,
            'e_invitation_card' => $request->e_invitation_card,
            'pen_drive' => $request->pen_drive,
            'grand_total'   => $request->package_type === 'Ceremony' ? $request->grand_total : null,
            'created_by' => Auth::user()->id,
        ]);



        foreach ($request->services as $index => $service) {
            $data = [
                'package_id'    => $package->id,
                'company_id'    => $request->company_id,
                'package_type'  => $request->package_type,
                'ceremony_name' => $request->ceremony_name[$index] ?? null,
                'services'      => $service,
                'qty'           => $request->qty[$index] ?? 1,
                'created_by' => Auth::user()->id,
                'price'         => $request->package_type === 'Ceremony' ? ($request->price[$index] ?? 0) : null,
                'total'         => $request->package_type === 'Ceremony' ? ($request->total[$index] ?? 0) : null,

            ];

            PackageService::create($data);
        }

        return response()->json(['message' => 'Packages Data saved successfully', 'data' => $data], 200);
    }

    /**
     * Display the specified resource.
     */
    // public function show($id)
    // {
    //     return response()->json(['message' => 'Package show', 'id' => $id], 200);
    // }

    /**
     * Update the specified resource in storage.
     */
    public function getPackageEdit(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');

        $package = Package::with([
            'event',
            'getPackageServices.ceremony',
            'getPackageServices.service',
            'AlbumType',
            'CoverType',
            'MediaPrint',
            'PhotoPrintSize'
        ])
            ->where('id', $id)
            ->where('company_id', $company_id)
            ->first();

        return response()->json($package);
    }


    public function update(Request $request, $id)
    {
        $package = Package::find($id);
        if (!$package) {
            return response()->json(['message' => 'Package not found'], 404);
        }

        // ✅ Old data ko log me save karo (before update)
        $logData = $package->toArray();
        $logData['tbl_master_packageId'] = $package->id;
        MasterPackageLogs::create($logData);

        // ✅ Validation
        $request->validate([
            'package_name' => 'required',
            'package_type' => 'required|in:Event,Ceremony',
        ]);

        if ($request->package_type === 'Event') {
            $request->validate([
                'ceremony_name' => 'required|array',
                'ceremony_name.*' => 'required|integer',
                'services' => 'required|array',
                'services.*' => 'required|integer',
                'qty' => 'required|array',
                'qty.*' => 'required|numeric|min:1',
            ]);
        } else if ($request->package_type === 'Ceremony') {
            $request->validate([
                'ceremony_name' => 'required|array',
                'ceremony_name.*' => 'required|integer',
                'services' => 'required|array',
                'services.*' => 'required|integer',
                'qty' => 'required|array',
                'qty.*' => 'required|numeric|min:1',
                'price' => 'required|array',
                'price.*' => 'required|numeric|min:0',
            ]);
        }

        // ✅ Update main package
        $package->update([
            'company_id'    => $request->company_id,
            'package_name'  => $request->package_name,
            'package_type'  => $request->package_type,
            'event_name'    => $request->event_name,
            'charges'       => $request->charges,
            'album_type'    => $request->album_type,
            'no_of_sheets'  => $request->no_of_sheets,
            'photo_print_no' => $request->photo_print_no,
            'media_print'   => $request->media_print,
            'no_of_photos'  => $request->no_of_photos,
            'post_production_remarks' => $request->post_production_remarks,
            'cover_type'    => $request->cover_type,
            'photo_print_size' => $request->photo_print_size,
            'highlight' => $request->highlight,
            'teaser' => $request->teaser,
            'full_movie' => $request->full_movie,
            'reel' => $request->reel,
            'e_invitation_card' => $request->e_invitation_card,
            'pen_drive' => $request->pen_drive,
            'grand_total'   => $request->package_type === 'Ceremony' ? $request->grand_total : null,
            'updated_by' => Auth::user()->id,
        ]);

        // ✅ Package services update
        $existingServices = PackageService::where('package_id', $package->id)->get()->keyBy('id');
        $receivedIds = $request->service_ids ?? [];

        foreach ($request->services as $index => $service) {
            $serviceId = $receivedIds[$index] ?? null;

            $data = [
                'package_id'    => $package->id,
                'company_id'    => $request->company_id,
                'package_type'  => $request->package_type,
                'ceremony_name' => $request->ceremony_name[$index] ?? null,
                'services'      => $service,
                'qty'           => $request->qty[$index] ?? 1,
                'updated_by'    => Auth::user()->id,
                'price'         => $request->package_type === 'Ceremony' ? ($request->price[$index] ?? 0) : null,
                'total'         => $request->package_type === 'Ceremony' ? ($request->total[$index] ?? 0) : null,
            ];

            if ($serviceId && isset($existingServices[$serviceId])) {
                $existingServices[$serviceId]->update($data);
                unset($existingServices[$serviceId]);
            } else {
                $data['created_by'] = Auth::user()->id;
                PackageService::create($data);
            }
        }

        foreach ($existingServices as $oldService) {
            $oldService->delete();
        }

        return response()->json(['message' => 'Package updated successfully', 'data' => $package], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        return response()->json(['message' => 'Package destroy', 'id' => $id], 200);
    }



     public function getQuotationPackageDetails(Request $request, $name)
    {
        $company_id = $request->header('X-Company-ID');
        $quotationId = $request->query('quotation_id'); // Get quotation_id from query parameter

        $quotation = Quotation::where('package_name', $name)
            ->where('company_id', $company_id);

        // If quotation_id is provided, filter by it
        if ($quotationId) {
            $quotation = $quotation->where('id', $quotationId)->first();
        } else {
            $quotation = $quotation->first();
        }

        if ($quotation) {
            $quotationServices = QuotationService::where('quotation_id', $quotation->id)->get();
            return response()->json([
                'success' => true,
                'quotation' => $quotation,
                'quotation_services' => $quotationServices
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Quotation not found for the given package name'
            ]);
        }

    }


     public function getPackageDetails(Request $request, $name)
    {
        $company_id = $request->header('X-Company-ID');
        $package = Package::with([
            'event',
            'getPackageServices.ceremony',
            'getPackageServices.service',
            'AlbumType',
            'CoverType',
            'MediaPrint',
            'PhotoPrintSize'
        ])
            ->where('package_name', $name)
            ->where('company_id', $company_id)
            ->get();

        if ($package->isNotEmpty()) {
            return response()->json([
                'success' => true,
                'package' => $package
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Package not found'
            ]);
        }
    }
}
