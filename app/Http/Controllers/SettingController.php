<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('settings.index', compact('user'));
    }

    public function update(Request $request)
    {
        // Update language in session
        if ($request->has('language')) {
            $language = $request->input('language', 'en');
            session(['language' => $language]);
        }

        // Update password (optional)
        $user = Auth::user();
        if ($user && $request->filled('password')) {
            $request->validate([
                'password' => 'required|string|min:8',
            ]);
            $user->password = Hash::make($request->password);
            $user->save();
        }

        return redirect()->back()->with('success', __('messages.settings_saved'));
    }
}