<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class ServiceController extends Controller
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
        $isAdmin = $request->query('admin') === 'true';

        if ($isAdmin) {
            $data = Service::whereIn('status', [0, 1])->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        } else {
            $data = Service::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        }

        return response()->json($data, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'charges' => 'required|numeric|min:0',
            'status' => 'required',
            'company_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $request->merge(['created_by' => Auth::user()->id]);
        $service = Service::create($request->all());
        return response()->json(['message' => 'Service Create Successfully', 'data' => $service], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $isAdmin = $request->query('admin') === 'true';
        $query = Service::where('id', $id)->where('company_id', $company_id);
        if (!$isAdmin) {
            $query->where('status', 1);
        }
        $service = $query->first();
        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }
        return response()->json($service, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $service = Service::find($id);
        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }
        $request->merge(['updated_by' => Auth::user()->id]);
        $service->update($request->all());
        return response()->json(['message' => 'Service updated successfully', 'data' => $service], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $service = Service::find($id);
        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }

        $service->status = 2;
        $service->deleted_by = Auth::user()->id;
        $service->save();

        $service->delete();

        return response()->json(['message' => 'Service marked as inactive and deleted successfully'], 200);
    }

    public function getNonDeletedServices(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        return response()->json(Service::where('status', '!=', 2)->where('company_id', $company_id)->get(), 200);
    }
}
