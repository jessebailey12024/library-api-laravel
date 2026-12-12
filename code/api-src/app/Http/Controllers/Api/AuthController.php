<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Auth API Controller - Bearer tokens with Laravel Sanctum.
 * Adapted from the Module 2 lesson AuthController (same flow, library wording).
 *
 * Project 1 (auth.php)     Laravel
 * static token constant -> createToken() (a new token per login, expires in 1 hour)
 * validate_bearer_token -> auth:sanctum middleware
 * (no logout)           -> logout() revokes the token
 */
class AuthController extends Controller
{
    // POST /api/login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        }

        $token = $user->createToken('api-token', ['*'], now()->addHour())->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => 3600,
            'user' => $user->name,
        ]);
    }

    // GET /api/me (protected)
    public function me(Request $request)
    {
        return response()->json(['user' => $request->user()]);
    }

    // POST /api/logout (protected): delete only the token used in this request
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out']);
    }
}
