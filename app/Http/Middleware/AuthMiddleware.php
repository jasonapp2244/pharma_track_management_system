<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next, $role = null)
    {
        // Must be logged in
        if (!Auth::check()) {
            return redirect('/')->with('error', 'Please login first!');
        }

        $user = Auth::user();

        // Role-based restriction
        if ($role) {
            if ($role === 'admin' && $user->role_id != 1) {
                abort(403, 'Access denied! Admins only.');
            }

            if ($role === 'user' && $user->role_id != 2) {
                abort(403, 'Access denied! Users only.');
            }
        }

        return $next($request);
    }
}
