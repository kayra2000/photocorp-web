<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Editor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class EditorController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Editor::where('status', 1)->get(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_id' => 'required|string',
            'editor_id' => 'required|string|unique:editors',
            'editor_name' => 'required|string',
            'editor_phone' => 'required|string',
            'editor_email' => 'required|string|email|unique:editors',
            'address' => 'required|string',
            'state' => 'required|string',
            'city' => 'required|string',
            'pincode' => 'required|digits:6',
            'dob' => 'required|date',
            'gender' => 'required|string',
            'editor_type' => 'required|string',
            'editor_skills' => 'required|string',
            'editor_password' => 'required|string|min:6',
            'aadhar_no' => 'required|string',
            'editor_image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
            'editor_doc' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }


        $editor_image_path = $request->file('editor_image')->store('editor_images', 'public');
        $editor_doc_path = $request->file('editor_doc')->store('editor_docs', 'public');
        $request['editor_password'] = Hash::make($request->editor_password);

        $editor = Editor::create([
            'company_id' => $request->company_id,
            'editor_id' => $request->editor_id,
            'editor_name' => $request->editor_name,
            'editor_phone' => $request->editor_phone,
            'editor_email' => $request->editor_email,
            'address' => $request->address,
            'state' => $request->state,
            'city' => $request->city,
            'pincode' => $request->pincode,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'editor_skills' => $request->editor_skills,
            'editor_type' => $request->editor_type,
            'editor_password' => $request->editor_password,
            'aadhar_no' => $request->aadhar_no,
            'editor_image' => $editor_image_path,
            'editor_doc' => $editor_doc_path,
            'created_by' =>  Auth::user()->id,
        ]);

        return response()->json(['message' => 'editor created successfully', 'editor_id' => $editor->id, 'data' => $editor], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $editor = Editor::find($id);
        if (!$editor) {
            return response()->json(['message' => 'Editor not found'], 404);
        }
        return response()->json($editor, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $editor = Editor::find($id);
        if (!$editor) {
            return response()->json(['message' => 'Editor not found'], 404);
        }
        $request->merge(['updated_by' => Auth::user()->id]);
        $editor->update($request->all());
        return response()->json(['message' => 'Editor updated successfully', 'data' => $editor], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $editor = Editor::where('id', $id)
            ->where('status', 1)
            ->first();
        if (!$editor) {
            return response()->json(['message' => 'Editor not found'], 404);
        }
        $editor->status = 2;
        $editor->deleted_by = Auth::user()->id;
        $editor->save();
        $editor->delete();
        return response()->json(['message' => 'Editor soft deleted successfully'], 200);
    }

    public function getLastInsertedEditorId()
    {
        $lastEditor = Editor::withTrashed()->latest()->first();

        if (!$lastEditor) {
            return response()->json(['message' => 'No Editor found'], 404);
        }

        return response()->json(['last_inserted_editor_id' => $lastEditor->id], 200);
    }

    public function getNonDeletedEditors()
    {
        return response()->json(Editor::where('status', '!=', 2)->get(), 200);
    }
}
