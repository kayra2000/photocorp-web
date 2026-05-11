<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class EventController extends Controller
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
        if ($isAdmin) {
            $query = Event::whereIn('status', [0, 1])->where('company_id',$company_id)->orderBy('id', 'DESC')->get();
        } else {
            $query = Event::where('status', 1)->where('company_id',$company_id)->orderBy('id', 'DESC')->get();
        }
        return response()->json($query, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'charges' => 'required|numeric|min:0',
            'status' => 'required|boolean',
            'company_id' => 'required|'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $request->merge(['created_by' => Auth::user()->id]);
        $event = Event::create($request->all());
        return response()->json(['message' => 'Event Created Successfully', 'data' => $event], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $isAdmin = $request->query('admin') === 'true';
        $query = Event::where('id', $id)->where('company_id',$company_id);
        if (!$isAdmin) {
            $query->where('status', 1);
        }
        $event = $query->first();

        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }
        return response()->json($event, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }
        $request->merge(['updated_by' => Auth::user()->id]);
        $event->update($request->all());
        return response()->json(['message' => 'Event updated successfully', 'data' => $event], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        $event->status = 2;
        $event->deleted_by = Auth::user()->id;
        $event->save();

        $event->delete();

        return response()->json(['message' => 'Event marked as inactive and deleted successfully'], 200);
    }

    public function getNonDeletedEvents(Request $request)
    {
       $company_id = $request->header('X-Company-ID');
        return response()->json(Event::where('status', '!=', 2)->where('company_id',$company_id)->get(), 200);
    }

    
}
