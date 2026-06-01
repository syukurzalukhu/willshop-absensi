<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(private ActivityLogger $logger) {}

    public function showLogin()
    {
        if (auth()->check()) {
            return redirect()->route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'karyawan.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);
        $credentials['status'] = 'aktif';

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $this->logger->log('LOGIN', 'sukses', 'Login berhasil', $request);
            return redirect()->intended(auth()->user()->role === 'admin' ? route('admin.dashboard') : route('karyawan.dashboard'));
        }

        $this->logger->log('LOGIN', 'gagal', 'Username/password salah atau akun nonaktif', $request);
        return back()->withInput($request->only('username'))->with('error', 'Username atau password salah, atau akun nonaktif.');
    }

    public function logout(Request $request)
    {
        $this->logger->log('LOGOUT', 'sukses', 'Logout berhasil', $request);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}
