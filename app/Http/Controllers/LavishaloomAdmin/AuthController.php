<?php

namespace App\Http\Controllers\LavishaloomAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('lavishaloom_admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Attempt Login Using Correct Guard + Status Check
        |--------------------------------------------------------------------------
        */
        if (Auth::guard('lavishaloom_admin')->attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'status' => 1, // ensure only active admin can login
        ], $request->filled('remember'))) {

            // Prevent session fixation attack
            $request->session()->regenerate();

            return redirect()->route('lavishaloom_admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::guard('lavishaloom_admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('lavishaloom_admin.login');
    }
}