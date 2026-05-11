<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\MaterialMaster;
use App\Models\MaterialEntry;
use App\Models\ProductMaster;
use App\Models\CounterBookingDetails;
use App\Models\CounterBookingEntry;
use App\Models\CounterCustomerMaster;
use App\Models\CounterPayment;
use App\Models\ProductDetails;
use App\Models\ProductDetailsLog;
use App\Models\MaterialMasterLogs;
use App\Models\ProductMasterLogs;
use Illuminate\Support\Facades\Auth;

class CounterBookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }
    public function materialStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'material_name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:0,1',
            'company_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $lastMaterial = MaterialMaster::orderBy('id', 'desc')->first();
        $nextId = $lastMaterial ? $lastMaterial->id + 1 : 1;
        $materialCode = 'MM' . $nextId;

        $request->merge(['created_by' => auth()->id()]);

        $material = MaterialMaster::create([
            'company_id'     => $request->company_id,
            'material_name'  => $request->material_name,
            'material_code'  => $materialCode,
            'price'          => $request->price,
            'status'         => $request->status,
            'remark'         => $request->remark,
            'created_by'     => $request->created_by,
        ]);

        return response()->json([
            'message' => 'Material created successfully',
            'data'    => $material
        ], 201);
    }
    public function materialUpdate(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');

        $validator = Validator::make($request->all(), [
            'material_name' => 'required|string|max:100',
            'price'         => 'required',
            'status'        => 'required|in:0,1',
            'remark'        => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $material = MaterialMaster::where('id', $id)
            ->where('company_id', $company_id)
            ->first();

        if (!$material) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Material not found'
            ], 404);
        }

        $materialLogData = $material->toArray();
        $materialLogData['tbl_material_id'] = $material->id;
        $materialLogData['created_at'] = now();
        $materialLogData['updated_at'] = now();
        MaterialMasterLogs::create($materialLogData);

        $material->update([
            'material_name' => $request->material_name,
            'price'         => $request->price,
            'status'        => $request->status,
            'remark'        => $request->remark,
            'updated_at'    => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Material updated successfully',
            'data'    => $material
        ], 200);
    }

    public function materialEdit(Request $request, $id = null)
    {
        $company_id = $request->header('X-Company-ID');

        $materialEdit = MaterialMaster::where('company_id', $company_id)
            ->where('id', $id)
            ->first();

        if (!$materialEdit) {
            return response()->json(['message' => 'No material found for this ID.'], 404);
        }

        return response()->json($materialEdit, 200);
    }

    public function materialShow(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $materialEdit = MaterialMaster::where('company_id', $company_id)
            ->orderBy('id', 'desc')
            ->get();

        if ($materialEdit->isEmpty()) {
            return response()->json(['message' => 'No material found for this company.'], 404);
        }

        return response()->json($materialEdit, 200);
    }

    public function productStore(Request $request)
    {
        $company_id = $request->header('X-Company-ID');

        $validator = Validator::make($request->all(), [
            'product_name' => 'required|string|max:255',
            'product_price' => 'required|numeric',
            'grand_total' => 'required|numeric',
            'material_name' => 'required|array',
            'rate' => 'required|array',
            'quantity' => 'required|array',
            'total' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $product = ProductMaster::create([
            'company_id' => $company_id,
            'product_name' => $request->product_name,
            'product_price' => $request->product_price,
            'grand_total' => $request->grand_total,
            'created_by' => Auth::user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $details = [];
        foreach ($request->material_name as $index => $materialName) {
            $details[] = [
                'product_id' => $product->id,
                'company_id' => $company_id,
                'material_name' => $materialName,
                'material_price' => $request->rate[$index] ?? 0,
                'quantity' => $request->quantity[$index] ?? 0,
                'grand_total' => $request->total[$index] ?? 0,
                'created_by' => Auth::user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        ProductDetails::insert($details);

        return response()->json([
            'status' => 'success',
            'message' => 'Product and its materials created successfully',
        ], 201);
    }
    public function productUpdate(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');

        $validator = Validator::make($request->all(), [
            'product_name' => 'required|string|max:255',
            'product_price' => 'required|numeric',
            'grand_total' => 'required|numeric',
            'material_name' => 'required|array',
            'rate' => 'required|array',
            'quantity' => 'required|array',
            'total' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $product = ProductMaster::where('id', $id)
            ->where('company_id', $company_id)
            ->first();

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Product not found'
            ], 404);
        }

        $productLogData = $product->toArray();
        $productLogData['tbl_product_id'] = $product->id;
        $productLogData['created_at'] = now();
        $productLogData['updated_at'] = now();
        ProductMasterLogs::create($productLogData);

        $productDetails = ProductDetails::where('product_id', $product->id)
            ->where('company_id', $company_id)
            ->get();

        foreach ($productDetails as $detail) {
            $detailLogData = $detail->toArray();
            $detailLogData['tbl_productDId'] = $detail->id;
            $detailLogData['created_at'] = now();
            $detailLogData['updated_at'] = now();
            ProductDetailsLog::create($detailLogData);
        }

        $product->update([
            'product_name'  => $request->product_name,
            'product_price' => $request->product_price,
            'grand_total'   => $request->grand_total,
            'updated_at'    => now(),
        ]);

        ProductDetails::where('product_id', $product->id)->delete();

        $details = [];
        foreach ($request->material_name as $index => $materialName) {
            $details[] = [
                'product_id'     => $product->id,
                'company_id'     => $company_id,
                'material_name'  => $materialName,
                'material_price' => $request->rate[$index] ?? 0,
                'quantity'       => $request->quantity[$index] ?? 0,
                'grand_total'    => $request->total[$index] ?? 0,
                'created_by'     => Auth::user()->id,
                'created_at'     => now(),
                'updated_at'     => now(),
            ];
        }

        ProductDetails::insert($details);

        return response()->json([
            'status' => 'success',
            'message' => 'Product updated successfully',
        ], 200);
    }


    public function productEdit(Request $request, $id = null)
    {
        $company_id = $request->header('X-Company-ID');

        $materialEdit = ProductMaster::with('productDetails')->where('company_id', $company_id)
            ->where('id', $id)
            ->first();

        if (!$materialEdit) {
            return response()->json(['message' => 'No material found for this ID.'], 404);
        }

        return response()->json($materialEdit, 200);
    }
    public function productShow(Request $request) {}

    public function entryMaterialStore(Request $request)
    {
        $company_id = $request->header('X-Company-ID');

        $validator = Validator::make($request->all(), [
            'studio_address' => 'required|string|max:100',
            'material_id'    => 'required|array',
            'material_id.*'  => 'required|string|max:100',
            'avl_qty'        => 'nullable|array',
            'avl_qty.*'      => 'nullable|numeric|min:0',
            'new_qty'        => 'required|array',
            'new_qty.*'      => 'required|numeric|min:0',
            'total_qty'      => 'required|array',
            'total_qty.*'    => 'required|numeric|min:0',
            'remark'         => 'nullable|array',
            'remark.*'       => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $savedData = [];

        foreach ($request->material_id as $index => $materialId) {
            $material = MaterialEntry::create([
                'company_id'     => $company_id,
                'studio_address' => $request->studio_address,
                'remark'         => $request->remark[$index] ?? '',
                'material_id'    => $materialId,
                'avl_qty'        => $request->avl_qty[$index] ?? 0,
                'new_qty'        => $request->new_qty[$index] ?? 0,
                'total_qty'      => $request->total_qty[$index] ?? 0,
                'status'         => 1,
                'created_by'     => auth()->id(),
            ]);

            $savedData[] = $material;
        }

        return response()->json([
            'message' => 'Material(s) created successfully',
            'data'    => $savedData
        ], 201);
    }

    public function entryMaterialDamage(Request $request)
    {
        $company_id = $request->header('X-Company-ID');

        $validator = Validator::make($request->all(), [
            'studio_address' => 'required|string|max:100',
            'material_id'    => 'required|array',
            'material_id.*'  => 'required|string|max:100',
            'avl_qty'        => 'required|array',
            'avl_qty.*'      => 'required|numeric|min:0',
            'new_qty'        => 'required|array',
            'new_qty.*'      => 'required|numeric|min:0',
            'total_qty'      => 'required|array',
            'total_qty.*'    => 'required|numeric|min:0',
            'remark'         => 'nullable|array',
            'remark.*'       => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $savedData = [];

        foreach ($request->material_id as $index => $materialId) {
            $material = MaterialEntry::create([
                'company_id'     => $company_id,
                'studio_address' => $request->studio_address,
                'material_id'    => $materialId,
                'avl_qty'        => $request->avl_qty[$index] ?? 0,
                'new_qty'        => $request->new_qty[$index] ?? 0,
                'total_qty'      => $request->total_qty[$index] ?? 0,
                'remark'         => $request->remark[$index] ?? '',
                'status'         => 3,
                'created_by'     => auth()->id(),
            ]);

            $savedData[] = $material;
        }

        return response()->json([
            'message' => 'Material(s) created successfully',
            'data'    => $savedData
        ], 201);
    }

    public function getDataMaterialEntry(Request $request, $id = null, $studioA = null)
    {

        $company_id = $request->header('X-Company-ID');

        $avl_qty = DB::table('material_entry')
            ->where('company_id', $company_id)
            ->where('material_id', $id)
            ->where('studio_address', $studioA)
            ->select(DB::raw("
            SUM(
                CASE 
                    WHEN status = 1 THEN total_qty
                    WHEN status IN (2,3) THEN -total_qty
                    ELSE 0 
                END
            ) as avl_qty
        "))
            ->value('avl_qty');


        return response()->json([
            'status' => true,
            'avl_qty' => $avl_qty ?? 0
        ]);
    }

    public function materialProductId(Request $request, $productId = null)
    {
        $company_id = $request->header('X-Company-Id');

        $materialDetails = ProductDetails::with('materialName', 'productName')
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->where('product_id', $productId)
            ->get();

        if ($materialDetails->isEmpty()) {
            return response()->json(['message' => 'No material found for this product.'], 404);
        }

        $materialIds = $materialDetails->pluck('material_name')->filter();

        $materialQtyDetails = MaterialEntry::where('company_id', $company_id)
            ->whereIn('material_id', $materialIds)
            ->where('status', 1)
            ->get();

        return response()->json([
            'product' => $materialDetails,
            'available_qty' => $materialQtyDetails,
        ], 200);
    }

    public function counterBookingStore(Request $request)
    {
        $company_id = $request->header('X-Company-Id');

        // ✅ Validation
        $validator = Validator::make($request->all(), [
            'customer_name'   => 'required|string|max:255',
            'customer_phone'  => 'required|string|max:15',
            'services'        => 'required|array',
            'services.*'      => 'required|integer',
            'selling'         => 'required|array',
            'selling.*'       => 'nullable|numeric',
            'buy_price'       => 'required|array',
            'buy_price.*'     => 'nullable|numeric',
            'quantity'        => 'required|array',
            'quantity.*'      => 'required|numeric',
            'total_amount'    => 'required|array',
            'total_amount.*'  => 'required|numeric',
            'grandTotal'      => 'required|numeric',
            'finalTotal'      => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // ✅ Customer create only if not exists
        if (empty($request->customer_id)) {
            $customer = CounterCustomerMaster::create([
                'company_id'    => $company_id,
                'customer_name' => $request->customer_name,
                'mobile_no'     => $request->customer_phone,
                'email'         => $request->email_id,
                'created_by'    => Auth::id(),
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
            $customerId = $customer->id;
        } else {
            $customerId = $request->customer_id;
        }

        $totalAmount = array_sum($request->total_amount);

        // ✅ Booking entry
        $booking = CounterBookingEntry::create([
            'company_id'     => $company_id,
            'customer_id'    => $customerId,
            'counter_id'     => $request->counter_id,
            'studio_address' => $request->studio_address,
            'total_amount'   => $totalAmount,
            'discount'       => $request->discount,
            'advance'        => $request->advance,
            'grand_total'    => $request->grandTotal,
            'final_total'    => $request->finalTotal,
            'created_by'     => Auth::id(),
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        // ✅ Payment entry only if advance is given
        if (!empty($request->advance) && $request->advance > 0) {
            CounterPayment::create([
                'company_id'  => $company_id,
                'customer_id' => $customerId,
                'counter_id'  => $booking->id,
                'amount'      => $request->advance,
                'created_by'  => Auth::id(),
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        $details = [];
        $material_details = [];

        foreach ($request->services as $index => $productId) {
            $materialEntries = ProductDetails::where('company_id', $company_id)
                ->where('product_id', $productId)
                ->where('status', 1)
                ->get();

            foreach ($materialEntries as $material) {
                $material_details[] = [
                    'company_id'     => $company_id,
                    'counter_id'     => $booking->id,
                    'studio_address' => $request->studio_address,
                    'product_id'     => $productId,
                    'new_qty'        => ($material->quantity ?? 0) * ($request->quantity[$index] ?? 0),
                    'material_id'    => $material->material_name ?? 0,
                    'status'         => 2,
                    'created_by'     => Auth::id(),
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];
            }

            $details[] = [
                'company_id'    => $company_id,
                'counter_id'    => $booking->id,
                'product_id'    => $productId,
                'selling_price' => $request->selling[$index] ?? 0,
                'buy_price'     => $request->buy_price[$index] ?? 0,
                'qty'           => $request->quantity[$index] ?? 0,
                'total_amount'  => $request->total_amount[$index] ?? 0,
                'due_date'      => $request->due_date[$index] ?? null,
                'remark'        => $request->remark[$index] ?? null,
                'created_by'    => Auth::id(),
                'created_at'    => now(),
                'updated_at'    => now(),
            ];
        }

        CounterBookingDetails::insert($details);
        MaterialEntry::insert($material_details);

        return response()->json([
            'status'  => 'success',
            'message' => 'Order created successfully',
        ], 201);
    }

    public function updateDeliveredStatus(Request $request)
    {
        $counterBookingDelivered = CounterBookingDetails::where('id', $request->id)
            ->where('product_id', $request->product_id)
            ->first();

        if (!$counterBookingDelivered) {
            return response()->json(['message' => 'Counter Booking not found'], 404);
        }

        $counterBookingDelivered->status = 2;
        $counterBookingDelivered->delivered_date = $request->delivered_date ?? now();
        $counterBookingDelivered->save();

        return response()->json([
            'message' => 'Counter Booking updated successfully',
            'data' => $counterBookingDelivered
        ], 200);
    }


    public function checkCustomer($phone)
    {
        $company_id = auth()->user()->company_id;

        $customer = CounterCustomerMaster::where('company_id', $company_id)
            ->where('mobile_no', $phone)
            ->first();

        if ($customer) {
            return response()->json([
                'exists' => true,
                'id' => $customer->id,
                'customer_name' => $customer->customer_name,
                'email' => $customer->email
            ]);
        } else {
            return response()->json(['exists' => false]);
        }
    }
    // public function reportFilter(Request $request)
    // {
    //     $studioId   = $request->query('studio_id');
    //     $materialId = $request->query('material_id');

    //     $data = MaterialEntry::where('studio_address', $studioId)
    //         ->where('material_id', $materialId)
    //         ->selectRaw('
    //         DATE(created_at) as date,
    //         SUM(CASE WHEN status = 1 THEN new_qty ELSE 0 END) as material_in,
    //         SUM(CASE WHEN status = 2 THEN new_qty ELSE 0 END) as material_out,
    //         SUM(CASE WHEN status = 3 THEN new_qty ELSE 0 END) as material_damage
    //     ')
    //         ->groupBy('date')
    //         ->orderBy('date', 'asc')
    //         ->get();

    //     $qty = 0;
    //     foreach ($data as $row) {
    //         $qty += ($row->material_in - ($row->material_out + $row->material_damage));
    //         $row->qty = $qty;
    //     }

    //     return response()->json([
    //         "success" => true,
    //         "data" => $data
    //     ]);
    // }

public function reportFilter(Request $request)
{
    $studioId   = $request->query('studio_id');
    $materialId = $request->query('material_id');

    $entries = MaterialEntry::where('studio_address', $studioId)
        ->where('material_id', $materialId)
        ->orderBy('created_at', 'asc')
        ->get();

    $qty = 0;
    $data = [];

    foreach ($entries as $row) {
        $material_in     = $row->status == 1 ? $row->new_qty : 0;
        $material_out    = $row->status == 2 ? $row->new_qty : 0;
        $material_damage = $row->status == 3 ? $row->new_qty : 0;

        $qty += ($material_in - ($material_out + $material_damage));

        $data[] = [
            "date"            => $row->created_at->format('Y-m-d'),
            "material_id"     => $row->material_id,
            "material_in"     => $material_in,
            "material_out"    => $material_out,
            "material_damage" => $material_damage,
            "qty"             => $qty,
        ];
    }

    return response()->json([
        "success" => true,
        "data"    => $data
    ]);
}

    public function counterCustomerPayment(Request $request)
    {
        $company_id = $request->header('X-Company-Id');

        $validator = Validator::make($request->all(), [
            'customer_id'   => 'required',
            'counter_id'    => 'required',
            'amount'        => 'required|numeric|min:1',
            'balance'       => 'nullable|numeric',
            'payment_type'  => 'required|string|max:50',
            'payment_date'  => 'required|date',
            'remark'       => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors'  => $validator->errors()
            ], 422);
        }

        $payment = CounterPayment::create([
            'company_id'   => $company_id,
            'customer_id'  => $request->customer_id,
            'counter_id'   => $request->counter_id,
            'amount'       => $request->amount,
            'balance'      => $request->balance,
            'payment_type' => $request->payment_type,
            'payment_date' => $request->payment_date,
            'remark'      => $request->remark,
            'created_by'   => Auth::id(),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        CounterBookingEntry::where('id', $request->counter_id)
            ->update([
                // 'advance'     => DB::raw('advance + ' . $request->amount),
                'final_total' => $request->balance
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment saved successfully',
            'data'    => $payment
        ], 200);
    }
}
