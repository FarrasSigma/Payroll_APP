<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function login()
    {
        // Kalau sudah login, langsung redirect sesuai role
        if (Auth::check()) {
            if (Auth::user()->role == 'admin') {
                return redirect('/admin');
            } elseif (Auth::user()->role == 'user') {
                return redirect('/user-attendance');
            }
        }

        // Belum login, tampilkan halaman login
        return view('auth.login');
    }

    public function actionLogin(Request $request)
    {
        $credential = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credential)) {
            $request->session()->regenerate();

            if (Auth::user()->role == 'admin') {
                return redirect('/admin')->with('message', 'Berhasil login sebagai Admin');
            } elseif (Auth::user()->role == 'user') {
                return redirect('/user-attendance')->with('message', 'Berhasil login sebagai User');
            }

            // Fallback kalau role tidak dikenali
            Auth::logout();
            return redirect('/login')->withErrors(['email' => 'Role tidak dikenali.']);

        } else {
            return redirect()->back()->withErrors([
                'email' => 'Email atau password tidak sesuai.',
            ])->withInput($request->only('email'));
        }
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $user->profile_photo = $path;
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return redirect()->back()->with('message', 'Profil berhasil diperbarui.');
    }
}