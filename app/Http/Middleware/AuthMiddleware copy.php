<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $role = null)
    {
        // Must be logged in
        if (!Auth::check() || !$request->session()->has('user_id')) {
            return redirect('/')->with('error', 'Please login first!');
        }

        $user = Auth::user();

        // Role-based restriction
        if ($role) {
            // Ensure the user has the required role
            if ($role == 'admin' && $user->role_id != 1) {
                return redirect('/user/dashboard')->with('error', 'Access denied! Admins only.');
            }

            if ($role == 'user' && $user->role_id != 2) {
                return redirect('/admin/dashboard')->with('error', 'Access denied! Users only.');
            }
        }

        return $next($request);
    }
}
