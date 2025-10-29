<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class StudentAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('students.loginForm');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate9([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::guard('student')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect() -> intended(route('student_auth.dashboard'));

        }

        return back()->with('error', 'Invalid credentials.');
    }
    public function logout(Request $request)
    {
        Auth::guard('student')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->intended('student_auth');
    }
}
