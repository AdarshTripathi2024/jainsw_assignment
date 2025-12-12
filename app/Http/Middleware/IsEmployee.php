<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsEmployee
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
     public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in and role is admin
        if (Auth::check() && Auth::user()->role != 'employee') {
            return $next($request);
        }

        // If not admin, redirect to user dashboard or login
        return redirect()->route('login')->with('error', 'Access denied! Only admins can access this page.');
    }
}
