<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
     public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user(); // logged-in user

            // Check role and redirect
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')
                                 ->with('success', 'Welcome Admin!');
            } else {
                return redirect()->route('user.dashboard')
                                 ->with('success', 'Welcome!');
            }
        }

        return back()->withErrors([
            'email' => 'Invalid email or password',
        ]);
    }

    // Optional logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }

    public function login_page()
    {
        return view('login');
    }
}
