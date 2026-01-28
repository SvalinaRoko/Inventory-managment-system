<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return redirect('/login');
        }

        $role = $request->user()->role;
        $currentRouteName = $request->route()->getName();

        if($role === 'admin' && $currentRouteName !== 'suppliers' ){
            return redirect()->route('suppliers');
        }else if($role === 'user' && $currentRouteName !== 'auth' ){
            return redirect()->route('auth');
        }
        return $next($request);
    }
}
