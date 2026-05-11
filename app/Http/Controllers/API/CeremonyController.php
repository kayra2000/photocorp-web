<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ceremony;
use App\Models\ServiceBookingFor;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class CeremonyController extends Controller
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
        $query = Ceremony::with('event');

        if ($isAdmin) {
            $query->where('status', '!=', 2);
        } else {
            $query->where('status', 1);
        }
        $query->where('company_id', $company_id)->orderBy('id', 'DESC');
        
        $ceremonies = $query->get()
            ->filter(function ($ceremony) {
                // 🔽 Only keep rows where event exists and has a name
                return $ceremony->event && !empty($ceremony->event->name);
            })
            ->map(function ($ceremony) {
                $data = $ceremony->toArray();
                // Replace event_id with event name
                $data['event_id'] = $ceremony->event->name;
                unset($data['event']);
                return $data;
            })
            ->values(); // reindex keys
        return response()->json($ceremonies, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'status' => 'required',
            'event_id' => 'required',
            'company_id' => 'required'
        ]);
        if ($validator->fails()) {

            return response()->json(['errors' => $validator->errors()], 422);
        }
        $request->merge(['created_by' => Auth::user()->id]);
        $ceremony = Ceremony::create($request->all());
        return response()->json(['message' => 'Ceremony Create Successfully', 'data' => $ceremony], 200);
    }

    /**
     * Display the specified resource.
     */


    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $isAdmin = $request->query('admin') === 'true';

        $query = Ceremony::where('id', $id)->where('company_id', $company_id);
        if (!$isAdmin) {
            $query->where('status', 1);
        }
        $ceremony = $query->first();

        if (!$ceremony) {
            return response()->json(['message' => 'Ceremony not found'], 404);
        }
        return response()->json($ceremony, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $ceremony = Ceremony::find($id);
        if (!$ceremony) {
            return response()->json(['message' => 'Ceremony not found'], 404);
        }
        $request->merge(['updated_by' => Auth::user()->id]);

        $ceremony->update($request->all());
        return response()->json(['message' => 'Ceremony updated successfully', 'data' => $ceremony], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // $company_id = $request->header('X-Company-ID');
        $ceremony = Ceremony::find($id);
        if (!$ceremony) {
            return response()->json(['message' => 'Ceremony not found'], 404);
        }

        $ceremony->status = 2;
        $ceremony->deleted_by = Auth::user()->id;

        $ceremony->save();

        $ceremony->delete();

        return response()->json(['message' => 'Ceremony marked as inactive and deleted successfully'], 200);
    }

    public function getNonDeletedCeremonies(Request $request)
    {
       $company_id = $request->header('X-Company-ID');
        return response()->json(Ceremony::where('status', '!=', 2)->where('company_id', $company_id)->get(), 200);
    }

        public function getCeremonyByEventId(Request $request, $eventId)
        {
            $company_id = $request->header('X-Company-ID');

            $ceremonies = Ceremony::where('event_id', $eventId)
                ->where('company_id', $company_id)
                ->get();

            return response()->json($ceremonies);
        }

    public function  getLastInsertedCeremonyId(Request $request)
    {
         $company_id = $request->header('X-Company-ID');
        $lastCeremony = ServiceBookingFor::withTrashed()->where('company_id', $company_id)->latest()->first();

        if (!$lastCeremony) {
            return response()->json(['message' => 'No Ceremony found'], 404);
        }

        return response()->json(['last_inserted_ceremony_id' => $lastCeremony->id], 200);
    }
}
