<?php

namespace Tests\Feature\Backup;

use App\Models\BackupLog;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DatabaseBackupTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_backup_page_and_create_backup(): void
    {
        Storage::fake('local');
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');

        $this->actingAs($admin)->get(route('backup.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Backup/Index')->has('logs'));

        $this->actingAs($admin)->post(route('backup.store'))->assertRedirect();

        $log = BackupLog::firstOrFail();
        Storage::disk('local')->assertExists($log->path);
        $this->assertSame('success', $log->status);
    }

    public function test_guru_cannot_create_backup(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');

        $this->actingAs($guru)->post(route('backup.store'))->assertForbidden();
    }
}
