<?php

namespace App\Http\Middleware;

use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Models\User;

class JwtMiddleware
{
    public function handle($request, Closure $next)
    {
        $header = $request->header('Authorization', '');
        if (!preg_match('/^Bearer\s+(.+)$/i', $header, $m)) {
            return response()->json(['message' => 'Missing Bearer token'], 401);
        }

        try {
            $token = $m[1];
            $decoded = JWT::decode($token, new Key(env('JWT_SECRET'), 'HS256'));
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        $user = User::find((int)($decoded->sub ?? 0));
        if (!$user) {
            return response()->json(['message' => 'User not found'], 401);
        }

        // Attach user info to the request
        $request->attributes->set('user', $user);
        $request->attributes->set('user_id', $user->id);

        return $next($request);
    }
}