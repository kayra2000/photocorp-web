<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssetReturn;

class AssetReturnController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    public function index(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $search = $request->query('search');

        $query = AssetReturn::with(['asset.category', 'asset.type'])
            ->where('company_id', $company_id)
            ->whereIn('status', ['Active', '1'])
            ->orderBy('id', 'DESC');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('returned_by', 'LIKE', "%{$search}%")
                    ->orWhere('received_by', 'LIKE', "%{$search}%")
                    ->orWhereHas('asset', function ($aq) use ($search) {
                        $aq->where('asset_description', 'LIKE', "%{$search}%")
                            ->orWhereHas('category', function ($cq) use ($search) {
                                $cq->where('name', 'LIKE', "%{$search}%");
                            });
                    });
            });
        }

        $returns = $query->get();

        $returns = $returns->map(function ($ret) {
            $ret->asset_category = $ret->asset->category ? $ret->asset->category->name : $ret->asset->asset_category;
            $ret->asset_description = $ret->asset->asset_description;
            $ret->issued_quantity = $ret->asset->issued_quantity;
            return $ret;
        });

        return response()->json($returns, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:asset_masters,id',
            'return_qty' => 'required|numeric|min:1',
            'return_date' => 'required|date',
            'returned_by' => 'required|string',
            'received_by' => 'required|string',
        ]);

        $company_id = $request->header('X-Company-ID');
        
        // Validation: Cannot return more than issued/balance
        $asset = \App\Models\AssetMaster::withSum('returns', 'return_qty')->findOrFail($request->asset_id);
        $totalReturned = $asset->returns_sum_return_qty ?? 0;
        $balance = $asset->issued_quantity - $totalReturned;

        if ($request->return_qty > $balance) {
            return response()->json([
                'message' => "Validation Error: Return Quantity ({$request->return_qty}) cannot be greater than Balance Quantity ({$balance})."
            ], 422);
        }

        $assetReturn = new AssetReturn();
        $assetReturn->asset_id = $request->asset_id;
        $assetReturn->company_id = $company_id;
        $assetReturn->return_qty = $request->return_qty;
        $assetReturn->return_date = $request->return_date;
        $assetReturn->returned_by = $request->returned_by;
        $assetReturn->received_by = $request->received_by;
        $assetReturn->remark = $request->remark;
        $assetReturn->status = 'Active';
        $assetReturn->created_by = auth()->id();
        $assetReturn->save();

        return response()->json(['message' => 'Asset Return logged successfully!', 'data' => $assetReturn], 201);
    }
}
