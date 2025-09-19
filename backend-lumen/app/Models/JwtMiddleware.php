<?php

namespace App\Http\Middleware;

use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Models\User;
use Illuminate\Http\Request;

class JwtMiddleware
{
    public function handle($request, Closure $next)
    {
        $header = $request->header('Authorization', '');
        if (!preg_match('/^Bearer\s+(.+)$/i', $header, $m)) {
            return response()->json(['message' => 'Missing Bearer token'], 401);
        }

        try {
            $secret = env('JWT_SECRET');
            $decoded = JWT::decode($m[1], new Key($secret, 'HS256'));
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        // sub = user id
        $user = User::find((int)($decoded->sub ?? 0));
        if (!$user) {
            return response()->json(['message' => 'User not found'], 401);
        }

        // Attach to request so controllers can use it
        $request->attributes->set('user', $user);
        $request->attributes->set('user_id', $user->id);

        return $next($request);
    }
}