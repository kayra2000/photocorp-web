<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\JwtToken;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Carbon\Carbon;



class VerifyJwtToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */



    public function handle(Request $request, Closure $next)
    {
        try {
            $token = JWTAuth::getToken();
            if (!$token) {
                return $this->unauthorizedResponse($request, 'Token not provided');
            }

            $storedToken = JwtToken::where('token', $token)->where('is_valid', true)->first();
            if (!$storedToken) {
                return $this->unauthorizedResponse($request, 'Unauthorized - Invalid Token');
            }

            // if (Carbon::now()->greaterThan($storedToken->expires_at)) {
            //     return $this->unauthorizedResponse($request, 'Token has expired');
            // }

            $user = JWTAuth::authenticate($token);
            if (!$user) {
                return $this->unauthorizedResponse($request, 'User not found');
            }


            // $request->merge(['auth_user' => $user]);
            Auth::login($user);
        } catch (TokenExpiredException $e) {
            return $this->unauthorizedResponse($request, 'Token has expired, please login again');
        } catch (TokenInvalidException $e) {
            return $this->unauthorizedResponse($request, 'Invalid token');
        } catch (JWTException $e) {
            return $this->unauthorizedResponse($request, 'Token is required');
        }

        return $next($request);
    }

    protected function unauthorizedResponse($request, $message)
    {
        return response()->json(['error' => $message], 401);
    }
}
