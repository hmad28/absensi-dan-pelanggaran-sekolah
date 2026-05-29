<?php

namespace Tests\Feature\Settings;

use App\Models\SchoolSetting;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_school_settings(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        SchoolSetting::factory()->create();

        $this->actingAs($admin)->put(route('settings.update'), [
            'school_name' => 'SDIT Cahaya Sunnah Baru',
            'npsn' => '87654321',
            'address' => 'Alamat baru',
            'phone' => '021000',
            'email' => 'admin@example.test',
            'website' => 'example.test',
            'principal_name' => 'Kepala Baru',
            'principal_nip' => '123',
            'letterhead_footer' => 'Footer',
        ])->assertRedirect(route('settings.edit'));

        $this->assertDatabaseHas('school_settings', ['school_name' => 'SDIT Cahaya Sunnah Baru']);
    }
}
