<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;
use App\Mail\SendOTPVerification;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use PhpParser\Node\NullableType;

class RegisterController extends Controller
{
    // 📄 Show registration form
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    //  Handle form submission and generate OTP
    public function requestOTP(RegisterRequest $request)
    {
        $validated = $request->validated();

        //  Generate 6-digit OTP
        $otp = rand(100000, 999999);

        //  Temporarily store uploaded files
        $profileTempPath = $request->file('profile_picture')->store('temp');
        $documentTempPath = $request->file('document')->store('temp');

        //  Add temp paths to session data
        $validated['profile_picture'] = $profileTempPath;
        $validated['document'] = $documentTempPath;

        session([
            'register_data' => $validated,
            'otp' => $otp,
            'otp_generated_at' => now(),
            'resend_count' => 0
        ]);

        //  Send OTP via email
        Mail::to($validated['email'])->send(new SendOTPVerification($otp));

        return redirect()->route('register.verify-form')->with('message', 'OTP sent to your email!');
    }

    //  Show OTP verification form
    public function showOTPForm()
    {
        return view('auth.verify_otp');
    }

    //  Verify entered OTP and complete registration
    public function verifyOTP(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $generatedAt = session('otp_generated_at');
        if (!$generatedAt || now()->diffInMinutes($generatedAt) > 5) {
            session()->forget(['otp', 'otp_generated_at']);
            return redirect()->route('register.verify-form')
                ->withErrors(['otp' => 'OTP has expired. Please request a new one.']);
        }

        if ($request->otp != session('otp')) {
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

        $data = session('register_data');
           // dd($data); // Uncomment this line to debug
        $profileTempPath = storage_path('app/' . $data['profile_picture']);
        $documentTempPath = storage_path('app/' . $data['document']);
       //  dd($profileTempPath, $documentTempPath); 
        if (!File::exists($profileTempPath)) {
            return back()->withErrors(['otp' => 'Temporary profile picture file not found.']);
        }

        if (!File::exists($documentTempPath)) {
            return back()->withErrors(['otp' => 'Temporary document file not found.']);
        }

        //  Final file paths
        $profileFileName = basename($profileTempPath);
        $documentFileName = basename($documentTempPath);
      
        $finalProfilePath = 'profile_pictures/' . $profileFileName;
       $finalDocumentPath = 'documents/' . $documentFileName;

        //  Move files to public folder
        File::move($profileTempPath, storage_path('app/public/' . $finalProfilePath));
        File::move($documentTempPath, storage_path('app/public/' . $finalDocumentPath));

        //  Save user in DB
        User::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'profile_picture' => $finalProfilePath??null,
            'document' => $finalDocumentPath??null,
            'dob' => $data['dob'],
            'color' => $data['color'] ?? null,
            'feedback' => $data['feedback'] ?? null,
        ]);

        //  Clear session
        session()->forget(['otp', 'register_data', 'otp_generated_at', 'resend_count']);

        return redirect()->route('login')->with('success', 'Registered successfully! Please login.');
    }

    //  Resend OTP
    public function resendOTP(Request $request)
    {
        $resendCount = session('resend_count', 0);
        if ($resendCount >= 3) {
            return back()->withErrors(['otp' => 'You have exceeded OTP resend attempts. Try again later.']);
        }

        session(['resend_count' => $resendCount + 1]);

        if (!session()->has('register_data')) {
            return redirect()->route('register.form')->withErrors([
                'error' => 'Session expired. Please fill the registration form again.'
            ]);
        }

        $data = session('register_data');
        $otp = rand(100000, 999999);

        session([
            'otp' => $otp,
            'otp_generated_at' => now()
        ]);

        Mail::to($data['email'])->send(new SendOTPVerification($otp));

        return back()->with('message', 'New OTP sent to your email!');
    }
}
