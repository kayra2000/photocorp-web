<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Remark;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class RemarkController extends Controller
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
        return response()->json(Remark::where('status', 1)->where('company_id', $company_id)->get(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $remark = Remark::where('id', $id)->where('company_id', $company_id)
            ->where('status', 1)
            ->first();
        if (!$remark) {
            return response()->json(['message' => 'Remark not found'], 404);
        }
        return response()->json($remark, 200);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $remark = Remark::find($id);
        if (!$remark) {
            return response()->json(['message' => 'Remark not found'], 404);
        }

        $remark->status = 2;
        $remark->deleted_by = Auth::user()->id;
        $remark->save();

        $remark->delete();

        return response()->json(['message' => 'Remark marked as inactive and deleted successfully'], 200);
    }


    public function storeEnqRemarkDetails(Request $request, $enqId)
    {
        $request->validate([
            'remarks' => 'required',
            'company_id' => 'required',
        ]);

        $remarks = new Remark();
        $remarks->company_id = $request->company_id;
        $remarks->enquiry_id = $enqId;
        $remarks->remarks = $request->remarks;
        $remarks->created_by = auth()->user()->id;
        $remarks->save();

        return response()->json([
            'message' => 'Remark added successfully',
            'remark' => $remarks
        ], 200);
    }

 public function getRemarksByEnquiry(Request $request, $enqId)
    {
        $company_id = $request->header('X-Company-ID');

        if (!$company_id) {
            return response()->json(['error' => 'Missing X-Company-ID header'], 400);
        }

        $remarks = Remark::with('getUserName','getEnquireId')->where('enquiry_id', $enqId)
            ->where('company_id', $company_id)
            ->get();

        return response()->json($remarks);
    }
}
