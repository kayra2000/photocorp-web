<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MediaPrint;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class MediaPrintController extends Controller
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
            $data = MediaPrint::whereIn('status', [0, 1])->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        } else {
            $data = MediaPrint::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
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
            'status' => 'required',
            'company_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $request->merge(['created_by' => Auth::user()->id]);
        $mediaPrint = MediaPrint::create($request->all());
        return response()->json(['message' => 'MediaPrint Create Successfully', 'data' => $mediaPrint], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID'); 
        $isAdmin = $request->query('admin') === 'true';
        $query = MediaPrint::where('id', $id)->where('company_id', $company_id);
        if (!$isAdmin) {
            $query->where('status', 1);
        }
        $mediaPrint = $query->first();

        if (!$mediaPrint) {
            return response()->json(['message' => 'MediaPrint not found'], 404);
        }
        return response()->json($mediaPrint, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $mediaPrint = MediaPrint::find($id);
        if (!$mediaPrint) {
            return response()->json(['message' => 'MediaPrint not found'], 404);
        }
        $request->merge(['updated_by' => Auth::user()->id]);
        $mediaPrint->update($request->all());
        return response()->json(['message' => 'MediaPrint updated successfully', 'data' => $mediaPrint], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $mediaPrint = MediaPrint::find($id);
        if (!$mediaPrint) {
            return response()->json(['message' => 'MediaPrint not found'], 404);
        }

        $mediaPrint->status = 2;
        $mediaPrint->deleted_by = Auth::user()->id;
        $mediaPrint->save();

        $mediaPrint->delete();

        return response()->json(['message' => 'MediaPrint marked as inactive and deleted successfully'], 200);
    }

    public function getNonDeletedMediaPrints(Request $request)
    {
        $company_id = $request->header('X-Company-ID'); 
        return response()->json(MediaPrint::where('status', '!=', 2)->where('company_id', $company_id)->get(), 200);
    }
}
