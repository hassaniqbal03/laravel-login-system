<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class VerifyAdminToken
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->cookie('admin_token');
        if (!$token) {
            return redirect()->route('admin.login.form')->withErrors(['access' => 'Admin token missing']);
        }

        try {
            // Yahan hum config() helper se key access kar rahe hain
            $jwtKey = config('services.jwt.secret');

            $decoded = JWT::decode($token, new Key($jwtKey, 'HS256'));

            if ($decoded->role !== 'admin') {
                throw new Exception('Unauthorized role');
            }

            // You may attach $decoded to request if needed
            $request->merge(['admin_id' => $decoded->sub]);

        } catch (Exception $e) {
            return redirect()->route('admin.login.form')->withErrors(['access' => 'Token expired or invalid']);
        }

        return $next($request);
    }
}