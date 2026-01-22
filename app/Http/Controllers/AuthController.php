<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    // Show login form
    public function showLogin()
    {
        return view('login');
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = Auth::attempt($credentials)) {
            return back()->with('error', 'Invalid credentials');
        }

        $user = Auth::user();

        // Generate JWT token
        $jwt = JWTAuth::fromUser($user);

        // Redirect to department-specific Next.js app with token
        if ($user->department === 'ppdo') {
            return redirect("http://localhost:3000?token=$jwt"); // PPDO Next.js
        } elseif ($user->department === 'pgo') {
            return redirect("http://localhost:3001?token=$jwt"); // PGO Next.js
        } else {
            return back()->with('error', 'Unknown department');
        }
    }

    // Logout (optional: invalidate token if using server-side JWT blacklist)
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
