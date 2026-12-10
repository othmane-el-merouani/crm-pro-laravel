<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // If no user_id in session, redirect to login
        if (!session('user_id')) {
            return redirect()->route('login')
                ->with('error', 'Please login to continue.');
        }

        return $next($request);
    }
}
