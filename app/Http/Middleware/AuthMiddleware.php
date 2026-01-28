<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            if ($request->is('login') || $request->is('/')) {
                return redirect('/welcome/user');
            }
            if ($request->is('/')) {
                return redirect()->route('auth');
            }
        } else {
            if ($request->is('products*','suppliers*')) {
                return redirect('/login');
            }
        }
        return $next($request);
    }
}
