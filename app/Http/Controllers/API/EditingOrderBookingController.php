<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Crew;
use Illuminate\Http\Request;
use App\Models\EditOrderBookingDetail;
use App\Models\EditOrderBooking;
use App\Models\EditOrderBookingServiceDetail;
use Illuminate\Support\Facades\Auth;


class EditingOrderBookingController extends Controller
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

        $data = EditOrderBooking::with('customer', 'eventName')
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($data, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required',
            'customer_id' => 'required|integer',
            'services' => 'required|array',
            'quantity' => 'required|array',
            'price' => 'required|array',
            'total' => 'required|array',
            'discount' => 'nullable',
            'advance' => 'nullable',
            'finalTotal' => 'nullable',
        ]);


        $data_user = [
            'order_id' => $request->order_id,
            'company_id' => $request->company_id,
            'customer_id' => $request->customer_id,
            'event_name' => $request->event_name,
            'com_business_address_id' => $request->studioAddress,
            'event_for' => $request->event_for,
            'grandTotal' => $request->grandTotal,
            'discount' => $request->discount,
            'advance' => $request->advance,
            'finalTotal' => $request->finalTotal,
            'created_by' =>  Auth::user()->id,
        ];

        $editingOrder = EditOrderBooking::create($data_user);


        $data_event = [
            'editing_order_id' => $editingOrder->id,
            'customer_id' => $request->customer_id,
            'company_id' => $request->company_id,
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
        $serviceDetails = [];

        foreach ($request->services as $index => $service) {
            if (!empty($service)) {
                $serviceDetails = EditOrderBookingServiceDetail::create([
                    'editing_order_id' => $editingOrder->id,
                    'customer_id' => $request->customer_id,
                    'company_id' => $request->company_id,
                    'editor_details_id' => $event->id,
                    'service_type' => $request->serviceTypeOption,
                    'services' => $service,
                    'quantity' => $request->quantity[$index],
                    'price' => $request->price[$index],
                    'total' => $request->total[$index],
                    'discount' => $request->discount ?? 0,
                    'advance' => $request->advance ?? 0,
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
            'status' => true,
            'message' => 'Data saved successfully!',
            'data' => $serviceDetails,
            'last_inserted_order_id' => $editingOrder->id,
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {

        $company_id = $request->header('X-Company-ID');
        $order = EditOrderBooking::with(
            'customer',
            'eventName',
            'businessAddress'
        )->where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return response()->json($order);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'order_id' => 'required',
            'customer_id' => 'required|integer',
            'services' => 'nullable|array',
            'quantity' => 'nullable|array',
            'price' => 'nullable|array',
            'total' => 'nullable|array',
            'discount' => 'nullable',
            'advance' => 'nullable',
            'finalTotal' => 'nullable',
        ]);

        $order = EditOrderBooking::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }



        // If event_name is provided, update main order
        if ($request->filled('event_name')) {
            $order->update([
                'order_id' => $request->order_id,
                'company_id' => $request->company_id,
                'customer_id' => $request->customer_id,
                'event_name' => $request->event_name,
                'com_business_address_id' => $request->studioAddress,
                'event_for' => $request->event_for,
                'grandTotal' => $request->grandTotal ?? 0,
                'discount' => $request->discount ?? 0,
                'advance' => $request->advance ?? 0,
                'finalTotal' => $request->finalTotal ?? 0,
                'updated_by' => Auth::id(),
            ]);
        }

        // Update or create order detail row
        $editingOrderDetail = EditOrderBookingDetail::updateOrCreate(
            [
                'editing_order_id' => $order->id,
                'id' => $request->editor_details_id,
            ],
            [
                'customer_id' => $request->customer_id,
                'company_id' => $request->company_id,
                'file_no' => $request->file_no,
                'file_type' => $request->file_type,
                'file_received_in' => $request->file_received_in,
                'file_received_date' => $request->file_received_date,
                'file_name' => $request->file_name,
                'file_location' => $request->file_location,
                'remarks' => $request->remarks,
                'service_type' => $request->serviceTypeOption,
                'package_name' => $request->package_name,
                'updated_by' => Auth::id(),
            ]
        );

        // Delete old services where both order ID and editor detail ID match
        EditOrderBookingServiceDetail::where('editing_order_id', $order->id)
            ->where('editor_details_id', $editingOrderDetail->id)
            ->delete();

        // Add new service details
        if ($request->has('services') && is_array($request->services)) {
            foreach ($request->services as $index => $service) {
                if (!empty($service)) {
                    EditOrderBookingServiceDetail::create([
                        'editing_order_id' => $order->id,
                        'customer_id' => $request->customer_id,
                        'company_id' => $request->company_id,
                        'editor_details_id' => $editingOrderDetail->id,
                        'service_type' => $request->serviceTypeOption,
                        'services' => $service,
                        'quantity' => $request->quantity[$index] ?? null,
                        'price' => $request->price[$index] ?? null,
                        'total' => $request->total[$index] ?? null,
                        'discount' => $request->discount ?? 0,
                        'advance' => $request->advance ?? 0,
                        'crew_name' => $request->crew_name[$index] ?? null,
                        'retention' => $request->retention[$index] ?? null,
                        'editor_name' => $request->editor_name[$index] ?? null,
                        'editor_assign_date' => $request->editor_assign_date[$index] ?? null,
                        'editor_delivered_date' => $request->editor_delivered_date[$index] ?? null,
                        'created_by' => Auth::id(),
                    ]);
                }
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Order updated successfully!',
            'data' => $order,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $order = EditOrderBooking::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $order->status = 2;
        $order->deleted_by = Auth::user()->id;
        $order->save();

        $order->delete();

        return response()->json(['message' => 'Order deleted successfully!'], 200);
    }


    public function getEditorData(Request $request)
    {
        $company_id = $request->header('X-Company-ID');

        $editors = Crew::whereIn('creweditor_type', ['Editor', 'Both'])
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($editors, 200);
    }


    public function getOrderDetailsByOrderID(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $order = EditOrderBooking::with([
            'customer',
            'eventName',
            'getOrderBookingDetails.getServiceData.getServiceName',
            'businessAddress'
        ])->where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return response()->json(['OrderData' => $order], 200);
    }




    public function showByOrderIdAndFileDetailsId($orderId, $fileDetailId = null)
    {
        $orderBookingDetail = EditOrderBookingDetail::with([
            'getServiceData',
            'getOrderData'
        ])
            ->where('editing_order_id', $orderId)
            ->when($fileDetailId, function ($query) use ($fileDetailId) {
                $query->where('id', $fileDetailId);
            })
            ->where('status', 1)
            ->first();

        if (!$orderBookingDetail) {
            return response()->json(['message' => 'Order Or File Details not found'], 404);
        }

        $filteredServices = collect($orderBookingDetail->getServiceData)
            ->where('editing_order_id', $orderBookingDetail->editing_order_id)
            ->values();

        $orderBookingDetail->setRelation('getServiceData', $filteredServices);


        return response()->json([
            'success' => true,
            // 'event' => [
            //     'id' => $event->id,
            //     'name' => $event->name,
            // ],
            'order_detail' => $orderBookingDetail
        ]);
    }

    public function updateDeliveryStatus(Request $request)
    {
        $id = $request->input('id');
        $status = $request->input('status');

        $service = EditOrderBookingServiceDetail::find($id);

        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }
        $service->delivered_status = $status;
        // $service->editor_delivered_date = now();
        $service->save();

        return response()->json(['message' => 'Status updated successfully']);
    }

      public function labBookingReport(Request $request)
    {
        $company_id = $request->header('X-Company-ID');

        $data = EditOrderBooking::with('customer', 'eventName', 'getOrderBookingDetails', 'getOrderBookingServiceDetails.getEditorName')
            ->where('company_id', $company_id)
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($data, 200);
    }

}
