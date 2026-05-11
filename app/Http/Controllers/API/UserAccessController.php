<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\UserAccessControl;


class UserAccessController extends Controller
{

    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    public function storeUserAccessData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_access' => 'required|array',
            'user_id' => 'required|integer',
            'company_id' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $menuIds = implode(',', $request->user_access);

        $existingAccess = UserAccessControl::where('user_id', $request->user_id)
            ->where('company_id', $request->company_id)
            ->first();

        if ($existingAccess) {
            $existingAccess->menu_id = $menuIds;
            $existingAccess->save();
        } else {
            UserAccessControl::create([
                'user_id' => $request->user_id,
                'company_id' => $request->company_id,
                'menu_id' => $menuIds,
            ]);
        }

        return response()->json(['message' => 'Access permissions saved successfully.'], 200);
    }




    public function getUserAccessDetails(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');

        if (!$company_id) {
            return response()->json(['error' => 'X-Company-ID header is missing'], 400);
        }

        $userAccess = DB::table('user_access_controls')
            ->where('user_id', $id)
            ->where('company_id', $company_id)
            ->first();

        if (!$userAccess) {
            return response()->json(['error' => 'No access record found for this user.'], 404);
        }

        return response()->json($userAccess, 200);
    }
}
