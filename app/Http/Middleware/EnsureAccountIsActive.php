<?php

namespace App\Http\Middleware;

use App\Support\Audit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Kalau akun dinonaktifkan admin saat user masih login,
 * session-nya langsung diputus pada request berikutnya.
 */
class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_active) {
            Audit::log('forced_logout', 'auth', 'Session diputus karena akun dinonaktifkan', $user);

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error_message', 'Akun Anda dinonaktifkan. Hubungi admin.');
        }

        return $next($request);
    }
}
