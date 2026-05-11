<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\UserAccessControl;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use App\Models\JwtToken;
use Carbon\Carbon;

class AuthController extends Controller
{

    public function register(Request $request)
    {

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,crew,editor,customer,user',
        ]);

        $user = User::create([
            'company_id' => $request->company_id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json(['message' => 'User created successfully', 'user' => $user], 200);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');


        if (!$token = auth('api')->attempt($credentials)) {
            return response()->json(['status' => '401', 'error' => 'Invalid Login Credentials'], 401);
        }

        $user = auth('api')->user();

        $access = UserAccessControl::where('user_id', $user->role_master_id)
            ->where('company_id', $user->company_id)
            ->first();

        if ($access && $access->menu_id) {
            $menuIds = explode(',', $access->menu_id);
        } else {
            $menuIds = [];
        }

        JwtToken::create([
            'user_id' => $user->id,
            'company_id' => $user->company_id,
            'user_role' => $user->role,
            'token' => $token,
            'expires_at' => null,
            'is_valid' => true,
        ]);

        return response()->json([
            'status' => '200',
            'message' => 'User logged in successfully',
            'token' => $token,
            'user' => $user,
            'menuIds' => $menuIds
        ]);
    }



    public function logout()
    {
        try {
            $token = JWTAuth::getToken();
            if (!$token) {
                return response()->json(['error' => 'Token not provided'], 401);
            }

            $user = JWTAuth::authenticate($token);
            if (!$user) {
                return response()->json(['error' => 'Invalid token or user not found'], 404);
            }

            JWTAuth::invalidate($token);
            JwtToken::where('token', $token)->update([
                'is_valid' => false,
                'updated_at' => Carbon::now(),
            ]);

            return response()->json(['message' => 'Successfully logged out']);
        } catch (TokenExpiredException $e) {
            return response()->json(['error' => 'Token already expired'], 401);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Logout failed: ' . $e->getMessage()], 500);
        }
    }




    public function profile()
    {
        return response()->json(auth()->user());
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        $newPassword = Str::random(6);

        //$userEmail = $user->email;

        $user->password = Hash::make($newPassword);
        $user->plan_password = $newPassword;
        $user->save();

        //Mail::to($userEmail)->send(new ForgotPasswordMail($user->name, $newPassword));


        return response()->json(['message' => 'A new password has been sent to your email.']);
    }


    // Add this method to your AuthController
    public function refreshToken(Request $request)
    {
        try {
            $token = JWTAuth::getToken();
            $newToken = JWTAuth::refresh($token);

            // Update token in database
            JwtToken::where('token', $token)->update([
                'token' => $newToken,
                'updated_at' => Carbon::now(),
            ]);

            return response()->json([
                'status' => '200',
                'message' => 'Token refreshed successfully',
                'token' => $newToken,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Token refresh failed'], 401);
        }
    }
}
