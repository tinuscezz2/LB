<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Manajemen akun admin/staff. Hanya bisa diakses role admin.
 */
class UserController extends Controller
{
    public function index()
    {
        $users = User::orderByRaw("role = 'admin' desc")->orderBy('name')->get();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User(['name' => '', 'email' => '']), 'roles' => User::ROLES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:255|unique:users,email',
            'role'     => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = new User([
            'name'     => $data['name'],
            'email'    => Str::lower($data['email']),
            'password' => $data['password'],
        ]);
        $user->forceFill([
            'role'                 => $data['role'],
            'is_active'            => true,
            'must_change_password' => true, // user baru wajib ganti password saat login pertama
        ])->save();

        return redirect()->route('admin.users.index')->with('success', "Akun {$user->email} berhasil dibuat. User wajib ganti password saat login pertama.");
    }

    public function edit(User $user)
    {
        return view('admin.users.form', ['user' => $user, 'roles' => User::ROLES]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'      => ['required', Rule::in(array_keys(User::ROLES))],
            'is_active' => 'nullable|boolean',
            'password'  => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $isActive = $request->boolean('is_active');

        // Cegah admin mengunci dirinya sendiri / menghapus admin terakhir
        if ($user->is($request->user()) && ($data['role'] !== User::ROLE_ADMIN || ! $isActive)) {
            return back()->withInput()->withErrors(['role' => 'Anda tidak bisa menurunkan role atau menonaktifkan akun sendiri.']);
        }
        if ($user->isAdmin() && ($data['role'] !== User::ROLE_ADMIN || ! $isActive) && $this->activeAdminCount() <= 1) {
            return back()->withInput()->withErrors(['role' => 'Harus ada minimal 1 admin aktif.']);
        }

        DB::transaction(function () use ($user, $data, $isActive) {
            $user->fill(['name' => $data['name'], 'email' => Str::lower($data['email'])]);
            $user->forceFill(['role' => $data['role'], 'is_active' => $isActive]);

            if (! empty($data['password'])) {
                $user->forceFill([
                    'password'             => $data['password'],
                    'must_change_password' => true, // password reset oleh admin → wajib diganti user
                    'remember_token'       => Str::random(60),
                ]);
                Audit::log('password_reset', 'user', 'Reset password untuk ' . $user->email, $user);
            }

            $user->save();
        });

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'Anda tidak bisa menghapus akun sendiri.']);
        }
        if ($user->isAdmin() && $this->activeAdminCount() <= 1) {
            return back()->withErrors(['user' => 'Harus ada minimal 1 admin aktif.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil dihapus.');
    }

    private function activeAdminCount(): int
    {
        return User::where('role', User::ROLE_ADMIN)->where('is_active', true)->count();
    }
}
