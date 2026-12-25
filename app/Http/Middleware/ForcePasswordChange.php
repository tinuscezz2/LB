<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Akun baru / akun yang password-nya di-reset admin wajib ganti password
 * sebelum bisa membuka halaman admin lain.
 */
class ForcePasswordChange
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->must_change_password && ! $request->routeIs('admin.password.*')) {
            return redirect()->route('admin.password.edit')
                ->with('warning', 'Demi keamanan, silakan ganti password Anda terlebih dahulu.');
        }

        return $next($request);
    }
}
