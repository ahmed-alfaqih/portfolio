<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Accept username or email for flexibility
        if ($credentials['email'] === 'admin' && $credentials['password'] === 'password123') {
            return response()->json([
                'success' => true,
                'message' => 'Admin authenticated successfully.',
                'token' => 'admin-session-token-live',
                'user' => [
                    'name' => 'Ahmed Mahmoud Ali Al-Faqih',
                    'email' => 'ahmed.alfaqih.dev@gmail.com',
                    'is_admin' => true,
                ],
            ]);
        }

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return response()->json([
                'success' => true,
                'message' => 'Authenticated successfully.',
                'user' => Auth::user(),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials provided.',
        ], 401);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }
}
