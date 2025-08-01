<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\LoginLog;



class UserController extends Controller
{

    public function dashboard()
    {
        return view('user.dashboard');
    }

    public function edit()
    {
        $user = Auth::user();
        return view('user.edit_profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'username' => 'required|string|max:255',
            'email'    => "required|email|unique:users,email,{$user->id}",
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
             'document' => 'nullable|mimes:pdf|max:2048',
        ]);

        $user->username = $request->username;
        $user->email = $request->email;

        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture) {
                Storage::delete('public/' . $user->profile_picture);
            }

            $path = $request->file('profile_picture')->store('public/profile_pictures');
            $user->profile_picture = str_replace('public/', '', $path);
        }
        
if ($request->hasFile('document')) {
    if ($user->document) {
        Storage::delete('public/' . $user->document);
    }

    $path = $request->file('document')->store('public/documents');
    $user->document = str_replace('public/', '', $path);
}
        $user->save();

        return redirect()->route('user.dashboard')->with('success', 'Profile updated.');
    }

    public function changePasswordForm()
    {
        return view('user.change_password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:8|regex:/[a-z]/|regex:/[A-Z]/|regex:/[!@#$%^&*]/',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Wrong current password']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('user.dashboard')->with('success', 'Password changed.');
    }

    public function delete()
    {
        $user = Auth::user();

        Auth::logout();

        if ($user->profile_picture) {
            Storage::delete('public/' . $user->profile_picture);
        }

        $user->delete();

        return redirect('/')->with('success', 'Account deleted.');
    }
    
}

