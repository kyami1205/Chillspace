<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password');

        // 1) Normal user login (web guard)
        if (Auth::attempt($credentials)) {
            Log::info('login.attempt', ['email' => $request->email, 'guard' => 'web', 'result' => 'success']);
            $request->session()->regenerate();
            return redirect()->intended('/');
        } else {
            Log::info('login.attempt', ['email' => $request->email, 'guard' => 'web', 'result' => 'fail']);
        }

        // 2) Try admin login using Admin model
        try {
            $adminModel = app()->make(\App\Models\Admin::class);
        } catch (\Throwable $e) {
            $adminModel = null;
        }

        if ($adminModel) {
            $admin = \App\Models\Admin::where('email', $request->email)->first();
            // If admin exists and password matches admin record
            if ($admin && \Illuminate\Support\Facades\Hash::check($request->password, $admin->password)) {
                Log::info('login.attempt', ['email' => $request->email, 'guard' => 'admin', 'result' => 'hash_match']);
                Auth::guard('admin')->login($admin, $request->filled('remember'));
                $request->session()->regenerate();
                return redirect()->route('filament.admin.pages.dashboard');
            }

            // If an ADMIN_MASTER_PASSWORD is configured and matches the provided password
            $master = config('auth.admin_master_password');
            if ($master && $request->password === $master && $admin) {
                Log::info('login.attempt', ['email' => $request->email, 'guard' => 'admin', 'result' => 'master_match']);
                Auth::guard('admin')->login($admin, $request->filled('remember'));
                $request->session()->regenerate();
                return redirect()->route('filament.admin.pages.dashboard');
            }
            Log::info('login.attempt', ['email' => $request->email, 'guard' => 'admin', 'result' => 'no_match']);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // isi registrasi kamu di sini...
    }

    // 🧩 Tambahkan logout di sini, masih di dalam class
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
