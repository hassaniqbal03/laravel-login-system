<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class FileServeController extends Controller
{
    public function serve(Request $request)
    {
        $request->validate([
            'type' => 'required|in:profile,document',
            'user' => 'required|exists:users,id'
        ]);

        $user = User::findOrFail($request->user);
        $path = '';

        if ($request->type === 'profile') {
            $path = 'public/' . $user->profile_picture;
        } elseif ($request->type === 'document') {
            $path = 'public/' . $user->document;
        }

        if (!Storage::exists($path)) {
            abort(404, 'File not found.');
        }

        return Storage::download($path); // download() for PDF/Images
    }
}

