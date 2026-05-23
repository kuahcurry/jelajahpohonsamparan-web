<?php

namespace App\Http\Middleware;

use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Models\Admin;
use Illuminate\Http\Request;

class JwtAuth
{
    public function handle(Request $request, Closure $next)
    {
        $authHeader = $request->header('Authorization');
        if (!$authHeader || !str_contains($authHeader, ' ')) {
            return response()->json(['error' => 'Unauthorized', 'message' => 'Access token is required'], 401);
        }
        [, $token] = explode(' ', $authHeader, 2);
        try {
            $secret = env('JWT_SECRET', config('app.key'));
            $decoded = (array) JWT::decode($token, new Key($secret, 'HS256'));
            $admin = Admin::select('id','username','email','full_name','role')->find($decoded['id'] ?? 0);
            if (!$admin) {
                return response()->json(['error' => 'Unauthorized', 'message' => 'Invalid token'], 401);
            }
            $request->attributes->set('auth', ['id' => $admin->id, 'username' => $admin->username, 'role' => $admin->role]);
            $request->attributes->set('token', $token);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Unauthorized', 'message' => 'Invalid token'], 401);
        }
        return $next($request);
    }
}
