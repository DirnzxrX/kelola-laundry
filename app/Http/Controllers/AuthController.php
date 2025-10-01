<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LoginActivity;

class AuthController extends Controller
{
    // Tampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            LoginActivity::create([
                'user_id' => Auth::id(),
                'username' => $request->input('username'),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'event' => 'login',
            ]);
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah',
        ]);
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        LoginActivity::create([
            'user_id' => $request->user()->id ?? null,
            'username' => $request->user()->username ?? null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'event' => 'logout',
        ]);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
