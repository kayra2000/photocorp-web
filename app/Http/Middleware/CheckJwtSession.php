<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;


class CheckJwtSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */



    public function handle(Request $request, Closure $next)
    {
        $token = session('jwt_token');
        $company_id = session('company_id');
        if (!$token) {
            return redirect()->route('api.login')->with('error', 'JWT token missing. Please login.');
        }
        $request->attributes->set('jwt_token', $token);

        return $next($request);

    }


    
}
