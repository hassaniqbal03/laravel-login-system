<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login')->withErrors([
                'error' => 'Session expired. Please login again.'
            ]);
        }

        // Idle timeout check (e.g., 10 minutes)
        if (now()->diffInMinutes(session('user_last_active')) > 10) {
            session()->forget(['user_id', 'user_last_active']);
            return redirect()->route('login')->withErrors([
                'error' => 'You were logged out due to inactivity.'
            ]);
        }

        // Update last activity
        session(['user_last_active' => now()]);

        return $next($request);
    }
}
