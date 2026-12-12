<?php

namespace App\Http\Controllers\Api;







use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    /**
     * Register a new customer.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'customer',
        ]);

        $token = $user->createToken('shoply-api-token')->plainTextToken;

        return response()->json([
            'message' => 'Account created successfully.',
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    /**
     * Authenticate an existing user with rate limiting.
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Create a unique key using email and IP address.
        $key = strtolower($data['email']) . '|' . $request->ip();

        // Check whether the user has exceeded the limit.
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return response()->json([
                'message' => 'Too many login attempts. Please try again later.',
                'retry_after' => $seconds,
            ], 429);
        }

        // Find the user.
        $user = User::where('email', $data['email'])->first();

        // Check the password.
        if (!$user || !Hash::check($data['password'], $user->password)) {

            // Record the failed attempt for 60 seconds.
            RateLimiter::hit($key, 60);

            return response()->json([
                'message' => 'Invalid email or password.',
            ], 401);
        }

        // Clear failed attempts after successful login.
        RateLimiter::clear($key);

        // Generate a Sanctum token.
        $token = $user->createToken('shoply-api-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful.',
            'user' => $user,
            'token' => $token,
        ]);
    }

    /**
     * Logout the authenticated user.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }
}
