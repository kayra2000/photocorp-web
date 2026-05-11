<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EditOrderBooking;
use App\Models\EditOrderBookingDetail;
use App\Models\EditOrderBookingServiceDetail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class AddMoreEditingOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }



    public function store(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'order_id' => 'required',
            'customer_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data_event = [
            'company_id' => $request->company_id,
            'editing_order_id' => $request->order_id,
            'customer_id' => $request->customer_id,
            'file_no' => $request->file_no,
            'file_type' => $request->file_type,
            'file_received_in' => $request->file_received_in,
            'file_received_date' => $request->file_received_date,
            'file_name' => $request->file_name,
            'file_location' => $request->file_location,
            'remarks' => $request->remarks,
            'service_type' => $request->serviceTypeOption,
            'package_name' => $request->package_name,
            'created_by' =>  Auth::user()->id,
        ];

        $event = EditOrderBookingDetail::create($data_event);

        foreach ($request->services as $index => $service) {
            if (!empty($service)) {
                $serviceDetails = EditOrderBookingServiceDetail::create([
                    'company_id' => $request->company_id,
                    'editing_order_id' => $request->order_id,
                    'customer_id' => $request->customer_id,
                    'editor_details_id' => $event->id,
                    'service_type' => $request->serviceTypeOption,
                    'services' => $service,
                    'quantity' => $request->quantity[$index],
                    'price' => $request->price[$index],
                    'total' => $request->total[$index],
                    'crew_name' => $request->crew_name[$index] ?? null,
                    'retention' => $request->retention[$index] ?? null,
                    'editor_name' => $request->editor_name[$index] ?? null,
                    'editor_assign_date' => $request->editor_assign_date[$index] ?? null,
                    'editor_delivered_date' => $request->editor_delivered_date[$index] ?? null,
                    'created_by' =>  Auth::user()->id,
                ]);
            }
        }

        return response()->json([
            'message' => 'Order Editing data saved successfully'
        ], 200);
    }
}
