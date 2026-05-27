<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleAuth
{
    /**
     * Handle an incoming request.
     * 
     * Usage in routes:
     * ->middleware(['role:admin']) - only admin can access
     * ->middleware(['role:marketing']) - only marketing can access
     * ->middleware(['role:admin,marketing']) - both can access
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login first.');
        }

        $user = Auth::user();
        $allowedRoles = explode(',', $roles);

        if (!in_array($user->role, $allowedRoles)) {
            // Redirect to their appropriate dashboard
            if ($user->isAdmin()) {
                return redirect('/admin/dashboard')->with('error', 'You do not have permission to access that page.');
            } else {
                return redirect('/marketing/dashboard')->with('error', 'You do not have permission to access that page.');
            }
        }

        return $next($request);
    }
}