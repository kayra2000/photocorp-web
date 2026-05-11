<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SourceEnquiry;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;



class SourceEnquiryController extends Controller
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
            $data = SourceEnquiry::whereIn('status', [0, 1])->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        } else {
            $data = SourceEnquiry::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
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
            'commission' => 'nullable',
            'status' => 'required',
            'company_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $request->merge(['created_by' => Auth::user()->id]);
        $sourceEnquiry = SourceEnquiry::create($request->all());
        return response()->json(['message' => 'SourceEnquiry Create Successfully', 'data' => $sourceEnquiry], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $isAdmin = $request->query('admin') === 'true';
        $query = SourceEnquiry::where('id', $id)->where('company_id', $company_id);
        if (!$isAdmin) {
            $query->where('status', 1);
        }
        $sourceEnquiry = $query->first();
        if (!$sourceEnquiry) {
            return response()->json(['message' => 'SourceEnquiry not found'], 404);
        }
        return response()->json($sourceEnquiry, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $sourceEnquiry = SourceEnquiry::find($id);
        if (!$sourceEnquiry) {
            return response()->json(['message' => 'SourceEnquiry not found'], 404);
        }
        $request->merge(['updated_by' => Auth::user()->id]);
        $sourceEnquiry->update($request->all());
        return response()->json(['message' => 'SourceEnquiry updated successfully', 'data' => $sourceEnquiry], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $sourceEnquiry = SourceEnquiry::find($id);
        if (!$sourceEnquiry) {
            return response()->json(['message' => 'SourceEnquiry not found'], 404);
        }

        $sourceEnquiry->status = 2;
        $sourceEnquiry->deleted_by = Auth::user()->id;
        $sourceEnquiry->save();

        $sourceEnquiry->delete();

        return response()->json(['message' => 'SourceEnquiry marked as inactive and deleted successfully'], 200);
    }

    public function getNonDeletedSourceEnquiry(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        return response()->json(SourceEnquiry::where('status', '!=', 2)->where('company_id', $company_id)->get(), 200);
    }
}
