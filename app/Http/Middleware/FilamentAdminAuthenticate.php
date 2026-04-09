<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class FilamentAdminAuthenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if authenticated via admin guard
        if (Auth::guard('admin')->check()) {
            return $next($request);
        }
        
        // Check if authenticated via web guard and redirect to unified login
        if (!Auth::guard('admin')->check()) {
            return redirect()->guest(route('login'));
        }
        
        return $next($request);
    }
}
