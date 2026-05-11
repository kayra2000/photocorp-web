<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AlbumType;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class AlbumTypeController extends Controller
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
            $albumType = AlbumType::whereIn('status', [0, 1])->where('company_id',$company_id)->orderBy('id', 'DESC')->get();
        } else {
            $albumType = AlbumType::where('status', 1)->where('company_id',$company_id)->orderBy('id', 'DESC')->get();
        }
        return response()->json($albumType, 200);
    }




    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'size' => 'required',
            'status' => 'required',
            'company_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $request->merge(['created_by' => Auth::user()->id]);
        $albumType = AlbumType::create($request->all());
        return response()->json(['message' => 'AlbumType Create Successfully', 'data' => $albumType], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $isAdmin = $request->query('admin') === 'true';
        $query = AlbumType::where('id', $id)->where('company_id',$company_id);
        if (!$isAdmin) {
            $query->where('status', 1);
        }
        $albumType = $query->first();
        if (!$albumType) {
            return response()->json(['message' => 'AlbumType not found'], 404);
        }
        return response()->json($albumType, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
       $company_id = $request->header('X-Company-ID');
        $albumType = AlbumType::where('id', $id)->where('company_id',$company_id)->first();
        if (!$albumType) {
            return response()->json(['message' => 'AlbumType not found'], 404);
        }
        $request->merge(['updated_by' => Auth::user()->id]);
        $albumType->update($request->all());
        return response()->json(['message' => 'AlbumType updated successfully', 'data' => $albumType], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,$id)
    {
       $company_id = $request->header('X-Company-ID');
        $albumType = AlbumType::find($id);
        if (!$albumType) {
            return response()->json(['message' => 'AlbumType not found'], 404);
        }

        $albumType->status = 2;
        $albumType->deleted_by = Auth::user()->id;
        $albumType->save();

        $albumType->delete();

        return response()->json(['message' => 'AlbumType marked as inactive and deleted successfully'], 200);
    }

    public function getNonDeletedAlbumTypes(Request $request)
    {
       $company_id = $request->header('X-Company-ID');
        return response()->json(AlbumType::where('status', '!=', 2)->where('company_id',$company_id)->get(), 200);
    }
}
