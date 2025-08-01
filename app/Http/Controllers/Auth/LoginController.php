<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\LoginLog;

class LoginController extends Controller
{
    
    public function showLoginForm()
    {
        return view('auth.login');
    }

  public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if ($user && Hash::check($request->password, $user->password)) {
        // ✅ Store session data with last active
        session([
            'user_id' => $user->id,
            'user_last_active' => now()
        ]);

        Auth::login($user);

        // ✅ Log login info
        LoginLog::create([
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // ✅ Update last login timestamp
        $user->update(['last_login_at' => now()]);

        return redirect()->route('user.dashboard');
    }

    return back()->withErrors(['email' => 'Invalid credentials']);
}

    public function dashboard()
    {
        return view('user.dashboard');
    }
public function logout(Request $request)
{
    session()->forget(['user_id', 'user_last_active']);
    Auth::logout();
    return redirect()->route('login.form');
}

}
