<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Agar user logged in nahi hai to login modal par bhejein
        if (!Auth::check()) {
            return redirect('/?auth=signin')->with('error', 'Please sign in to access this page.');
        }

        // 2. Agar user logged in hai lekin uska role 'admin' nahi hai
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('userportal')->with('error', 'Access denied. Administrator privileges required.');
        }

        return $next($request);
    }
}