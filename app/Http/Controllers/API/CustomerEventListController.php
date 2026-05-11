<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventTable;

class CustomerEventListController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    /**
     * Get the event list for a specific customer.
     *
     * GET /api/customer-event-list/{customer_id}
     * Header: X-Company-ID: {company_id}
     */
    public function eventList(Request $request, $customer_id)
    {
        $company_id = $request->header('X-Company-ID');

        if (!$company_id) {
            return response()->json([
                'success' => false,
                'message' => 'Company ID is missing',
            ], 400);
        }

        $customerEventList = EventTable::with([
                'customer',
                'eventName',
                'getCeremonyData.ceremony',
            ])
            ->where('company_id', $company_id)
            ->where('customer_id', $customer_id)
            ->orderBy('id', 'DESC')
            ->get();

        if ($customerEventList->isEmpty()) {
            return response()->json([
                'success'           => true,
                'message'           => 'No events found for this customer.',
                'customer'          => null,
                'customerEventList' => [],
            ], 200);
        }

        $customer = $customerEventList->first()->customer;

        return response()->json([
            'success'           => true,
            'customer'          => $customer,
            'customerEventList' => $customerEventList,
        ], 200);
    }
}
