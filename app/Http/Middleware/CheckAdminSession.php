<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAdminSession
{
    public function handle(Request $request, Closure $next)
    {
        // Check if admin session exists
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login.form')->withErrors([
                'session' => 'Session expired. Please login again.'
            ]);
        }

        // Check if last activity is older than 10 minutes
        if (now()->diffInMinutes(session('admin_last_active')) > 10) {
            session()->forget(['admin_id', 'admin_last_active']);
            return redirect()->route('admin.login.form')->withErrors([
                'session' => 'Session timed out due to inactivity.'
            ]);
        }

        // Update last activity timestamp
        session(['admin_last_active' => now()]);

        return $next($request);
    }
}
