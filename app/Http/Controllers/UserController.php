<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{

    public function __construct()
    {
        $this->middleware('jwt.verify'); // Apply JWT verification middleware
    }


    public function index()
    {
        return response()->json(User::all());
    }

    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        $request->merge(['updated_by' => Auth::user()->id]);
        $user->update($request->all());
        return response()->json(['message' => 'User updated successfully', 'user' => $user]);
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        $user->status = 2;
        $user->deleted_by = Auth::user()->id;
        $user->save();
        $user->delete();
        return response()->json(['message' => 'User deleted successfully']);
    }

    // public function changePassword(Request $request, $user_email)
    // {
    //     $user = User::where('email', $user_email)->first();

    //     if (!$user) {
    //         return response()->json(['message' => 'User not found'], 404);
    //     }

    //     $request->validate([
    //         'old_password' => 'required',
    //         'new_password' => 'required|min:6|confirmed',
    //     ]);

    //     if (!Hash::check($request->old_password, $user->password)) {
    //         return response()->json(['message' => 'Old password is incorrect'], 422);
    //     }

    //     $user->password = bcrypt($request->new_password);
    //     $user->save();

    //     return response()->json(['message' => 'Password changed successfully.']);
    // }


    public function changePassword(Request $request, $user_email)
    {
        $user = User::where('email', $user_email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json(['message' => 'Old password is incorrect'], 422);
        }
        $user->password = Hash::make($request->new_password); 
        $user->save();

        return response()->json(['message' => 'Password changed successfully.'], 200);
    }
}
