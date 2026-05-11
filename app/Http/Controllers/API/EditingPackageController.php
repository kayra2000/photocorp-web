<?php

namespace App\Http\Controllers\API;
namespace App\Http\Controllers\API;


use App\Http\Controllers\Controller;
use App\Models\EditingPackage;
use App\Models\EditingPackageDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class EditingPackageController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    public function index(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $editingPackages = EditingPackage::with('details.getServiceName')
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->orderby('created_at', 'desc')
            ->get();
        if ($editingPackages->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No editing packages found for this company.'
            ], 404);
        }

        return response()->json($editingPackages, 200);
    }


    public function show($id)
    {
        $editingPackages = EditingPackage::find($id);

        if (!$editingPackages) {
            return response()->json([
                'status' => 'error',
                'message' => 'Editing package not found.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $editingPackages
        ], 200);
    }


    public function store(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'grand_total' => 'required|numeric',
            'service_name' => 'required|array',
            'rate' => 'required|array',
            'quantity' => 'required|array',
            'total' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $editingPackage = EditingPackage::create([
            'company_id' => $company_id,
            'title' => $request->title,
            'grand_total' => $request->grand_total,
            'created_by' => Auth::user()->id
        ]);

        //Insert Packages Details
        $details = [];
        foreach ($request->service_name as $index => $serviceName) {
            $details[] = [
                'editing_package_id' => $editingPackage->id,
                'company_id' => $company_id,
                'service_name' => $serviceName,
                'rate' => $request->rate[$index] ?? 0,
                'quantity' => $request->quantity[$index] ?? 0,
                'total' => $request->total[$index],
                'created_by' => Auth::user()->id,
                'created_at' => now(),
                'updated_at' => now(),

            ];
        }

        // Bulk insert details
        EditingPackageDetail::insert($details);


        return response()->json([
            'status' => 'success',
            'message' => 'Editing package and its services created successfully',
            'data'    => [
            'package' => $editingPackage,
            'details' => $details
        ]
        ], 201);
    }



    public function update(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');

        $editingPackage = EditingPackage::where('id', $id)
            ->where('company_id', $company_id)
            ->first();

        if (!$editingPackage) {
            return response()->json([
                'status' => 'error',
                'message' => 'Editing package not found.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 400);
        }

        $editingPackage->update([
            'title' => $request->title,
            'updated_by' => Auth::user()->id
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Editing package updated successfully.',
            'data' => $editingPackage
        ], 200);
    }
}
