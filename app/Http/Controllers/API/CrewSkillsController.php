<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CrewSkills;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Crew;
use App\Models\CrewSkill;


class CrewSkillsController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }
    public function index(Request $request)
    {
       $company_id = $request->header('X-Company-ID');
        $isAdmin = $request->query('admin') === 'true';
        if ($isAdmin) {
            $crewSkills = CrewSkills::whereIn('status', [0, 1])->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        } else {
            $crewSkills = CrewSkills::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        }

        return response()->json($crewSkills, 200);
    }


    public function show(Request $request, $id)
    {
       $company_id = $request->header('X-Company-ID'); 
        $isAdmin = $request->query('admin') === 'true';
        $query = CrewSkills::where('id', $id)->where('company_id', $company_id);
        if (!$isAdmin) {
            $query->where('status', 1);
        }
        $crewSkill = $query->first();
        if (!$crewSkill) {
            return response()->json(['message' => 'Crew skill not found'], 404);
        }
        return response()->json($crewSkill);
    }



    public function store(Request $request)
    {
        $validation = Validator::make($request->all(), [

            'skill_name' => 'required|string|',
            'company_id' => 'required',
            'crew_type' => 'required|string|',
            'status' => 'required|in:0,1',

        ]);



        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()], 422);
        }
        $request->merge(['created_by' => Auth::user()->id]);
        $crewSkill = CrewSkills::create($request->all());
        return response()->json([
            'message' => 'Crew skill created successfully',
            'crew_skill' => $crewSkill
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $crewSkill = CrewSkills::find($id);
        if (!$crewSkill) {
            return response()->json(['message' => 'Crew Skill NotFound'], 404);
        }
        $request->merge(['updated_by' => Auth::user()->id]);
        $crewSkill->update($request->all());
        return response()->json(['message' =>  'Crew Skill updated successfully', 'data' => $crewSkill], 200);
    }
}
