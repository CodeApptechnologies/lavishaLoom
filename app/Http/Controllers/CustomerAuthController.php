<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class CustomerAuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Show Register Form
    |--------------------------------------------------------------------------
    */

    public function showRegister()
    {
        return view('customer.auth.register');
    }

    /*
    |--------------------------------------------------------------------------
    | Register Customer
    |--------------------------------------------------------------------------
    */

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:customers,email',
            'phone'             => 'required|unique:customers,phone',
            'password'          => 'required|min:6|confirmed',
            'security_question' => [
                'required',
                'string',
                Rule::in([
                    'What was the name of your first pet?',
                    'What is your favorite teacher’s name?',
                    'What city were you born in?',
                    'What is your mother’s maiden name?'
                ]),
            ],
            'security_answer'   => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $customer = Customer::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'phone'             => $request->phone,
            'password'          => $request->password,
            'security_question' => $request->security_question,
            'security_answer'   => $request->security_answer,
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        Auth::guard('customer')->login($customer);

        return redirect()->route('home');
    }

    /*
    |--------------------------------------------------------------------------
    | Show Login Form
    |--------------------------------------------------------------------------
    */

    public function showLogin()
    {
        return view('customer.auth.login');
    }

    /*
    |--------------------------------------------------------------------------
    | Login Customer
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::guard('customer')->attempt($credentials, $remember)) {

            $customer = Auth::guard('customer')->user();

            // ✅ Status check (unchanged)
            if ($customer->status !== 'active') {
                Auth::guard('customer')->logout();
                return back()->withErrors([
                    'email' => 'Account is inactive.'
                ]);
            }

            $request->session()->regenerate();

            return redirect()->route('home');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials'
        ])->withInput();
    }

    /*
    |--------------------------------------------------------------------------
    | Logout Customer
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login');
    }
}