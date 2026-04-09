<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Jika user sudah login dengan guard 'admin'
        if (Auth::guard('admin')->check()) {
            return $next($request);
        }

        // Redirect ke admin login jika belum login
        return redirect()->route('admin.login')
            ->with('error', 'Silakan login sebagai admin terlebih dahulu.');
    }
}
