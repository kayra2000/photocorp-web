<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PhotoPrintSize;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class PhotoPrintSizeController extends Controller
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
            $data = PhotoPrintSize::whereIn('status', [0, 1])->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        } else {
            $data = PhotoPrintSize::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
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
        $photoPrintSize = PhotoPrintSize::create($request->all());
        return response()->json(['message' => 'PhotoPrintSize Create Successfully', 'data' => $photoPrintSize], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $isAdmin = $request->query('admin') === 'true';
        $query = PhotoPrintSize::where('id', $id)->where('company_id', $company_id);
        if (!$isAdmin) {
            $query->where('status', 1);
        }
        $photoPrintSize = $query->first();
        if (!$photoPrintSize) {
            return response()->json(['message' => 'PhotoPrintSize not found'], 404);
        }
        return response()->json($photoPrintSize, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $photoPrintSize = PhotoPrintSize::find($id);
        // dd($photoPrintSize);
        if (!$photoPrintSize) {
            return response()->json(['message' => 'PhotoPrintSize not found'], 404);
        }
        $request->merge(['updated_by' => Auth::user()->id]);
        $photoPrintSize->update($request->all());
        return response()->json(['message' => 'PhotoPrintSize updated successfully', 'data' => $photoPrintSize], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $photoPrintSize = PhotoPrintSize::find($id);
        if (!$photoPrintSize) {
            return response()->json(['message' => 'PhotoPrintSize not found'], 404);
        }

        $photoPrintSize->status = 2;
        $photoPrintSize->deleted_by = Auth::user()->id;
        $photoPrintSize->save();

        $photoPrintSize->delete();

        return response()->json(['message' => 'PhotoPrintSize marked as inactive and deleted successfully'], 200);
    }

    public function getNonDeletedPhotoPrintSize(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        return response()->json(PhotoPrintSize::where('status', '!=', 2)->where('company_id', $company_id)->get(), 200);
    }
}
