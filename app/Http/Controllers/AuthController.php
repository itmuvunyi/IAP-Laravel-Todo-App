<?php
namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // LOGIN
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)
                    ->where('password', $request->password)
                    ->first();

        if (!$user) {
            return response()->json([
                'message' => 'user not found or invalid credentials'
            ], 404);
        }

        return response()->json([
            'message' => 'Login successful',
            'user' => $user
        ]);
    }

    // SIGNUP
    public function signup(Request $request)
    {
        $exists = User::where('email', $request->email)->first();

        if ($exists) {
            return response()->json([
                'message' => 'User already exists'
            ], 400);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password
        ]);

        return response()->json([
            'message' => 'Signup successful',
            'user' => $user
        ]);
    }
}
