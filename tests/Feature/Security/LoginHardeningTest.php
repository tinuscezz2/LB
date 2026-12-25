<?php

namespace Tests\Feature\Security;

use App\Http\Controllers\AuthController;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function attempt(string $email, string $password)
    {
        return $this->from('/login')->post('/login', ['email' => $email, 'password' => $password]);
    }

    public function test_successful_login_records_audit_and_last_login(): void
    {
        $user = User::factory()->create(['email' => 'admin@lounusa.com', 'password' => 'CorrectPass123']);

        $this->attempt('ADMIN@lounusa.com', 'CorrectPass123')->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
        $this->assertDatabaseHas('audit_logs', ['event' => 'login', 'user_id' => $user->id]);
    }

    public function test_error_message_does_not_reveal_whether_email_exists(): void
    {
        User::factory()->create(['email' => 'admin@lounusa.com', 'password' => 'CorrectPass123']);

        $wrongPassword = $this->attempt('admin@lounusa.com', 'salah')->getSession()->get('error_message');
        $this->app['session']->flush();
        $unknownEmail = $this->attempt('tidakada@lounusa.com', 'salah')->getSession()->get('error_message');

        $this->assertSame($wrongPassword, $unknownEmail);
    }

    public function test_account_is_locked_after_too_many_failed_attempts(): void
    {
        User::factory()->create(['email' => 'admin@lounusa.com', 'password' => 'CorrectPass123']);

        for ($i = 0; $i < AuthController::MAX_ATTEMPTS; $i++) {
            $this->attempt('admin@lounusa.com', 'salah' . $i);
        }

        // Password benar pun ditolak selama terkunci
        $response = $this->attempt('admin@lounusa.com', 'CorrectPass123');
        $this->assertGuest();
        $this->assertStringContainsString('Terlalu banyak percobaan', $response->getSession()->get('error_message'));

        $this->assertSame(AuthController::MAX_ATTEMPTS, AuditLog::where('event', 'login_failed')->count());
        $this->assertDatabaseHas('audit_logs', ['event' => 'lockout']);
    }

    public function test_inactive_account_cannot_login(): void
    {
        User::factory()->inactive()->create(['email' => 'off@lounusa.com', 'password' => 'CorrectPass123']);

        $this->attempt('off@lounusa.com', 'CorrectPass123');

        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', ['event' => 'login_blocked']);
    }

    public function test_logout_requires_post_and_ends_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/logout')->assertStatus(405);

        $this->actingAs($user)->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', ['event' => 'logout', 'user_id' => $user->id]);
    }

    public function test_change_password_flow(): void
    {
        $user = User::factory()->create(['password' => 'OldPassword123']);
        $user->forceFill(['must_change_password' => true])->save();

        $this->actingAs($user)->put('/admin/password', [
            'current_password' => 'salah',
            'password' => 'NewPassword456',
            'password_confirmation' => 'NewPassword456',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($user)->put('/admin/password', [
            'current_password' => 'OldPassword123',
            'password' => 'NewPassword456',
            'password_confirmation' => 'NewPassword456',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertFalse($user->fresh()->must_change_password);
        $this->actingAs($user->fresh())->get('/admin/dashboard')->assertOk();
    }

    public function test_security_headers_are_present(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy');

        $this->get('/login')->assertHeader('Cache-Control');
        $this->assertStringContainsString('no-store', $this->get('/login')->headers->get('Cache-Control'));
    }
}
