<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\SendOTPVerification;

class PasswordResetController extends Controller
{
    public function showForgotForm() {
        return view('auth.forgot_password');
    }

    public function sendOTP(Request $request) {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $otp = rand(100000, 999999);

        session([
            'reset_email' => $request->email,
            'reset_otp' => $otp,
            'reset_otp_at' => now()
        ]);

        Mail::to($request->email)->send(new SendOTPVerification($otp));

        return redirect()->route('password.otp.form')->with('message', 'OTP sent to your email');
    }

    public function showOTPForm() {
        return view('auth.verify_reset_otp');
    }

    public function verifyOTP(Request $request) {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        if (!session('reset_otp') || now()->diffInMinutes(session('reset_otp_at')) > 5) {
            Session::forget(['reset_otp', 'reset_otp_at']);
            return back()->withErrors(['otp' => 'OTP expired. Try again.']);
        }

        if ($request->otp != session('reset_otp')) {
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

        session(['otp_verified' => true]);
        return redirect()->route('password.reset.form');
    }

    public function showResetForm() {
        if (!session('otp_verified')) {
            return redirect()->route('password.forgot');
        }

        return view('auth.reset_password');
    }

    public function resetPassword(Request $request) {
        $request->validate([
            'new_password' => 'required|min:8|regex:/[a-z]/|regex:/[A-Z]/|regex:/[!@#$%^&*]/'
        ]);

        if (!session('otp_verified') || !session('reset_email')) {
            return redirect()->route('password.forgot');
        }

        $user = User::where('email', session('reset_email'))->first();

        if ($user) {
            $user->password = Hash::make($request->new_password);
            $user->save();
        }

        Session::forget(['reset_email', 'reset_otp', 'reset_otp_at', 'otp_verified']);

        return redirect()->route('login.form')->with('success', 'Password reset successful!');
    }
}

