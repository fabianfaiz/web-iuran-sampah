<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required'],
        ]);

        // Support login via email atau username
        $field = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $loginData = [$field => $credentials['login'], 'password' => $credentials['password']];

        if (Auth::attempt($loginData, $request->boolean('remember'))) {
            $user = Auth::user();
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['login' => 'Akun Anda telah dinonaktifkan.'])->withInput();
            }
            $request->session()->regenerate();
            return $this->redirectByRole();
        }

        return back()->withErrors(['login' => 'Email/Username atau password salah.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }

    private function redirectByRole()
    {
        return match(Auth::user()->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'ketua_rt' => redirect()->route('ketua-rt.dashboard'),
            'petugas'  => redirect()->route('petugas.dashboard'),
            default    => redirect()->route('login'),
        };
    }
}
