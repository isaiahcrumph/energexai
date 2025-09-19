<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Firebase\JWT\JWT;

class AuthController extends Controller
{
    public function register(Request $req)
    {
        $this->validate($req, [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create($req->only('name','email','password'));
        return response()->json(['id' => $user->id], 201);
    }

    public function login(Request $req)
    {
        $this->validate($req, [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $req->input('email'))->first();
        if (!$user || !password_verify($req->input('password'), $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $payload = [
            'iss' => 'energeX',
            'sub' => $user->id,
            'iat' => time(),
            'exp' => time() + (int) env('JWT_TTL', 3600),
        ];

        $token = JWT::encode($payload, env('JWT_SECRET'), 'HS256');
        return response()->json(['token' => $token]);
    }
}
