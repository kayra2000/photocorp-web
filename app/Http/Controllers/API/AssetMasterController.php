<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssetMaster;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AssetMasterController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    public function index(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $isAdmin = $request->query('admin') === 'true';
        $search = $request->query('search');

        $query = AssetMaster::with(['category', 'type'])
            ->withCount('returns')
            ->withSum('returns', 'return_qty')
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC');

        if ($isAdmin) {
            $query->whereIn('status', ['Active', 'Inactive', '1', '0']);
        } else {
            $query->whereIn('status', ['Active', '1']);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('asset_description', 'LIKE', "%{$search}%")
                    ->orWhere('issued_to_name', 'LIKE', "%{$search}%")
                    ->orWhereHas('category', function ($cq) use ($search) {
                        $cq->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('type', function ($tq) use ($search) {
                        $tq->where('name', 'LIKE', "%{$search}%");
                    });
            });
        }

        $assets = $query->get();

        $data = $assets->map(function ($asset) {
            return [
                'id' => $asset->id,
                'asset_category' => $asset->asset_category,
                'asset_type' => $asset->asset_type,
                'asset_category_name' => $asset->category ? $asset->category->name : $asset->asset_category,
                'asset_type_name' => $asset->type ? $asset->type->name : $asset->asset_type,
                'asset_description' => $asset->asset_description,
                'value' => $asset->value,
                'issued_to_name' => $asset->issued_to_name,
                'issued_quantity' => $asset->issued_quantity,
                'returns_sum_return_qty' => (int)($asset->returns_sum_return_qty ?? 0),
                'balance_qty' => (int)$asset->issued_quantity - (int)($asset->returns_sum_return_qty ?? 0),
                'status' => $asset->status,
                'returns' => $asset->returns
            ];
        });
        return response()->json($data, 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_id' => 'required',
            'asset_category' => 'required',
            'asset_type' => 'required',
            'asset_description' => 'required',
            'issued_to_name' => 'required',
            'issued_date' => 'required',
            'issued_quantity' => 'required',
            'issued_by' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->except('attachment');
        
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/assets'), $fileName);
            $data['attachment'] = 'uploads/assets/' . $fileName;
        }

        $data['created_by'] = Auth::user()->id;
        $asset = AssetMaster::create($data);
        return response()->json(['message' => 'Asset Master Created Successfully', 'data' => $asset], 200);
    }

    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $isAdmin = $request->query('admin') === 'true';
        $query = AssetMaster::where('id', $id)->where('company_id', $company_id);
        if (!$isAdmin) {
            $query->whereIn('status', ['Active', '1']);
        }
        $asset = $query->with(['category', 'type', 'returns'])->withSum('returns', 'return_qty')->first();
        if (!$asset) {
            return response()->json(['message' => 'Asset Master not found'], 404);
        }
        
        $asset->returns_sum_return_qty = (int)$asset->returns_sum_return_qty;
        $asset->balance_qty = (int)$asset->issued_quantity - $asset->returns_sum_return_qty;
        $asset->asset_category_name = $asset->category ? $asset->category->name : $asset->asset_category;
        $asset->asset_type_name = $asset->type ? $asset->type->name : $asset->asset_type;
        
        return response()->json($asset, 200);
    }

    public function update(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $asset = AssetMaster::where('id', $id)->where('company_id', $company_id)->first();
        if (!$asset) {
            return response()->json(['message' => 'Asset Master not found'], 404);
        }
        
        $data = $request->except('attachment');
        
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/assets'), $fileName);
            $data['attachment'] = 'uploads/assets/' . $fileName;
        }

        $data['updated_by'] = Auth::user()->id;
        $asset->update($data);
        return response()->json(['message' => 'Asset Master updated successfully', 'data' => $asset], 200);
    }

    public function destroy(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $asset = AssetMaster::where('id', $id)->where('company_id', $company_id)->first();
        if (!$asset) {
            return response()->json(['message' => 'Asset Master not found'], 404);
        }

        $asset->status = 'Deleted'; 
        $asset->deleted_by = Auth::user()->id;
        $asset->save();

        $asset->delete();

        return response()->json(['message' => 'Asset Master marked as inactive and deleted successfully'], 200);
    }

    public function getNonDeletedAssetMasters(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $assets = AssetMaster::withCount('returns')
            ->withSum('returns', 'return_qty')
            ->whereNotIn('status', ['Deleted', '2'])
            ->where('company_id', $company_id)
            ->get()
            ->map(function ($asset) {
                $asset->returns_sum_return_qty = (int)$asset->returns_sum_return_qty;
                $asset->balance_qty = (int)$asset->issued_quantity - $asset->returns_sum_return_qty;
                return $asset;
            });
        return response()->json($assets, 200);
    }
}