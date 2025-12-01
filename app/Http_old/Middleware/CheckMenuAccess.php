<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMenuAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

     public function handle(Request $request, Closure $next, $menuId = null): Response
    {
        $menuIds = session('menuIds') ?? [];
        $isAdmin = session('user_role') == 'admin';

        // If admin, allow all
        if ($isAdmin) {
            return $next($request);
        }

       
        if ($menuId && !in_array($menuId, $menuIds)) {
            return redirect()->route('api.dashboard')->with('error', 'You do not have access to this page.');
            // Or use abort(403, 'Unauthorized access to this menu.');
        }


        return $next($request);
    }
}