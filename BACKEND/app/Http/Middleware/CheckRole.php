<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        if ($request->user() && $request->user()->role) {
            $userRole = $request->user()->role->slug;
            
            // 1. If user matches the required role, proceed.
            if ($userRole === $role) {
                return $next($request);
            }

            // 2. Administrators can access examiner routes (e.g. to view or grade questionnaires)
            if ($userRole === 'administrator' && $role === 'examiner') {
                return $next($request);
            }

            // 3. Otherwise, if it is an AJAX/JSON request, return 403
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized.'], 403);
            }

            // 4. For web/Inertia requests, redirect to their role-appropriate dashboard
            if ($userRole === 'administrator') {
                return redirect()->route('admin.dashboard');
            } elseif ($userRole === 'examiner') {
                return redirect()->route('examiner.dashboard');
            } else {
                return redirect()->route('student.dashboard');
            }
        }
        
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }
        
        abort(403, 'Unauthorized.');
    }
}
