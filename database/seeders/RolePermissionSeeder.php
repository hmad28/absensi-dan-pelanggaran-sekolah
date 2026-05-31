<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'students.view',
            'students.create',
            'students.update',
            'students.delete',
            'students.import',
            'teachers.view',
            'teachers.create',
            'teachers.update',
            'teachers.delete',
            'classes.manage',
            'users.manage',
            'settings.manage',
            'academic-calendar.manage',
            'attendance.students.input',
            'attendance.students.correct',
            'attendance.teachers.input',
            'attendance.teachers.correct',
            'attendance.qr.scan',
            'attendance.qr.manage',
            'violations.input',
            'violations.validate',
            'violations.manage-types',
            'character-points.view',
            'character-points.input',
            'character-points.manage-types',
            'reports.view-all',
            'reports.print',
            'backup.download',
            'activity-logs.view',
            'notifications.view',
            'guardians.view-dashboard',
            'guardians.view-child-reports',
            'whatsapp.view',
            'whatsapp.send',
            'whatsapp.broadcast',
        ];

        $permissionModels = collect($permissions)
            ->mapWithKeys(fn (string $permission) => [$permission => Permission::findOrCreate($permission, 'web')]);

        $admin = Role::findOrCreate('admin-sekolah', 'web');
        $guru = Role::findOrCreate('guru-kelas', 'web');
        $bk = Role::findOrCreate('bk-walas', 'web');
        $kepsek = Role::findOrCreate('kepala-sekolah', 'web');
        $waliMurid = Role::findOrCreate('wali-murid', 'web');

        $admin->syncPermissions($permissionModels->values());
        $guru->syncPermissions($permissionModels->only(['students.view', 'attendance.students.input', 'attendance.qr.scan', 'violations.input', 'character-points.view', 'character-points.input', 'whatsapp.view', 'whatsapp.send'])->values());
        $bk->syncPermissions($permissionModels->only(['students.view', 'attendance.students.correct', 'attendance.qr.scan', 'violations.input', 'violations.validate', 'character-points.view', 'character-points.input', 'reports.view-all', 'reports.print', 'notifications.view', 'whatsapp.view', 'whatsapp.send'])->values());
        $kepsek->syncPermissions($permissionModels->only(['students.view', 'teachers.view', 'character-points.view', 'reports.view-all', 'reports.print', 'activity-logs.view', 'notifications.view'])->values());
        $waliMurid->syncPermissions($permissionModels->only(['notifications.view', 'guardians.view-dashboard', 'guardians.view-child-reports'])->values());
    }
}
