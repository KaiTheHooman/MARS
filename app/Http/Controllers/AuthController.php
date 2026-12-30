<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Papar halaman login
    public function showLogin()
    {
        return view('login');
    }

    // Proses login (Unified: boleh guna Email atau NRIC)
    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'], // input email atau NRIC
            'password' => ['required', 'string'],
        ]);

        // Kesan automatik sama ada user taip email atau NRIC
        $loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'nric';

        $credentials = [
            $loginType => $request->login,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Redirect ikut role dalam database
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('member.dashboard');
        }

        return back()->withErrors([
            'login' => 'Email/NRIC atau kata laluan tidak sah.',
        ])->onlyInput('login');
    }

    // Proses logout + flash toast popup
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('logout_success', 'You have been logged out successfully.');
    }
}