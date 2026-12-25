<?php

namespace Tests\Feature\Security;

use App\Models\Room;
use App\Models\User;
use App\Support\BackupManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;
use ZipArchive;

class BackupRestoreTest extends TestCase
{
    use RefreshDatabase;

    private string $uploadsDir;

    protected function setUp(): void
    {
        parent::setUp();

        // Arahkan backup & folder upload ke folder sementara supaya tidak menyentuh data asli
        $this->app->useStoragePath(sys_get_temp_dir() . '/lb-test-storage-' . uniqid());
        $this->uploadsDir = sys_get_temp_dir() . '/lb-test-uploads-' . uniqid();

        $this->app->instance(BackupManager::class, new class($this->uploadsDir) extends BackupManager {
            public function __construct(private string $uploads) {}

            public function fileRoots(): array
            {
                return ['public_uploads' => $this->uploads];
            }
        });
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->app->storagePath());
        File::deleteDirectory($this->uploadsDir);
        parent::tearDown();
    }

    private function makeRoom(string $name): Room
    {
        return Room::create([
            'code' => 'RM-' . strtoupper(substr(md5($name), 0, 5)), 'name' => $name, 'category' => 'Kamar Atas Laut',
            'type' => 'Deluxe Room', 'price' => 500000, 'status' => 'Available', 'image' => 'rooms/x.jpg',
        ]);
    }

    public function test_backup_and_restore_round_trip_database_and_files(): void
    {
        $backups = app(BackupManager::class);
        $this->makeRoom('Villa Asli');
        File::ensureDirectoryExists($this->uploadsDir);
        File::put($this->uploadsDir . '/hero.jpg', 'FOTO-ASLI');

        $name = $backups->create('test');

        // Simulasi data rusak / terhapus
        Room::query()->delete();
        $this->makeRoom('Villa Salah');
        File::put($this->uploadsDir . '/hero.jpg', 'FOTO-RUSAK');

        $result = $backups->restore($name);

        $this->assertSame(['Villa Asli'], Room::pluck('name')->all());
        $this->assertSame('FOTO-ASLI', File::get($this->uploadsDir . '/hero.jpg'));
        $this->assertNotNull($result['safety_backup']);
        $this->assertCount(2, $backups->list()); // backup asli + backup pengaman
    }

    public function test_restore_rejects_tampered_backup(): void
    {
        $backups = app(BackupManager::class);
        $this->makeRoom('Villa');
        $name = $backups->create('test');

        $zip = new ZipArchive();
        $zip->open($backups->path($name));
        $zip->addFromString('database.json', '{"rooms":[]}');
        $zip->close();

        $this->expectExceptionMessage('Checksum');
        $backups->restore($name, withSafetyBackup: false);
    }

    public function test_path_traversal_in_backup_name_is_blocked(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->get('/admin/backups/' . urlencode('../../.env') . '/download')->assertNotFound();
        $this->actingAs($admin)->get('/admin/backups/backup-evil.zip/download')->assertNotFound();
    }

    public function test_admin_can_create_backup_from_dashboard_and_restore_requires_confirmation(): void
    {
        $admin = User::factory()->create(['password' => 'AdminPass123']);

        $this->actingAs($admin)->post('/admin/backups')->assertSessionHasNoErrors();
        $name = app(BackupManager::class)->list()[0]['name'];
        $this->assertDatabaseHas('audit_logs', ['event' => 'backup_created']);

        $this->actingAs($admin)->get("/admin/backups/{$name}/download")->assertOk();

        $this->actingAs($admin)->post("/admin/backups/{$name}/restore", [
            'confirmation' => 'restore', 'password' => 'AdminPass123',
        ])->assertSessionHasErrors('confirmation');

        $this->actingAs($admin)->post("/admin/backups/{$name}/restore", [
            'confirmation' => 'RESTORE', 'password' => 'salah',
        ])->assertSessionHasErrors('password');
    }

    public function test_backup_command_prunes_old_backups(): void
    {
        $this->artisan('backup:run', ['--keep' => 2])->assertSuccessful();
        sleep(1);
        $this->artisan('backup:run', ['--keep' => 2])->assertSuccessful();
        sleep(1);
        $this->artisan('backup:run', ['--keep' => 2])->assertSuccessful();

        $this->assertCount(2, app(BackupManager::class)->list());
    }
}
