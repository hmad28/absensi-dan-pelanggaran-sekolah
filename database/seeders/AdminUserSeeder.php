<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => config('cahaya.default_admin_email')],
            [
                'name' => 'Admin Sekolah',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => 'active',
            ]
        );

        $admin->assignRole('admin-sekolah');

        collect([
            ['name' => 'Guru Demo', 'email' => 'guru@cahayasunnah.local', 'role' => 'guru-kelas'],
            ['name' => 'BK Demo', 'email' => 'bk@cahayasunnah.local', 'role' => 'bk-walas'],
            ['name' => 'Kepala Sekolah Demo', 'email' => 'kepsek@cahayasunnah.local', 'role' => 'kepala-sekolah'],
            ['name' => 'Wali Murid Demo', 'email' => 'wali@cahayasunnah.local', 'role' => 'wali-murid'],
        ])->each(function (array $account): void {
            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'status' => 'active',
                ]
            );

            $user->assignRole($account['role']);

            if ($account['role'] === 'wali-murid') {
                $user->guardianStudents()->sync(Student::query()->orderBy('full_name')->limit(2)->pluck('id'));
            }
        });
    }
}
