<?php

namespace Tests\Feature\Security;

use App\Models\AuditLog;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditTrailTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_create_update_delete_are_logged_with_old_and_new_values(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $room = Room::create([
            'code' => 'RM-TEST1', 'name' => 'Villa A', 'category' => 'Kamar Atas Laut',
            'type' => 'Deluxe Room', 'price' => 500000, 'status' => 'Available', 'image' => 'rooms/a.jpg',
        ]);
        $room->update(['price' => 650000]);
        $room->delete();

        $updated = AuditLog::where('event', 'updated')->where('category', 'room')->first();
        $this->assertNotNull($updated);
        $this->assertSame($admin->id, $updated->user_id);
        $this->assertEquals(500000, $updated->changes['price']['old']);
        $this->assertEquals(650000, $updated->changes['price']['new']);

        $this->assertDatabaseHas('audit_logs', ['event' => 'created', 'category' => 'room']);
        $this->assertDatabaseHas('audit_logs', ['event' => 'deleted', 'category' => 'room']);
    }

    public function test_contact_update_via_admin_is_logged(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/admin/contact', [
            'location_address' => 'Amahai',
            'whatsapp_1' => '081211112222',
            'email_address' => 'info@lounusa.com',
        ])->assertRedirect(route('admin.contact'));

        $this->assertDatabaseHas('audit_logs', ['category' => 'contact', 'event' => 'created', 'user_id' => $admin->id]);
    }

    public function test_password_is_never_written_to_audit_log(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Staff', 'email' => 'staff@lounusa.com', 'role' => 'staff',
            'password' => 'StaffPass123', 'password_confirmation' => 'StaffPass123',
        ]);

        foreach (AuditLog::all() as $log) {
            $this->assertArrayNotHasKey('password', $log->changes ?? []);
            $this->assertStringNotContainsString('StaffPass123', json_encode($log->changes));
        }
    }

    public function test_audit_log_page_filters_and_exports(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);
        Room::create([
            'code' => 'RM-TEST2', 'name' => 'Villa B', 'category' => 'Kamar Darat',
            'type' => 'Basic Room', 'price' => 300000, 'status' => 'Available', 'image' => 'rooms/b.jpg',
        ]);

        $this->get('/admin/audit-logs?category=room')->assertOk()->assertSee('Villa B');

        $csv = $this->get('/admin/audit-logs/export')->assertOk()->streamedContent();
        $this->assertStringContainsString('Villa B', $csv);
    }
}
