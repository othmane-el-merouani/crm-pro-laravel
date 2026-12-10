<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EmployeeMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('user_id')) {
            return redirect()->route('login')
                ->with('error', 'Please login to continue.');
        }

        $role = session('user_role');

        // Both admin and employee can access employee routes
        if (!in_array($role, ['admin', 'employee'])) {
            abort(403, 'Access denied.');
        }

        return $next($request);
    }
}
