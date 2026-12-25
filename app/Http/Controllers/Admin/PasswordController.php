<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    public function edit()
    {
        return view('admin.password');
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', 'different:current_password', Password::defaults()],
        ], [
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.different'                => 'Password baru harus berbeda dari password lama.',
        ]);

        $user = $request->user();
        $user->forceFill([
            'password'             => $request->password,
            'must_change_password' => false,
            'password_changed_at'  => now(),
        ])->save();

        Audit::log('password_changed', 'auth', 'Mengganti password sendiri', $user);

        // Putus session di perangkat lain yang mungkin masih login dengan password lama
        Auth::logoutOtherDevices($request->password);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Password berhasil diganti.');
    }
}
