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
        if (!Auth::check() || !$request->session()->has('user_id')) {
            return redirect('/')->with('error', 'Please login first!');
        }

        $user = Auth::user();

        if ($role === 'admin' && $user->role_id != 1) {
            return redirect('/user/dashboard')->with('error', 'Admins only!');
        }

        if ($role === 'user' && $user->role_id != 2) {
            return redirect('/admin/dashboard')->with('error', 'Users only!');
        }

        return $next($request);
    }
}
