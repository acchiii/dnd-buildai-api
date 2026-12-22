<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    // REGISTER
    protected $apptoken = 'dndbuildaiapp';

    public function register(Request $request)
    {

    try{
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'contact_number' => 'nullable|string|max:20',
            'role' => 'sometimes|in:client',
        ]);

        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password_hash' => Hash::make($validated['password']),
            'role' => 'client',
            'contact_number' => $validated['contact_number'] ?? null,
        ]);

        $token = $user->createToken('dndbuildaiapp')->plainTextToken;

        return response()->json([
            'status' => 200,
            'message' => 'Registration successful.',
            'data' => $user,
            'token' => $token,
        ], 201);

    } catch(Throwable $err){
        return response()->json([
            'status' => 404,
            'message' => $err->getMessage(),
            'data' => $user,
            'token' => null,
        ], 404);
    }
    }

    // LOGIN
    public function login(Request $request)
    {

    try{

        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check(
            $validated['password'],
            $user->password_hash
        )) {
            throw ValidationException::withMessages([
                'email' => ['Invalid email or password.'],
            ]);
        }

        $token = $user->createToken('dndbuildaiapp')->plainTextToken;

        return response()->json([
            'status' => 200,
            'message' => 'Login successful.',
            'data' => $user,
            'token' => $token,
        ]);

        } catch(Throwable $err){
        return response()->json([
            'status' => 404,
            'message' => $err->getMessage(),
            'data' => $user,
            'token' => null,
        ], 404);
    }
    }

    // LOGOUT
    public function logout(Request $request)
    {
        try{
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout successful.',
        ]);

        } catch(Throwable $err){
        return response()->json([
            'status' => 404,
            'message' => $err->getMessage(),
            'data' => [],
            'token' => null,
        ], 404);
    }
    }

    // GET AUTHENTICATED USER
    public function user(Request $request)
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }
}
