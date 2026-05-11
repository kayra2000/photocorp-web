<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PostProduction;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;



class PostProductionController extends Controller
{

    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    public function index(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $query = PostProduction::with('ceremony', 'services', 'crews', 'editor')->where('company_id', $company_id)
            ->where('status', 1);

        // Apply filters if present in the requestz
        if ($request->has('event_id')) {
            $query->where('event_id', $request->event_id);
        }


        return response()->json($query->orderBy('id', 'desc')->get(), 200);
    }



    public function store(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'company_id' => 'required',
            'event_id' => 'required',
            'ceremony_id' => 'required',
            'crew_id' => 'required',
            'editor_id' => 'nullable',
            'service_id' => 'required',
            'upload_date' => 'required',
            'due_date' => 'required',
            'file_name'       => 'nullable|string',
            'file_location'     => 'nullable|string',
             'edited_file' => 'nullable',
            'edited_file_location' => 'nullable',
            'priority' => 'nullable',
            'remarks'       => 'nullable|string'
        ]);

        if ($validated->fails()) {
            return response()->json(['errors' => $validated->errors()], 422);
        }

        $data = $validated->validated();
        $data['created_by'] = Auth::id();

        $postProduction = PostProduction::create($data);

        return response()->json(['message' => 'Post Production created successfully', 'data' => $postProduction], 201);
    }


    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $postProduction = PostProduction::findOrFail($id);
        return response()->json($postProduction);
    }


    public function updateDeliveredStatus(Request $request, $id)
    {
        $postProduction = PostProduction::findOrFail($id);
        if (!$postProduction) {
            return response()->json(['message' => 'Post Production not found'], 404);
        }
        $postProduction->deliverd_status = $request->deliverd_status;
        $postProduction->deliverd_date = $request->deliverd_date ?? now();
        $postProduction->save();

        return response()->json(['message' => 'Post Production updated successfully', 'data' => $postProduction], 200);
    }


    public function update(Request $request, $id)
    {
        $postProduction = PostProduction::find($id);
        if (!$postProduction) {
            return response()->json(['message' => 'Post production record not found'], 404);
        }

        $validated = $request->validate([
            'ceremony_id'   => 'required|integer',
            'service_id'    => 'required|string',
            'crew_id'       => 'required|integer',
            'editor_id'     => 'nullable|integer',
            'file_name'     => 'nullable|string|max:255',
            'file_location' => 'nullable|string|max:255',
            'upload_date'   => 'nullable|date',
            'file_name'       => 'nullable|string',
            'file_location'     => 'nullable|string',
            'due_date'      => 'nullable|date',
             'edited_file' => 'nullable',
            'edited_file_location' => 'nullable',
            'priority' => 'nullable',
            'remarks'       => 'nullable|string',
        ]);

        $postProduction->update($validated);

        return response()->json(['message' => 'Updated successfully!', 'data' => $postProduction], 200);
    }

    public function showEditorbyId($id = null)
    {
        $company_id = request()->header('X-Company-ID');

        $postProduction = PostProduction::with('event.eventName', 'event.getCeremonyData', 'ceremony', 'services', 'crews', 'editor')
            ->where('editor_id', $id)
            ->where('company_id', $company_id)
            ->get();

        if ($postProduction->isEmpty()) {
            return response()->json(['message' => 'Post Production not found'], 404);
        }

        return response()->json($postProduction, 200);
    }
}
