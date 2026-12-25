<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_pages(): void
    {
        foreach (['/admin/dashboard', '/admin/rooms', '/admin/users', '/admin/audit-logs', '/admin/backups'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_staff_can_manage_content_but_not_security_pages(): void
    {
        $staff = User::factory()->staff()->create();

        foreach (['/admin/dashboard', '/admin/content', '/admin/about', '/admin/rooms', '/admin/contact'] as $url) {
            $this->actingAs($staff)->get($url)->assertOk();
        }

        foreach (['/admin/users', '/admin/audit-logs', '/admin/backups', '/admin/users/create'] as $url) {
            $this->actingAs($staff)->get($url)->assertForbidden();
        }

        $this->actingAs($staff)->post('/admin/backups')->assertForbidden();
    }

    public function test_admin_can_open_security_pages(): void
    {
        $admin = User::factory()->create();

        foreach (['/admin/users', '/admin/users/create', '/admin/audit-logs', '/admin/backups', '/admin/password'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_role_cannot_be_escalated_through_mass_assignment(): void
    {
        $user = User::create(['name' => 'X', 'email' => 'x@example.com', 'password' => 'Secret12345', 'role' => 'admin']);

        $this->assertNotSame('admin', $user->fresh()->role);
    }

    public function test_admin_can_create_staff_who_must_change_password(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Staff Baru',
            'email' => 'staff@lounusa.com',
            'role' => 'staff',
            'password' => 'StaffPass123',
            'password_confirmation' => 'StaffPass123',
        ])->assertRedirect(route('admin.users.index'));

        $staff = User::where('email', 'staff@lounusa.com')->first();
        $this->assertSame('staff', $staff->role);
        $this->assertTrue($staff->must_change_password);

        // Saat login pertama diarahkan ke halaman ganti password
        $this->actingAs($staff)->get('/admin/dashboard')->assertRedirect(route('admin.password.edit'));
    }

    public function test_weak_password_is_rejected(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Lemah',
            'email' => 'lemah@lounusa.com',
            'role' => 'staff',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('password');
    }

    public function test_last_admin_cannot_be_demoted_or_deleted_and_admin_cannot_demote_self(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->put("/admin/users/{$admin->id}", [
            'name' => $admin->name, 'email' => $admin->email, 'role' => 'staff', 'is_active' => 1,
        ])->assertSessionHasErrors('role');

        $this->assertSame('admin', $admin->fresh()->role);

        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")->assertSessionHasErrors('user');
        $this->assertModelExists($admin);
    }

    public function test_deactivated_user_is_logged_out_on_next_request(): void
    {
        $staff = User::factory()->staff()->create();
        $this->actingAs($staff);

        $staff->forceFill(['is_active' => false])->save();

        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
