<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Handle user registration (Sign Up).
     */
    public function register(Request $request)
    {
        // 1. Validate incoming request data
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // 2. Create the user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // For Sanctum SPA authentication, the SPA handles the session/cookie
        // after a successful registration.

        return response()->json([
            'message' => 'User registered successfully!',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ], 201);
    }

    /**
     * Handle user login.
     */
public function login(Request $request)
{
    $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (!Auth::attempt($request->only('email', 'password'))) {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials do not match our records.'],
        ]);
    }

    
    $request->session()->regenerate();

    return response()->json([
        'message' => 'Login successful!',
        'user' => Auth::user(),
    ]);
}

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        // 1. Logout the user
        Auth::guard('web')->logout();

        // 2. Invalidate the current session
        $request->session()->invalidate();

        // 3. Re-create the CSRF token
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Successfully logged out.'], 200);
    }
}