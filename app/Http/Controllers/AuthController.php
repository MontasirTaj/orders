<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $role = $request->user()->role;
            if ($role === 'admin') {
                return redirect()->route('dashboard.index');
            }
            if ($role === 'waiter') {
                return redirect()->route('kitchen.index');
            }
            return redirect()->route('employee.index');
        }

        return back()->withErrors([
            'email' => __('بيانات الدخول غير صحيحة'),
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
