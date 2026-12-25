<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /** Maksimal percobaan gagal per kombinasi email + IP sebelum dikunci. */
    public const MAX_ATTEMPTS = 5;

    /** Maksimal percobaan gagal per IP (untuk menahan tebak banyak email sekaligus). */
    public const MAX_ATTEMPTS_PER_IP = 20;

    /** Lama penguncian dalam detik (15 menit). */
    public const LOCKOUT_SECONDS = 900;

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    public function processLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email|max:255',
            'password' => 'required|string|max:255',
        ]);

        $email = Str::lower($credentials['email']);
        $accountKey = 'login:' . sha1($email . '|' . $request->ip());
        $ipKey = 'login-ip:' . sha1($request->ip());

        // 1. Cek apakah sedang terkunci
        if (RateLimiter::tooManyAttempts($accountKey, self::MAX_ATTEMPTS)
            || RateLimiter::tooManyAttempts($ipKey, self::MAX_ATTEMPTS_PER_IP)) {
            $seconds = max(RateLimiter::availableIn($accountKey), RateLimiter::availableIn($ipKey));

            return back()
                ->withInput($request->only('email'))
                ->with('error_message', 'Terlalu banyak percobaan login. Coba lagi dalam ' . ceil($seconds / 60) . ' menit.');
        }

        // 2. Coba login
        if (! Auth::attempt(['email' => $email, 'password' => $credentials['password']])) {
            RateLimiter::hit($accountKey, self::LOCKOUT_SECONDS);
            RateLimiter::hit($ipKey, self::LOCKOUT_SECONDS);

            Audit::log('login_failed', 'auth', 'Login gagal untuk ' . $email, null, null, $email);

            if (RateLimiter::tooManyAttempts($accountKey, self::MAX_ATTEMPTS)) {
                Audit::log('lockout', 'auth', 'Login dikunci 15 menit setelah ' . self::MAX_ATTEMPTS . 'x gagal untuk ' . $email, null, null, $email);
            }

            // Pesan sengaja dibuat umum: tidak memberi tahu apakah email terdaftar atau tidak
            return back()
                ->withInput($request->only('email'))
                ->with('error_message', 'Email atau password yang Anda masukkan salah.');
        }

        /** @var User $user */
        $user = Auth::user();

        // 3. Akun nonaktif tidak boleh masuk walau password benar
        if (! $user->is_active) {
            Audit::log('login_blocked', 'auth', 'Login ditolak: akun nonaktif', $user);
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->with('error_message', 'Akun Anda dinonaktifkan. Hubungi admin.');
        }

        // 4. Sukses: reset hitungan gagal, cegah session fixation, catat login
        RateLimiter::clear($accountKey);
        $request->session()->regenerate();

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        Audit::log('login', 'auth', 'Login berhasil', $user);

        return redirect()
            ->intended(route('admin.dashboard'))
            ->with('success', 'Selamat datang kembali!');
    }

    public function logout(Request $request)
    {
        Audit::log('logout', 'auth', 'Logout', $request->user());

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil logout.');
    }
}
