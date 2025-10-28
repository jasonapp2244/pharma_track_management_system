<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // --- IGNORE ---
    public function index()
    {
        return view('admin.signin');
    }

    public function signin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Store session info
            $request->session()->put('user_id', $user->id);
            $request->session()->put('role_id', $user->role_id);

            // Redirect based on role
            if ($user->role_id == 1) {
                // Admin
                // dd('admin');
                return redirect()->route('admin.admin_dashboard')
                    ->with('success', 'Welcome back, Admin!');
            } elseif ($user->role_id == 2) {
                // Normal User
                // dd('user');
                return redirect()->route('user.user_dashboard')->with('success', 'Welcome back!');
            } else {
                // Any other roles (optional)
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/')->with('error', 'Unauthorized access!');
            }
        }

        return back()->withErrors([
            'email' => 'Invalid Email or Password.',
        ])->onlyInput('email');
    }



    public function signout(Request $request)
    {
        // dd(session()->all());
        Auth::logout();

        $request->session()->forget('user_id');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out.');
    }
}
