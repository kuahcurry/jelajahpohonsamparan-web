<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = Admin::where('username', $data['username'])->first();
        if (!$admin || !Hash::check($data['password'], $admin->password)) {
            return response()->json([
                'error' => 'Authentication Failed',
                'message' => 'Invalid username or password',
            ], 401);
        }

    $payload = [
            'id' => $admin->id,
            'username' => $admin->username,
            'role' => $admin->role,
            'exp' => time() + 60 * 60 * 24,
        ];
    $secret = env('JWT_SECRET', config('app.key'));
    $token = JWT::encode($payload, $secret, 'HS256');

        $adminData = $admin->makeHidden(['password'])->toArray();

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'admin' => $adminData,
                'token' => $token,
            ],
        ]);
    }

    public function createDefaultAdmin(Request $request)
    {
        if (Admin::count() > 0) {
            return response()->json([
                'error' => 'Bad Request',
                'message' => 'Admin already exists. Use the login endpoint instead.',
            ], 400);
        }

        $data = $request->validate([
            'username' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'fullName' => 'nullable|string',
        ]);

        $admin = Admin::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'full_name' => $data['fullName'] ?? 'Admin',
            'role' => 'super_admin',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Default admin created successfully',
            'data' => [
                'id' => $admin->id,
                'username' => $admin->username,
                'email' => $admin->email,
                'fullName' => $admin->full_name,
                'role' => $admin->role,
            ],
        ], 201);
    }

    public function verify(Request $request)
    {
        $auth = $request->attributes->get('auth');
        if (!$auth) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'Invalid token',
            ], 401);
        }

        $admin = Admin::select('id','username','email','full_name','role','created_at')
            ->find($auth['id']);
        if (!$admin) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'Invalid token',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'admin' => $admin,
                'token' => $request->attributes->get('token'),
            ],
        ]);
    }
}
