<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CameraType;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class CameraTypeController extends Controller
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
            $data = CameraType::whereIn('status', [0, 1])->where('company_id',$company_id)->orderBy('id', 'DESC')->get();
        } else {
            $data = CameraType::where('status', 1)->where('company_id',$company_id)->orderBy('id', 'DESC')->get();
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
            'status' => 'required|',
            'company_id' => 'required|'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $request->merge(['created_by' => Auth::user()->id]);
        $cameraType = CameraType::create($request->all());
        return response()->json(['message' => 'CameraType Create Successfully', 'data' => $cameraType], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
       $company_id = $request->header('X-Company-ID');

        $isAdmin = $request->query('admin') === 'true';
        $query = CameraType::where('id', $id)->where('company_id',$company_id);
        if (!$isAdmin) {
            $query->where('status', 1);
        }
        $cameraType = $query->first();
        if (!$cameraType) {
            return response()->json(['message' => 'CameraType not found'], 404);
        }
        return response()->json($cameraType, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
     $company_id = $request->header('X-Company-ID');
     $cameraType = CameraType::where('id', $id)->where('company_id', $company_id)->first();
    if (!$cameraType) {
            return response()->json(['message' => 'CameraType not found'], 404);
        }
        $request->merge(['updated_by' => Auth::user()->id]);

        $cameraType->update($request->all());
        return response()->json(['message' => 'CameraType updated successfully', 'data' => $cameraType], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cameraType = CameraType::find($id);
        if (!$cameraType) {
            return response()->json(['message' => 'CameraType not found'], 404);
        }

        $cameraType->status = 2;
        $cameraType->deleted_by = Auth::user()->id;
        $cameraType->save();

        $cameraType->delete();

        return response()->json(['message' => 'CameraType marked as inactive and deleted successfully'], 200);
    }

    public function getNonDeletedCameraTypes(Request $request)
    {
       $company_id = $request->header('X-Company-ID');

        return response()->json(CameraType::where('status', '!=', 2)->where('company_id',$company_id)->get(), 200);
    }
}
