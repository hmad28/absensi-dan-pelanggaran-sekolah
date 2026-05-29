<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_students_page(): void
    {
        $admin = $this->userWithRole('admin-sekolah', ['students.view']);

        $this->actingAs($admin)->get(route('students.index'))->assertOk();
    }

    public function test_guru_cannot_create_students(): void
    {
        $guru = $this->userWithRole('guru-kelas', ['students.view']);

        $this->actingAs($guru)->get(route('students.create'))->assertForbidden();
    }

    public function test_wali_murid_role_can_use_guardian_permission(): void
    {
        $guardian = $this->userWithRole('wali-murid', ['guardians.view-dashboard', 'guardians.view-child-reports']);

        $this->assertTrue($guardian->can('guardians.view-dashboard'));
        $this->assertTrue($guardian->can('guardians.view-child-reports'));
    }

    public function test_staff_roles_can_use_whatsapp_permissions(): void
    {
        $guru = $this->userWithRole('guru-kelas', ['whatsapp.view', 'whatsapp.send']);
        $admin = $this->userWithRole('admin-sekolah', ['whatsapp.view', 'whatsapp.send', 'whatsapp.broadcast']);

        $this->assertTrue($guru->can('whatsapp.view'));
        $this->assertTrue($guru->can('whatsapp.send'));
        $this->assertTrue($admin->can('whatsapp.broadcast'));
    }

    public function test_staff_roles_can_use_qr_attendance_permissions(): void
    {
        $guru = $this->userWithRole('guru-kelas', ['attendance.qr.scan']);
        $bk = $this->userWithRole('bk-walas', ['attendance.qr.scan']);
        $admin = $this->userWithRole('admin-sekolah', ['attendance.qr.scan', 'attendance.qr.manage']);

        $this->assertTrue($guru->can('attendance.qr.scan'));
        $this->assertTrue($bk->can('attendance.qr.scan'));
        $this->assertTrue($admin->can('attendance.qr.scan'));
        $this->assertTrue($admin->can('attendance.qr.manage'));
    }

    public function test_staff_roles_can_use_character_point_permissions(): void
    {
        $guru = $this->userWithRole('guru-kelas', ['character-points.view', 'character-points.input']);
        $kepsek = $this->userWithRole('kepala-sekolah', ['character-points.view']);
        $admin = $this->userWithRole('admin-sekolah', ['character-points.view', 'character-points.input', 'character-points.manage-types']);

        $this->assertTrue($guru->can('character-points.input'));
        $this->assertTrue($kepsek->can('character-points.view'));
        $this->assertTrue($admin->can('character-points.manage-types'));
    }

    public function test_notification_roles_can_view_notifications(): void
    {
        $bk = $this->userWithRole('bk-walas', ['notifications.view']);
        $kepsek = $this->userWithRole('kepala-sekolah', ['notifications.view']);
        $guardian = $this->userWithRole('wali-murid', ['notifications.view']);

        $this->assertTrue($bk->can('notifications.view'));
        $this->assertTrue($kepsek->can('notifications.view'));
        $this->assertTrue($guardian->can('notifications.view'));
    }

    private function userWithRole(string $roleName, array $permissions): User
    {
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $role = Role::findOrCreate($roleName, 'web');
        $role->syncPermissions($permissions);

        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }
}
