<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssetCategory;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AssetCategoryController extends Controller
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
            $categories = AssetCategory::whereIn('status', ['Active', 'Inactive'])->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        } else {
            $categories = AssetCategory::where('status', 'Active')->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        }
        return response()->json($categories, 200);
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
        $category = AssetCategory::create($data);
        return response()->json(['message' => 'Asset Category Created Successfully', 'data' => $category], 200);
    }

    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $category = AssetCategory::where('id', $id)->where('company_id', $company_id)->first();
        if (!$category) {
            return response()->json(['message' => 'Asset Category not found'], 404);
        }
        return response()->json($category, 200);
    }

    public function update(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $category = AssetCategory::where('id', $id)->where('company_id', $company_id)->first();
        if (!$category) {
            return response()->json(['message' => 'Asset Category not found'], 404);
        }
        $data = $request->all();
        $data['updated_by'] = Auth::user()->id;
        $category->update($data);
        return response()->json(['message' => 'Asset Category updated successfully', 'data' => $category], 200);
    }

    public function destroy(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $category = AssetCategory::where('id', $id)->where('company_id', $company_id)->first();
        if (!$category) {
            return response()->json(['message' => 'Asset Category not found'], 404);
        }

        $category->status = 'Deleted';
        $category->deleted_by = Auth::user()->id;
        $category->save();
        $category->delete();

        return response()->json(['message' => 'Asset Category deleted successfully'], 200);
    }
}
