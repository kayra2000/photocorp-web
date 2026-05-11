<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CoverType;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class CoverTypeController extends Controller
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
            $coverType = CoverType::whereIn('status', [0, 1])->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        } else {
            $coverType = CoverType::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        }
        return response()->json($coverType, 200);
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
        $coverType = CoverType::create($request->all());
        return response()->json(['message' => 'CoverType Create Successfully', 'data' => $coverType], 201);
    }

    /**
     * Display the specified resource.
     */



    public function show(Request $request, $id)
    {
       $company_id = $request->header('X-Company-ID');
        $isAdmin = $request->query('admin') === 'true';
        $query = CoverType::where('id', $id)->where('company_id', $company_id);
        if (!$isAdmin) {
            $query->where('status', 1);
        }
        $coverType = $query->first();

        if (!$coverType) {
            return response()->json(['message' => 'CoverType not found'], 404);
        }
        return response()->json($coverType, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
         $company_id = $request->header('X-Company-ID');
        $coverType = CoverType::where('id',$id)->where('company_id', $company_id)->first();
        if (!$coverType) {
            return response()->json(['message' => 'CoverType not found'], 404);
        }
        $request->merge(['updated_by' => Auth::user()->id]);
        $coverType->update($request->all());
        return response()->json(['message' => 'CoverType updated successfully', 'data' => $coverType], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $coverType = CoverType::where('id',$id)->where('company_id', $company_id)->first();
        if (!$coverType) {
            return response()->json(['message' => 'CoverType not found'], 404);
        }

        $coverType->status = 2;
        $coverType->deleted_by = Auth::user()->id;
        $coverType->save();

        $coverType->delete();

        return response()->json(['message' => 'CoverType marked as inactive and deleted successfully'], 200);
    }

    public function getNonDeletedCoverTypes(Request $request)
    {
       $company_id = $request->header('X-Company-ID');
        return response()->json(CoverType::where('status', '!=', 2)->where('company_id', $company_id)->get(), 200);
    }
}
