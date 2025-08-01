<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    // Ab is property ki zaroorat nahi hai.
    // private $jwtKey = 'supersecretkey!change-this'; // move to .env

    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        // Verify admin
        $admin = User::where('email', $request->email)
                    ->where('is_admin', true)
                    ->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->withErrors(['email' => 'Invalid credentials or not an admin']);
        }

        // Generate JWT token valid for 10 minutes
        $payload = [
            'iss'   => 'your-app',
            'sub'   => $admin->id,
            'email' => $admin->email,
            'role'  => 'admin',
            'iat'   => time(),
            'exp'   => time() + 600 // 10 mins
        ];
        
        // Yahan 'jwtKey' ko seedhe 'config()' helper se access kar rahe hain
        $jwtKey = config('services.jwt.secret');

        $token = JWT::encode($payload, $jwtKey, 'HS256');

        // Set admin session (with timeout check)
        session([
            'admin_id' => $admin->id,
            'admin_last_active' => now()
        ]);

        // Return view with cookie
        return response()
            ->view('admin.dashboard', compact('admin'))
            ->cookie('admin_token', $token, 10); // 10 mins
    }

    public function logout()
    {
        // Clear session and JWT token cookie
        session()->forget(['admin_id', 'admin_last_active']);

        return redirect()
            ->route('admin.login.form')
            ->with('success', 'Logged out!')
            ->cookie('admin_token', '', -1); // expire the cookie
    }
}