<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssetType;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AssetTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    public function index(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $isAdmin = $request->query('admin') === 'true';
        if ($isAdmin) {
            $types = AssetType::whereIn('status', ['Active', 'Inactive'])->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        } else {
            $types = AssetType::where('status', 'Active')->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        }
        return response()->json($types, 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'company_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $data = $request->all();
        $data['created_by'] = Auth::user()->id;
        $type = AssetType::create($data);
        return response()->json(['message' => 'Asset Type Created Successfully', 'data' => $type], 200);
    }

    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $type = AssetType::where('id', $id)->where('company_id', $company_id)->first();
        if (!$type) {
            return response()->json(['message' => 'Asset Type not found'], 404);
        }
        return response()->json($type, 200);
    }

    public function update(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $type = AssetType::where('id', $id)->where('company_id', $company_id)->first();
        if (!$type) {
            return response()->json(['message' => 'Asset Type not found'], 404);
        }
        $data = $request->all();
        $data['updated_by'] = Auth::user()->id;
        $type->update($data);
        return response()->json(['message' => 'Asset Type updated successfully', 'data' => $type], 200);
    }

    public function destroy(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $type = AssetType::where('id', $id)->where('company_id', $company_id)->first();
        if (!$type) {
            return response()->json(['message' => 'Asset Type not found'], 404);
        }

        $type->status = 'Deleted';
        $type->deleted_by = Auth::user()->id;
        $type->save();
        $type->delete();

        return response()->json(['message' => 'Asset Type deleted successfully'], 200);
    }
}
